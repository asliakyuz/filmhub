<?php
require_once __DIR__ . '/../../../config/db.php';
session_start();

// Giriş kontrolü
if(!isset($_SESSION['user_id'])){
    header("Location: ../../auth/login.php");
    exit();
}

// Film ID al
if(!isset($_GET['id'])){
    header("Location: movies.php");
    exit();
}

$movie_id = $_GET['id'];

// Film bilgilerini çek
$stmt = $conn->prepare("SELECT * FROM movies WHERE id=?");
$stmt->bind_param("i", $movie_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows != 1){
    die("Film bulunamadı!");
}

$movie = $result->fetch_assoc();

// Form gönderildiyse işle
if(isset($_POST['update'])){
    $title = $_POST['title'];
    $genre = $_POST['genre'];
    $director = $_POST['director'];
    $year = $_POST['year'];
    $description = $_POST['description'];

    // Admin veya ekleyen kişi düzenleyebilir
    if($_SESSION['user_role'] == 'admin' || $_SESSION['user_id'] == $movie['added_by']){
        $stmt = $conn->prepare("UPDATE movies SET title=?, genre=?, director=?, year=?, description=? WHERE id=?");
        $stmt->bind_param("sssssi", $title, $genre, $director, $year, $description, $movie_id);

        if($stmt->execute()){
            $success = "Film başarıyla güncellendi.";
            // Güncellenmiş bilgiyi tekrar çek
            $stmt = $conn->prepare("SELECT * FROM movies WHERE id=?");
            $stmt->bind_param("i", $movie_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $movie = $result->fetch_assoc();
        } else {
            $error = "Film güncellenirken hata oluştu: " . $conn->error;
        }
    } else {
        $error = "Bu filmi düzenleme yetkiniz yok.";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>FilmHub - Film Düzenle</title>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #C8A2C8;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
            width: 400px;
        }

        h1 {
            font-family: 'Dancing Script', cursive;
            font-size: 36px;
            color: black;
            text-align: center;
            margin-bottom: 20px;
        }

        input, textarea {
            width: 95%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        textarea {
            resize: vertical;
            height: 80px;
        }

        button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border: none;
            border-radius: 6px;
            background-color: #5f288f;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #471d6d;
        }

        .message {
            color: green;
            margin-bottom: 10px;
        }

        .error {
            color: red;
            margin-bottom: 10px;
        }

        a {
            text-decoration: none;
            color: #5f288f;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Film Düzenle</h1>

        <?php if(isset($success)) { echo "<div class='message'>$success</div>"; } ?>
        <?php if(isset($error)) { echo "<div class='error'>$error</div>"; } ?>

        <form method="POST">
            <input type="text" name="title" placeholder="Film Adı" value="<?= htmlspecialchars($movie['title']) ?>" required>
            <input type="text" name="genre" placeholder="Tür" value="<?= htmlspecialchars($movie['genre']) ?>" required>
            <input type="text" name="director" placeholder="Yönetmen" value="<?= htmlspecialchars($movie['director']) ?>" required>
            <input type="number" name="year" placeholder="Yıl" value="<?= htmlspecialchars($movie['year']) ?>" required>
            <textarea name="description" placeholder="Açıklama"><?= htmlspecialchars($movie['description']) ?></textarea>
            <button type="submit" name="update">Güncelle</button>
        </form>

        <p style="margin-top:20px;">
            <a href="movies.php">&larr; Ana Sayfaya Dön</a>
        </p>
    </div>
</body>
</html>
