<?php
session_start();
include 'includes/config.php';

// Check if user is already logged in
if (isLoggedIn()) {
  redirect('index.php');
}

$name = '';
$email = '';
$errors = [];

// Process registration form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name = cleanInput($_POST['name']);
  $email = cleanInput($_POST['email']);
  $password = $_POST['password'];
  $confirmPassword = $_POST['confirm_password'];
  $agreeTerms = isset($_POST['agree_terms']);

  // Validate inputs
  if (empty($name)) {
    $errors['name'] = 'Please enter your name.';
  }

  if (empty($email)) {
    $errors['email'] = 'Please enter your email address.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
  }

  if (empty($password)) {
    $errors['password'] = 'Please enter a password.';
  } elseif (strlen($password) < 8) {
    $errors['password'] = 'Password must be at least 8 characters long.';
  }

  if ($password !== $confirmPassword) {
    $errors['confirm_password'] = 'Passwords do not match.';
  }

  if (!$agreeTerms) {
    $errors['agree_terms'] = 'You must agree to our Terms of Service and Privacy Policy.';
  }

  // If no errors, proceed with registration
  if (empty($errors)) {
    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
      $errors['email'] = "This email is already registered.";
    } else {
      // Hash password
      $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

      // Insert user into database
      $stmt = $conn->prepare("INSERT INTO users (name, email, password, created_at) VALUES (?, ?, ?, NOW())");
      $stmt->bind_param("sss", $name, $email, $hashedPassword);

      if ($stmt->execute()) {
        $_SESSION['registration_success'] = true;
        redirect('login.php');
      } else {
        $errors['general'] = "Something went wrong. Please try again.";
      }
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
      <div class="auth-card register-card">
        <div class="auth-header">
          <h1 class="auth-title">Create an Account</h1>
          <p class="auth-subtitle">Join DailyDrop to stay informed</p>
        </div>

        <?php if (isset($errors['general'])): ?>
          <div class="error-message"><?php echo $errors['general']; ?></div>
        <?php endif; ?>

        <form action="register.php" method="post" class="auth-form">
          <div class="form-group <?php echo isset($errors['name']) ? 'error' : ''; ?>">
            <label for="name">Full Name</label>
            <input 
              type="text" 
              id="name" 
              name="name" 
              value="<?php echo htmlspecialchars($name); ?>" 
              required
              autocomplete="name"
            >
            <?php if (isset($errors['name'])): ?>
              <div class="error-message"><?php echo $errors['name']; ?></div>
            <?php endif; ?>
          </div>

          <div class="form-group <?php echo isset($errors['email']) ? 'error' : ''; ?>">
            <label for="email">Email Address</label>
            <input 
              type="email" 
              id="email" 
              name="email" 
              value="<?php echo htmlspecialchars($email); ?>" 
              required
              autocomplete="email"
            >
            <?php if (isset($errors['email'])): ?>
              <div class="error-message"><?php echo $errors['email']; ?></div>
            <?php endif; ?>
          </div>

          <div class="form-group <?php echo isset($errors['password']) ? 'error' : ''; ?>">
            <label for="password">Password</label>
            <input 
              type="password" 
              id="password" 
              name="password" 
              required
              autocomplete="new-password"
            >
            <?php if (isset($errors['password'])): ?>
              <div class="error-message"><?php echo $errors['password']; ?></div>
            <?php endif; ?>
          </div>

          <div class="form-group <?php echo isset($errors['confirm_password']) ? 'error' : ''; ?>">
            <label for="confirm_password">Confirm Password</label>
            <input 
              type="password" 
              id="confirm_password" 
              name="confirm_password" 
              required
              autocomplete="new-password"
            >
            <?php if (isset($errors['confirm_password'])): ?>
              <div class="error-message"><?php echo $errors['confirm_password']; ?></div>
            <?php endif; ?>
          </div>

          <div class="form-group checkbox-group terms-group <?php echo isset($errors['agree_terms']) ? 'error' : ''; ?>">
            <div class="checkbox-group">
              <input type="checkbox" id="agree_terms" name="agree_terms">
              <label for="agree_terms" class="checkbox-label">
                I agree to the <a href="terms.php">Terms of Service</a> and <a href="privacy.php">Privacy Policy</a>
              </label>
            </div>
            <?php if (isset($errors['agree_terms'])): ?>
              <div class="error-message"><?php echo $errors['agree_terms']; ?></div>
            <?php endif; ?>
          </div>

          <button type="submit" class="btn auth-button">Create Account</button>
        </form>

        <div class="auth-footer">
          Already have an account? <a href="login.php">Sign in</a>
        </div>
      </div>
    </div>
  </main>
  <?php include 'includes/footer.php'; ?>
</div>
