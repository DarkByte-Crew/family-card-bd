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
$reason = sanitize($_POST['reason'] ?? '');

if (!$id || !in_array($action, ['approve','reject'])) { jsonResponse(['success'=>false,'message'=>'অবৈধ অনুরোধ।']); }

$pdo = getDB();
$stmt = $pdo->prepare("SELECT w.*,u.full_name,u.email FROM withdraws w JOIN users u ON w.user_id=u.id WHERE w.id=?");
$stmt->execute([$id]);
$withdraw = $stmt->fetch();
if (!$withdraw) { jsonResponse(['success'=>false,'message'=>'উইথড্র পাওয়া যায়নি।']); }
if ($withdraw['status'] !== 'pending') { jsonResponse(['success'=>false,'message'=>'ইতোমধ্যে প্রক্রিয়া করা হয়েছে।']); }

$pdo->beginTransaction();
try {
    if ($action === 'approve') {
        $pdo->prepare("UPDATE withdraws SET status='approved',processed_at=NOW() WHERE id=?")->execute([$id]);
        addNotification($withdraw['user_id'], '✅ উইথড্র অনুমোদিত', '৳'.$withdraw['amount'].' উইথড্র অনুমোদিত হয়েছে। শীঘ্রই পাঠানো হবে।');
        logAdmin($admin['id'], 'উইথড্র অনুমোদন', 'উইথড্র ID: '.$id.' - ৳'.$withdraw['amount']);
        $message = 'উইথড্র অনুমোদিত হয়েছে।';
    } else {
        // Refund to wallet
        $pdo->prepare("UPDATE wallets SET balance=balance+?,total_withdrawn=total_withdrawn-? WHERE user_id=?")->execute([$withdraw['amount'],$withdraw['amount'],$withdraw['user_id']]);
        $pdo->prepare("UPDATE withdraws SET status='rejected',reject_reason=? WHERE id=?")->execute([$reason,$id]);
        // Refund transaction
        addTransaction($withdraw['user_id'],'credit',$withdraw['amount'],'উইথড্র বাতিল রিফান্ড - '.strtoupper($withdraw['method']));
        addNotification($withdraw['user_id'], '❌ উইথড্র বাতিল', '৳'.$withdraw['amount'].' উইথড্র বাতিল হয়েছে। টাকা ওয়ালেটে ফিরিয়ে দেওয়া হয়েছে।');
        logAdmin($admin['id'], 'উইথড্র বাতিল', 'উইথড্র ID: '.$id.' রিফান্ড দেওয়া হয়েছে');
        $message = 'উইথড্র বাতিল ও রিফান্ড সম্পন্ন।';
    }
    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    jsonResponse(['success'=>false,'message'=>'সমস্যা হয়েছে।']);
}

jsonResponse(['success'=>true,'message'=>$message]);
