/**
 * Site navigation — modern vanilla JS.
 * Handles: sticky shadow, mobile drawer, sub-menu accordions (mobile only).
 *
 * The primary nav is rendered once and reused for both desktop (inline) and
 * mobile (slide-in drawer). On desktop the sub-menus are CSS group-hover
 * dropdowns; the accordion JS is skipped at lg+ breakpoints.
 *
 * No jQuery.
 */

const LG = 1024; // must match Tailwind's lg breakpoint

// ── Sticky header shadow ──────────────────────────────────────────────────────
function initScrollShadow() {
  const header = document.getElementById( 'site-header' );
  if ( ! header ) return;

  const update = () => header.classList.toggle( 'shadow-md', window.scrollY > 8 );
  window.addEventListener( 'scroll', update, { passive: true } );
  update();
}

// ── Mobile drawer ─────────────────────────────────────────────────────────────
function initDrawer() {
  const openBtn  = document.getElementById( 'menu-open' );
  const closeBtn = document.getElementById( 'menu-close' );
  const drawer   = document.getElementById( 'nav-drawer' );
  const overlay  = document.getElementById( 'drawer-overlay' );

  if ( ! openBtn || ! drawer ) return;

  function open() {
    drawer.classList.remove( 'translate-x-full' );
    overlay?.classList.remove( 'opacity-0', 'invisible' );
    overlay?.classList.add( 'opacity-100' );
    document.body.classList.add( 'overflow-hidden' );
    openBtn.setAttribute( 'aria-expanded', 'true' );
    closeBtn?.focus();
  }

  function close() {
    drawer.classList.add( 'translate-x-full' );
    overlay?.classList.add( 'opacity-0', 'invisible' );
    overlay?.classList.remove( 'opacity-100' );
    document.body.classList.remove( 'overflow-hidden' );
    openBtn.setAttribute( 'aria-expanded', 'false' );
    openBtn.focus();
  }

  openBtn.addEventListener( 'click', open );
  closeBtn?.addEventListener( 'click', close );
  overlay?.addEventListener( 'click', close );

  document.addEventListener( 'keydown', ( e ) => {
    if ( e.key === 'Escape' ) close();
  } );

  // If the user resizes to desktop while the drawer is open, reset it.
  window.addEventListener( 'resize', () => {
    if ( window.innerWidth >= LG ) {
      drawer.classList.add( 'translate-x-full' );
      overlay?.classList.add( 'opacity-0', 'invisible' );
      overlay?.classList.remove( 'opacity-100' );
      document.body.classList.remove( 'overflow-hidden' );
      openBtn.setAttribute( 'aria-expanded', 'false' );
    }
  }, { passive: true } );
}

// ── Sub-menu accordions (mobile drawer only) ──────────────────────────────────
// On desktop, sub-menus are CSS group-hover dropdowns — JS is skipped.
// Each toggle carries [data-drawer-toggle] + aria-controls pointing to its panel.
function initAccordions() {
  document.querySelectorAll( '[data-drawer-toggle]' ).forEach( ( btn ) => {
    const panelId = btn.getAttribute( 'aria-controls' );
    const panel   = panelId ? document.getElementById( panelId ) : null;

    if ( ! panel ) return;

    btn.addEventListener( 'click', () => {
      // On desktop the CSS group-hover dropdown handles this — skip JS.
      if ( window.innerWidth >= LG ) return;

      const nowOpen = btn.getAttribute( 'aria-expanded' ) !== 'true';

      btn.setAttribute( 'aria-expanded', String( nowOpen ) );
      panel.setAttribute( 'aria-hidden', String( ! nowOpen ) );
      panel.classList.toggle( 'max-h-0', ! nowOpen );
      panel.classList.toggle( 'max-h-96', nowOpen );
    } );
  } );
}

// ── Section Template Menu (org-nav-links) ─────────────────────────────────────
function initOrgMenu() {
  const btn = document.querySelector( '.org-mobile-menu-btn' );
  const nav = document.querySelector( '.org-nav-links' );

  if ( ! btn || ! nav ) return;

  function toggle() {
    const isOpen = nav.classList.toggle( 'is-open' );
    btn.classList.toggle( 'is-open', isOpen );
    btn.setAttribute( 'aria-expanded', String( isOpen ) );
  }

  btn.addEventListener( 'click', ( e ) => {
    e.stopPropagation();
    toggle();
  } );

  document.addEventListener( 'click', ( e ) => {
    if ( nav.classList.contains( 'is-open' ) && ! nav.contains( e.target ) && ! btn.contains( e.target ) ) {
      toggle();
    }
  } );

  document.addEventListener( 'keydown', ( e ) => {
    if ( e.key === 'Escape' && nav.classList.contains( 'is-open' ) ) {
      toggle();
    }
  } );
}

// ── Bootstrap ─────────────────────────────────────────────────────────────────
document.addEventListener( 'DOMContentLoaded', () => {
  initScrollShadow();
  initDrawer();
  initAccordions();
  initOrgMenu();
} );

