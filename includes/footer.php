<?php
$currentYear = date('Y');
?>
<link rel="stylesheet" href="css/styles.css">

<footer class="site-footer">
  <div class="footer-top">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a href="index.php" class="footer-logo">DailyDrop</a>
          <p class="footer-tagline">
            Your trusted source for the latest news and in-depth articles. 
            Discover stories that matter, written with precision and insight.
          </p>
          <div class="social-links">
            <a href="#" class="social-link" aria-label="Facebook">
              <!-- Facebook Icon -->
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
              </svg>
            </a>
            <a href="#" class="social-link" aria-label="Twitter">
              <!-- Twitter Icon -->
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 4s-.7 2.1-2 3.4c1.6 10-9.4 17.3-18 11.6 2.2.1 4.4-.6 6-2C3 15.5.5 9.6 3 5c2.2 2.6 5.6 4.1 9 4-.9-4.2 4-6.6 7-3.8 1.1 0 3-1.2 3-1.2z"></path>
              </svg>
            </a>
            <a href="#" class="social-link" aria-label="Instagram">
              <!-- Instagram Icon -->
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
              </svg>
            </a>
            <a href="#" class="social-link" aria-label="LinkedIn">
              <!-- LinkedIn Icon -->
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                <rect x="2" y="9" width="4" height="12"></rect>
                <circle cx="4" cy="4" r="2"></circle>
              </svg>
            </a>
          </div>
        </div>
        
        <div class="footer-links">
          <h3 class="footer-heading">Categories</h3>
          <ul class="footer-nav">
            <li><a href="category.php?cat=trending">Trending</a></li>
            <li><a href="category.php?cat=business">Business</a></li>
            <li><a href="category.php?cat=sports">Sports</a></li>
            <li><a href="category.php?cat=politics">Politics</a></li>
            <li><a href="category.php?cat=finance">Finance</a></li>
          </ul>
        </div>
        
        <div class="footer-links">
          <h3 class="footer-heading">Company</h3>
          <ul class="footer-nav">
            <li><a href="about.php">About Us</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="careers.php">Careers</a></li>
            <li><a href="advertise.php">Advertise</a></li>
          </ul>
        </div>
        
        <div class="footer-links">
          <h3 class="footer-heading">Legal</h3>
          <ul class="footer-nav">
            <li><a href="terms.php">Terms of Use</a></li>
            <li><a href="privacy.php">Privacy Policy</a></li>
            <li><a href="cookies.php">Cookie Policy</a></li>
            <li><a href="gdpr.php">GDPR</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
  
  <div class="footer-bottom">
    <div class="container">
      <p class="copyright">© <?php echo $currentYear; ?> DailyDrop. All rights reserved.</p>
      <p class="attribution">Designed with precision and care.</p>
    </div>
  </div>
</footer>
</body>
</html>
