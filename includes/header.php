<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (isMaintenanceMode() && !isAdminLoggedIn()) {
    $requestUri = $_SERVER['REQUEST_URI'];
    if (strpos($requestUri, '/admin/') === false) {
        die('<!DOCTYPE html><html lang="bn"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>রক্ষণাবেক্ষণ</title><style>*{margin:0;padding:0;box-sizing:border-box}body{background:#0f172a;display:flex;align-items:center;justify-content:center;min-height:100vh;font-family:Arial,sans-serif}div{text-align:center;color:#e2e8f0}h1{font-size:3rem;background:linear-gradient(135deg,#6366f1,#8b5cf6);-webkit-background-clip:text;-webkit-text-fill-color:transparent;margin-bottom:1rem}p{color:#94a3b8;font-size:1.1rem}</style></head><body><div><h1>🔧</h1><h1>রক্ষণাবেক্ষণ চলছে</h1><p>সাইটটি সাময়িকভাবে বন্ধ রয়েছে। শীঘ্রই ফিরে আসছি।</p></div></body></html>');
    }
}

$siteName = getSetting('site_name') ?: SITE_NAME;
$csrfToken = generateCSRF();
$currentUser = isLoggedIn() ? getUser() : null;
$unreadCount = $currentUser ? getUnreadNotificationCount($currentUser['id']) : 0;
?>
<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<meta name="theme-color" content="#6366f1">
<title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?><?php echo $siteName; ?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap">
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
<link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
</head>
<body>
