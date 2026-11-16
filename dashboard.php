<?php
// Сессияны бастаймыз
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Егер қолданушы жүйеге кірмеген болса (логин жасамаған), оны міндетті түрде login.php бетіне лақтырамыз
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'header.php'; 

// Банк картасын таңдау логикасы
$selected_bank = isset($_GET['bank']) ? $_GET['bank'] : 'Kaspi Gold';
$banks_data = [
    'Kaspi Gold' => ['balance' => '₸ 45,000', 'color' => '#f1c40f', 'desc' => 'Күнделікті төлемдер мен аударымдар үшін негізгі шот.'],
    'BCC Card' => ['balance' => '₸ 12,300', 'color' => '#3498db', 'desc' => 'Студенттік стипендия мен бонус жинау шоты.'],
    'Freedom Finance' => ['balance' => '₸ 98,000', 'color' => '#2ecc71', 'desc' => 'Жинақталған инвестициялық және мақсатты шот.']
];

if (!array_key_exists($selected_bank, $banks_data)) {
    $selected_bank = 'Kaspi Gold';
}

// Жаңа трекер немесе мақсат қосуды өңдеу
$success_message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['habit_name'])) {
    $new_habit = htmlspecialchars($_POST['habit_name']);
    $success_message = "Жаңа мақсат сәтті қосылды: " . $new_habit;
}
?>

<div class="hero-section" style="text-align: left; min-height: auto;">
    <!-- ЖЕКЕ КАБИНЕТТІҢ ЖОҒАРҒЫ БӨЛІГІ: Кірген қолданушының аты шығады -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; background: #eef2f7; padding: 20px; border-radius: 12px;">
        <div>
            <h2 style="color: #2c3e50; margin-bottom: 5px;">Қош келдіңіз, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! 👋</h2>
            <p style="color: #666; font-size: 14px; margin: 0;">Тіркелген пошта: <b><?php echo htmlspecialchars($_SESSION['user_email'] ?? 'Студент'); ?></b></p>
        </div>
        <a href="logout.php" class="btn" style="background-color: #e74c3c; padding: 10px 20px; font-size: 14px; text-decoration: none;">Жүйеден шығу</a>
    </div>

    <p style="margin: 0 0 30px 0; font-size: 16px; color: #555;">Бұл — тек жүйеге сәтті кірген қолданушыларға ғана қолжетімді жеке кабинет және басқару панелі.</p>

    <?php if(!empty($success_message)): ?>
        <div style="background: #e1f5fe; color: #0288d1; padding: 15px; border-radius: 10px; margin-bottom: 25px; font-weight: bold; font-size: 15px;">
            <?php echo $success_message; ?>
        </div>
    <?php endif; ?>

    <!-- БАНК КАРТАЛАРЫ -->
    <div style="background: #f8fafc; padding: 30px; border-radius: 16px; margin-bottom: 30px; border-left: 6px solid #2ecc71;">
        <h3>💳 Smart Wallet (Жеке банк карталарыңыз)</h3>
        <p style="font-size: 15px; color: #666; margin: 10px 0 20px 0;">Қայ банк картасының мәліметін көргіңіз келеді, сол батырманы басыңыз:</p>
        
        <div style="display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 25px;">
            <a href="dashboard.php?bank=Kaspi Gold" class="btn" style="background: <?php echo ($selected_bank == 'Kaspi Gold') ? '#27ae60' : '#3498db'; ?>;">Kaspi Gold</a>
            <a href="dashboard.php?bank=BCC Card" class="btn" style="background: <?php echo ($selected_bank == 'BCC Card') ? '#27ae60' : '#3498db'; ?>;">BCC Card</a>
            <a href="dashboard.php?bank=Freedom Finance" class="btn" style="background: <?php echo ($selected_bank == 'Freedom Finance') ? '#27ae60' : '#3498db'; ?>;">Freedom Finance</a>
        </div>

        <div style="background: #ffffff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border-top: 5px solid <?php echo $banks_data[$selected_bank]['color']; ?>;">
            <h4 style="font-size: 20px; color: #2c3e50; margin-bottom: 10px;"><?php echo $selected_bank; ?></h4>
            <p style="font-size: 24px; font-weight: bold; color: #27ae60; margin-bottom: 8px;">Баланс: <?php echo $banks_data[$selected_bank]['balance']; ?></p>
            <p style="font-size: 15px; color: #666;"><?php echo $banks_data[$selected_bank]['desc']; ?></p>
        </div>
    </div>

    <!-- ЖАҢА ТРЕКЕР ҚОСУ -->
    <div style="background: #f8fafc; padding: 30px; border-radius: 16px; border-left: 6px solid #3498db;">
        <h3>🎯 Жеке мақсаттар мен трекерлер қосу</h3>
        <p style="font-size: 15px; color: #666; margin: 10px 0 20px 0;">Бүгінгі орындайтын тапсырмаларыңызды тізімге қосыңыз:</p>
        
        <form action="dashboard.php" method="POST" style="display: flex; gap: 15px;">
            <input type="text" name="habit_name" required placeholder="Мысалы: 30 бет кітап оқу" style="flex: 1;">
            <button type="submit" class="btn" style="background-color: #2ecc71;">Қосу</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>