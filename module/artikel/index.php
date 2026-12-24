<section class="artikel-page">
    <h2>Daftar Artikel</h2>
    <p>Gunakan kolom pencarian untuk mencari judul atau isi artikel tanpa memuat ulang halaman.</p>
    <p><a href="/lab10_php_oop/artikel/tambah">+ Tambah Artikel</a></p>

    <label for="searchArtikel">Cari artikel</label>
    <input type="search" id="searchArtikel" placeholder="Ketik judul atau isi artikel..." autocomplete="off">

    <p id="statusArtikel" role="status" aria-live="polite">Memuat artikel...</p>
    <div style="overflow-x:auto">
        <table border="1" cellpadding="8" cellspacing="0" width="100%">
            <thead>
                <tr><th>No.</th><th>Judul</th><th>Isi</th><th>Tanggal</th><th>Aksi</th></tr>
            </thead>
            <tbody id="daftarArtikel">
                <tr><td colspan="5">Memuat data...</td></tr>
            </tbody>
        </table>
    </div>
    <div id="paginationArtikel" style="margin-top:15px; display:flex; gap:8px; align-items:center; flex-wrap:wrap"></div>
</section>
<script src="/lab10_php_oop/assets/js/artikel-list.js" defer></script>
