<?php
/**
 * ======================================================
 * CONFIG UTAMA APLIKASI
 * ======================================================
 */

/**
 * BASE URL & BASE PATH
 */
define('BASE_URL', 'http://localhost/uasdwo_dashboard/');
define('BASE_PATH', __DIR__);

/**
 * ======================================================
 * KONFIGURASI DATABASE
 * ======================================================
 */
define('DB_HOST', 'localhost');
define('DB_USER', 'root');          // default XAMPP
define('DB_PASS', '');              // default XAMPP (kosong)
define('DB_NAME', 'whadventureworks');

/**
 * ======================================================
 * KONEKSI DATABASE (MySQLi)
 * ======================================================
 */
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

/**
 * CEK KONEKSI
 */
if ($conn->connect_error) {
    die('Koneksi database gagal: ' . $conn->connect_error);
}

/**
 * SET CHARACTER SET (PENTING UNTUK DATA)
 */
$conn->set_charset('utf8');

/**
 * ======================================================
 * HELPER FUNCTION (OPSIONAL TAPI DISARANKAN)
 * ======================================================
 */

/**
 * Base URL helper
 */
function base_url($path = '')
{
    return BASE_URL . ltrim($path, '/');
}