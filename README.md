# Laporan Praktikum 13
## TESTING, DEBUGGING, EVALUASI PERFORMA DAN USABILITY SERTA PAGINATION DAN PENCARIAN DATA BERBASIS AJAX


## Identitas
- Mata Kuliah: Pemrograman Web
- Praktikum: 13
- Nama: Amelia Futri
- NIM: 312510348
- Program Studi: Teknik Informatika


## 2. Tujuan Praktikum
1. Menyusun skenario dan test case berdasarkan fungsi aplikasi.
2. Melakukan pengujian fungsional pada autentikasi, pengelolaan data, dan integrasi API.
3. Mengidentifikasi kesalahan melalui pesan error, log, Console, dan Network pada browser.
4. Melakukan perbaikan dan menguji ulang fungsi yang terdampak.
5. Mengukur performa minimal dua halaman serta mengidentifikasi peluang optimasi.
6. Mengevaluasi usability melalui skenario tugas pengguna.
7. Memahami dan menguji pagination serta pencarian data asynchronous menggunakan Fetch API/AJAX.

## 3. Deskripsi Aplikasi
Praktikum ini menggunakan aplikasi Lab10Web yang telah dibuat pada praktikum sebelumnya, bukan membangun aplikasi baru. Aplikasi menjadi objek pengujian untuk memeriksa fungsi autentikasi, halaman yang dilindungi, pengelolaan data, serta integrasi API apabila tersedia.
Materi tambahan pada modul membahas pagination dan pencarian artikel berbasis AJAX. Contoh modul menggunakan tabel artikel dengan kolom id, judul, dan isi. Nama tabel, kolom, URL, serta struktur folder harus disesuaikan dengan implementasi proyek yang digunakan.

## 4. Langkah-Langkah Praktikum
5.1 Persiapan lingkungan
1. Jalankan Apache dan MySQL/MariaDB melalui XAMPP.
2. Buka proyek Lab10Web melalui Visual Studio Code.
3. Pastikan halaman utama dapat dibuka melalui browser menggunakan alamat localhost.
4. Pastikan database, tabel, dan data uji tersedia.
5. Siapkan akun uji. Jika aplikasi memiliki pembatasan role, siapkan akun administrator dan pengguna biasa.
6. Catat browser, versi browser, sistem operasi, server, dan database yang digunakan.
Dokumentasi: simpan screenshot XAMPP saat Apache/MySQL aktif dan halaman utama aplikasi.

5.2 Praktik A — Menyusun test case
1. Identifikasi fitur yang benar-benar tersedia pada aplikasi.
2. Susun minimal 10 test case yang mencakup login, logout, akses halaman, validasi form, CRUD, dan API.
3. Tuliskan langkah/data uji serta hasil yang diharapkan sebelum menjalankan pengujian.
4. Jangan memberi status PASS pada fitur yang belum diuji. Jika fitur tidak tersedia, tandai Tidak Relevan dan jelaskan alasannya.
Dokumentasi: screenshot daftar test case atau tabel pengujian pada laporan.

5.3 Praktik B — Menjalankan pengujian fungsional
1. Buka aplikasi dan login menggunakan akun uji.
2. Jalankan test case satu per satu sesuai urutan.
3. Gunakan data uji yang aman dan dapat dipulihkan.
4. Catat hasil aktual, status PASS/FAIL, waktu, serta nama file bukti screenshot atau respons API.
5. Jika gagal, catat langkah pemicu dan pesan error. Jangan langsung mengubah kode.
6. Setelah perbaikan, ulangi test case yang gagal dan test case lain yang mungkin terdampak (regression testing).
Dokumentasi: screenshot proses login, halaman data, form, pesan validasi, dan hasil operasi yang diuji.

5.4 Praktik C — Debugging dengan browser dan PHP
1. Buka halaman aplikasi lalu tekan F12. Jika tombol F12 tidak tersedia, klik kanan halaman → Inspect/Periksa.
2. Pilih tab Console dan ulangi tindakan yang sedang diperiksa. Amati error JavaScript, file gagal dimuat, atau peringatan.
3. Pilih tab Network. Aktifkan Preserve log bila diperlukan, lalu ulangi tindakan.
4. Periksa request yang gagal: URL, HTTP method, status code, payload, response, dan durasi.
5. Untuk endpoint API, pastikan response berupa JSON, bukan HTML atau redirect yang tidak diharapkan.
6. Periksa log PHP/web server sesuai konfigurasi. Pada lingkungan pengembangan, pencatatan error dapat diaktifkan sementara.
7. Reproduksi masalah, isolasi sumbernya, inspeksi bukti, rumuskan penyebab, lakukan perbaikan terkecil, lalu verifikasi kembali.
Catatan keamanan: jangan menampilkan detail error kepada pengguna di lingkungan produksi. Matikan display_errors setelah debugging.
Dokumentasi: screenshot Console, Network, pesan error/log (hapus informasi sensitif), dan hasil setelah perbaikan.

