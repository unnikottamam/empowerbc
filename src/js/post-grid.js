/**
 * Post Grid — Load More + Search
 *
 * Search submits a title-filtered AJAX query (page 1, paginated).
 * Load More continues whichever query is active — all posts OR search results.
 * Clear restores the original server-rendered first page.
 */

const AJAX_URL = window.empowerData?.ajaxUrl || '/wp-admin/admin-ajax.php';

function ajaxPost( body ) {
  return fetch( AJAX_URL, { method: 'POST', body } ).then( r => r.json() );
}

function setLoading( btn, loading ) {
  btn.classList.toggle( 'is-loading', loading );
}

function renderCards( wrap, html, append ) {
  const grid = wrap.querySelector( '.post-grid' );
  if ( append ) {
    const tmp = document.createElement( 'div' );
    tmp.innerHTML = html;
    Array.from( tmp.children ).forEach( el => grid.appendChild( el ) );
  } else {
    grid.innerHTML = html;
  }
  window.empowerCreateIcons?.();
}

// Show / hide the Load More button depending on whether there are more pages.
function syncLoadMore( wrap, hasMore ) {
  let lmWrap = wrap.querySelector( '.post-grid-load-more-wrap' );

  if ( hasMore && ! lmWrap ) {
    // Re-create the button if it was removed (e.g. after clearing search).
    lmWrap = document.createElement( 'div' );
    lmWrap.className = 'post-grid-load-more-wrap';
    lmWrap.innerHTML = `<button type="button" class="post-grid-load-more btn btn-outline btn-lg">
      Load More <i data-lucide="chevron-down" class="w-5 h-5" aria-hidden="true"></i>
    </button>`;
    wrap.appendChild( lmWrap );
    // Re-attach the click listener for the new button.
    attachLoadMore( wrap, lmWrap.querySelector( '.post-grid-load-more' ) );
    window.empowerCreateIcons?.();
  } else if ( lmWrap ) {
    lmWrap.hidden = ! hasMore;
  }
}

// ── Load More ─────────────────────────────────────────────────────────────────

function attachLoadMore( wrap, btn ) {
  btn.addEventListener( 'click', async () => {
    const paged       = parseInt( wrap.dataset.paged, 10 ) || 2;
    const perPage     = parseInt( wrap.dataset.perPage, 10 ) || 0;
    const postType    = wrap.dataset.postType;
    const nonce       = wrap.dataset.nonce;
    const buttonLabel = wrap.dataset.buttonLabel;
    const searchTerm  = wrap.dataset.searchTerm || '';

    setLoading( btn, true );

    const body = new FormData();
    body.append( 'action',       'empower_post_grid_load_more' );
    body.append( 'nonce',        nonce );
    body.append( 'post_type',    postType );
    body.append( 'paged',        paged );
    body.append( 'per_page',     perPage );
    body.append( 'button_label', buttonLabel );
    if ( searchTerm ) body.append( 'search', searchTerm );

    try {
      const data = await ajaxPost( body );

      if ( data.success && data.data.html ) {
        renderCards( wrap, data.data.html, true );
        wrap.dataset.paged = data.data.paged;
      }

      syncLoadMore( wrap, data.success && data.data.has_more );
      if ( data.success && data.data.has_more ) setLoading( btn, false );
    } catch ( err ) {
      console.error( 'Post Grid load more failed:', err );
      setLoading( btn, false );
    }
  } );
}

function initLoadMore( wrap ) {
  const btn = wrap.querySelector( '.post-grid-load-more' );
  if ( btn ) attachLoadMore( wrap, btn );
}

// ── Search ────────────────────────────────────────────────────────────────────

function initSearch( wrap ) {
  const container = wrap.closest( '.container-site' ) || wrap.parentElement;
  const searchBar = container.querySelector( '.post-grid-search-bar' );
  if ( ! searchBar ) return;

  const input     = searchBar.querySelector( '.post-grid-search-input' );
  const searchBtn = searchBar.querySelector( '.post-grid-search-btn' );
  const clearBtn  = searchBar.querySelector( '.post-grid-search-clear' );
  const statusEl  = container.querySelector( '.post-grid-search-status' );

  // Snapshot server-rendered initial state so Clear restores it exactly.
  const originalGrid       = wrap.querySelector( '.post-grid' ).innerHTML;
  const originalLmWrapHTML = wrap.querySelector( '.post-grid-load-more-wrap' )?.outerHTML || '';

  async function doSearch() {
    const term = input.value.trim();
    if ( term === '' ) {
      // If a search is currently active, empty input + Search = clear.
      if ( wrap.dataset.searchTerm ) doClear();
      return;
    }

    setLoading( searchBtn, true );

    const body = new FormData();
    body.append( 'action',       'empower_post_grid_search' );
    body.append( 'nonce',        wrap.dataset.nonce );
    body.append( 'post_type',    wrap.dataset.postType );
    body.append( 'per_page',     wrap.dataset.perPage || '0' );
    body.append( 'button_label', wrap.dataset.buttonLabel );
    body.append( 'search',       term );

    try {
      const data = await ajaxPost( body );

      if ( data.success ) {
        renderCards( wrap, data.data.html, false );

        wrap.dataset.searchTerm = term;
        wrap.dataset.paged      = data.data.paged; // 2

        // Rebuild load-more for search results (may differ from initial state).
        syncLoadMore( wrap, data.data.has_more );

        if ( statusEl ) {
          const count = data.data.count;
          statusEl.textContent = count > 0
            ? count + ' result' + ( count === 1 ? '' : 's' ) + ' found for \u201c' + term + '\u201d'
            : 'No results found for \u201c' + term + '\u201d';
          statusEl.hidden = false;
        }

        clearBtn.style.display = '';
      }
    } catch ( err ) {
      console.error( 'Post Grid search failed:', err );
    } finally {
      setLoading( searchBtn, false );
    }
  }

  function doClear() {
    // Restore the original grid content.
    renderCards( wrap, originalGrid, false );
    wrap.dataset.searchTerm = '';
    wrap.dataset.paged      = '2';

    // Fully replace the load-more area with the original server-rendered HTML
    // so its button is guaranteed to be enabled and have a fresh listener.
    const existing = wrap.querySelector( '.post-grid-load-more-wrap' );
    if ( existing ) existing.remove();

    if ( originalLmWrapHTML ) {
      wrap.insertAdjacentHTML( 'beforeend', originalLmWrapHTML );
      attachLoadMore( wrap, wrap.querySelector( '.post-grid-load-more' ) );
      window.empowerCreateIcons?.();
    }

    if ( statusEl ) { statusEl.textContent = ''; statusEl.hidden = true; }
    input.value            = '';
    clearBtn.style.display = 'none';
  }

  searchBtn.addEventListener( 'click', doSearch );
  clearBtn.addEventListener( 'click', doClear );
  input.addEventListener( 'keydown', e => { if ( e.key === 'Enter' ) doSearch(); } );
}

// ── Boot ──────────────────────────────────────────────────────────────────────

function initPostGrids() {
  document.querySelectorAll( '.post-grid-wrap:not([data-pg-init])' ).forEach( wrap => {
    wrap.setAttribute( 'data-pg-init', '1' );
    wrap.dataset.searchTerm = '';
    initLoadMore( wrap );
    initSearch( wrap );
  } );
}

document.addEventListener( 'DOMContentLoaded', initPostGrids );

if ( typeof window !== 'undefined' && window.acf ) {
  window.acf.addAction( 'render_block_preview', initPostGrids );
}
