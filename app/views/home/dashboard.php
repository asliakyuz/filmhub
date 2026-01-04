<?php
session_start();
require_once __DIR__ . '/../../../config/db.php';

// Giriş kontrolü: sadece admin
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin'){
    header("Location: ../../auth/login.php");
    exit();
}

// Filmleri çek
$sql = "SELECT * FROM movies ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - FilmHub</title>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #C8A2C8;
        }

        .container {
            width: 90%;
            max-width: 1000px;
            margin: 50px auto;
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
        }

        h1 {
            font-family: 'Dancing Script', cursive;
            font-size: 48px;
            color: black;
            text-align: center;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th, table td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: left;
        }

        table th {
            background-color: #5f288f;
            color: white;
        }

        a.button {
            padding: 6px 12px;
            background-color: #5f288f;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }

        a.button:hover {
            background-color: #471d6d;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Admin Dashboard</h1>
        <a class="button" href="add_movie.php">Film Ekle</a>
        <a class="logout" href="logout.php">Çıkış Yap</a>




        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Başlık</th>
                    <th>Kategori</th>
                    <th>Yönetmen</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php if($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['title']) ?></td>
                            <td><?= htmlspecialchars($row['genre']) ?></td>
                            <td><?= htmlspecialchars($row['director']) ?></td>
                            <td>
                                <a class="button" href="edit_movie.php?id=<?= $row['id'] ?>">Düzenle</a>
                                <a class="button" href="delete_movie.php?id=<?= $row['id'] ?>" onclick="return confirm('Silmek istediğinize emin misiniz?')">Sil</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" style="text-align:center;">Hiç film bulunamadı.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
