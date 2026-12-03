<?php
/**
 * Interactive Technology Stack & 4-Year Learning Progression
 * อ้างอิงตามหลักสูตรวิทยาศาสตรบัณฑิต สาขาวิชาวิทยาการคอมพิวเตอร์ (หลักสูตรปรับปรุง พ.ศ. 2570 - 124 หน่วยกิต)
 * เวอร์ชันเดิมสำรองไว้ที่: archive/layouts/technology-stack-old.php และ images/technology-stack-old.jpg
 */

$techCategories = [
    [
        'id'       => 'frontend-ux',
        'title'    => '1. Web Frontend & UX/UI Design',
        'subtitle' => 'พัฒนาส่วนติดต่อผู้ใช้ เว็บสมัยใหม่ และการออกแบบประสบการณ์ผู้ใช้',
        'courses'  => '65SCS201, 65SCS205',
        'accent'   => '#2563eb',
        'bg_soft'  => '#eff6ff',
        'icon'     => 'fa-desktop',
        'items'    => [
            ['name' => 'HTML5',        'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/html5/html5-original.svg'],
            ['name' => 'CSS3',         'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/css3/css3-original.svg'],
            ['name' => 'JavaScript',   'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/javascript/javascript-original.svg'],
            ['name' => 'TypeScript',   'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/typescript/typescript-original.svg'],
            ['name' => 'React',        'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/react/react-original.svg'],
            ['name' => 'Next.js',      'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/nextjs/nextjs-original.svg'],
            ['name' => 'Tailwind CSS', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/tailwindcss/tailwindcss-original.svg'],
            ['name' => 'Bootstrap',    'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/bootstrap/bootstrap-original.svg'],
            ['name' => 'Figma (UX/UI)','logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/figma/figma-original.svg'],
        ],
    ],
    [
        'id'       => 'backend-core',
        'title'    => '2. Backend & Programming Core',
        'subtitle' => 'ภาษาโปรแกรมหลัก โครงสร้างข้อมูล OOP และระบบหลังบ้านระดับองค์กร',
        'courses'  => '65SCS105, 65SCS106, 65SCS206, 65SCS212',
        'accent'   => '#059669',
        'bg_soft'  => '#ecfdf5',
        'icon'     => 'fa-server',
        'items'    => [
            ['name' => 'Python',       'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/python/python-original.svg'],
            ['name' => 'Java',         'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/java/java-original.svg'],
            ['name' => 'PHP',          'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/php/php-original.svg'],
            ['name' => 'C / C++',      'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/cplusplus/cplusplus-original.svg'],
            ['name' => 'Node.js',      'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/nodejs/nodejs-original.svg'],
            ['name' => 'Laravel',      'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/laravel/laravel-original.svg'],
            ['name' => 'Django / FastAPI', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/fastapi/fastapi-original.svg'],
            ['name' => 'Spring Boot',  'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/spring/spring-original.svg'],
        ],
    ],
    [
        'id'       => 'database',
        'title'    => '3. Database Systems (SQL, NoSQL & Graph)',
        'subtitle' => 'การออกแบบฐานข้อมูลเชิงสัมพันธ์ ฐานข้อมูลไร้โครงสร้าง และฐานข้อมูลกราฟ',
        'courses'  => '65SCS202, 65SCS304, 65SCS306',
        'accent'   => '#0284c7',
        'bg_soft'  => '#f0f9ff',
        'icon'     => 'fa-database',
        'items'    => [
            ['name' => 'PostgreSQL',   'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/postgresql/postgresql-original.svg'],
            ['name' => 'MySQL / MariaDB', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/mysql/mysql-original.svg'],
            ['name' => 'SQL Server',   'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/microsoftsqlserver/microsoftsqlserver-original.svg'],
            ['name' => 'MongoDB',      'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/mongodb/mongodb-original.svg'],
            ['name' => 'Redis',        'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/redis/redis-original.svg'],
            ['name' => 'Firebase',     'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/firebase/firebase-original.svg'],
            ['name' => 'Neo4j (Graph DB)', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/neo4j/neo4j-original.svg'],
        ],
    ],
    [
        'id'       => 'ai-data',
        'title'    => '4. AI, Machine Learning & Data Science',
        'subtitle' => 'ปัญญาประดิษฐ์ การเรียนรู้เชิงลึก โมเดลภาษา (GenAI) และการวิเคราะห์ข้อมูล',
        'courses'  => '65SCS210, 65SCS211, 65SCS305, 65SCS315, 65SCS316',
        'accent'   => '#7c3aed',
        'bg_soft'  => '#f5f3ff',
        'icon'     => 'fa-cogs',
        'items'    => [
            ['name' => 'PyTorch',      'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/pytorch/pytorch-original.svg'],
            ['name' => 'TensorFlow',   'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/tensorflow/tensorflow-original.svg'],
            ['name' => 'Scikit-learn', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/scikitlearn/scikitlearn-original.svg'],
            ['name' => 'Pandas / NumPy', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/pandas/pandas-original.svg'],
            ['name' => 'Jupyter / Colab', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/jupyter/jupyter-original.svg'],
            ['name' => 'GenAI & LLMs', 'fa'   => 'fa-magic'],
            ['name' => 'Data Viz / BI','fa'   => 'fa-bar-chart'],
            ['name' => 'AI Coding Tools', 'fa' => 'fa-terminal'],
        ],
    ],
    [
        'id'       => 'mobile-iot',
        'title'    => '5. Mobile Application & IoT',
        'subtitle' => 'พัฒนาแอปพลิเคชันข้ามแพลตฟอร์มบนมือถือและระบบอินเทอร์เน็ตในทุกสิ่ง',
        'courses'  => '65SCS208, 65SCS309',
        'accent'   => '#d97706',
        'bg_soft'  => '#fffbeb',
        'icon'     => 'fa-mobile',
        'items'    => [
            ['name' => 'Flutter',      'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/flutter/flutter-original.svg'],
            ['name' => 'React Native', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/react/react-original.svg'],
            ['name' => 'Kotlin (Android)', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/kotlin/kotlin-original.svg'],
            ['name' => 'Swift (iOS)',  'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/swift/swift-original.svg'],
            ['name' => 'Arduino',      'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/arduino/arduino-original.svg'],
            ['name' => 'Raspberry Pi', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/raspberrypi/raspberrypi-original.svg'],
            ['name' => 'ESP32 & Sensors', 'fa' => 'fa-microchip'],
        ],
    ],
    [
        'id'       => 'cloud-sec-qa',
        'title'    => '6. Cloud, Cybersecurity, DevOps & QA',
        'subtitle' => 'คลาวด์เซิร์ฟเวอร์ ความมั่นคงปลอดภัยไซเบอร์ เครือข่าย และการทดสอบซอฟต์แวร์',
        'courses'  => '65SCS207, 65SCS209, 65SCS303, 65SCS317',
        'accent'   => '#dc2626',
        'bg_soft'  => '#fef2f2',
        'icon'     => 'fa-shield',
        'items'    => [
            ['name' => 'Git & GitHub', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/github/github-original.svg'],
            ['name' => 'Docker',       'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/docker/docker-original.svg'],
            ['name' => 'Kubernetes',   'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/kubernetes/kubernetes-original.svg'],
            ['name' => 'Linux (Ubuntu)', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/linux/linux-original.svg'],
            ['name' => 'Google Cloud', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/googlecloud/googlecloud-original.svg'],
            ['name' => 'AWS / Azure',  'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/azure/azure-original.svg'],
            ['name' => 'Postman (API QA)', 'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/postman/postman-original.svg'],
            ['name' => 'Playwright / QA',  'logo' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/playwright/playwright-original.svg'],
            ['name' => 'Cybersecurity', 'fa'  => 'fa-lock'],
        ],
    ],
];
?>
<style>
    .tech-stack-section {
        background: linear-gradient(180deg, #f8fafc 0%, #eef2f6 100%);
        border-top: 1px solid #e2e8f0;
    }
    .tech-filter-pill {
        border-radius: 30px;
        padding: 6px 15px;
        font-size: 0.85rem;
        font-weight: 600;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        margin: 0 4px 8px 0;
        cursor: pointer;
        transition: all 0.18s ease;
    }
    .tech-filter-pill:hover {
        border-color: #2563eb;
        color: #2563eb;
    }
    .tech-filter-pill.active {
        background: #1e3a8a;
        border-color: #1e3a8a;
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(30, 58, 138, 0.22);
    }
    .tech-bento-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 1.35rem;
        height: 100%;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .tech-bento-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
    }
    .tech-cat-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .tech-badge-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 0.85rem;
    }
    .tech-item-chip {
        display: inline-flex;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 6px 11px;
        font-size: 0.83rem;
        font-weight: 600;
        color: #1e293b;
        transition: all 0.15s ease;
    }
    .tech-item-chip:hover {
        background: #ffffff;
        border-color: #94a3b8;
        transform: translateY(-1px);
    }
    .tech-item-chip img {
        width: 18px;
        height: 18px;
        object-fit: contain;
        margin-right: 7px;
    }
    .year-roadmap-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
    }
    .year-badge-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        font-weight: 800;
        font-size: 0.9rem;
        color: #ffffff;
        background: #2563eb;
    }
</style>

<section class="container-fluid py-5 tech-stack-section" id="technology-stack">
    <div class="container">

        <!-- Section Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
            <div>
                <span class="badge badge-primary px-3 py-1 font-weight-bold text-uppercase mb-2" style="border-radius: 20px;">
                    Curriculum Tech Stack 2570
                </span>
                <h2 class="h3 font-weight-bold text-dark mb-1">
                    <i class="fa fa-rocket text-primary mr-2"></i>เทคโนโลยีและเครื่องมือที่คุณจะได้ลงมือทำจริง
                </h2>
                <p class="text-muted mb-0">
                    อัปเดตตามหลักสูตรปรับปรุง พ.ศ. 2570 (124 หน่วยกิต) ครอบคลุมทั้ง Web, Mobile, Database, AI, Cloud และ Cybersecurity
                </p>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="images/technology-stack.jpg" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary btn-sm font-weight-bold">
                    <i class="fa fa-picture-o mr-1"></i> เปิดภาพโปสเตอร์สรุป Tech Stack (HD)
                </a>
            </div>
        </div>

        <!-- Interactive Category Filter Pills -->
        <div class="mb-4" id="techStackFilterBar">
            <button type="button" class="tech-filter-pill active" data-tech-filter="all">ทั้งหมด (6 หมวด)</button>
            <?php foreach ($techCategories as $cat) { ?>
                <button type="button" class="tech-filter-pill" data-tech-filter="<?= htmlspecialchars($cat['id']) ?>">
                    <?= htmlspecialchars(preg_replace('/^\d+\.\s*/', '', $cat['title'])) ?>
                </button>
            <?php } ?>
        </div>

        <!-- 6-Domain Bento Grid -->
        <div class="row" id="techBentoGrid">
            <?php foreach ($techCategories as $cat) { ?>
                <div class="col-md-6 col-lg-4 mb-4 tech-bento-col" data-tech-cat="<?= htmlspecialchars($cat['id']) ?>">
                    <div class="tech-bento-card" style="border-top: 4px solid <?= htmlspecialchars($cat['accent']) ?>;">
                        <div class="d-flex align-items-start mb-2">
                            <div class="tech-cat-icon mr-3" style="background: <?= htmlspecialchars($cat['bg_soft']) ?>; color: <?= htmlspecialchars($cat['accent']) ?>;">
                                <i class="fa <?= htmlspecialchars($cat['icon']) ?>"></i>
                            </div>
                            <div>
                                <h3 class="h6 font-weight-bold text-dark mb-1"><?= htmlspecialchars($cat['title']) ?></h3>
                                <div class="text-muted" style="font-size: 0.8rem; line-height: 1.45;">
                                    <?= htmlspecialchars($cat['subtitle']) ?>
                                </div>
                            </div>
                        </div>

                        <div class="tech-badge-grid">
                            <?php foreach ($cat['items'] as $item) { ?>
                                <span class="tech-item-chip">
                                    <?php if (!empty($item['logo'])) { ?>
                                        <img src="<?= htmlspecialchars($item['logo']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" loading="lazy" onerror="this.style.display='none'">
                                    <?php } elseif (!empty($item['fa'])) { ?>
                                        <i class="fa <?= htmlspecialchars($item['fa']) ?> mr-2" style="color: <?= htmlspecialchars($cat['accent']) ?>;"></i>
                                    <?php } ?>
                                    <?= htmlspecialchars($item['name']) ?>
                                </span>
                            <?php } ?>
                        </div>

                        <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center small text-muted">
                            <span><i class="fa fa-book mr-1"></i> รายวิชาที่รองรับ:</span>
                            <code class="text-dark font-weight-bold" style="font-size: 0.76rem;"><?= htmlspecialchars($cat['courses']) ?></code>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        <!-- 4-Year Study Progression Table (Aligned with TQF 2 / 2570) -->
        <div class="year-roadmap-card mt-3">
            <div class="p-3 p-md-4 bg-white border-bottom d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <h3 class="h5 font-weight-bold text-dark mb-1">
                        <i class="fa fa-Layer-group text-primary mr-1"></i> แผนพัฒนาทักษะรายชั้นปี (ชั้นปีที่ 1 – ชั้นปีที่ 4)
                    </h3>
                    <p class="text-muted small mb-0">ลำดับการเรียนรู้จากพื้นฐานตรรกะ สู่การสร้างซอฟต์แวร์จริงและออกสหกิจศึกษาเต็มเวลา</p>
                </div>
                <a href="structure.php" class="btn btn-primary btn-sm font-weight-bold mt-2 mt-md-0">
                    <i class="fa fa-sitemap mr-1"></i> ดูโครงสร้างหลักสูตร 124 หน่วยกิตฉบับเต็ม
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center" style="width: 90px;">ชั้นปี</th>
                            <th style="width: 48%;">ทักษะปฏิบัติการและเครื่องมือที่ได้ลงมือทำ (Hands-on Practice)</th>
                            <th>รากฐานทฤษฎีและการคิดเชิงระบบ (Core Concepts)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center align-middle"><span class="year-badge-num">1</span></td>
                            <td>
                                <strong>ปูรากฐานโค้ดดิ้ง เว็บ และฐานข้อมูล:</strong> ฝึกเขียนโปรแกรมพื้นฐานด้วย Python / C (<code>65SCS105</code>), สร้างเว็บไซต์แบบ Responsive ด้วย HTML5, CSS3, JavaScript (<code>65SCS201</code>), ออกแบบและคิวรีฐานข้อมูล SQL (<code>65SCS202</code>) และเริ่มใช้ Git
                            </td>
                            <td class="text-secondary">
                                ตัวแบบเชิงคณิตศาสตร์และคณิตศาสตร์ดิสครีต (<code>65SCS101–102</code>), ขั้นตอนวิธีและโครงสร้างข้อมูล (<code>65SCS106</code>), สถาปัตยกรรมและระบบปฏิบัติการ (<code>65SCS107</code>), การวิเคราะห์และออกแบบระบบ (<code>65SCS203</code>)
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center align-middle"><span class="year-badge-num" style="background: #059669;">2</span></td>
                            <td>
                                <strong>ยกระดับสู่ระบบองค์กร, UX/UI และไซเบอร์:</strong> การเขียนโปรแกรมเชิงวัตถุ Java / OOP (<code>65SCS212</code>), พัฒนาเว็บแอปพลิเคชันระดับองค์กร Full-Stack (<code>65SCS206</code>), ออกแบบต้นแบบ UX/UI ด้วย Figma (<code>65SCS205</code>) และปฏิบัติการเครือข่าย & Cybersecurity (<code>65SCS207</code>, <code>65SCS209</code>)
                            </td>
                            <td class="text-secondary">
                                ความน่าจะเป็นและสถิติสำหรับงานวิจัยคอมพิวเตอร์ (<code>65SCS103–104</code>), การพัฒนาผลิตภัณฑ์ซอฟต์แวร์และธุรกิจดิจิทัล (<code>65SCS204</code>) และการคิดเชิงออกแบบ Design Thinking (<code>65VGE106</code>)
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center align-middle"><span class="year-badge-num" style="background: #7c3aed;">3</span></td>
                            <td>
                                <strong>เจาะลึก AI, IoT, Data และเริ่มโปรเจกต์จริง:</strong> สร้างโมเดล AI & Machine Learning (<code>65SCS210</code>), พัฒนาอุปกรณ์อัจฉริยะ IoT (<code>65SCS208</code>), ทำ Data Visualization (<code>65SCS211</code>), เลือกเรียนสายความเชี่ยวชาญ (Mobile / Deep Learning / Cloud / QA) และสร้างต้นแบบโครงงาน <code>Project 1</code> (<code>65SCS216</code>)
                            </td>
                            <td class="text-secondary">
                                ระเบียบวิธีวิจัยด้านวิทยาการคอมพิวเตอร์ (<code>65SCS214</code>), ทักษะการสื่อสารสำหรับนักวิทยาการคอมพิวเตอร์ (<code>65SCS213</code>) และการบริการวิชาการร่วมกับชุมชน (<code>65SCS215</code>)
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center align-middle"><span class="year-badge-num" style="background: #dc2626;">4</span></td>
                            <td>
                                <strong>สร้างนวัตกรรมสมบูรณ์และออกสหกิจเต็มเวลา:</strong> พัฒนาและทดสอบระบบโครงงานจบฉบับสมบูรณ์ <code>Project 2</code> (<code>65SCS217</code>), เรียนวิชาเลือกขั้นสูง (เช่น <code>Generative AI</code>, <code>Cloud</code>, <code>Software Testing</code>) และออกปฏิบัติงานจริงเต็มเวลาในบริษัท <strong>สหกิจศึกษา 640 ชม.</strong> (<code>65SCS402</code>) หรือฝึกงาน 450 ชม.
                            </td>
                            <td class="text-secondary">
                                การประกันคุณภาพซอฟต์แวร์ มาตรฐานจรรยาบรรณวิชาชีพ การเตรียมความพร้อมสู่อุตสาหกรรม และการสอบเก็บใบรับรองมาตรฐานสากล (Cloud / AI Certifications)
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var filterBar = document.getElementById('techStackFilterBar');
        if (!filterBar) return;
        var pills = filterBar.querySelectorAll('.tech-filter-pill');
        var cols = document.querySelectorAll('.tech-bento-col');

        pills.forEach(function(pill) {
            pill.addEventListener('click', function() {
                pills.forEach(function(p) { p.classList.remove('active'); });
                this.classList.add('active');
                var selected = this.getAttribute('data-tech-filter');
                cols.forEach(function(col) {
                    col.style.display = (selected === 'all' || col.getAttribute('data-tech-cat') === selected) ? '' : 'none';
                });
            });
        });
    });
</script>
