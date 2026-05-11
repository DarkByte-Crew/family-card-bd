<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['success'=>false,'message'=>'অবৈধ অনুরোধ।']); }
requireAdminLogin();
$admin = getAdmin();
if (!verifyCSRF($_POST['csrf_token'] ?? '')) { jsonResponse(['success'=>false,'message'=>'নিরাপত্তা যাচাই ব্যর্থ।']); }

$form_type = sanitize($_POST['form_type'] ?? '');
$pdo = getDB();

function saveSetting($pdo, $key, $value) {
    $stmt = $pdo->prepare("SELECT id FROM settings WHERE setting_key=?");
    $stmt->execute([$key]);
    if ($stmt->fetch()) {
        $pdo->prepare("UPDATE settings SET setting_value=? WHERE setting_key=?")->execute([$value,$key]);
    } else {
        $pdo->prepare("INSERT INTO settings (setting_key,setting_value) VALUES (?,?)")->execute([$key,$value]);
    }
}

if ($form_type === 'general') {
    $fields = ['site_name','bkash_number','nagad_number','min_withdraw','application_fee','maintenance_mode'];
    foreach ($fields as $f) {
        saveSetting($pdo, $f, sanitize($_POST[$f] ?? ''));
    }
    logAdmin($admin['id'],'সেটিংস সেভ','সাধারণ সেটিংস আপডেট');
    jsonResponse(['success'=>true,'message'=>'সেটিংস সফলভাবে সেভ হয়েছে।']);
} elseif ($form_type === 'smtp') {
    $fields = ['smtp_host','smtp_port','smtp_user','smtp_pass','smtp_from_name'];
    foreach ($fields as $f) {
        saveSetting($pdo, $f, sanitize($_POST[$f] ?? ''));
    }
    logAdmin($admin['id'],'SMTP সেটিংস সেভ','SMTP কনফিগারেশন আপডেট');
    jsonResponse(['success'=>true,'message'=>'SMTP সেটিংস সেভ হয়েছে।']);
} else {
    jsonResponse(['success'=>false,'message'=>'অবৈধ ফর্ম।']);
}
