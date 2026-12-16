<?php
require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();
    echo "Koneksi database berhasil.<br>";
    
    $db->insertUser("Romy Satya", "romysatya3@gmail.com");
    $users = $db->getAllUsers();
    echo "<pre>";
    print_r($users);
    echo "</pre>";
} catch (RuntimeException $e) {
    echo $e->getMessage();
}
?>
