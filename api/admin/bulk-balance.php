<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['success'=>false,'message'=>'অবৈধ অনুরোধ।']); }
requireAdminLogin();
$admin = getAdmin();
if (!verifyCSRF($_POST['csrf_token'] ?? '')) { jsonResponse(['success'=>false,'message'=>'নিরাপত্তা যাচাই ব্যর্থ।']); }

$amount = (float)($_POST['amount'] ?? 0);
$description = sanitize($_POST['description'] ?? 'মাসিক ভাতা');

if ($amount <= 0) { jsonResponse(['success'=>false,'message'=>'সঠিক পরিমাণ দিন।']); }

$pdo = getDB();
// Get all approved members
$users = $pdo->query("SELECT u.id FROM users u JOIN applications a ON a.user_id=u.id WHERE a.status='approved' AND u.status='active'")->fetchAll();

if (empty($users)) { jsonResponse(['success'=>false,'message'=>'কোনো অনুমোদিত সদস্য নেই।']); }

$pdo->beginTransaction();
try {
    $count = 0;
    foreach ($users as $u) {
        $pdo->prepare("UPDATE wallets SET balance=balance+?,total_received=total_received+? WHERE user_id=?")->execute([$amount,$amount,$u['id']]);
        addTransaction($u['id'],'credit',$amount,$description);
        addNotification($u['id'],'💰 ব্যালেন্স প্রাপ্তি','আপনার ওয়ালেটে ৳'.$amount.' ('.$description.') যোগ করা হয়েছে।');
        $count++;
    }
    logAdmin($admin['id'],'বাল্ক ব্যালেন্স','মোট '.$count.' জনকে ৳'.$amount.' দেওয়া হয়েছে - '.$description);
    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    jsonResponse(['success'=>false,'message'=>'সমস্যা হয়েছে: '.$e->getMessage()]);
}

jsonResponse(['success'=>true,'message'=>'মোট '.$count.' জন অনুমোদিত সদস্যকে ৳'.$amount.' করে দেওয়া হয়েছে।']);
