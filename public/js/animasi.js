/* Animasi halaman publik Sehatara.
 *
 * - Lenis             : gulir halus di seluruh halaman.
 * - GSAP + ScrollTrigger : judul (h1, h2, judul kartu samping) muncul per kata saat digulir.
 * - Motion            : animasi masuk kartu (bertahap) dan efek hover/tekan pada kartu.
 *
 * Aman dipakai: bila pengguna memilih "kurangi gerakan" di perangkatnya, atau bila salah satu pustaka gagal dimuat,
 * semua isi tetap tampil seperti biasa tanpa animasi.
 */
(function () {
  'use strict';

  var html = document.documentElement;
  var kurangGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function selesai() {
    window.__animSiap = true;
    html.classList.remove('js-anim');
  }

  if (kurangGerak) { selesai(); return; }

  var gsap = window.gsap;
  var ST = window.ScrollTrigger;
  var LenisKelas = window.Lenis;
  var M = window.Motion;
  var punyaGsap = !!(gsap && ST);
  var punyaMotion = !!(M && M.animate);
  var lenis = null;

  // Daftar elemen yang dianimasikan. Harus sama dengan selektor di css/animasi.css.
  var JUDUL = 'main h1, main h2, .sx-card-head h3';
  var KARTU_MASUK = '.sx-akses a, .sx-side > .sx-card, .sx-darurat, .sx-layanan, .sx-art, .sx-dok, .sx-tentang > div, .ly-kartu, .grid.art > *';
  var KARTU_HOVER = '.sx-akses a, .sx-layanan, .sx-art, .sx-dok, .sx-tentang > div, .ly-kartu, .grid.art > *';

  function coba(fn, nama) {
    try { fn(); } catch (e) { if (window.console) { console.warn('Animasi "' + nama + '" dilewati:', e); } }
  }

  /* ---------- 1. Lenis: gulir halus ---------- */
  coba(function () {
    if (!LenisKelas) { return; }
    lenis = new LenisKelas({
      duration: 1.1,
      easing: function (t) { return Math.min(1, 1.001 - Math.pow(2, -10 * t)); },
      smoothWheel: true,
      anchors: { offset: -90 }
    });
    window.lenis = lenis;

    if (punyaGsap) {
      gsap.registerPlugin(ST);
      lenis.on('scroll', ST.update);
      gsap.ticker.add(function (waktu) { lenis.raf(waktu * 1000); });
      gsap.ticker.lagSmoothing(0);
    } else {
      var putar = function (waktu) { lenis.raf(waktu); requestAnimationFrame(putar); };
      requestAnimationFrame(putar);
    }

    // Area yang punya gulir sendiri tidak ikut digulir halus oleh Lenis.
    document.querySelectorAll('.sx-popup, #mainNav, #userDrop').forEach(function (el) {
      el.setAttribute('data-lenis-prevent', '');
    });

    // Gulir dikunci saat menu ponsel atau popup terbuka.
    var popup = document.getElementById('sxPopup');
    function periksaKunci() {
      var kunci = document.body.classList.contains('menu-buka') || (popup && !popup.hidden);
      if (kunci) { lenis.stop(); } else { lenis.start(); }
    }
    new MutationObserver(periksaKunci).observe(document.body, { attributes: true, attributeFilter: ['class'] });
    if (popup) { new MutationObserver(periksaKunci).observe(popup, { attributes: true, attributeFilter: ['hidden'] }); }

    // Tombol "Kembali ke atas" memakai gulir halus Lenis, bukan gulir bawaan browser.
    document.addEventListener('click', function (e) {
      var tombol = e.target.closest ? e.target.closest('#toTop') : null;
      if (!tombol) { return; }
      e.stopPropagation();
      lenis.scrollTo(0, { duration: 1.3 });
    }, true);
  }, 'Lenis');

  /* ---------- 2. GSAP + ScrollTrigger: judul muncul per kata ---------- */
  // Memecah isi teks elemen menjadi kata. Ikon SVG dan elemen lain dibiarkan utuh.
  function pecahKata(el) {
    var teksPenuh = el.textContent.replace(/\s+/g, ' ').trim();
    if (!teksPenuh) { return []; }

    // Judul bertata letak flex (ikon + teks): teks dibungkus satu wadah agar kata tetap mengalir dan turun baris.
    var tampilan = window.getComputedStyle(el).display;
    var akar = el;
    if (/flex|grid/.test(tampilan)) {
      akar = document.createElement('span');
      akar.className = 'kata-wadah';
      Array.prototype.slice.call(el.childNodes).forEach(function (n) {
        var ikon = n.nodeType === 1 && n.tagName.toLowerCase() === 'svg';
        if (!ikon) { akar.appendChild(n); }
      });
      el.appendChild(akar);
    }

    var kata = [];
    (function telusuri(node) {
      Array.prototype.slice.call(node.childNodes).forEach(function (n) {
        if (n.nodeType === 3) {
          var frag = document.createDocumentFragment();
          n.nodeValue.split(/(\s+)/).forEach(function (bagian) {
            if (!bagian) { return; }
            if (/^\s+$/.test(bagian)) { frag.appendChild(document.createTextNode(' ')); return; }
            var luar = document.createElement('span');
            luar.className = 'kata';
            luar.setAttribute('aria-hidden', 'true');
            var dalam = document.createElement('span');
            dalam.className = 'kata-isi';
            dalam.textContent = bagian;
            luar.appendChild(dalam);
            frag.appendChild(luar);
            kata.push(dalam);
          });
          node.replaceChild(frag, n);
        } else if (n.nodeType === 1 && n.tagName.toLowerCase() !== 'svg') {
          telusuri(n);
        }
      });
    })(akar);

    // Pembaca layar tetap membaca judul utuh.
    el.setAttribute('aria-label', teksPenuh);
    return kata;
  }

  coba(function () {
    if (!punyaGsap) { return; }
    document.querySelectorAll(JUDUL).forEach(function (el) {
      if (el.closest('.sx-popup, [data-tanpa-kata]') || el.dataset.kataSiap) { return; }
      var kata = pecahKata(el);
      el.dataset.kataSiap = '1';
      el.classList.add('kata-siap');
      if (!kata.length) { return; }

      // Judul slide yang tidak sedang tampil dianimasikan saat slide itu tampil (lihat sxSlideAktif).
      var slide = el.closest('.sx-slide');
      if (slide) {
        slide._kata = kata;
        if (!slide.classList.contains('is-on')) { return; }
      }

      gsap.set(kata, { yPercent: 115, opacity: 0 });
      ST.create({
        trigger: el,
        start: 'top 90%',
        once: true,
        onEnter: function () {
          gsap.to(kata, { yPercent: 0, opacity: 1, duration: 0.75, ease: 'power3.out', stagger: 0.06 });
        }
      });
    });

    // Kalimat pengantar di bawah judul bagian ikut naik pelan setelah judulnya.
    document.querySelectorAll('.sx-sec-head p, .ly-lead').forEach(function (p) {
      gsap.set(p, { opacity: 0, y: 16 });
      ST.create({
        trigger: p,
        start: 'top 92%',
        once: true,
        onEnter: function () { gsap.to(p, { opacity: 1, y: 0, duration: 0.7, delay: 0.25, ease: 'power2.out' }); }
      });
    });
  }, 'judul per kata');

  /* ---------- 3. Motion: animasi masuk kartu ---------- */
  coba(function () {
    if (!punyaMotion || !M.inView) { return; }
    html.classList.add('motion-on');

    var grup = new Map();
    document.querySelectorAll(KARTU_MASUK).forEach(function (el) {
      if (el.closest('.sx-popup')) { return; }
      var induk = el.parentElement;
      if (!grup.has(induk)) { grup.set(induk, []); }
      grup.get(induk).push(el);
    });

    grup.forEach(function (anak, induk) {
      M.animate(anak, { opacity: 0, y: 28, scale: 0.97 }, { duration: 0 });
      M.inView(induk, function () {
        M.animate(anak, { opacity: 1, y: 0, scale: 1 }, {
          duration: 0.7,
          delay: M.stagger ? M.stagger(0.07) : 0,
          ease: [0.22, 1, 0.36, 1]
        });
      }, { margin: '0px 0px -8% 0px' });
    });
  }, 'masuk kartu');

  /* ---------- 4. Motion: hover dan tekan pada kartu ---------- */
  coba(function () {
    if (!punyaMotion) { return; }
    var pegas = { type: 'spring', stiffness: 380, damping: 26 };
    var pegasIkon = { type: 'spring', stiffness: 420, damping: 16 };

    function naik(el) {
      var ikon = el.querySelector('.sx-ico, .ly-ikon');
      M.animate(el, { y: -6, scale: 1.02 }, pegas);
      if (ikon) { M.animate(ikon, { scale: 1.12, rotate: -4 }, pegasIkon); }
      return function turun() {
        M.animate(el, { y: 0, scale: 1 }, { type: 'spring', stiffness: 380, damping: 30 });
        if (ikon) { M.animate(ikon, { scale: 1, rotate: 0 }, { type: 'spring', stiffness: 380, damping: 22 }); }
      };
    }

    if (M.hover) {
      M.hover(KARTU_HOVER, naik);
    } else {
      // Cadangan bila fungsi hover tidak tersedia di versi Motion yang dipakai.
      document.querySelectorAll(KARTU_HOVER).forEach(function (el) {
        var turun = null;
        el.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') { turun = naik(el); } });
        el.addEventListener('pointerleave', function () { if (turun) { turun(); turun = null; } });
      });
    }

    // Umpan balik saat kartu ditekan atau diketuk.
    if (M.press) {
      M.press(KARTU_HOVER, function (el) {
        M.animate(el, { scale: 0.97 }, { duration: 0.12 });
        return function () {
          var sedangHover = el.matches(':hover');
          M.animate(el, { scale: sedangHover ? 1.02 : 1 }, pegas);
        };
      });
    }
  }, 'hover kartu');

  /* ---------- 5. Slide sorotan: animasi saat slide berganti ---------- */
  // Dipanggil dari skrip slide di beranda setiap kali slide aktif berganti.
  window.sxSlideAktif = function (slide) {
    coba(function () {
      if (!slide) { return; }
      var kata = slide._kata || [];
      if (punyaGsap && kata.length) {
        gsap.fromTo(kata, { yPercent: 115, opacity: 0 }, { yPercent: 0, opacity: 1, duration: 0.7, ease: 'power3.out', stagger: 0.05, overwrite: true });
      }
      if (punyaMotion) {
        var sisa = slide.querySelectorAll('.sx-kicker, p, .sx-cta');
        M.animate(sisa, { opacity: [0, 1], y: [14, 0] }, { duration: 0.6, delay: M.stagger ? M.stagger(0.08, { startDelay: 0.15 }) : 0.15 });
      }
    }, 'slide');
  };

  // Slide pertama: elemen pendukung masuk saat halaman dibuka (judulnya ditangani ScrollTrigger di atas).
  coba(function () {
    var pertama = document.querySelector('.sx-slide');
    if (pertama && punyaMotion) {
      var sisa = pertama.querySelectorAll('.sx-kicker, p, .sx-cta');
      M.animate(sisa, { opacity: [0, 1], y: [14, 0] }, { duration: 0.7, delay: M.stagger ? M.stagger(0.08, { startDelay: 0.35 }) : 0.35 });
    }
  }, 'slide pertama');

  /* ---------- 6. Selesai: hitung ulang posisi setelah font dan gambar dimuat ---------- */
  selesai();
  if (punyaGsap) {
    var segarkan = function () { ST.refresh(); };
    window.addEventListener('load', segarkan);
    if (document.fonts && document.fonts.ready) { document.fonts.ready.then(segarkan); }
  }
})();
