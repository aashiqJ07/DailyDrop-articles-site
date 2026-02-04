<?php
// The article variable is expected to be set before including this file
$article = isset($article) ? $article : (isset($articles[0]) ? $articles[0] : null);
$featured = isset($featured) ? $featured : true;

if ($article):
  $formattedDate = date("M d, Y", strtotime($article['date']));
?>

<article class="news-card <?php echo $featured ? 'featured' : ''; ?>">
<link rel="stylesheet" href="css/styles.css">

  <a href="article.php?id=<?php echo $article['id']; ?>" class="news-card-inner">
    <div class="news-card-image-container">
      <div class="image-wrapper">
        <img 
          src="<?php echo $article['imageUrl']; ?>" 
          alt="<?php echo htmlspecialchars($article['title']); ?>" 
          class="news-card-image" 
          loading="lazy" 
        />
      </div>
      <div class="chip category-chip"><?php echo $article['category']; ?></div>
    </div>
    
    <div class="news-card-content">
      <h3 class="news-card-title"><?php echo htmlspecialchars($article['title']); ?></h3>
      <p class="news-card-excerpt"><?php echo htmlspecialchars($article['excerpt']); ?></p>
      
      <div class="news-card-meta">
        <div class="meta-author"><?php echo htmlspecialchars($article['author']); ?></div>
        <div class="meta-date"><?php echo $formattedDate; ?></div>
      </div>
    </div>
  </a>
</article>
<?php endif; ?>
