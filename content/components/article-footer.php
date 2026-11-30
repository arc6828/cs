<!-- Social Share Bar (Bottom) -->
<div class="social-share-bar py-3 border-top border-bottom my-4">
    <span class="text-muted font-weight-bold mr-2"><i class="fa fa-share-alt mr-1"></i> แชร์บทความนี้:</span>
    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($canonicalUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn-share btn-share-fb">
        <i class="fa fa-facebook"></i> Facebook
    </a>
    <a href="https://twitter.com/intent/tweet?url=<?= urlencode($canonicalUrl) ?>&text=<?= urlencode($title) ?>" target="_blank" rel="noopener noreferrer" class="btn-share btn-share-tw">
        <i class="fa fa-twitter"></i> X
    </a>
    <a href="https://line.me/R/msg/text/?<?= urlencode($title . ' ' . $canonicalUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn-share btn-share-line">
        <i class="fa fa-comment"></i> LINE
    </a>
    <button type="button" class="btn-share btn-share-copy" onclick="copyCurrentLink()">
        <i class="fa fa-link"></i> คัดลอกลิงก์
    </button>
</div>

<!-- Admission CTA Banner -->
<div class="admission-cta-banner">
    <h3>สนใจเรียนต่อ "วิทยาการคอมพิวเตอร์" วไลยอลงกรณ์</h3>
    <p>
        เปิดรับสมัครทั้ง <strong>ภาคปกติ (จันทร์-ศุกร์)</strong> และ <strong>ภาคพิเศษ (เสาร์-อาทิตย์ สำหรับคนทำงาน)</strong><br>
        รองรับการเทียบโอน ปวส., มีกองทุน กยศ., หลักสูตรทันสมัยมุ่งเน้น AI, Software Dev, Cloud และ Data Science
    </p>
    <div>
        <a href="<?= $root_path ?>admission.php" class="btn-cta-white">
            <i class="fa fa-graduation-cap mr-1"></i> ดูรายละเอียดรับสมัคร (admission.php)
        </a>
        <a href="<?= $root_path ?>structure.php" class="btn-cta-outline">
            <i class="fa fa-book mr-1"></i> ดูโครงสร้างหลักสูตร
        </a>
    </div>
</div>
