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
$habit_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($habit_id <= 0) {
    header("Location: admin.php");
    exit();
}

$stmt = $pdo->prepare("SELECT id, title, category, status FROM habits WHERE id = ? AND user_id = ?");
$stmt->execute([$habit_id, $user_id]);
$habit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$habit) {
    header("Location: admin.php");
    exit();
}

$error = "";

// UPDATE (Prepared Statement)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? 'Оқу');
    $status = trim($_POST['status'] ?? 'Орындалуда');

    $allowed_categories = ['Оқу', 'Денсаулық', 'Қаржы', 'Жеке даму'];
    $allowed_statuses = ['Орындалуда', 'Аяқталды'];

    if (!in_array($category, $allowed_categories, true)) {
        $category = 'Оқу';
    }
    if (!in_array($status, $allowed_statuses, true)) {
        $status = 'Орындалуда';
    }

    if ($title === '') {
        $error = "Атауын бос қалдыруға болмайды!";
    } else {
        $updateStmt = $pdo->prepare("UPDATE habits SET title = ?, category = ?, status = ? WHERE id = ? AND user_id = ?");
        if ($updateStmt->execute([$title, $category, $status, $habit_id, $user_id])) {
            header("Location: admin.php?msg=updated");
            exit();
        } else {
            $error = "Жаңарту кезінде қате шықты.";
        }
    }
}

include 'header.php';
?>

<div style="display: flex; justify-content: center; align-items: center; min-height: 65vh;">
    <div class="form-box" style="max-width: 650px;">
        <h2 style="text-align: center; margin-bottom: 25px; font-size: 28px;">Мақсатты өңдеу</h2>

        <?php if ($error !== ''): ?>
            <div class="alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="edit_habit.php?id=<?php echo (int)$habit['id']; ?>" method="POST">
            <div class="form-group">
                <label>Мақсат атауы:</label>
                <input type="text" name="title" required value="<?php echo htmlspecialchars($habit['title']); ?>">
            </div>

            <div class="form-group">
                <label>Санаты:</label>
                <select name="category">
                    <?php foreach (['Оқу', 'Денсаулық', 'Қаржы', 'Жеке даму'] as $cat): ?>
                        <option value="<?php echo $cat; ?>" <?php echo ($habit['category'] === $cat) ? 'selected' : ''; ?>>
                            <?php echo $cat; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Күйі:</label>
                <select name="status">
                    <?php foreach (['Орындалуда', 'Аяқталды'] as $st): ?>
                        <option value="<?php echo $st; ?>" <?php echo ($habit['status'] === $st) ? 'selected' : ''; ?>>
                            <?php echo $st; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                <button type="submit" class="btn" style="flex: 1; background-color: #2ecc71;">Сақтау</button>
                <a href="admin.php" class="btn" style="flex: 1; background-color: #7f8c8d; text-align: center;">Болдырмау</a>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>