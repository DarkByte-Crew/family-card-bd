<?php
$pageTitle = 'অ্যাডমিন লগ';
require_once __DIR__ . '/../includes/header.php';
requireAdminLogin();
$pdo = getDB();
$logs = $pdo->query("SELECT l.*,a.name as admin_name FROM admin_logs l JOIN admins a ON l.admin_id=a.id ORDER BY l.created_at DESC LIMIT 200")->fetchAll();
?>
<div class="admin-layout">
  <?php require_once __DIR__ . '/../includes/admin_sidebar.php'; ?>
  <div class="admin-content">
    <div class="admin-topbar">
      <h5 style="margin:0;font-weight:700;">অ্যাডমিন লগ</h5>
    </div>
    <div class="glass-card">
      <div class="d-flex justify-content-end mb-3">
        <input type="text" id="tableSearch" class="form-control" style="max-width:250px;" placeholder="🔍 অনুসন্ধান...">
      </div>
      <div class="table-responsive">
        <table class="table" id="dataTable">
          <thead><tr><th>#</th><th>অ্যাডমিন</th><th>অ্যাকশন</th><th>বিবরণ</th><th>IP</th><th>তারিখ</th></tr></thead>
          <tbody>
            <?php foreach ($logs as $i => $l): ?>
            <tr>
              <td><?php echo $i+1; ?></td>
              <td style="font-weight:600;"><?php echo htmlspecialchars($l['admin_name']); ?></td>
              <td><span style="background:rgba(99,102,241,0.15);color:var(--primary);padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600;"><?php echo htmlspecialchars($l['action']); ?></span></td>
              <td style="font-size:13px;color:var(--text-secondary);"><?php echo htmlspecialchars($l['details']??'-'); ?></td>
              <td style="font-family:monospace;font-size:12px;color:var(--text-muted);"><?php echo htmlspecialchars($l['ip_address']??''); ?></td>
              <td style="font-size:12px;color:var(--text-muted);"><?php echo date('d M Y H:i', strtotime($l['created_at'])); ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
