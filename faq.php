<?php
/**
 * Frequently Asked Questions (คำถามที่พบบ่อย) - Computer Science, VRU
 * ดึงข้อมูลจากฐานข้อมูลกลาง json/faqs.json พร้อมฝัง FAQPage Schema (JSON-LD) สำหรับ SEO & AI Search
 */

$faqsPath = __DIR__ . '/json/faqs.json';
$faqs = [];
if (file_exists($faqsPath)) {
    $raw = file_get_contents($faqsPath);
    $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
    $decoded = json_decode($raw, true);
    if (is_array($decoded)) {
        $faqs = $decoded;
    }
}

// จัดกลุ่มหมวดหมู่และนับจำนวนข้อในแต่ละหมวด
$categoriesMeta = [
    'admission'         => ['label' => 'การสมัครเรียนและคุณสมบัติ', 'icon' => 'fa-user-plus',      'badge' => 'primary'],
    'tuition'           => ['label' => 'ค่าเทอม ทุน และ กยศ.',      'icon' => 'fa-money',          'badge' => 'success'],
    'transfer-weekend'  => ['label' => 'เทียบโอน ปวส. & เสาร์-อาทิตย์', 'icon' => 'fa-exchange',   'badge' => 'info'],
    'curriculum-career' => ['label' => 'การเรียน ห้องแล็บ & สายอาชีพ',  'icon' => 'fa-laptop',     'badge' => 'warning'],
    'current-student'   => ['label' => 'นักศึกษาปัจจุบัน & สหกิจศึกษา', 'icon' => 'fa-graduation-cap', 'badge' => 'secondary'],
];

$groupedFaqs = [];
foreach ($categoriesMeta as $catKey => $meta) {
    $groupedFaqs[$catKey] = [];
}
foreach ($faqs as $item) {
    $cat = $item['category'] ?? 'admission';
    if (!isset($groupedFaqs[$cat])) {
        $groupedFaqs[$cat] = [];
    }
    $groupedFaqs[$cat][] = $item;
}

