<?php
/**
 * บทความ: ประเพณีการละเล่นแข่งจุดลูกหนูของชาวมอญ
 * URL: https://cs.vru.ac.th/content/mon-culture-tradition-luknu-racing
 */

require_once __DIR__ . '/components/article-helper.php';

$slug = 'mon-culture-tradition-luknu-racing';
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
                            ประเพณีการละเล่นแข่งจุดลูกหนูของชาวมอญ มีต้นกำเนิดเดิมมาจากการจุดเพลิงประชุมเพลิงสรีระสังขารพระเถระชั้นผู้ใหญ่ ซึ่งกระทำบนปราสาทจำลองยอดเดียวหรือห้ายอดที่สร้างขึ้นอย่างวิจิตรบรรจงและมีความสูง การขึ้นไปจุดไฟโดยตรงทำได้ยาก จึงมีการประดิษฐ์ "ลูกหนู" ซึ่งเป็นดินปืนบรรจุในกระบอกไม้พุ่งไปตามลวดสลิงเพื่อเป็นตัวจุดไฟไปยังยอดปราสาท ต่อมาจึงได้ประยุกต์และพัฒนาเป็นการละเล่นแข่งขันทางวัฒนธรรมอันทรงคุณค่าที่สืบทอดกันมาจนถึงปัจจุบัน
                        </p>

                        <h2>ประวัติความเป็นมาและคุณค่าทางวัฒนธรรม</h2>
                        <p>
                            ประเพณีแข่งจุดลูกหนูในปัจจุบันจัดขึ้นเพื่ออนุรักษ์มรดกทางวัฒนธรรมของชาวไทยเชื้อสายมอญ โดยมักจัดขึ้นในงานประชุมเพลิงพระสงฆ์ชั้นผู้ใหญ่ และในงานประเพณีสงกรานต์ของทุกปี โดยตัวแทนชาวบ้านจากวัดมอญต่างๆ ในพื้นที่จังหวัดปทุมธานี (โดยเฉพาะอำเภอสามโคก) จะหมุนเวียนเปลี่ยนกันเป็นเจ้าภาพ แต่ละวัดจะระดมช่างฝีมือและชาวบ้านร่วมแรงร่วมใจกันประดิษฐ์ลูกหนูและจัดริ้วขบวนแห่อย่างยิ่งใหญ่
                        </p>

                        <h2>การจัดเตรียมลูกหนูสำหรับการแข่งขัน</h2>
                        <p>
                            การทำลูกหนูจะนิยมใช้ไม้ไผ่หรือไม้มะม่วง ซึ่งเป็นไม้ในท้องถิ่นที่มีน้ำหนักเบาและเนื้อเหนียว ขนาดของกระบอกไม้มีความยาวตั้งแต่ 80 เซนติเมตร ถึง 150 เซนติเมตร โดยนำมากลึงเป็นท่อนทรงกระบอกป่องตรงกลาง เจาะรูกลวงทะลุเพื่ออัดดินปืนเข้าไปข้างใน แล้วอุดหัวท้ายทั้งสองด้านให้แน่นหนา
                        </p>
                        <p>
                            สูตรดินปืนประกอบด้วย ดินประสิว ถ่านไม้ และกำมะถัน ในสัดส่วนที่เป็นภูมิปัญญาสืบทอดกันมา การอัดดินปืนอาจทำด้วยมือหรือเครื่องจักร เพื่อให้ดินปืนแน่นสม่ำเสมอ หัวท้ายอุดด้วยดินเหนียวและตกแต่งลวดลายให้สวยงาม พร้อมเขียนชื่อวัดหรือชื่อทีมลงบนตัวลูกหนู โดยในการแข่งขันแต่ละครั้ง แต่ละทีมจะต้องเตรียมลูกหนูไว้ประมาณ 12–14 ลูก เพื่อแข่งขันให้ครบทั้ง 12 รอบ
                        </p>

                        <figure class="my-4 text-center">
                            <img alt="การจัดเตรียมลูกหนู" class="img-fluid rounded shadow-sm" src="https://cdn-images-1.medium.com/max/1024/1*vQf_AkBgP9lkyLr7pdSIfA.png" />
                            <figcaption class="text-muted mt-2 small"><i class="fa fa-info-circle"></i> การจัดเตรียมกระบอกลูกหนูและอัดดินปืน</figcaption>
                        </figure>

                        <figure class="my-4 text-center">
                            <img alt="การเขียนชื่อวัดและประดับลวดลาย" class="img-fluid rounded shadow-sm" src="https://cdn-images-1.medium.com/max/600/1*anYbQlHllutmMmqLmdhCGg.png" />
                            <figcaption class="text-muted mt-2 small"><i class="fa fa-info-circle"></i> การประดับชื่อวัดและลวดลายลงบนตัวลูกหนู</figcaption>
                        </figure>

                        <h2>ขบวนแห่และพิธีกรรมก่อนการแข่งขัน</h2>
                        <p>
                            เมื่อถึงวันงาน แต่ละวัดจะจัดขบวนแห่ลูกหนู มีทั้งประเภทขบวนสวยงาม ขบวนความคิดสร้างสรรค์ และประเภทขบขัน โดยผู้ร่วมขบวนจะสวมใส่เสื้อทีมเดียวกัน มีขบวนกลองยาว แตรวง ป้ายวัด และนางรำร่ายรำอย่างสนุกสนาน ก่อนจะเริ่มการแข่งขันอย่างเป็นทางการ ขบวนลูกหนูจะแห่เวียนรอบเมรุหรือปะรำพิธีทวนเข็มนาฬิกา (เวียนซ้าย) 3 รอบ เพื่อแสดงความเคารพ จากนั้นจึงเคลื่อนขบวนเข้าสู่สนามแข่งขัน
                        </p>

                        <h2>กติกาและวิธีการแข่งขัน</h2>
                        <p>
                            ก่อนเริ่มการแข่งขัน คณะกรรมการจะให้ตัวแทนแต่ละวัดจับสลากหมายเลขสายการแข่งขัน จากนั้นจะนำลูกหนูไปแขวนคล้องไว้กับลวดสลิงเหล็กกล้าที่ขึงตึงไปยังเป้าหมายด้านหน้า:
                        </p>
                        <ul>
                            <li><strong>การปล่อยตัว:</strong> เมื่อสัญญาณธงขาวจากฝั่งปราสาทแสดงความพร้อม ทีมผู้จุดจะใช้คบเพลิงจุดชนวนดินปืน แรงขับของดินปืนจะส่งให้กระบอกลูกหนูพุ่งทะยานไปข้างหน้าด้วยความเร็วสูงไปตามแนวลวดสลิง</li>
                            <li><strong>เขื่อนและเป้าหมาย:</strong> ลวดสลิงจะขึงไปยัง "เขื่อน" ซึ่งตั้งห่างออกไปประมาณ 40–50 เมตร เมื่อลูกหนูวิ่งถึงปลายทางจะหลุดออกจากสายสลิงและพุ่งเข้าชนยอดปราสาทจำลอง</li>
                            <li><strong>การตัดสินคะแนน:</strong> ปราสาทจำลองจะมีหลายยอด (ยอดใหญ่ 3–5 ยอด และป้ายรางวัลเล็กๆ โดยรอบ) หากลูกหนูพุ่งชนยอดปราสาทใดจนยอดหักพังหรือชนป้ายล้ม ทีมนั้นก็จะได้รับรางวัลตามระดับยอดปราสาทที่ทำลายได้</li>
                        </ul>

                        <div class="row my-4">
                            <div class="col-md-6 mb-3 text-center">
                                <figure>
                                    <img alt="นำลูกหนูไปห้อยไว้ที่ลวดสลิง" class="img-fluid rounded shadow-sm" src="https://cdn-images-1.medium.com/max/807/1*jhyte84wf0YZuKOeNuLsCg.png" />
                                    <figcaption class="text-muted mt-2 small">การติดตั้งลูกหนูเข้ากับลวดสลิงนำวิถี</figcaption>
                                </figure>
                            </div>
                            <div class="col-md-6 mb-3 text-center">
                                <figure>
                                    <img alt="การจุดสายชนวนลูกหนู" class="img-fluid rounded shadow-sm" src="https://cdn-images-1.medium.com/max/807/1*M2dtr0qsiMdHu48PljELTQ.png" />
                                    <figcaption class="text-muted mt-2 small">การจุดสายชนวนเพื่อปล่อยลูกหนูทะยานไปข้างหน้า</figcaption>
                                </figure>
                            </div>
                        </div>

                        <h2>บรรยากาศและการสืบสานประเพณี</h2>
                        <p>
                            บรรยากาศในงานเต็มไปด้วยความตื่นเต้นเร้าใจ เสียงพากย์สดของโฆษกสนามและเสียงเชียร์รอบทิศทางสร้างความสามัคคีและความครึกครื้นอย่างยิ่ง ประเพณีแข่งจุดลูกหนูในอดีตเคยมีอยู่ในหลายจังหวัดลุ่มน้ำเจ้าพระยา แต่ปัจจุบันยังคงอนุรักษ์ไว้อย่างเข้มแข็งที่สุดในจังหวัดปทุมธานี โดยชุมชนและเยาวชนรุ่นใหม่ยังคงร่วมมือกันสืบทอดภูมิปัญญานี้ต่อไป
                        </p>

                        <div class="row my-4">
                            <div class="col-md-6 mb-3 text-center">
                                <figure>
                                    <img alt="เขื่อนและปราสาทเป้าหมาย" class="img-fluid rounded shadow-sm" src="https://cdn-images-1.medium.com/max/807/1*XWhj6DumZVbdLU4nsw-vIA.png" />
                                    <figcaption class="text-muted mt-2 small">แนวเขื่อนและจุดติดตั้งเป้าหมายปราสาท</figcaption>
                                </figure>
                            </div>
                            <div class="col-md-6 mb-3 text-center">
                                <figure>
                                    <img alt="ยอดปราสาทจำลองสำหรับการแข่งขัน" class="img-fluid rounded shadow-sm" src="https://cdn-images-1.medium.com/max/598/1*5esvPL9PkCboOP5DFmPurg.png" />
                                    <figcaption class="text-muted mt-2 small">ยอดปราสาทจำลองและป้ายคะแนนรางวัล</figcaption>
                                </figure>
                            </div>
                        </div>

                        <div class="alert alert-light border mt-4">
                            <h5><i class="fa fa-landmark text-primary"></i> แหล่งเรียนรู้ภูมิปัญญาท้องถิ่น</h5>
                            <p class="mb-0">เรียนรู้เรื่องราววัฒนธรรม ประเพณี และภูมิปัญญาชุมชนริมฝั่งแม่น้ำเจ้าพระยาเพิ่มเติมได้ที่ <a href="https://www.samkhok.org/" target="_blank" rel="noopener">samkhok.org - ชุมชนสามโคก เมืองแห่งภูมิปัญญา</a></p>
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
