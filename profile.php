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
$error = "";
$success = "";

// users кестесінде avatar бағаны бар-жоғын тексеру
$hasAvatarCol = false;
try {
    $colStmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'avatar'");
    $hasAvatarCol = (bool)$colStmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $hasAvatarCol = false;
}

// Қолданушы деректерін алу (Prepared Statement)
if ($hasAvatarCol) {
    $stmt = $pdo->prepare("SELECT id, name, email, avatar FROM users WHERE id = ?");
} else {
    $stmt = $pdo->prepare("SELECT id, name, email FROM users WHERE id = ?");
}
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: logout.php");
    exit();
}

$currentAvatar = $user['avatar'] ?? '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $new_name = trim($_POST['name'] ?? '');
    $new_avatar = $currentAvatar;

    if ($new_name === '' || mb_strlen($new_name) < 2) {
        $error = "Аты-жөніңіз кемінде 2 таңбадан тұруы керек.";
    } elseif (mb_strlen($new_name) > 100) {
        $error = "Аты-жөніңіз 100 таңбадан аспауы керек.";
    }

    // Жүктелетін файлды қауіпсіздік тұрғысынан тексеру
    if ($error === '' && isset($_FILES['avatar']) && $_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['avatar'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $error = "Файлды жүктеу қатесі (код: " . (int)$file['error'] . ").";
        } else {
            $max_size = 2 * 1024 * 1024; // 2 MB
            if ($file['size'] <= 0 || $file['size'] > $max_size) {
                $error = "Сурет көлемі 2 МБ-тан аспауы керек.";
            }

            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
            $allowed_mime = ['image/jpeg', 'image/png', 'image/webp'];

            if ($error === '' && !in_array($ext, $allowed_ext, true)) {
                $error = "Тек JPG, JPEG, PNG немесе WEBP суреттеріне рұқсат бар.";
            }

            if ($error === '') {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($file['tmp_name']);
                $img_info = @getimagesize($file['tmp_name']);

                if (!in_array($mime, $allowed_mime, true) || $img_info === false) {
                    $error = "Файл жарамды сурет емес.";
                }
            }

            if ($error === '') {
                $upload_dir = __DIR__ . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'avatars';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                $safe_name = uniqid('avatar_', true) . '.' . $ext;
                $dest_path = $upload_dir . DIRECTORY_SEPARATOR . $safe_name;

                if (move_uploaded_file($file['tmp_name'], $dest_path)) {
                    if (!empty($currentAvatar)) {
                        $old_path = __DIR__ . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $currentAvatar);
                        if (is_file($old_path)) {
                            @unlink($old_path);
                        }
                    }
                    $new_avatar = 'uploads/avatars/' . $safe_name;
                } else {
                    $error = "Суретті сақтау мүмкін болмады.";
                }
            }
        }
    }

    if ($error === '') {
        if ($hasAvatarCol) {
            $upd = $pdo->prepare("UPDATE users SET name = ?, avatar = ? WHERE id = ?");
            $ok = $upd->execute([$new_name, $new_avatar, $user_id]);
        } else {
            $upd = $pdo->prepare("UPDATE users SET name = ? WHERE id = ?");
            $ok = $upd->execute([$new_name, $user_id]);
        }

        if ($ok) {
            $_SESSION['user_name'] = $new_name;
            $user['name'] = $new_name;
            $currentAvatar = $new_avatar;
            $success = "Профиль сәтті жаңартылды!";
            if (!$hasAvatarCol && isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
                $success .= " (Суретті базаға бекіту үшін users кестесіне avatar бағанын қосыңыз.)";
            }
        } else {
            $error = "Дерекқорды жаңарту кезінде қате шықты.";
        }
    }
}

$avatarExists = (!empty($currentAvatar) && is_file(__DIR__ . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $currentAvatar)));
?>
<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LifeSync — Профиль</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background: #eef2f7; color: #1f2937; min-height: 100vh; padding: 30px; }
        .wrap { max-width: 900px; margin: 0 auto; background: #fff; border-radius: 16px; padding: 35px; box-shadow: 0 10px 30px rgba(0,0,0,0.06); }
        .top { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; padding-bottom: 20px; border-bottom: 1px solid #e5e7eb; margin-bottom: 25px; }
        .btn { display: inline-block; padding: 11px 20px; border-radius: 8px; border: none; color: #fff; font-weight: 600; text-decoration: none; cursor: pointer; font-size: 14px; }
        .btn-blue { background: #2563eb; }
        .btn-green { background: #16a34a; }
        .btn-red { background: #dc2626; }
        .alert-err { background: #fee2e2; color: #991b1b; padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-weight: 600; }
        .alert-ok { background: #dcfce7; color: #166534; padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-weight: 600; }
        .profile-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 25px; }
        .user-head { display: flex; align-items: center; gap: 20px; margin-bottom: 25px; flex-wrap: wrap; }
        .avatar-img { width: 88px; height: 88px; border-radius: 50%; object-fit: cover; border: 3px solid #16a34a; }
        .avatar-placeholder { width: 88px; height: 88px; border-radius: 50%; background: #dbeafe; color: #1d4ed8; display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 700; }
        .group { margin-bottom: 18px; }
        label { display: block; font-weight: 600; margin-bottom: 8px; font-size: 14px; }
        input[type="text"], input[type="file"] { width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; background: #fff; font-size: 15px; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="top">
        <div>
            <h1 style="font-size: 26px;">👤 Қолданушы профилі</h1>
            <p style="color: #64748b; margin-top: 4px; font-size: 14px;">14-апта: Жеке профиль, файл жүктеу және қауіпсіздік</p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="dashboard.php" class="btn btn-blue">← Жеке кабинет</a>
            <a href="logout.php" class="btn btn-red">Шығу</a>
        </div>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert-err"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
        <div class="alert-ok"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <div class="profile-card">
        <div class="user-head">
            <?php if ($avatarExists): ?>
                <img src="<?php echo htmlspecialchars($currentAvatar, ENT_QUOTES, 'UTF-8'); ?>" alt="Аватар" class="avatar-img">
            <?php else: ?>
                <div class="avatar-placeholder">
                    <?php echo htmlspecialchars(mb_strtoupper(mb_substr($user['name'], 0, 1)), ENT_QUOTES, 'UTF-8'); ?>
                </div>
            <?php endif; ?>

            <div>
                <h2 style="font-size: 20px;"><?php echo htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8'); ?></h2>
                <p style="color: #64748b; margin-top: 4px; font-size: 14px;"><?php echo htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
        </div>

        <form action="profile.php" method="POST" enctype="multipart/form-data">
            <div class="group">
                <label>Аты-жөні</label>
                <input type="text" name="name" required value="<?php echo htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="group">
                <label>Профиль суреті (JPG, JPEG, PNG, WEBP — 2 МБ дейін)</label>
                <input type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            </div>

            <button type="submit" class="btn btn-green">Сақтау</button>
        </form>
    </div>
</div>
</body>
</html>