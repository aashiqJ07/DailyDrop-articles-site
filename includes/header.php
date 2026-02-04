<?php
$current_page = basename($_SERVER['PHP_SELF']);
$siteTitle = "Daily Drop"
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $siteTitle; ?> - <?php echo $siteTagline; ?></title>
    <link href="css/style.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=SF+Pro+Display:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
                                                                     
</head>
<body>
    <header class="site-header">
      <div class="container header-container">
        <div class="logo-container">
          <a href="index.php" class="logo">
            Daily Drop
          </a>
         
        </div>
        
        <button class="mobile-menu-toggle" id="mobile-menu-toggle" aria-label="Toggle menu">
          <span class="hamburger"></span>
        </button>
        
        <nav class="main-nav" id="main-nav">
          <ul class="nav-links">
            <li class="nav-item"><a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">Home</a></li>
            <li class="nav-item"><a href="category.php?cat=trending" class="<?php echo $current_page == 'tranding.php' && $_GET['cat'] == 'trending' ? 'active' : ''; ?>">Trending</a></li>
            <li class="nav-item"><a href="category.php?cat=business" class="<?php echo $current_page == 'category.php' && $_GET['cat'] == 'business' ? 'active' : ''; ?>">Business</a></li>
            <li class="nav-item"><a href="category.php?cat=sports" class="<?php echo $current_page == 'category.php' && $_GET['cat'] == 'sports' ? 'active' : ''; ?>">Sports</a></li>
            <li class="nav-item"><a href="category.php?cat=politics" class="<?php echo $current_page == 'category.php' && $_GET['cat'] == 'politics' ? 'active' : ''; ?>">Politics</a></li>
            <li class="nav-item"><a href="category.php?cat=technology" class="<?php echo $current_page == 'category.php' && $_GET['cat'] == 'technology' ? 'active' : ''; ?>">Technology</a></li>
          </ul>
          
          <div class="auth-buttons">
            <?php if(isLoggedIn()): ?>
              <?php if(isAdmin()): ?>
                <a href="admin/index.php" class="btn btn-secondary">Admin Panel</a>
              <?php endif; ?>
              <a href="submit-article.php" class="btn btn-secondary">Submit Article</a>
              <a href="logout.php" class="btn">Logout</a>
            <?php else: ?>
              <a href="login.php" class="btn btn-secondary">Login</a>
              <a href="register.php" class="btn">Register</a>
            <?php endif; ?>
          </div>
        </nav>
      </div>
    </header>

    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
        const mainNav = document.getElementById('main-nav');
        
        mobileMenuToggle.addEventListener('click', function() {
          this.querySelector('.hamburger').classList.toggle('active');
          mainNav.classList.toggle('open');
          
          if (mainNav.classList.contains('open')) {
            document.body.style.overflow = 'hidden';
          } else {
            document.body.style.overflow = 'auto';
          }
        });
        
        window.addEventListener('scroll', function() {
          const header = document.querySelector('.site-header');
          if (window.scrollY > 10) {
            header.classList.add('scrolled');
          } else {
            header.classList.remove('scrolled');
          }
        });
      });
    </script>
