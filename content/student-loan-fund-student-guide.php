<?php
/**
 * บทความ: กยศ. กองทุนให้กู้ยืมเพื่อการศึกษา
 * URL: https://cs.vru.ac.th/content/student-loan-fund-student-guide
 */

require_once __DIR__ . '/components/article-helper.php';

$slug = 'student-loan-fund-student-guide';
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
                            กองทุนเงินให้กู้ยืมเพื่อการศึกษา (กยศ.) เป็นโครงการสนับสนุนของภาครัฐเพื่อสร้างโอกาสทางการศึกษาให้แก่นักเรียนและนักศึกษาที่มีความประสงค์กู้ยืมเงินเพื่อเป็นค่าเล่าเรียนและค่าใช้จ่ายที่เกี่ยวเนื่องกับการศึกษา ด้วยอัตราดอกเบี้ยต่ำและเงื่อนไขการผ่อนชำระที่ผ่อนปรนหลังสำเร็จการศึกษา
                        </p>

                        <h2>กยศ. คืออะไร และมีบทบาทอย่างไรต่อนักศึกษา?</h2>
                        <p>
                            กยศ. มีวัตถุประสงค์เพื่อลดความเหลื่อมล้ำและขยายโอกาสทางการศึกษาในระดับอุดมศึกษา นักศึกษาหลักสูตรวิทยาการคอมพิวเตอร์ มหาวิทยาลัยราชภัฏวไลยอลงกรณ์ ในพระบรมราชูปถัมภ์ ทั้งผู้กู้รายเก่าและผู้กู้รายใหม่ สามารถยื่นความประสงค์ขอกู้ยืมเงินค่าเล่าเรียน (ค่าเทอม) และค่าครองชีพรายเดือนได้ตามระเบียบและคุณสมบัติที่กองทุนฯ กำหนด
                        </p>

                        <figure class="my-4 text-center">
                            <img alt="กองทุนเงินให้กู้ยืมเพื่อการศึกษา กยศ." class="img-fluid rounded shadow-sm" src="https://cdn-images-1.medium.com/max/1000/0*tEJ5u1RV24-SaJNW.jpg" />
                            <figcaption class="text-muted mt-2 small"><i class="fa fa-info-circle"></i> สิทธิประโยชน์และโอกาสทางการศึกษากับกองทุน กยศ.</figcaption>
                        </figure>

                        <h2>สิทธิประโยชน์ที่ผู้กู้ยืมจะได้รับ</h2>
                        <div class="row my-3">
                            <div class="col-md-6 mb-3">
                                <div class="card h-100 border-primary">
                                    <div class="card-body">
                                        <h5 class="card-title text-primary"><i class="fa fa-percent"></i> 1. อัตราดอกเบี้ยต่ำมาก</h5>
                                        <p class="card-text text-muted">
                                            ดอกเบี้ยเงินกู้ของ กยศ. มีอัตราที่ต่ำกว่าสถาบันการเงินพาณิชย์ทั่วไปอย่างมาก และมีระยะเวลาปลอดหนี้/ปลอดดอกเบี้ยในช่วงระหว่างที่ยังศึกษาอยู่
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card h-100 border-success">
                                    <div class="card-body">
                                        <h5 class="card-title text-success"><i class="fa fa-calendar-check-o"></i> 2. การผ่อนชำระที่ยืดหยุ่น</h5>
                                        <p class="card-text text-muted">
                                            เริ่มชำระคืนหลังจากสำเร็จการศึกษาหรือสิ้นสุดสถานภาพนักศึกษาแล้ว 2 ปี โดยมีตารางผ่อนชำระระยะยาวสูงสุดถึง 15 ปี ตามสภาพคล่องและรายได้
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card h-100 border-info">
                                    <div class="card-body">
                                        <h5 class="card-title text-info"><i class="fa fa-money"></i> 3. ครอบคลุมทั้งค่าเทอมและค่าครองชีพ</h5>
                                        <p class="card-text text-muted">
                                            สามารถเลือกกู้เฉพาะค่าเล่าเรียน หรือกู้รวมค่าครองชีพรายเดือนเพื่อใช้จ่ายในชีวิตประจำวันระหว่างศึกษาได้ตามเกณฑ์รายได้ครอบครัว
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card h-100 border-warning">
                                    <div class="card-body">
                                        <h5 class="card-title text-warning"><i class="fa fa-file-text-o"></i> 4. สิทธิประโยชน์ทางภาษี</h5>
                                        <p class="card-text text-muted">
                                            ดอกเบี้ยเงินกู้ยืมเพื่อการศึกษาสามารถนำไปใช้หักลดหย่อนภาษีเงินได้บุคคลธรรมดาตามกฎหมายที่เกี่ยวข้องได้
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h2>ข้อควรคำนึงและการวางแผนทางการเงิน</h2>
                        <ul>
                            <li><strong>การวางแผนชำระคืน:</strong> แม้ว่า กยศ. จะมีอัตราดอกเบี้ยต่ำ แต่เงินกู้ยืมเป็นภาระผูกพันทางการเงินที่ต้องวางแผนบริหารจัดการหลังจากสำเร็จการศึกษาเพื่อรักษาประวัติทางการเงินที่ดี</li>
                            <li><strong>การรักษาสถานะผู้กู้:</strong> ผู้กู้ต้องทำจิตอาสาบำเพ็ญประโยชน์ตามชั่วโมงที่กองทุนกำหนดในแต่ละปีการศึกษา และรายงานผลการเรียนอย่างต่อเนื่อง</li>
                            <li><strong>การจัดส่งเอกสารตรงเวลา:</strong> ต้องติดตามกำหนดการยื่นกู้และลงนามสัญญากู้ยืมในระบบ DSL (Digital Student Loan Fund System) ให้ตรงตามรอบที่มหาวิทยาลัยกำหนด</li>
                        </ul>

                        <figure class="my-4 text-center">
                            <img alt="บรรยากาศการเรียนและชีวิตนักศึกษา มรภ.วไลยอลงกรณ์" class="img-fluid rounded shadow-sm" src="https://cdn-images-1.medium.com/max/911/0*xmJE04D68sNyEh76.jpg" />
                            <figcaption class="text-muted mt-2 small"><i class="fa fa-info-circle"></i> มหาวิทยาลัยราชภัฏวไลยอลงกรณ์ ในพระบรมราชูปถัมภ์ พร้อมสนับสนุนทุกโอกาสทางการศึกษา</figcaption>
                        </figure>

                        <h2>ขั้นตอนการยื่นกู้ กยศ. สำหรับนักศึกษา มรภ.วไลยอลงกรณ์</h2>
                        <ol>
                            <li>ดาวน์โหลดแอปพลิเคชัน <strong>กยศ. Connect</strong> หรือเข้าสู่ระบบทางเว็บไซต์กองทุนฯ ผ่านระบบ <strong>DSL</strong></li>
                            <li>ยื่นคำขอกู้ยืมเงินผ่านระบบ พร้อมแนบเอกสารรับรองรายได้ครอบครัวและหลักฐานที่เกี่ยวข้อง</li>
                            <li>ติดตามประกาศรายชื่อและกำหนดการจากงานกองทุนกู้ยืมเพื่อการศึกษาของมหาวิทยาลัย</li>
                            <li>จัดทำสัญญากู้ยืมเงินและแบบยืนยันการเบิกเงินกู้ยืมในแต่ละภาคการศึกษา</li>
                            <li>มหาวิทยาลัยดำเนินการตรวจสอบเอกสารและส่งต่อกองทุน กยศ. เพื่ออนุมัติและโอนเงินค่าเล่าเรียนเข้าบัญชีมหาวิทยาลัยโดยตรง</li>
                        </ol>

                        <div class="alert alert-info mt-4">
                            <h5><i class="fa fa-phone-square"></i> ช่องทางติดต่อสอบถามข้อมูล กยศ. มรภ.วไลยอลงกรณ์</h5>
                            <p class="mb-1"><strong>Facebook Page:</strong> <a href="https://www.facebook.com/StudentloanVRU" target="_blank" rel="noopener">กองทุนกู้ยืมเพื่อการศึกษา มหาวิทยาลัยราชภัฏวไลยอลงกรณ์ (StudentloanVRU)</a></p>
                            <p class="mb-2"><strong>ฝ่ายทุนการศึกษา กองพัฒนานักศึกษา:</strong> มหาวิทยาลัยราชภัฏวไลยอลงกรณ์ ในพระบรมราชูปถัมภ์</p>
                            <a href="../admission.php" class="btn btn-primary btn-sm"><i class="fa fa-graduation-cap mr-1"></i> ดูรายละเอียดการรับสมัครนักศึกษาใหม่</a>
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
