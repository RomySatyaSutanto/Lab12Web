<?php
require_once __DIR__ . '/class/Form.php';

$form = new Form("", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], true);
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], true);
$form->addField("pass", "Password", "password", [], true);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", ["L" => "Laki-laki", "P" => "Perempuan"], true, "L");
$form->addField("agama", "Agama", "select", ["Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik", "Hindu" => "Hindu", "Budha" => "Budha"], true, "Islam");
$form->addField("hobi", "Hobi", "checkbox", ["Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], false, "Cikarang, Bekasi");
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Form Mahasiswa</title></head>
<body>
    <h2>Form Input Mahasiswa (Latihan 2)</h2>
    <?php $form->displayForm(); ?>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <hr>
        <h3>Hasil Input Form:</h3>
        <ul>
            <li>Nama: <?= htmlspecialchars($_POST['nama'] ?? '') ?></li>
            <li>Tanggal Lahir: <?= htmlspecialchars($_POST['tgl_lahir'] ?? '') ?></li>
            <li>Jenis Kelamin: <?= htmlspecialchars($_POST['jenis_kelamin'] ?? '') ?></li>
            <li>Agama: <?= htmlspecialchars($_POST['agama'] ?? '') ?></li>
            <li>Hobi: <?= isset($_POST['hobi']) ? htmlspecialchars(implode(", ", $_POST['hobi'])) : '-' ?></li>
            <li>Alamat: <?= htmlspecialchars($_POST['alamat'] ?? '') ?></li>
        </ul>
    <?php endif; ?>
</body>
</html>
