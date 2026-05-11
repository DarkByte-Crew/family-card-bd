<?php
$pageTitle = 'অ্যাডমিন ড্যাশবোর্ড';
require_once __DIR__ . '/../includes/header.php';
requireAdminLogin();
$pdo = getDB();
$stats = [
  'total_users' => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
  'verified_users' => $pdo->query("SELECT COUNT(*) FROM users WHERE email_verified=1")->fetchColumn(),
  'total_apps' => $pdo->query("SELECT COUNT(*) FROM applications")->fetchColumn(),
  'pending_apps' => $pdo->query("SELECT COUNT(*) FROM applications WHERE status='pending'")->fetchColumn(),
  'approved_apps' => $pdo->query("SELECT COUNT(*) FROM applications WHERE status='approved'")->fetchColumn(),
  'total_payments' => $pdo->query("SELECT COUNT(*) FROM payments WHERE status='approved'")->fetchColumn(),
  'pending_withdraws' => $pdo->query("SELECT COUNT(*) FROM withdraws WHERE status='pending'")->fetchColumn(),
  'total_distributed' => $pdo->query("SELECT COALESCE(SUM(amount),0) FROM transactions WHERE type='credit'")->fetchColumn(),
];
// Monthly chart data (last 6 months)
$chartData = [];
for ($i = 5; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $label = date('M Y', strtotime("-$i months"));
    $users = $pdo->query("SELECT COUNT(*) FROM users WHERE DATE_FORMAT(created_at,'%Y-%m')='$month'")->fetchColumn();
    $apps = $pdo->query("SELECT COUNT(*) FROM applications WHERE DATE_FORMAT(created_at,'%Y-%m')='$month'")->fetchColumn();
    $chartData[] = ['label'=>$label,'users'=>$users,'apps'=>$apps];
}
// Recent activities
$recentUsers = $pdo->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();
$recentApps = $pdo->query("SELECT a.*,u.full_name FROM applications a JOIN users u ON a.user_id=u.id ORDER BY a.created_at DESC LIMIT 5")->fetchAll();
?>
<div class="admin-layout">
  <?php require_once __DIR__ . '/../includes/admin_sidebar.php'; ?>
  <div class="admin-content">
    <div class="admin-topbar">
      <h5 style="margin:0;font-weight:700;">ড্যাশবোর্ড</h5>
      <div style="font-size:13px;color:var(--text-muted);">স্বাগতম, <?php echo htmlspecialchars(getAdmin()['name']); ?></div>
    </div>
    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
      <?php
      $cards = [
        ['মোট ইউজার', $stats['total_users'], '👥', 'rgba(99,102,241,0.15)', 'var(--primary)'],
        ['অনুমোদিত কার্ড', $stats['approved_apps'], '✅', 'rgba(16,185,129,0.15)', 'var(--success)'],
        ['পেন্ডিং আবেদন', $stats['pending_apps'], '⏳', 'rgba(245,158,11,0.15)', 'var(--warning)'],
        ['পেন্ডিং উইথড্র', $stats['pending_withdraws'], '💸', 'rgba(239,68,68,0.15)', 'var(--danger)'],
        ['মোট আবেদন', $stats['total_apps'], '📋', 'rgba(6,182,212,0.15)', 'var(--accent)'],
        ['মোট বিতরণ', '৳'.number_format($stats['total_distributed']), '💰', 'rgba(139,92,246,0.15)', 'var(--secondary)'],
      ];
      foreach ($cards as $i => $c):
      ?>
      <div class="col-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?php echo $i*50; ?>">
        <div class="stat-card">
          <div class="stat-icon" style="background:<?php echo $c[3]; ?>;color:<?php echo $c[4]; ?>;"><?php echo $c[2]; ?></div>
          <div class="stat-value"><?php echo $c[1]; ?></div>
          <div class="stat-label"><?php echo $c[0]; ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <!-- Charts -->
    <div class="row g-3 mb-4">
      <div class="col-lg-8" data-aos="fade-up">
        <div class="glass-card h-100">
          <h6 style="font-weight:700;margin-bottom:20px;">মাসিক পরিসংখ্যান (গত ৬ মাস)</h6>
          <canvas id="monthlyChart" height="120"></canvas>
        </div>
      </div>
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="glass-card h-100">
          <h6 style="font-weight:700;margin-bottom:20px;">আবেদনের অবস্থা</h6>
          <canvas id="statusChart" height="200"></canvas>
        </div>
      </div>
    </div>
    <!-- Recent Data -->
    <div class="row g-3">
      <div class="col-lg-6" data-aos="fade-up">
        <div class="glass-card">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 style="margin:0;font-weight:700;">সাম্প্রতিক ইউজার</h6>
            <a href="<?php echo SITE_URL; ?>/admin/users.php" style="font-size:13px;color:var(--primary);">সব দেখুন →</a>
          </div>
          <div class="table-responsive">
            <table class="table table-sm mb-0">
              <thead><tr><th>নাম</th><th>ইমেইল</th><th>তারিখ</th></tr></thead>
              <tbody>
                <?php foreach ($recentUsers as $u): ?>
                <tr>
                  <td><?php echo htmlspecialchars($u['full_name']); ?></td>
                  <td style="font-size:12px;color:var(--text-muted);"><?php echo htmlspecialchars($u['email']); ?></td>
                  <td style="font-size:12px;color:var(--text-muted);"><?php echo date('d M', strtotime($u['created_at'])); ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
        <div class="glass-card">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 style="margin:0;font-weight:700;">সাম্প্রতিক আবেদন</h6>
            <a href="<?php echo SITE_URL; ?>/admin/applications.php" style="font-size:13px;color:var(--primary);">সব দেখুন →</a>
          </div>
          <div class="table-responsive">
            <table class="table table-sm mb-0">
              <thead><tr><th>নাম</th><th>অবস্থা</th><th>তারিখ</th></tr></thead>
              <tbody>
                <?php foreach ($recentApps as $a): ?>
                <tr>
                  <td><?php echo htmlspecialchars($a['full_name']); ?></td>
                  <td><?php
                    if ($a['status']==='approved') echo '<span class="badge-status badge-approved">অনুমোদিত</span>';
                    elseif ($a['status']==='rejected') echo '<span class="badge-status badge-rejected">বাতিল</span>';
                    else echo '<span class="badge-status badge-pending">পেন্ডিং</span>';
                  ?></td>
                  <td style="font-size:12px;color:var(--text-muted);"><?php echo date('d M', strtotime($a['created_at'])); ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
