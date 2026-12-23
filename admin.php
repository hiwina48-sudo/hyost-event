<?php
$lang = (isset($_GET['lang']) && $_GET['lang'] === 'en') ? 'en' : 'am';

$labels = [
    'am' => [
        'page_title'        => 'HYOSTE Tech — Admin',
        'heading'           => 'የተላኩ ቪዲዮዎች እና ፎቶዎች',
        'total_files'       => 'ጠቅላላ ፋይሎች:',
        'empty'             => 'እስካሁን ምንም የተላከ ፋይል የለም።',
        'download'          => 'ዳውንሎድ',
        'delete'            => 'ሰርዝ',
        'confirm_delete'    => 'ይህን ፋይል መሰረዝ እርግጠኛ ነዎት?',
        'video_unsupported' => 'ብራውዘርዎ ይህን ቪዲዮ አይደግፍም።',
        'guest'             => 'እንግዳ'
    ],
    'en' => [
        'page_title'        => 'HYOSTE Tech — Admin',
        'heading'           => 'Uploaded Videos & Photos',
        'total_files'       => 'Total files:',
        'empty'             => 'No files uploaded yet.',
        'download'          => 'Download',
        'delete'            => 'Delete',
        'confirm_delete'    => 'Are you sure you want to delete this file?',
        'video_unsupported' => 'Your browser does not support this video.',
        'guest'             => 'Guest'
    ]
];

