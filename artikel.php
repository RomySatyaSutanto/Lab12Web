<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $db = new Database();

    // 1. METHOD GET: Ambil semua data artikel
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $data = $db->getAllArtikel();
        echo json_encode([
            'success' => true,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // 2. METHOD POST: Tambah artikel baru (Wajib Login)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $isLoggedIn = !empty($_SESSION['user']) || !empty($_SESSION['is_login']) || !empty($_SESSION['user_id']) || !empty($_SESSION['login']);

        if (!$isLoggedIn) {
            http_response_code(401);
            echo json_encode([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu'
            ]);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $judul = trim($input['judul'] ?? '');
        $isi = trim($input['isi'] ?? '');

        if ($judul === '' || $isi === '') {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Judul dan isi wajib diisi'
            ]);
            exit;
        }

        $newId = $db->insertArtikel($judul, $isi);
        if ($newId) {
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Artikel berhasil ditambahkan',
                'id' => $newId
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Gagal menyimpan artikel'
            ]);
        }
        exit;
    }

    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method tidak diizinkan'
    ]);

} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Terjadi kesalahan pada server'
    ]);
}