// สร้างโครงสร้าง JSON-LD FAQPage Schema อัตโนมัติสำหรับ Google & AI Search
$faqSchemaEntities = [];
foreach ($faqs as $item) {
    $faqSchemaEntities[] = [
        '@type' => 'Question',
        'name'  => $item['question'] ?? '',
        'acceptedAnswer' => [
            '@type' => 'Answer',
            'text'  => $item['answer'] ?? ''
        ]
    ];
}
$faqSchemaJson = json_encode([
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => $faqSchemaEntities
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

// SEO & OpenGraph Meta Variables
$og_title       = "คำถามที่พบบ่อย (FAQ) | วิทยาการคอมพิวเตอร์ มรภ.วไลยอลงกรณ์";
$og_description = "รวมคำตอบทุกข้อสงสัยเกี่ยวกับหลักสูตรวิทยาการคอมพิวเตอร์ มรภ.วไลยอลงกรณ์ การสมัครเรียนรับตรง (ไม่เข้า TCAS) ค่าเทอมเหมาจ่าย 12,000 บาท การกู้ กยศ. เทียบโอน ปวส. เรียนเสาร์-อาทิตย์ และสหกิจศึกษา";
$og_url         = "https://cs.vru.ac.th/faq.php";
$og_image       = "https://cs.vru.ac.th/images/banner_computer_science.png";
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <?php include("layouts/meta.php"); ?>
    <style>
        body, .content {
            color: #212529 !important;
            background-color: #f8fafc;
        }

        .faq-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #2563eb 100%);
            color: #ffffff;
            border-radius: 16px;
            padding: 2.75rem 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.14);
            position: relative;
            overflow: hidden;
        }

        .faq-hero h1 {
            color: #ffffff !important;
            font-weight: 800;
            letter-spacing: -0.3px;
        }

        .faq-hero p {
            color: #e2e8f0 !important;
            font-size: 1.05rem;
            max-width: 760px;
        }

        .faq-search-box {
            position: relative;
            max-width: 680px;
        }

        .faq-search-box input {
            height: 52px;
            border-radius: 50px;
            padding-left: 48px;
            padding-right: 110px;
            border: 2px solid rgba(255, 255, 255, 0.25);
            font-size: 1rem;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
        }

        .faq-search-box input:focus {
            border-color: #60a5fa;
            outline: none;
            box-shadow: 0 0 0 4px rgba(96, 165, 250, 0.28);
        }

        .faq-search-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 1.1rem;
        }

        .faq-clear-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border-radius: 30px;
            font-size: 0.8rem;
            display: none;
        }

        .quick-keyword-chip {
            display: inline-block;
            background: rgba(255, 255, 255, 0.14);
            color: #f8fafc;
            border: 1px solid rgba(255, 255, 255, 0.24);
            border-radius: 20px;
            padding: 4px 12px;
            font-size: 0.82rem;
            margin-right: 6px;
            margin-bottom: 6px;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .quick-keyword-chip:hover {
            background: #ffffff;
            color: #1e3a8a;
            text-decoration: none;
        }

        /* Filter Bar */
        .faq-filter-bar {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.75rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
        }

        .faq-cat-pill {
            display: inline-flex;
            align-items: center;
            padding: 7px 15px;
            border-radius: 30px;
            font-size: 0.88rem;
            font-weight: 600;
            color: #475569;
            background: #f1f5f9;
            border: 1px solid transparent;
            margin-right: 6px;
            margin-bottom: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .faq-cat-pill:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        .faq-cat-pill.active {
            background: #2563eb;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }

        .faq-cat-pill .pill-count {
            background: rgba(15, 23, 42, 0.12);
            color: inherit;
            border-radius: 20px;
            padding: 1px 8px;
            font-size: 0.76rem;
            margin-left: 6px;
        }

        .faq-cat-pill.active .pill-count {
            background: rgba(255, 255, 255, 0.25);
        }

        /* Section Group Header */
        .faq-section-group {
            margin-bottom: 2.25rem;
        }

        .faq-section-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 1rem;
            padding-bottom: 0.6rem;
            border-bottom: 2px solid #e2e8f0;
            display: flex;
            align-items: center;
        }

        /* Accordion Item */
        .faq-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            margin-bottom: 0.85rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
            overflow: hidden;
        }

        .faq-card:hover {
            border-color: #cbd5e1;
        }

        .faq-card.is-open {
            border-color: #93c5fd;
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.08);
        }

        .faq-card.highlight-target {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.22);
        }

        .faq-question-btn {
            width: 100%;
            text-align: left;
            background: transparent;
            border: 0;
            padding: 1.15rem 1.35rem;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            cursor: pointer;
            font-size: 1.02rem;
            font-weight: 600;
            color: #1e293b;
            line-height: 1.5;
        }

        .faq-question-btn:focus {
            outline: none;
        }

        .faq-card.is-open .faq-question-btn {
            color: #1d4ed8;
            background-color: #f8fbff;
            border-bottom: 1px solid #e2e8f0;
        }

        .faq-chevron {
            margin-left: 1rem;
            margin-top: 3px;
            color: #64748b;
            transition: transform 0.25s ease;
            flex-shrink: 0;
        }

        .faq-card.is-open .faq-chevron {
            transform: rotate(180deg);
            color: #2563eb;
        }

        .faq-answer-body {
            display: none;
            padding: 1.25rem 1.35rem;
            color: #334155;
            font-size: 0.96rem;
            line-height: 1.75;
            background: #ffffff;
        }

        .faq-card.is-open .faq-answer-body {
            display: block;
        }

        .faq-related-links {
            margin-top: 1rem;
            padding-top: 0.85rem;
            border-top: 1px dashed #e2e8f0;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .btn-copy-anchor {
            font-size: 0.78rem;
            color: #64748b;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 3px 10px;
            cursor: pointer;
            transition: all 0.15s;
        }

        .btn-copy-anchor:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        .faq-contact-banner {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: #ffffff;
            border-radius: 16px;
            padding: 2.25rem 2rem;
            margin-top: 2.5rem;
        }

        @media (max-width: 767.98px) {
            .faq-hero {
                padding: 2rem 1.25rem;
            }
            .faq-question-btn {
                padding: 1rem 1.1rem;
                font-size: 0.96rem;
            }
        }
    </style>