$t = $labels[$lang];
$uploadDir = 'uploads/';
$metaFile = 'metadata.json';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$meta = [];
if (is_file($metaFile)) {
    $decoded = json_decode(file_get_contents($metaFile), true);
    if (is_array($decoded)) {
        $meta = $decoded;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_file'])) {
    $target = basename($_POST['delete_file']);
    $targetPath = $uploadDir . $target;

    if (is_file($targetPath)) {
        unlink($targetPath);
    }
    if (isset($meta[$target])) {
        unset($meta[$target]);
        file_put_contents($metaFile, json_encode($meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    header('Location: admin.php?lang=' . $lang);
    exit;
}

$files = array_diff(scandir($uploadDir), ['.', '..']);
$fileList = [];

foreach ($files as $file) {
    $filePath = $uploadDir . $file;
    if (is_file($filePath)) {
        $info = $meta[$file] ?? [
            'guest_name'  => $t['guest'],
            'message'     => '',
            'uploaded_at' => date('Y-m-d H:i:s', filemtime($filePath))
        ];

        $fileList[] = [
            'name'        => $file,
            'path'        => $filePath,
            'time'        => filemtime($filePath),
            'ext'         => strtolower(pathinfo($file, PATHINFO_EXTENSION)),
            'guest_name'  => $info['guest_name'],
            'message'     => $info['message'],
            'uploaded_at' => $info['uploaded_at']
        ];
    }
}

usort($fileList, fn($a, $b) => $b['time'] - $a['time']);
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($t['page_title']) ?></title>
    <style>
        :root {
            --bg-dark: #060A12;
            --card-dark: #0D1524;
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
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background:
                radial-gradient(circle at 10% 0%, rgba(29, 123, 255, 0.16), transparent 40%),
                var(--bg-dark);
            color: var(--text-main);
            margin: 0;
            padding: 20px;
        }
        .header {
            max-width: 1200px;
            margin: 0 auto 22px;
            background: var(--card-dark);
            border: 1px solid var(--border-tech);
            border-bottom: 3px solid var(--tech-gold);
            border-radius: 16px;
            padding: 14px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .brand img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--tech-gold);
            background: #000;
        }
        .brand h2 { margin: 0; font-size: 19px; color: #fff; }
        .brand small { color: var(--gold-bright); font-weight: 700; letter-spacing: 0.5px; }
        .controls { display: flex; align-items: center; gap: 10px; }
        .stats-pill {
            background: rgba(244, 180, 26, 0.12);
            border: 1px solid var(--tech-gold);
            color: var(--gold-bright);
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
        }
        .lang-link {
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 8px;
            border: 1px solid var(--border-tech);
            background: rgba(255, 255, 255, 0.04);
            color: var(--text-main);
            font-weight: 700;
            font-size: 13px;
        }
        .lang-link.active {
            background: linear-gradient(135deg, var(--electric-blue), #0D47A1);
            color: #fff;
            border-color: var(--electric-cyan);
        }
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(265px, 1fr));
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .card {
            background: var(--card-dark);
            border: 1px solid var(--border-tech);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.4);
            display: flex;
            flex-direction: column;
        }
        .media-container {
            width: 100%;
            height: 220px;
            background: #000;
        }
        .media-container img, .media-container video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .info { padding: 14px; }
        .guest { font-weight: 700; color: #fff; margin: 0 0 3px; }
        .meta-time { font-size: 12px; color: var(--text-muted); margin: 0 0 8px; }
        .msg {
            font-size: 13px;
            color: var(--text-main);
            background: rgba(29, 123, 255, 0.1);
            border-left: 3px solid var(--tech-gold);
            padding: 6px 10px;
            border-radius: 0 6px 6px 0;
            margin: 0 0 12px;
        }
        .actions { display: flex; gap: 8px; }
        .btn-download, .btn-delete {
            flex: 1;
            text-align: center;
            padding: 8px 10px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-download {
            background: linear-gradient(135deg, var(--electric-blue), #0D47A1);
            color: var(--gold-bright);
            border: 1px solid var(--tech-gold);
        }
        .btn-delete { background: #B8323A; color: #fff; }
        .empty-msg {
            text-align: center;
            grid-column: 1 / -1;
            color: var(--text-muted);
            padding: 44px;
            font-size: 17px;
            background: var(--card-dark);
            border: 1px dashed var(--border-tech);
            border-radius: 14px;
        }
    </style>
</head>
<body>

    <div class="header">
        <div class="brand">
            <img src="logo.png" alt="HYOSTE Tech Logo" onerror="this.style.display='none'">
            <div>
                <h2><?= htmlspecialchars($t['heading']) ?></h2>
                <small>HYOSTE TECH</small>
            </div>
        </div>
        <div class="controls">
            <span class="stats-pill"><?= htmlspecialchars($t['total_files']) ?> <?= count($fileList) ?></span>
            <a href="?lang=am" class="lang-link <?= $lang === 'am' ? 'active' : '' ?>">አማ</a>
            <a href="?lang=en" class="lang-link <?= $lang === 'en' ? 'active' : '' ?>">EN</a>
        </div>
    </div>

    <div class="gallery">
        <?php if (empty($fileList)): ?>
            <div class="empty-msg"><?= htmlspecialchars($t['empty']) ?></div>
        <?php else: ?>
            <?php foreach ($fileList as $item): ?>
                <div class="card">
                    <div class="media-container">
                        <?php if (in_array($item['ext'], ['mp4', 'mov', 'avi', 'mkv', 'webm'], true)): ?>
                            <video controls>
                                <source src="<?= htmlspecialchars($item['path']) ?>" type="video/mp4">
                                <?= htmlspecialchars($t['video_unsupported']) ?>
                            </video>
                        <?php else: ?>
                            <img src="<?= htmlspecialchars($item['path']) ?>" alt="Guest Photo">
                        <?php endif; ?>
                    </div>
                    <div class="info">
                        <p class="guest"><?= htmlspecialchars($item['guest_name']) ?></p>
                        <p class="meta-time"><?= htmlspecialchars($item['uploaded_at']) ?></p>
                        <?php if ($item['message'] !== ''): ?>
                            <p class="msg">“<?= htmlspecialchars($item['message']) ?>”</p>
                        <?php endif; ?>
                        <div class="actions">
                            <a href="<?= htmlspecialchars($item['path']) ?>" download class="btn-download"><?= htmlspecialchars($t['download']) ?></a>
                            <form method="POST" onsubmit="return confirm('<?= htmlspecialchars($t['confirm_delete'], ENT_QUOTES) ?>');" style="flex:1;">
                                <input type="hidden" name="delete_file" value="<?= htmlspecialchars($item['name']) ?>">
                                <button type="submit" class="btn-delete" style="width:100%;"><?= htmlspecialchars($t['delete']) ?></button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</body>
</html>