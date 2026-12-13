<?php
$db = new Database();
$id = (int) ($_GET["id"] ?? 0);
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $db->query("UPDATE artikel SET judul = ?, isi = ? WHERE id = ?", "ssi", trim($_POST["judul"]), trim($_POST["isi"]), $id);
    header("Location: " . BASE_URL . "/artikel/index");
    exit;
}
$row = $db->query("SELECT * FROM artikel WHERE id = ?", "i", $id)->fetch_assoc();
if (!$row) {
    echo "<p>Artikel tidak ditemukan.</p>";
    return;
}
echo "<h2>Ubah Artikel</h2>";
$form = new Form("Perbarui");
$form->addField("judul", "Judul", "text", $row["judul"]);
$form->addField("isi", "Isi", "textarea", $row["isi"]);
$form->displayForm();
