<?php
include 'includes/config.php';

$articleId = isset($_GET['id']) ? (int)$_GET['id'] : null;
$category = isset($_GET['cat']) ? $_GET['cat'] : 'general';
$apiKey = '87055bf8e55440909184a60c843c7b45'; // Replace with your actual API key

$apiUrl = "https://newsapi.org/v2/top-headlines?country=us&category=$category&apiKey=$apiKey";

// Set a user-agent header
$contextOptions = [
    "http" => [
        "method" => "GET",
        "header" => "User-Agent: PHP"
    ]
];

$context = stream_context_create($contextOptions);
$response = @file_get_contents($apiUrl, false, $context);

if ($response === false) {
    die("❌ Failed to fetch data from NewsAPI.");
}

$data = json_decode($response, true);
$articles = $data['articles'] ?? [];

if ($articleId === null || !isset($articles[$articleId])) {
    die("❌ Invalid article selected.");
}

$article = $articles[$articleId];

include 'includes/header.php';
?>

<link rel="stylesheet" href="css/styles.css">

<div class="site-wrapper">
  <main class="main-content">
    <article class="article-content">
      <div class="container">
        <div class="article-header">
          <div class="article-category">
            <a href="index.php?cat=<?php echo strtolower($category); ?>" class="chip category-chip">
              <?php echo ucfirst(htmlspecialchars($category)); ?>
            </a>
          </div>

          <h1 class="article-title"><?php echo htmlspecialchars($article['title']); ?></h1>

          <div class="article-meta">
            <div class="meta-author">By <?php echo htmlspecialchars($article['author'] ?? 'Unknown'); ?></div>
            <div class="meta-date"><?php echo date("F j, Y", strtotime($article['publishedAt'])); ?></div>
          </div>
        </div>

        <?php if (!empty($article['urlToImage'])): ?>
        <div class="article-featured-image">
          <img 
            src="<?php echo $article['urlToImage']; ?>" 
            alt="<?php echo htmlspecialchars($article['title']); ?>" 
            class="featured-image" 
          />
          <div class="image-caption">Image: NewsAPI</div>
        </div>
        <?php endif; ?>

        <div class="article-body">
          <p class="article-excerpt"><?php echo htmlspecialchars($article['description'] ?? 'No description available.'); ?></p>
          <p><a href="<?php echo $article['url']; ?>" target="_blank" class="read-more-btn">View Full Article on News Source</a></p>
        </div>

        <div class="article-tags">
          <span class="tags-title">Tags:</span>
          <a href="#" class="tag">News</a>
          <a href="#" class="tag"><?php echo htmlspecialchars($category); ?></a>
          <a href="#" class="tag">Trending</a>
        </div>
      </div>
    </article>
  </main>

  <?php include 'includes/footer.php'; ?>
</div>