var labels = <?php echo json_encode(array_column($chartData,'label')); ?>;
var usersData = <?php echo json_encode(array_column($chartData,'users')); ?>;
var appsData = <?php echo json_encode(array_column($chartData,'apps')); ?>;
var chartDefaults = { responsive:true, plugins:{legend:{labels:{color:'#94a3b8'}}}, scales:{x:{ticks:{color:'#64748b'},grid:{color:'rgba(255,255,255,0.05)'}},y:{ticks:{color:'#64748b'},grid:{color:'rgba(255,255,255,0.05)'}}} };
new Chart(document.getElementById('monthlyChart'), { type:'bar', data:{ labels, datasets:[{label:'ইউজার',data:usersData,backgroundColor:'rgba(99,102,241,0.7)',borderRadius:6},{label:'আবেদন',data:appsData,backgroundColor:'rgba(139,92,246,0.7)',borderRadius:6}] }, options:chartDefaults });
var appStats = <?php echo json_encode([$stats['pending_apps'],$stats['approved_apps'],$pdo->query("SELECT COUNT(*) FROM applications WHERE status='rejected'")->fetchColumn()]); ?>;
new Chart(document.getElementById('statusChart'), { type:'doughnut', data:{ labels:['পেন্ডিং','অনুমোদিত','বাতিল'], datasets:[{data:appStats,backgroundColor:['#f59e0b','#10b981','#ef4444'],borderWidth:0,hoverOffset:8}] }, options:{responsive:true,plugins:{legend:{labels:{color:'#94a3b8'}}},cutout:'70%'} });
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
