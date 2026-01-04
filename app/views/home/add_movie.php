<?php
session_start();
require_once __DIR__ . '/../../../config/db.php';

// Misafir giremez
if(!isset($_SESSION['user_id'])){
    header("Location: movies.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = $_POST['title'];
    $year = $_POST['year'];
    $genre = $_POST['genre'];
    $director = $_POST['director'];
    $description = $_POST['description'];
    $added_by = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO movies (title, year, genre, director, description, added_by, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
    $stmt->bind_param("sisssi", $title, $year, $genre, $director, $description, $added_by);

    if($stmt->execute()){
        header("Location: movies.php"); // başarılı ekleme sonrası ana sayfaya dön
        exit();
    } else {
        echo "Hata: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Film Öner</title>
<style>
body { font-family: Arial,sans-serif; background:#C8A2C8; margin:0; }
.container { width:90%; max-width:600px; margin:50px auto; background:#fff; padding:30px; border-radius:12px; box-shadow:0 0 20px rgba(0,0,0,0.2);}
h1 { text-align:center; margin-bottom:30px; }
form input, form textarea, form button { width:100%; margin-bottom:15px; padding:10px; border-radius:6px; border:1px solid #ccc; font-size:16px; }
form button { background:#5f288f; color:white; border:none; cursor:pointer; }
form button:hover { background:#471d6d; }
a { text-decoration:none; color:#5f288f; font-weight:bold; }
</style>
</head>
<body>
<div class="container">
<h1>Film Öner</h1>
<form method="post">
    <input type="text" name="title" placeholder="Film Adı" required>
    <input type="number" name="year" placeholder="Yıl" required>
    <input type="text" name="genre" placeholder="Tür" required>
    <input type="text" name="director" placeholder="Yönetmen" required>
    <textarea name="description" placeholder="Açıklama" required></textarea>
    <button type="submit">Gönder</button>
</form>
<p><a href="movies.php">Geri Dön</a></p>
</div>
</body>
</html>
