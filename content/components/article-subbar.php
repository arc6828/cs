<!-- Sub-bar: Breadcrumb & Quick Info -->
<nav class="article-subbar" aria-label="breadcrumb">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= $root_path ?>index.php" class="text-secondary">หน้าหลัก</a></li>
                <li class="breadcrumb-item"><a href="<?= $root_path ?>content/index.php" class="text-secondary">บทความ</a></li>
                <li class="breadcrumb-item"><a href="<?= $root_path ?>content/index.php?category=<?= urlencode($primaryCategory) ?>" class="text-secondary"><?= htmlspecialchars($primaryCategory) ?></a></li>
                <li class="breadcrumb-item active text-truncate d-none d-md-inline" style="max-width: 320px;" aria-current="page"><?= htmlspecialchars($title) ?></li>
            </ol>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted mr-3"><i class="fa fa-clock-o"></i> ⏱️ อ่านประมาณ <?= (int)$readingTime ?> นาที</span>
            </div>
        </div>
    </div>
</nav>
