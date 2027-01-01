<?php
$pageTitle = 'Register - PawHome';
require_once 'includes/config.php';

if(isLoggedIn()) redirect(SITE_URL);

$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $phone = sanitize($_POST['phone'] ?? '');

    if(empty($name)) $errors[] = 'Name is required';
    if(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
    if(strlen($password) < 6) $errors[] = 'Password must be at least 6 characters';
    if($password !== $confirm) $errors[] = 'Passwords do not match';

    if(empty($errors)) {
        $check = $conn->query("SELECT id FROM users WHERE email='$email'");
        if($check->num_rows > 0) {
            $errors[] = 'Email already registered!';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $conn->query("INSERT INTO users (name, email, password, phone) VALUES ('$name','$email','$hash','$phone')");
        // Admin notification
        $__admins = $conn->query("SELECT id FROM users WHERE role='admin'");
        while($__a = $__admins->fetch_assoc()) {
            $__t = $conn->real_escape_string("New User Registered 👤");
            $__m = $conn->real_escape_string("$name ($email) has just created a new account on PawHome.");
            $conn->query("INSERT INTO notifications (user_id, title, message, type) VALUES ({$__a['id']}, '$__t', '$__m', 'info')");
        }
            $userId = $conn->insert_id;
            $conn->query("INSERT INTO notifications (user_id, title, message, type) VALUES ($userId, 'Welcome to PawHome! 🐾', 'Welcome! Start browsing pets and find your perfect companion.', 'welcome')");
            logActivity($userId, 'Registered', 'New user registration');
            $_SESSION['success'] = 'Account created! Please login.';
            redirect(SITE_URL . '/login.php');
        }
    }
}
require_once 'includes/header.php';
?>
<section style="min-height:80vh;display:flex;align-items:center;padding:40px 0;background:linear-gradient(135deg,rgba(255,107,107,.05),rgba(168,85,247,.05))">
  <div class="container">
    <div style="max-width:520px;margin:0 auto;">
      <div class="card" style="padding:40px;">
        <div style="text-align:center;margin-bottom:30px;">
          <div style="font-size:3rem;margin-bottom:10px;">🐾</div>
          <h1 style="font-family:'Baloo 2',cursive;font-size:2rem;font-weight:800;background:linear-gradient(135deg,var(--primary),var(--purple));-webkit-background-clip:text;-webkit-text-fill-color:transparent">Join PawHome</h1>
          <p style="color:var(--text-muted);font-size:.9rem">Create your free account to start adopting!</p>
        </div>
        <?php if(!empty($errors)): ?>
        <div class="flash flash-error"><i class="fas fa-exclamation-circle"></i> <div><?php foreach($errors as $e) echo "<div>• $e</div>"; ?></div></div>
        <?php endif; ?>
        <form method="POST">
          <div class="form-group">
            <label><i class="fas fa-user" style="color:var(--primary)"></i> Full Name</label>
            <input type="text" name="name" class="form-control" placeholder="Your full name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label><i class="fas fa-envelope" style="color:var(--secondary)"></i> Email</label>
            <input type="email" name="email" class="form-control" placeholder="your@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
          </div>
          <div class="form-group">
            <label><i class="fas fa-phone" style="color:var(--green)"></i> Phone (optional)</label>
            <input type="tel" name="phone" class="form-control" placeholder="01XXXXXXXXX" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
          </div>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
            <div class="form-group">
              <label><i class="fas fa-lock" style="color:var(--purple)"></i> Password</label>
              <input type="password" name="password" class="form-control" placeholder="Min 6 chars" required>
            </div>
            <div class="form-group">
              <label><i class="fas fa-lock" style="color:var(--orange)"></i> Confirm</label>
              <input type="password" name="confirm_password" class="form-control" placeholder="Repeat password" required>
            </div>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;padding:13px;font-size:1rem;margin-top:5px;justify-content:center;">
            <i class="fas fa-user-plus"></i> Create Account
          </button>
        </form>
        <p style="text-align:center;margin-top:20px;color:var(--text-muted);font-size:.9rem">
          Already have an account? <a href="login.php" style="color:var(--primary);font-weight:700">Login here</a>
        </p>
      </div>
    </div>
  </div>
</section>
<?php require_once 'includes/footer.php'; ?>