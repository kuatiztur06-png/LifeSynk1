<?php include 'header.php'; ?>

<div style="display: flex; justify-content: center; align-items: center; min-height: 70vh;">
    <div class="form-box">
        <h2 style="text-align: center; margin-bottom: 25px; font-size: 28px;">Жаңа аккаунт ашу</h2>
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
        <p style="text-align: center; margin-top: 20px; font-size: 15px;">
            Бұрын тіркелдіңіз бе? <a href="login.php" style="color: #3498db; font-weight: bold; text-decoration: none;">Жүйеге кіру</a>
        </p>
    </div>
</div>

<?php include 'footer.php'; ?>