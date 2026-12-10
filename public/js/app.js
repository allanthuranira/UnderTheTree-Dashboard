/* Under the Tree Series — public site behaviour (no dependencies). */
(function () {
  'use strict';
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* Mobile menu */
  var toggle = $('[data-nav-toggle]'), nav = $('[data-nav]');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open);
    });
    nav.addEventListener('click', function (e) { if (e.target.closest('a')) nav.classList.remove('is-open'); });
  }
  document.addEventListener('click', function (e) {
    $$('.dd[open]').forEach(function (d) { if (!d.contains(e.target)) d.removeAttribute('open'); });
  });

  /* Count-up numbers */
  var counters = $$('[data-count]');
  function run(el) {
    var end = parseInt(el.getAttribute('data-count'), 10) || 0, start = performance.now(), dur = 1400;
    if (end < 2) { return; }
    (function tick(now) {
      var p = Math.min((now - start) / dur, 1), eased = 1 - Math.pow(1 - p, 3);
      el.textContent = Math.round(end * eased).toLocaleString('en-US');
      if (p < 1) requestAnimationFrame(tick);
    })(start);
  }
  if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { run(en.target); io.unobserve(en.target); } });
    }, { threshold: .4 });
    counters.forEach(function (c) { io.observe(c); });
  }

  /* Photo slider arrows */
  $$('[data-slider]').forEach(function (s) {
    var track = $('[data-track]', s);
    var step = function () { return Math.max(track.clientWidth * .8, 260); };
    $('[data-prev]', s).addEventListener('click', function () { track.scrollBy({ left: -step(), behavior: 'smooth' }); });
    $('[data-next]', s).addEventListener('click', function () { track.scrollBy({ left: step(), behavior: 'smooth' }); });
  });

  /* Modals */
  var openModal = function (m) { m.hidden = false; document.body.style.overflow = 'hidden'; };
  var closeModal = function (m) {
    m.hidden = true; document.body.style.overflow = '';
    if (m.id === 'video-modal') { $('[data-vm-stage]', m).innerHTML = ''; }
  };
  $$('.modal').forEach(function (m) {
    m.addEventListener('click', function (e) { if (e.target === m || e.target.closest('[data-close]')) closeModal(m); });
  });
  document.addEventListener('keydown', function (e) {
    var open = $$('.modal').filter(function (m) { return !m.hidden; })[0];
    if (!open) return;
    if (e.key === 'Escape') closeModal(open);
    if (open.id === 'lightbox') { if (e.key === 'ArrowLeft') go(-1); if (e.key === 'ArrowRight') go(1); }
  });

  /* Lightbox, scoped to the gallery the clicked photo sits in */
  var lb = $('#lightbox'), group = [], idx = 0;
  function show() {
    var p = group[idx];
    $('[data-lb-img]', lb).src = p.getAttribute('data-src');
    $('[data-lb-chapter]', lb).textContent = p.getAttribute('data-chapter') || '';
    $('[data-lb-caption]', lb).textContent = p.getAttribute('data-caption') || '';
  }
  function go(d) { idx = (idx + d + group.length) % group.length; show(); }
  $('[data-lb-prev]', lb).addEventListener('click', function () { go(-1); });
  $('[data-lb-next]', lb).addEventListener('click', function () { go(1); });
  $$('[data-photo]').forEach(function (ph) {
    var openIt = function () {
      var scope = ph.closest('.slider-track, .grid-photos') || document;
      group = $$('[data-photo]', scope); idx = group.indexOf(ph); show(); openModal(lb);
    };
    ph.addEventListener('click', openIt);
    ph.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openIt(); } });
  });

  /* Video player */
  var vm = $('#video-modal');
  $$('[data-video]').forEach(function (card) {
    $('.vthumb', card).addEventListener('click', function () {
      var stage = $('[data-vm-stage]', vm), src = card.getAttribute('data-src'), el;
      if (card.getAttribute('data-kind') === 'iframe') {
        el = document.createElement('iframe');
        el.src = src; el.allow = 'autoplay; fullscreen; picture-in-picture'; el.allowFullscreen = true;
      } else {
        el = document.createElement('video');
        el.src = src; el.controls = true; el.autoplay = true; el.playsInline = true;
      }
      stage.innerHTML = ''; stage.appendChild(el);
      $('[data-vm-title]', vm).textContent = card.getAttribute('data-title') || '';
      $('[data-vm-desc]', vm).textContent = card.getAttribute('data-desc') || '';
      $('[data-vm-chapter]', vm).textContent = card.getAttribute('data-chapter') || '';
      openModal(vm);
    });
  });

  /* Full story reader */
  var sm = $('#story-modal');
  $$('[data-story]').forEach(function (card) {
    var btn = $('[data-story-open]', card);
    if (!btn) return;
    btn.addEventListener('click', function () {
      $('[data-sm-chapter]', sm).textContent = card.getAttribute('data-chapter') || '';
      $('[data-sm-title]', sm).textContent = card.getAttribute('data-title') || '';
      $('[data-sm-by]', sm).textContent = card.getAttribute('data-by') || '';
      $('[data-sm-body]', sm).innerHTML = $('.story-full', card).innerHTML;
      openModal(sm);
    });
  });
})();
