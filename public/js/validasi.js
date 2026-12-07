/* Validasi formulir Sehatara.
   Menggantikan tanda peringatan bawaan browser ("Please fill out this field") dengan pesan
   spesifik berbahasa Indonesia yang tampil di bawah kolom yang bermasalah. */
(function () {
  'use strict';

  function escapeId(id) {
    return window.CSS && CSS.escape ? CSS.escape(id) : id.replace(/([^\w-])/g, '\\$1');
  }

  function bersih(node) {
    var salinan = node.cloneNode(true);
    salinan.querySelectorAll('input, select, textarea, button, [hidden], .sr-only').forEach(function (n) {
      n.parentNode.removeChild(n);
    });
    return salinan.textContent.replace(/\s+/g, ' ').replace(/\*/g, '').trim();
  }

  // Nama kolom diambil dari label. Jika tidak ada, dari aria-label atau placeholder.
  function namaKolom(el) {
    var eksplisit = el.getAttribute('data-label');
    if (eksplisit) { return eksplisit; }
    var label = el.id ? document.querySelector('label[for="' + escapeId(el.id) + '"]') : null;
    if (!label) { label = el.closest('label'); }
    if (label) {
      var t = bersih(label);
      if (t) { return t; }
    }
    return el.getAttribute('aria-label') || el.getAttribute('placeholder') || 'Isian ini';
  }

  function pesan(el) {
    var v = el.validity;
    var nama = namaKolom(el);
    var kecil = nama.charAt(0).toLowerCase() + nama.slice(1);
    var tipe = (el.getAttribute('type') || el.tagName).toLowerCase();

    if (v.valueMissing) {
      if (el.tagName === 'SELECT') { return 'Pilih ' + kecil + ' dari daftar terlebih dahulu.'; }
      if (tipe === 'checkbox' || tipe === 'radio') { return 'Centang ' + kecil + ' untuk melanjutkan.'; }
      if (tipe === 'file') { return 'Pilih ' + kecil + ' terlebih dahulu.'; }
      if (tipe === 'date') { return nama + ' belum dipilih. Pilih tanggal dari kalender.'; }
      if (tipe === 'email') { return nama + ' belum diisi. Masukkan alamat email yang aktif, misalnya nama@email.com.'; }
      if (tipe === 'password') { return nama + ' belum diisi. Masukkan ' + kecil + ' Anda.'; }
      if (tipe === 'tel') { return nama + ' belum diisi. Contoh: 081234567890.'; }
      if (tipe === 'number') { return nama + ' belum diisi. Masukkan angka.'; }
      return nama + ' belum diisi. Silakan isi terlebih dahulu.';
    }
    if (v.typeMismatch) {
      if (tipe === 'email') { return 'Format email belum benar. Contoh: nama@email.com.'; }
      if (tipe === 'url') { return 'Format tautan belum benar. Contoh: https://www.contoh.com.'; }
      return nama + ' belum sesuai format yang diminta.';
    }
    if (v.tooShort) { return nama + ' minimal ' + el.minLength + ' karakter. Saat ini ' + el.value.length + ' karakter.'; }
    if (v.tooLong) { return nama + ' maksimal ' + el.maxLength + ' karakter.'; }
    if (v.rangeUnderflow) { return nama + ' minimal ' + el.min + '.'; }
    if (v.rangeOverflow) { return nama + ' maksimal ' + el.max + '.'; }
    if (v.stepMismatch) { return nama + ' harus berupa kelipatan ' + el.step + '.'; }
    if (v.patternMismatch) { return el.getAttribute('data-pesan') || nama + ' belum sesuai format yang diminta.'; }
    if (v.badInput) { return nama + ' harus diisi dengan angka yang benar.'; }
    if (v.customError) { return el.getAttribute('data-galat') || nama + ' belum sesuai. Periksa kembali isian ini.'; }
    return nama + ' belum benar. Periksa kembali isian ini.';
  }

  function tampil(el, teks) {
    var galat = el._vldGalat;
    if (!galat) {
      galat = document.createElement('p');
      galat.className = 'vld-galat';
      galat.setAttribute('role', 'alert');
      galat.id = 'galat-' + (el.id || el.name || 'isian').replace(/[^\w-]/g, '-') + '-' + Math.random().toString(36).slice(2, 7);
      el._vldGalat = galat;
    }
    galat.textContent = teks;
    el.classList.add('is-invalid');
    el.setAttribute('aria-invalid', 'true');
    el.setAttribute('aria-describedby', galat.id);

    if (!galat.parentNode) {
      var terlihat = el.offsetParent !== null;
      if (!terlihat) {
        // Kolom tersembunyi: pesannya ditaruh di atas formulir supaya tidak diam-diam menghalangi kirim.
        if (el.form) { el.form.insertBefore(galat, el.form.firstChild); }
        else { el.insertAdjacentElement('afterend', galat); }
      } else {
        var kotak = el.closest('.field');
        if (kotak) { kotak.appendChild(galat); }
        else { (el.closest('label') || el).insertAdjacentElement('afterend', galat); }
      }
    }
  }

  function bersihkan(el) {
    el.classList.remove('is-invalid');
    el.removeAttribute('aria-invalid');
    el.removeAttribute('aria-describedby');
    if (el._vldGalat && el._vldGalat.parentNode) { el._vldGalat.parentNode.removeChild(el._vldGalat); }
    el._vldGalat = null;
  }

  // Saat browser menemukan isian belum benar: tahan tanda peringatan bawaannya, lalu tampilkan pesan kita.
  document.addEventListener('invalid', function (e) {
    var el = e.target;
    if (!el || el.disabled || !el.willValidate) { return; }
    e.preventDefault();

    var form = el.form;
    var pertama = false;
    if (form && !form._vldKirim) {
      form._vldKirim = true;
      pertama = true;
      setTimeout(function () { form._vldKirim = false; }, 0);
      form.querySelectorAll('.is-invalid').forEach(function (f) {
        if (f.validity.valid) { bersihkan(f); }
      });
    }
    tampil(el, pesan(el));

    if (pertama && el.offsetParent !== null) {
      el.focus();
      el.scrollIntoView({ block: 'center', behavior: 'smooth' });
    }
  }, true);

  // Pesan ikut diperbarui saat pengguna mengetik, dan hilang begitu isiannya benar.
  function perbaruiSetelahUbah(el) {
    var cocok = el.getAttribute('data-cocok');
    if (cocok) {
      var asal = document.querySelector(cocok);
      el.setCustomValidity(asal && asal.value !== el.value ? (el.getAttribute('data-galat') || 'Isian ini belum sama.') : '');
    }
    if (el.validity.valid) {
      if (el._vldGalat) { bersihkan(el); }
      else if (el.classList.contains('is-invalid')) {
        el.classList.remove('is-invalid');
        el.removeAttribute('aria-invalid');
      }
    } else if (el._vldGalat) {
      tampil(el, pesan(el));
    }
  }

  ['input', 'change'].forEach(function (jenis) {
    document.addEventListener(jenis, function (e) {
      var el = e.target;
      if (!el || !el.willValidate) { return; }
      perbaruiSetelahUbah(el);
    }, true);
  });
})();
