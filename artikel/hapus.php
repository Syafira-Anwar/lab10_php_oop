<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    (new Database())->query("DELETE FROM artikel WHERE id = ?", "i", (int) ($_POST["id"] ?? 0));
}
header("Location: " . BASE_URL . "/artikel/index");
exit;
