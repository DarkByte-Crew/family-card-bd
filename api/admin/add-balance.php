<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['success'=>false,'message'=>'অবৈধ অনুরোধ।']); }
requireAdminLogin();
$admin = getAdmin();
if (!verifyCSRF($_POST['csrf_token'] ?? '')) { jsonResponse(['success'=>false,'message'=>'নিরাপত্তা যাচাই ব্যর্থ।']); }

$user_id = (int)($_POST['user_id'] ?? 0);
$amount = (float)($_POST['amount'] ?? 0);
$description = sanitize($_POST['description'] ?? 'অ্যাডমিন কর্তৃক ব্যালেন্স যোগ');

if (!$user_id || $amount <= 0) { jsonResponse(['success'=>false,'message'=>'সঠিক তথ্য দিন।']); }

$pdo = getDB();
$stmt = $pdo->prepare("SELECT id,full_name FROM users WHERE id=?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
if (!$user) { jsonResponse(['success'=>false,'message'=>'ব্যবহারকারী পাওয়া যায়নি।']); }

$pdo->beginTransaction();
try {
    $pdo->prepare("UPDATE wallets SET balance=balance+?,total_received=total_received+? WHERE user_id=?")->execute([$amount,$amount,$user_id]);
    addTransaction($user_id,'credit',$amount,$description);
    addNotification($user_id,'💰 ব্যালেন্স যোগ','আপনার ওয়ালেটে ৳'.$amount.' যোগ করা হয়েছে।');
    logAdmin($admin['id'],'ব্যালেন্স যোগ','User ID: '.$user_id.' - ৳'.$amount.' - '.$description);
    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    jsonResponse(['success'=>false,'message'=>'সমস্যা হয়েছে।']);
}

jsonResponse(['success'=>true,'message'=>$user['full_name'].' এর ওয়ালেটে ৳'.$amount.' সফলভাবে যোগ হয়েছে।']);
