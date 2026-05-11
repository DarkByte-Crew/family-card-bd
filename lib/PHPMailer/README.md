# PHPMailer Library

এই ফোল্ডারে PHPMailer এর ৩টি ফাইল রাখুন:
- `PHPMailer.php`
- `SMTP.php`
- `Exception.php`

## ডাউনলোড করুন

**GitHub থেকে সরাসরি:**
1. https://github.com/PHPMailer/PHPMailer এ যান
2. `src/` ফোল্ডার থেকে নিচের ৩টি ফাইল ডাউনলোড করুন:
   - `PHPMailer.php` → `lib/PHPMailer/PHPMailer.php`
   - `SMTP.php` → `lib/PHPMailer/SMTP.php`
   - `Exception.php` → `lib/PHPMailer/Exception.php`

## নেমস্পেস পরিবর্তন (গুরুত্বপূর্ণ!)

যদি PHPMailer v6.x ব্যবহার করেন, তাহলে ফাইলগুলোর নেমস্পেস `PHPMailer\PHPMailer` থেকে পরিবর্তন করার **প্রয়োজন নেই**। mailer.php ইতোমধ্যে সঠিক নেমস্পেস ব্যবহার করছে।

## ইমেইল কাজ না করলে

`config/config.php` এ SMTP তথ্য সঠিকভাবে দেওয়া থাকলে Gmail এর App Password ব্যবহার করুন। PHPMailer না থাকলে PHP এর `mail()` ফাংশন ব্যবহার হবে।
