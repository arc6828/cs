<?php
/**
 * CS Publications JSON Backup Archive & Download Center
 * Computer Science, Valaya Alongkorn Rajabhat University (VRU)
 * Browse, inspect, compare, and download JSON backups of publications database
 */

$databasesDir = realpath(__DIR__ . '/databases');

/**
 * Strictly validate allowed publication JSON filenames (prevent path traversal)
 */
function resolveAllowedPublicationFile($filename, $databasesDir) {
    if (!$databasesDir || !is_string($filename)) {
        return false;
    }
    $cleanName = basename(trim($filename));
    // Allow only publications.json or publications-backup-*.json
    if (!preg_match('/^(publications\.json|publications-backup-[A-Za-z0-9_-]+\.json)$/', $cleanName)) {
        return false;
    }
    $fullPath = realpath($databasesDir . DIRECTORY_SEPARATOR . $cleanName);
    if (!$fullPath || !is_file($fullPath)) {
        return false;
    }
    // Ensure resolved file resides strictly inside databases/
    if (strpos($fullPath, $databasesDir . DIRECTORY_SEPARATOR) !== 0) {
        return false;
    }
    return $fullPath;
}

// -------------------------------------------------------------------------
// 1. Handle Direct JSON Download (?download=filename.json)
// -------------------------------------------------------------------------
if (isset($_GET['download'])) {
    $targetPath = resolveAllowedPublicationFile($_GET['download'], $databasesDir);
    if (!$targetPath) {
        http_response_code(404);
        header('Content-Type: text/plain; charset=utf-8');
        echo "ไม่พบไฟล์สำรองที่ระบุ หรือชื่อไฟล์ไม่ได้รับอนุญาต";
        exit;
    }

    $downloadName = basename($targetPath);
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $downloadName . '"');
    header('Content-Length: ' . filesize($targetPath));
    header('Cache-Control: no-cache, must-revalidate');
    header('X-Content-Type-Options: nosniff');
    readfile($targetPath);
    exit;
}

// -------------------------------------------------------------------------
// 2. Handle Inline JSON View / AJAX Preview (?view=filename.json)
// -------------------------------------------------------------------------
if (isset($_GET['view'])) {
    $targetPath = resolveAllowedPublicationFile($_GET['view'], $databasesDir);
    if (!$targetPath) {
        http_response_code(404);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'File not found or not allowed'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-cache, must-revalidate');
    header('X-Content-Type-Options: nosniff');
    readfile($targetPath);
    exit;
}

// -------------------------------------------------------------------------
// 3. Helper Functions for Metadata Inspection
// -------------------------------------------------------------------------
function formatBytesHuman($bytes) {
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2) . ' MB';
    }
    if ($bytes >= 1024) {
        return number_format($bytes / 1024, 1) . ' KB';
    }
    return $bytes . ' B';
}

