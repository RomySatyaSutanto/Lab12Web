<?php $user = Auth::user(); ?>
<h2>Dashboard & Profil Pengguna</h2>
<p>Selamat datang, <strong><?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></strong>.</p>
<ul>
    <li><strong>Nama:</strong> <?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?></li>
    <li><strong>Email:</strong> <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></li>
    <li><strong>Role:</strong> <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></li>
</ul>
<a href="/lab10_php_oop/auth/logout">Logout</a>
