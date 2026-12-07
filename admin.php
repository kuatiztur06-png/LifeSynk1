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
$error_message = "";
$success_message = "";

if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'created') {
        $success_message = "Жаңа жазба сәтті қосылды.";
    } elseif ($_GET['msg'] === 'updated') {
        $success_message = "Жазба сәтті өңделді.";
    } elseif ($_GET['msg'] === 'deleted') {
        $success_message = "Жазба сәтті жойылды.";
    }
}

// CREATE: Жаңа жазба қосу (Prepared Statement)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['create_habit'])) {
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
        $error_message = "Атауын жазыңыз!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO habits (user_id, title, category, status) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$user_id, $title, $category, $status])) {
            header("Location: admin.php?msg=created");
            exit();
        } else {
            $error_message = "Сақтау кезінде қате шықты.";
        }
    }
}

// DELETE: Жазбаны жою (Prepared Statement)
if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    if ($delete_id > 0) {
        $delStmt = $pdo->prepare("DELETE FROM habits WHERE id = ? AND user_id = ?");
        $delStmt->execute([$delete_id, $user_id]);
        header("Location: admin.php?msg=deleted");
        exit();
    }
}

// READ: Тізімді алу (Prepared Statement)
$listStmt = $pdo->prepare("SELECT id, title, category, status, created_at FROM habits WHERE user_id = ? ORDER BY id DESC");
$listStmt->execute([$user_id]);
$habits = $listStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LifeSync — Басқару панелі (CRUD)</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background: #f0f4f8; color: #2c3e50; min-height: 100vh; padding: 30px; }
        .admin-box { max-width: 1200px; margin: 0 auto; background: #ffffff; border-radius: 18px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.06); }
        .top-links { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 25px; }
        .top-links a { text-decoration: none; font-weight: 600; color: #3498db; font-size: 15px; }
        .form-card { background: #f8fafc; padding: 25px; border-radius: 14px; margin-bottom: 30px; border: 1px solid #e2e8f0; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-weight: 600; margin-bottom: 7px; font-size: 15px; }
        input, select { width: 100%; padding: 13px 15px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 15px; background: #fff; }
        .btn { display: inline-block; padding: 11px 22px; border-radius: 8px; border: none; color: #fff; font-weight: 600; text-decoration: none; cursor: pointer; font-size: 14px; }
        .btn-add { background: #b5174d; width: 100%; padding: 13px; font-size: 15px; }
        .btn-add:hover { background: #93113d; }
        .btn-edit { color: #2980b9; background: transparent; padding: 6px 10px; font-weight: 700; }
        .btn-delete { background: #e74c3c; padding: 7px 14px; }
        .btn-delete:hover { background: #c0392b; }
        .alert-ok { background: #e8f5e9; color: #2e7d32; padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-weight: 600; }
        .alert-err { background: #ffebee; color: #c62828; padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-weight: 600; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; background: #fff; }
        th { background: #b5174d; color: #fff; padding: 14px 16px; text-align: left; font-size: 15px; }
        td { padding: 14px 16px; border-bottom: 1px solid #e5e7eb; font-size: 15px; }
    </style>
</head>
<body>
<div class="admin-box">
    <div class="top-links">
        <a href="dashboard.php">← Жеке кабинет</a>
        <a href="logout.php" style="color: #e74c3c;">Шығу →</a>
    </div>

    <h1 style="font-size: 28px; margin-bottom: 25px;">⚙️ Мақсаттарды басқару (CRUD - 12-апта)</h1>

    <?php if ($error_message !== ''): ?>
        <div class="alert-err"><?php echo htmlspecialchars($error_message); ?></div>
    <?php endif; ?>

    <?php if ($success_message !== ''): ?>
        <div class="alert-ok"><?php echo htmlspecialchars($success_message); ?></div>
    <?php endif; ?>

    <!-- CREATE -->
    <div class="form-card">
        <h2 style="font-size: 20px; margin-bottom: 18px;">Жаңа мақсат қосу</h2>
        <form action="admin.php" method="POST">
            <div class="form-group">
                <label>Мақсат атауы</label>
                <input type="text" name="title" required placeholder="Мысалы: Күніне 30 бет кітап оқу">
            </div>
            <div class="form-group">
                <label>Санаты</label>
                <select name="category">
                    <option value="Оқу">Оқу</option>
                    <option value="Денсаулық">Денсаулық</option>
                    <option value="Қаржы">Қаржы</option>
                    <option value="Жеке даму">Жеке даму</option>
                </select>
            </div>
            <div class="form-group">
                <label>Күйі</label>
                <select name="status">
                    <option value="Орындалуда">Орындалуда</option>
                    <option value="Аяқталды">Аяқталды</option>
                </select>
            </div>
            <button type="submit" name="create_habit" class="btn btn-add">Қосу</button>
        </form>
    </div>

    <!-- READ + UPDATE + DELETE -->
    <h2 style="font-size: 20px; margin-bottom: 10px;">Мақсаттар тізімі (<?php echo count($habits); ?>)</h2>

    <?php if (count($habits) === 0): ?>
        <p style="color: #666; margin-top: 10px;">Әзірге жазбалар жоқ.</p>
    <?php else: ?>
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Атауы</th>
                        <th>Санаты</th>
                        <th>Күйі</th>
                        <th>Әрекет</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($habits as $habit): ?>
                        <tr>
                            <td><?php echo (int)$habit['id']; ?></td>
                            <td style="font-weight: 600;"><?php echo htmlspecialchars($habit['title']); ?></td>
                            <td><?php echo htmlspecialchars($habit['category']); ?></td>
                            <td><?php echo htmlspecialchars($habit['status']); ?></td>
                            <td>
                                <a href="edit_habit.php?id=<?php echo (int)$habit['id']; ?>" class="btn-edit">Өңдеу</a>
                                <a href="admin.php?delete_id=<?php echo (int)$habit['id']; ?>"
                                   class="btn btn-delete"
                                   onclick="return confirm('Өшіруге сенімдісіз бе?');">Жою</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
</body>
</html>