5.5 Praktik D — Audit performa halaman
1. Pilih minimal dua halaman, misalnya halaman login dan dashboard/daftar data.
2. Buka Developer Tools → Network, lalu reload halaman.
3. Catat jumlah request, transferred size, resource paling besar, dan request paling lambat.
4. Jalankan Lighthouse melalui Developer Tools jika tersedia. Pilih kategori Performance.
5. Lakukan pengukuran pada kondisi perangkat dan jaringan yang sama.
6. Pilih minimal dua peluang optimasi yang sesuai. Terapkan setidaknya satu perbaikan yang aman.
7. Ukur ulang dan bandingkan hasil sebelum-sesudah. Jangan mengarang nilai pengukuran.
Dokumentasi: screenshot tab Network dan hasil audit Lighthouse untuk kedua halaman, sebelum dan sesudah optimasi.

5.6 Praktik E — Evaluasi usability
1. Siapkan minimal tiga responden dengan kode R1, R2, dan R3.
2. Berikan akun/data uji dan minta responden mengerjakan tugas tanpa arahan langkah demi langkah.
3. Uji lima skenario: login, menemukan daftar data, menambah data, mengubah data, dan logout.
4. Catat keberhasilan, waktu (detik), kesalahan, serta komentar responden.
5. Minta responden mengisi enam pernyataan persepsi dengan skala 1–5.
6. Hitung rata-rata tiap pernyataan atau rata-rata keseluruhan. Jelaskan jumlah responden dan skala.
Catatan: instrumen ini adalah evaluasi kelas sederhana, bukan klaim pengukuran SUS standar. Tiga responden tidak mewakili seluruh populasi pengguna.
Dokumentasi: screenshot skenario/tampilan aplikasi. Jangan menampilkan nama lengkap atau data pribadi responden.

5.7 Materi tambahan — Pagination dan pencarian AJAX
1. Pastikan modul daftar data/artikel dan koneksi database sudah tersedia.
2. Sesuaikan struktur file contoh modul: api/artikel-list.php, assets/js/artikel-list.js, dan module/artikel/index.php.
3. Buat endpoint PHP yang mengirim JSON. Validasi parameter q dan page di sisi server.
4. Gunakan prepared statement untuk pencarian dan query data. Pagination menggunakan LIMIT dan OFFSET.
5. Siapkan elemen input pencarian, status, daftar artikel, dan navigasi halaman pada halaman daftar.
6. Buat JavaScript Fetch API untuk meminta data, memeriksa response.ok, membaca JSON, lalu memperbarui daftar dan pagination.
7. Terapkan debounce agar request tidak dikirim setiap kali pengguna mengetik terlalu cepat. Modul memberi contoh jeda 350 ms.
8. Saat kata kunci berubah, kembalikan currentPage ke 1.
9. Tampilkan data dari server menggunakan textContent agar teks tidak diperlakukan sebagai HTML.
10. Uji halaman pertama/berikutnya/sebelumnya, pencarian cocok/tidak cocok, input kosong, halaman akhir, dan request gagal.
Catatan penyesuaian: contoh modul mengasumsikan MySQLi tersedia melalui $db->conn dan tabel artikel memiliki id, judul, isi. Sesuaikan dengan proyek. Terapkan pemeriksaan sesi/otorisasi jika endpoint hanya boleh diakses setelah login.
Dokumentasi: screenshot daftar halaman pertama dan berikutnya, pencarian cocok/tidak cocok, Network request Fetch, serta response JSON.

## 5. Tabel Test Case Fungsional
Isi kolom hasil aktual dan status berdasarkan pengujian yang benar-benar dilakukan.

## 6. Tabel Pengujian AJAX
Uji tambahan berikut mengikuti skenario AJ-01 sampai AJ-08 pada modul.

## 7. Temuan Debugging dan Perbaikan
Catat minimal dua temuan yang benar-benar terlihat. Jika tidak ditemukan error, dokumentasikan risiko atau peluang perbaikan yang dapat dibuktikan.
Temuan 1 — Gejala: [isi]. Bukti: [nama screenshot]. Dugaan penyebab: [isi berdasarkan pemeriksaan]. Perbaikan: [isi]. Hasil uji ulang: [isi].
Temuan 2 — Gejala/risiko: [isi]. Bukti: [nama screenshot]. Dampak: [isi]. Rekomendasi/perbaikan: [isi]. Hasil verifikasi: [isi].
Jangan menyatakan suatu masalah telah diperbaiki jika belum melakukan perubahan dan pengujian ulang.

