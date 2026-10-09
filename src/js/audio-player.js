/**
 * Floating audio player
 *
 * Finds every `.empower-audio-trigger` button on the page (rendered by the Video
 * block when an [audio] shortcode is detected in the WYSIWYG content), creates
 * a single floating player bar fixed at the bottom of the viewport, and wires
 * up play / pause / seek / close interactions.
 */

const ICON_PLAY  = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="5 3 19 12 5 21 5 3"/></svg>`;
const ICON_PAUSE = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>`;
const ICON_CLOSE = `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>`;

document.addEventListener('DOMContentLoaded', () => {
  const triggers = Array.from(document.querySelectorAll('.empower-audio-trigger'));
  if (!triggers.length) return;

  // ── Build floating player DOM ───────────────────────────────────────────────
  const player = document.createElement('div');
  player.className = 'empower-floating-player';
  player.setAttribute('role', 'region');
  player.setAttribute('aria-label', 'Audio player');
  player.innerHTML = `
    <audio class="empower-fp-audio" preload="none"></audio>
    <div class="empower-fp-inner">
      <button class="empower-fp-play" aria-label="Play">${ICON_PLAY}</button>
      <div class="empower-fp-content">
        <span class="empower-fp-title"></span>
        <div class="empower-fp-track" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" tabindex="0">
          <div class="empower-fp-fill"></div>
        </div>
      </div>
      <button class="empower-fp-close" aria-label="Close player">${ICON_CLOSE}</button>
    </div>
  `;
  document.body.appendChild(player);

  const audio    = player.querySelector('.empower-fp-audio');
  const playBtn  = player.querySelector('.empower-fp-play');
  const closeBtn = player.querySelector('.empower-fp-close');
  const titleEl  = player.querySelector('.empower-fp-title');
  const track    = player.querySelector('.empower-fp-track');
  const fill     = player.querySelector('.empower-fp-fill');

  let activeTrigger = null;

  // ── Helpers ────────────────────────────────────────────────────────────────
  function setPlayIcon(playing) {
    playBtn.innerHTML = playing ? ICON_PAUSE : ICON_PLAY;
    playBtn.setAttribute('aria-label', playing ? 'Pause' : 'Play');
  }

  function clearActive() {
    if (activeTrigger) {
      activeTrigger.classList.remove('is-active', 'is-playing');
      activeTrigger = null;
    }
  }

  function loadAndPlay(src, title, trigger) {
    clearActive();
    activeTrigger = trigger;
    activeTrigger.classList.add('is-active');
    titleEl.textContent = title || decodeURIComponent(src.split('/').pop().replace(/\.[^.]+$/, '').replace(/[-_]/g, ' '));
    fill.style.width = '0%';
    track.setAttribute('aria-valuenow', 0);
    audio.src = src;
    audio.play();
    player.classList.add('is-visible');
  }

  // ── Trigger clicks ─────────────────────────────────────────────────────────
  triggers.forEach(trigger => {
    trigger.addEventListener('click', () => {
      const src   = trigger.dataset.src;
      const title = trigger.dataset.title || '';

      if (activeTrigger === trigger) {
        // Same track — toggle play/pause
        audio.paused ? audio.play() : audio.pause();
      } else {
        loadAndPlay(src, title, trigger);
      }
    });
  });

  // ── Floating player controls ───────────────────────────────────────────────
  playBtn.addEventListener('click', () => {
    audio.paused ? audio.play() : audio.pause();
  });

  closeBtn.addEventListener('click', () => {
    audio.pause();
    audio.src = '';
    player.classList.remove('is-visible');
    clearActive();
  });

  // ── Seek on track click ────────────────────────────────────────────────────
  track.addEventListener('click', e => {
    if (!audio.duration) return;
    const rect = track.getBoundingClientRect();
    audio.currentTime = ((e.clientX - rect.left) / rect.width) * audio.duration;
  });

  // ── Audio events ──────────────────────────────────────────────────────────
  audio.addEventListener('play', () => {
    setPlayIcon(true);
    if (activeTrigger) activeTrigger.classList.add('is-playing');
  });

  audio.addEventListener('pause', () => {
    setPlayIcon(false);
    if (activeTrigger) activeTrigger.classList.remove('is-playing');
  });

  audio.addEventListener('timeupdate', () => {
    if (!audio.duration) return;
    const pct = (audio.currentTime / audio.duration) * 100;
    fill.style.width = pct + '%';
    track.setAttribute('aria-valuenow', Math.round(pct));
  });

  audio.addEventListener('ended', () => {
    setPlayIcon(false);
    fill.style.width = '0%';
    if (activeTrigger) activeTrigger.classList.remove('is-playing');
  });
});
