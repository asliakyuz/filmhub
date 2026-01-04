<?php
require_once __DIR__ . '/../../../config/db.php';
session_start();

if(isset($_POST['register'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Basit şifre (hash yok, direkt kaydedilecek)
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, 'user')");
    $stmt->bind_param("sss", $username, $email, $password);

    if($stmt->execute()){
        // Kayıt başarılı → direkt login ekranına yönlendir
        header("Location: login.php");
        exit();

    } else {
        $error = "Kayıt sırasında bir hata oluştu!";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>FilmHub Kayıt Ol</title>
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
            width: 350px;
        }

        h1 {
            font-family: 'Dancing Script', cursive;
            font-size: 48px;
            color: black;
            margin-bottom: 30px;
        }

        input {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 16px;
        }

        button {
            width: 95%;
            padding: 10px;
            margin: 10px 0;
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

        p {
            margin-top: 15px;
            font-size: 14px;
        }

        a {
            color: #5f288f;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }

        .error {
            color: red;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>FilmHub</h1>

        <?php if(isset($error)) { echo "<div class='error'>$error</div>"; } ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Kullanıcı Adı" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Şifre" required>
            <button type="submit" name="register">Kayıt Ol</button>
        </form>

        <p>Zaten hesabın var mı? <a href="login.php">Giriş Yap</a></p>
    </div>
</body>
</html>