function formatThaiTimestamp($timestamp) {
    $thaiMonths = ['', 'ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
    $d = (int)date('j', $timestamp);
    $m = $thaiMonths[(int)date('n', $timestamp)];
    $y = (int)date('Y', $timestamp) + 543;
    $t = date('H:i', $timestamp);
    return "{$d} {$m} {$y} ({$t} น.)";
}

function formatBackupDateTag($filename) {
    if (preg_match('/(\d{4})(\d{2})(\d{2})/', $filename, $m)) {
        $thaiMonths = ['', 'ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
        $yTh = (int)$m[1] + 543;
        $monthIdx = (int)$m[2];
        $d = (int)$m[3];
        if ($monthIdx >= 1 && $monthIdx <= 12) {
            return "{$d} {$thaiMonths[$monthIdx]} {$yTh}";
        }
    }
    return null;
}

function classifyBackupFile($filename) {
    if ($filename === 'publications.json') {
        return [
            'group' => 'live',
            'label' => 'ใช้งานปัจจุบัน (Live)',
            'badge_class' => 'badge-success',
            'description' => 'ฐานข้อมูลหลักที่หน้าเว็บกำลังใช้งานอยู่ ณ ปัจจุบัน'
        ];
    }
    if (stripos($filename, '-original-') !== false) {
        return [
            'group' => 'legacy',
            'label' => 'ต้นฉบับเดิม (Original)',
            'badge_class' => 'badge-secondary',
            'description' => 'ข้อมูลต้นฉบับดั้งเดิม (Legacy Schema v1) ก่อนปรับโครงสร้าง Flat-file'
        ];
    }
    if (stripos($filename, '-baseline') !== false) {
        return [
            'group' => 'baseline',
            'label' => 'Baseline Snapshot',
            'badge_class' => 'badge-info',
            'description' => 'จุดอ้างอิงมาตรฐาน (Baseline) สำหรับเปรียบเทียบหรือย้อนกลับก่อนอัปเดตใหญ่'
        ];
    }
    if (stripos($filename, '-edit-') !== false) {
        return [
            'group' => 'snapshot',
            'label' => 'Edit Snapshot',
            'badge_class' => 'badge-warning text-dark',
            'description' => 'ไฟล์สำรองระหว่างการปรับปรุงและทำความสะอาดข้อมูล'
        ];
    }
    return [
        'group' => 'auto',
        'label' => 'Auto-Backup',
        'badge_class' => 'badge-primary',
        'description' => 'ไฟล์สำรองประจำวันอัตโนมัติก่อนการแก้ไขฐานข้อมูล'
    ];
}

function inspectPublicationJson($filePath) {
    $filename = basename($filePath);
    $size = filesize($filePath);
    $mtime = filemtime($filePath);
    $raw = @file_get_contents($filePath);
    $hashFull = $raw !== false ? hash('sha256', $raw) : '';
    $hashShort = $hashFull ? substr($hashFull, 0, 8) : '-';

    $cleanRaw = $raw !== false ? preg_replace('/^\xEF\xBB\xBF/', '', $raw) : '';
    $data = json_decode($cleanRaw, true);
    $isValidJson = is_array($data);

    $count = 0;
    $journals = 0;
    $confs = 0;
    $verified = 0;
    $pending = 0;
    $years = [];
    $schemaVersion = 'unknown';

    if ($isValidJson) {
        $count = count($data);
        if ($count > 0 && is_array($data[0])) {
            $first = $data[0];
            if (isset($first['year_th']) || (isset($first['id']) && is_string($first['id']) && stripos($first['id'], 'PUB-') === 0)) {
                $schemaVersion = 'v2';
            } else {
                $schemaVersion = 'v1';
            }
        }

        foreach ($data as $row) {
            if (!is_array($row)) continue;
            $type = strtolower(trim($row['type'] ?? ''));
            if ($type === 'journal') {
                $journals++;
            } else {
                $confs++;
            }

            if ($schemaVersion === 'v2') {
                if (($row['status'] ?? 'verified') === 'pending_review') {
                    $pending++;
                } else {
                    $verified++;
                }
            }

            $yTh = 0;
            if (!empty($row['year_th'])) {
                $yTh = (int)$row['year_th'];
            } elseif (!empty($row['year_en'])) {
                $yTh = (int)$row['year_en'] + 543;
            } elseif (!empty($row['year'])) {
                $yVal = (int)$row['year'];
                $yTh = ($yVal > 2400) ? $yVal : ($yVal + 543);
            }
            if ($yTh > 2400) {
                $years[] = $yTh;
            }
        }
    }

    $yearRange = '-';
    if (!empty($years)) {
        $minY = min($years);
        $maxY = max($years);
        $yearRange = ($minY === $maxY) ? (string)$maxY : "{$minY} - {$maxY}";
    }

    $meta = classifyBackupFile($filename);
    preg_match('/(\d{8})/', $filename, $dateMatch);

    return [
        'filename'       => $filename,
        'size'           => $size,
        'size_human'     => formatBytesHuman($size),
        'mtime'          => $mtime,
        'mtime_thai'     => formatThaiTimestamp($mtime),
        'date_tag'       => formatBackupDateTag($filename),
        'sort_date'      => $dateMatch[1] ?? '00000000',
        'hash_full'      => $hashFull,
        'hash_short'     => $hashShort,
        'is_valid'       => $isValidJson,
        'count'          => $count,
        'journals'       => $journals,
        'confs'          => $confs,
        'verified'       => $verified,
        'pending'        => $pending,
        'year_range'     => $yearRange,
        'schema'         => $schemaVersion,
        'group'          => $meta['group'],
        'label'          => $meta['label'],
        'badge_class'    => $meta['badge_class'],
        'description'    => $meta['description'],
        'is_latest_prod' => false,
    ];
}

// -------------------------------------------------------------------------
// 4. Collect Live & Backup Files
// -------------------------------------------------------------------------
$liveFile = null;
$livePath = $databasesDir ? ($databasesDir . DIRECTORY_SEPARATOR . 'publications.json') : '';
if ($livePath && is_file($livePath)) {
    $liveFile = inspectPublicationJson($livePath);
}

$backupFiles = [];
$totalBackupBytes = 0;
if ($databasesDir) {
    $found = glob($databasesDir . DIRECTORY_SEPARATOR . 'publications-backup-*.json') ?: [];
    foreach ($found as $path) {
        $info = inspectPublicationJson($path);
        $backupFiles[] = $info;
        $totalBackupBytes += $info['size'];
    }

    // Sort backups: newest date tag first, then newest mtime, deprioritizing original/baseline within same date
    usort($backupFiles, function ($a, $b) {
        if ($a['sort_date'] !== $b['sort_date']) {
            return strcmp($b['sort_date'], $a['sort_date']);
        }
        $prioMap = ['auto' => 4, 'snapshot' => 3, 'baseline' => 2, 'legacy' => 1];
        $pA = $prioMap[$a['group']] ?? 0;
        $pB = $prioMap[$b['group']] ?? 0;
        if ($pA !== $pB) {
            return $pB <=> $pA;
        }
        return $b['mtime'] <=> $a['mtime'];
    });

    // Mark newest standard/auto backup as latest production backup
    foreach ($backupFiles as &$bf) {
        if ($bf['group'] === 'auto') {
            $bf['is_latest_prod'] = true;
            break;
        }
    }
    unset($bf);
}

$latestBackup = null;
foreach ($backupFiles as $bf) {
    if ($bf['is_latest_prod']) {
        $latestBackup = $bf;
        break;
    }
}
if (!$latestBackup && !empty($backupFiles)) {
    $latestBackup = $backupFiles[0];
}

$allVersions = [];
if ($liveFile) {
    $allVersions[] = $liveFile;
}
foreach ($backupFiles as $bf) {
    $allVersions[] = $bf;
}

// Meta & OpenGraph
$og_url = "https://cs.vru.ac.th/publication-backups.php";
$og_type = "website";
$og_title = "ดาวน์โหลดไฟล์สำรองฐานข้อมูลผลงานตีพิมพ์ (JSON Backups) | CS VRU";
$og_description = "คลังไฟล์สำรองข้อมูลผลงานตีพิมพ์และงานวิจัย (publications.json) เวอร์ชันต่างๆ สำหรับตรวจสอบ เปรียบเทียบ และดาวน์โหลด หลักสูตรวิทยาการคอมพิวเตอร์ มรภ.วไลยอลงกรณ์";
$og_image = "https://cs.vru.ac.th/images/banner_computer_science.png";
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
        .page-header-modern {
            border-left: 5px solid #581845;
            padding-left: 1.25rem;
        }
        .kpi-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 1.15rem 1.25rem;
            height: 100%;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
        }
        .kpi-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 0.35rem;
        }
        .kpi-value {
            font-size: 1.6rem;
            font-weight: 800;
            color: #1e293b;
            line-height: 1.2;
        }
        .kpi-sub {
            font-size: 0.8rem;
            color: #64748b;
            margin-top: 0.25rem;
        }
        .backup-toolbar {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 1rem 1.25rem;
            margin-bottom: 1.25rem;
        }
        .backup-table-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
        }
        .backup-table thead th {
            background-color: #f1f5f9;
            color: #334155;
            font-size: 0.82rem;
            font-weight: 700;
            border-bottom: 2px solid #cbd5e1;
            white-space: nowrap;
            vertical-align: middle;
        }
        .backup-table tbody td {
            vertical-align: middle;
            font-size: 0.9rem;
            border-top: 1px solid #eef2f7;
        }
        .row-live {
            background-color: #f0fdf4 !important;
        }
        .row-latest {
            background-color: #faf5ff !important;
        }
        .filename-code {
            font-family: Consolas, Monaco, 'Courier New', monospace;
            font-size: 0.88rem;
            font-weight: 700;
            color: #1e293b;
            word-break: break-all;
        }
        .hash-pill {
            font-family: Consolas, Monaco, 'Courier New', monospace;
            font-size: 0.75rem;
            background: #f1f5f9;
            color: #475569;
            padding: 2px 7px;
            border-radius: 4px;
            border: 1px solid #e2e8f0;
            display: inline-block;
        }
        .filter-pill {
            cursor: pointer;
            font-size: 0.82rem;
            font-weight: 600;
            padding: 0.35rem 0.8rem;
            border-radius: 20px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
            margin-right: 4px;
            margin-bottom: 4px;
            transition: all 0.15s ease;
        }
        .filter-pill:hover {
            border-color: #581845;
            color: #581845;
        }
        .filter-pill.active {
            background: #581845;
            border-color: #581845;
            color: #ffffff;
        }
        .json-code-box {
            background: #0f172a;
            color: #e2e8f0;
            font-family: Consolas, Monaco, 'Courier New', monospace;
            font-size: 0.82rem;
            line-height: 1.5;
            padding: 1rem;
            border-radius: 8px;
            max-height: 60vh;
            overflow: auto;
            white-space: pre-wrap;
            word-break: break-word;
        }
        .diff-section-title {
            font-size: 0.92rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        .diff-list-item {
            font-size: 0.86rem;
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
            margin-bottom: 0.4rem;
            border: 1px solid transparent;
        }
        .diff-added {
            background: #f0fdf4;
            border-color: #bbf7d0;
            color: #166534;
        }
        .diff-removed {
            background: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }
        .diff-changed {
            background: #fffbeb;
            border-color: #fde68a;
            color: #92400e;
        }
        .btn-purple {
            background-color: #581845;
            border-color: #581845;
            color: #ffffff !important;
        }
        .btn-purple:hover {
            background-color: #421134;
            border-color: #421134;
            color: #ffffff !important;
        }
    </style>
</head>

<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">
    <?php include("layouts/navbar.php"); ?>

    <div class="content">
        <div class="container py-4">

            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb bg-white border py-2 px-3 rounded shadow-sm">
                    <li class="breadcrumb-item"><a href="index.php"><i class="fa fa-home"></i> หน้าแรก</a></li>
                    <li class="breadcrumb-item"><a href="publication-new.php">ผลงานตีพิมพ์และงานวิจัย</a></li>
                    <li class="breadcrumb-item active" aria-current="page">คลังไฟล์สำรอง JSON (Backups)</li>
                </ol>
            </nav>

            <!-- Page Header -->
            <div class="page-header-modern mb-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between">
                    <div>
                        <h1 class="h2 font-weight-bold text-dark mb-1">
                            <i class="fa fa-database mr-2" style="color: #581845;"></i>คลังไฟล์สำรองผลงานตีพิมพ์ (Publications JSON Backups)
                        </h1>
                        <p class="text-secondary mb-0">
                            ตรวจสอบ เปรียบเทียบ และดาวน์โหลดไฟล์ฐานข้อมูล <code>databases/publications*.json</code> ทุกเวอร์ชัน
                        </p>
                    </div>
                    <div class="mt-3 mt-lg-0">
                        <a href="publication-new.php" class="btn btn-outline-primary btn-sm font-weight-bold mr-1">
                            <i class="fa fa-book mr-1"></i> รายการผลงานตีพิมพ์
                        </a>
                        <a href="publication-form.php" class="btn btn-purple btn-sm font-weight-bold mr-1 shadow-sm">
                            <i class="fa fa-plus-circle mr-1"></i> บันทึกผลงานใหม่
                        </a>
                        <a href="publication-dashboard.php" class="btn btn-outline-info btn-sm font-weight-bold">
                            <i class="fa fa-dashboard mr-1"></i> สถิติงานวิจัย
                        </a>
                    </div>
                </div>
            </div>

            <!-- Summary KPI Cards -->
            <div class="row mb-4">
                <div class="col-md-6 col-lg-3 mb-3 mb-lg-0">
                    <div class="kpi-card shadow-sm" style="border-top: 3px solid #16a34a;">
                        <div class="kpi-label"><i class="fa fa-check-circle text-success mr-1"></i> ฐานข้อมูลปัจจุบัน (Live)</div>
                        <div class="kpi-value text-success">
                            <?= $liveFile ? number_format($liveFile['count']) . ' เรื่อง' : 'ไม่พบไฟล์'; ?>
                        </div>
                        <div class="kpi-sub">
                            <?php if ($liveFile): ?>
                                ขนาด <?= htmlspecialchars($liveFile['size_human']); ?> • อัปเดต <?= htmlspecialchars($liveFile['mtime_thai']); ?>
                            <?php else: ?>
                                ยังไม่มีไฟล์ databases/publications.json
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 mb-3 mb-lg-0">
                    <div class="kpi-card shadow-sm" style="border-top: 3px solid #581845;">
                        <div class="kpi-label"><i class="fa fa-archive mr-1" style="color: #581845;"></i> ไฟล์สำรองทั้งหมด</div>
                        <div class="kpi-value" style="color: #581845;"><?= count($backupFiles); ?> เวอร์ชัน</div>
                        <div class="kpi-sub">
                            รวมทั้งหมด <?= count($allVersions); ?> ไฟล์ (รวม Live)
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 mb-3 mb-md-0">
                    <div class="kpi-card shadow-sm" style="border-top: 3px solid #2563eb;">
                        <div class="kpi-label"><i class="fa fa-history text-primary mr-1"></i> Backup ล่าสุด</div>
                        <div class="kpi-value text-primary" style="font-size: 1.25rem; padding-top: 0.2rem;">
                            <?= $latestBackup ? htmlspecialchars($latestBackup['date_tag'] ?: $latestBackup['filename']) : '-'; ?>
                        </div>
                        <div class="kpi-sub text-truncate" title="<?= $latestBackup ? htmlspecialchars($latestBackup['filename']) : ''; ?>">
                            <?= $latestBackup ? htmlspecialchars($latestBackup['filename']) . " ({$latestBackup['count']} เรื่อง)" : 'ยังไม่มีไฟล์สำรอง'; ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="kpi-card shadow-sm" style="border-top: 3px solid #d97706;">
                        <div class="kpi-label"><i class="fa fa-hdd-o text-warning mr-1"></i> พื้นที่จัดเก็บไฟล์สำรอง</div>
                        <div class="kpi-value text-dark"><?= formatBytesHuman($totalBackupBytes + ($liveFile['size'] ?? 0)); ?></div>
                        <div class="kpi-sub">
                            เฉพาะ Backup: <?= formatBytesHuman($totalBackupBytes); ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter & Search Toolbar -->
            <div class="backup-toolbar shadow-sm">
                <div class="row align-items-center">
                    <div class="col-lg-5 mb-2 mb-lg-0">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white"><i class="fa fa-search text-muted"></i></span>
                            </div>
                            <input type="text" id="backupSearch" class="form-control" placeholder="ค้นหาชื่อไฟล์, วันที่ (เช่น 20261125), หรือ SHA-256..." autocomplete="off">
                        </div>
                    </div>
                    <div class="col-lg-7 text-lg-right">
                        <span class="small font-weight-bold text-muted mr-2">ประเภทไฟล์:</span>
                        <button type="button" class="filter-pill active" data-group="all">ทั้งหมด (<?= count($allVersions); ?>)</button>
                        <button type="button" class="filter-pill" data-group="live">Live</button>
                        <button type="button" class="filter-pill" data-group="auto">Auto-Backup</button>
                        <button type="button" class="filter-pill" data-group="baseline">Baseline</button>
                        <button type="button" class="filter-pill" data-group="snapshot">Snapshot</button>
                        <button type="button" class="filter-pill" data-group="legacy">Original</button>
                    </div>
                </div>
            </div>

            <!-- Versions Table -->
            <div class="backup-table-card shadow-sm mb-4">
                <div class="table-responsive">
                    <table class="table backup-table mb-0" id="backupTable">
                        <thead>
                            <tr>
                                <th style="min-width: 260px;">เวอร์ชัน / ชื่อไฟล์ JSON</th>
                                <th class="text-center">จำนวนผลงาน</th>
                                <th class="text-center">ช่วงปี (พ.ศ.)</th>
                                <th class="text-center">Schema</th>
                                <th class="text-center">ขนาด / SHA-256</th>
                                <th>วันที่แก้ไขล่าสุด</th>
                                <th class="text-right" style="min-width: 230px;">จัดการ / ดาวน์โหลด</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($allVersions)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="fa fa-folder-open-o fa-2x mb-2 d-block"></i>
                                        ไม่พบไฟล์ฐานข้อมูลหรือไฟล์สำรองในโฟลเดอร์ <code>databases/</code>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($allVersions as $ver):
                                    $rowClass = '';
                                    if ($ver['group'] === 'live') {
                                        $rowClass = 'row-live';
                                    } elseif ($ver['is_latest_prod']) {
                                        $rowClass = 'row-latest';
                                    }

                                    // Diff indicator against Live
                                    $diffHtml = '';
                                    if ($liveFile && $ver['group'] !== 'live') {
                                        if ($ver['hash_full'] === $liveFile['hash_full']) {
                                            $diffHtml = '<span class="badge badge-light border text-success mt-1"><i class="fa fa-check"></i> เหมือนไฟล์ Live 100%</span>';
                                        } else {
                                            $delta = $ver['count'] - $liveFile['count'];
                                            if ($delta > 0) {
                                                $diffHtml = '<span class="badge badge-light border text-primary mt-1">+' . $delta . ' เรื่องเทียบ Live</span>';
                                            } elseif ($delta < 0) {
                                                $diffHtml = '<span class="badge badge-light border text-danger mt-1">' . $delta . ' เรื่องเทียบ Live</span>';
                                            } else {
                                                $diffHtml = '<span class="badge badge-light border text-warning mt-1">จำนวนเท่ากัน (เนื้อหาต่างกัน)</span>';
                                            }
                                        }
                                    }

                                    $searchKey = strtolower($ver['filename'] . ' ' . $ver['label'] . ' ' . ($ver['date_tag'] ?? '') . ' ' . $ver['hash_short'] . ' ' . $ver['schema']);
                                ?>
                                    <tr class="backup-row <?= $rowClass; ?>" data-group="<?= htmlspecialchars($ver['group']); ?>" data-search="<?= htmlspecialchars($searchKey); ?>">
                                        <td>
                                            <div class="mb-1">
                                                <span class="badge <?= $ver['badge_class']; ?> mr-1"><?= htmlspecialchars($ver['label']); ?></span>
                                                <?php if ($ver['is_latest_prod']): ?>
                                                    <span class="badge badge-pill text-white" style="background:#7c3aed;"><i class="fa fa-star mr-1"></i>สำรองล่าสุด</span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="filename-code">
                                                <i class="fa fa-file-code-o text-muted mr-1"></i><?= htmlspecialchars($ver['filename']); ?>
                                            </div>
                                            <div class="small text-muted mt-1"><?= htmlspecialchars($ver['description']); ?></div>
                                        </td>

                                        <td class="text-center">
                                            <?php if ($ver['is_valid']): ?>
                                                <div class="font-weight-bold text-dark" style="font-size: 1.05rem;">
                                                    <?= number_format($ver['count']); ?> <small class="font-weight-normal text-muted">เรื่อง</small>
                                                </div>
                                                <div class="small text-muted" title="วารสาร / ประชุมวิชาการ">
                                                    <span class="text-primary">วารสาร <?= $ver['journals']; ?></span> •
                                                    <span class="text-info">ประชุม <?= $ver['confs']; ?></span>
                                                </div>
                                                <?php if ($ver['schema'] === 'v2' && $ver['pending'] > 0): ?>
                                                    <div class="small text-warning font-weight-bold">รอตรวจ <?= $ver['pending']; ?></div>
                                                <?php endif; ?>
                                                <div><?= $diffHtml; ?></div>
                                            <?php else: ?>
                                                <span class="badge badge-danger">JSON ไม่สมบูรณ์</span>
                                            <?php endif; ?>
                                        </td>

                                        <td class="text-center font-weight-bold text-secondary">
                                            <?= htmlspecialchars($ver['year_range']); ?>
                                        </td>

                                        <td class="text-center">
                                            <?php if ($ver['schema'] === 'v2'): ?>
                                                <span class="badge badge-light border border-primary text-primary">v2 Flat-file</span>
                                            <?php elseif ($ver['schema'] === 'v1'): ?>
                                                <span class="badge badge-light border text-secondary">v1 Legacy</span>
                                            <?php else: ?>
                                                <span class="badge badge-light border text-muted">-</span>
                                            <?php endif; ?>
                                        </td>

                                        <td class="text-center">
                                            <div class="font-weight-bold text-dark"><?= htmlspecialchars($ver['size_human']); ?></div>
                                            <span class="hash-pill mt-1" title="SHA-256: <?= htmlspecialchars($ver['hash_full']); ?>">
                                                #<?= htmlspecialchars($ver['hash_short']); ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?php if ($ver['date_tag']): ?>
                                                <div class="font-weight-bold text-dark"><i class="fa fa-calendar-o text-muted mr-1"></i><?= htmlspecialchars($ver['date_tag']); ?></div>
                                            <?php endif; ?>
                                            <div class="small text-muted">แก้ไข: <?= htmlspecialchars($ver['mtime_thai']); ?></div>
                                        </td>

                                        <td class="text-right">
                                            <div class="btn-group btn-group-sm mb-1" role="group">
                                                <a href="publication-backups.php?download=<?= urlencode($ver['filename']); ?>"
                                                   class="btn <?= $ver['group'] === 'live' ? 'btn-success' : 'btn-purple'; ?> font-weight-bold"
                                                   title="ดาวน์โหลดไฟล์ <?= htmlspecialchars($ver['filename']); ?>">
                                                    <i class="fa fa-download mr-1"></i> ดาวน์โหลด
                                                </a>
                                                <button type="button"
                                                        class="btn btn-outline-secondary btn-preview-json"
                                                        data-file="<?= htmlspecialchars($ver['filename']); ?>"
                                                        title="ดูตัวอย่างข้อมูล JSON">
                                                    <i class="fa fa-eye"></i>
                                                </button>
                                                <?php if ($liveFile && $ver['group'] !== 'live' && $ver['is_valid']): ?>
                                                    <button type="button"
                                                            class="btn btn-outline-info btn-compare-live"
                                                            data-file="<?= htmlspecialchars($ver['filename']); ?>"
                                                            title="เปรียบเทียบกับฐานข้อมูลปัจจุบัน (Live)">
                                                        <i class="fa fa-exchange"></i>
                                                    </button>
                                                <?php endif; ?>
                                                <a href="publication-backups.php?view=<?= urlencode($ver['filename']); ?>"
                                                   target="_blank"
                                                   rel="noopener"
                                                   class="btn btn-outline-dark"
                                                   title="เปิดดู Raw JSON ในแท็บใหม่">
                                                    <i class="fa fa-external-link"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div id="emptyFilterState" class="text-center py-4 text-muted" style="display: none;">
                    <i class="fa fa-search mb-2"></i> ไม่พบไฟล์สำรองที่ตรงกับเงื่อนไขการค้นหา
                </div>
            </div>

            <!-- CLI Restore Info Box -->
            <div class="card border-0 shadow-sm mb-4" style="border-left: 4px solid #0ea5e9 !important;">
                <div class="card-body py-3">
                    <div class="d-flex align-items-start">
                        <div class="mr-3 text-info" style="font-size: 1.4rem;"><i class="fa fa-info-circle"></i></div>
                        <div>
                            <h2 class="h6 font-weight-bold text-dark mb-1">คำแนะนำการใช้งานไฟล์สำรองและการกู้คืน (Backup &amp; Restore)</h2>
                            <p class="small text-secondary mb-2">
                                ทุกครั้งที่มีการบันทึกหรือแก้ไขผลงานผ่านระบบ ระบบจะสร้างไฟล์สำรองรายวันอัตโนมัติในรูปแบบ <code>publications-backup-YYYYMMDD.json</code> ไว้ในโฟลเดอร์ <code>databases/</code>
                            </p>
                            <div class="small text-dark bg-light p-2 rounded border" style="font-family: Consolas, monospace;">
                                # กู้คืนจากไฟล์สำรองล่าสุดอัตโนมัติ<br>
                                php databases/restore_from_backup.php<br><br>
                                # หรือระบุไฟล์สำรองที่ต้องการเจาะจง<br>
                                php databases/build_publications.php publications-backup-20261125.json
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal: Preview JSON -->
    <div class="modal fade" id="jsonPreviewModal" tabindex="-1" role="dialog" aria-labelledby="jsonPreviewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-dark text-white py-3">
                    <div>
                        <h5 class="modal-title font-weight-bold mb-0" id="jsonPreviewModalLabel">
                            <i class="fa fa-file-code-o mr-2"></i><span id="previewFileName">publications.json</span>
                        </h5>
                        <small class="text-light" id="previewMetaInfo">กำลังโหลดข้อมูล...</small>
                    </div>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body bg-light">
                    <ul class="nav nav-pills mb-3" id="previewTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active font-weight-bold btn-sm" id="tab-list-link" data-toggle="pill" href="#pane-records" role="tab">
                                <i class="fa fa-table mr-1"></i> ตารางรายการ (Records)
                            </a>
                        </li>
                        <li class="nav-item ml-2">
                            <a class="nav-link font-weight-bold btn-sm" id="tab-raw-link" data-toggle="pill" href="#pane-raw" role="tab">
                                <i class="fa fa-code mr-1"></i> Raw JSON
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <!-- Tab 1: Searchable Records Table -->
                        <div class="tab-pane fade show active" id="pane-records" role="tabpanel">
                            <div class="input-group input-group-sm mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-white"><i class="fa fa-filter text-muted"></i></span>
                                </div>
                                <input type="text" id="previewRecordSearch" class="form-control" placeholder="กรองรายการในไฟล์นี้ตาม ID, ชื่อเรื่อง, ปี, หรือผู้แต่ง...">
                            </div>
                            <div class="table-responsive bg-white border rounded" style="max-height: 55vh; overflow-y: auto;">
                                <table class="table table-sm table-hover mb-0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th style="width: 90px;">ID</th>
                                            <th style="width: 75px;" class="text-center">ปี</th>
                                            <th style="width: 110px;">ประเภท</th>
                                            <th>ชื่อเรื่อง / ผู้แต่ง</th>
                                        </tr>
                                    </thead>
                                    <tbody id="previewRecordsBody">
                                        <tr><td colspan="4" class="text-center py-4 text-muted">กำลังโหลด...</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Tab 2: Pretty Raw JSON -->
                        <div class="tab-pane fade" id="pane-raw" role="tabpanel">
                            <div class="d-flex justify-content-end mb-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="btnCopyJson">
                                    <i class="fa fa-copy mr-1"></i> คัดลอก JSON ทั้งหมด
                                </button>
                            </div>
                            <pre class="json-code-box mb-0" id="previewRawJson">กำลังโหลด...</pre>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-white justify-content-between">
                    <a href="#" id="previewRawLink" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm">
                        <i class="fa fa-external-link mr-1"></i> เปิด Raw ในแท็บใหม่
                    </a>
                    <div>
                        <a href="#" id="previewDownloadBtn" class="btn btn-purple btn-sm font-weight-bold">
                            <i class="fa fa-download mr-1"></i> ดาวน์โหลดไฟล์นี้
                        </a>
                        <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">ปิด</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Compare Backup vs Live -->
    <div class="modal fade" id="compareModal" tabindex="-1" role="dialog" aria-labelledby="compareModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-info text-white py-3">
                    <div>
                        <h5 class="modal-title font-weight-bold mb-0" id="compareModalLabel">
                            <i class="fa fa-exchange mr-2"></i>เปรียบเทียบความแตกต่างกับฐานข้อมูลปัจจุบัน (Live)
                        </h5>
                        <small id="compareSubTitle">กำลังประมวลผล...</small>
                    </div>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="compareBody">
                    <div class="text-center py-4 text-muted">
                        <i class="fa fa-spinner fa-spin fa-2x mb-2"></i>
                        <div>กำลังโหลดและเปรียบเทียบข้อมูล...</div>
                    </div>
                </div>
                <div class="modal-footer bg-light justify-content-between">
                    <a href="#" id="compareDownloadBtn" class="btn btn-purple btn-sm font-weight-bold">
                        <i class="fa fa-download mr-1"></i> ดาวน์โหลดเวอร์ชันสำรองนี้
                    </a>
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">ปิด</button>
                </div>
            </div>
        </div>
    </div>

    <?php include("layouts/footer-content.php"); ?>
    <?php include("layouts/scripts.php"); ?>

    <script>
        (function() {
            const searchInput = document.getElementById('backupSearch');
            const filterPills = document.querySelectorAll('.filter-pill');
            const rows = document.querySelectorAll('.backup-row');
            const emptyState = document.getElementById('emptyFilterState');

            let activeGroup = 'all';
            let currentPreviewRecords = [];
            let currentRawText = '';

            function applyFilters() {
                const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
                let visible = 0;

                rows.forEach(function(row) {
                    const group = row.getAttribute('data-group') || '';
                    const searchKey = row.getAttribute('data-search') || '';
                    const matchGroup = (activeGroup === 'all' || group === activeGroup);
                    const matchQuery = (!q || searchKey.indexOf(q) !== -1);

                    if (matchGroup && matchQuery) {
                        row.style.display = '';
                        visible++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                if (emptyState) {
                    emptyState.style.display = (visible === 0 && rows.length > 0) ? 'block' : 'none';
                }
            }

            if (searchInput) {
                searchInput.addEventListener('input', applyFilters);
            }

            filterPills.forEach(function(pill) {
                pill.addEventListener('click', function() {
                    filterPills.forEach(p => p.classList.remove('active'));
                    pill.classList.add('active');
                    activeGroup = pill.getAttribute('data-group') || 'all';
                    applyFilters();
                });
            });

            function escapeHtml(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            function renderPreviewRecords(filterText) {
                const tbody = document.getElementById('previewRecordsBody');
                const q = (filterText || '').trim().toLowerCase();
                const matched = currentPreviewRecords.filter(function(item) {
                    if (!q) return true;
                    const authorsStr = Array.isArray(item.authors) ? item.authors.join(' ') : (item.authors || '');
                    const hay = [
                        item.id,
                        item.title,
                        item.year_th,
                        item.year_en,
                        item.year,
                        item.type,
                        item.tier,
                        authorsStr
                    ].join(' ').toLowerCase();
                    return hay.indexOf(q) !== -1;
                });

                if (matched.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-muted">ไม่พบรายการที่ตรงกับคำค้นหา</td></tr>';
                    return;
                }

                const html = matched.map(function(item) {
                    const idStr = escapeHtml(item.id ?? '-');
                    const yearVal = item.year_th || (item.year ? (Number(item.year) > 2400 ? item.year : Number(item.year) + 543) : '-');
                    const typeStr = escapeHtml(item.type || '-');
                    const tierBadge = item.tier ? `<span class="badge badge-info ml-1">${escapeHtml(item.tier)}</span>` : '';
                    const authors = Array.isArray(item.authors) ? item.authors.join(', ') : (item.authors || '');
                    return `
                        <tr>
                            <td class="font-weight-bold text-nowrap">${idStr}</td>
                            <td class="text-center">${escapeHtml(yearVal)}</td>
                            <td>
                                <span class="badge badge-light border">${typeStr}</span>
                                ${tierBadge}
                            </td>
                            <td>
                                <div class="font-weight-bold text-dark">${escapeHtml(item.title || '(ไม่มีชื่อเรื่อง)')}</div>
                                <div class="small text-muted">${escapeHtml(authors)}</div>
                            </td>
                        </tr>
                    `;
                }).join('');

                tbody.innerHTML = html;
            }

            // Preview JSON Button Handler
            document.querySelectorAll('.btn-preview-json').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const filename = btn.getAttribute('data-file');
                    document.getElementById('previewFileName').textContent = filename;
                    document.getElementById('previewMetaInfo').textContent = 'กำลังโหลดข้อมูล...';
                    document.getElementById('previewRawJson').textContent = 'กำลังโหลด...';
                    document.getElementById('previewRecordsBody').innerHTML = '<tr><td colspan="4" class="text-center py-4 text-muted"><i class="fa fa-spinner fa-spin mr-1"></i> กำลังโหลด...</td></tr>';
                    document.getElementById('previewRecordSearch').value = '';
                    document.getElementById('previewDownloadBtn').href = 'publication-backups.php?download=' + encodeURIComponent(filename);
                    document.getElementById('previewRawLink').href = 'publication-backups.php?view=' + encodeURIComponent(filename);

                    $('#tab-list-link').tab('show');
                    $('#jsonPreviewModal').modal('show');

                    fetch('publication-backups.php?view=' + encodeURIComponent(filename))
                        .then(res => {
                            if (!res.ok) throw new Error('HTTP ' + res.status);
                            return res.json();
                        })
                        .then(data => {
                            currentPreviewRecords = Array.isArray(data) ? data : [];
                            currentRawText = JSON.stringify(data, null, 2);
                            document.getElementById('previewMetaInfo').textContent = `จำนวนทั้งหมด ${currentPreviewRecords.length} รายการ`;
                            document.getElementById('previewRawJson').textContent = currentRawText;
                            renderPreviewRecords('');
                        })
                        .catch(err => {
                            document.getElementById('previewMetaInfo').textContent = 'เกิดข้อผิดพลาดในการโหลดไฟล์';
                            document.getElementById('previewRawJson').textContent = 'Error: ' + err.message;
                            document.getElementById('previewRecordsBody').innerHTML = '<tr><td colspan="4" class="text-center py-4 text-danger">ไม่สามารถโหลดข้อมูลได้</td></tr>';
                        });
                });
            });

            document.getElementById('previewRecordSearch').addEventListener('input', function(e) {
                renderPreviewRecords(e.target.value);
            });

            document.getElementById('btnCopyJson').addEventListener('click', function() {
                if (!currentRawText) return;
                const btn = this;
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(currentRawText).then(function() {
                        const old = btn.innerHTML;
                        btn.innerHTML = '<i class="fa fa-check text-success mr-1"></i> คัดลอกแล้ว';
                        setTimeout(() => btn.innerHTML = old, 2000);
                    });
                } else {
                    const ta = document.createElement('textarea');
                    ta.value = currentRawText;
                    document.body.appendChild(ta);
                    ta.select();
                    document.execCommand('copy');
                    document.body.removeChild(ta);
                    const old = btn.innerHTML;
                    btn.innerHTML = '<i class="fa fa-check text-success mr-1"></i> คัดลอกแล้ว';
                    setTimeout(() => btn.innerHTML = old, 2000);
                }
            });

            // Compare Backup vs Live Handler
            function normalizeKey(item) {
                if (item.id && String(item.id).toUpperCase().startsWith('PUB-')) {
                    return String(item.id).toUpperCase();
                }
                return 'TITLE:' + String(item.title || '').trim().toLowerCase();
            }

            document.querySelectorAll('.btn-compare-live').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const backupFile = btn.getAttribute('data-file');
                    document.getElementById('compareSubTitle').textContent = `เทียบระหว่าง ${backupFile} กับ publications.json (Live)`;
                    document.getElementById('compareDownloadBtn').href = 'publication-backups.php?download=' + encodeURIComponent(backupFile);
                    document.getElementById('compareBody').innerHTML = '<div class="text-center py-4 text-muted"><i class="fa fa-spinner fa-spin fa-2x mb-2"></i><div>กำลังโหลดและเปรียบเทียบข้อมูล...</div></div>';
                    $('#compareModal').modal('show');

                    Promise.all([
                        fetch('publication-backups.php?view=publications.json').then(r => r.json()),
                        fetch('publication-backups.php?view=' + encodeURIComponent(backupFile)).then(r => r.json())
                    ])
                    .then(([liveArr, backupArr]) => {
                        if (!Array.isArray(liveArr) || !Array.isArray(backupArr)) {
                            throw new Error('รูปแบบข้อมูล JSON ไม่ใช่อาร์เรย์');
                        }

                        const liveMap = new Map();
                        liveArr.forEach(item => liveMap.set(normalizeKey(item), item));

                        const backupMap = new Map();
                        backupArr.forEach(item => backupMap.set(normalizeKey(item), item));

                        const onlyInBackup = [];
                        const onlyInLive = [];
                        const modified = [];

                        backupMap.forEach((bItem, key) => {
                            if (!liveMap.has(key)) {
                                onlyInBackup.push(bItem);
                            } else {
                                const lItem = liveMap.get(key);
                                if (JSON.stringify(bItem) !== JSON.stringify(lItem)) {
                                    modified.push({ backup: bItem, live: lItem });
                                }
                            }
                        });

                        liveMap.forEach((lItem, key) => {
                            if (!backupMap.has(key)) {
                                onlyInLive.push(lItem);
                            }
                        });

                        let html = `
                            <div class="row text-center mb-3">
                                <div class="col-4">
                                    <div class="p-2 rounded border bg-light">
                                        <div class="small text-muted">มีเฉพาะใน Backup</div>
                                        <div class="h5 font-weight-bold text-danger mb-0">${onlyInBackup.length}</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-2 rounded border bg-light">
                                        <div class="small text-muted">เพิ่มใหม่ใน Live</div>
                                        <div class="h5 font-weight-bold text-success mb-0">${onlyInLive.length}</div>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-2 rounded border bg-light">
                                        <div class="small text-muted">ข้อมูลมีการแก้ไข</div>
                                        <div class="h5 font-weight-bold text-warning mb-0">${modified.length}</div>
                                    </div>
                                </div>
                            </div>
                        `;

                        if (onlyInBackup.length === 0 && onlyInLive.length === 0 && modified.length === 0) {
                            html += `<div class="alert alert-success text-center mb-0"><i class="fa fa-check-circle mr-1"></i> ข้อมูลในไฟล์สำรองนี้ตรงกับฐานข้อมูลปัจจุบัน (Live) ทุกประการ</div>`;
                        } else {
                            if (onlyInLive.length > 0) {
                                html += `<div class="diff-section-title text-success mt-3"><i class="fa fa-plus-circle mr-1"></i> รายการที่เพิ่มเข้ามาใน Live (${onlyInLive.length} เรื่อง)</div>`;
                                html += onlyInLive.slice(0, 30).map(item =>
                                    `<div class="diff-list-item diff-added"><strong>${escapeHtml(item.id || '-')}</strong>: ${escapeHtml(item.title || '')}</div>`
                                ).join('');
                                if (onlyInLive.length > 30) {
                                    html += `<div class="small text-muted mb-2">... และอีก ${onlyInLive.length - 30} รายการ</div>`;
                                }
                            }

                            if (onlyInBackup.length > 0) {
                                html += `<div class="diff-section-title text-danger mt-3"><i class="fa fa-minus-circle mr-1"></i> รายการที่มีใน Backup แต่ไม่มีใน Live (${onlyInBackup.length} เรื่อง)</div>`;
                                html += onlyInBackup.slice(0, 30).map(item =>
                                    `<div class="diff-list-item diff-removed"><strong>${escapeHtml(item.id || '-')}</strong>: ${escapeHtml(item.title || '')}</div>`
                                ).join('');
                                if (onlyInBackup.length > 30) {
                                    html += `<div class="small text-muted mb-2">... และอีก ${onlyInBackup.length - 30} รายการ</div>`;
                                }
                            }

                            if (modified.length > 0) {
                                html += `<div class="diff-section-title text-warning mt-3"><i class="fa fa-pencil mr-1"></i> รายการที่มีการเปลี่ยนแปลงรายละเอียด (${modified.length} เรื่อง)</div>`;
                                html += modified.slice(0, 30).map(pair =>
                                    `<div class="diff-list-item diff-changed"><strong>${escapeHtml(pair.live.id || '-')}</strong>: ${escapeHtml(pair.live.title || '')}</div>`
                                ).join('');
                                if (modified.length > 30) {
                                    html += `<div class="small text-muted mb-2">... และอีก ${modified.length - 30} รายการ</div>`;
                                }
                            }
                        }

                        document.getElementById('compareBody').innerHTML = html;
                    })
                    .catch(err => {
                        document.getElementById('compareBody').innerHTML = `<div class="alert alert-danger mb-0">ไม่สามารถเปรียบเทียบได้: ${escapeHtml(err.message)}</div>`;
                    });
                });
            });
        })();
    </script>
</body>

</html>
