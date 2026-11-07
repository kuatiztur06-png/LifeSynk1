<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LifeSync - Тіркелу</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Тіркелу</h2>
        <form action="#" method="POST">
            <div class="form-group">
                <label>Аты-жөніңіз:</label>
                <input type="text" name="name" required placeholder="Аружан">
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" required placeholder="student@mail.kz">
            </div>
            <div class="form-group">
                <label>Пароль (кемінде 6 символ):</label>
                <input type="password" name="password" required placeholder="********">
            </div>
            <button type="submit" class="btn" style="background-color: #2ecc71;">Тіркелу</button>
        </form>
        <div class="links">
            <p>Бұрын тіркелдіңіз бе? <a href="login.php">Кіру</a></p>
            <p style="margin-top: 10px;"><a href="index.php">← Басты бетке қайту</a></p>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>