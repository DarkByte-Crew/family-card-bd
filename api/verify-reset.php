<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$code = sanitize($_POST['code'] ?? '');
if (!$email || !$code) { jsonResponse(['success'=>false,'message'=>'ইমেইল এবং কোড দিন।']); }

$pdo = getDB();
$stmt = $pdo->prepare("SELECT * FROM password_resets WHERE email=? AND code=? AND expires_at>NOW() AND used=0 ORDER BY id DESC LIMIT 1");
$stmt->execute([$email,$code]);
if (!$stmt->fetch()) { jsonResponse(['success'=>false,'message'=>'কোডটি ভুল বা মেয়াদ উত্তীর্ণ।']); }

jsonResponse(['success'=>true,'message'=>'কোড যাচাই সফল।']);
