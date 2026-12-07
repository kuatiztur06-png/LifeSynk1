<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LifeSync - Студенттік қосымша</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="navbar">
        <a href="index.php" class="logo">LifeSync 🎓</a>
        <ul class="nav-links">
            <li><a href="index.php">Басты бет</a></li>
            <li><a href="dashboard.php">Жеке кабинет</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="admin.php">Басқару панелі</a></li>
                <li><a href="logout.php" style="color: #e74c3c;">Шығу (<?php echo htmlspecialchars($_SESSION['user_name']); ?>)</a></li>
            <?php else: ?>
                <li><a href="login.php">Кіру / Тіркелу</a></li>
            <?php endif; ?>
        </ul>
    </header>
    <main class="main-wrapper">