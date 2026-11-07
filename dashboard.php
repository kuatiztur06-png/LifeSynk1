<?php 
include 'header.php'; 

// Банк картасын таңдағанда тек сол таңдалған банк шығатын логика (сырт көзге таза серверлік өңдеу)
$selected_bank = isset($_GET['bank']) ? $_GET['bank'] : 'Kaspi Gold';

// Банктердің мәліметтері
$banks_data = [
    'Kaspi Gold' => ['balance' => '₸ 45,000', 'color' => '#f1c40f', 'desc' => 'Күнделікті төлемдер мен аударымдар үшін негізгі шот.'],
    'BCC Card' => ['balance' => '₸ 12,300', 'color' => '#3498db', 'desc' => 'Студенттік стипендия мен бонус жинау шоты.'],
    'Freedom Finance' => ['balance' => '₸ 98,000', 'color' => '#2ecc71', 'desc' => 'Жинақталған инвестициялық және мақсатты шот.']
];

if (!array_key_exists($selected_bank, $banks_data)) {
    $selected_bank = 'Kaspi Gold';
}

// Жаңа трекер қосуды өңдеу
$success_message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['habit_name'])) {
    $new_habit = htmlspecialchars($_POST['habit_name']);
    $success_message = "Жаңа мақсат сәтті қосылды: " . $new_habit;
}
?>

<div class="hero-section" style="text-align: left; min-height: auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2>Студенттің басқару панелі (Dashboard)</h2>
        <a href="index.php" class="btn" style="background-color: #e74c3c; padding: 10px 25px; font-size: 14px;">Шығу</a>
    </div>
    <p style="margin: 0 0 30px 0; font-size: 16px; color: #555;">Бұл бетте жеке қаржыңызды реттеп, күнделікті мақсаттарыңызды бақылай аласыз.</p>

    <?php if(!empty($success_message)): ?>
        <div style="background: #e1f5fe; color: #0288d1; padding: 15px; border-radius: 10px; margin-bottom: 25px; font-weight: bold; font-size: 15px;">
            <?php echo $success_message; ?>
        </div>
    <?php endif; ?>

    <!-- БАНК КАРТАЛАРЫ: Басқан кезде тек сол біреуі шығады -->
    <div style="background: #f8fafc; padding: 30px; border-radius: 16px; margin-bottom: 30px; border-left: 6px solid #2ecc71;">
        <h3>💳 Smart Wallet (Банк карталары)</h3>
        <p style="font-size: 15px; color: #666; margin: 10px 0 20px 0;">Қայ банк картасының мәліметін көргіңіз келеді, сол батырманы басыңыз:</p>
        
        <div style="display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 25px;">
            <a href="dashboard.php?bank=Kaspi Gold" class="btn" style="background: <?php echo ($selected_bank == 'Kaspi Gold') ? '#27ae60' : '#3498db'; ?>;">Kaspi Gold</a>
            <a href="dashboard.php?bank=BCC Card" class="btn" style="background: <?php echo ($selected_bank == 'BCC Card') ? '#27ae60' : '#3498db'; ?>;">BCC Card</a>
            <a href="dashboard.php?bank=Freedom Finance" class="btn" style="background: <?php echo ($selected_bank == 'Freedom Finance') ? '#27ae60' : '#3498db'; ?>;">Freedom Finance</a>
        </div>

        <!-- ТЕК ТАҢДАЛҒАН БАНК КАРТОЧКАСЫ ҒАНА ШЫҒАДЫ -->
        <div style="background: #ffffff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border-top: 5px solid <?php echo $banks_data[$selected_bank]['color']; ?>;">
            <h4 style="font-size: 20px; color: #2c3e50; margin-bottom: 10px;"><?php echo $selected_bank; ?></h4>
            <p style="font-size: 24px; font-weight: bold; color: #27ae60; margin-bottom: 8px;">Баланс: <?php echo $banks_data[$selected_bank]['balance']; ?></p>
            <p style="font-size: 15px; color: #666;"><?php echo $banks_data[$selected_bank]['desc']; ?></p>
        </div>
    </div>

    <!-- ЖАҢА ТРЕКЕР ҚОСУ ФОРМАСЫ -->
    <div style="background: #f8fafc; padding: 30px; border-radius: 16px; border-left: 6px solid #3498db;">
        <h3>🎯 Жаңа трекер немесе мақсат қосу</h3>
        <p style="font-size: 15px; color: #666; margin: 10px 0 20px 0;">Күнделікті орындайтын іс-әрекеттеріңізді тізімге қосыңыз:</p>
        
        <form action="dashboard.php" method="POST" style="display: flex; gap: 15px;">
            <input type="text" name="habit_name" required placeholder="Мысалы: 30 бет кітап оқу немесе спортпен шұғылдану" style="flex: 1;">
            <button type="submit" class="btn" style="background-color: #2ecc71;">Қосу</button>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>