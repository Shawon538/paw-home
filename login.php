<?php
$pageTitle = 'Login - PawHome';
require_once 'includes/config.php';
if(isLoggedIn()) redirect(SITE_URL);

$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if(empty($email) || empty($password)) {
        $error = 'Please fill all fields.';
    } else {
        $res = $conn->query("SELECT * FROM users WHERE email='$email' AND is_active=1");
        if($res->num_rows > 0) {
            $user = $res->fetch_assoc();
            if(password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['profile_image'] = $user['profile_image'];
                logActivity($user['id'], 'Login', 'User logged in');
                $_SESSION['success'] = 'Welcome back, ' . $user['name'] . '! 🐾';
                redirect($user['role'] === 'admin' ? SITE_URL.'/admin/' : SITE_URL);
            } else {
                $error = 'Incorrect password.';
            }
        } else {
            $error = 'No account found with that email.';
        }
    }
}
require_once 'includes/header.php';
?>
<section style="min-height:80vh;display:flex;align-items:center;padding:40px 0;background:linear-gradient(135deg,rgba(255,107,107,.05),rgba(168,85,247,.05))">
  <div class="container">
    <div style="max-width:460px;margin:0 auto;">
      <div class="card" style="padding:40px;">
        <div style="text-align:center;margin-bottom:30px;">
          <div style="font-size:3rem;margin-bottom:10px;">🔐</div>
          <h1 style="font-family:'Baloo 2',cursive;font-size:2rem;font-weight:800;background:linear-gradient(135deg,var(--primary),var(--purple));-webkit-background-clip:text;-webkit-text-fill-color:transparent">Welcome Back!</h1>
          <p style="color:var(--text-muted);font-size:.9rem">Login to your PawHome account</p>
        </div>
        <?php if($error): ?><div class="flash flash-error"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div><?php endif; ?>
        <form method="POST">
          <div class="form-group">
            <label><i class="fas fa-envelope" style="color:var(--secondary)"></i> Email</label>
            <input type="email" name="email" class="form-control" placeholder="your@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label><i class="fas fa-lock" style="color:var(--purple)"></i> Password</label>
            <input type="password" name="password" class="form-control" placeholder="Your password" required>
          </div>
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <label style="display:flex;align-items:center;gap:6px;font-size:.85rem;cursor:pointer;">
              <input type="checkbox" style="accent-color:var(--primary)"> Remember me
            </label>
            <a href="forgot-password.php" style="color:var(--primary);font-size:.85rem;font-weight:600">Forgot password?</a>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;padding:13px;font-size:1rem;justify-content:center;">
            <i class="fas fa-sign-in-alt"></i> Login
          </button>
        </form>
       
        <p style="text-align:center;margin-top:15px;color:var(--text-muted);font-size:.9rem">
          No account? <a href="register.php" style="color:var(--primary);font-weight:700">Register free</a>
        </p>
      </div>
    </div>
  </div>
</section>
<?php require_once 'includes/footer.php'; ?>
