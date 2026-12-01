<!-- Article Header -->
<header class="article-header">
    <div class="mb-3">
        <?php foreach ($categories as $cat) { ?>
            <a href="<?= $root_path ?>content/index.php?category=<?= urlencode($cat) ?>" class="badge-cat mr-1 mb-1"># <?= htmlspecialchars($cat) ?></a>
        <?php } ?>
    </div>

    <h1 class="article-title h2"><?= htmlspecialchars($title) ?></h1>

    <div class="article-meta-bar d-flex flex-wrap align-items-center justify-content-between">
        <div class="text-muted mb-1 mb-md-0">
            <i class="fa fa-university text-primary mr-1"></i> หลักสูตรวิทยาการคอมพิวเตอร์ มรภ.วไลยอลงกรณ์
        </div>
        <div class="text-muted">
            <i class="fa fa-calendar text-primary mr-1"></i> เผยแพร่: <?= format_thai_date($pubDate) ?>
        </div>
    </div>

    <!-- Social Share Bar (Top) -->
    <div class="social-share-bar py-2 border-top border-bottom my-3">
        <span class="text-muted font-weight-bold mr-2"><i class="fa fa-share-alt mr-1"></i> แชร์:</span>
        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($canonicalUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn-share btn-share-fb">
            <i class="fa fa-facebook"></i> Facebook
        </a>
        <a href="https://twitter.com/intent/tweet?url=<?= urlencode($canonicalUrl) ?>&text=<?= urlencode($title) ?>" target="_blank" rel="noopener noreferrer" class="btn-share btn-share-tw">
            <i class="fa fa-twitter"></i> X
        </a>
        <a href="https://line.me/R/msg/text/?<?= urlencode($title . ' ' . $canonicalUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn-share btn-share-line">
            <i class="fa fa-comment"></i> LINE
        </a>
        <button type="button" class="btn-share btn-share-copy" onclick="copyCurrentLink()">
            <i class="fa fa-link"></i> คัดลอกลิงก์
        </button>
        <span id="copySuccessMsg" class="text-success small ml-2 font-weight-bold" style="display:none;">คัดลอกสำเร็จ!</span>
    </div>
</header>

<!-- Featured Cover Image -->
<?php if (!empty($imageUrl)) { 
    $resolvedCoverUrl = function_exists('resolve_article_image') ? resolve_article_image($imageUrl, $root_path ?? '../') : $imageUrl;
?>
    <div class="featured-image-container">
        <img src="<?= htmlspecialchars($resolvedCoverUrl) ?>" alt="<?= htmlspecialchars($title) ?>" loading="lazy" onerror="this.parentElement.style.display='none'">
    </div>
<?php } ?>
