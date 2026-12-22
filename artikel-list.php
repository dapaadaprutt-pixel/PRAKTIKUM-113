<?php
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli($config['host'], $config['username'], $config['password'], $config['db_name']);
    $conn->set_charset('utf8mb4');

    $keyword = trim((string)($_GET['q'] ?? ''));
    $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    $page = ($page && $page > 0) ? $page : 1;
    $perPage = 5;
    $offset = ($page - 1) * $perPage;
    $like = '%' . $keyword . '%';

    $count = $conn->prepare('SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ? OR isi LIKE ?');
    $count->bind_param('ss', $like, $like);
    $count->execute();
    $total = (int)$count->get_result()->fetch_assoc()['total'];
    $count->close();

    $stmt = $conn->prepare('SELECT id, judul, isi FROM artikel WHERE judul LIKE ? OR isi LIKE ? ORDER BY id DESC LIMIT ? OFFSET ?');
    $stmt->bind_param('ssii', $like, $like, $perPage, $offset);
    $stmt->execute();
    $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $conn->close();

    echo json_encode([
        'success' => true,
        'data' => $items,
        'pagination' => [
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => (int)ceil($total / $perPage)
        ]
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan saat mengambil data.']);
}
