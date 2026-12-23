<?php
require_once 'config.php';

header('Content-Type: application/json; charset=utf-8');

$lang = (isset($_POST['lang']) && $_POST['lang'] === 'en') ? 'en' : 'am';

$messages = [
    'am' => [
        'success_title' => 'በጣም እናመሰግናለን!',
        'success_sub'   => 'ፋይልዎ በተሳካ ሁኔታ ደርሶናል።',
        'code_error'    => 'ያስገቡት የኢቨንት ኮድ ትክክል አይደለም። እባክዎ እንደገና ይሞክሩ።',
        'save_error'    => 'ፋይሉን ማስቀመጥ አልተቻለም። እባክዎ እንደገና ይሞክሩ።',
        'upload_error'  => 'ፋይሉን በመላክ ላይ ችግር አጋጥሟል (Error code: %d)።',
        'type_error'    => 'ይቅርታ! የቪዲዮ ወይም የፎቶ ፋይል ብቻ ነው መላክ የሚቻለው።',
        'size_error'    => 'ፋይሉ በጣም ትልቅ ነው። ከፍተኛው ገደብ 250MB ነው።'
    ],
    'en' => [
        'success_title' => 'Thank You!',
        'success_sub'   => 'Your media has been uploaded successfully.',
        'code_error'    => 'Invalid Event Code. Please check and try again.',
        'save_error'    => 'Could not save the file. Please try again.',
        'upload_error'  => 'Error uploading file (Error code: %d).',
        'type_error'    => 'Sorry! Only video or photo files are allowed.',
        'size_error'    => 'File is too large. Maximum allowed size is 250MB.'
    ]
];

$t = $messages[$lang];

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['media_file'])) {
    echo json_encode(['ok' => false, 'message' => $t['save_error']]);
    exit;
}

$submittedCode = trim($_POST['event_code'] ?? '');
if (strcasecmp($submittedCode, EVENT_CODE) !== 0) {
    echo json_encode(['ok' => false, 'message' => $t['code_error']]);
    exit;
}

$uploadDir = __DIR__ . '/uploads/';
$metaFile  = __DIR__ . '/metadata.json';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$rawName = trim($_POST['guest_name'] ?? '');
$message = trim($_POST['message'] ?? '');

$fileName    = $_FILES['media_file']['name'];
$fileTmpName = $_FILES['media_file']['tmp_name'];
$fileError   = (int)$_FILES['media_file']['error'];
$fileSize    = (int)$_FILES['media_file']['size'];

if ($fileError !== UPLOAD_ERR_OK) {
    echo json_encode(['ok' => false, 'message' => sprintf($t['upload_error'], $fileError)]);
    exit;
}

$maxBytes = 250 * 1024 * 1024; // 250MB
if ($fileSize <= 0 || $fileSize > $maxBytes) {
    echo json_encode(['ok' => false, 'message' => $t['size_error']]);
    exit;
}

$fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
$allowedExt = ['mp4', 'mov', 'avi', 'mkv', 'webm', 'jpg', 'jpeg', 'png', 'webp'];

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime  = $finfo ? finfo_file($finfo, $fileTmpName) : '';
if ($finfo) {
    finfo_close($finfo);
}

$allowedMime = [
    'video/mp4', 'video/quicktime', 'video/x-msvideo', 'video/x-matroska', 'video/webm',
    'image/jpeg', 'image/png', 'image/webp'
];

if (!in_array($fileExt, $allowedExt, true) || !in_array($mime, $allowedMime, true)) {
    echo json_encode(['ok' => false, 'message' => $t['type_error']]);
    exit;
}

$safePrefix = preg_replace('/[^a-zA-Z0-9_-]/', '', $rawName);
if ($safePrefix === '') {
    $safePrefix = 'Guest';
}

$newFileName     = $safePrefix . '_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $fileExt;
$fileDestination = $uploadDir . $newFileName;

if (!move_uploaded_file($fileTmpName, $fileDestination)) {
    echo json_encode(['ok' => false, 'message' => $t['save_error']]);
    exit;
}

$fp = fopen($metaFile, 'c+');
if ($fp !== false) {
    flock($fp, LOCK_EX);
    $rawJson = stream_get_contents($fp);
    $meta = json_decode($rawJson ?: '{}', true);
    if (!is_array($meta)) {
        $meta = [];
    }

    $meta[$newFileName] = [
        'guest_name'  => $rawName !== '' ? $rawName : ($lang === 'am' ? 'እንግዳ' : 'Guest'),
        'message'     => $message,
        'uploaded_at' => date('Y-m-d H:i:s'),
        'mime'        => $mime
    ];

    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, json_encode($meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
}

echo json_encode([
    'ok'      => true,
    'title'   => $t['success_title'],
    'message' => $t['success_sub']
]);