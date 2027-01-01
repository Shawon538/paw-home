<?php
$pageTitle = 'Messages - Admin';
require_once '../includes/config.php';
if(!isLoggedIn()||!isAdmin()) redirect(SITE_URL.'/login.php');
$adminId = $_SESSION['user_id'];

$chatWith = (int)($_GET['to'] ?? 0);
$otherUser = null;
if($chatWith) {
    $otherUser = $conn->query("SELECT * FROM users WHERE id=$chatWith")->fetch_assoc();
}

if($_SERVER['REQUEST_METHOD']==='POST' && !empty($_POST['message']) && $chatWith) {
    $msg = $conn->real_escape_string(trim($_POST['message']));
    $conn->query("INSERT INTO messages (sender_id, receiver_id, message) VALUES ($adminId, $chatWith, '$msg')");
    $conn->query("INSERT INTO notifications (user_id, title, message, type) VALUES ($chatWith, 'New message from Admin', '$msg', 'info')");
    redirect(SITE_URL.'/admin/messages.php?to='.$chatWith);
}

if($chatWith) {
    $conn->query("UPDATE messages SET is_read=1 WHERE sender_id=$chatWith AND receiver_id=$adminId");
}

// All conversations
$convos = $conn->query("
    SELECT u.id, u.name, u.email, u.profile_image,
        (SELECT message FROM messages WHERE (sender_id=u.id AND receiver_id=$adminId) OR (sender_id=$adminId AND receiver_id=u.id) ORDER BY created_at DESC LIMIT 1) as last_msg,
        (SELECT created_at FROM messages WHERE (sender_id=u.id AND receiver_id=$adminId) OR (sender_id=$adminId AND receiver_id=u.id) ORDER BY created_at DESC LIMIT 1) as last_time,
        (SELECT COUNT(*) FROM messages WHERE sender_id=u.id AND receiver_id=$adminId AND is_read=0) as unread
    FROM users u
    WHERE u.id != $adminId AND u.id IN (
        SELECT DISTINCT IF(sender_id=$adminId, receiver_id, sender_id) FROM messages WHERE sender_id=$adminId OR receiver_id=$adminId
    )
    ORDER BY last_time DESC
");

$msgs = null;
if($chatWith && $otherUser) {
    $msgs = $conn->query("SELECT m.*, u.name as sname FROM messages m JOIN users u ON m.sender_id=u.id WHERE (m.sender_id=$adminId AND m.receiver_id=$chatWith) OR (m.sender_id=$chatWith AND m.receiver_id=$adminId) ORDER BY m.created_at ASC");
}
require_once 'admin_header.php';
?>
<div class="admin-content" style="padding:20px;">
  <div class="admin-topbar" style="margin-bottom:16px;"><h1 class="admin-title">💬 Messages</h1></div>
  <div style="display:grid;grid-template-columns:300px 1fr;gap:20px;height:calc(100vh - 180px);min-height:500px;">
    <!-- List -->
    <div class="admin-card" style="overflow:hidden;display:flex;flex-direction:column;">
      <div style="padding:12px 16px;border-bottom:1px solid var(--border);font-weight:700;font-size:.9rem">Conversations</div>
      <div style="flex:1;overflow-y:auto;">
        <?php if($convos->num_rows === 0): ?>
        <div style="padding:30px;text-align:center;color:var(--text-muted);font-size:.9rem">No conversations yet</div>
        <?php endif; ?>
        <?php while($c = $convos->fetch_assoc()):
          $img = $c['profile_image']==='default.png' ? SITE_URL.'/assets/images/default-avatar.svg' : UPLOAD_URL.'profiles/'.$c['profile_image'];
        ?>
        <a href="messages.php?to=<?= $c['id'] ?>" style="display:flex;align-items:center;gap:10px;padding:12px 16px;border-bottom:1px solid var(--border);text-decoration:none;background:<?= $chatWith==$c['id']?'rgba(255,107,107,.08)':'transparent' ?>;transition:background .15s;" onmouseover="this.style.background='rgba(255,107,107,.05)'" onmouseout="this.style.background='<?= $chatWith==$c['id']?'rgba(255,107,107,.08)':'transparent' ?>'">
          <img src="<?= $img ?>" style="width:38px;height:38px;border-radius:50%;object-fit:cover;flex-shrink:0;border:2px solid var(--border)">
          <div style="flex:1;min-width:0;">
            <div style="font-weight:700;font-size:.87rem;color:var(--text)"><?= htmlspecialchars($c['name']) ?></div>
            <div style="font-size:.76rem;color:var(--text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= htmlspecialchars($c['last_msg']??'') ?></div>
          </div>
          <?php if($c['unread'] > 0): ?>
          <span style="background:var(--primary);color:white;border-radius:50%;width:18px;height:18px;display:flex;align-items:center;justify-content:center;font-size:.68rem;font-weight:700;flex-shrink:0"><?= $c['unread'] ?></span>
          <?php endif; ?>
        </a>
        <?php endwhile; ?>
      </div>
    </div>

    <!-- Chat -->
    <div class="admin-card" style="overflow:hidden;display:flex;flex-direction:column;">
      <?php if($otherUser && $msgs): ?>
      <!-- Header -->
      <?php $oImg = $otherUser['profile_image']==='default.png' ? SITE_URL.'/assets/images/default-avatar.svg' : UPLOAD_URL.'profiles/'.$otherUser['profile_image']; ?>
      <div style="padding:12px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:12px;background:linear-gradient(135deg,rgba(255,107,107,.05),rgba(168,85,247,.05))">
        <img src="<?= $oImg ?>" style="width:36px;height:36px;border-radius:50%;object-fit:cover">
        <div>
          <div style="font-weight:700;font-size:.95rem"><?= htmlspecialchars($otherUser['name']) ?></div>
          <div style="font-size:.75rem;color:var(--text-muted)"><?= htmlspecialchars($otherUser['email']) ?></div>
        </div>
      </div>
      <!-- Messages -->
      <div id="msgBox" style="flex:1;overflow-y:auto;padding:18px;display:flex;flex-direction:column;gap:10px;">
        <?php while($m = $msgs->fetch_assoc()):
          $isMe = $m['sender_id'] == $adminId;
        ?>
        <div style="display:flex;justify-content:<?= $isMe?'flex-end':'flex-start' ?>;gap:8px;align-items:end;">
          <?php if(!$isMe): ?><img src="<?= $oImg ?>" style="width:26px;height:26px;border-radius:50%;object-fit:cover;flex-shrink:0"><?php endif; ?>
          <div style="max-width:65%;">
            <div style="padding:9px 14px;border-radius:<?= $isMe?'16px 16px 4px 16px':'16px 16px 16px 4px' ?>;background:<?= $isMe?'linear-gradient(135deg,var(--primary),var(--pink))':'var(--bg)' ?>;color:<?= $isMe?'white':'var(--text)' ?>;font-size:.87rem;line-height:1.5;word-break:break-word"><?= nl2br(htmlspecialchars($m['message'])) ?></div>
            <div style="font-size:.68rem;color:var(--text-muted);margin-top:2px;text-align:<?= $isMe?'right':'left' ?>"><?= date('h:i A', strtotime($m['created_at'])) ?></div>
          </div>
        </div>
        <?php endwhile; ?>
      </div>
      <!-- Input -->
      <form method="POST" style="padding:12px 16px;border-top:1px solid var(--border);display:flex;gap:8px;">
        <input type="text" name="message" class="form-control" placeholder="Type message..." autocomplete="off" required>
        <button type="submit" class="btn btn-primary" style="padding:9px 16px;"><i class="fas fa-paper-plane"></i></button>
      </form>
      <script>const b=document.getElementById('msgBox');if(b)b.scrollTop=b.scrollHeight;</script>
      <?php else: ?>
      <div style="flex:1;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:10px;color:var(--text-muted);">
        <div style="font-size:3.5rem">💬</div>
        <p style="font-size:.95rem">Select a conversation to start chatting</p>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require_once 'admin_footer.php'; ?>
