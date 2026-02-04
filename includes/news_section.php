<?php
// Default values if not set
if (!isset($title)) $title = "Trending Now";
if (!isset($category)) $category = "trending";
if (!isset($articles)) $articles = $mockArticles['trending'];
?>
<link rel="stylesheet" href="css/styles.css">

<section class="news-section">
  <div class="container">
    <div class="section-header">
      <h2 class="section-title"><?php echo $title; ?></h2>
      <?php if (!isset($hideViewMore) || !$hideViewMore): ?>
        <a href="category.php?cat=<?php echo strtolower($category); ?>" class="view-more-link">
          View All <span class="arrow">→</span>
        </a>
      <?php endif; ?>
    </div>

    <?php if (empty($articles)): ?>
      <div class="no-articles">
        <p>No articles found in this category.</p>
      </div>
    <?php else: ?>
      <div class="news-grid">
        <div class="featured-article">
          <?php include 'includes/news_card.php'; ?>
        </div>

        <div class="regular-articles">
          <?php
            $regularArticles = array_slice($articles, 1, 3);
            foreach ($regularArticles as $article): 
              $featured = false;
              include 'includes/news_card.php';
            endforeach;
          ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