</head>

<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">
    <?php include("layouts/navbar.php"); ?>

    <main class="content">
        <div class="container py-4">

            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-3" style="font-size: 0.92rem;">
                    <li class="breadcrumb-item"><a href="index.php" class="text-primary"><i class="fa fa-home"></i> หน้าแรก</a></li>
                    <li class="breadcrumb-item text-secondary">นักศึกษา</li>
                    <li class="breadcrumb-item active text-dark font-weight-bold" aria-current="page">คำถามที่พบบ่อย (FAQ)</li>
                </ol>
            </nav>

            <!-- Hero Header & Instant Search -->
            <section class="faq-hero">
                <span class="badge badge-warning text-dark px-3 py-1 font-weight-bold mb-2" style="border-radius: 20px;">
                    <i class="fa fa-question-circle mr-1"></i> CS-VRU Help & Answer Center
                </span>
                <h1 class="h2 mb-2">คำถามที่พบบ่อย (FAQ)</h1>
                <p class="mb-4">
                    รวมคำตอบตรงประเด็นสำหรับนักเรียน ผู้ปกครอง คนทำงาน และนักศึกษาปัจจุบัน หลักสูตรวิทยาการคอมพิวเตอร์ มรภ.วไลยอลงกรณ์ฯ
                </p>

                <div class="faq-search-box mb-3">
                    <i class="fa fa-search faq-search-icon"></i>
                    <input type="text" id="faqSearchInput" class="form-control" placeholder="พิมพ์คำค้นหา เช่น TCAS, ค่าเทอม, ปวส, เสาร์-อาทิตย์, กยศ, โน้ตบุ๊ก..." aria-label="ค้นหาคำถามที่พบบ่อย">
                    <button type="button" id="faqClearBtn" class="btn btn-sm btn-secondary faq-clear-btn" onclick="clearFaqSearch()">
                        ล้างคำค้น
                    </button>
                </div>

                <div>
                    <span class="small text-white-50 mr-1">คำค้นยอดฮิต:</span>
                    <span class="quick-keyword-chip" onclick="setQuickSearch('TCAS')">#ไม่เข้าTCAS</span>
                    <span class="quick-keyword-chip" onclick="setQuickSearch('ค่าเทอม')">#ค่าเทอม</span>
                    <span class="quick-keyword-chip" onclick="setQuickSearch('ปวส')">#เทียบโอนปวส</span>
                    <span class="quick-keyword-chip" onclick="setQuickSearch('เสาร์')">#เสาร์อาทิตย์</span>
                    <span class="quick-keyword-chip" onclick="setQuickSearch('กยศ')">#กยศ</span>
                    <span class="quick-keyword-chip" onclick="setQuickSearch('โน้ตบุ๊ก')">#โน้ตบุ๊ก</span>
                    <span class="quick-keyword-chip" onclick="setQuickSearch('ก.พ.')">#สอบราชการ</span>
                </div>
            </section>

            <!-- Category Filter & Expand/Collapse Controls -->
            <div class="faq-filter-bar d-flex flex-wrap align-items-center justify-content-between">
                <div id="faqCategoryPills">
                    <button type="button" class="faq-cat-pill active" data-cat="all">
                        ทั้งหมด <span class="pill-count"><?= count($faqs) ?></span>
                    </button>
                    <?php foreach ($categoriesMeta as $catKey => $meta) {
                        $cnt = count($groupedFaqs[$catKey] ?? []);
                        if ($cnt === 0) continue;
                    ?>
                        <button type="button" class="faq-cat-pill" data-cat="<?= htmlspecialchars($catKey) ?>">
                            <i class="fa <?= htmlspecialchars($meta['icon']) ?> mr-1"></i>
                            <?= htmlspecialchars($meta['label']) ?>
                            <span class="pill-count"><?= $cnt ?></span>
                        </button>
                    <?php } ?>
                </div>

                <div class="mt-2 mt-lg-0">
                    <button type="button" id="toggleAllBtn" class="btn btn-outline-secondary btn-sm font-weight-bold" onclick="toggleAllFaqs()" data-expanded="false">
                        <i class="fa fa-angle-double-down mr-1"></i> กางคำตอบทั้งหมด
                    </button>
                </div>
            </div>

            <!-- FAQ Groups Container -->
            <div id="faqGroupsWrapper">
                <?php foreach ($categoriesMeta as $catKey => $meta) {
                    $items = $groupedFaqs[$catKey] ?? [];
                    if (empty($items)) continue;
                ?>
                    <section class="faq-section-group" data-group-cat="<?= htmlspecialchars($catKey) ?>">
                        <h2 class="faq-section-title">
                            <span class="badge badge-<?= htmlspecialchars($meta['badge']) ?> mr-2 p-2" style="border-radius: 8px;">
                                <i class="fa <?= htmlspecialchars($meta['icon']) ?>"></i>
                            </span>
                            <?= htmlspecialchars($meta['label']) ?>
                        </h2>

                        <?php foreach ($items as $idx => $faq) {
                            $faqId = $faq['id'] ?? ('faq-' . $catKey . '-' . $idx);
                            $searchHaystack = mb_strtolower(($faq['question'] ?? '') . ' ' . ($faq['answer'] ?? '') . ' ' . ($faq['keywords'] ?? ''));
                            $isOpenDefault = ($catKey === 'admission' && $idx === 0);
                        ?>
                            <div class="faq-card <?= $isOpenDefault ? 'is-open' : '' ?>"
                                 id="<?= htmlspecialchars($faqId) ?>"
                                 data-cat="<?= htmlspecialchars($catKey) ?>"
                                 data-search="<?= htmlspecialchars($searchHaystack) ?>">
                                <button type="button"
                                        class="faq-question-btn"
                                        aria-expanded="<?= $isOpenDefault ? 'true' : 'false' ?>"
                                        onclick="toggleFaqCard(this)">
                                    <span><?= htmlspecialchars($faq['question'] ?? '') ?></span>
                                    <i class="fa fa-chevron-down faq-chevron"></i>
                                </button>
                                <div class="faq-answer-body">
                                    <p class="mb-0"><?= nl2br(htmlspecialchars($faq['answer'] ?? '')) ?></p>

                                    <div class="faq-related-links">
                                        <div>
                                            <?php if (!empty($faq['links']) && is_array($faq['links'])) { ?>
                                                <?php foreach ($faq['links'] as $lnk) {
                                                    $isExt = !empty($lnk['external']);
                                                ?>
                                                    <a href="<?= htmlspecialchars($lnk['url'] ?? '#') ?>"
                                                       <?= $isExt ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                                                       class="btn btn-sm btn-outline-primary font-weight-bold mr-2 mb-1"
                                                       style="border-radius: 20px; font-size: 0.82rem;">
                                                        <i class="fa <?= $isExt ? 'fa-external-link' : 'fa-arrow-circle-right' ?> mr-1"></i>
                                                        <?= htmlspecialchars($lnk['label'] ?? 'ดูรายละเอียด') ?>
                                                    </a>
                                                <?php } ?>
                                            <?php } ?>
                                        </div>

                                        <button type="button"
                                                class="btn-copy-anchor"
                                                onclick="copyFaqAnchor('<?= htmlspecialchars($faqId, ENT_QUOTES) ?>', this)"
                                                title="คัดลอกลิงก์คำตอบข้อนี้เพื่อส่งต่อ">
                                            <i class="fa fa-link mr-1"></i> คัดลอกลิงก์ข้อนี้
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </section>
                <?php } ?>
            </div>

            <!-- Empty Search Result State -->
            <div id="faqNoResults" class="text-center bg-white border rounded-lg py-5 px-3 my-4" style="display: none;">
                <i class="fa fa-search fa-3x text-muted mb-3"></i>
                <h3 class="h5 font-weight-bold text-dark">ไม่พบคำถามที่ตรงกับคำค้นหา</h3>
                <p class="text-muted small mb-3">ลองใช้คำค้นสั้นๆ เช่น "ค่าเทอม", "ปวส", "กยศ" หรือกดดูคำถามทั้งหมด</p>
                <button type="button" class="btn btn-primary btn-sm font-weight-bold px-3" onclick="clearFaqSearch()">
                    แสดงคำถามทั้งหมด
                </button>
            </div>

            <!-- Still Have Questions CTA -->
            <section class="faq-contact-banner shadow-sm">
                <div class="row align-items-center">
                    <div class="col-lg-7 mb-3 mb-lg-0">
                        <h2 class="h4 font-weight-bold text-white mb-2">
                            <i class="fa fa-comments-o text-warning mr-2"></i>ยังมีข้อสงสัยเพิ่มเติม หรืออยากปรึกษาเคสเทียบโอนรายบุคคล?
                        </h2>
                        <p class="text-white-50 mb-0" style="font-size: 0.96rem;">
                            สามารถโทรพูดคุยกับอาจารย์และเจ้าหน้าที่สาขาโดยตรงที่ห้อง IT201 อาคาร 75 ปีฯ หรือส่งใบเกรดมาให้ช่วยประเมินเบื้องต้นทางเพจ Facebook ได้เลยครับ
                        </p>
                    </div>
                    <div class="col-lg-5 text-lg-right">
                        <a href="tel:029091432,14" class="btn btn-light text-primary font-weight-bold px-3 py-2 mr-2 mb-2">
                            <i class="fa fa-phone mr-1"></i> โทร 02-909-1432 ต่อ 14
                        </a>
                        <a href="https://www.facebook.com/computersciencevru" target="_blank" rel="noopener noreferrer" class="btn btn-primary font-weight-bold px-3 py-2 mb-2" style="background-color: #1877f2; border-color: #1877f2;">
                            <i class="fa fa-facebook-official mr-1"></i> ทักแชตเพจสาขา
                        </a>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <?php include("layouts/footer-content.php"); ?>
    <?php include("layouts/scripts.php"); ?>

    <!-- Structured Data: FAQPage Schema for Google & AI Search -->
    <script type="application/ld+json">
<?= $faqSchemaJson ?>
    </script>

    <script>
        var activeFaqCategory = 'all';

        function toggleFaqCard(btn) {
            var card = btn.closest('.faq-card');
            var isOpen = card.classList.toggle('is-open');
            btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        }

        function filterFaqs() {
            var input = document.getElementById('faqSearchInput');
            var clearBtn = document.getElementById('faqClearBtn');
            var query = input.value.trim().toLowerCase();
            clearBtn.style.display = query.length > 0 ? 'inline-block' : 'none';

            var cards = document.querySelectorAll('.faq-card');
            var totalVisible = 0;

            cards.forEach(function(card) {
                var catMatch = (activeFaqCategory === 'all' || card.getAttribute('data-cat') === activeFaqCategory);
                var searchStr = card.getAttribute('data-search') || '';
                var textMatch = (query === '' || searchStr.indexOf(query) !== -1);

                if (catMatch && textMatch) {
                    card.style.display = '';
                    totalVisible++;
                    if (query.length > 0) {
                        card.classList.add('is-open');
                    }
                } else {
                    card.style.display = 'none';
                }
            });

            // ซ่อนหัวข้อหมวดหมู่ที่ไม่มีรายการแสดงอยู่เลย
            document.querySelectorAll('.faq-section-group').forEach(function(group) {
                var visibleInGroup = group.querySelectorAll('.faq-card:not([style*="display: none"])').length;
                group.style.display = visibleInGroup > 0 ? '' : 'none';
            });

            document.getElementById('faqNoResults').style.display = (totalVisible === 0) ? 'block' : 'none';
        }

        function setQuickSearch(keyword) {
            var input = document.getElementById('faqSearchInput');
            input.value = keyword;
            activeFaqCategory = 'all';
            document.querySelectorAll('.faq-cat-pill').forEach(function(p) {
                p.classList.toggle('active', p.getAttribute('data-cat') === 'all');
            });
            filterFaqs();
        }

        function clearFaqSearch() {
            document.getElementById('faqSearchInput').value = '';
            activeFaqCategory = 'all';
            document.querySelectorAll('.faq-cat-pill').forEach(function(p) {
                p.classList.toggle('active', p.getAttribute('data-cat') === 'all');
            });
            filterFaqs();
        }

        function toggleAllFaqs() {
            var btn = document.getElementById('toggleAllBtn');
            var expand = btn.getAttribute('data-expanded') !== 'true';
            document.querySelectorAll('.faq-card').forEach(function(card) {
                if (card.style.display !== 'none') {
                    card.classList.toggle('is-open', expand);
                    var qBtn = card.querySelector('.faq-question-btn');
                    if (qBtn) qBtn.setAttribute('aria-expanded', expand ? 'true' : 'false');
                }
            });
            btn.setAttribute('data-expanded', expand ? 'true' : 'false');
            btn.innerHTML = expand
                ? '<i class="fa fa-angle-double-up mr-1"></i> ย่อคำตอบทั้งหมด'
                : '<i class="fa fa-angle-double-down mr-1"></i> กางคำตอบทั้งหมด';
        }

        function copyFaqAnchor(faqId, btnEl) {
            var url = window.location.origin + window.location.pathname + '#' + faqId;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url);
            } else {
                var temp = document.createElement('input');
                document.body.appendChild(temp);
                temp.value = url;
                temp.select();
                document.execCommand('copy');
                document.body.removeChild(temp);
            }
            var origHtml = btnEl.innerHTML;
            btnEl.innerHTML = '<i class="fa fa-check text-success mr-1"></i> คัดลอกลิงก์แล้ว!';
            setTimeout(function() {
                btnEl.innerHTML = origHtml;
            }, 2000);
        }

        function openHashTarget() {
            var hash = window.location.hash ? window.location.hash.substring(1) : '';
            if (!hash) return;
            var targetCard = document.getElementById(decodeURIComponent(hash));
            if (targetCard && targetCard.classList.contains('faq-card')) {
                targetCard.classList.add('is-open', 'highlight-target');
                var qBtn = targetCard.querySelector('.faq-question-btn');
                if (qBtn) qBtn.setAttribute('aria-expanded', 'true');
                setTimeout(function() {
                    var y = targetCard.getBoundingClientRect().top + window.pageYOffset - 110;
                    window.scrollTo({ top: y, behavior: 'smooth' });
                }, 120);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('faqSearchInput').addEventListener('input', filterFaqs);

            document.querySelectorAll('.faq-cat-pill').forEach(function(pill) {
                pill.addEventListener('click', function() {
                    document.querySelectorAll('.faq-cat-pill').forEach(function(p) { p.classList.remove('active'); });
                    this.classList.add('active');
                    activeFaqCategory = this.getAttribute('data-cat');
                    filterFaqs();
                });
            });

            openHashTarget();
            window.addEventListener('hashchange', openHashTarget);
        });
    </script>
</body>

</html>
