<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['success'=>false,'message'=>'অবৈধ অনুরোধ।']); }
requireLogin();
$user = getUser();
if (!verifyCSRF($_POST['csrf_token'] ?? '')) { jsonResponse(['success'=>false,'message'=>'নিরাপত্তা যাচাই ব্যর্থ।']); }

if (empty($_FILES['profile_picture']['name'])) { jsonResponse(['success'=>false,'message'=>'ছবি নির্বাচন করুন।']); }

$upload = uploadFile($_FILES['profile_picture'], 'profiles');
if (!$upload['success']) { jsonResponse(['success'=>false,'message'=>$upload['message']]); }

// Delete old picture
$old = $user['profile_picture'];
if ($old && $old !== 'default.png') {
    $oldPath = UPLOAD_PATH . 'profiles/' . $old;
    if (file_exists($oldPath)) unlink($oldPath);
}

getDB()->prepare("UPDATE users SET profile_picture=? WHERE id=?")->execute([$upload['filename'], $user['id']]);
jsonResponse(['success'=>true,'message'=>'প্রোফাইল ছবি আপডেট হয়েছে।']);
