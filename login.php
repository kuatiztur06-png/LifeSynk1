<?php
require_once 'db.php';
$error = "";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Парольді тексеру (password_verify)
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email']; // Поштасын да сақтаймыз
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Email немесе пароль қате!";
        }
    } else {
        $error = "Барлық өрістерді толтырыңыз!";
    }
}

include 'header.php';
?>

<div style="display: flex; justify-content: center; align-items: center; min-height: 70vh;">
    <div class="form-box">
        <h2 style="text-align: center; margin-bottom: 25px; font-size: 28px;">Жүйеге кіру</h2>
        
        <?php if (!empty($error)): ?>
            <div class="alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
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