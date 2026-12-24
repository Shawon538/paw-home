<?php
$pageTitle = 'Messages - PawHome';
require_once 'includes/config.php';
if(!isLoggedIn()) redirect(SITE_URL.'/login.php');
$userId = $_SESSION['user_id'];

// Default chat with admin (id=1)
$chatWith = (int)($_GET['to'] ?? 1);
if($chatWith === $userId) $chatWith = 1;

$other = $conn->query("SELECT * FROM users WHERE id=$chatWith")->fetch_assoc();
if(!$other) $chatWith = 1;
$other = $conn->query("SELECT * FROM users WHERE id=$chatWith")->fetch_assoc();

// Send message
if($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['message']) || isset($_FILES['attach']))) {
    $msg     = $conn->real_escape_string(trim($_POST['message'] ?? ''));
    $filePath = null;
    $fileType = null;

    // File upload handling
    if(!empty($_FILES['attach']['name'])) {
        $allowed = ['jpg','jpeg','png','gif','webp','pdf','doc','docx','txt'];
        $maxSize = 10 * 1024 * 1024; // 10MB
        $ext     = strtolower(pathinfo($_FILES['attach']['name'], PATHINFO_EXTENSION));
        $size    = $_FILES['attach']['size'];

        if(!in_array($ext, $allowed)) {
            $_SESSION['msg_error'] = 'File type not allowed!';
        } elseif($size > $maxSize) {
            $_SESSION['msg_error'] = 'File too large! Max 10MB.';
        } else {
            $uploadDir = UPLOAD_PATH . 'messages/';
            if(!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $fname    = uniqid('msg_') . '.' . $ext;
            if(move_uploaded_file($_FILES['attach']['tmp_name'], $uploadDir . $fname)) {
                $filePath = $conn->real_escape_string($fname);
                $fileType = in_array($ext, ['jpg','jpeg','png','gif','webp']) ? 'image' : 'file';
            }
        }
    }

    if($msg || $filePath) {
        $notifText  = $msg ?: 'Sent an attachment';
        $fpVal      = $filePath ? "'$filePath'" : 'NULL';
        $ftVal      = $fileType ? "'$fileType'" : 'NULL';
        $conn->query("INSERT INTO messages (sender_id, receiver_id, message, file_path, file_type) VALUES ($userId, $chatWith, '$msg', $fpVal, $ftVal)");
        $senderName = $conn->real_escape_string($_SESSION['name']);
        $notifMsg   = $conn->real_escape_string($notifText);
        $conn->query("INSERT INTO notifications (user_id, title, message, type) VALUES ($chatWith, 'New message from $senderName', '$notifMsg', 'info')");
    }
    redirect(SITE_URL.'/messages.php?to='.$chatWith);
}

// Mark messages as read
$conn->query("UPDATE messages SET is_read=1 WHERE sender_id=$chatWith AND receiver_id=$userId");

// Load conversation
$msgs = $conn->query("SELECT * FROM messages WHERE (sender_id=$userId AND receiver_id=$chatWith) OR (sender_id=$chatWith AND receiver_id=$userId) ORDER BY created_at ASC");

// List of conversations
$convos = $conn->query("
  SELECT u.id, u.name, u.profile_image, u.role,
    (SELECT message FROM messages WHERE (sender_id=u.id AND receiver_id=$userId) OR (sender_id=$userId AND receiver_id=u.id) ORDER BY created_at DESC LIMIT 1) as last_msg,
    (SELECT COUNT(*) FROM messages WHERE sender_id=u.id AND receiver_id=$userId AND is_read=0) as unread
  FROM users u
  WHERE u.id IN (
    SELECT DISTINCT IF(sender_id=$userId, receiver_id, sender_id) FROM messages WHERE sender_id=$userId OR receiver_id=$userId
  )
  ORDER BY (SELECT created_at FROM messages WHERE (sender_id=u.id AND receiver_id=$userId) OR (sender_id=$userId AND receiver_id=u.id) ORDER BY created_at DESC LIMIT 1) DESC
");

require_once 'includes/header.php';
?>
<section style="padding:30px 0 60px;">
  <div class="container">
    <div style="display:grid;grid-template-columns:280px 1fr;gap:20px;height:calc(100vh - 200px);min-height:500px;">
      <!-- Conversation List -->
      <div class="card" style="overflow:hidden;display:flex;flex-direction:column;">
        <div style="padding:15px 18px;border-bottom:1px solid var(--border);">
          <h2 style="font-family:'Baloo 2',cursive;font-size:1.2rem;font-weight:800">💬 Messages</h2>
        </div>
        <div style="flex:1;overflow-y:auto;">
          <!-- Always show admin -->
          <?php
          $adminRes = $conn->query("SELECT * FROM users WHERE role='admin' LIMIT 1");
          $admin = $adminRes->fetch_assoc();
          $adminImg = $admin['profile_image']==='default.png' ? SITE_URL.'/assets/images/default-avatar.svg' : UPLOAD_URL.'profiles/'.$admin['profile_image'];
          ?>
          <a href="messages.php?to=<?= $admin['id'] ?>" style="display:flex;align-items:center;gap:12px;padding:14px 18px;border-bottom:1px solid var(--border);background:<?= $chatWith==$admin['id']?'rgba(255,107,107,.08)':'transparent' ?>;text-decoration:none;">
            <img src="<?= $adminImg ?>" style="width:42px;height:42px;border-radius:50%;object-fit:cover;border:2px solid var(--primary)">
            <div style="flex:1;min-width:0;">
              <div style="font-weight:700;font-size:.9rem;color:var(--text)"><?= htmlspecialchars($admin['name']) ?> <span style="font-size:.7rem;background:rgba(168,85,247,.15);color:var(--purple);padding:1px 6px;border-radius:10px">Admin</span></div>
              <div style="font-size:.78rem;color:var(--text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">Support & Adoption Help</div>
            </div>
          </a>
          <?php while($c = $convos->fetch_assoc()): if($c['id'] == $admin['id']) continue;
            $cImg = $c['profile_image']==='default.png' ? SITE_URL.'/assets/images/default-avatar.svg' : UPLOAD_URL.'profiles/'.$c['profile_image'];
          ?>
          <a href="messages.php?to=<?= $c['id'] ?>" style="display:flex;align-items:center;gap:12px;padding:14px 18px;border-bottom:1px solid var(--border);background:<?= $chatWith==$c['id']?'rgba(255,107,107,.08)':'transparent' ?>;text-decoration:none;">
            <img src="<?= $cImg ?>" style="width:42px;height:42px;border-radius:50%;object-fit:cover">
            <div style="flex:1;min-width:0;">
              <div style="font-weight:700;font-size:.9rem;color:var(--text)"><?= htmlspecialchars($c['name']) ?></div>
              <div style="font-size:.78rem;color:var(--text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= htmlspecialchars($c['last_msg'] ?? '') ?></div>
            </div>
            <?php if($c['unread'] > 0): ?>
            <span style="background:var(--primary);color:white;border-radius:50%;width:18px;height:18px;display:flex;align-items:center;justify-content:center;font-size:.7rem;font-weight:700"><?= $c['unread'] ?></span>
            <?php endif; ?>
          </a>
          <?php endwhile; ?>
        </div>
      </div>

      <!-- Chat Window -->
      <div class="card" style="overflow:hidden;display:flex;flex-direction:column;">
        <!-- Header -->
        <?php $otherImg = $other['profile_image']==='default.png' ? SITE_URL.'/assets/images/default-avatar.svg' : UPLOAD_URL.'profiles/'.$other['profile_image']; ?>
        <div style="padding:14px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:12px;background:linear-gradient(135deg,rgba(255,107,107,.05),rgba(168,85,247,.05))">
          <img src="<?= $otherImg ?>" style="width:40px;height:40px;border-radius:50%;object-fit:cover;border:2px solid var(--primary)">
          <div>
            <div style="font-weight:700;font-family:'Baloo 2',cursive"><?= htmlspecialchars($other['name']) ?></div>
            <?php
            $lastSeen = $other['last_seen'] ?? null;
            $isOnline = $lastSeen && (strtotime('now') - strtotime($lastSeen)) < 300; // 5 min
          ?>
          <?php if($isOnline): ?>
          <div style="font-size:.78rem;color:var(--green)">● Online</div>
          <?php elseif($lastSeen): ?>
          <div style="font-size:.78rem;color:var(--text-muted)">● Last seen <?= timeAgo($lastSeen) ?></div>
          <?php else: ?>
          <div style="font-size:.78rem;color:var(--text-muted)">● Offline</div>
          <?php endif; ?>
          </div>
        </div>

        <!-- Messages -->
        <div id="msgBox" style="flex:1;overflow-y:auto;padding:20px;display:flex;flex-direction:column;gap:12px;">
          <?php if($msgs->num_rows === 0): ?>
          <div style="text-align:center;padding:40px;color:var(--text-muted);">
            <div style="font-size:3rem;margin-bottom:10px">💬</div>
            <p>Start the conversation with <?= htmlspecialchars($other['name']) ?>!</p>
          </div>
          <?php endif; ?>
          <?php while($m = $msgs->fetch_assoc()):
            $isMe = $m['sender_id'] == $userId;
          ?>
          <div style="display:flex;justify-content:<?= $isMe?'flex-end':'flex-start' ?>;gap:8px;align-items:end;">
            <?php if(!$isMe): ?>
            <img src="<?= $otherImg ?>" style="width:30px;height:30px;border-radius:50%;object-fit:cover;flex-shrink:0">
            <?php endif; ?>
            <div style="max-width:70%;">
              <div style="padding:10px 15px;border-radius:<?= $isMe?'18px 18px 4px 18px':'18px 18px 18px 4px' ?>;background:<?= $isMe?'linear-gradient(135deg,var(--primary),var(--pink))':'var(--bg)' ?>;color:<?= $isMe?'white':'var(--text)' ?>;font-size:.9rem;line-height:1.5;word-break:break-word;">
                <?php if($m['file_path']): ?>
                  <?php if($m['file_type'] === 'image'): ?>
                    <img src="<?= UPLOAD_URL ?>messages/<?= htmlspecialchars($m['file_path']) ?>" style="max-width:220px;max-height:200px;border-radius:10px;display:block;cursor:pointer;" onclick="window.open(this.src)" loading="lazy">
                    <?php if($m['message']): ?><div style="margin-top:6px"><?= nl2br(htmlspecialchars($m['message'])) ?></div><?php endif; ?>
                  <?php else: ?>
                    <a href="<?= UPLOAD_URL ?>messages/<?= htmlspecialchars($m['file_path']) ?>" target="_blank" style="color:<?= $isMe?'#fff':'var(--primary)' ?>;display:flex;align-items:center;gap:8px;text-decoration:none;">
                      <i class="fas fa-file" style="font-size:1.3rem"></i>
                      <span style="word-break:break-all;font-size:.85rem"><?= htmlspecialchars($m['file_path']) ?></span>
                    </a>
                    <?php if($m['message']): ?><div style="margin-top:6px"><?= nl2br(htmlspecialchars($m['message'])) ?></div><?php endif; ?>
                  <?php endif; ?>
                <?php else: ?>
                  <?= nl2br(htmlspecialchars($m['message'])) ?>
                <?php endif; ?>
              </div>
              <div style="font-size:.7rem;color:var(--text-muted);margin-top:3px;text-align:<?= $isMe?'right':'left' ?>"><?= date('h:i A', strtotime($m['created_at'])) ?></div>
            </div>
          </div>
          <?php endwhile; ?>
        </div>

        <!-- Input -->
        <?php if(isset($_SESSION['msg_error'])): ?>
        <div style="padding:8px 20px;background:#fee2e2;color:#dc2626;font-size:.82rem"><?= $_SESSION['msg_error'] ?><?php unset($_SESSION['msg_error']); ?></div>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data" style="padding:14px 20px;border-top:1px solid var(--border);">
          <!-- File preview -->
          <div id="filePreview" style="display:none;margin-bottom:10px;padding:8px 12px;background:var(--bg);border-radius:8px;font-size:.82rem;color:var(--text-muted);align-items:center;gap:8px;">
            <i class="fas fa-paperclip"></i>
            <span id="fileName"></span>
            <span onclick="clearFile()" style="cursor:pointer;color:#ef4444;margin-left:auto;">✕</span>
          </div>
          <div style="display:flex;gap:10px;align-items:center;">
            <!-- Attach button -->
            <label for="attach" style="cursor:pointer;padding:10px 14px;background:var(--bg);border:1px solid var(--border);border-radius:10px;color:var(--text-muted);transition:.2s;" title="Attach file/image">
              <i class="fas fa-paperclip"></i>
              <input type="file" id="attach" name="attach" accept="image/*,.pdf,.doc,.docx,.txt" style="display:none" onchange="previewFile(this)">
            </label>
            <input type="text" name="message" id="msgInput" class="form-control" placeholder="Type your message..." autocomplete="off" style="flex:1">
            <button type="submit" class="btn btn-primary" style="padding:10px 18px;"><i class="fas fa-paper-plane"></i></button>
          </div>
        </form>
        <script>
        function previewFile(input) {
            const preview = document.getElementById('filePreview');
            const fileName = document.getElementById('fileName');
            if(input.files && input.files[0]) {
                fileName.textContent = input.files[0].name;
                preview.style.display = 'flex';
            }
        }
        function clearFile() {
            document.getElementById('attach').value = '';
            document.getElementById('filePreview').style.display = 'none';
        }
        // Allow send with Enter
        document.getElementById('msgInput').addEventListener('keydown', function(e) {
            if(e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                this.closest('form').submit();
            }
        });
        </script>
      </div>
    </div>
  </div>
</section>
<script>
// Scroll to bottom
const msgBox = document.getElementById('msgBox');
if(msgBox) msgBox.scrollTop = msgBox.scrollHeight;
</script>
<?php require_once 'includes/footer.php'; ?>
