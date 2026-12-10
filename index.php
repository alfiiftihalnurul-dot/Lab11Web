<?php
// Session harus dimulai sebelum template atau output HTML.
session_start();

require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Auth.php';

// Mendapatkan PATH_INFO. Fallback REQUEST_URI membantu konfigurasi Apache tertentu.
$path = $_SERVER['PATH_INFO'] ?? '';
if ($path === '' || $path === '/') {
    $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $basePath = '/lab10lanjutan';
    if (strpos($requestPath, $basePath) === 0) {
        $path = substr($requestPath, strlen($basePath));
    } else {
        $path = '/barang/list';
    }
}

$segments = array_values(array_filter(explode('/', trim($path, '/')), 'strlen'));
$module = $segments[0] ?? 'barang';
$page = $segments[1] ?? 'list';
$routeKey = $module . '/' . $page;

// Whitelist route. Route Praktikum 10 dipertahankan dan route Praktikum 11 ditambahkan.
$routes = [
    'barang/list' => __DIR__ . '/module/barang/list.php',
    'barang/add' => __DIR__ . '/module/barang/add.php',
    'barang/edit' => __DIR__ . '/module/barang/edit.php',
    'barang/delete' => __DIR__ . '/module/barang/delete.php',
    'barang/cek_koneksi' => __DIR__ . '/module/barang/cek_koneksi.php',
    'artikel/index' => __DIR__ . '/module/artikel/index.php',
    'artikel/tambah' => __DIR__ . '/module/artikel/tambah.php',
    'artikel/ubah' => __DIR__ . '/module/artikel/ubah.php',
    'auth/register' => __DIR__ . '/module/auth/register.php',
    'auth/login' => __DIR__ . '/module/auth/login.php',
    'auth/logout' => __DIR__ . '/module/auth/logout.php',
    'dashboard/index' => __DIR__ . '/module/dashboard/index.php',
    'admin/kelola' => __DIR__ . '/module/admin/kelola.php',
];

// Semua operasi perubahan data dan dashboard memerlukan login.
$protectedRoutes = [
    'dashboard/index',
    'barang/add',
    'barang/edit',
    'barang/delete',
    'artikel/tambah',
    'artikel/ubah',
];

if (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}

if ($routeKey === 'admin/kelola') {
    Auth::requireRole('admin');
}

include __DIR__ . '/template/header.php';

if (isset($routes[$routeKey]) && is_file($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo '<h2>404 - Modul atau halaman tidak ditemukan</h2>';
}

include __DIR__ . '/template/footer.php';