## 8. Hasil Audit Performa
Masukkan hasil pengukuran nyata dari Network dan Lighthouse. Bandingkan sebelum dan sesudah optimasi pada kondisi yang sama.
Halaman 1: [nama halaman]. Halaman 2: [nama halaman].
Optimasi yang dipilih: [misalnya kompresi gambar, pengurangan aset tidak terpakai, cache aset statis, optimasi query, atau pagination].
Analisis: [jelaskan perubahan indikator dan apakah optimasi memberi dampak].

## 9. Hasil Evaluasi Usability
Responden dicatat menggunakan kode R1–R3. Isi waktu, keberhasilan, dan komentar berdasarkan observasi.
Kuesioner skala 1–5: (1) navigasi mudah dipahami; (2) label menu/tombol mudah dipahami; (3) form mudah diisi dan memberi umpan balik; (4) tugas dapat diselesaikan tanpa banyak bantuan; (5) tampilan konsisten; (6) nyaman digunakan.
Rata-rata pernyataan = jumlah skor pernyataan dari seluruh responden ÷ jumlah responden. Rata-rata keseluruhan = jumlah seluruh skor ÷ (jumlah responden × 6).
Temuan yang paling menghambat: [isi]. Rekomendasi: [isi berdasarkan observasi].

## 10. Analisis dan Rekomendasi
Prioritaskan temuan yang menghambat tugas utama, menyebabkan data salah/hilang, atau berpotensi menimbulkan risiko keamanan.
Prioritas tinggi: [temuan dan dampak]. Rekomendasi: [perbaikan].
Prioritas sedang: [temuan dan dampak]. Rekomendasi: [perbaikan].
Prioritas rendah: [temuan dan dampak]. Rekomendasi: [perbaikan].

## 11. Jawaban Pertanyaan Refleksi
1. Apa perbedaan pengujian fungsional dan nonfungsional? Berikan contoh dari aplikasi Anda.
Jawaban: Pengujian fungsional memeriksa apakah fitur menghasilkan keluaran sesuai kebutuhan, contohnya login, logout, CRUD, validasi form, dan pemanggilan API. Pengujian nonfungsional memeriksa kualitas atau karakteristik aplikasi, seperti performa, kompatibilitas, keamanan dasar, dan usability. Contohnya mengukur waktu muat halaman serta mengamati apakah pengguna mudah menemukan menu.
2. Mengapa test case perlu memiliki hasil yang diharapkan dan hasil aktual?
Jawaban: Hasil yang diharapkan menjadi acuan perilaku yang benar, sedangkan hasil aktual menunjukkan apa yang benar-benar terjadi saat pengujian. Keduanya dibandingkan untuk menentukan PASS atau FAIL, menemukan ketidaksesuaian, dan menyediakan bukti yang dapat ditelusuri.
3. Bagaimana Anda membedakan masalah pada frontend, backend, database, dan API?
Jawaban: Periksa gejala dari browser dan alur request. Masalah frontend biasanya terlihat pada tampilan, event, atau Console JavaScript. Masalah backend dapat terlihat dari respons server, status 500, atau log PHP. Masalah database dapat ditelusuri melalui koneksi, query, struktur tabel, dan data yang tersimpan. Masalah API diperiksa melalui URL, method, parameter, status HTTP, serta format dan isi response pada Network. Pemeriksaan dilakukan berdasarkan bukti, bukan dugaan saja.
4. Mengapa error detail tidak sebaiknya ditampilkan kepada pengguna pada lingkungan produksi?
Jawaban: Detail error dapat membocorkan struktur aplikasi, lokasi file, query, konfigurasi, atau informasi internal lain. Di produksi, detail sebaiknya dicatat secara aman pada log, sedangkan pengguna menerima pesan umum yang tidak mengungkap informasi sensitif.
5. Apa indikator performa yang paling relevan untuk halaman yang Anda uji? Jelaskan alasannya.
Jawaban: Indikator yang relevan antara lain jumlah request, transferred size, resource terbesar, request paling lambat, dan skor Performance Lighthouse. Indikator tersebut membantu mengetahui banyaknya aset yang dimuat, ukuran data yang ditransfer, serta bagian yang berpotensi memperlambat halaman. Nilai aktual harus diisi dari hasil pengukuran aplikasi.
6. Temuan usability apa yang paling menghambat responden dan bagaimana Anda akan memperbaikinya?
Jawaban: Jawaban ini harus mengikuti hasil observasi responden. Contoh format: responden mengalami kesulitan pada [menu/form/tombol] karena [alasan yang diamati]. Perbaikan yang diusulkan adalah [memperjelas label, memperbaiki posisi navigasi, atau memberi pesan validasi yang lebih jelas]. Jangan memilih temuan tanpa bukti pengamatan.
7. Mengapa pengujian ulang diperlukan setelah perbaikan kode?
Jawaban: Pengujian ulang memastikan masalah sebelumnya benar-benar teratasi dan perubahan tidak menimbulkan kesalahan baru pada fungsi lain. Pengujian terhadap fungsi yang terdampak disebut regression testing.

