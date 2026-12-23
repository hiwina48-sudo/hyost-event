<?php
require_once 'config.php';

$lang = (isset($_GET['lang']) && $_GET['lang'] === 'en') ? 'en' : 'am';

$labels = [
    'am' => [
        'title'       => 'HYOSTE Tech — Admin Login',
        'heading'     => 'የአድሚን መግቢያ',
        'subtitle'    => 'የተላኩ ፋይሎችን ለማየትና ለማስተዳደር ይግቡ።',
        'user_label'  => 'የተጠቃሚ ስም (Username)',
        'pass_label'  => 'የይለፍ ቃል (Password)',
        'btn'         => 'ግባ (Login)',
        'error'       => 'የተጠቃሚ ስም ወይም የይለፍ ቃል ትክክል አይደለም።'
    ],
    'en' => [
        'title'       => 'HYOSTE Tech — Admin Login',
        'heading'     => 'Admin Sign In',
        'subtitle'    => 'Sign in to view and manage uploaded event media.',
        'user_label'  => 'Username',
        'pass_label'  => 'Password',
        'btn'         => 'Login',
        'error'       => 'Invalid username or password.'
    ]
];

$t = $labels[$lang];
$error = '';

if (is_admin_logged_in()) {
    header('Location: admin.php?lang=' . $lang);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lang = (isset($_POST['lang']) && $_POST['lang'] === 'en') ? 'en' : 'am';
    $t = $labels[$lang];

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (hash_equals(ADMIN_USER, $username) && password_verify($password, ADMIN_PASS_HASH)) {
        session_regenerate_id(true);
        $_SESSION['hyoste_admin_logged_in'] = true;
        $_SESSION['hyoste_admin_user'] = $username;
        header('Location: admin.php?lang=' . $lang);
        exit;
    } else {
        $error = $t['error'];
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($t['title']) ?></title>
    <style>
        :root {
            --bg-dark: #060A12;
            --card-dark: #0D1524;
            --card-elevated: #121E33;
            --electric-blue: #1D7BFF;
            --electric-cyan: #4DA3FF;
            --tech-gold: #F4B41A;
            --gold-bright: #FFD66B;
            --text-main: #F3F6FC;
            --text-muted: #9AA8C2;
            --border-tech: rgba(77, 163, 255, 0.25);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background:
                radial-gradient(circle at 15% 10%, rgba(29, 123, 255, 0.22), transparent 45%),
                radial-gradient(circle at 85% 90%, rgba(244, 180, 26, 0.16), transparent 45%),
                var(--bg-dark);
            color: var(--text-main);
        }
        .card {
            width: 100%;
            max-width: 410px;
            background: linear-gradient(180deg, var(--card-elevated) 0%, var(--card-dark) 100%);
            border: 1px solid var(--border-tech);
            border-top: 4px solid var(--tech-gold);
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.55);
        }
        .top-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }
        .brand { display: flex; align-items: center; gap: 10px; }
        .brand img {
            width: 46px; height: 46px; border-radius: 50%; object-fit: cover;
            border: 2px solid var(--tech-gold); background: #000;
        }
        .brand-name { font-size: 13px; font-weight: 800; color: var(--gold-bright); letter-spacing: 0.7px; }
        .lang-switch { display: flex; gap: 5px; }
        .lang-link {
            padding: 5px 10px; border-radius: 8px; text-decoration: none; font-size: 12px; font-weight: 700;
            border: 1px solid var(--border-tech); background: rgba(255,255,255,0.04); color: var(--text-main);
        }
        .lang-link.active { background: linear-gradient(135deg, var(--electric-blue), #0E4FC2); color: #fff; border-color: var(--electric-cyan); }
        h2 { margin: 0 0 6px; text-align: center; font-size: 22px; }
        .sub { margin: 0 0 18px; text-align: center; font-size: 13px; color: var(--text-muted); }
        .error {
            background: rgba(255, 92, 92, 0.14);
            border: 1px solid #FF5C5C;
            color: #FF9C9C;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 14px;
            text-align: center;
        }
        label { display: block; font-size: 12px; font-weight: 700; color: var(--gold-bright); margin-bottom: 6px; }
        input {
            width: 100%; padding: 12px; margin-bottom: 14px;
            border-radius: 11px; border: 1px solid var(--border-tech);
            background: rgba(6, 10, 18, 0.72); color: var(--text-main); font-size: 14px;
        }
        input:focus { outline: none; border-color: var(--tech-gold); box-shadow: 0 0 0 3px rgba(244, 180, 26, 0.18); }
        button {
            width: 100%; padding: 13px; border-radius: 11px; cursor: pointer;
            border: 1px solid var(--tech-gold);
            background: linear-gradient(135deg, var(--electric-blue), #0D47A1);
            color: var(--gold-bright); font-size: 15px; font-weight: 800;
        }
    </style>
</head>
<body>
<div class="card">
    <div class="top-row">
        <div class="brand">
            <img src="logo.png" alt="HYOSTE Tech Logo" onerror="this.style.display='none'">
            <span class="brand-name">HYOSTE TECH</span>
        </div>
        <div class="lang-switch">
            <a href="?lang=am" class="lang-link <?= $lang === 'am' ? 'active' : '' ?>">አማ</a>
            <a href="?lang=en" class="lang-link <?= $lang === 'en' ? 'active' : '' ?>">EN</a>
        </div>
    </div>

    <h2><?= htmlspecialchars($t['heading']) ?></h2>
    <p class="sub"><?= htmlspecialchars($t['subtitle']) ?></p>

    <?php if ($error !== ''): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="lang" value="<?= htmlspecialchars($lang) ?>">
        <label for="username"><?= htmlspecialchars($t['user_label']) ?></label>
        <input type="text" id="username" name="username" required autocomplete="username">

        <label for="password"><?= htmlspecialchars($t['pass_label']) ?></label>
        <input type="password" id="password" name="password" required autocomplete="current-password">

        <button type="submit"><?= htmlspecialchars($t['btn']) ?></button>
    </form>
</div>
</body>
</html>