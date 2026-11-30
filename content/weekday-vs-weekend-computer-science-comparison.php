<?php
/**
 * บทความ: หลักสูตรวิทยาการคอมพิวเตอร์ ภาคจันทร์ถึงศุกร์กับเสาร์อาทิตย์เหมือนหรือต่างกันอย่างไร?
 * URL: https://cs.vru.ac.th/content/weekday-vs-weekend-computer-science-comparison
 */

require_once __DIR__ . '/components/article-helper.php';

$slug = 'weekday-vs-weekend-computer-science-comparison';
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
                            หนึ่งในคำถามยอดฮิตสำหรับผู้ที่สนใจศึกษาต่อระดับปริญญาตรี สาขาวิชาวิทยาการคอมพิวเตอร์ มหาวิทยาลัยราชภัฏวไลยอลงกรณ์ ในพระบรมราชูปถัมภ์ คือ <strong>"ภาคปกติ (จันทร์–ศุกร์) กับ ภาคพิเศษ (เสาร์–อาทิตย์) ต่างกันอย่างไร และควรเลือกเรียนแบบไหนดี?"</strong> บทความนี้จะสรุปข้อเปรียบเทียบอย่างละเอียด ทั้งวุฒิการศึกษา ค่าธรรมเนียม และระยะเวลาเรียน เพื่อช่วยให้คุณตัดสินใจได้ง่ายขึ้น
                        </p>

                        <h2>1. วุฒิการศึกษาและสถานภาพนักศึกษา</h2>
                        <p>
                            ไม่ว่าจะสำเร็จการศึกษาจากภาคจันทร์–ศุกร์ หรือ เสาร์–อาทิตย์ บัณฑิตทุกคนจะได้รับวุฒิ <strong>วิทยาศาสตรบัณฑิต สาขาวิชาวิทยาการคอมพิวเตอร์ (วท.บ.)</strong> เหมือนกันทุกประการ มีศักดิ์และสิทธิ์ตามมาตรฐานคุณวุฒิระดับอุดมศึกษาแห่งชาติเท่าเทียมกัน และมีสิทธิ์ในการเข้าถึงทรัพยากร ห้องปฏิบัติการคอมพิวเตอร์ และสิ่งอำนวยความสะดวกของมหาวิทยาลัยเหมือนกันทุกประการ
                        </p>

                        <h2>2. ตารางเปรียบเทียบภาคปกติ vs ภาคพิเศษ</h2>
                        <div class="table-responsive my-3">
                            <table class="table table-bordered table-hover">
                                <thead class="thead-dark text-center">
                                    <tr>
                                        <th style="width: 25%;">ประเด็นเปรียบเทียบ</th>
                                        <th style="width: 37.5%;">ภาคปกติ (จันทร์–ศุกร์)</th>
                                        <th style="width: 37.5%;">ภาคพิเศษ (เสาร์–อาทิตย์)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="font-weight-bold bg-light">กลุ่มเป้าหมาย</td>
                                        <td>ผู้ที่จบ ม.6, ปวช., ปวส. หรือผู้ที่มีเวลาเรียนเต็มเวลาในวันธรรมดา</td>
                                        <td>ผู้ที่ทำงานประจำ, ต้องการเรียนปริญญาใบที่ 2 หรือสะดวกเฉพาะวันหยุด</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold bg-light">วันและเวลาเรียน</td>
                                        <td>เรียนวันจันทร์ – วันศุกร์ (ตามตารางสอน)</td>
                                        <td>เรียนวันเสาร์ – วันอาทิตย์ (เต็มวัน 08:30 – 17:30 น.)</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold bg-light">จำนวนภาคเรียน / ปี</td>
                                        <td>2 ภาคเรียนต่อปี (เทอม 1 และ เทอม 2)</td>
                                        <td>3 ภาคเรียนต่อปี (เทอม 1, เทอม 2 และ ภาคฤดูร้อน)</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold bg-light">ค่าธรรมเนียมการศึกษา</td>
                                        <td>เหมาจ่าย 12,000 บาท / เทอม<br><span class="text-muted small">(ปีละ ~24,000 บาท)</span></td>
                                        <td>เหมาจ่าย 12,000 บาท / เทอม<br><span class="text-muted small">(ปีละ ~30,000 บาท รวมภาคฤดูร้อน)</span></td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold bg-light">การลงทะเบียนหน่วยกิต</td>
                                        <td>สูงสุดไม่เกิน 22 หน่วยกิต / เทอม</td>
                                        <td>สูงสุดไม่เกิน 15 หน่วยกิต / เทอม (เนื่องจากเวลาเรียนจำกัด)</td>
                                    </tr>
                                    <tr>
                                        <td class="font-weight-bold bg-light">ระยะเวลาเรียนตามแผน</td>
                                        <td>4 ปี (หรือ 2.5 - 3 ปี กรณีเทียบโอน ปวส./ป.ตรี)</td>
                                        <td>4 ปี (หรือ 2.5 - 3 ปี กรณีเทียบโอน ปวส./ป.ตรี)</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <figure class="my-4 text-center">
                            <img alt="เปรียบเทียบโครงสร้างค่าธรรมเนียมและภาคเรียน" class="img-fluid rounded shadow-sm" src="https://cdn-images-1.medium.com/max/1024/1*YWvAU5Cr2HOlPCLICnprwQ.png" />
                            <figcaption class="text-muted mt-2 small"><i class="fa fa-info-circle"></i> ภาพรวมเปรียบเทียบการจัดภาคเรียนและค่าธรรมเนียมการศึกษา</figcaption>
                        </figure>

                        <h2>3. โครงสร้างหลักสูตรและการเทียบโอน</h2>
                        <p>
                            ทั้งสองภาคใช้เล่มหลักสูตรเดียวกัน (จำนวนหน่วยกิตรวมไม่น้อยกว่า 127 หน่วยกิต) สำหรับผู้ที่มีวุฒิ ปวส. หรือ ปริญญาตรี สามารถทำเรื่องเทียบโอนผลการเรียนเพื่อลดจำนวนวิชาและเวลาเรียนได้:
                        </p>
                        <ul>
                            <li><strong>จบวุฒิ ปวส.:</strong> เทียบโอนวิชาศึกษาทั่วไปได้ 15 หน่วยกิตทันที และเทียบโอนวิชาเฉพาะทางได้เพิ่มเติม</li>
                            <li><strong>จบวุฒิ ปริญญาตรี (ใบที่ 2):</strong> เทียบโอนวิชาศึกษาทั่วไปได้เต็ม 30 หน่วยกิตทันที</li>
                        </ul>

                        <h2>4. สรุปคำแนะนำ: เลือกแบบไหนเหมาะกับคุณ?</h2>
                        <div class="row my-3">
                            <div class="col-md-6 mb-3">
                                <div class="card h-100 border-primary">
                                    <div class="card-body">
                                        <h5 class="card-title text-primary"><i class="fa fa-sun-o"></i> เหมาะกับภาคปกติ (จันทร์–ศุกร์)</h5>
                                        <ul class="card-text text-muted pl-3">
                                            <li>เพิ่งสำเร็จการศึกษาระดับ ม.6 หรือ ปวช.</li>
                                            <li>มีเวลาเต็มที่สำหรับกิจกรรมนักศึกษาและวิถีชีวิตในรั้วมหาวิทยาลัย</li>
                                            <li>ต้องการประหยัดค่าเล่าเรียนต่อปี (จ่าย 2 เทอม/ปี)</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card h-100 border-success">
                                    <div class="card-body">
                                        <h5 class="card-title text-success"><i class="fa fa-briefcase"></i> เหมาะกับภาคพิเศษ (เสาร์–อาทิตย์)</h5>
                                        <ul class="card-text text-muted pl-3">
                                            <li>มีงานประจำหรือธุรกิจส่วนตัวในวันธรรมดา</li>
                                            <li>ต้องการต่อยอดวุฒิ ปวส. สู่ปริญญาตรีโดยไม่ต้องลาออกจากงาน</li>
                                            <li>ต้องการเรียนปริญญาตรีใบที่ 2 ด้านคอมพิวเตอร์เพื่อเปลี่ยนสายงาน</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info mt-4">
                            <h5><i class="fa fa-check-circle"></i> พร้อมเริ่มต้นเส้นทางสายเทคโนโลยีแล้วหรือยัง?</h5>
                            <p class="mb-2">หลักสูตรวิทยาการคอมพิวเตอร์ มหาวิทยาลัยราชภัฏวไลยอลงกรณ์ ในพระบรมราชูปถัมภ์ เปิดรับสมัครนักศึกษาใหม่ทุกปีการศึกษา ทั้งภาคปกติและภาคพิเศษ</p>
                            <a href="../admission.php" class="btn btn-primary btn-sm"><i class="fa fa-user-plus mr-1"></i> ดูรายละเอียดการรับสมัครและเกณฑ์คุณสมบัติ</a>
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
