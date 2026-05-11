<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['success'=>false,'message'=>'অবৈধ অনুরোধ।']); }
requireAdminLogin();
$admin = getAdmin();
if (!verifyCSRF($_POST['csrf_token'] ?? '')) { jsonResponse(['success'=>false,'message'=>'নিরাপত্তা যাচাই ব্যর্থ।']); }

$action = sanitize($_POST['action'] ?? 'add');
$pdo = getDB();

if ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    if (!$id) { jsonResponse(['success'=>false,'message'=>'অবৈধ অনুরোধ।']); }
    $pdo->prepare("DELETE FROM notices WHERE id=?")->execute([$id]);
    logAdmin($admin['id'], 'বিজ্ঞপ্তি মুছুন', 'Notice ID: '.$id);
    jsonResponse(['success'=>true,'message'=>'বিজ্ঞপ্তি মুছে ফেলা হয়েছে।']);
}

$title = sanitize($_POST['title'] ?? '');
$content = sanitize($_POST['content'] ?? '');
if (!$title || !$content) { jsonResponse(['success'=>false,'message'=>'শিরোনাম ও বিষয়বস্তু দিন।']); }

// Deactivate all, activate new
$pdo->query("UPDATE notices SET is_active=0");
$stmt = $pdo->prepare("INSERT INTO notices (title,content,is_active) VALUES (?,?,1)");
$stmt->execute([$title,$content]);
logAdmin($admin['id'], 'বিজ্ঞপ্তি যোগ', 'শিরোনাম: '.$title);

jsonResponse(['success'=>true,'message'=>'বিজ্ঞপ্তি সফলভাবে প্রকাশ করা হয়েছে।']);
