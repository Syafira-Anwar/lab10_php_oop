<?php
Auth::requireRole("admin");
$users = (new Database())->query("SELECT nama, email, role FROM users ORDER BY id");
?>
<h2>Kelola User (Admin)</h2>
<table>
    <tr><th>Nama</th><th>Email</th><th>Role</th></tr>
    <?php foreach ($users as $u): ?>
    <tr><td><?= e($u["nama"]) ?></td><td><?= e($u["email"]) ?></td><td><?= e($u["role"]) ?></td></tr>
    <?php endforeach; ?>
</table>
