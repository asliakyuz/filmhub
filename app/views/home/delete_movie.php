<?php
session_start();
require_once __DIR__ . '/../../../config/db.php';

// Giriş kontrolü ve admin kontrolü
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin'){
    header("Location: ../../auth/login.php");
    exit();
}

// Film ID kontrolü
if(isset($_GET['id']) && is_numeric($_GET['id'])){
    $movie_id = intval($_GET['id']);

    // Silme sorgusu
    $stmt = $conn->prepare("DELETE FROM movies WHERE id = ?");
    $stmt->bind_param("i", $movie_id);

    if($stmt->execute()){
        $stmt->close();
        $conn->close();
        // Silme başarılı, movies sayfasına yönlendir
        header("Location: movies.php?msg=Film başarıyla silindi");
        exit();
    } else {
        $error = "Film silinemedi. Hata: " . $conn->error;
    }
} else {
    $error = "Geçersiz film ID'si!";
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Film Sil</title>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #C8A2C8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background-color: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.2);
            text-align: center;
            width: 400px;
        }

        h1 {
            font-family: 'Dancing Script', cursive;
            font-size: 36px;
            color: black;
            margin-bottom: 30px;
        }

        .msg, .error {
            margin-bottom: 20px;
            font-size: 16px;
        }

        .msg {
            color: green;
        }

        .error {
            color: red;
        }

        a.button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #5f288f;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 10px;
        }

        a.button:hover {
            background-color: #471d6d;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Film Sil</h1>
        <?php
            if(isset($error)){
                echo "<div class='error'>$error</div>";
                echo "<a class='button' href='movies.php'>Geri Dön</a>";
            }
        ?>
    </div>
</body>
</html>
