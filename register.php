<?php
require_once 'db.php';
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($name) && !empty($email) && !empty($password)) {
        // Email бар-жоғын тексеру
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            $error = "Бұл email пошта жүйеде тіркеліп қойған!";
        } else {
            // Парольді password_hash() арқылы шифрлау (11-апта талабы)
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $insert = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            if ($insert->execute([$name, $email, $hashed_password])) {
                header("Location: login.php");
                exit();
            } else {
                $error = "Тіркелу кезінде қате орын алды.";
            }
        }
    } else {
        $error = "Барлық өрістерді толтырыңыз!";
    }
}

include 'header.php';
?>

<div style="display: flex; justify-content: center; align-items: center; min-height: 70vh;">
    <div class="form-box">
        <h2 style="text-align: center; margin-bottom: 25px; font-size: 28px;">Жаңа аккаунт ашу</h2>
        
        <?php if (!empty($error)): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="register.php" method="POST">
            <div class="form-group">
                <label>Аты-жөніңіз:</label>
                <input type="text" name="name" required placeholder="Аружан Жалгасова">
            </div>
            <div class="form-group">
                <label>Email поштаңыз:</label>
                <input type="email" name="email" required placeholder="student@mail.kz">
            </div>
            <div class="form-group">
                <label>Пароль:</label>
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