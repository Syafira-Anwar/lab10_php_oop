<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    (new Database())->query("INSERT INTO artikel (judul, isi) VALUES (?, ?)", "ss", trim($_POST["judul"]), trim($_POST["isi"]));
    header("Location: " . BASE_URL . "/artikel/index");
    exit;
}
echo "<h2>Tambah Artikel</h2>";
$form = new Form();
$form->addField("judul", "Judul");
$form->addField("isi", "Isi", "textarea");
$form->displayForm();
