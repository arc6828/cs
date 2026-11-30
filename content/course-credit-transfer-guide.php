<?php
/**
 * บทความ: การเทียบโอนรายวิชานักศึกษาใหม่
 * URL: https://cs.vru.ac.th/content/course-credit-transfer-guide
 */

require_once __DIR__ . '/components/article-helper.php';

$slug = 'course-credit-transfer-guide';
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
                            การเทียบโอนรายวิชา คือการนำผลการเรียนในระดับ ปวส. หรือระดับปริญญาตรี จากรายวิชาที่ได้ศึกษามาแล้วบางส่วน เทียบโอนเข้ากับรายวิชาของหลักสูตรวิทยาการคอมพิวเตอร์ เพื่อศึกษาต่อให้ได้รับวุฒิปริญญาตรี (วท.บ.) โดยระยะเวลาเรียนจะขึ้นอยู่กับจำนวนรายวิชาที่สามารถเทียบโอนได้จริง
                        </p>

                        <h2>โครงสร้างหลักสูตรวิทยาการคอมพิวเตอร์</h2>
                        <p>หลักสูตรวิทยาการคอมพิวเตอร์ (หลักสูตรปรับปรุง) มีจำนวนหน่วยกิตรวมตลอดหลักสูตร <strong>ไม่น้อยกว่า 127 หน่วยกิต</strong> ประกอบด้วย:</p>
                        <ul>
                            <li><strong>หมวดวิชาศึกษาทั่วไป:</strong> จำนวนไม่น้อยกว่า 30 หน่วยกิต</li>
                            <li><strong>หมวดวิชาเฉพาะ:</strong> บังคับเรียนจำนวนไม่น้อยกว่า 91 หน่วยกิต (วิชาแกนและวิชาเฉพาะด้านคอมพิวเตอร์และเทคโนโลยี)</li>
                            <li><strong>หมวดวิชาเลือกเสรี:</strong> จำนวนไม่น้อยกว่า 6 หน่วยกิต</li>
                        </ul>
                        <p><a href="../structure.php" class="btn btn-sm btn-outline-primary"><i class="fa fa-book mr-1"></i> ดูรายละเอียดโครงสร้างหลักสูตรฉบับเต็ม</a></p>

                        <h2>รูปแบบการเทียบโอนผลการเรียน</h2>
                        <p>มหาวิทยาลัยราชภัฏวไลยอลงกรณ์ ในพระบรมราชูปถัมภ์ มีระเบียบการเทียบโอน 3 รูปแบบหลัก ได้แก่:</p>
                        <div class="row my-3">
                            <div class="col-md-4 mb-3">
                                <div class="card h-100 border-primary">
                                    <div class="card-body">
                                        <h5 class="card-title text-primary"><i class="fa fa-graduation-cap"></i> 1. ใช้วุฒิ ปวส.</h5>
                                        <p class="card-text text-muted">
                                            สามารถเทียบโอนวิชาศึกษาทั่วไป (VGE) ได้ทันที 15 หน่วยกิต และเทียบโอนวิชาเฉพาะตามเนื้อหาที่สอดคล้องเพิ่มเติมได้ ทำให้เหลือวิชาที่ต้องเรียนไม่เกิน 112 หน่วยกิต (ใช้เวลาศึกษาประมาณ 2.5 - 3.5 ปี)
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="card h-100 border-success">
                                    <div class="card-body">
                                        <h5 class="card-title text-success"><i class="fa fa-university"></i> 2. ใช้วุฒิปริญญาตรี (ใบที่ 2)</h5>
                                        <p class="card-text text-muted">
                                            ผู้ที่จบปริญญาตรีแล้วต้องการศึกษาต่อใบที่ 2 สามารถเทียบโอนวิชาศึกษาทั่วไปได้เต็ม 30 หน่วยกิต และเทียบโอนวิชาเฉพาะที่ตรงกันได้ เหลือวิชาที่ต้องเรียนไม่เกิน 97 หน่วยกิต (ใช้เวลาประมาณ 2.5 - 3 ปี)
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="card h-100 border-info">
                                    <div class="card-body">
                                        <h5 class="card-title text-info"><i class="fa fa-exchange"></i> 3. ย้ายสถาบัน / ยังไม่จบ ป.ตรี</h5>
                                        <p class="card-text text-muted">
                                            นักศึกษาที่เคยศึกษาจากมหาวิทยาลัยอื่นและต้องการย้ายสถานศึกษา สามารถนำใบแสดงผลการเรียน (Transcript) มาเทียบโอนในรายวิชาที่มีคำอธิบายรายวิชาตรงกันได้
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h2>เงื่อนไขในการขอเทียบโอนผลการเรียน</h2>
                        <ol>
                            <li><strong>ความสอดคล้องของเนื้อหา:</strong> เนื้อหารายวิชาที่ขอเทียบโอนต้องครอบคลุมไม่น้อยกว่า 3 ใน 4 (75%) ของรายวิชาในหลักสูตร โดยพิจารณาจากคำอธิบายรายวิชา (Course Description)</li>
                            <li><strong>ผลการเรียน:</strong> รายวิชาที่ขอเทียบโอนต้องมีระดับคะแนนไม่ต่ำกว่า <strong>C</strong> (2.00) หรือเทียบเท่า หรือผลการประเมินผ่าน (S)</li>
                            <li><strong>จำนวนหน่วยกิตสะสม:</strong> ขอเทียบโอนรายวิชาและโอนหน่วยกิตได้ไม่เกิน 3 ใน 4 ของจำนวนหน่วยกิตรวมตลอดหลักสูตร</li>
                            <li><strong>ระยะเวลาการยื่น:</strong> ต้องยื่นคำร้องขอเทียบโอนเพื่อยกเว้นรายวิชา <strong>ภายใน 6 สัปดาห์</strong> นับจากวันเปิดภาคการศึกษาแรกที่เข้าศึกษา</li>
                            <li><strong>ค่าธรรมเนียม:</strong> นักศึกษาต้องชำระค่าธรรมเนียมการขอเทียบโอนรายวิชาตามประกาศของมหาวิทยาลัย</li>
                            <li><strong>เกียรตินิยม:</strong> นักศึกษาที่มีการเทียบโอนรายวิชาจะไม่มีสิทธิ์ได้รับปริญญาเกียรตินิยม</li>
                        </ol>

                        <h2>ขั้นตอนการเทียบโอนผลการเรียน</h2>
                        <ol>
                            <li>กรอกใบคำร้องเทียบโอนผลการเรียน (แบบ มรว. 02)</li>
                            <li>แนบเอกสารใบแสดงผลการเรียน (Transcript) และคำอธิบายรายวิชาจากสถาบันการศึกษาเดิม (มีลายเซ็นรับรองหรือตราประทับ)</li>
                            <li>ส่งเอกสารให้อาจารย์ที่ปรึกษาหมู่เรียนและคณะกรรมการบริหารหลักสูตรพิจารณา</li>
                            <li>ยื่นใบคำร้องที่สำนักงานคณะวิทยาศาสตร์และเทคโนโลยี</li>
                            <li>เมื่อคำร้องได้รับการอนุมัติ ติดต่อชำระค่าธรรมเนียมที่กองคลัง และส่งผลการเทียบโอนที่สำนักส่งเสริมวิชาการและงานทะเบียน</li>
                        </ol>

                        <div class="alert alert-info mt-4">
                            <h5><i class="fa fa-info-circle"></i> สนใจสมัครเรียนหรือสอบถามข้อมูลเพิ่มเติม</h5>
                            <p class="mb-2">หลักสูตรวิทยาการคอมพิวเตอร์ มหาวิทยาลัยราชภัฏวไลยอลงกรณ์ ในพระบรมราชูปถัมภ์ เปิดรับสมัครทั้งภาคปกติ (จันทร์-ศุกร์) และภาคพิเศษ (เสาร์-อาทิตย์)</p>
                            <a href="../admission.php" class="btn btn-primary btn-sm"><i class="fa fa-user-plus mr-1"></i> ดูรายละเอียดการรับสมัครนักศึกษาใหม่</a>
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
