<?php
$pageTitle = 'Admin Dashboard - PawHome';
require_once '../includes/config.php';
if(!isLoggedIn() || !isAdmin()) { $_SESSION['error']='Admin access only.'; redirect(SITE_URL.'/login.php'); }

$totalUsers   = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='user'")->fetch_assoc()['c'];
$totalPets    = $conn->query("SELECT COUNT(*) as c FROM pets")->fetch_assoc()['c'];
$available    = $conn->query("SELECT COUNT(*) as c FROM pets WHERE status='available'")->fetch_assoc()['c'];
$adopted      = $conn->query("SELECT COUNT(*) as c FROM pets WHERE status='adopted'")->fetch_assoc()['c'];
$pending      = $conn->query("SELECT COUNT(*) as c FROM adoption_requests WHERE status='pending'")->fetch_assoc()['c'];
$totalReqs    = $conn->query("SELECT COUNT(*) as c FROM adoption_requests")->fetch_assoc()['c'];
$approved     = $conn->query("SELECT COUNT(*) as c FROM adoption_requests WHERE status='approved'")->fetch_assoc()['c'];
$rejected     = $conn->query("SELECT COUNT(*) as c FROM adoption_requests WHERE status='rejected'")->fetch_assoc()['c'];
$totalMsgs    = $conn->query("SELECT COUNT(*) as c FROM messages WHERE receiver_id=".$_SESSION['user_id']." AND is_read=0")->fetch_assoc()['c'];

// Recent activity
$recentReqs   = $conn->query("SELECT ar.*, u.name as uname, p.name as pname, p.species FROM adoption_requests ar JOIN users u ON ar.user_id=u.id JOIN pets p ON ar.pet_id=p.id ORDER BY ar.created_at DESC LIMIT 8");
$recentUsers  = $conn->query("SELECT * FROM users WHERE role='user' ORDER BY created_at DESC LIMIT 5");
$logs         = $conn->query("SELECT al.*, u.name FROM activity_logs al LEFT JOIN users u ON al.user_id=u.id ORDER BY al.created_at DESC LIMIT 10");

require_once 'admin_header.php';
?>
<div class="admin-content">
  <div class="admin-topbar">
    <h1 class="admin-title">📊 Dashboard</h1>
    <span style="color:var(--text-muted);font-size:.9rem">Welcome back, <strong><?= htmlspecialchars($_SESSION['name']) ?></strong>! 👋</span>
  </div>

  <!-- STATS GRID -->
  <div class="stats-grid">
    <?php
    $stats = [
      ['👥','Total Users',$totalUsers,'var(--primary)','users.php'],
      ['🐾','Total Pets',$totalPets,'var(--purple)','pets.php'],
      ['✅','Available',$available,'var(--green)','pets.php?status=available'],
      ['🏠','Adopted',$adopted,'var(--secondary)','pets.php?status=adopted'],
      ['⏳','Pending Requests',$pending,'var(--orange)','requests.php?status=pending'],
      ['📋','Total Requests',$totalReqs,'#6366F1','requests.php'],
      ['✔️','Approved',$approved,'var(--green)','requests.php?status=approved'],
      ['📨','Unread Messages',$totalMsgs,'var(--pink)','messages.php'],
    ];
    foreach($stats as $s):
    ?>
    <a href="<?= $s[4] ?>" class="stat-card" style="border-top:3px solid <?= $s[2] ?>">
      <div style="font-size:2rem;margin-bottom:8px"><?= $s[0] ?></div>
      <div style="font-size:2rem;font-weight:800;font-family:'Baloo 2',cursive;color:<?= $s[2] ?>"><?= $s[1+1] ?></div>
      <div style="font-size:.82rem;color:var(--text-muted);font-weight:600"><?= $s[1] ?></div>
    </a>
    <?php endforeach; ?>
  </div>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:25px;">
    <!-- Recent Requests -->
    <div class="admin-card">
      <div class="admin-card-header">
        <h3>⏳ Recent Adoption Requests</h3>
        <a href="requests.php" class="btn btn-primary btn-sm">View All</a>
      </div>
      <div style="overflow-x:auto;">
        <table class="admin-table">
          <thead><tr><th>User</th><th>Pet</th><th>Status</th><th>Date</th></tr></thead>
          <tbody>
          <?php while($r = $recentReqs->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($r['uname']) ?></td>
            <td><a href="../pet-detail.php?id=<?= $r['pet_id'] ?>" style="color:var(--primary)"><?= htmlspecialchars($r['pname']) ?></a></td>
            <td><span class="status-badge status-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
            <td style="font-size:.78rem;color:var(--text-muted)"><span class="live-time" data-time="<?= $r['created_at'] ?>"><?= timeAgo($r['created_at']) ?></span></td>
          </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Activity Log -->
    <div class="admin-card">
      <div class="admin-card-header">
        <h3>📝 Activity Log</h3>
        <a href="logs.php" class="btn btn-outline btn-sm">View All</a>
      </div>
      <div style="display:flex;flex-direction:column;gap:8px;max-height:380px;overflow-y:auto;">
        <?php while($log = $logs->fetch_assoc()): ?>
        <div style="display:flex;gap:10px;align-items:start;padding:10px;background:var(--bg);border-radius:8px;font-size:.83rem;">
          <div style="width:30px;height:30px;background:linear-gradient(135deg,var(--primary),var(--purple));border-radius:8px;display:flex;align-items:center;justify-content:center;color:white;flex-shrink:0;font-size:.75rem"><i class="fas fa-bolt"></i></div>
          <div>
            <div style="font-weight:700"><?= htmlspecialchars($log['name'] ?? 'System') ?></div>
            <div style="color:var(--text-muted)"><?= htmlspecialchars($log['action']) ?></div>
            <div style="color:var(--text-muted);font-size:.75rem"><span class="live-time" data-time="<?= $log['created_at'] ?>"><?= timeAgo($log['created_at']) ?></span></div>
          </div>
        </div>
        <?php endwhile; ?>
      </div>
    </div>
  </div>

  <!-- Recent Users -->
  <div class="admin-card" style="margin-top:25px;">
    <div class="admin-card-header">
      <h3>👥 Recent Users</h3>
      <a href="users.php" class="btn btn-primary btn-sm">Manage Users</a>
    </div>
    <div style="overflow-x:auto;">
      <table class="admin-table">
        <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Joined</th><th>Status</th></tr></thead>
        <tbody>
        <?php while($u = $recentUsers->fetch_assoc()): ?>
        <tr>
          <td style="font-weight:600"><?= htmlspecialchars($u['name']) ?></td>
          <td style="color:var(--text-muted)"><?= htmlspecialchars($u['email']) ?></td>
          <td><?= htmlspecialchars($u['phone'] ?? '-') ?></td>
          <td style="font-size:.78rem;color:var(--text-muted)"><span class="live-time" data-time="<?= $u['created_at'] ?>"><?= timeAgo($u['created_at']) ?></span></td>
          <td><span class="status-badge status-<?= $u['is_active']?'approved':'rejected' ?>"><?= $u['is_active']?'Active':'Inactive' ?></span></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once 'admin_footer.php'; ?>
