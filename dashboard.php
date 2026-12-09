<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'db.php';

$user_id = (int)$_SESSION['user_id'];

// 14-АПТА: Қолданушының өзекті аты мен аватарын базадан алу (Prepared Statement)
$currentName = $_SESSION['user_name'] ?? 'Пайдаланушы';
$currentEmail = $_SESSION['user_email'] ?? '';
$currentAvatar = '';

try {
    $colStmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'avatar'");
    $hasAvatarCol = (bool)$colStmt->fetch(PDO::FETCH_ASSOC);

    if ($hasAvatarCol) {
        $uStmt = $pdo->prepare("SELECT name, email, avatar FROM users WHERE id = ?");
    } else {
        $uStmt = $pdo->prepare("SELECT name, email FROM users WHERE id = ?");
    }
    $uStmt->execute([$user_id]);
    $userRow = $uStmt->fetch(PDO::FETCH_ASSOC);

    if ($userRow) {
        $currentName = $userRow['name'] ?? $currentName;
        $currentEmail = $userRow['email'] ?? $currentEmail;
        $currentAvatar = $userRow['avatar'] ?? '';
        $_SESSION['user_name'] = $currentName;
        $_SESSION['user_email'] = $currentEmail;
    }
} catch (PDOException $e) {
    // Баған болмаса да бет қалыпты жұмыс істей береді
}

// 1. ІЗДЕУ, СҮЗУ ЖӘНЕ СҰРЫПТАУ ПАРАМЕТРЛЕРІН ҚАБЫЛДАУ (GET)
$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');
$status = trim($_GET['status'] ?? '');
$date_from = trim($_GET['date_from'] ?? '');
$date_to = trim($_GET['date_to'] ?? '');
$sort = trim($_GET['sort'] ?? 'newest');

$allowed_categories = ['Оқу', 'Денсаулық', 'Қаржы', 'Жеке даму'];
$allowed_statuses = ['Орындалуда', 'Аяқталды'];

if (!in_array($category, $allowed_categories, true)) {
    $category = '';
}
if (!in_array($status, $allowed_statuses, true)) {
    $status = '';
}

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_from)) {
    $date_from = '';
}
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_to)) {
    $date_to = '';
}

// Сұрыптау нұсқалары (Whitelist арқылы SQL инъекциядан қорғау)
$sort_options = [
    'newest' => 'id DESC',
    'oldest' => 'id ASC',
    'title_asc' => 'title ASC',
    'title_desc' => 'title DESC'
];
if (!array_key_exists($sort, $sort_options)) {
    $sort = 'newest';
}
$order_by_sql = $sort_options[$sort];

// 2. ДИНАМИКАЛЫҚ WHERE ШАРТТАРЫ ЖӘНЕ ПАРАМЕТРЛЕР
$where_clauses = ["user_id = ?"];
$params = [$user_id];

if ($search !== '') {
    $where_clauses[] = "title LIKE ?";
    $params[] = '%' . $search . '%';
}
if ($category !== '') {
    $where_clauses[] = "category = ?";
    $params[] = $category;
}
if ($status !== '') {
    $where_clauses[] = "status = ?";
    $params[] = $status;
}
if ($date_from !== '') {
    $where_clauses[] = "DATE(created_at) >= ?";
    $params[] = $date_from;
}
if ($date_to !== '') {
    $where_clauses[] = "DATE(created_at) <= ?";
    $params[] = $date_to;
}

$where_sql = implode(" AND ", $where_clauses);

// 3. ПАГИНАЦИЯ ЕСЕПТЕУЛЕРІ
$limit = 4;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) {
    $page = 1;
}

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM habits WHERE $where_sql");
$countStmt->execute($params);
$total_records = (int)$countStmt->fetchColumn();

$total_pages = max(1, (int)ceil($total_records / $limit));
if ($page > $total_pages) {
    $page = $total_pages;
}
$offset = (int)(($page - 1) * $limit);

// 4. СҮЗІЛГЕН, СҰРЫПТАЛҒАН ЖӘНЕ БЕТКЕ БӨЛІНГЕН ДЕРЕКТЕРДІ АЛУ
$dataSql = "SELECT id, title, category, status, created_at
            FROM habits
            WHERE $where_sql
            ORDER BY $order_by_sql
            LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($dataSql);
$stmt->execute($params);
$habits = $stmt->fetchAll(PDO::FETCH_ASSOC);

function buildPageUrl($targetPage, $bank, $search, $category, $status, $date_from, $date_to, $sort) {
    $query = [
        'bank' => $bank,
        'search' => $search,
        'category' => $category,
        'status' => $status,
        'date_from' => $date_from,
        'date_to' => $date_to,
        'sort' => $sort,
        'page' => (int)$targetPage
    ];
    return 'dashboard.php?' . http_build_query($query);
}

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

$avatarExists = (
    !empty($currentAvatar) &&
    strpos($currentAvatar, '..') === false &&
    is_file(__DIR__ . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $currentAvatar))
);

include 'header.php';
?>

