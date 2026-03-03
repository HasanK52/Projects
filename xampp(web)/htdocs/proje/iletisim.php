<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İletişim</title>
    <style>
        body {
            background-image: url('https://www.esalco.com/wp-content/uploads/2023/09/lojistik-depolama.jpg');
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-size: cover;
            background-position: center;
            color: white;
            padding-top: 70px;
        }

        .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 80%;
            margin: 50px auto;
            padding: 20px;
            background: rgba(0, 0, 0, 0.5);
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        }

        .form-container {
            flex: 1;
            margin-right: 20px;
        }

        .form-container input,
        .form-container textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: none;
            border-radius: 5px;
        }

        .form-container button {
            padding: 10px 20px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .form-container button:hover {
            background-color: #0056b3;
        }

        .address-container {
            flex: 1;
            padding: 20px;
            color: white;
        }

        .address-container p {
            margin: 10px 0;
        }

        .address-container p i {
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <form action="iletisim.php" method="post">
                <input type="text" name="ad_soyad" placeholder="Ad Soyad" required>
                <input type="email" name="email" placeholder="Email Adresi" required>
                <input type="text" name="telefon" placeholder="Telefon Numarası">
                <textarea name="mesaj" rows="5" placeholder="Mesaj" required></textarea>
                <button type="submit">Gönder</button>
            </form>

            <?php
            // Veritabanı bağlantısı
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "raxwebserver";

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $ad_soyad = $_POST['ad_soyad'];
                $email = $_POST['email'];
                $telefon = $_POST['telefon'];
                $mesaj = $_POST['mesaj'];

                // Bağlantı oluştur
                $conn = new mysqli($servername, $username, $password, $dbname);

                // Bağlantı kontrolü
                if ($conn->connect_error) {
                    die("Bağlantı hatası: " . $conn->connect_error);
                }

                // SQL sorgusu
                $sql = "INSERT INTO iletisim (ad_soyad, email, telefon, mesaj) VALUES (?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssss", $ad_soyad, $email, $telefon, $mesaj);

                if ($stmt->execute()) {
                    echo "<p>Mesajınız başarıyla kaydedildi!</p>";
                } else {
                    echo "<p>Hata: " . $stmt->error . "</p>";
                }

                $stmt->close();
                $conn->close();
            }
            ?>
        </div>

        <div class="address-container">
            <p><strong>Adres:</strong></p>
            <p>574. Sokak İstanbul, Türkiye</p>
            <p><strong>Telefon:</strong> +1 123 456 789</p>
            <p><strong>Çağrı:</strong> +1 123 456 789</p>
            <p><strong>Email:</strong> info@dentalmail.com</p>
        </div>
    </div>
</body>
</html>
