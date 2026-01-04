<?php
session_start();
require_once __DIR__ . '/config/db.php';

// Sayfa parametresi al, default login
$page = $_GET['page'] ?? 'login';

// Logout işlemi
if($page === 'logout'){
    session_destroy();
    header("Location: index.php?page=login");
    exit();
}

// Giriş kontrolü (login ve register sayfaları hariç)
if(!in_array($page, ['login', 'register']) && !isset($_SESSION['user_id'])){
    header("Location: index.php?page=login");
    exit();
}

// Sayfaları include et
switch($page){
    case 'login':
        require __DIR__ . '/app/views/auth/login.php';
        break;
    case 'register':
        require __DIR__ . '/app/views/auth/register.php';
        break;
    case 'movies':
        require __DIR__ . '/app/views/home/movies.php';
        break;
    case 'add_movie':
        require __DIR__ . '/app/views/home/add_movie.php';
        break;
    case 'edit_movie':
        require __DIR__ . '/app/views/home/edit_movie.php';
        break;
    case 'approve_movies':
        require __DIR__ . '/app/views/home/approve_movies.php';
        break;
    default:
        echo "Sayfa bulunamadı!";
}
?>
