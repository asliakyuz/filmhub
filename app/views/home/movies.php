<?php
session_start();
require_once __DIR__ . '/../../../config/db.php';

// Giriş kontrolü
if(!isset($_SESSION['user_id'])){
    header("Location: ../../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 1️⃣ Kişisel Film Anıları (onaylı)
$personal_memories_sql = "
    SELECT fm.*, m.title 
    FROM film_memories fm 
    JOIN movies m ON fm.movie_id = m.id 
    WHERE fm.user_id = ? AND fm.status='approved'
    ORDER BY fm.created_at DESC
";
$stmt = $conn->prepare($personal_memories_sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$personal_memories = $stmt->get_result();

// 2️⃣ Genel Onaylı Film Anıları (diğer kullanıcılar)
$general_memories_sql = "
    SELECT fm.*, u.username, m.title 
    FROM film_memories fm 
    JOIN users u ON fm.user_id = u.id 
    JOIN movies m ON fm.movie_id = m.id 
    WHERE fm.status='approved' AND fm.user_id != ?
    ORDER BY fm.created_at DESC
";
$stmt2 = $conn->prepare($general_memories_sql);
$stmt2->bind_param("i", $user_id);
$stmt2->execute();
$general_memories = $stmt2->get_result();

// 3️⃣ Onaylı Filmler
$approved_sql = "
    SELECT m.*, u.username AS added_by_name 
    FROM movies m 
    LEFT JOIN users u ON m.added_by = u.id 
    WHERE m.status='approved' 
    ORDER BY m.created_at DESC
";
$approved_result = $conn->query($approved_sql);

// 4️⃣ Kullanıcının önerileri
$user_sql = "
    SELECT m.*, u.username AS added_by_name 
    FROM movies m 
    LEFT JOIN users u ON m.added_by = u.id 
    WHERE m.added_by = ? 
    ORDER BY m.created_at DESC
";
$stmt3 = $conn->prepare($user_sql);
$stmt3->bind_param("i", $user_id);
$stmt3->execute();
$user_result = $stmt3->get_result();

// 5️⃣ Admin için onay bekleyen filmler ve anılar
if($_SESSION['user_role'] === 'admin'){
    $pending_sql = "
        SELECT m.*, u.username AS added_by_name 
        FROM movies m 
        LEFT JOIN users u ON m.added_by = u.id 
        WHERE m.status='pending' 
        ORDER BY m.created_at DESC
    ";
    $pending_result = $conn->query($pending_sql);

    $pending_memories = $conn->query("
        SELECT fm.*, u.username, m.title 
        FROM film_memories fm 
        JOIN users u ON fm.user_id = u.id 
        JOIN movies m ON fm.movie_id = m.id 
        WHERE fm.status='pending'
        ORDER BY fm.created_at DESC
    ");
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>FilmHub - Filmler & Anılar</title>
<link href="https://fonts.googleapis.com/css2?family=Dancing+Script&display=swap" rel="stylesheet">
<style>
body { margin:0; font-family: Arial,sans-serif; background-color:#C8A2C8; }
.container { width:90%; max-width:1000px; margin:30px auto; background:#fff; padding:30px; border-radius:12px; box-shadow:0 0 20px rgba(0,0,0,0.2); }
h1 { font-family:'Dancing Script', cursive; font-size:48px; color:black; text-align:center; margin-bottom:30px; }
.movie-section { margin-bottom:40px; }
.movie-card { border:1px solid #ccc; border-radius:10px; padding:15px; margin-bottom:10px; display:flex; justify-content:space-between; align-items:center; }
.movie-title { font-weight:bold; font-size:18px; }
.movie-info { color:#555; }
.admin-buttons a, .approve { padding:5px 10px; margin-left:5px; background-color:#5f288f; color:white; text-decoration:none; border-radius:5px; font-size:12px; }
.admin-buttons a:hover, .approve:hover { background-color:#471d6d; }
.logout { float:right; margin-bottom:20px; text-decoration:none; color:#5f288f; font-weight:bold; }
.logout:hover { text-decoration:underline; }
.add-movie { float:right; margin-bottom:20px; text-decoration:none; color:white; background-color:#5f288f; padding:8px 15px; border-radius:6px; }
.add-movie:hover { background-color:#471d6d; }
.clearfix::after { content:""; display:table; clear:both; }
</style>
</head>
<body>
<div class="container">
    <div class="clearfix">
        <h1>FilmHub</h1>
        <?php if($_SESSION['user_role'] !== 'guest'): ?>
            <a class="add-movie" href="add_movie.php">Film Ekle / Öner</a>
        <?php endif; ?>
        <a class="logout" href="../auth/logout.php">Çıkış Yap</a>
    </div>

    <!-- 1️⃣ Kişisel Film Anıları -->
    <div class="movie-section">
        <div class="clearfix">
            <h2 style="float:left;">Kendi Film Anılarınız</h2>
            <?php if($_SESSION['user_role'] !== 'guest'): ?>
                <a class="add-movie" style="float:right;" href="add_memory.php">Film Anısı Ekle</a>
            <?php endif; ?>
        </div>
        <div style="clear:both;"></div>

        <?php if($personal_memories->num_rows > 0): ?>
            <?php while($row = $personal_memories->fetch_assoc()): ?>
                <div class="movie-card">
                    <div>
                        <div class="movie-title"><?= htmlspecialchars($row['title']) ?></div>
                        <div class="movie-info">Puanınız: <?= $row['rating'] ?>/10</div>
                        <div class="movie-info"><?= htmlspecialchars($row['comment']) ?></div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Henüz bir anınız yok.</p>
        <?php endif; ?>
    </div>

    <!-- 2️⃣ Genel Onaylı Anılar -->
    <div class="movie-section">
        <h2>Genel Onaylı Anılar</h2>
        <?php if($general_memories->num_rows > 0): ?>
            <?php while($row = $general_memories->fetch_assoc()): ?>
                <div class="movie-card">
                    <div>
                        <div class="movie-title"><?= htmlspecialchars($row['title']) ?></div>
                        <div class="movie-info"><?= htmlspecialchars($row['username']) ?> → Puan: <?= $row['rating'] ?>/10</div>
                        <div class="movie-info"><?= htmlspecialchars($row['comment']) ?></div>
                    </div>
                    <?php if($_SESSION['user_role'] === 'admin'): ?>
                        <div class="admin-buttons">
                            <a class="approve" href="approve_memory.php?id=<?= $row['id'] ?>" onclick="return confirm('Onaylamak istiyor musunuz?')">Onayla</a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Henüz genel anı yok.</p>
        <?php endif; ?>
    </div>

    <!-- 3️⃣ Onaylı Filmler -->
    <div class="movie-section">
        <h2>Popüler Filmler</h2>
        <?php if($approved_result->num_rows > 0): ?>
            <?php while($row = $approved_result->fetch_assoc()): ?>
                <div class="movie-card">
                    <div>
                        <div class="movie-title"><?= htmlspecialchars($row['title']) ?> (<?= $row['year'] ?>)</div>
                        <div class="movie-info"><?= htmlspecialchars($row['genre']) ?> | <?= htmlspecialchars($row['director']) ?> | Ekleyen: <?= htmlspecialchars($row['added_by_name']) ?></div>
                        <div class="movie-info"><?= htmlspecialchars($row['description']) ?></div>
                    </div>
                    <?php if($_SESSION['user_role'] === 'admin'): ?>
                        <div class="admin-buttons">
                            <a href="edit_movie.php?id=<?= $row['id'] ?>">Düzenle</a>
                            <a href="delete_movie.php?id=<?= $row['id'] ?>" onclick="return confirm('Silmek istediğinize emin misiniz?')">Sil</a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Hiç film bulunamadı.</p>
        <?php endif; ?>
    </div>

    <!-- 4️⃣ Kendi Önerileriniz -->
    <div class="movie-section">
        <h2>Kendi Önerileriniz</h2>
        <?php if($user_result->num_rows > 0): ?>
            <?php while($row = $user_result->fetch_assoc()): ?>
                <div class="movie-card">
                    <div>
                        <div class="movie-title"><?= htmlspecialchars($row['title']) ?> (<?= $row['year'] ?>)</div>
                        <div class="movie-info"><?= htmlspecialchars($row['genre']) ?> | <?= htmlspecialchars($row['director']) ?> | Durum: <?= $row['status'] ?></div>
                        <div class="movie-info"><?= htmlspecialchars($row['description']) ?></div>
                    </div>
                    <?php if($_SESSION['user_role'] === 'admin'): ?>
                        <div class="admin-buttons">
                            <a href="edit_movie.php?id=<?= $row['id'] ?>">Düzenle</a>
                            <a href="delete_movie.php?id=<?= $row['id'] ?>" onclick="return confirm('Silmek istediğinize emin misiniz?')">Sil</a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Henüz öneri göndermediniz.</p>
        <?php endif; ?>
    </div>

    <!-- 5️⃣ Admin: Onay Bekleyen Film Anıları ve Filmler -->
    <?php if($_SESSION['user_role']==='admin'): ?>
        <!-- Film Anıları -->
        <div class="movie-section">
            <h2>Onay Bekleyen Film Anıları</h2>
            <?php if($pending_memories->num_rows>0): ?>
                <?php while($row=$pending_memories->fetch_assoc()): ?>
                    <div class="movie-card">
                        <div>
                            <div class="movie-title"><?= htmlspecialchars($row['title']) ?> → <?= htmlspecialchars($row['username']) ?></div>
                            <div class="movie-info">Puan: <?= $row['rating'] ?>/10</div>
                            <div class="movie-info"><?= htmlspecialchars($row['comment']) ?></div>
                        </div>
                        <a class="approve" 
                           href="approve_memory.php?id=<?= $row['id'] ?>" 
                           onclick="return confirm('Bu anıyı onaylamak istediğinize emin misiniz?')">
                           Onayla
                        </a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Bekleyen anı yok.</p>
            <?php endif; ?>
        </div>

        <!-- Filmler -->
        <div class="movie-section">
            <h2>Onay Bekleyen Filmler</h2>
            <?php if($pending_result->num_rows>0): ?>
                <?php while($row=$pending_result->fetch_assoc()): ?>
                    <div class="movie-card">
                        <div>
                            <div class="movie-title"><?= htmlspecialchars($row['title']) ?> (<?= $row['year'] ?>)</div>
                            <div class="movie-info"><?= htmlspecialchars($row['genre']) ?> | <?= htmlspecialchars($row['director']) ?> | Ekleyen: <?= htmlspecialchars($row['added_by_name']) ?></div>
                        </div>
                        <div class="admin-buttons">
                            <a href="edit_movie.php?id=<?= $row['id'] ?>">Düzenle</a>
                            <a href="delete_movie.php?id=<?= $row['id'] ?>" onclick="return confirm('Silmek istediğinize emin misiniz?')">Sil</a>
                            <a href="approve_movie.php?id=<?= $row['id'] ?>" onclick="return confirm('Onaylamak istediğinize emin misiniz?')">Onayla</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>Bekleyen film yok.</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</div>
</body>
</html>