## 13. Kesimpulan
Praktikum 13 membahas pemeriksaan kualitas aplikasi web melalui testing fungsional, debugging, audit performa, dan evaluasi usability. Materi tambahan memperluas pengujian pada pagination dan pencarian asynchronous menggunakan Fetch API/AJAX.
Kesimpulan akhir terhadap aplikasi harus disesuaikan dengan hasil pengujian yang benar-benar diperoleh. Setelah tabel test case, bukti debugging, pengukuran performa, dan observasi responden dilengkapi, tuliskan apakah fitur utama berjalan sesuai harapan, masalah yang ditemukan, hasil perbaikan dan pengujian ulang, serta rekomendasi peningkatan. Jangan menyatakan aplikasi lulus seluruh pengujian sebelum semua skenario diuji.

## 14. Referensi
Modul Praktikum 13. (2026). Testing, Debugging, Evaluasi Performa dan Usability serta Materi Tambahan Pagination dan Pencarian Data Berbasis AJAX. Program Studi S1 Teknik Informatika, Universitas Pelita Bangsa.
Duckett, J. (2014). HTML and CSS: Design and Build Websites. Wiley.
Flanagan, D. (2020). JavaScript: The Definitive Guide (7th ed.). O’Reilly Media.
Nixon, R. (2021). Learning PHP, MySQL & JavaScript (6th ed.). O’Reilly Media.
Chrome DevTools Documentation. https://developer.chrome.com/docs/devtools/
Lighthouse Documentation. https://developer.chrome.com/docs/lighthouse/
PHP Manual. https://www.php.net/manual/en/


## Daftar Dokumentasi Screenshot

- [ ] **01. Halaman Formulir Registrtasi** 
    ! [gambar](ss/registrasi.png.png)

- [ ] **02. Halaman Formulir login**
    ! [gambar](ss/login.png)

- [ ] **03. Daftar artikel halaman1**
    ! [gambar](ss/artikel1.png)
    ! [gambar](ss/artikel2.png)

- [ ] **04.Hasil pencarian dengan kata kunci yang cocok, misalnya PHP** 
    ! [gambar](ss/pencarian.png)

- [ ] **05. Halaman dashboard setelah login** 
    ! [gambar](ss/dashboard.png)

- [ ] **06.Hasil pencarian dengan kata kunci yang tidak tersedia**
      ! [gambar](ss/gagal.png)

- [ ] **07. png	F12 → Network → lakukan pencarian → tampilkan request AJAX** 
      ! [gambar](ss/network.png)


- [ ] **08. F12 → Console setelah pengujian** 
      ! [gambar](ss/console.png)

- [ ] **09. g	Hasil audit Lighthouse halaman artikel**
      ! [gambar](ss/lighthouse.png)

- [ ] **10. Form tambah artikel** 
    ! [gambar](ss/tambah1.png)
    ! [gambar](ss/tambah2.png)

- [ ] **11. Artikel setelah berhasil diedit**
     ! [gambar](ss/ubah1.png)
    ! [gambar](ss/ubah2.png)



## Struktur Folder Paket

```text
Laporan_Praktikum_13/
├── README.md
├── Laporan_Praktikum_13.docx
└── dokumentasi/
    └── README_DOKUMENTASI.txt
```


## Referensi
- Modul Praktikum 13. (2026). *Testing, Debugging, Evaluasi Performa dan Usability serta Materi Tambahan Pagination dan Pencarian Data Berbasis AJAX*. Program Studi S1 Teknik Informatika, Universitas Pelita Bangsa.
- Duckett, J. (2014). *HTML and CSS: Design and Build Websites*. Wiley.
- Flanagan, D. (2020). *JavaScript: The Definitive Guide* (7th ed.). O’Reilly Media.
- Nixon, R. (2021). *Learning PHP, MySQL & JavaScript* (6th ed.). O’Reilly Media.
- Chrome DevTools: https://developer.chrome.com/docs/devtools/
- Lighthouse: https://developer.chrome.com/docs/lighthouse/
- PHP Manual: https://www.php.net/manual/en/
