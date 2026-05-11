<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['success'=>false,'message'=>'অবৈধ অনুরোধ।']); }

$token = $_POST['csrf_token'] ?? '';
if (!verifyCSRF($token)) { jsonResponse(['success'=>false,'message'=>'নিরাপত্তা যাচাই ব্যর্থ।']); }

$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';
$remember = isset($_POST['remember']);

if (!$email || !$password) { jsonResponse(['success'=>false,'message'=>'ইমেইল এবং পাসওয়ার্ড দিন।']); }

$pdo = getDB();
$stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    jsonResponse(['success'=>false,'message'=>'ইমেইল বা পাসওয়ার্ড সঠিক নয়।']);
}
if ($user['status'] === 'banned') {
    jsonResponse(['success'=>false,'message'=>'আপনার অ্যাকাউন্ট ব্যান করা হয়েছে।']);
}
if (!$user['email_verified']) {
    jsonResponse(['success'=>false,'message'=>'আপনার ইমেইল যাচাই করুন।']);
}

$_SESSION[USER_SESSION_KEY] = $user['id'];
session_regenerate_id(true);

if ($remember) {
    $cookie_token = bin2hex(random_bytes(32));
    setcookie('remember_token', $cookie_token, time()+30*24*3600, '/', '', false, true);
}

$redirect = $_GET['redirect'] ?? SITE_URL . '/user/dashboard.php';
jsonResponse(['success'=>true,'message'=>'লগইন সফল হয়েছে!','redirect'=>$redirect]);
