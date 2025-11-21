<?php
$host = 'localhost';
$dbname = 'db_mahasiswa';
$username = 'root';
$password = 'alit0099'; // change if needed

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Koneksi gagal: ' . $e->getMessage());
}
?>
