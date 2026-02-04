<?php
include 'includes/config.php';

$category = 'business'; // Fixed category for this page
$apiKey = '87055bf8e55440909184a60c843c7b45'; // Replace with your valid NewsAPI key

// Fetch business news from NewsAPI
$apiUrl = "https://newsapi.org/v2/top-headlines?category=$category&language=en&pageSize=12&apiKey=$apiKey";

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
    die("❌ No articles found for Business category.");
}

include 'includes/header.php';
?>

<link rel="stylesheet" href="css/styles.css">

<div class="site-wrapper">
  <main class="main-content">
    <div class="category-header">
      <div class="container">
        <h1 class="category-title">Business</h1>
        <p class="category-description">
          Get the latest news on companies, markets, entrepreneurship, and economic developments.
        </p>
      </div>
    </div>

    <div class="category-content">
      <div class="container">
        <div class="category-grid">
          <?php foreach ($data['articles'] as $index => $article): ?>
            <div class="news-card">
              <a href="<?php echo htmlspecialchars($article['url']); ?>" target="_blank">
                <h2><?php echo htmlspecialchars($article['title']); ?></h2>
              </a>
              <p><strong>By:</strong> <?php echo htmlspecialchars($article['author'] ?? 'Unknown'); ?></p>
              <p><strong>Date:</strong> <?php echo date("F j, Y", strtotime($article['publishedAt'])); ?></p>

              <?php if (!empty($article['urlToImage'])): ?>
                <img src="<?php echo htmlspecialchars($article['urlToImage']); ?>" alt="Image" style="max-width: 100%; height: auto; border-radius: 10px;">
              <?php endif; ?>

              <p><?php echo htmlspecialchars($article['description'] ?? 'No description.'); ?></p>
              <a href="<?php echo htmlspecialchars($article['url']); ?>" target="_blank" class="read-more">Read more</a>
              <hr>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </main>
  <?php include 'includes/footer.php'; ?>
</div>

<style>
.category-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 20px;
}
.news-card {
  padding: 15px;
  border: 1px solid #ccc;
  border-radius: 10px;
  background-color: #fff;
}
.read-more {
  display: inline-block;
  margin-top: 10px;
  background: #2196f3;
  color: white;
  padding: 6px 12px;
  text-decoration: none;
  border-radius: 5px;
}
</style>
