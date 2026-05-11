<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['success'=>false,'message'=>'অবৈধ অনুরোধ।']); }
requireLogin();
$user = getUser();
if (!verifyCSRF($_POST['csrf_token'] ?? '')) { jsonResponse(['success'=>false,'message'=>'নিরাপত্তা যাচাই ব্যর্থ।']); }

$application_id = (int)($_POST['application_id'] ?? 0);
$method = sanitize($_POST['method'] ?? '');
$transaction_id = sanitize($_POST['transaction_id'] ?? '');

if (!$application_id || !$method || !$transaction_id) { jsonResponse(['success'=>false,'message'=>'সকল তথ্য পূরণ করুন।']); }
if (!in_array($method, ['bkash','nagad'])) { jsonResponse(['success'=>false,'message'=>'পেমেন্ট পদ্ধতি নির্বাচন করুন।']); }

$pdo = getDB();
// Check existing payment
$stmt = $pdo->prepare("SELECT id FROM payments WHERE user_id=? AND status!='rejected'");
$stmt->execute([$user['id']]);
if ($stmt->fetch()) { jsonResponse(['success'=>false,'message'=>'আপনার পেমেন্ট ইতোমধ্যে জমা আছে।']); }

// Check transaction ID uniqueness
$stmt = $pdo->prepare("SELECT id FROM payments WHERE transaction_id=?");
$stmt->execute([$transaction_id]);
if ($stmt->fetch()) { jsonResponse(['success'=>false,'message'=>'এই Transaction ID আগে ব্যবহার করা হয়েছে।']); }

if (empty($_FILES['screenshot']['name'])) { jsonResponse(['success'=>false,'message'=>'পেমেন্ট স্ক্রিনশট আপলোড করুন।']); }
$screenshot = uploadFile($_FILES['screenshot'], 'payments');
if (!$screenshot['success']) { jsonResponse(['success'=>false,'message'=>$screenshot['message']]); }

$appFee = getSetting('application_fee') ?: APPLICATION_FEE;
$stmt = $pdo->prepare("INSERT INTO payments (user_id,application_id,amount,method,transaction_id,screenshot) VALUES (?,?,?,?,?,?)");
$stmt->execute([$user['id'],$application_id,$appFee,$method,$transaction_id,$screenshot['filename']]);

addNotification($user['id'], 'পেমেন্ট জমা সফল', 'আপনার ৳'.$appFee.' পেমেন্ট জমা হয়েছে। যাচাই চলছে।');

jsonResponse(['success'=>true,'message'=>'পেমেন্ট তথ্য সফলভাবে জমা হয়েছে! অ্যাডমিন যাচাই করবেন।']);
