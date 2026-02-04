<?php
session_start();
include 'includes/config.php';

// Redirect if already logged in
if (isLoggedIn()) {
  redirect('index.php');
}

$email = '';
$error = '';

// Process login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $email = cleanInput($_POST['email']);
  $password = $_POST['password'];

  // Validate inputs
  if (empty($email) || empty($password)) {
    $error = 'Please enter both email and password.';
  } else {
    // Check if user exists in the database
    $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
      $user = $result->fetch_assoc();

      // Verify password
      if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = 'user'; // You can set this dynamically if you add a `role` column

        redirect('index.php');
      } else {
        $error = 'Invalid email or password.';
      }
    } else {
      $error = 'Invalid email or password.';
    }

    $stmt->close();
  }
}

include 'includes/header.php';
?>
<link rel="stylesheet" href="css/styles.css">

<div class="site-wrapper">
  <main class="main-content">
    <div class="auth-container">
      <div class="auth-card">
        <div class="auth-header">
          <h1 class="auth-title">Welcome Back</h1>
          <p class="auth-subtitle">Sign in to continue to dailydrop</p>
        </div>

        <?php if (!empty($error)): ?>
          <div class="error-message" style="margin-bottom: 20px; color: red; text-align: center;">
            <?php echo $error; ?>
          </div>
        <?php endif; ?>

        <form action="login.php" method="post" class="auth-form">
          <div class="form-group">
            <label for="email">Email Address</label>
            <input 
              type="email" 
              id="email" 
              name="email" 
              value="<?php echo htmlspecialchars($email); ?>" 
              required 
              autocomplete="email"
            >
          </div>

          <div class="form-group">
            <label for="password">Password</label>
            <input 
              type="password" 
              id="password" 
              name="password" 
              required
              autocomplete="current-password"
            >
          </div>

          <div class="form-group-inline">
            <div class="checkbox-group">
              <input type="checkbox" id="remember" name="remember">
              <label for="remember" class="checkbox-label">Remember me</label>
            </div>
            <a href="forgot-password.php" class="forgot-password">Forgot password?</a>
          </div>

          <button type="submit" class="btn auth-button">Sign In</button>
        </form>

        <div class="auth-footer">
          Don't have an account? <a href="register.php">Sign up</a>
        </div>
      </div>
    </div>
  </main>
  <?php include 'includes/footer.php'; ?>
</div>
