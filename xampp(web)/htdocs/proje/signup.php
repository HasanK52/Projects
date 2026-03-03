    <?php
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

// Form verilerini al
    $email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Şifreyi hash'le

// Veritabanına ekle
$sql = "INSERT INTO login (email, sifre) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $email, $password);

if ($stmt->execute()) {
    echo "Kayıt başarılı!";
} else {
    echo "Kayıt hatası: " . $stmt->error;
}

// Bağlantıyı kapat
$stmt->close();
$conn->close();
?>
