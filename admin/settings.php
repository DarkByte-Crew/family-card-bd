<?php
$pageTitle = 'সেটিংস';
require_once __DIR__ . '/../includes/header.php';
requireAdminLogin();
$pdo = getDB();
$csrfToken = generateCSRF();
$settingsAll = $pdo->query("SELECT * FROM settings")->fetchAll(PDO::FETCH_KEY_PAIR);
// Flatten
$s = [];
foreach ($pdo->query("SELECT setting_key,setting_value FROM settings")->fetchAll() as $row) {
    $s[$row['setting_key']] = $row['setting_value'];
}
?>
<div class="admin-layout">
  <?php require_once __DIR__ . '/../includes/admin_sidebar.php'; ?>
  <div class="admin-content">
    <div class="admin-topbar">
      <h5 style="margin:0;font-weight:700;">সেটিংস</h5>
    </div>
    <div class="row g-4">
      <!-- General Settings -->
      <div class="col-lg-6">
        <div class="glass-card" data-aos="fade-up">
          <h6 style="font-weight:700;margin-bottom:20px;"><i class="bi bi-globe me-2" style="color:var(--primary);"></i>সাধারণ সেটিংস</h6>
          <form id="generalForm">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <input type="hidden" name="form_type" value="general">
            <div class="mb-3">
              <label class="form-label">সাইটের নাম</label>
              <input type="text" class="form-control" name="site_name" value="<?php echo htmlspecialchars($s['site_name']??'Family Card BD'); ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">bKash নম্বর</label>
              <input type="tel" class="form-control" name="bkash_number" value="<?php echo htmlspecialchars($s['bkash_number']??''); ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Nagad নম্বর</label>
              <input type="tel" class="form-control" name="nagad_number" value="<?php echo htmlspecialchars($s['nagad_number']??''); ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">সর্বনিম্ন উইথড্র (টাকা)</label>
              <input type="number" class="form-control" name="min_withdraw" value="<?php echo $s['min_withdraw']??100; ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">আবেদন ফি (টাকা)</label>
              <input type="number" class="form-control" name="application_fee" value="<?php echo $s['application_fee']??500; ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">রক্ষণাবেক্ষণ মোড</label>
              <select class="form-select" name="maintenance_mode">
                <option value="0" <?php echo ($s['maintenance_mode']??'0')==='0'?'selected':''; ?>>বন্ধ</option>
                <option value="1" <?php echo ($s['maintenance_mode']??'0')==='1'?'selected':''; ?>>চালু</option>
              </select>
            </div>
            <button type="submit" class="btn-gradient btn w-100">সেটিংস সেভ করুন</button>
          </form>
        </div>
      </div>
      <!-- SMTP Settings -->
      <div class="col-lg-6">
        <div class="glass-card" data-aos="fade-up" data-aos-delay="100">
          <h6 style="font-weight:700;margin-bottom:20px;"><i class="bi bi-envelope me-2" style="color:var(--primary);"></i>ইমেইল (SMTP) সেটিংস</h6>
          <div class="alert alert-info mb-3" style="font-size:12px;"><i class="bi bi-info-circle me-1"></i>Gmail ব্যবহার করলে App Password ব্যবহার করুন।</div>
          <form id="smtpForm">
            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
            <input type="hidden" name="form_type" value="smtp">
            <div class="mb-3">
              <label class="form-label">SMTP Host</label>
              <input type="text" class="form-control" name="smtp_host" value="<?php echo htmlspecialchars($s['smtp_host']??'smtp.gmail.com'); ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">SMTP Port</label>
              <input type="number" class="form-control" name="smtp_port" value="<?php echo $s['smtp_port']??587; ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Gmail ঠিকানা</label>
              <input type="email" class="form-control" name="smtp_user" value="<?php echo htmlspecialchars($s['smtp_user']??''); ?>">
            </div>
            <div class="mb-3">
              <label class="form-label">Gmail App Password</label>
              <div class="input-group">
                <input type="password" class="form-control" name="smtp_pass" value="<?php echo htmlspecialchars($s['smtp_pass']??''); ?>">
                <button type="button" class="input-group-text toggle-password" style="cursor:pointer;"><i class="bi bi-eye"></i></button>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">প্রেরকের নাম</label>
              <input type="text" class="form-control" name="smtp_from_name" value="<?php echo htmlspecialchars($s['smtp_from_name']??'Family Card BD'); ?>">
            </div>
            <button type="submit" class="btn-gradient btn w-100">SMTP সেটিংস সেভ করুন</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
var siteUrl='<?php echo SITE_URL; ?>';
$('#generalForm').on('submit',function(e){e.preventDefault();ajaxSubmit(this,siteUrl+'/api/admin/save-settings.php',function(d){showSuccess(d.message);});});
$('#smtpForm').on('submit',function(e){e.preventDefault();ajaxSubmit(this,siteUrl+'/api/admin/save-settings.php',function(d){showSuccess(d.message);});});
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
