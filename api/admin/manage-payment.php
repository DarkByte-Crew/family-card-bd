<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/mailer.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['success'=>false,'message'=>'অবৈধ অনুরোধ।']); }
requireAdminLogin();
$admin = getAdmin();
if (!verifyCSRF($_POST['csrf_token'] ?? '')) { jsonResponse(['success'=>false,'message'=>'নিরাপত্তা যাচাই ব্যর্থ।']); }

$id = (int)($_POST['id'] ?? 0);
$action = sanitize($_POST['action'] ?? '');
$reason = sanitize($_POST['reason'] ?? '');

if (!$id || !in_array($action, ['approve','reject'])) { jsonResponse(['success'=>false,'message'=>'অবৈধ অনুরোধ।']); }

$pdo = getDB();
$stmt = $pdo->prepare("SELECT p.*,u.full_name,u.email FROM payments p JOIN users u ON p.user_id=u.id WHERE p.id=?");
$stmt->execute([$id]);
$payment = $stmt->fetch();
if (!$payment) { jsonResponse(['success'=>false,'message'=>'পেমেন্ট পাওয়া যায়নি।']); }
if ($payment['status'] !== 'pending') { jsonResponse(['success'=>false,'message'=>'এই পেমেন্ট ইতোমধ্যে প্রক্রিয়া করা হয়েছে।']); }

$pdo->beginTransaction();
try {
    if ($action === 'approve') {
        $pdo->prepare("UPDATE payments SET status='approved',approved_at=NOW() WHERE id=?")->execute([$id]);
        addNotification($payment['user_id'], '✅ পেমেন্ট অনুমোদিত', 'আপনার ৳'.$payment['amount'].' পেমেন্ট অনুমোদিত হয়েছে।');
        logAdmin($admin['id'], 'পেমেন্ট অনুমোদন', 'পেমেন্ট ID: '.$id.' - '.$payment['full_name']);
        $message = 'পেমেন্ট সফলভাবে অনুমোদিত হয়েছে।';
    } else {
        $pdo->prepare("UPDATE payments SET status='rejected',reject_reason=? WHERE id=?")->execute([$reason,$id]);
        addNotification($payment['user_id'], '❌ পেমেন্ট বাতিল', 'আপনার পেমেন্ট বাতিল হয়েছে। কারণ: '.$reason);
        logAdmin($admin['id'], 'পেমেন্ট বাতিল', 'পেমেন্ট ID: '.$id.' - কারণ: '.$reason);
        $message = 'পেমেন্ট বাতিল করা হয়েছে।';
    }
    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    jsonResponse(['success'=>false,'message'=>'সমস্যা হয়েছে।']);
}

jsonResponse(['success'=>true,'message'=>$message]);
