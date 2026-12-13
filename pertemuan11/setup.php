<?php
mysqli_report(MYSQLI_REPORT_OFF);
$conn = mysqli_connect("localhost", "root", "");
if (!$conn) {
    die("MySQL belum menyala: " . mysqli_connect_error());
}

$queries = [
    "CREATE DATABASE IF NOT EXISTS pweb_akademik",
    "USE pweb_akademik",
    "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nama VARCHAR(100) NOT NULL,
        username VARCHAR(50) NOT NULL UNIQUE,
        email VARCHAR(100) DEFAULT NULL,
        password VARCHAR(255) NOT NULL,
        role VARCHAR(20) NOT NULL DEFAULT 'user',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    "INSERT IGNORE INTO users (nama, username, email, password, role) VALUES
        ('Administrator', 'admin', 'admin@mail.com', '" . password_hash('admin123', PASSWORD_DEFAULT) . "', 'admin')"
];

foreach ($queries as $q) {
    if (mysqli_query($conn, $q)) {
        echo "OK: " . substr($q, 0, 50) . "...<br>";
    } else {
        echo "GAGAL: " . mysqli_error($conn) . "<br>";
    }
}
echo "<br><b>Selesai. Database pweb_akademik siap dipakai.</b>";