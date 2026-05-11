<?php
require_once __DIR__ . '/../config/database.php';

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function generateCode($length = 6) {
    return str_pad(random_int(0, pow(10, $length) - 1), $length, '0', STR_PAD_LEFT);
}

function generateCSRF() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRF($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function isLoggedIn() {
    return isset($_SESSION[USER_SESSION_KEY]) && !empty($_SESSION[USER_SESSION_KEY]);
}

function isAdminLoggedIn() {
    return isset($_SESSION[ADMIN_SESSION_KEY]) && !empty($_SESSION[ADMIN_SESSION_KEY]);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/auth/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}

function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header('Location: ' . SITE_URL . '/admin/login.php');
        exit;
    }
}

function getUser($user_id = null) {
    if ($user_id === null && isLoggedIn()) {
        $user_id = $_SESSION[USER_SESSION_KEY];
    }
    if (!$user_id) return null;
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND status = 'active'");
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}

function getAdmin($admin_id = null) {
    if ($admin_id === null && isAdminLoggedIn()) {
        $admin_id = $_SESSION[ADMIN_SESSION_KEY];
    }
    if (!$admin_id) return null;
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
    $stmt->execute([$admin_id]);
    return $stmt->fetch();
}

function getWallet($user_id) {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM wallets WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $wallet = $stmt->fetch();
    if (!$wallet) {
        $pdo->prepare("INSERT INTO wallets (user_id) VALUES (?)")->execute([$user_id]);
        return ['balance' => 0, 'total_received' => 0, 'total_withdrawn' => 0];
    }
    return $wallet;
}

function getApplication($user_id) {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT * FROM applications WHERE user_id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}

function getUnreadNotificationCount($user_id) {
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
    $stmt->execute([$user_id]);
    return $stmt->fetchColumn();
}

function addNotification($user_id, $title, $message) {
    $pdo = getDB();
    $stmt = $pdo->prepare("INSERT INTO notifications (user_id, title, message) VALUES (?, ?, ?)");
    $stmt->execute([$user_id, $title, $message]);
}

function addTransaction($user_id, $type, $amount, $description, $reference_id = null) {
    $pdo = getDB();
    $stmt = $pdo->prepare("INSERT INTO transactions (user_id, type, amount, description, reference_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $type, $amount, $description, $reference_id]);
}

function logAdmin($admin_id, $action, $details = null) {
    $pdo = getDB();
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
    $stmt->execute([$admin_id, $action, $details, $ip]);
}

function uploadFile($file, $folder) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'ফাইল আপলোড ত্রুটি।'];
    }
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'ফাইল সাইজ সর্বোচ্চ ৫ MB হতে হবে।'];
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    if (!in_array($mime, ALLOWED_IMAGE_TYPES)) {
        return ['success' => false, 'message' => 'শুধুমাত্র JPG, JPEG এবং PNG ফাইল আপলোড করা যাবে।'];
    }
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . strtolower($ext);
    $upload_dir = UPLOAD_PATH . $folder . '/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    if (!move_uploaded_file($file['tmp_name'], $upload_dir . $filename)) {
        return ['success' => false, 'message' => 'ফাইল সেভ করতে সমস্যা হয়েছে।'];
    }
    return ['success' => true, 'filename' => $filename];
}

function jsonResponse($data) {
    header('Content-Type: application/json');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function isMaintenanceMode() {
    return getSetting('maintenance_mode') == '1';
}

function formatTaka($amount) {
    return '৳' . number_format($amount, 2);
}

function timeAgo($datetime) {
    $time = strtotime($datetime);
    $diff = time() - $time;
    if ($diff < 60) return $diff . ' সেকেন্ড আগে';
    if ($diff < 3600) return floor($diff/60) . ' মিনিট আগে';
    if ($diff < 86400) return floor($diff/3600) . ' ঘণ্টা আগে';
    if ($diff < 604800) return floor($diff/86400) . ' দিন আগে';
    return date('d M Y', $time);
}

function getSetting($key, $default = '') {
    static $cache = [];
    if (array_key_exists($key, $cache)) return $cache[$key];
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key=?");
    $stmt->execute([$key]);
    $val = $stmt->fetchColumn();
    $cache[$key] = ($val !== false) ? $val : $default;
    return $cache[$key];
}

function sendNotificationEmail($to, $name, $subject, $body) {
    // Wrapper — actual send is in mailer.php
    try {
        require_once __DIR__ . '/mailer.php';
        sendGenericEmail($to, $name, $subject, $body);
    } catch (Exception $e) { /* silent */ }
}

function bangladeshDivisions() {
    return ['ঢাকা','চট্টগ্রাম','রাজশাহী','খুলনা','বরিশাল','সিলেট','রংপুর','ময়মনসিংহ'];
}

function bangladeshDistricts() {
    return [
        'ঢাকা' => ['ঢাকা','গাজীপুর','নারায়ণগঞ্জ','টাঙ্গাইল','কিশোরগঞ্জ','মানিকগঞ্জ','মুন্সীগঞ্জ','নরসিংদী','ফরিদপুর','রাজবাড়ী','মাদারীপুর','গোপালগঞ্জ','শরীয়তপুর'],
        'চট্টগ্রাম' => ['চট্টগ্রাম','কক্সবাজার','রাঙামাটি','বান্দরবান','খাগড়াছড়ি','ফেনী','নোয়াখালী','লক্ষ্মীপুর','চাঁদপুর','কুমিল্লা','ব্রাহ্মণবাড়িয়া'],
        'রাজশাহী' => ['রাজশাহী','চাঁপাইনবাবগঞ্জ','নওগাঁ','নাটোর','পাবনা','সিরাজগঞ্জ','বগুড়া','জয়পুরহাট'],
        'খুলনা' => ['খুলনা','বাগেরহাট','সাতক্ষীরা','যশোর','ঝিনাইদহ','নড়াইল','মাগুরা','কুষ্টিয়া','চুয়াডাঙ্গা','মেহেরপুর'],
        'বরিশাল' => ['বরিশাল','পটুয়াখালী','পিরোজপুর','ঝালকাঠি','বরগুনা','ভোলা'],
        'সিলেট' => ['সিলেট','মৌলভীবাজার','হবিগঞ্জ','সুনামগঞ্জ'],
        'রংপুর' => ['রংপুর','গাইবান্ধা','নীলফামারী','লালমনিরহাট','কুড়িগ্রাম','ঠাকুরগাঁও','পঞ্চগড়','দিনাজপুর'],
        'ময়মনসিংহ' => ['ময়মনসিংহ','জামালপুর','শেরপুর','নেত্রকোণা'],
    ];
}