<div class="hero-section" style="text-align: left; min-height: auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 25px; background: #eef2f7; padding: 20px; border-radius: 12px;">
        <div style="display: flex; align-items: center; gap: 16px; flex-wrap: wrap;">
            <?php if ($avatarExists): ?>
                <img src="<?php echo htmlspecialchars($currentAvatar, ENT_QUOTES, 'UTF-8'); ?>"
                     alt="Аватар"
                     style="width: 64px; height: 64px; object-fit: cover; border-radius: 50%; border: 3px solid #2ecc71;">
            <?php else: ?>
                <div style="width: 64px; height: 64px; border-radius: 50%; background: #dbeafe; color: #1d4ed8; display: flex; align-items: center; justify-content: center; font-size: 24px; font-weight: bold;">
                    <?php echo htmlspecialchars(mb_strtoupper(mb_substr($currentName, 0, 1)), ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <div>
                <h2 style="color: #2c3e50; margin-bottom: 5px;">Қош келдіңіз, <?php echo htmlspecialchars($currentName, ENT_QUOTES, 'UTF-8'); ?>! 👋</h2>
                <p style="color: #666; font-size: 14px; margin: 0;">Тіркелген пошта: <b><?php echo htmlspecialchars($currentEmail, ENT_QUOTES, 'UTF-8'); ?></b></p>
            </div>
        </div>

        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="profile.php" class="btn" style="background-color: #3498db; padding: 10px 20px; font-size: 14px;">Профиль</a>
            <a href="logout.php" class="btn" style="background-color: #e74c3c; padding: 10px 20px; font-size: 14px;">Жүйеден шығу</a>
        </div>
    </div>

    <!-- БАНК КАРТАЛАРЫ -->
    <div style="background: #f8fafc; padding: 30px; border-radius: 16px; margin-bottom: 30px; border-left: 6px solid #2ecc71;">
        <h3 style="margin-bottom: 10px;">💳 Smart Wallet (Жеке банк карталарыңыз)</h3>
        <p style="font-size: 15px; color: #666; margin-bottom: 20px;">Қай банк картасының мәліметін көргіңіз келеді, сол батырманы басыңыз:</p>

        <div style="display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 25px;">
            <?php foreach ($banks_data as $bank_name => $info): ?>
                <a href="<?php echo htmlspecialchars(buildPageUrl(1, $bank_name, $search, $category, $status, $date_from, $date_to, $sort), ENT_QUOTES, 'UTF-8'); ?>"
                   class="btn"
                   style="background: <?php echo ($selected_bank === $bank_name) ? '#27ae60' : '#3498db'; ?>;">
                    <?php echo htmlspecialchars($bank_name, ENT_QUOTES, 'UTF-8'); ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div style="background: #ffffff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border-top: 5px solid <?php echo htmlspecialchars($banks_data[$selected_bank]['color'], ENT_QUOTES, 'UTF-8'); ?>;">
            <h4 style="font-size: 20px; color: #2c3e50; margin-bottom: 10px;"><?php echo htmlspecialchars($selected_bank, ENT_QUOTES, 'UTF-8'); ?></h4>
            <p style="font-size: 24px; font-weight: bold; color: #27ae60; margin-bottom: 8px;">Баланс: <?php echo htmlspecialchars($banks_data[$selected_bank]['balance'], ENT_QUOTES, 'UTF-8'); ?></p>
            <p style="font-size: 15px; color: #666; margin: 0;"><?php echo htmlspecialchars($banks_data[$selected_bank]['desc'], ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
    </div>

    <!-- ІЗДЕУ, СҮЗУ, СҰРЫПТАУ ЖӘНЕ ПАГИНАЦИЯ (13-АПТА) -->
    <div style="background: #f8fafc; padding: 30px; border-radius: 16px; border-left: 6px solid #3498db;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 20px;">
            <h3 style="margin: 0;">🎯 Менің мақсаттарым</h3>
            <span style="font-size: 14px; color: #555; font-weight: 600;">
                Табылды: <?php echo (int)$total_records; ?> | Бет: <?php echo (int)$page; ?> / <?php echo (int)$total_pages; ?>
            </span>
        </div>

        <!-- ІЗДЕУ ЖӘНЕ СҮЗУ ФОРМАСЫ -->
        <form action="dashboard.php" method="GET" style="background: #ffffff; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 25px;">
            <input type="hidden" name="bank" value="<?php echo htmlspecialchars($selected_bank, ENT_QUOTES, 'UTF-8'); ?>">

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; align-items: end;">
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">Атауы бойынша іздеу</label>
                    <input type="text" name="search" value="<?php echo htmlspecialchars($search, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Мысалы: Кітап..." style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px;">
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">Санат сүзгісі</label>
                    <select name="category" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px;">
                        <option value="">Барлық санат</option>
                        <?php foreach ($allowed_categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?>" <?php echo ($category === $cat) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat, ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">Күйі бойынша</label>
                    <select name="status" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px;">
                        <option value="">Барлық күй</option>
                        <?php foreach ($allowed_statuses as $st): ?>
                            <option value="<?php echo htmlspecialchars($st, ENT_QUOTES, 'UTF-8'); ?>" <?php echo ($status === $st) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($st, ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">Датадан бастап</label>
                    <input type="date" name="date_from" value="<?php echo htmlspecialchars($date_from, ENT_QUOTES, 'UTF-8'); ?>" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px;">
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">Датаға дейін</label>
                    <input type="date" name="date_to" value="<?php echo htmlspecialchars($date_to, ENT_QUOTES, 'UTF-8'); ?>" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px;">
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">Сұрыптау</label>
                    <select name="sort" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px;">
                        <option value="newest" <?php echo ($sort === 'newest') ? 'selected' : ''; ?>>Жаңасы алдымен (Дата ↓)</option>
                        <option value="oldest" <?php echo ($sort === 'oldest') ? 'selected' : ''; ?>>Ескісі алдымен (Дата ↑)</option>
                        <option value="title_asc" <?php echo ($sort === 'title_asc') ? 'selected' : ''; ?>>Атауы (А – Я)</option>
                        <option value="title_desc" <?php echo ($sort === 'title_desc') ? 'selected' : ''; ?>>Атауы (Я – А)</option>
                    </select>
                </div>
            </div>

            <div style="display: flex; gap: 12px; flex-wrap: wrap; margin-top: 18px;">
                <button type="submit" class="btn" style="background-color: #2ecc71; padding: 10px 22px; font-size: 14px;">Қолдану</button>
                <a href="dashboard.php?bank=<?php echo urlencode($selected_bank); ?>" class="btn" style="background-color: #95a5a6; padding: 10px 22px; font-size: 14px;">Тазалау</a>
            </div>
        </form>

        <!-- НӘТИЖЕЛЕР КЕСТЕСІ -->
        <?php if (count($habits) === 0): ?>
            <p style="color: #666; font-size: 15px; background: #fff; padding: 20px; border-radius: 12px;">Сіздің сұранысыңыз бойынша мақсаттар табылмады.</p>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; background: #fff; border-radius: 12px; overflow: hidden;">
                    <thead>
                        <tr style="background: #eef2f7; text-align: left;">
                            <th style="padding: 14px 16px;">Мақсат</th>
                            <th style="padding: 14px 16px;">Санаты</th>
                            <th style="padding: 14px 16px;">Күйі</th>
                            <th style="padding: 14px 16px;">Қосылған күні</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($habits as $habit): ?>
                            <?php
                            $is_done = ($habit['status'] === 'Аяқталды');
                            $formattedDate = '—';
                            if (!empty($habit['created_at'])) {
                                try {
                                    $dt = new DateTimeImmutable($habit['created_at']);
                                    $formattedDate = $dt->format('d.m.Y');
                                } catch (Exception $e) {
                                    $formattedDate = $habit['created_at'];
                                }
                            }
                            ?>
                            <tr style="border-bottom: 1px solid #eceff1;">
                                <td style="padding: 14px 16px; font-weight: 600; <?php echo $is_done ? 'text-decoration: line-through; color: #888;' : ''; ?>">
                                    <?php echo htmlspecialchars($habit['title'], ENT_QUOTES, 'UTF-8'); ?>
                                </td>
                                <td style="padding: 14px 16px;"><?php echo htmlspecialchars($habit['category'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td style="padding: 14px 16px;">
                                    <span style="padding: 5px 12px; border-radius: 20px; font-size: 13px; font-weight: bold; background: <?php echo $is_done ? '#e8f5e9' : '#fff8e1'; ?>; color: <?php echo $is_done ? '#2e7d32' : '#ef6c00'; ?>;">
                                        <?php echo htmlspecialchars($habit['status'], ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                </td>
                                <td style="padding: 14px 16px; color: #666; font-size: 14px;">
                                    <?php echo htmlspecialchars($formattedDate, ENT_QUOTES, 'UTF-8'); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- ПАГИНАЦИЯ БАТЫРМАЛАРЫ -->
            <?php if ($total_pages > 1): ?>
                <div style="display: flex; justify-content: center; align-items: center; gap: 8px; flex-wrap: wrap; margin-top: 25px;">
                    <?php if ($page > 1): ?>
                        <a href="<?php echo htmlspecialchars(buildPageUrl($page - 1, $selected_bank, $search, $category, $status, $date_from, $date_to, $sort), ENT_QUOTES, 'UTF-8'); ?>"
                           class="btn"
                           style="padding: 8px 14px; font-size: 14px; background-color: #34495e;">
                            ← Алдыңғы
                        </a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="<?php echo htmlspecialchars(buildPageUrl($i, $selected_bank, $search, $category, $status, $date_from, $date_to, $sort), ENT_QUOTES, 'UTF-8'); ?>"
                           class="btn"
                           style="padding: 8px 14px; font-size: 14px; background-color: <?php echo ($i === $page) ? '#2ecc71' : '#3498db'; ?>;">
                            <?php echo (int)$i; ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($page < $total_pages): ?>
                        <a href="<?php echo htmlspecialchars(buildPageUrl($page + 1, $selected_bank, $search, $category, $status, $date_from, $date_to, $sort), ENT_QUOTES, 'UTF-8'); ?>"
                           class="btn"
                           style="padding: 8px 14px; font-size: 14px; background-color: #34495e;">
                            Келесі →
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>