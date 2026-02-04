<?php
include 'includes/config.php';

// Check if user is logged in
if (!isLoggedIn()) {
  // Redirect to login page
  $_SESSION['redirect_after_login'] = 'submit-article.php';
  redirect('login.php');
}

$title = '';
$category = '';
$excerpt = '';
$content = '';
$errors = [];
$success = false;

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $title = cleanInput($_POST['title']);
  $category = cleanInput($_POST['category']);
  $excerpt = cleanInput($_POST['excerpt']);
  $content = cleanInput($_POST['content']);
  
  // Validate inputs
  if (empty($title)) {
    $errors['title'] = 'Please enter a title for your article.';
  }
  
  if (empty($category)) {
    $errors['category'] = 'Please select a category for your article.';
  }
  
  if (empty($excerpt)) {
    $errors['excerpt'] = 'Please provide a brief excerpt for your article.';
  }
  
  if (empty($content)) {
    $errors['content'] = 'Please enter the content of your article.';
  }
  
  // Handle image upload
  $imageUploaded = false;
  if (!empty($_FILES['image']['name'])) {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    if (!in_array($_FILES['image']['type'], $allowedTypes)) {
      $errors['image'] = 'Only JPG, JPEG, and PNG images are allowed.';
    } elseif ($_FILES['image']['size'] > $maxSize) {
      $errors['image'] = 'Image size should not exceed 5MB.';
    } else {
      // In a real application, you'd upload the image to a server
      $imageUploaded = true;
    }
  } else {
    $errors['image'] = 'Please upload a featured image for your article.';
  }
  
  // If no errors, submit the article
  if (empty($errors)) {
    // In a real application, you would insert the article into the database
    // For this example, we'll just show a success message
    $success = true;
    
    // Reset form fields
    $title = '';
    $category = '';
    $excerpt = '';
    $content = '';
  }
}

include 'includes/header.php';
?>
<link rel="stylesheet" href="css/styles.css">

<div class="site-wrapper">
  <main class="main-content">
    <div class="submit-article-container">
      <div class="container">
        <div class="submit-article-header">
          <h1 class="submit-article-title">Submit an Article</h1>
          <p class="submit-article-description">
            Share your knowledge, insights, and stories with our community. 
            All submissions are reviewed by our editorial team before publication.
          </p>
        </div>
        
        <?php if ($success): ?>
          <div class="submit-success">
            <div class="success-icon">✓</div>
            <h2>Thank You for Your Submission!</h2>
            <p>Your article has been submitted successfully and is pending review by our editorial team. 
            We'll notify you once it's approved and published on the site.</p>
            <div class="success-actions">
              <a href="index.php" class="btn">Return to Homepage</a>
              <a href="submit-article.php" class="btn btn-secondary">Submit Another Article</a>
            </div>
          </div>
        <?php else: ?>
          <div class="submit-article-form-container">
            <form action="submit-article.php" method="post" enctype="multipart/form-data" class="submit-article-form">
              <div class="form-group <?php echo isset($errors['title']) ? 'error' : ''; ?>">
                <label for="title">Article Title*</label>
                <input 
                  type="text" 
                  id="title" 
                  name="title" 
                  value="<?php echo htmlspecialchars($title); ?>" 
                  required
                >
                <?php if (isset($errors['title'])): ?>
                  <div class="error-message"><?php echo $errors['title']; ?></div>
                <?php endif; ?>
              </div>
              
              <div class="form-group <?php echo isset($errors['category']) ? 'error' : ''; ?>">
                <label for="category">Category*</label>
                <select id="category" name="category" required>
                  <option value="" <?php echo empty($category) ? 'selected' : ''; ?>>Select a category</option>
                  <option value="trending" <?php echo $category == 'trending' ? 'selected' : ''; ?>>Trending</option>
                  <option value="business" <?php echo $category == 'business' ? 'selected' : ''; ?>>Business</option>
                  <option value="sports" <?php echo $category == 'sports' ? 'selected' : ''; ?>>Sports</option>
                  <option value="politics" <?php echo $category == 'politics' ? 'selected' : ''; ?>>Politics</option>
                  <option value="finance" <?php echo $category == 'finance' ? 'selected' : ''; ?>>Finance</option>
                </select>
                <?php if (isset($errors['category'])): ?>
                  <div class="error-message"><?php echo $errors['category']; ?></div>
                <?php endif; ?>
              </div>
              
              <div class="form-group <?php echo isset($errors['excerpt']) ? 'error' : ''; ?>">
                <label for="excerpt">Article Excerpt* <span class="input-hint">(A brief summary, 150-200 characters)</span></label>
                <textarea 
                  id="excerpt" 
                  name="excerpt" 
                  rows="3" 
                  required
                ><?php echo htmlspecialchars($excerpt); ?></textarea>
                <?php if (isset($errors['excerpt'])): ?>
                  <div class="error-message"><?php echo $errors['excerpt']; ?></div>
                <?php endif; ?>
              </div>
              
              <div class="form-group <?php echo isset($errors['content']) ? 'error' : ''; ?>">
                <label for="content">Article Content*</label>
                <textarea 
                  id="content" 
                  name="content" 
                  rows="12" 
                  required
                ><?php echo htmlspecialchars($content); ?></textarea>
                <?php if (isset($errors['content'])): ?>
                  <div class="error-message"><?php echo $errors['content']; ?></div>
                <?php endif; ?>
              </div>
              
              <div class="form-group <?php echo isset($errors['image']) ? 'error' : ''; ?>">
                <label for="image">Featured Image* <span class="input-hint">(JPG, JPEG, or PNG, max 5MB)</span></label>
                <input 
                  type="file" 
                  id="image" 
                  name="image" 
                  accept="image/jpeg, image/png" 
                  required
                >
                <?php if (isset($errors['image'])): ?>
                  <div class="error-message"><?php echo $errors['image']; ?></div>
                <?php endif; ?>
              </div>
              
              <div class="form-group">
                <button type="submit" class="btn submit-btn">Submit Article</button>
              </div>
            </form>
          </div>
          
          <div class="submission-guidelines">
            <h3>Submission Guidelines</h3>
            <ul>
              <li>All submitted articles must be original and not published elsewhere.</li>
              <li>Articles should be well-researched and fact-checked before submission.</li>
              <li>Our editorial team reviews all submissions and may request revisions.</li>
              <li>We reserve the right to edit articles for clarity, style, and length.</li>
              <li>By submitting an article, you agree to our Terms of Service and Publication Policy.</li>
            </ul>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </main>
  <?php include 'includes/footer.php'; ?>
</div>

