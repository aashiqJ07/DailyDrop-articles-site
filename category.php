<?php
include 'includes/config.php';

// Get the category from the URL or set default to 'trending'
$category = isset($_GET['cat']) ? cleanInput($_GET['cat']) : 'trending';
$categoryTitle = ucfirst($category);

// Set the NewsAPI key and URL
$apiKey = '87055bf8e55440909184a60c843c7b45'; // Replace with your valid key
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

// Check if articles are available
$articles = isset($data['articles']) ? $data['articles'] : [];

include 'includes/header.php';
?>
<link rel="stylesheet" href="css/styles.css">

<div class="site-wrapper">
  <main class="main-content">
    <div class="category-header">
      <div class="container">
        <h1 class="category-title"><?php echo $categoryTitle; ?></h1>
        <p class="category-description">
          <?php
          // Provide category-specific description
          switch($category) {
            case 'trending':
              echo 'Stay up to date with the most popular and talked-about stories happening right now.';
              break;
            case 'business':
              echo 'Get the latest news on companies, markets, entrepreneurship, and economic developments.';
              break;
            case 'sports':
              echo 'Follow your favorite teams and athletes with our comprehensive sports coverage.';
              break;
            case 'politics':
              echo 'Stay informed about government policies, elections, and political developments.';
              break;
            case 'finance':
              echo 'Track financial markets, investment trends, and personal finance advice.';
              break;
            case 'technology':
              echo 'Discover cutting-edge innovations, gadgets, and trends shaping the future of tech.';
              break;
            default:
              echo 'Explore the latest news and stories in this category.';
          }
          ?>
        </p>
      </div>
    </div>
    
    <div class="category-content">
      <div class="container">
        <?php if (empty($articles)): ?>
          <div class="no-articles">
            <p>No articles found in this category.</p>
          </div>
        <?php else: ?>
          <div class="category-grid">
            <?php foreach ($articles as $article): ?>
              <div class="news-card">
                <a href="article.php?id=<?php echo urlencode($article['title']); ?>&cat=<?php echo urlencode($category); ?>">
                  <h2><?php echo htmlspecialchars($article['title']); ?></h2>
                </a>
                <p><strong>By:</strong> <?php echo htmlspecialchars($article['author'] ?? 'Unknown'); ?></p>
                <p><strong>Date:</strong> <?php echo date("F j, Y", strtotime($article['publishedAt'])); ?></p>
                
                <?php if (!empty($article['urlToImage'])): ?>
                  <img src="<?php echo htmlspecialchars($article['urlToImage']); ?>" alt="Image" style="max-width: 100%; height: auto;">
                <?php endif; ?>
                
                <p><?php echo htmlspecialchars($article['description'] ?? 'No description.'); ?></p>
                <a href="article.php?id=<?php echo urlencode($article['title']); ?>&cat=<?php echo urlencode($category); ?>" class="read-more">Read more</a>
                <hr>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </main>
  <?php include 'includes/footer.php'; ?>
</div>
