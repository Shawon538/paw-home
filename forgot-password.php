<?php
$pageTitle = 'Forgot Password - PawHome';
require_once 'includes/config.php';
if(isLoggedIn()) redirect(SITE_URL);

$msg = ''; $error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    if(empty($email)) { $error = 'Please enter your email.'; }
    else {
        $res = $conn->query("SELECT id, name FROM users WHERE email='$email'");
        if($res->num_rows > 0) {
            $user = $res->fetch_assoc();
            $token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
            $conn->query("UPDATE users SET reset_token='$token', reset_expires='$expires' WHERE email='$email'");
            // In real app: send email. For localhost, show the link directly.
            $resetLink = SITE_URL . '/reset-password.php?token=' . $token;
            $msg = "Password reset link (for localhost testing): <a href='$resetLink' style='color:var(--primary);word-break:break-all'>$resetLink</a>";
        } else {
            $error = 'No account found with that email.';
        }
    }
}
require_once 'includes/header.php';
?>
<section style="min-height:70vh;display:flex;align-items:center;padding:40px 0;">
  <div class="container">
    <div style="max-width:440px;margin:0 auto;">
      <div class="card" style="padding:40px;">
        <div style="text-align:center;margin-bottom:25px;">
          <div style="font-size:3rem;margin-bottom:10px;">🔑</div>
          <h1 style="font-family:'Baloo 2',cursive;font-size:1.8rem;font-weight:800">Forgot Password?</h1>
          <p style="color:var(--text-muted);font-size:.9rem">Enter your email to reset your password</p>
        </div>
        <?php if($error): ?><div class="flash flash-error"><i class="fas fa-times-circle"></i> <?= $error ?></div><?php endif; ?>
        <?php if($msg): ?><div class="flash flash-success"><i class="fas fa-check-circle"></i> <?= $msg ?></div><?php else: ?>
        <form method="POST">
          <div class="form-group">
            <label><i class="fas fa-envelope" style="color:var(--secondary)"></i> Your Email</label>
            <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;padding:13px;font-size:1rem;justify-content:center;">
            <i class="fas fa-paper-plane"></i> Send Reset Link
          </button>
        </form>
        <?php endif; ?>
        <p style="text-align:center;margin-top:20px;color:var(--text-muted);font-size:.9rem">
          <a href="login.php" style="color:var(--primary);font-weight:700"><i class="fas fa-arrow-left"></i> Back to Login</a>
        </p>
      </div>
    </div>
  </div>
</section>
<?php require_once 'includes/footer.php'; ?>
