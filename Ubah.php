<?php
$db = new Database();
$id = (int)($_GET['id'] ?? 0);
$artikel = $db->getArtikelById($id);

if (!$artikel) {
    echo "<p>Artikel tidak ditemukan.</p>";
    return;
}

$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi wajib diisi!";
    } else {
        if ($db->updateArtikel($id, $judul, $isi)) {
            header("Location: /lab10_php_oop/artikel/index");
            exit;
        } else {
            $pesan = "Gagal mengubah artikel.";
        }
    }
}

$form = new Form("", "Update Artikel");
$form->addField("judul", "Judul Artikel", "text", [], true, $artikel['judul']);
$form->addField("isi", "Isi Artikel", "textarea", [], true, $artikel['isi']);
?>

<h2>Ubah Artikel</h2>
<?php if ($pesan): ?><p style="color:red;"><?= htmlspecialchars($pesan) ?></p><?php endif; ?>
<?php $form->displayForm(); ?>
