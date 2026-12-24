<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../class/database.php';
require_once __DIR__ . '/../class/Auth.php';

if (!Auth::check()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Silakan login terlebih dahulu.']);
    exit;
}

try {
    $db = new Database();
    $conn = $db->getConnection();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';
        if ($action === 'delete') {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if (!$id) {
                http_response_code(400);
                echo json_encode(['success' => false, 'message' => 'ID artikel tidak valid.']);
                exit;
            }
            $stmt = $conn->prepare('DELETE FROM artikel WHERE id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            echo json_encode(['success' => $stmt->affected_rows > 0, 'message' => $stmt->affected_rows > 0 ? 'Artikel berhasil dihapus.' : 'Artikel tidak ditemukan.']);
            exit;
        }
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Aksi tidak dikenal.']);
        exit;
    }

    $page = max(1, (int)($_GET['page'] ?? 1));
    $limit = 5;
    $search = trim((string)($_GET['search'] ?? ''));
    $offset = ($page - 1) * $limit;

    if ($search !== '') {
        $like = '%' . $search . '%';
        $count = $conn->prepare('SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ? OR isi LIKE ?');
        $count->bind_param('ss', $like, $like);
        $count->execute();
        $total = (int)$count->get_result()->fetch_assoc()['total'];

        $stmt = $conn->prepare('SELECT id, judul, isi, created_at FROM artikel WHERE judul LIKE ? OR isi LIKE ? ORDER BY id DESC LIMIT ? OFFSET ?');
        $stmt->bind_param('ssii', $like, $like, $limit, $offset);
    } else {
        $total = (int)$conn->query('SELECT COUNT(*) AS total FROM artikel')->fetch_assoc()['total'];
        $stmt = $conn->prepare('SELECT id, judul, isi, created_at FROM artikel ORDER BY id DESC LIMIT ? OFFSET ?');
        $stmt->bind_param('ii', $limit, $offset);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $items[] = $row;
    }

    $totalPages = max(1, (int)ceil($total / $limit));
    echo json_encode([
        'success' => true,
        'data' => $items,
        'pagination' => [
            'page' => $page,
            'per_page' => $limit,
            'total' => $total,
            'total_pages' => $totalPages
        ]
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log('API artikel: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan saat mengambil data artikel.']);
}
