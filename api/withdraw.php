<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['success'=>false,'message'=>'অবৈধ অনুরোধ।']); }
requireLogin();
$user = getUser();
if (!verifyCSRF($_POST['csrf_token'] ?? '')) { jsonResponse(['success'=>false,'message'=>'নিরাপত্তা যাচাই ব্যর্থ।']); }

$amount = (float)($_POST['amount'] ?? 0);
$method = sanitize($_POST['method'] ?? '');
$account_number = sanitize($_POST['account_number'] ?? '');

$minWithdraw = (float)(getSetting('min_withdraw') ?: MIN_WITHDRAW);
if ($amount < $minWithdraw) { jsonResponse(['success'=>false,'message'=>'সর্বনিম্ন উইথড্র পরিমাণ ৳'.$minWithdraw.'।']); }
if (!in_array($method, ['bkash','nagad'])) { jsonResponse(['success'=>false,'message'=>'পেমেন্ট পদ্ধতি নির্বাচন করুন।']); }
if (!$account_number) { jsonResponse(['success'=>false,'message'=>'অ্যাকাউন্ট নম্বর দিন।']); }

$pdo = getDB();
// Check approval status
$app = getApplication($user['id']);
if (!$app || $app['status'] !== 'approved') { jsonResponse(['success'=>false,'message'=>'শুধুমাত্র অনুমোদিত সদস্যরা উইথড্র করতে পারবেন।']); }

$wallet = getWallet($user['id']);
if ($wallet['balance'] < $amount) { jsonResponse(['success'=>false,'message'=>'পর্যাপ্ত ব্যালেন্স নেই।']); }

// Check pending withdraw
$stmt = $pdo->prepare("SELECT id FROM withdraws WHERE user_id=? AND status='pending'");
$stmt->execute([$user['id']]);
if ($stmt->fetch()) { jsonResponse(['success'=>false,'message'=>'আপনার একটি উইথড্র অনুরোধ ইতোমধ্যে পেন্ডিং আছে।']); }

$pdo->beginTransaction();
try {
    // Deduct from wallet
    $pdo->prepare("UPDATE wallets SET balance=balance-?, total_withdrawn=total_withdrawn+? WHERE user_id=?")->execute([$amount,$amount,$user['id']]);
    // Create withdraw record
    $stmt = $pdo->prepare("INSERT INTO withdraws (user_id,amount,method,account_number) VALUES (?,?,?,?)");
    $stmt->execute([$user['id'],$amount,$method,$account_number]);
    $withdrawId = $pdo->lastInsertId();
    // Record transaction
    addTransaction($user['id'],'withdraw',$amount,'উইথড্র অনুরোধ - '.strtoupper($method).' '.$account_number,$withdrawId);
    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    jsonResponse(['success'=>false,'message'=>'সমস্যা হয়েছে। আবার চেষ্টা করুন।']);
}

addNotification($user['id'], 'উইথড্র অনুরোধ জমা', '৳'.$amount.' উইথড্র অনুরোধ জমা হয়েছে। অ্যাডমিন অনুমোদনের পরে পাঠানো হবে।');

jsonResponse(['success'=>true,'message'=>'উইথড্র অনুরোধ সফলভাবে জমা হয়েছে!']);
