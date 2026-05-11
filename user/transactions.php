<?php
$pageTitle = 'লেনদেন';
require_once __DIR__ . '/../includes/header.php';
requireLogin();
$user = getUser();
$pdo = getDB();
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE user_id=? ORDER BY created_at DESC");
$stmt->execute([$user['id']]);
$transactions = $stmt->fetchAll();
?>
<div class="user-layout">
  <?php require_once __DIR__ . '/../includes/user_sidebar.php'; ?>
  <div class="user-content">
    <div class="d-flex align-items-center gap-3 mb-4">
      <button class="btn btn-sm d-lg-none" id="sidebarToggle" style="background:var(--bg-card);border:1px solid var(--border);color:var(--text-primary);border-radius:10px;padding:8px 12px;"><i class="bi bi-list fs-5"></i></button>
      <h5 class="mb-0" style="font-weight:700;">লেনদেন ইতিহাস</h5>
    </div>
    <div class="glass-card" data-aos="fade-up">
      <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h6 style="margin:0;font-weight:700;">সকল লেনদেন</h6>
        <input type="text" id="tableSearch" class="form-control" style="max-width:250px;" placeholder="🔍 অনুসন্ধান করুন...">
      </div>
      <?php if (empty($transactions)): ?>
      <div class="text-center py-5" style="color:var(--text-muted);">
        <div style="font-size:48px;margin-bottom:16px;">💸</div>
        কোনো লেনদেন নেই।
      </div>
      <?php else: ?>
      <div class="table-responsive">
        <table class="table mb-0" id="dataTable">
          <thead><tr><th>#</th><th>বিবরণ</th><th>ধরন</th><th>পরিমাণ</th><th>তারিখ ও সময়</th></tr></thead>
          <tbody>
            <?php foreach ($transactions as $i => $t): ?>
            <tr>
              <td style="color:var(--text-muted);"><?php echo $i+1; ?></td>
              <td><?php echo htmlspecialchars($t['description']); ?></td>
              <td><?php
                $labels=['credit'=>['ক্রেডিট','badge-approved'],'debit'=>['ডেবিট','badge-rejected'],'withdraw'=>['উইথড্র','badge-pending'],'payment'=>['পেমেন্ট','']];
                $l=$labels[$t['type']]??[$t['type'],''];
                echo '<span class="badge-status '.$l[1].'">'.$l[0].'</span>';
              ?></td>
              <td style="font-weight:700;color:<?php echo $t['type']==='credit'?'var(--success)':'var(--danger)'; ?>;">
                <?php echo ($t['type']==='credit'?'+':'-').formatTaka($t['amount']); ?>
              </td>
              <td style="font-size:13px;color:var(--text-muted);"><?php echo date('d M Y, h:i A', strtotime($t['created_at'])); ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
