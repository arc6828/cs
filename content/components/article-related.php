<!-- Related Articles -->
<?php if (!empty($relatedArticles)) { ?>
    <section class="mt-5">
        <h2 class="h4 font-weight-bold mb-3 text-dark">บทความที่คุณอาจสนใจ</h2>
        <div class="row">
            <?php foreach ($relatedArticles as $rel) { 
                $relSlug = $rel['slug'] ?? "article-{$rel['id']}";
                $relImg = function_exists('resolve_article_image') 
                    ? resolve_article_image($rel['image_url'] ?? '', $root_path ?? '../') 
                    : (!empty($rel['image_url']) ? $rel['image_url'] : $root_path . 'images/logo5.png');
            ?>
                <div class="col-md-4 mb-3">
                    <div class="related-card">
                        <a href="<?= $root_path ?>content/<?= htmlspecialchars($relSlug) ?>.php">
                            <img src="<?= htmlspecialchars($relImg) ?>" alt="<?= htmlspecialchars($rel['title']) ?>" loading="lazy" onerror="this.src='<?= $root_path ?>images/logo5.png'">
                        </a>
                        <div class="p-3">
                            <small class="text-muted"><i class="fa fa-calendar mr-1"></i> <?= format_thai_date($rel['pubDate']) ?></small>
                            <h3 class="h6 font-weight-bold mt-1 mb-2">
                                <a href="<?= $root_path ?>content/<?= htmlspecialchars($relSlug) ?>.php" class="text-dark">
                                    <?= htmlspecialchars(mb_substr($rel['title'], 0, 55)) ?>...
                                </a>
                            </h3>
                            <small class="text-primary font-weight-bold"><i class="fa fa-arrow-circle-right mr-1"></i>อ่านบทความ</small>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>
<?php } ?>
