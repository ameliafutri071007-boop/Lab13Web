<?php
$db = new Database();
$conn = $db->getConnection();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    echo '<h2>ID artikel tidak valid.</h2>';
    return;
}

$pesan = '';
$stmt = $conn->prepare('SELECT id, judul, isi FROM artikel WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    echo '<h2>Artikel tidak ditemukan.</h2>';
    return;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    if ($judul === '' || $isi === '') {
        $pesan = 'Judul dan isi artikel wajib diisi.';
    } else {
        $update = $conn->prepare('UPDATE artikel SET judul = ?, isi = ? WHERE id = ?');
        $update->bind_param('ssi', $judul, $isi, $id);
        if ($update->execute()) {
            header('Location: /lab10_php_oop/artikel/index');
            exit;
        }
        $pesan = 'Artikel gagal diperbarui.';
        error_log($update->error);
    }
    $data['judul'] = $judul;
    $data['isi'] = $isi;
}
?>
<h2>Ubah Artikel</h2>
<?php if ($pesan): ?><p role="alert"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<form method="post" action="">
    <p><label for="judul">Judul</label><br>
    <input id="judul" type="text" name="judul" maxlength="255" required value="<?= htmlspecialchars($data['judul'], ENT_QUOTES, 'UTF-8') ?>"></p>
    <p><label for="isi">Isi</label><br>
    <textarea id="isi" name="isi" rows="6" required><?= htmlspecialchars($data['isi'], ENT_QUOTES, 'UTF-8') ?></textarea></p>
    <button type="submit">Simpan Perubahan</button>
    <a href="/lab10_php_oop/artikel/index">Batal</a>
</form>
