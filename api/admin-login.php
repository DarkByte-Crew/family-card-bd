<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['success'=>false,'message'=>'অবৈধ অনুরোধ।']); }
if (!verifyCSRF($_POST['csrf_token'] ?? '')) { jsonResponse(['success'=>false,'message'=>'নিরাপত্তা যাচাই ব্যর্থ।']); }

$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';
if (!$email || !$password) { jsonResponse(['success'=>false,'message'=>'ইমেইল ও পাসওয়ার্ড দিন।']); }

$pdo = getDB();
$stmt = $pdo->prepare("SELECT * FROM admins WHERE email=?");
$stmt->execute([$email]);
$admin = $stmt->fetch();
if (!$admin || !password_verify($password, $admin['password'])) {
    jsonResponse(['success'=>false,'message'=>'ইমেইল বা পাসওয়ার্ড সঠিক নয়।']);
}

$_SESSION[ADMIN_SESSION_KEY] = $admin['id'];
session_regenerate_id(true);
logAdmin($admin['id'], 'লগইন', 'অ্যাডমিন লগইন করেছেন');

jsonResponse(['success'=>true,'message'=>'অ্যাডমিন লগইন সফল!']);
