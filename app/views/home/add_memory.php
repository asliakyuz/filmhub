<?php
require_once __DIR__ . '/../../../config/db.php';
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] === 'guest'){
    header("Location: movies.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $movie_id = $_POST['movie_id'];
    $user_id  = $_SESSION['user_id'];
    $rating   = $_POST['rating'];
    $comment  = $_POST['comment'];

    $stmt = $conn->prepare("INSERT INTO film_memories (movie_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiis", $movie_id, $user_id, $rating, $comment);
    
    if($stmt->execute()){
        header("Location: movies.php"); // ekledikten sonra ana sayfaya dön
        exit();
    } else {
        echo "Bir hata oluştu: ".$conn->error;
    }
}

// Onaylı filmleri çek, dropdown için
$movies_sql = "SELECT id, title, year FROM movies WHERE status='approved' ORDER BY title ASC";
$movies_result = $conn->query($movies_sql);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Film Anısı Ekle - FilmHub</title>
<style>
body { font-family: Arial, sans-serif; background-color:#C8A2C8; display:flex; justify-content:center; align-items:center; height:100vh; margin:0;}
.container { background:#fff; padding:30px; border-radius:10px; width:400px; box-shadow:0 0 20px rgba(0,0,0,0.2);}
h1 { text-align:center; font-size:28px; margin-bottom:20px; }
input, select, textarea, button { width:100%; padding:10px; margin:10px 0; border-radius:6px; border:1px solid #ccc; font-size:16px;}
button { background:#5f288f; color:#fff; border:none; cursor:pointer;}
button:hover { background:#471d6d; }
</style>
</head>
<body>
<div class="container">
<h1>Film Anısı Ekle</h1>
<form method="POST">
    <label>Film Seçin:</label>
    <select name="movie_id" required>
        <option value="">Seçiniz</option>
        <?php while($row = $movies_result->fetch_assoc()): ?>
            <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['title']) ?> (<?= $row['year'] ?>)</option>
        <?php endwhile; ?>
    </select>

    <label>Puan (1-10):</label>
    <input type="number" name="rating" min="1" max="10" required>

    <label>Yorumunuz:</label>
    <textarea name="comment" rows="4" required></textarea>

    <button type="submit">Kaydet</button>
</form>
</div>
</body>
</html>
