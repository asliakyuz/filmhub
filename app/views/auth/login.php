<?php
require_once __DIR__ . '/../../../config/db.php';
session_start();

// Form gönderildiyse işle
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Kullanıcıyı email ile çek
    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){
        $user = $result->fetch_assoc();

        // 🔥 Düz şifre kontrolü
        if($password === $user['password']){
            // Başarılı giriş
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['username'];
            $_SESSION['user_role'] = $user['role'];

            // Rol bazlı yönlendirme
            if($user['role'] == 'admin'){
                header("Location: ../home/movies.php"); // admin için de aynı sayfa
            } else {
                header("Location: ../home/movies.php"); // normal kullanıcı
            }
            exit();
        } else {
            $error = "Şifre yanlış!";
        }
    } else {
        $error = "Böyle bir kullanıcı bulunamadı!";
    }
}

// Misafir giriş (guest)
if(isset($_POST['guest'])){
    $_SESSION['user_id'] = 0;
    $_SESSION['user_name'] = 'Misafir';
    $_SESSION['user_role'] = 'guest';
    header("Location: ../home/movies.php"); // misafirler direkt filmlere
    exit();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>FilmHub Giriş</title>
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
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Şifre" required>
            <button type="submit" name="login">Giriş Yap</button>
        </form>

        <form method="POST">
            <button type="submit" name="guest">Misafir Olarak Devam Et</button>
        </form>

        <p>Hesabın yok mu? <a href="register.php">Kayıt Ol</a></p>
    </div>
</body>
</html>
