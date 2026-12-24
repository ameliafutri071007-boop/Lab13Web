-- Jalankan pada database latihan_oop melalui phpMyAdmin > SQL.
CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    isi TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Data contoh hanya ditambahkan jika tabel masih kosong.
INSERT INTO artikel (judul, isi)
SELECT * FROM (
    SELECT 'Belajar PHP' AS judul, 'Pengenalan dasar pemrograman PHP.' AS isi
    UNION ALL SELECT 'Belajar MySQL', 'Mengenal database MySQL.'
    UNION ALL SELECT 'Belajar HTML', 'Membuat halaman web dengan HTML.'
    UNION ALL SELECT 'Belajar CSS', 'Mengatur tampilan halaman web.'
    UNION ALL SELECT 'Belajar JavaScript', 'Mengenal JavaScript untuk web.'
    UNION ALL SELECT 'Belajar AJAX', 'Mengambil data tanpa reload halaman.'
    UNION ALL SELECT 'Belajar Fetch API', 'Menggunakan Fetch API.'
    UNION ALL SELECT 'Belajar Pagination', 'Membagi data menjadi beberapa halaman.'
    UNION ALL SELECT 'Belajar Debugging', 'Mencari dan memperbaiki kesalahan.'
    UNION ALL SELECT 'Belajar Testing', 'Menguji fungsi aplikasi web.'
) AS contoh
WHERE NOT EXISTS (SELECT 1 FROM artikel);
