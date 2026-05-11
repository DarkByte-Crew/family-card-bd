<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['success'=>false,'message'=>'অবৈধ অনুরোধ।']); }
requireAdminLogin();
$admin = getAdmin();
if (!verifyCSRF($_POST['csrf_token'] ?? '')) { jsonResponse(['success'=>false,'message'=>'নিরাপত্তা যাচাই ব্যর্থ।']); }

$id = (int)($_POST['id'] ?? 0);
$action = sanitize($_POST['action'] ?? '');

if (!$id || !in_array($action, ['ban','unban','delete'])) { jsonResponse(['success'=>false,'message'=>'অবৈধ অনুরোধ।']); }

$pdo = getDB();
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);
$user = $stmt->fetch();
if (!$user) { jsonResponse(['success'=>false,'message'=>'ব্যবহারকারী পাওয়া যায়নি।']); }

if ($action === 'ban') {
    $pdo->prepare("UPDATE users SET status='banned' WHERE id=?")->execute([$id]);
    logAdmin($admin['id'], 'ইউজার ব্যান', 'User ID: '.$id.' - '.$user['full_name']);
    jsonResponse(['success'=>true,'message'=>'ব্যবহারকারী ব্যান করা হয়েছে।']);
} elseif ($action === 'unban') {
    $pdo->prepare("UPDATE users SET status='active' WHERE id=?")->execute([$id]);
    logAdmin($admin['id'], 'ইউজার আনব্যান', 'User ID: '.$id.' - '.$user['full_name']);
    jsonResponse(['success'=>true,'message'=>'ব্যবহারকারী সক্রিয় করা হয়েছে।']);
} else {
    // Delete: cascade will handle related records if FK set, else delete manually
    $pdo->prepare("DELETE FROM notifications WHERE user_id=?")->execute([$id]);
    $pdo->prepare("DELETE FROM transactions WHERE user_id=?")->execute([$id]);
    $pdo->prepare("DELETE FROM withdraws WHERE user_id=?")->execute([$id]);
    $pdo->prepare("DELETE FROM payments WHERE user_id=?")->execute([$id]);
    $pdo->prepare("DELETE FROM applications WHERE user_id=?")->execute([$id]);
    $pdo->prepare("DELETE FROM wallets WHERE user_id=?")->execute([$id]);
    $pdo->prepare("DELETE FROM email_verifications WHERE user_id=?")->execute([$id]);
    $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
    logAdmin($admin['id'], 'ইউজার ডিলিট', 'User ID: '.$id.' - '.$user['full_name']);
    jsonResponse(['success'=>true,'message'=>'ব্যবহারকারী স্থায়ীভাবে মুছে ফেলা হয়েছে।']);
}
