<?php
session_start();
require_once __DIR__ . '/../../../config/db.php';

// Yalnızca admin erişebilir
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin'){
    header("Location: ../../auth/login.php");
    exit();
}

// GET ile id alınmalı
if(!isset($_GET['id'])){
    die("Film ID eksik.");
}

$movie_id = intval($_GET['id']);

// Onayla
$stmt = $conn->prepare("UPDATE movies SET status='approved' WHERE id=?");
$stmt->bind_param("i", $movie_id);

if($stmt->execute()){
    header("Location: movies.php"); // onay sonrası filmler sayfasına yönlendir
    exit();
} else {
    die("Film onaylanamadı: " . $conn->error);
}
?>
