<?php
require_once __DIR__ . '/../config/config.php';

// PHPMailer is loaded conditionally — if lib files exist, use SMTP, else use mail()
$phpMailerLoaded = false;
if (file_exists(__DIR__ . '/../lib/PHPMailer/PHPMailer.php')) {
    require_once __DIR__ . '/../lib/PHPMailer/PHPMailer.php';
    require_once __DIR__ . '/../lib/PHPMailer/SMTP.php';
    require_once __DIR__ . '/../lib/PHPMailer/Exception.php';
    $phpMailerLoaded = true;
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailException;

function buildMailer(): ?PHPMailer {
    global $phpMailerLoaded;
    if (!$phpMailerLoaded) return null;
    $pdo = getDB();

    // Read SMTP from DB settings, fallback to config constants
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM settings WHERE setting_key IN ('smtp_host','smtp_port','smtp_user','smtp_pass','smtp_from_name')");
    $settings = $stmt ? $stmt->fetchAll(PDO::FETCH_KEY_PAIR) : [];

    $host = $settings['smtp_host'] ?? SMTP_HOST;
    $port = (int)($settings['smtp_port'] ?? SMTP_PORT);
    $user = $settings['smtp_user'] ?? SMTP_USER;
    $pass = $settings['smtp_pass'] ?? SMTP_PASS;
    $name = $settings['smtp_from_name'] ?? SMTP_FROM_NAME;

    if (empty($user)) return null;

    $mail = new PHPMailer(true);
    $mail->CharSet = 'UTF-8';
    $mail->isSMTP();
    $mail->Host = $host;
    $mail->SMTPAuth = true;
    $mail->Username = $user;
    $mail->Password = $pass;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = $port;
    $mail->setFrom($user, $name);
    return $mail;
}

function sendVerificationEmail(string $to, string $name, string $code): bool {
    $subject = 'ইমেইল যাচাইকরণ কোড — Family Card BD';
    $body = getEmailTemplate($name, 'আপনার ইমেইল যাচাইকরণ কোড', "
        <p>আপনার যাচাইকরণ কোড নিচে দেওয়া হলো। এই কোডটি <strong>৩০ মিনিটের</strong> মধ্যে ব্যবহার করুন।</p>
        <div style='text-align:center;margin:30px 0;'>
          <div style='display:inline-block;background:#6366f1;color:#fff;font-size:36px;font-weight:800;letter-spacing:12px;padding:20px 40px;border-radius:16px;'>$code</div>
        </div>
        <p style='color:#94a3b8;font-size:13px;'>যদি আপনি এই অনুরোধ না করে থাকেন, এই ইমেইল উপেক্ষা করুন।</p>
    ");
    return sendEmail($to, $name, $subject, $body);
}

function sendPasswordResetEmail(string $to, string $name, string $code): bool {
    $subject = 'পাসওয়ার্ড রিসেট কোড — Family Card BD';
    $body = getEmailTemplate($name, 'পাসওয়ার্ড পুনরুদ্ধার', "
        <p>আপনার পাসওয়ার্ড রিসেট কোড নিচে দেওয়া হলো। এই কোডটি <strong>১৫ মিনিটের</strong> মধ্যে ব্যবহার করুন।</p>
        <div style='text-align:center;margin:30px 0;'>
          <div style='display:inline-block;background:#ef4444;color:#fff;font-size:36px;font-weight:800;letter-spacing:12px;padding:20px 40px;border-radius:16px;'>$code</div>
        </div>
        <p style='color:#94a3b8;font-size:13px;'>যদি আপনি পাসওয়ার্ড রিসেটের অনুরোধ না করে থাকেন, অবিলম্বে সাপোর্টে যোগাযোগ করুন।</p>
    ");
    return sendEmail($to, $name, $subject, $body);
}

function sendGenericEmail(string $to, string $name, string $subject, string $message): bool {
    $body = getEmailTemplate($name, $subject, "<p>$message</p>");
    return sendEmail($to, $name, $subject, $body);
}

function sendEmail(string $to, string $name, string $subject, string $htmlBody): bool {
    $mailer = buildMailer();
    if ($mailer) {
        try {
            $mailer->addAddress($to, $name);
            $mailer->isHTML(true);
            $mailer->Subject = $subject;
            $mailer->Body = $htmlBody;
            $mailer->AltBody = strip_tags($htmlBody);
            return $mailer->send();
        } catch (MailException $e) {
            error_log('Mail error: ' . $e->getMessage());
        }
    }
    // Fallback: PHP mail()
    $headers = "MIME-Version: 1.0\r\nContent-type:text/html;charset=UTF-8\r\nFrom: Family Card BD <noreply@familycardbd.com>\r\n";
    return @mail($to, '=?UTF-8?B?'.base64_encode($subject).'?=', $htmlBody, $headers);
}

function getEmailTemplate(string $name, string $heading, string $content): string {
    return '<!DOCTYPE html><html lang="bn"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head><body style="margin:0;padding:0;background:#0f172a;font-family:Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#0f172a;min-height:100vh;">
<tr><td align="center" style="padding:40px 16px;">
<table width="600" cellpadding="0" cellspacing="0" style="background:#1e293b;border-radius:20px;overflow:hidden;border:1px solid rgba(99,102,241,0.3);">
<tr><td style="background:linear-gradient(135deg,#6366f1,#8b5cf6);padding:40px;text-align:center;">
  <h1 style="color:#fff;margin:0;font-size:28px;font-weight:800;">Family Card BD</h1>
  <p style="color:rgba(255,255,255,0.8);margin:8px 0 0;font-size:14px;">সামাজিক সুরক্ষা প্রোগ্রাম</p>
</td></tr>
<tr><td style="padding:40px;">
  <h2 style="color:#e2e8f0;margin:0 0 20px;font-size:22px;">'.$heading.'</h2>
  <p style="color:#cbd5e1;margin:0 0 16px;">প্রিয় '.$name.',</p>
  '.$content.'
  <hr style="border:none;border-top:1px solid rgba(255,255,255,0.1);margin:30px 0;">
  <p style="color:#64748b;font-size:12px;margin:0;">এই ইমেইলটি স্বয়ংক্রিয়ভাবে পাঠানো হয়েছে। উত্তর দেবেন না।<br>© '.date('Y').' Family Card BD. সর্বস্বত্ব সংরক্ষিত।</p>
</td></tr>
</table>
</td></tr></table></body></html>';
}
