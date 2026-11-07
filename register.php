<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LifeSync - Тіркелу</title>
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
            <h2>Жаңа аккаунт ашу</h2>
            <form action="dashboard.php" method="POST">
                <div class="form-group">
                    <label>Аты-жөніңіз:</label>
                    <input type="text" name="name" required placeholder="Аружан Жалгасова">
                </div>
                <div class="form-group">
                    <label>Email поштаңыз:</label>
                    <input type="email" name="email" required placeholder="student@mail.kz">
                </div>
                <div class="form-group">
                    <label>Пароль (кемінде 6 символ):</label>
                    <input type="password" name="password" required placeholder="********">
                </div>
                <button type="submit" class="btn" style="width: 100%; background-color: #2ecc71;">Тіркелу</button>
            </form>
            <p style="text-align: center; margin-top: 15px; font-size: 14px;">
                Бұрын тіркелдіңіз бе? <a href="login.php" style="color: #3498db; font-weight: bold; text-decoration: none;">Жүйеге кіру</a>
            </p>
        </div>
    </main>

    <script src="script.js"></script>
</body>
</html>