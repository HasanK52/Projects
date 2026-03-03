<?php
// Veritabanı bağlantısı
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "raxwebserver";

$conn = new mysqli($servername, $username, $password, $dbname);

// Bağlantı kontrolü
if ($conn->connect_error) {
    die("Veritabanı bağlantı hatası: " . $conn->connect_error);
}

// Kullanıcı giriş bilgilerini al
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

// Girdilerin boş olup olmadığını kontrol et
if (empty($email) || empty($password)) {
    die("E-posta ve şifre boş bırakılamaz!");
}

// Kullanıcıyı veritabanında ara
$sql = "SELECT sifre, rol FROM login WHERE email = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("SQL sorgu hatası: " . $conn->error);
}
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->bind_result($hashed_password, $rol);
    $stmt->fetch();

    if (password_verify($password, $hashed_password)) {
        if ($rol === "admin") {
            header("Location: admin.php");
        } else {
            header("Location: moduls.php");
        }
        exit();
    } else {
        echo "Hatalı şifre!";
        exit();
    }
} else {
    echo "Kullanıcı bulunamadı!";
    exit();
}

$stmt->close();
$conn->close();
?>
