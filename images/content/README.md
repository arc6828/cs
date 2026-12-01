# คลังรูปภาพสำหรับบทความและสาระน่ารู้ (`images/content/`)

โฟลเดอร์นี้สำหรับจัดเก็บรูปภาพของหมวดบทความ (`content/`) โดยเฉพาะ แยกออกจากรูปภาพส่วนกลางของเว็บไซต์ (เช่น โลโก้, แบนเนอร์หน้าแรก, รูปอาจารย์ หรือรูปห้องปฏิบัติการ)

---

## 📁 โครงสร้างโฟลเดอร์ย่อย

```text
images/content/
├── thumbnails/   # เก็บภาพหน้าปกหลัก (Featured Image / Thumbnail) ของแต่ละบทความ
└── inline/       # เก็บภาพประกอบเนื้อหาด้านในบทความ (ตั้งชื่อขึ้นต้นด้วย slug เช่น {slug}-01.webp)
```

---

## 🎯 กฎเหล็กด้านการใช้รูปภาพหน้าปก (Thumbnail Uniqueness Rules)

1. **ห้ามใช้รูปซ้ำเด็ดขาด (1 บทความ = 1 Thumbnail เฉพาะตัว):**
   - ทุกโพสต์ที่สร้างใหม่ต้องมีรูป Thumbnail ของตัวเองโดยเฉพาะ
   - **ห้าม** นำรูปแบนเนอร์กลางของเว็บ (เช่น `images/banner_computer_science.png`, `images/logo5.png`, หรือโปสเตอร์รับสมัครเดิมใน `images/tcas/`) มาใช้เป็น Thumbnail บทความซ้ำซ้อนกัน
2. **การตั้งชื่อไฟล์ตาม Slug (1:1 Naming Convention):**
   - ตั้งชื่อไฟล์ภาพหน้าปกใน `images/content/thumbnails/` ให้ตรงกับ `slug` ของบทความเสมอ เช่น:
     - บทความ `content/ai-programming-tools-guide.php` $\rightarrow$ `images/content/thumbnails/ai-programming-tools-guide.png` (หรือ `.webp` / `.jpg`)
   - การตั้งชื่อแบบ 1:1 กับ `slug` ช่วยตรวจสอบได้ทันทีว่าบทความไหนยังไม่มีภาพปกเฉพาะของตัวเอง
3. **ขนาดและสัดส่วนมาตรฐาน:**
   - **อัตราส่วนภาพ:** `16:9` หรือ `1.91:1` (ขนาดแนะนำ `1200 x 630 px` หรือ `1280 x 720 px`) เพื่อรองรับทั้งการ์ดบทความหน้าเว็บและการแชร์ลง Facebook / LINE (OpenGraph)
   - **ฟอร์แมตที่แนะนำ:** `.webp`, `.png`, หรือ `.jpg` (ขนาดไฟล์ควรไม่เกิน 300–500 KB เพื่อความเร็วในการโหลด)
4. **การระบุ Path ใน `json/articles.json` และไฟล์ Draft:**
   - ให้ระบุเป็น Relative Path จาก Root ของโปรเจกต์ เช่น:
     ```json
     "image_url": "images/content/thumbnails/ai-programming-tools-guide.png"
     ```
   - ฟังก์ชัน `resolve_article_image()` และ `resolve_article_og_image()` ใน `content/components/article-helper.php` จะแปลง Path ให้ถูกต้องอัตโนมัติทั้งในหน้าแรก (`index.php`), หน้ารวมบทความ (`content/index.php`), หน้าอ่านบทความ (`content/{slug}.php`) และแท็ก `<meta property="og:image">`
