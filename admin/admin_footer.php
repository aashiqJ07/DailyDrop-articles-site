</main>
  </div>
  <link rel="stylesheet" href="css/styles.css">

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Toggle sidebar on mobile
      const sidebarToggle = document.getElementById('sidebar-toggle');
      const adminLayout = document.querySelector('.admin-layout');
      
      sidebarToggle.addEventListener('click', function() {
        adminLayout.classList.toggle('sidebar-collapsed');
      });
      
      // Auto-hide sidebar on small screens
      function checkWidth() {
        if (window.innerWidth < 992) {
          adminLayout.classList.add('sidebar-collapsed');
        } else {
          adminLayout.classList.remove('sidebar-collapsed');
        }
      }
      
      // Initial check
      checkWidth();
      
      // Check on window resize
      window.addEventListener('resize', checkWidth);
    });
  </script>
</body>
</html>
