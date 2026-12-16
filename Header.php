<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Modular PHP OOP</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .layout { display: flex; gap: 20px; margin-top: 15px; }
        nav { width: 200px; background: #f4f4f4; padding: 15px; border-radius: 5px; }
        nav a { display: block; margin-bottom: 10px; text-decoration: none; color: #333; font-weight: bold; }
        main { flex: 1; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        footer { margin-top: 20px; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <header><h1>Aplikasi Modular PHP OOP</h1></header>
    <div class="layout">
        <?php include __DIR__ . "/sidebar.php"; ?>
        <main>
