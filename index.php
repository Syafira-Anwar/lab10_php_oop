<?php
ob_start(); // supaya header() di modul tetap jalan setelah header.php disertakan
session_set_cookie_params(["httponly" => true, "samesite" => "Lax"]);
session_start();

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";

function e($text)
{
    return htmlspecialchars($text ?? "", ENT_QUOTES, "UTF-8");
}

$segments = array_values(array_filter(explode("/", trim($_SERVER["PATH_INFO"] ?? "", "/"))));
$routeKey = ($segments[0] ?? "artikel") . "/" . ($segments[1] ?? "index");

// whitelist route
$routes = [
    "artikel/index", "artikel/tambah", "artikel/ubah", "artikel/hapus",
    "auth/register", "auth/login", "auth/logout",
    "dashboard/index", "dashboard/profil",
    "admin/kelola"
];
$protectedRoutes = [
    "artikel/tambah", "artikel/ubah", "artikel/hapus",
    "dashboard/index", "dashboard/profil"
];

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}
if ($routeKey === "admin/kelola") {
    Auth::requireRole("admin");
}

include __DIR__ . "/template/header.php";
include __DIR__ . "/template/sidebar.php";

if (in_array($routeKey, $routes, true)) {
    require __DIR__ . "/module/" . $routeKey . ".php";
} else {
    http_response_code(404);
    echo "<h2>404 - Halaman tidak ditemukan</h2>";
}

include __DIR__ . "/template/footer.php";
