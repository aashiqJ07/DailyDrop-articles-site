<?php
include 'includes/config.php';
include 'includes/header.php';
?>
<link rel="stylesheet" href="css/styles.css">

<div class="site-wrapper">
  <main class="main-content">
    <div class="not-found-container">
      <div class="container">
        <div class="not-found-content">
          <div class="not-found-code">404</div>
          <h1 class="not-found-title">Page Not Found</h1>
          <p class="not-found-description">
            The page you are looking for might have been removed, had its name
            changed, or is temporarily unavailable.
          </p>
          <a href="index.php" class="btn not-found-button">
            Return to Homepage
          </a>
        </div>
      </div>
    </div>
  </main>
  <?php include 'includes/footer.php'; ?>
</div>
