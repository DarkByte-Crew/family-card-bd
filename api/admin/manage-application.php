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
$stmt = $pdo->prepare("SELECT a.*,u.full_name,u.email FROM applications a JOIN users u ON a.user_id=u.id WHERE a.id=?");
$stmt->execute([$id]);
$app = $stmt->fetch();
if (!$app) { jsonResponse(['success'=>false,'message'=>'আবেদন পাওয়া যায়নি।']); }
if ($app['status'] !== 'pending') { jsonResponse(['success'=>false,'message'=>'এই আবেদন ইতোমধ্যে প্রক্রিয়া করা হয়েছে।']); }

$pdo->beginTransaction();
try {
    if ($action === 'approve') {
        $pdo->prepare("UPDATE applications SET status='approved',approved_at=NOW() WHERE id=?")->execute([$id]);
        addNotification($app['user_id'], '✅ আবেদন অনুমোদিত!', 'অভিনন্দন! আপনার Family Card আবেদন অনুমোদিত হয়েছে।');
        sendNotificationEmail($app['email'], $app['full_name'], 'আবেদন অনুমোদিত', 'আপনার Family Card আবেদন সফলভাবে অনুমোদিত হয়েছে।');
        logAdmin($admin['id'], 'আবেদন অনুমোদন', 'আবেদন ID: '.$id.' - '.$app['full_name']);
        $message = 'আবেদন সফলভাবে অনুমোদিত হয়েছে।';
    } else {
        $pdo->prepare("UPDATE applications SET status='rejected',reject_reason=? WHERE id=?")->execute([$reason,$id]);
        addNotification($app['user_id'], '❌ আবেদন বাতিল', 'দুঃখিত, আপনার আবেদন বাতিল হয়েছে। কারণ: '.$reason);
        sendNotificationEmail($app['email'], $app['full_name'], 'আবেদন বাতিল', 'আপনার আবেদন বাতিল হয়েছে। কারণ: '.$reason);
        logAdmin($admin['id'], 'আবেদন বাতিল', 'আবেদন ID: '.$id.' - কারণ: '.$reason);
        $message = 'আবেদন বাতিল করা হয়েছে।';
    }
    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    jsonResponse(['success'=>false,'message'=>'সমস্যা হয়েছে: '.$e->getMessage()]);
}

jsonResponse(['success'=>true,'message'=>$message]);
