// Riwayat hasil cek kesehatan. Disimpan di browser pengunjung (localStorage),
// tanpa akun dan tanpa dikirim ke server. Hanya PDF yang dibuat server dari data yang dikirim.
(function () {
  var KUNCI = 'sehatku-riwayat', MAKS = 50;

  function baca() {
    try { var d = JSON.parse(localStorage.getItem(KUNCI) || '[]'); return Array.isArray(d) ? d : []; }
    catch (e) { return []; }
  }
  function tulis(list) {
    try { localStorage.setItem(KUNCI, JSON.stringify(list.slice(0, MAKS))); return true; }
    catch (e) { return false; }
  }
  function panel() { return document.getElementById('riwayat-panel'); }
  function cfg(nama) {
    var p = panel();
    try { return p ? JSON.parse(p.dataset[nama] || '{}') : {}; } catch (e) { return {}; }
  }
  function el(tag, cls, teks) {
    var e = document.createElement(tag);
    if (cls) e.className = cls;
    if (teks !== undefined) e.textContent = teks;
    return e;
  }
  function status(teks) {
    var s = document.getElementById('rp-status');
    if (s) s.textContent = teks || '';
  }
  function waktuTeks(iso) {
    var d = new Date(iso);
    if (isNaN(d)) return '';
    return d.toLocaleString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
  }

  window.riwayatSimpan = function (jenis, p) {
    var list = baca();
    list.unshift({
      id: Date.now().toString(36) + Math.random().toString(36).slice(2, 7),
      jenis: jenis, judul: p.judul, ringkasan: p.ringkasan || '', data: p.data || {},
      waktu: new Date().toISOString()
    });
    var ok = tulis(list);
    render();
    return ok;
  };

  // Dipanggil setelah hasil dihitung: menampilkan tombol simpan dengan data hasil itu.
  window.siapSimpan = function (jenis, p) {
    var b = document.getElementById('simpan-' + jenis);
    if (!b) return;
    b.dataset.hasil = JSON.stringify(p);
    b.dataset.jenis = jenis;
    b.disabled = false;
    b.textContent = 'Simpan ke riwayat';
    b.hidden = false;
  };

  window.simpanDariTombol = function (b) {
    var p = null;
    try { p = JSON.parse(b.dataset.hasil || 'null'); } catch (e) { p = null; }
    if (!p) return;
    var ok = riwayatSimpan(b.dataset.jenis, p);
    b.textContent = ok ? 'Tersimpan di riwayat' : 'Gagal menyimpan, penyimpanan browser penuh';
    b.disabled = ok;
    status(ok ? 'Hasil tersimpan. Anda bisa mengunduhnya sebagai PDF di bagian Riwayat hasil saya.' : '');
  };

  function hapus(id) {
    tulis(baca().filter(function (x) { return x.id !== id; }));
    render();
  }

  function hapusSemua() {
    if (!confirm('Hapus semua riwayat hasil di browser ini?')) return;
    tulis([]);
    render();
  }

  function kartu(it, nama, label) {
    var a = el('article', 'card riwayat-item');
    var kepala = el('div', 'rp-kepala');
    kepala.appendChild(el('span', 'tag', nama[it.jenis] || it.jenis));
    kepala.appendChild(el('span', 'rp-waktu', waktuTeks(it.waktu)));
    a.appendChild(kepala);
    a.appendChild(el('h3', 'rp-judul', it.judul));
    if (it.ringkasan) a.appendChild(el('p', 'rev', it.ringkasan));

    var kunci = Object.keys(it.data || {});
    if (kunci.length) {
      var dl = el('dl', 'rp-data');
      kunci.forEach(function (k) {
        dl.appendChild(el('dt', '', label[k] || k));
        dl.appendChild(el('dd', '', String(it.data[k])));
      });
      a.appendChild(dl);
    }

    var aksi = el('div', 'rp-aksi-item');
    var unduh1 = el('button', 'btn btn-ghost btn-sm', 'Unduh PDF');
    unduh1.type = 'button';
    unduh1.onclick = function () { unduh([it]); };
    var hapus1 = el('button', 'link danger', 'Hapus');
    hapus1.type = 'button';
    hapus1.onclick = function () { hapus(it.id); };
    aksi.appendChild(unduh1);
    aksi.appendChild(hapus1);
    a.appendChild(aksi);
    return a;
  }

  function render() {
    var p = panel();
    if (!p) return;
    var list = baca(), nama = cfg('jenis'), label = cfg('labels');
    var daftar = document.getElementById('rp-daftar');
    daftar.textContent = '';
    list.forEach(function (it) { daftar.appendChild(kartu(it, nama, label)); });
    document.getElementById('rp-kosong').hidden = list.length > 0;
    document.getElementById('rp-jumlah').textContent = list.length ? list.length + ' hasil tersimpan' : '';
    document.getElementById('rp-unduh').disabled = list.length === 0;
    document.getElementById('rp-hapus-semua').disabled = list.length === 0;
  }

  window.unduhRiwayat = function (items) {
    var p = panel();
    if (!p || !items.length) return;
    var token = document.querySelector('meta[name="csrf-token"]');
    status('Menyiapkan PDF...');
    fetch(p.dataset.pdf, {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/pdf',
        'X-CSRF-TOKEN': token ? token.content : ''
      },
      body: JSON.stringify({
        items: items.map(function (it) {
          return { jenis: it.jenis, judul: it.judul, ringkasan: it.ringkasan || '', waktu: it.waktu || '', data: it.data || {} };
        })
      })
    })
      .then(function (r) { if (!r.ok) throw new Error(r.status); return r.blob(); })
      .then(function (blob) {
        var a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = 'riwayat-cek-kesehatan.pdf';
        document.body.appendChild(a);
        a.click();
        setTimeout(function () { URL.revokeObjectURL(a.href); a.remove(); }, 1000);
        status('PDF sudah diunduh.');
      })
      .catch(function () { status('PDF belum bisa dibuat. Coba lagi sebentar.'); });
  };

  function init() {
    if (!panel()) return;
    document.getElementById('rp-unduh').onclick = function () { unduhRiwayat(baca()); };
    document.getElementById('rp-hapus-semua').onclick = hapusSemua;
    render();
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
