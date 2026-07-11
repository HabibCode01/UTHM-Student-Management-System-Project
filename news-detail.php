<?php
require_once 'includes/config.php';
require_once 'includes/header.php';

if (!isset($_GET['id'])) {
    redirect('news.php');
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
$stmt->execute([$id]);
$news = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$news) {
    redirect('news.php');
}
?>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <article>
                    <small class="text-muted"><?= date('d M Y', strtotime($news['created_at'])) ?></small>
                    <h1 class="mb-4"><?= $news['title'] ?></h1>
                    
                    <?php if (!empty($news['image'])): ?>
                    <img src="assets/images/news/<?= $news['image'] ?>" class="img-fluid mb-4" alt="<?= $news['title'] ?>">
                    <?php endif; ?>
                    
                    <div class="news-content">
                        <?= nl2br($news['content']) ?>
                    </div>
                    
                    <div class="mt-5">
                        <a href="news.php" class="btn btn-outline-primary">&larr; Back to News</a>
                    </div>
                </article>
            </div>
            
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4>Recent News</h4>
                    </div>
                    <div class="card-body">
                        <?php
                        $stmt = $pdo->query("SELECT * FROM news WHERE id != $id ORDER BY created_at DESC LIMIT 3");
                        while ($recent = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                        <div class="mb-3">
                            <h5><a href="news-detail.php?id=<?= $recent['id'] ?>"><?= $recent['title'] ?></a></h5>
                            <small><?= date('d M Y', strtotime($recent['created_at'])) ?></small>
                        </div>
                        <hr>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>