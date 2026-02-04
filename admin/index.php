<?php
include '../includes/config.php';

// Check if user is logged in and is an admin
if (!isLoggedIn() || !isAdmin()) {
  // Redirect to login page
  redirect('../login.php');
}

include 'admin_header.php';
?>
<link rel="stylesheet" href="css/styles.css">

<div class="admin-wrapper">
  <div class="admin-content">
    <div class="admin-header">
      <h1>Admin Dashboard</h1>
      <p>Welcome back, <?php echo $_SESSION['user_name']; ?>!</p>
    </div>
    
    <div class="admin-stats">
      <div class="stat-card">
        <div class="stat-icon article-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"></path>
            <path d="M18 14h-8"></path>
            <path d="M15 18h-5"></path>
            <path d="M10 6h8v4h-8V6Z"></path>
          </svg>
        </div>
        <div class="stat-info">
          <h3>Total Articles</h3>
          <div class="stat-value">120</div>
        </div>
      </div>
      
      <div class="stat-card">
        <div class="stat-icon pending-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
            <line x1="12" y1="9" x2="12" y2="13"></line>
            <line x1="12" y1="17" x2="12.01" y2="17"></line>
          </svg>
        </div>
        <div class="stat-info">
          <h3>Pending Articles</h3>
          <div class="stat-value">8</div>
        </div>
      </div>
      
      <div class="stat-card">
        <div class="stat-icon user-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
            <circle cx="12" cy="7" r="4"></circle>
          </svg>
        </div>
        <div class="stat-info">
          <h3>Registered Users</h3>
          <div class="stat-value">45</div>
        </div>
      </div>
      
      <div class="stat-card">
        <div class="stat-icon view-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
            <circle cx="12" cy="12" r="3"></circle>
          </svg>
        </div>
        <div class="stat-info">
          <h3>Total Views</h3>
          <div class="stat-value">12,453</div>
        </div>
      </div>
    </div>
    
    <div class="admin-sections">
      <div class="admin-section">
        <div class="section-header">
          <h2>Recently Submitted Articles</h2>
          <a href="articles.php" class="view-all">View All</a>
        </div>
        
        <div class="admin-table-responsive">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Category</th>
                <th>Submitted</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>The Impact of Climate Change on Global Agriculture</td>
                <td>John Smith</td>
                <td>Trending</td>
                <td>Jun 12, 2023</td>
                <td><span class="status pending">Pending</span></td>
                <td>
                  <div class="actions">
                    <a href="#" class="action-link view">View</a>
                    <a href="#" class="action-link approve">Approve</a>
                    <a href="#" class="action-link reject">Reject</a>
                  </div>
                </td>
              </tr>
              <tr>
                <td>New Study Reveals Link Between Sleep and Productivity</td>
                <td>Maria Johnson</td>
                <td>Health</td>
                <td>Jun 11, 2023</td>
                <td><span class="status approved">Approved</span></td>
                <td>
                  <div class="actions">
                    <a href="#" class="action-link view">View</a>
                    <a href="#" class="action-link edit">Edit</a>
                    <a href="#" class="action-link delete">Delete</a>
                  </div>
                </td>
              </tr>
              <tr>
                <td>Market Analysis: Tech Stocks Set to Soar in Q3</td>
                <td>Robert Chen</td>
                <td>Finance</td>
                <td>Jun 10, 2023</td>
                <td><span class="status pending">Pending</span></td>
                <td>
                  <div class="actions">
                    <a href="#" class="action-link view">View</a>
                    <a href="#" class="action-link approve">Approve</a>
                    <a href="#" class="action-link reject">Reject</a>
                  </div>
                </td>
              </tr>
              <tr>
                <td>The Future of Renewable Energy: Innovations and Challenges</td>
                <td>Emma Thompson</td>
                <td>Business</td>
                <td>Jun 9, 2023</td>
                <td><span class="status rejected">Rejected</span></td>
                <td>
                  <div class="actions">
                    <a href="#" class="action-link view">View</a>
                    <a href="#" class="action-link delete">Delete</a>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      
      <div class="admin-section">
        <div class="section-header">
          <h2>Recent User Registrations</h2>
          <a href="users.php" class="view-all">View All</a>
        </div>
        
        <div class="admin-table-responsive">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Registered</th>
                <th>Articles</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Sarah Williams</td>
                <td>sarah.w@example.com</td>
                <td>Jun 12, 2023</td>
                <td>0</td>
                <td><span class="status active">Active</span></td>
                <td>
                  <div class="actions">
                    <a href="#" class="action-link view">View</a>
                    <a href="#" class="action-link edit">Edit</a>
                    <a href="#" class="action-link ban">Ban</a>
                  </div>
                </td>
              </tr>
              <tr>
                <td>Michael Davis</td>
                <td>michael.d@example.com</td>
                <td>Jun 11, 2023</td>
                <td>2</td>
                <td><span class="status active">Active</span></td>
                <td>
                  <div class="actions">
                    <a href="#" class="action-link view">View</a>
                    <a href="#" class="action-link edit">Edit</a>
                    <a href="#" class="action-link ban">Ban</a>
                  </div>
                </td>
              </tr>
              <tr>
                <td>Jennifer Lopez</td>
                <td>jennifer.l@example.com</td>
                <td>Jun 10, 2023</td>
                <td>5</td>
                <td><span class="status active">Active</span></td>
                <td>
                  <div class="actions">
                    <a href="#" class="action-link view">View</a>
                    <a href="#" class="action-link edit">Edit</a>
                    <a href="#" class="action-link ban">Ban</a>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'admin_footer.php'; ?>
