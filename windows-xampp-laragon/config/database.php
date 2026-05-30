<?php

declare(strict_types=1);

function db(): mysqli
{
    static $conn = null;

    if ($conn instanceof mysqli) {
        return $conn;
    }

    mysqli_report(MYSQLI_REPORT_OFF);

    $host = '127.0.0.1';
    $user = 'root';
    $pass = '';
    $dbNames = ['perpustakaan_db', 'perpustakaan'];
    $port = 3306;

    foreach ($dbNames as $name) {
        $try = @new mysqli($host, $user, $pass, $name, $port);
        if ($try->connect_errno) {
            continue;
        }

        $check = $try->query("SHOW TABLES LIKE 'users'");
        $hasUsers = $check && $check->num_rows > 0;
        if ($check instanceof mysqli_result) {
            $check->free();
        }

        if ($hasUsers) {
            $try->set_charset('utf8mb4');
            $conn = $try;
            return $conn;
        }

        $try->close();
    }

    http_response_code(500);
    exit(
        "Koneksi database gagal. " .
        "Pastikan MySQL XAMPP/Laragon aktif di port 3306 dan tabel users tersedia di database perpustakaan_db/perpustakaan."
    );
}
