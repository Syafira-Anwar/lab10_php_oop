<?php
$pesan = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $db = new Database();
        $user = $db->findUserByEmail(trim($_POST["email"] ?? ""));
        if ($user && password_verify($_POST["password"] ?? "", $user["password_hash"])) {
            session_regenerate_id(true);
            unset($user["password_hash"]); // hash tidak ikut disimpan di session
            $_SESSION["user"] = $user;
            header("Location: " . BASE_URL . "/dashboard/index");
            exit;
        }
        $pesan = "Email atau password tidak sesuai.";
    } catch (Throwable $ex) {
        error_log($ex->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}
?>
<h2>Login</h2>
<p><?= e($pesan) ?></p>
<form method="post">
    <label>Email</label><input type="email" name="email" required>
    <label>Password</label><input type="password" name="password" required>
    <button type="submit">Login</button>
</form>
<p><a href="<?= BASE_URL ?>/auth/register">Belum punya akun? Registrasi</a></p>
