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

    // Yeni kullanıcı ekleme
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
        $rol = $_POST['rol'];
        $email = $_POST['email'];
        $sifre = password_hash($_POST['sifre'], PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO login (rol, email, sifre) VALUES (:rol, :email, :sifre)");
        $stmt->execute(['rol' => $rol, 'email' => $email, 'sifre' => $sifre]);
        header("Location: " . $_SERVER['PHP_SELF']); // Sayfayı yenile
        exit;
    }

    // Kullanıcı silme
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
        $id = $_POST['user_id'];

        $stmt = $conn->prepare("DELETE FROM login WHERE id = :id");
        $stmt->execute(['id' => $id]);
        header("Location: " . $_SERVER['PHP_SELF']); // Sayfayı yenile
        exit;
    }

    // Kullanıcıları listeleme
    $stmt = $conn->prepare("SELECT id, rol, email, sifre, created_at FROM login");
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
    <title>Admin Paneli</title>
    <style>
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
    </style>
</head>
<body>
    <header>
        <h1>Admin Paneli</h1>
    </header>
    <nav>
        <a href="http://localhost/proje/proje.html">Ana Sayfa</a>
        <a href="http://localhost/proje/adiletisim.php">İletişim</a>
        <a href="http://localhost/proje/login.php">Çıkış Yap</a>
    </nav>
    <main>
        <h2>Hoş Geldiniz, Admin!</h2>
        <p>Buradan kullanıcıları yönetebilirsiniz.</p>

        <!-- Kullanıcı Ekleme Formu -->
        <h3>Yeni Kullanıcı Ekle</h3>
        <form method="POST">
            <label for="rol">Rol:</label>
            <input type="text" id="rol" name="rol" required>
            <label for="email">E-Posta:</label>
            <input type="email" id="email" name="email" required>
            <label for="sifre">Şifre:</label>
            <input type="password" id="sifre" name="sifre" required>
            <button type="submit" name="add_user">Ekle</button>
        </form>

        <!-- Kullanıcı Tablosu -->
        <h3>Kayıtlı Kullanıcılar</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Rol</th>
                    <th>E-Posta</th>
                    <th>Şifre (Hashlenmiş)</th>
                    <th>Kayıt Tarihi</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['id']) ?></td>
                        <td><?= htmlspecialchars($user['rol']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= htmlspecialchars($user['sifre']) ?></td>
                        <td><?= htmlspecialchars($user['created_at']) ?></td>
                        <td>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="user_id" value="<?= htmlspecialchars($user['id']) ?>">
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
