<?php
$db = new Database();

if (isset($_GET['hapus'])) {
    $idHapus = (int)$_GET['hapus'];
    $db->deleteArtikel($idHapus);
    header("Location: /lab10_php_oop/artikel/index");
    exit;
}

$dataArtikel = $db->getAllArtikel();
?>

<h2>Daftar Artikel</h2>
<a href="/lab10_php_oop/artikel/tambah">+ Tambah Artikel Baru</a>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Isi Artikel</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($dataArtikel as $row): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['judul']) ?></td>
            <td><?= htmlspecialchars($row['isi']) ?></td>
            <td>
                <a href="/lab10_php_oop/artikel/ubah?id=<?= $row['id'] ?>">Ubah</a> | 
                <a href="/lab10_php_oop/artikel/index?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
