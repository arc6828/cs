<?php
/**
 * บทความ: โครงการสัมฤทธิบัตรปริญญาตรี หลักสูตรวิทยาการคอมพิวเตอร์
 * URL: https://cs.vru.ac.th/content/pre-degree-credit-bank-project
 */

require_once __DIR__ . '/components/article-helper.php';

$slug = 'pre-degree-credit-bank-project';
$article = get_article_by_slug_or_id($slug);

$articleId       = $article['id'] ?? '';
$articleSlug     = $article['slug'] ?? $slug;
$title           = $article['title'] ?? 'บทความ';
$firstPara       = $article['first_paragraph'] ?? '';
$imageUrl        = !empty($article['image_url']) ? $article['image_url'] : 'https://cs.vru.ac.th/images/logo5.png';
$creator         = $article['creator'] ?? 'วิทยาการคอมพิวเตอร์ มรภ.วไลยอลงกรณ์';
$pubDate         = $article['pubDate'] ?? date('Y-m-d H:i:s');
$updatedAt       = $article['updated_at'] ?? $pubDate;
$categories      = is_array($article['category'] ?? null) ? $article['category'] : ['วิทยาการคอมพิวเตอร์'];
$readingTime     = $article['reading_time_minutes'] ?? 3;

$primaryCategory = !empty($categories[0]) ? $categories[0] : 'วิทยาการคอมพิวเตอร์';
$authorProfile   = get_author_profile($creator);
$relatedArticles = get_related_articles($articleId, $categories, 3);

// SEO Meta Variables for layouts/meta.php
$canonicalUrl    = "https://cs.vru.ac.th/content/{$articleSlug}";
$og_url          = $canonicalUrl;
$og_type         = "article";
$og_title        = "{$title} | วิทยาการคอมพิวเตอร์ มรภ.วไลยอลงกรณ์";
$og_description  = mb_substr(strip_tags($firstPara), 0, 160) . '...';
$og_image        = $imageUrl;
$root_path       = "../";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <?php include(__DIR__ . "/../layouts/meta.php"); ?>
    <?php include(__DIR__ . "/components/article-styles.php"); ?>
</head>

