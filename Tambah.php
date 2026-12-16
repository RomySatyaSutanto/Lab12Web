<?php
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul === "" || $isi === "") {
        $pesan = "Judul dan isi wajib diisi!";
    } else {
        $db = new Database();
        if ($db->insertArtikel($judul, $isi)) {
            header("Location: /lab10_php_oop/artikel/index");
            exit;
        } else {
            $pesan = "Gagal menyimpan artikel.";
        }
    }
}

$form = new Form("", "Simpan Artikel");
$form->addField("judul", "Judul Artikel", "text", [], true);
$form->addField("isi", "Isi Artikel", "textarea", [], true);
?>

<h2>Tambah Artikel</h2>
<?php if ($pesan): ?><p style="color:red;"><?= htmlspecialchars($pesan) ?></p><?php endif; ?>
<?php $form->displayForm(); ?>
