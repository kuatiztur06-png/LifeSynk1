<?php include 'header.php'; ?>

<div style="display: flex; justify-content: center; align-items: center; min-height: 70vh;">
    <div class="form-box">
        <h2 style="text-align: center; margin-bottom: 25px; font-size: 28px;">Жүйеге кіру</h2>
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
        <p style="text-align: center; margin-top: 20px; font-size: 15px;">
            Аккаунтыңыз жоқ па? <a href="register.php" style="color: #3498db; font-weight: bold; text-decoration: none;">Тіркелу</a>
        </p>
    </div>
</div>

<?php include 'footer.php'; ?>