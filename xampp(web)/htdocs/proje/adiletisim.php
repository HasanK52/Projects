<?php
session_start();

// Veritabanı bağlantısı
$host = "localhost";
$dbname = "raxwebserver";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Kullanıcı silme
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
        $id = $_POST['user_id'];

        $stmt = $conn->prepare("DELETE FROM iletisim WHERE id = :id");
        $stmt->execute(['id' => $id]);
        header("Location: " . $_SERVER['PHP_SELF']); // Sayfayı yenile
        exit;
    }

    // İletişim tablosundaki tüm verileri al
    $stmt = $conn->prepare("SELECT id, ad_soyad, email, mesaj, tarih FROM iletisim");
    $stmt->execute();
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);


} catch (PDOException $e) {
    echo "Veritabanı bağlantı hatası: " . $e->getMessage();
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>İletişim Verileri</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #0078D7;
            color: white;
            padding: 1rem;
            text-align: center;
        }
        nav {
            display: flex;
            justify-content: center;
            background-color: #005bb5;
            padding: 1rem 0;
        }
        nav a {
            color: white;
            margin: 0 1rem;
            text-decoration: none;
            font-weight: bold;
        }
        nav a:hover {
            text-decoration: underline;
        }
        main {
            padding: 2rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2rem;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 1rem;
            text-align: left;
        }
        th {
            background-color: #0078D7;
            color: white;
        }
    </style>
</head>
<body>
    <header>
        <h1>Admin Paneli</h1>
    </header>
    <nav>
        <a href="admin.php">Ana Sayfa</a>
        <a href="adiletisim.php">İletişim</a>
        <a href="logout.php">Çıkış Yap</a>
    </nav>
    <main>
        <h2>İletişim Mesajları</h2>
        <p>Burada kullanıcıların iletişim formu aracılığıyla gönderdiği mesajları görüntüleyebilirsiniz.</p>

        <!-- İletişim Tablosu -->
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Ad</th>
                    <th>E-Posta</th>
                    <th>Mesaj</th>
                    <th>Tarih</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contacts as $contact): ?>
                    <tr>
                        <td><?= htmlspecialchars($contact['id']) ?></td>
                        <td><?= htmlspecialchars($contact['ad_soyad']) ?></td>
                        <td><?= htmlspecialchars($contact['email']) ?></td>
                        <td><?= htmlspecialchars($contact['mesaj']) ?></td>
                        <td><?= htmlspecialchars($contact['tarih']) ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="user_id" value="<?= htmlspecialchars($contact['id']) ?>">
                                <button type="submit" name="delete_user" onclick="return confirm('Bu kullanıcıyı silmek istediğinize emin misiniz?')">Sil</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
