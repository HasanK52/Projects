<?php
// Hataları göster (Geliştirme aşamasında önerilir)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Veritabanı bağlantısı
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "raxwebserver";

$conn = new mysqli($servername, $username, $password, $dbname);

// Bağlantı kontrolü
if ($conn->connect_error) {
    die("Bağlantı hatası: " . $conn->connect_error);
}

// Verileri elle tanımla
$rol = "admin";
$email = "qwe@gmail.com";
$plain_password = "qwe";

// Şifreyi hashle
$hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

// Veritabanına ekleme sorgusu
$sql = "INSERT INTO login (rol, email, sifre) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $rol, $email, $hashed_password);

if ($stmt->execute()) {
    echo "Kullanıcı başarıyla eklendi.";
} else {
    echo "Hata: " . $stmt->error;
}

// Bağlantıyı kapat
$stmt->close();
$conn->close();
?>
