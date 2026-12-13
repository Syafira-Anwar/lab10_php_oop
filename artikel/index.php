<?php $data = (new Database())->query("SELECT * FROM artikel ORDER BY id DESC"); ?>
<h2>Daftar Artikel</h2>
<table>
    <tr><th>Judul</th><th>Isi</th><?php if (Auth::check()): ?><th>Aksi</th><?php endif; ?></tr>
    <?php foreach ($data as $row): ?>
    <tr>
        <td><?= e($row["judul"]) ?></td>
        <td><?= nl2br(e($row["isi"])) ?></td>
        <?php if (Auth::check()): ?>
        <td>
            <a href="<?= BASE_URL ?>/artikel/ubah?id=<?= $row["id"] ?>">Ubah</a>
            <form method="post" action="<?= BASE_URL ?>/artikel/hapus">
                <input type="hidden" name="id" value="<?= $row["id"] ?>">
                <button type="submit">Hapus</button>
            </form>
        </td>
        <?php endif; ?>
    </tr>
    <?php endforeach; ?>
</table>
