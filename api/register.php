<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/mailer.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['success'=>false,'message'=>'অবৈধ অনুরোধ।']); }

$token = $_POST['csrf_token'] ?? '';
if (!verifyCSRF($token)) { jsonResponse(['success'=>false,'message'=>'নিরাপত্তা যাচাই ব্যর্থ। পেজ রিলোড করুন।']); }

$full_name = sanitize($_POST['full_name'] ?? '');
$father_name = sanitize($_POST['father_name'] ?? '');
$mother_name = sanitize($_POST['mother_name'] ?? '');
$mobile = sanitize($_POST['mobile'] ?? '');
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';
$division = sanitize($_POST['division'] ?? '');
$district = sanitize($_POST['district'] ?? '');
$address = sanitize($_POST['address'] ?? '');

if (!$full_name || !$father_name || !$mother_name || !$mobile || !$email || !$password || !$division || !$district || !$address) {
    jsonResponse(['success'=>false,'message'=>'সকল তথ্য পূরণ করুন।']);
}
if (strlen($password) < 6) {
    jsonResponse(['success'=>false,'message'=>'পাসওয়ার্ড কমপক্ষে ৬ অক্ষর হতে হবে।']);
}
if (!preg_match('/^01[3-9]\d{8}$/', $mobile)) {
    jsonResponse(['success'=>false,'message'=>'সঠিক বাংলাদেশি মোবাইল নম্বর দিন।']);
}

$pdo = getDB();
$stmt = $pdo->prepare("SELECT id FROM users WHERE email=? OR mobile=?");
$stmt->execute([$email, $mobile]);
if ($stmt->fetch()) {
    jsonResponse(['success'=>false,'message'=>'এই ইমেইল বা মোবাইল নম্বর দিয়ে ইতোমধ্যে অ্যাকাউন্ট আছে।']);
}

$hash = password_hash($password, PASSWORD_BCRYPT, ['cost'=>12]);
$stmt = $pdo->prepare("INSERT INTO users (full_name,father_name,mother_name,mobile,email,password,division,district,address) VALUES (?,?,?,?,?,?,?,?,?)");
$stmt->execute([$full_name,$father_name,$mother_name,$mobile,$email,$hash,$division,$district,$address]);
$userId = $pdo->lastInsertId();

// Create wallet
$pdo->prepare("INSERT INTO wallets (user_id) VALUES (?)")->execute([$userId]);

// Send verification email
$code = generateCode(6);
$expires = date('Y-m-d H:i:s', strtotime('+30 minutes'));
$pdo->prepare("DELETE FROM email_verifications WHERE user_id=?")->execute([$userId]);
$pdo->prepare("INSERT INTO email_verifications (user_id,email,code,expires_at) VALUES (?,?,?,?)")->execute([$userId,$email,$code,$expires]);
sendVerificationEmail($email, $full_name, $code);

jsonResponse(['success'=>true,'message'=>'নিবন্ধন সফল হয়েছে! ইমেইলে পাঠানো কোড দিয়ে অ্যাকাউন্ট যাচাই করুন।']);
