<?php
$pageTitle = 'Notifications - PawHome';
require_once 'includes/config.php';
if(!isLoggedIn()) redirect(SITE_URL.'/login.php');
$userId = $_SESSION['user_id'];

// Mark all as read
if(isset($_GET['mark_all'])) {
    $conn->query("UPDATE notifications SET is_read=1 WHERE user_id=$userId");
    redirect(SITE_URL.'/notifications.php');
}
// Mark single
if(isset($_GET['mark']) && is_numeric($_GET['mark'])) {
    $nid = (int)$_GET['mark'];
    $conn->query("UPDATE notifications SET is_read=1 WHERE id=$nid AND user_id=$userId");
}

$notifs = $conn->query("SELECT * FROM notifications WHERE user_id=$userId ORDER BY created_at DESC");
require_once 'includes/header.php';
?>
<section style="padding:40px 0 60px;">
  <div class="container" style="max-width:750px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;flex-wrap:wrap;gap:15px;">
      <div>
        <h1 style="font-family:'Baloo 2',cursive;font-size:2rem;font-weight:800">🔔 Notifications</h1>
        <p style="color:var(--text-muted)">Stay up to date with your activity</p>
      </div>
      <a href="?mark_all=1" class="btn btn-outline btn-sm"><i class="fas fa-check-double"></i> Mark All Read</a>
    </div>
    <?php if($notifs->num_rows === 0): ?>
    <div style="text-align:center;padding:80px 20px;">
      <div style="font-size:5rem;margin-bottom:20px">🔕</div>
      <h2 style="font-family:'Baloo 2',cursive;font-size:1.8rem">No Notifications Yet</h2>
    </div>
    <?php else: ?>
    <div style="display:flex;flex-direction:column;gap:10px;">
      <?php while($n = $notifs->fetch_assoc()):
        $typeIcons = ['welcome'=>['🎉','rgba(99,102,241,.1)','#6366F1'],'adoption'=>['🐾','rgba(255,107,107,.1)','#FF6B6B'],'info'=>['ℹ️','rgba(16,185,129,.1)','#10B981'],'default'=>['📢','rgba(245,158,11,.1)','#F59E0B']];
        $ti = $typeIcons[$n['type']] ?? $typeIcons['default'];
      ?>
      <div style="display:flex;gap:15px;align-items:start;padding:16px 20px;background:var(--card);border-radius:12px;box-shadow:var(--shadow);border-left:4px solid <?= $n['is_read']?'var(--border)':$ti[2] ?>;opacity:<?= $n['is_read']?.7:1 ?>">
        <div style="font-size:1.6rem;width:40px;height:40px;display:flex;align-items:center;justify-content:center;background:<?= $ti[1] ?>;border-radius:50%;flex-shrink:0"><?= $ti[0] ?></div>
        <div style="flex:1">
          <div style="font-weight:700;margin-bottom:3px;font-size:.95rem"><?= htmlspecialchars($n['title']) ?></div>
          <div style="color:var(--text-muted);font-size:.87rem;line-height:1.5">
            <?php
              // URL থাকলে clickable link বানাও
              $msg = htmlspecialchars($n['message']);
              $msg = preg_replace(
                '/(https?:\/\/[^\s]+)/',
                '<a href="$1" target="_blank" style="color:var(--primary);font-weight:600;text-decoration:underline;">🐾 Download Adoption Agreement</a>',
                $msg
              );
              echo $msg;
            ?>
          </div>
          <div style="font-size:.78rem;color:var(--text-muted);margin-top:5px"><span class="live-time" data-time="<?= $n['created_at'] ?>"><?= timeAgo($n['created_at']) ?></span></div>
        </div>
        <?php if(!$n['is_read']): ?>
        <a href="?mark=<?= $n['id'] ?>" style="width:10px;height:10px;background:var(--primary);border-radius:50%;display:block;margin-top:5px;flex-shrink:0" title="Mark as read"></a>
        <?php endif; ?>
      </div>
      <?php endwhile; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php require_once 'includes/footer.php'; ?>