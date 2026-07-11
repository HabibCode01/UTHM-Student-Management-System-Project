<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 6;
$start = ($page > 1) ? ($page * $per_page) - $per_page : 0;

// Get total news count
$total = $pdo->query("SELECT COUNT(*) FROM news")->fetchColumn();
$pages = ceil($total / $per_page);

// Fetch news with pagination
$stmt = $pdo->prepare("SELECT * FROM news ORDER BY created_at DESC LIMIT {$start}, {$per_page}");
$stmt->execute();
$news_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title">Latest News</h2>
        
        <div class="row">
            <?php foreach ($news_items as $news): ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <span class="news-date"><?php echo date('d M Y', strtotime($news['created_at'])); ?></span>
                        <h5 class="card-title"><?php echo $news['title']; ?></h5>
                        <p class="card-text"><?php echo substr($news['content'], 0, 150); ?>...</p>
                    </div>
                    <div class="card-footer bg-transparent">
                        <a href="news-detail.php?id=<?php echo $news['id']; ?>" class="btn btn-primary">Read More</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Pagination -->
        <?php if ($pages > 1): ?>
        <nav>
            <ul class="pagination justify-content-center">
                <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $page - 1; ?>">Previous</a>
                </li>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $pages; $i++): ?>
                <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
                <?php endfor; ?>
                
                <?php if ($page < $pages): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</section>

<?php
require_once 'includes/footer.php';
?>