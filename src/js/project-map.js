/**
 * Project Map View
 *
 * Initialises Leaflet.js maps for the Post Grid block when view_mode includes
 * a map. Fetches all project pin data via AJAX and renders custom
 * status-coloured markers with popup cards.
 *
 * Supports three modes set in the block:
 *  - map only  : initialised immediately on DOMContentLoaded
 *  - both      : initialised lazily when the Map tab is activated
 */

import colors from '../colors';

// ── Marker colours pulled from the single-source-of-truth theme palette ──────
const STATUS_COLORS = {
	completed : colors.success,          // #16A34A — green
	ongoing   : colors.primary,          // #4d4637 — warm taupe
	proposed  : colors.warning,          // #D97706 — amber
};

function markerIcon( status ) {
	const color = STATUS_COLORS[ status ] || STATUS_COLORS.ongoing;
	const svg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 32" width="28" height="36">
		<path d="M12 0C5.373 0 0 5.373 0 12c0 9 12 20 12 20S24 21 24 12C24 5.373 18.627 0 12 0z"
		      fill="${ color }" stroke="rgba(0,0,0,.18)" stroke-width=".8"/>
		<circle cx="12" cy="11.5" r="4.5" fill="#fff" opacity=".92"/>
	</svg>`;

	return window.L.divIcon( {
		className  : 'project-map-marker',
		html       : svg,
		iconSize   : [ 28, 36 ],
		iconAnchor : [ 14, 36 ],
		popupAnchor: [ 0, -38 ],
	} );
}

// ── Build popup HTML ───────────────────────────────────────────────────────────
function buildPopup( pin ) {
	const statusLabel = pin.status.charAt( 0 ).toUpperCase() + pin.status.slice( 1 );
	const thumb = pin.thumb
		? `<a href="${ pin.permalink }" class="map-popup-thumb-wrap" tabindex="-1" aria-hidden="true">
			<img src="${ pin.thumb }" alt="${ pin.title }" class="map-popup-thumb" loading="lazy">
		   </a>`
		: '';
	const excerpt = pin.excerpt
		? `<p class="map-popup-excerpt">${ pin.excerpt }</p>`
		: '';
	return `<div class="map-popup-card">
		${ thumb }
		<div class="map-popup-body">
			<span class="post-card-badge post-card-badge--${ pin.status }">${ statusLabel }</span>
			<h4 class="map-popup-title">
				<a href="${ pin.permalink }">${ pin.title }</a>
			</h4>
			${ excerpt }
			<a href="${ pin.permalink }" class="btn btn-primary btn-sm map-popup-btn">
				View Project
			</a>
		</div>
	</div>`;
}

// ── Tile layer definitions (all free, no API key) ─────────────────────────────
function buildTileLayers() {
	const L = window.L;
	return {
		'Map' : L.tileLayer(
			'https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png',
			{
				attribution : '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> &copy; <a href="https://carto.com/attributions" target="_blank" rel="noopener">CARTO</a>',
				subdomains  : 'abcd',
				maxZoom     : 19,
			}
		),
		'Satellite' : L.tileLayer(
			'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
			{
				attribution : 'Tiles &copy; Esri &mdash; Source: Esri, Maxar, Earthstar Geographics',
				maxZoom     : 19,
			}
		),
		'Street' : L.tileLayer(
			'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
			{
				attribution : '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a> contributors',
				maxZoom     : 19,
			}
		),
	};
}

// ── Custom smart tooltip ───────────────────────────────────────────────────────
// Leaflet registers its own mouseover handler when bindTooltip() is called, so
// direction updates in a later mouseover handler always arrive too late — the
// tooltip is already positioned. A plain absolutely-positioned <div> sidesteps
// the issue entirely and gives pixel-level control over placement.
function createSmartTooltip( map, mapEl ) {
	const tip = document.createElement( 'div' );
	tip.className     = 'project-map-tooltip';
	tip.setAttribute( 'aria-hidden', 'true' );
	tip.style.cssText = 'display:none; position:absolute; z-index:1000; pointer-events:none;';
	mapEl.appendChild( tip );

	const ICON_H = 36; // pin height — matches iconAnchor y
	const GAP    = 8;  // gap between pin edge and tooltip box

	function show( latlng, title ) {
		tip.textContent      = title;
		tip.style.visibility = 'hidden'; // measure before final placement
		tip.style.display    = 'block';

		const pt   = map.latLngToContainerPoint( latlng );
		const size = map.getSize();
		const tw   = tip.offsetWidth;
		const th   = tip.offsetHeight;

		// Priority: top → bottom → left/right (sides are last resort)
		let x, y, dir;

		if ( pt.y - ICON_H - th - GAP >= 0 ) {
			// Space above the pin tip
			dir = 'top';
			x   = pt.x - tw / 2;
			y   = pt.y - ICON_H - th - GAP;
		} else if ( size.y - pt.y - th - GAP >= 0 ) {
			// Space below the pin anchor
			dir = 'bottom';
			x   = pt.x - tw / 2;
			y   = pt.y + GAP;
		} else if ( size.x - pt.x - tw - GAP >= 0 ) {
			// Space to the right
			dir = 'right';
			x   = pt.x + GAP;
			y   = pt.y - ICON_H / 2 - th / 2;
		} else {
			// Fall back to left
			dir = 'left';
			x   = pt.x - tw - GAP;
			y   = pt.y - ICON_H / 2 - th / 2;
		}

		// Clamp so the tooltip never clips the map container edge
		x = Math.max( 4, Math.min( size.x - tw - 4, x ) );
		y = Math.max( 4, Math.min( size.y - th - 4, y ) );

		tip.style.left       = x + 'px';
		tip.style.top        = y + 'px';
		tip.dataset.dir      = dir;
		tip.style.visibility = '';
	}

	function hide() {
		tip.style.display = 'none';
	}

	// Dismiss when the map moves so the label doesn't drift from its marker
	map.on( 'movestart zoomstart', hide );

	return { show, hide };
}

// ── Initialise a single Leaflet map inside mapEl ──────────────────────────────
function initMap( mapEl, nonce ) {
	if ( ! window.L ) return null;

	const L   = window.L;
	const map = L.map( mapEl, {
		scrollWheelZoom: false,
	} );

	const layers = buildTileLayers();
	layers[ 'Map' ].addTo( map );
	L.control.layers( layers, null, { position: 'topright' } ).addTo( map );

	map.setView( [ 20, 0 ], 2 );

	const tooltip = createSmartTooltip( map, mapEl );

	const formData = new FormData();
	formData.append( 'action', 'empower_project_map_pins' );
	formData.append( 'nonce',  nonce );

	fetch( window.empowerData?.ajaxUrl, { method: 'POST', body: formData } )
		.then( r => r.json() )
		.then( json => {
			if ( ! json.success || ! json.data?.pins?.length ) return;

			const bounds = [];

			json.data.pins.forEach( pin => {
				const marker = L.marker(
					[ pin.lat, pin.lng ],
					{ icon: markerIcon( pin.status ) }
				);
				marker.addTo( map );

				marker.on( 'mouseover', () => tooltip.show( marker.getLatLng(), pin.title ) );
				marker.on( 'mouseout',  () => tooltip.hide() );
				marker.on( 'click',     () => tooltip.hide() ); // hide when popup opens

				marker.bindPopup( buildPopup( pin ), {
					maxWidth  : 300,
					className : 'map-popup-wrapper',
				} );

				bounds.push( [ pin.lat, pin.lng ] );
			} );

			if ( bounds.length > 1 ) {
				map.fitBounds( bounds, { padding: [ 50, 50 ] } );
			} else if ( bounds.length === 1 ) {
				map.setView( bounds[ 0 ], 13 );
			}
		} )
		.catch( () => {} );

	return map;
}

// ── Wire up each .project-map-wrap on the page ────────────────────────────────
function initProjectMapBlocks() {
	document.querySelectorAll( '.project-map-wrap:not([data-map-init])' ).forEach( wrap => {
		wrap.setAttribute( 'data-map-init', '1' );

		const nonce    = wrap.dataset.nonce;
		const mapEl    = wrap.querySelector( '.project-map-leaflet' );
		const viewWrap = wrap.closest( '.project-view-wrap' );
		const tabs     = viewWrap ? viewWrap.querySelectorAll( '.project-view-tab' )   : null;
		const panels   = viewWrap ? viewWrap.querySelectorAll( '.project-view-panel' ) : null;

		let mapInstance = null;

		if ( tabs && tabs.length ) {
			if ( mapEl ) {
				mapInstance = initMap( mapEl, nonce );
			}

			tabs.forEach( tab => {
				tab.addEventListener( 'click', () => {
					const target = tab.dataset.view;

					tabs.forEach(   t => {
						t.classList.toggle( 'active', t === tab );
						t.setAttribute( 'aria-selected', t === tab ? 'true' : 'false' );
					} );
					panels.forEach( p => { p.hidden = ( p.dataset.panel !== target ); } );

					if ( target === 'map' && mapInstance ) {
						setTimeout( () => mapInstance.invalidateSize(), 50 );
					}
				} );
			} );
		} else if ( mapEl ) {
			mapInstance = initMap( mapEl, nonce );
		}
	} );
}

document.addEventListener( 'DOMContentLoaded', initProjectMapBlocks );

if ( window.acf ) {
	window.acf.addAction( 'render_block_preview', initProjectMapBlocks );
}
