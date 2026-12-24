<?php
$db = new Database();
$conn = $db->getConnection();
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');

    if ($judul === '' || $isi === '') {
        $pesan = 'Judul dan isi artikel wajib diisi.';
    } else {
        $stmt = $conn->prepare('INSERT INTO artikel (judul, isi) VALUES (?, ?)');
        $stmt->bind_param('ss', $judul, $isi);
        if ($stmt->execute()) {
            header('Location: /lab10_php_oop/artikel/index');
            exit;
        }
        $pesan = 'Artikel gagal disimpan.';
        error_log($stmt->error);
    }
}
?>
<h2>Tambah Artikel</h2>
<?php if ($pesan): ?><p role="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<form method="post" action="">
    <p><label for="judul">Judul</label><br>
    <input id="judul" type="text" name="judul" maxlength="255" required value="<?= htmlspecialchars($_POST['judul'] ?? '', ENT_QUOTES, 'UTF-8') ?>"></p>
    <p><label for="isi">Isi</label><br>
    <textarea id="isi" name="isi" rows="6" required><?= htmlspecialchars($_POST['isi'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea></p>
    <button type="submit">Simpan</button>
    <a href="/lab10_php_oop/artikel/index">Batal</a>
</form>
