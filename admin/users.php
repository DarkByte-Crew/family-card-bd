<?php
$pageTitle = 'ব্যবহারকারী ব্যবস্থাপনা';
require_once __DIR__ . '/../includes/header.php';
requireAdminLogin();
$pdo = getDB();
$users = $pdo->query("SELECT u.*, (SELECT COUNT(*) FROM applications WHERE user_id=u.id) as has_app, (SELECT balance FROM wallets WHERE user_id=u.id) as balance FROM users u ORDER BY u.created_at DESC")->fetchAll();
$csrfToken = generateCSRF();
?>
<div class="admin-layout">
  <?php require_once __DIR__ . '/../includes/admin_sidebar.php'; ?>
  <div class="admin-content">
    <div class="admin-topbar">
      <h5 style="margin:0;font-weight:700;">ব্যবহারকারী ব্যবস্থাপনা</h5>
      <span style="font-size:14px;color:var(--text-muted);">মোট: <?php echo count($users); ?> জন</span>
    </div>
    <div class="glass-card">
      <div class="d-flex justify-content-between mb-3">
        <div></div>
        <input type="text" id="tableSearch" class="form-control" style="max-width:250px;" placeholder="🔍 অনুসন্ধান...">
      </div>
      <div class="table-responsive">
        <table class="table" id="dataTable">
          <thead><tr><th>#</th><th>নাম</th><th>মোবাইল</th><th>ভেরিফাই</th><th>স্ট্যাটাস</th><th>ব্যালেন্স</th><th>যোগদান</th><th>অ্যাকশন</th></tr></thead>
          <tbody>
            <?php foreach ($users as $i => $u): ?>
            <tr>
              <td><?php echo $i+1; ?></td>
              <td><div style="font-weight:600;"><?php echo htmlspecialchars($u['full_name']); ?></div><div style="font-size:12px;color:var(--text-muted);"><?php echo htmlspecialchars($u['email']); ?></div></td>
              <td><?php echo htmlspecialchars($u['mobile']); ?></td>
              <td><?php echo $u['email_verified'] ? '<span class="badge-status badge-approved">✓</span>' : '<span class="badge-status badge-pending">✗</span>'; ?></td>
              <td><?php echo $u['status']==='active' ? '<span class="badge-status badge-approved">সক্রিয়</span>' : '<span class="badge-status badge-rejected">ব্যান</span>'; ?></td>
              <td style="font-weight:600;color:var(--success);"><?php echo formatTaka($u['balance']??0); ?></td>
              <td style="font-size:12px;color:var(--text-muted);"><?php echo date('d M Y', strtotime($u['created_at'])); ?></td>
              <td>
                <?php if ($u['status']==='active'): ?>
                <button class="btn btn-sm btn-danger-grad" onclick="banUser(<?php echo $u['id']; ?>)"><i class="bi bi-ban"></i></button>
                <?php else: ?>
                <button class="btn btn-sm btn-success-grad" onclick="unbanUser(<?php echo $u['id']; ?>)"><i class="bi bi-check"></i></button>
                <?php endif; ?>
                <button class="btn btn-sm btn-danger-grad" onclick="deleteUser(<?php echo $u['id']; ?>)"><i class="bi bi-trash"></i></button>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<script>
var siteUrl='<?php echo SITE_URL; ?>';var csrf='<?php echo $csrfToken; ?>';
function banUser(id){showConfirm('ব্যান করুন','এই ব্যবহারকারীকে ব্যান করবেন?',function(){$.post(siteUrl+'/api/admin/manage-user.php',{id:id,action:'ban',csrf_token:csrf},function(res){var d=typeof res==='string'?JSON.parse(res):res;if(d.success)location.reload();else showError(d.message);});});}
function unbanUser(id){$.post(siteUrl+'/api/admin/manage-user.php',{id:id,action:'unban',csrf_token:csrf},function(res){var d=typeof res==='string'?JSON.parse(res):res;if(d.success)location.reload();else showError(d.message);});}
function deleteUser(id){showConfirm('ডিলিট করুন','এই ব্যবহারকারীকে স্থায়ীভাবে মুছে ফেলবেন?',function(){$.post(siteUrl+'/api/admin/manage-user.php',{id:id,action:'delete',csrf_token:csrf},function(res){var d=typeof res==='string'?JSON.parse(res):res;if(d.success)location.reload();else showError(d.message);});});}
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
