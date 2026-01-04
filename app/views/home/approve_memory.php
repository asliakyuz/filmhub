<?php
session_start();
require_once __DIR__ . '/../../../config/db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role']!=='admin'){
    header("Location: ../../auth/login.php");
    exit();
}

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $conn->query("UPDATE film_memories SET status='approved' WHERE id=$id");
}

// Ana sayfaya yönlendir
header("Location: ../home/movies.php");
exit();
