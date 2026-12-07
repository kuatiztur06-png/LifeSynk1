<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'db.php';

$user_id = $_SESSION['user_id'];

// READ: Пайдаланушының мақсаттарын алу (Prepared Statement)
$stmt = $pdo->prepare("SELECT id, title, category, status FROM habits WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$user_id]);
$habits = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Банк картасын таңдау логикасы
$selected_bank = $_GET['bank'] ?? 'Kaspi Gold';
$banks_data = [
    'Kaspi Gold' => ['balance' => '₸ 45,000', 'color' => '#f1c40f', 'desc' => 'Күнделікті төлемдер мен аударымдар үшін негізгі шот.'],
    'BCC Card' => ['balance' => '₸ 12,300', 'color' => '#3498db', 'desc' => 'Студенттік стипендия мен бонус жинау шоты.'],
    'Freedom Finance' => ['balance' => '₸ 98,000', 'color' => '#2ecc71', 'desc' => 'Жинақталған инвестициялық және мақсатты шот.']
];

if (!array_key_exists($selected_bank, $banks_data)) {
    $selected_bank = 'Kaspi Gold';
}

include 'header.php';
?>

<div class="hero-section" style="text-align: left; min-height: auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 25px; background: #eef2f7; padding: 20px; border-radius: 12px;">
        <div>
            <h2 style="color: #2c3e50; margin-bottom: 5px;">Қош келдіңіз, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! 👋</h2>
            <p style="color: #666; font-size: 14px; margin: 0;">Тіркелген пошта: <b><?php echo htmlspecialchars($_SESSION['user_email'] ?? ''); ?></b></p>
        </div>
        <a href="logout.php" class="btn" style="background-color: #e74c3c; padding: 10px 22px; font-size: 14px;">Жүйеден шығу</a>
    </div>

    <!-- БАНК КАРТАЛАРЫ -->
    <div style="background: #f8fafc; padding: 30px; border-radius: 16px; margin-bottom: 30px; border-left: 6px solid #2ecc71;">
        <h3 style="margin-bottom: 10px;">💳 Smart Wallet (Жеке банк карталарыңыз)</h3>
        <p style="font-size: 15px; color: #666; margin-bottom: 20px;">Қай банк картасының мәліметін көргіңіз келеді, сол батырманы басыңыз:</p>

        <div style="display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 25px;">
            <?php foreach ($banks_data as $bank_name => $info): ?>
                <a href="dashboard.php?bank=<?php echo urlencode($bank_name); ?>"
                   class="btn"
                   style="background: <?php echo ($selected_bank === $bank_name) ? '#27ae60' : '#3498db'; ?>;">
                    <?php echo htmlspecialchars($bank_name); ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div style="background: #ffffff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border-top: 5px solid <?php echo $banks_data[$selected_bank]['color']; ?>;">
            <h4 style="font-size: 20px; color: #2c3e50; margin-bottom: 10px;"><?php echo htmlspecialchars($selected_bank); ?></h4>
            <p style="font-size: 24px; font-weight: bold; color: #27ae60; margin-bottom: 8px;">Баланс: <?php echo $banks_data[$selected_bank]['balance']; ?></p>
            <p style="font-size: 15px; color: #666; margin: 0;"><?php echo $banks_data[$selected_bank]['desc']; ?></p>
        </div>
    </div>

    <!-- МАҚСАТТАР ТІЗІМІ (ТЕК КӨРУ - READ) -->
    <div style="background: #f8fafc; padding: 30px; border-radius: 16px; border-left: 6px solid #3498db;">
        <h3 style="margin-bottom: 15px;">🎯 Менің мақсаттарым (<?php echo count($habits); ?>)</h3>

        <?php if (count($habits) === 0): ?>
            <p style="color: #666; font-size: 15px;">Әзірге мақсаттар тізімі бос.</p>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; background: #fff; border-radius: 12px; overflow: hidden;">
                    <thead>
                        <tr style="background: #eef2f7; text-align: left;">
                            <th style="padding: 14px 16px;">Мақсат</th>
                            <th style="padding: 14px 16px;">Санаты</th>
                            <th style="padding: 14px 16px;">Күйі</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($habits as $habit): ?>
                            <?php $is_done = ($habit['status'] === 'Аяқталды'); ?>
                            <tr style="border-bottom: 1px solid #eceff1;">
                                <td style="padding: 14px 16px; font-weight: 600; <?php echo $is_done ? 'text-decoration: line-through; color: #888;' : ''; ?>">
                                    <?php echo htmlspecialchars($habit['title']); ?>
                                </td>
                                <td style="padding: 14px 16px;"><?php echo htmlspecialchars($habit['category']); ?></td>
                                <td style="padding: 14px 16px;">
                                    <span style="padding: 5px 12px; border-radius: 20px; font-size: 13px; font-weight: bold; background: <?php echo $is_done ? '#e8f5e9' : '#fff8e1'; ?>; color: <?php echo $is_done ? '#2e7d32' : '#ef6c00'; ?>;">
                                        <?php echo htmlspecialchars($habit['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>