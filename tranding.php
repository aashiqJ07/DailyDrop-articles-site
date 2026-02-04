<?php
include 'includes/config.php';

$category = 'business'; // Set the category to "business" for trading-related news
$apiKey = '87055bf8e55440909184a60c843c7b45'; // Replace with your valid key

// Fetch articles from NewsAPI for the 'business' category (you can change this category as per your needs)
$apiUrl = "https://newsapi.org/v2/top-headlines?country=us&category=$category&apiKey=$apiKey";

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

if (!isset($data['articles']) || empty($data['articles'])) {
    die("❌ No articles found for category: " . htmlspecialchars($category));
}

include 'includes/header.php';
?>

<link rel="stylesheet" href="css/styles.css">

<div class="site-wrapper">
  <main class="main-content">
    <section class="news-list container">
      <h1>Top Trading Headlines - <?php echo ucfirst(htmlspecialchars($category)); ?></h1>

      <?php foreach ($data['articles'] as $index => $article): ?>
        <div class="news-card">
          <a href="article.php?id=<?php echo $index; ?>&cat=<?php echo urlencode($category); ?>">
            <h2><?php echo htmlspecialchars($article['title']); ?></h2>
          </a>
          <p><strong>By:</strong> <?php echo htmlspecialchars($article['author'] ?? 'Unknown'); ?></p>
          <p><strong>Date:</strong> <?php echo date("F j, Y", strtotime($article['publishedAt'])); ?></p>

          <?php if (!empty($article['urlToImage'])): ?>
            <img src="<?php echo htmlspecialchars($article['urlToImage']); ?>" alt="Image" style="max-width: 100%; height: auto;">
          <?php endif; ?>

          <p><?php echo htmlspecialchars($article['description'] ?? 'No description.'); ?></p>
          <a href="article.php?id=<?php echo $index; ?>&cat=<?php echo urlencode($category); ?>" class="read-more">Read more</a>
          <hr>
        </div>
      <?php endforeach; ?>
    </section>
  </main>
  <?php include 'includes/footer.php'; ?>
</div>

<style>
.news-list {
  padding: 20px;
}
.news-card {
  margin-bottom: 30px;
  padding: 15px;
  border: 1px solid #ccc;
  border-radius: 10px;
}
.read-more {
  display: inline-block;
  margin-top: 10px;
  background: #4caf50;
  color: white;
  padding: 6px 12px;
  text-decoration: none;
  border-radius: 5px;
}
</style>
