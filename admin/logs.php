<?php
$pageTitle = 'Activity Logs - Admin';
require_once '../includes/config.php';
if(!isLoggedIn()||!isAdmin()) redirect(SITE_URL.'/login.php');
$logs = $conn->query("SELECT al.*, u.name FROM activity_logs al LEFT JOIN users u ON al.user_id=u.id ORDER BY al.created_at DESC LIMIT 100");
require_once 'admin_header.php';
?>
<div class="admin-content">
  <div class="admin-topbar"><h1 class="admin-title">📝 Activity Logs</h1></div>
  <div class="admin-card">
    <div style="overflow-x:auto;">
      <table class="admin-table">
        <thead><tr><th>User</th><th>Action</th><th>Details</th><th>IP</th><th>Time</th></tr></thead>
        <tbody>
        <?php while($log = $logs->fetch_assoc()): ?>
        <tr>
          <td style="font-weight:600"><?= htmlspecialchars($log['name']??'System') ?></td>
          <td><?= htmlspecialchars($log['action']) ?></td>
          <td style="color:var(--text-muted);font-size:.82rem"><?= htmlspecialchars($log['details']) ?></td>
          <td style="font-size:.78rem;color:var(--text-muted)"><?= htmlspecialchars($log['ip_address']) ?></td>
          <td style="font-size:.78rem;color:var(--text-muted)"><span class="live-time" data-time="<?= $log['created_at'] ?>"><?= timeAgo($log['created_at']) ?></span></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once 'admin_footer.php'; ?>
