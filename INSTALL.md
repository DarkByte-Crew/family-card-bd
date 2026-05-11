# Family Card BD — ইনস্টলেশন গাইড

## সিস্টেম প্রয়োজনীয়তা
- PHP 8.0+
- MySQL 5.7+ / MariaDB 10.3+
- InfinityFree বা যেকোনো ওয়েব হোস্টিং

---

## ধাপ ১: ফাইল আপলোড

1. `family-card-bd` ফোল্ডারের সমস্ত ফাইল আপনার হোস্টিং এর `public_html` ফোল্ডারে আপলোড করুন।
   - সরাসরি `public_html/` এ আপলোড করলে সাইট `yourdomain.com` এ চলবে
   - `public_html/family-card-bd/` এ আপলোড করলে `yourdomain.com/family-card-bd` এ চলবে

---

## ধাপ ২: ডেটাবেস তৈরি

1. হোস্টিং cPanel থেকে **MySQL Databases** খুলুন
2. নতুন ডেটাবেস তৈরি করুন: `familycardbd`
3. নতুন ডেটাবেস ব্যবহারকারী তৈরি করুন এবং সব অনুমতি দিন
4. **phpMyAdmin** খুলুন
5. `familycardbd` ডেটাবেস নির্বাচন করুন
6. **Import** বাটনে ক্লিক করুন
7. `database.sql` ফাইলটি আপলোড করে **Go** বাটন চাপুন

---

## ধাপ ৩: কনফিগারেশন

`config/config.php` ফাইলটি খুলুন এবং নিচের তথ্যগুলো পরিবর্তন করুন:

```php
define('SITE_URL', 'https://yourdomain.com');      // আপনার ডোমেইন
define('DB_HOST', 'localhost');                     // সাধারণত localhost
define('DB_USER', 'your_db_user');                 // ডেটাবেস ব্যবহারকারী
define('DB_PASS', 'your_db_password');             // ডেটাবেস পাসওয়ার্ড
define('DB_NAME', 'familycardbd');                 // ডেটাবেসের নাম

// ইমেইল সেটিংস (Gmail App Password ব্যবহার করুন)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'your@gmail.com');
define('SMTP_PASS', 'your_app_password');
```

---

## ধাপ ৪: PHPMailer সেটআপ (ইমেইল পাঠানোর জন্য)

1. https://github.com/PHPMailer/PHPMailer/tree/master/src থেকে ডাউনলোড করুন:
   - `PHPMailer.php` → `lib/PHPMailer/PHPMailer.php`
   - `SMTP.php` → `lib/PHPMailer/SMTP.php`
   - `Exception.php` → `lib/PHPMailer/Exception.php`

> **নোট:** PHPMailer না থাকলেও সাইট কাজ করবে, তবে ইমেইল পাঠানো যাবে না।

---

## ধাপ ৫: ফোল্ডার পারমিশন

InfinityFree তে uploads ফোল্ডারের পারমিশন `755` করুন:
- `uploads/nid/`
- `uploads/payments/`
- `uploads/profiles/`
- `uploads/selfies/`

---

## ডিফল্ট অ্যাডমিন লগইন

- **URL:** `yourdomain.com/admin/login.php`
- **ইমেইল:** `admin@familycardbd.com`
- **পাসওয়ার্ড:** `password`

> ⚠️ প্রথম লগইনের পরে অবশ্যই পাসওয়ার্ড পরিবর্তন করুন!

---

## সমস্যা সমাধান

### ডেটাবেস সংযোগ ব্যর্থ
- `config/config.php` এ DB তথ্য সঠিক কিনা যাচাই করুন
- হোস্টিং এর DB hostname অনেক সময় `localhost` এর বদলে অন্য কিছু হয়

### ফাইল আপলোড হচ্ছে না
- `uploads/` ফোল্ডারের পারমিশন `755` করুন
- ফাইলের সাইজ সর্বোচ্চ ৫MB হতে হবে

### ইমেইল যাচ্ছে না
- Gmail এর App Password ব্যবহার করুন (নিয়মিত পাসওয়ার্ড নয়)
- Gmail অ্যাকাউন্টে 2-Step Verification চালু করুন
- `smtp_user` ও `smtp_pass` সঠিকভাবে দিন

### 500 Error
- `error_reporting(E_ALL)` এবং `ini_set('display_errors', 1)` সাময়িকভাবে `config/config.php` এ চালু করুন

---

## সাপোর্ট

যেকোনো সমস্যায় `admin@familycardbd.com` এ যোগাযোগ করুন।