<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">
    <!-- Reading Progress Bar -->
    <div id="readingProgressBar"></div>

    <!-- Main Navigation Header -->
    <?php include(__DIR__ . "/../layouts/navbar.php"); ?>

    <main class="content">
        <!-- Sub-bar: Breadcrumb & Quick Info -->
        <?php include(__DIR__ . "/components/article-subbar.php"); ?>

        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-lg-9 col-xl-8">
                    <!-- Article Header / Hero -->
                    <?php include(__DIR__ . "/components/article-header.php"); ?>

                    <!-- Floating Table of Contents -->
                    <div id="tocContainer" class="article-toc" style="display: none;">
                        <div class="toc-title"><i class="fa fa-list-ul"></i> สารบัญเนื้อหา</div>
                        <ul id="tocList"></ul>
                    </div>

                    <!-- Article Body Content -->
                    <article class="article-body">
                        <p class="lead">
                            โครงการสัมฤทธิบัตรปริญญาตรี (Credit Bank / Pre-Degree) มหาวิทยาลัยราชภัฏวไลยอลงกรณ์ ในพระบรมราชูปถัมภ์ เป็นการบริการวิชาการแก่สังคมที่เปิดโอกาสให้นักเรียน นักศึกษา และบุคคลทั่วไป สามารถลงทะเบียนเรียนรายวิชาในระดับปริญญาตรีล่วงหน้า โดยไม่มีข้อจำกัดเรื่องเพศ อายุ หรือวุฒิการศึกษา พร้อมสะสมหน่วยกิตไว้ในธนาคารหน่วยกิตเพื่อเทียบโอนเข้าศึกษาต่อระดับปริญญาตรีได้ในอนาคต
                        </p>

                        <h2>จุดเด่นของโครงการสัมฤทธิบัตรปริญญาตรี</h2>
                        <div class="row my-3">
                            <div class="col-md-6 mb-3">
                                <div class="card h-100 border-primary">
                                    <div class="card-body">
                                        <h5 class="card-title text-primary"><i class="fa fa-users"></i> ใครๆ ก็เรียนได้</h5>
                                        <p class="card-text text-muted">
                                            ไม่จำกัดเพศ อายุ และวุฒิการศึกษา นักเรียน ม.ปลาย, ปวช., ปวส., คนทำงาน หรือผู้สูงวัยที่ต้องการเพิ่มพูนทักษะ (Upskill/Reskill) สามารถสมัครเรียนได้ทันที
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card h-100 border-success">
                                    <div class="card-body">
                                        <h5 class="card-title text-success"><i class="fa fa-clock-o"></i> สะสมหน่วยกิตล่วงหน้า</h5>
                                        <p class="card-text text-muted">
                                            เก็บหน่วยกิตสะสมไว้ได้นานถึง 5 ปี เมื่อเข้ามาเป็นนักศึกษาปริญญาตรีจริง สามารถขอเทียบโอนรายวิชาที่มีผลการเรียนไม่ต่ำกว่า C ได้ทันที ช่วยลดระยะเวลาเรียนให้จบปริญญาตรีได้เร็วขึ้น
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h2>รูปแบบและลักษณะการเรียน</h2>
                        <ul>
                            <li><strong>การเรียนการสอน:</strong> เรียนร่วมกับนักศึกษาปริญญาตรีปกติ ในห้องเรียนและห้องปฏิบัติการจริง หรือตามตารางเรียนของแต่ละภาคการศึกษา</li>
                            <li><strong>จำนวนชั่วโมง:</strong> แต่ละวิชามีชั่วโมงการเรียน 30–60 ชั่วโมงตลอดภาคการศึกษา</li>
                            <li><strong>จำนวนวิชาที่ลงได้:</strong> ลงทะเบียนได้ไม่เกิน 3 รายวิชาต่อภาคการศึกษา</li>
                            <li><strong>รอบการเปิดรับสมัคร:</strong>
                                <ul>
                                    <li>ภาคปกติ (จันทร์–ศุกร์): เปิดรับสมัคร 2 รอบต่อปีการศึกษา</li>
                                    <li>ภาคพิเศษ (เสาร์–อาทิตย์): เปิดรับสมัคร 3 รอบต่อปีการศึกษา</li>
                                </ul>
                            </li>
                        </ul>

                        <figure class="my-4 text-center">
                            <img alt="ขั้นตอนและรายละเอียดโครงการสัมฤทธิบัตร" class="img-fluid rounded shadow-sm" src="https://cdn-images-1.medium.com/max/981/0*41maHa2suXIv4q_H.png" />
                            <figcaption class="text-muted mt-2 small"><i class="fa fa-info-circle"></i> แผนภาพรายละเอียดโครงการสัมฤทธิบัตรปริญญาตรี</figcaption>
                        </figure>

                        <h2>อัตราค่าธรรมเนียมการเรียนรายวิชา</h2>
                        <div class="table-responsive my-3">
                            <table class="table table-bordered table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th>ประเภทรายวิชา</th>
                                        <th>อัตราค่าธรรมเนียมต่อวิชา</th>
                                        <th>หมายเหตุ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>วิชาภาคปฏิบัติการคอมพิวเตอร์</strong></td>
                                        <td><span class="badge badge-primary font-weight-bold">1,500 บาท / วิชา</span></td>
                                        <td>วิชาทางด้านการเขียนโปรแกรม, เครือข่าย, ปัญญาประดิษฐ์ และแล็บคอมพิวเตอร์</td>
                                    </tr>
                                    <tr>
                                        <td><strong>วิชาภาคทฤษฎี</strong></td>
                                        <td><span class="badge badge-secondary font-weight-bold">1,000 บาท / วิชา</span></td>
                                        <td>วิชาศึกษาทั่วไปและวิชาบรรยายทางทฤษฎี</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <h2>ขั้นตอนการสมัครและช่องทางติดต่อ</h2>
                        <ol>
                            <li>ตรวจสอบรายชื่อวิชาที่เปิดสอนในแต่ละภาคการศึกษาผ่านระบบทะเบียนมหาวิทยาลัย</li>
                            <li>สมัครเรียนออนไลน์ผ่านเว็บไซต์สำนักส่งเสริมวิชาการและงานทะเบียน</li>
                            <li>ชำระเงินค่าธรรมเนียมตามใบแจ้งยอด</li>
                            <li>เข้าชั้นเรียนตามตารางสอน และเมื่อผ่านการวัดผลจะได้รับหนังสือรับรองผลการเรียน (สัมฤทธิบัตร)</li>
                        </ol>

                        <div class="alert alert-info mt-4">
                            <h5><i class="fa fa-phone"></i> ข้อมูลการติดต่อสอบถาม</h5>
                            <p class="mb-1"><strong>สำนักส่งเสริมวิชาการและงานทะเบียน มรภ.วไลยอลงกรณ์:</strong> โทร 02-909-1432</p>
                            <p class="mb-2"><strong>หลักสูตรวิทยาการคอมพิวเตอร์:</strong> โทร 083-138-0981</p>
                            <div class="mt-2">
                                <a href="http://ent.vru.ac.th/Webregister/pages/Homepages.php" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm mr-2"><i class="fa fa-external-link mr-1"></i> เว็บไซต์รับสมัครออนไลน์ (มรว.)</a>
                                <a href="../admission.php" class="btn btn-primary btn-sm"><i class="fa fa-graduation-cap mr-1"></i> ข้อมูลการรับสมัครนักศึกษา ป.ตรี</a>
                            </div>
                        </div>
                    </article>

                    <!-- Article Social Share & Author Card -->
                    <?php include(__DIR__ . "/components/article-footer.php"); ?>

                    <!-- Related Articles -->
                    <?php include(__DIR__ . "/components/article-related.php"); ?>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer & Scripts -->
    <?php include(__DIR__ . "/../layouts/footer-content.php"); ?>
    <?php include(__DIR__ . "/../layouts/scripts.php"); ?>
    <?php include(__DIR__ . "/components/article-scripts.php"); ?>
</body>

</html>
