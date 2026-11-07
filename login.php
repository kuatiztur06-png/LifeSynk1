<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LifeSync - Жүйеге кіру</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="navbar">
        <a href="index.php" class="logo">LifeSync 🎓</a>
        <ul class="nav-links">
            <li><a href="index.php">Басты бет</a></li>
            <li><a href="dashboard.php">Негізгі жұмыс мазмұны</a></li>
            <li><a href="login.php" class="active">Кіру / Тіркелу</a></li>
        </ul>
    </header>

    <main class="main-wrapper" style="align-items: center;">
        <div class="form-box">
            <h2>Жүйеге кіру</h2>
            <form action="dashboard.php" method="POST">
                <div class="form-group">
                    <label>Email поштаңыз:</label>
                    <input type="email" name="email" required placeholder="student@mail.kz">
                </div>
                <div class="form-group">
                    <label>Пароль:</label>
                    <input type="password" name="password" required placeholder="********">
                </div>
                <button type="submit" class="btn" style="width: 100%;">Кіру</button>
            </form>
            <p style="text-align: center; margin-top: 15px; font-size: 14px;">
                Аккаунтыңыз жоқ па? <a href="register.php" style="color: #3498db; font-weight: bold; text-decoration: none;">Тіркелу</a>
            </p>
        </div>
    </main>

    <script src="script.js"></script>
</body>
</html>