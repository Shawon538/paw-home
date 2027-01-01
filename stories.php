<?php
$pageTitle = 'Success Stories - PawHome';
require_once 'includes/header.php';
$stories = $conn->query("SELECT ss.*, u.name as user_name FROM success_stories ss LEFT JOIN users u ON ss.user_id=u.id WHERE ss.is_approved=1 ORDER BY ss.created_at DESC");

$submitted = false;
if($_SERVER['REQUEST_METHOD']==='POST' && isLoggedIn()) {
    $title = sanitize($_POST['title']??'');
    $petName = sanitize($_POST['pet_name']??'');
    $story = $conn->real_escape_string($_POST['story']??'');
    if($title && $story) {
        $uid = $_SESSION['user_id'];
        $userName = htmlspecialchars($_SESSION['name'] ?? 'Someone');
        $conn->query("INSERT INTO success_stories (user_id, pet_name, title, story, is_approved) VALUES ($uid, '$petName', '$title', '$story', 0)");

        // Admin কে notification পাঠাও
        $admins = $conn->query("SELECT id FROM users WHERE role='admin'");
        while($admin = $admins->fetch_assoc()) {
            $adminId = $admin['id'];
            $notifTitle = 'New Story Submitted 💝';
            $notifMsg   = $conn->real_escape_string("$userName submitted a new story: '$title' — waiting for your review.");
            $conn->query("INSERT INTO notifications (user_id, title, message, type) VALUES ($adminId, '$notifTitle', '$notifMsg', 'info')");
        }

        $submitted = true;
    }
}
?>
<section style="padding:40px 0 20px;background:linear-gradient(135deg,rgba(255,107,107,.06),rgba(255,111,183,.06))">
  <div class="container">
    <div class="section-header">
      <h1>💝 Success Stories</h1>
      <p>Real families, real love — meet pets who found their forever homes</p>
      <div class="line"></div>
    </div>
  </div>
</section>

<section style="padding:30px 0 60px;">
  <div class="container">
    <?php if($stories->num_rows === 0): ?>
    <div style="text-align:center;padding:60px 20px;"><div style="font-size:4rem;margin-bottom:15px">💔</div><h2 style="font-family:'Baloo 2',cursive">No stories yet — be the first!</h2></div>
    <?php else: ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(350px,1fr));gap:25px;margin-bottom:50px;">
      <?php while($s = $stories->fetch_assoc()): ?>
      <div class="card" style="padding:28px;background:linear-gradient(135deg,rgba(255,107,107,.04),rgba(168,85,247,.04));animation:fadeUp .3s ease both">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:16px;">
          <div style="width:50px;height:50px;background:linear-gradient(135deg,var(--primary),var(--purple));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.4rem;flex-shrink:0">🐾</div>
          <div>
            <div style="font-weight:700;font-size:.9rem"><?= htmlspecialchars($s['user_name'] ?? 'Anonymous') ?></div>
            <div style="font-size:.78rem;color:var(--text-muted)">About: <strong style="color:var(--primary)"><?= htmlspecialchars($s['pet_name']) ?></strong> · <span class="live-time" data-time="<?= $s['created_at'] ?>"><?= timeAgo($s['created_at']) ?></span></div>
          </div>
        </div>
        <h3 style="font-family:'Baloo 2',cursive;font-size:1.15rem;margin-bottom:10px"><?= htmlspecialchars($s['title']) ?></h3>
        <p style="color:var(--text-muted);font-size:.88rem;line-height:1.7"><?= nl2br(htmlspecialchars($s['story'])) ?></p>
        <div style="margin-top:12px;display:flex;gap:5px;"><?php for($i=0;$i<5;$i++) echo '<i class="fas fa-star" style="color:#FFD700;font-size:.85rem"></i>'; ?></div>
      </div>
      <?php endwhile; ?>
    </div>
    <?php endif; ?>

    <!-- Submit Story -->
    <div style="max-width:620px;margin:0 auto;">
      <div class="card" style="padding:35px;">
        <h2 style="font-family:'Baloo 2',cursive;font-size:1.5rem;margin-bottom:8px;text-align:center">📖 Share Your Story</h2>
        <p style="color:var(--text-muted);text-align:center;margin-bottom:25px;font-size:.9rem">Adopted from PawHome? We'd love to hear about it!</p>
        <?php if($submitted): ?>
        <div class="flash flash-success"><i class="fas fa-check-circle"></i> Your story has been submitted and will appear after review. Thank you! 🎉</div>
        <?php elseif(!isLoggedIn()): ?>
        <div style="text-align:center;padding:20px;">
          <p style="color:var(--text-muted);margin-bottom:15px">Please login to share your story</p>
          <a href="login.php" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Login to Share</a>
        </div>
        <?php else: ?>
        <form method="POST">
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
            <div class="form-group">
              <label>Story Title *</label>
              <input type="text" name="title" class="form-control" placeholder="e.g. Buddy Changed My Life!" required>
            </div>
            <div class="form-group">
              <label>Pet's Name *</label>
              <input type="text" name="pet_name" class="form-control" placeholder="Your pet's name" required>
            </div>
          </div>
          <div class="form-group">
            <label>Your Story *</label>
            <textarea name="story" class="form-control" rows="5" placeholder="Tell us about your adoption experience..." required></textarea>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:13px;"><i class="fas fa-heart"></i> Submit My Story</button>
        </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<style>@keyframes fadeUp{from{opacity:0;transform:translateY(15px)}to{opacity:1;transform:translateY(0)}}</style>
<?php require_once 'includes/footer.php'; ?>
