<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['success'=>false,'message'=>'অবৈধ অনুরোধ।']); }
requireLogin();
$user = getUser();
if (!verifyCSRF($_POST['csrf_token'] ?? '')) { jsonResponse(['success'=>false,'message'=>'নিরাপত্তা যাচাই ব্যর্থ।']); }

$full_name = sanitize($_POST['full_name'] ?? '');
$mobile = sanitize($_POST['mobile'] ?? '');
$father_name = sanitize($_POST['father_name'] ?? '');
$mother_name = sanitize($_POST['mother_name'] ?? '');
$division = sanitize($_POST['division'] ?? '');
$district = sanitize($_POST['district'] ?? '');
$address = sanitize($_POST['address'] ?? '');

if (!$full_name || !$mobile) { jsonResponse(['success'=>false,'message'=>'নাম এবং মোবাইল নম্বর দিন।']); }

$pdo = getDB();
// Check mobile uniqueness
$stmt = $pdo->prepare("SELECT id FROM users WHERE mobile=? AND id!=?");
$stmt->execute([$mobile, $user['id']]);
if ($stmt->fetch()) { jsonResponse(['success'=>false,'message'=>'এই মোবাইল নম্বর ইতোমধ্যে ব্যবহৃত।']); }

$pdo->prepare("UPDATE users SET full_name=?,mobile=?,father_name=?,mother_name=?,division=?,district=?,address=? WHERE id=?")
    ->execute([$full_name,$mobile,$father_name,$mother_name,$division,$district,$address,$user['id']]);

jsonResponse(['success'=>true,'message'=>'প্রোফাইল তথ্য সফলভাবে আপডেট হয়েছে।']);
