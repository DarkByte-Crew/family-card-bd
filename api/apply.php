<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['success'=>false,'message'=>'অবৈধ অনুরোধ।']); }

requireLogin();
$user = getUser();
if (!$user) { jsonResponse(['success'=>false,'message'=>'লগইন প্রয়োজন।']); }

if (!verifyCSRF($_POST['csrf_token'] ?? '')) { jsonResponse(['success'=>false,'message'=>'নিরাপত্তা যাচাই ব্যর্থ।']); }

// Check existing application
$existing = getApplication($user['id']);
if ($existing) { jsonResponse(['success'=>false,'message'=>'আপনি ইতোমধ্যে আবেদন করেছেন।']); }

$occupation = sanitize($_POST['occupation'] ?? '');
$monthly_income = (float)($_POST['monthly_income'] ?? 0);
$family_members = (int)($_POST['family_members'] ?? 0);
$current_address = sanitize($_POST['current_address'] ?? '');
$permanent_address = sanitize($_POST['permanent_address'] ?? '');
$bkash_number = sanitize($_POST['bkash_number'] ?? '');
$nagad_number = sanitize($_POST['nagad_number'] ?? '');

if (!$occupation || !$monthly_income || !$family_members || !$current_address || !$permanent_address || !$bkash_number || !$nagad_number) {
    jsonResponse(['success'=>false,'message'=>'সকল তথ্য পূরণ করুন।']);
}

// Upload NID Front
if (empty($_FILES['nid_front']['name'])) { jsonResponse(['success'=>false,'message'=>'NID সামনের ছবি আপলোড করুন।']); }
$nidFront = uploadFile($_FILES['nid_front'], 'nid');
if (!$nidFront['success']) { jsonResponse(['success'=>false,'message'=>$nidFront['message']]); }

// Upload NID Back
if (empty($_FILES['nid_back']['name'])) { jsonResponse(['success'=>false,'message'=>'NID পেছনের ছবি আপলোড করুন।']); }
$nidBack = uploadFile($_FILES['nid_back'], 'nid');
if (!$nidBack['success']) { jsonResponse(['success'=>false,'message'=>$nidBack['message']]); }

// Upload Selfie
if (empty($_FILES['selfie']['name'])) { jsonResponse(['success'=>false,'message'=>'সেলফি আপলোড করুন।']); }
$selfie = uploadFile($_FILES['selfie'], 'selfies');
if (!$selfie['success']) { jsonResponse(['success'=>false,'message'=>$selfie['message']]); }

$pdo = getDB();
$stmt = $pdo->prepare("INSERT INTO applications (user_id,occupation,monthly_income,family_members,current_address,permanent_address,bkash_number,nagad_number,nid_front,nid_back,selfie) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
$stmt->execute([$user['id'],$occupation,$monthly_income,$family_members,$current_address,$permanent_address,$bkash_number,$nagad_number,$nidFront['filename'],$nidBack['filename'],$selfie['filename']]);

// Notify user
addNotification($user['id'], 'আবেদন জমা সফল', 'আপনার Family Card আবেদন সফলভাবে জমা হয়েছে। শীঘ্রই যাচাই করা হবে।');

jsonResponse(['success'=>true,'message'=>'আবেদন সফলভাবে জমা হয়েছে! এখন আবেদন ফি পরিশোধ করুন।']);
