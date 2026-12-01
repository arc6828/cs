# แผนพัฒนาคอนเทนต์และปฏิทินบทความ (Content Development Roadmap & Editorial Matrix)
**หลักสูตรวิทยาการคอมพิวเตอร์ คณะวิทยาศาสตร์และเทคโนโลยี**  
**มหาวิทยาลัยราชภัฏวไลยอลงกรณ์ ในพระบรมราชูปถัมภ์**  
*ปรับปรุงล่าสุด: พฤศจิกายน 2569 | สถานะ: กำลังดำเนินการ (Active)*

---

## 📌 1. ภาพรวมกลยุทธ์คอนเทนต์ (Content Strategy Overview)

บทความบนเว็บไซต์ `cs.vru.ac.th` ไม่ได้ทำหน้าที่เพียงแค่ให้ความรู้ทั่วไป แต่ถูกออกแบบตามหลัก **Content Marketing Funnel** เพื่อตอบสนอง 4 เป้าหมายหลัก:
1. **Brand Awareness & Authority:** สร้างภาพจำว่า CS-VRU เป็นหลักสูตรที่ทันสมัย เชี่ยวชาญด้าน AI, Software Engineering และ Cloud
2. **Student Recruitment (Direct Admission - รับตรงตลอดปี ไม่เข้า TCAS):** ตอบคำถามที่ผู้สมัครและผู้ปกครองสงสัย ชูจุดแข็งสมัครตรงผ่าน `ent.vru.ac.th` ไม่ต้องใช้คะแนน TGAT/TPAT, ค่าเทอมเหมาจ่าย, ทุน กยศ., การเทียบโอน ปวส., และโอกาสการมีงานทำ
3. **Curriculum Showcase:** อธิบายความแตกต่างของหลักสูตรภาคปกติ (จันทร์-ศุกร์) และภาคพิเศษ (เสาร์-อาทิตย์) ให้ชัดเจน
4. **Community & Culture Engagement:** เชื่อมโยงภูมิปัญญาท้องถิ่นสามโคก จังหวัดปทุมธานี ตามพันธกิจมหาวิทยาลัยเพื่อการพัฒนาท้องถิ่น

---

## 📋 2. ตารางคอนเทนต์ที่พัฒนาเสร็จแล้ว (Published Content Inventory)

บทความชุดปัจจุบันที่ผ่านการ Refactoring เป็นสถาปัตยกรรม **Component Injection**, ตัดอ้างอิงภายนอก, ปรับปรุงรูปภาพซ้ำซ้อน และพร้อมใช้งาน 100%:

| # | ชื่อบทความ | ไฟล์ปลายทาง | หมวดหมู่ | กลุ่มเป้าหมายหลัก | วัตถุประสงค์เชิงกลยุทธ์ (Strategic Goal / KPI) | ลิงก์บทความ | สถานะ |
| :-: | :--- | :--- | :--- | :--- | :--- | :-: | :-: |
| 1 | **โอกาสและความก้าวหน้าในสายงานวิทยาการคอมพิวเตอร์** | `content/career-opportunities-computer-science.php` | แนะแนวอาชีพ / Tech Career | นักเรียน ม.6, ปวช., ผู้ปกครอง | อิงตาม มคอ. 2 (พ.ศ. 2570) นำเสนอ 6 สายอาชีพเป้าหมายหลัก พร้อมตาราง Skill Mapping, MOU สมาคมโปรแกรมเมอร์ไทย และแนวทางเตรียมตัว | [เปิดดู](content/career-opportunities-computer-science.php) | <span style="color:green;">✅ เผยแพร่แล้ว</span> |
| 2 | **คู่มือการเทียบโอนรายวิชานักศึกษาใหม่** | `content/course-credit-transfer-guide.php` | เทียบโอนหน่วยกิต | ผู้จบ ปวส., ป.ตรี ใบที่ 2, นักศึกษาย้ายสถาบัน | อธิบายเกณฑ์เทียบโอน 127 หน่วยกิต ชี้ชัดว่าใช้วุฒิ ปวส. ลดเวลาเรียนเหลือ 2.5 - 3.5 ปีได้อย่างไร ดึงดูดกลุ่มผู้เรียนสายอาชีพ | [เปิดดู](content/course-credit-transfer-guide.php) | <span style="color:green;">✅ เผยแพร่แล้ว</span> |
| 3 | **หลักสูตรวิทยาการคอมพิวเตอร์ ภาคจันทร์-ศุกร์ กับ เสาร์-อาทิตย์ ต่างกันอย่างไร?** | `content/weekday-vs-weekend-computer-science-comparison.php` | เปรียบเทียบภาคเรียน | คนทำงานประจำ, ผู้สนใจเรียนต่อ ป.ตรี | เปรียบเทียบโครงสร้างเวลาเรียนและค่าเล่าเรียนแบบเหมาจ่าย 12,000 บาท/เทอม เพื่อช่วยตัดสินใจเลือกภาคที่ตรงกับวิถีชีวิต | [เปิดดู](content/weekday-vs-weekend-computer-science-comparison.php) | <span style="color:green;">✅ เผยแพร่แล้ว</span> |
| 4 | **โครงการสัมฤทธิบัตรปริญญาตรี (Credit Bank / Pre-Degree)** | `content/pre-degree-credit-bank-project.php` | Pre-Degree / สัมฤทธิบัตร | นักเรียน ม.ปลาย, บุคคลทั่วไป, ผู้ต้องการ Upskill | ประชาสัมพันธ์การเรียนสะสมหน่วยกิตล่วงหน้าวิชาละ 1,500 บาท สะสมได้ 5 ปี เพื่อเทียบโอนเข้าปริญญาตรีในอนาคต | [เปิดดู](content/pre-degree-credit-bank-project.php) | <span style="color:green;">✅ เผยแพร่แล้ว</span> |
| 5 | **กยศ. กองทุนเงินให้กู้ยืมเพื่อการศึกษา มรภ.วไลยอลงกรณ์** | `content/student-loan-fund-student-guide.php` | ทุนการศึกษา & กยศ. | นักศึกษาใหม่, ผู้ปกครอง | ลดความกังวลเรื่องภาระค่าใช้จ่ายในการเรียน แนะนำขั้นตอนยื่นกู้ค่าเทอมและค่าครองชีพผ่านแอปพลิเคชัน กยศ. Connect และระบบ DSL | [เปิดดู](content/student-loan-fund-student-guide.php) | <span style="color:green;">✅ เผยแพร่แล้ว</span> |
| 6 | **ประเพณีการละเล่นแข่งจุดลูกหนูของชาวมอญ เมืองสามโคก** | `content/mon-culture-tradition-luknu-racing.php` | วัฒนธรรมชุมชน & ท้องถิ่น | ชุมชนท้องถิ่น, นักเรียน, บุคคลทั่วไป | ถ่ายทอดมรดกทางวัฒนธรรมและภูมิปัญญาพื้นบ้านมอญสามโคก จ.ปทุมธานี ตอกย้ำบทบาทสถาบันการศึกษาเพื่อการพัฒนาท้องถิ่น | [เปิดดู](content/mon-culture-tradition-luknu-racing.php) | <span style="color:green;">✅ เผยแพร่แล้ว</span> |
| 7 | **เรียนวิทยาการคอมพิวเตอร์ยุคใหม่ ใช้ AI ตัวไหนช่วยเขียนโค้ดได้บ้าง?** | `content/ai-programming-tools-guide.php` | EdTech & AI | นักเรียน ม.ปลาย, นักศึกษาปี 1 | แนะนำเครื่องมือ AI ช่วยเรียนเขียนโปรแกรม (Copilot, Cursor, Gemini, ChatGPT) และวิธีฝึกคิดตรรกะไม่ให้ตกม้าตายตอนสอบปฏิบัติ ([ต้นฉบับ Draft](content/drafts/published/01-ai-programming-tools-guide.md)) | [เปิดดู](content/ai-programming-tools-guide.php) | <span style="color:green;">✅ เผยแพร่แล้ว</span> |
| 8 | **พาทัวร์ 10 ห้องแล็บคอมพิวเตอร์ อาคาร 75 ปี วไลยอลงกรณ์ ไม่มีโน้ตบุ๊กส่วนตัวเรียนได้ไหม?** | `content/computer-science-labs-facilities.php` | Facilities & Environment | ผู้สมัครใหม่, ผู้ปกครอง | พาทัวร์ 10 ห้องปฏิบัติการ ชั้น 3–8 (`IT304`–`IT803`) เรียน 1 คนต่อ 1 เครื่อง ปลดล็อกความกังวลเรื่องค่าอุปกรณ์ ([ต้นฉบับ Draft](content/drafts/published/02-computer-science-labs-facilities.md)) | [เปิดดู](content/computer-science-labs-facilities.php) | <span style="color:green;">✅ เผยแพร่แล้ว</span> |
| 9 | **ปรับลดหน่วยกิตแต่เข้มข้นขึ้น เจาะลึก 3 สายวิชาเลือก วิทยาการคอมพิวเตอร์ (หลักสูตร 2570)** | `content/computer-science-curriculum-tracks.php` | Curriculum Specialization | นักศึกษาปัจจุบัน, ผู้สนใจเรียนต่อ | อธิบายโครงสร้าง 124 หน่วยกิต (วิชาเฉพาะ 94 นก.) และแนะแนว 3 เส้นทางวิชาเลือกตามอาชีพเป้าหมาย ([ต้นฉบับ Draft](content/drafts/published/03-computer-science-curriculum-tracks.md)) | [เปิดดู](content/computer-science-curriculum-tracks.php) | <span style="color:green;">✅ เผยแพร่แล้ว</span> |
| 10 | **สมัครเรียนวิทยาการคอมพิวเตอร์ มรภ.วไลยอลงกรณ์ รับตรงตลอดปี ไม่ต้องใช้คะแนน TCAS** | `content/direct-admission-computer-science-guide.php` | Direct Admission | นักเรียน ม.6, กศน., ปวช., ปวส. | ชูจุดแข็งหลักสูตรรับตรงตลอดปี ไม่เข้า TCAS ไม่ใช้คะแนน TGAT/TPAT สมัครออนไลน์ง่ายๆ ใน 5 ขั้นตอน ([ต้นฉบับ Draft](content/drafts/published/04-direct-admission-no-tcas-guide.md)) | [เปิดดู](content/direct-admission-computer-science-guide.php) | <span style="color:green;">✅ เผยแพร่แล้ว</span> |

---

## 🗺️ 3. ตารางแผนพัฒนาคอนเทนต์ในอนาคต (Upcoming Content Pipeline & Backlog)

แผนการจัดทำบทความลำดับถัดไปใน Backlog:

| # | หัวข้อบทความที่วางแผน | Target Slug | หมวดหมู่ | กลุ่มเป้าหมาย | โครงเรื่องและประเด็นสำคัญ (Key Outline) | ไฟล์ร่าง (.md) | สถานะ | ผู้รับผิดชอบ / แหล่งข้อมูล |
| :-: | :--- | :--- | :--- | :--- | :--- | :-: | :-: | :--- |
| **01** | **สัมภาษณ์รุ่นพี่ศิษย์เก่า: จากเด็กราชภัฏสู่ Software Engineer บริษัทเทคชั้นนำ** | `alumni-success-story-tech-career` | Alumni Success | นักศึกษาปัจจุบัน, ผู้ลังเลเลือกเรียน | • เส้นทางการฝึกฝนทักษะนอกห้องเรียน<br>• ประสบการณ์สัมภาษณ์งานจริงกับบริษัทเอกชน<br>• ข้อคิดและคำแนะนำสำหรับรุ่นน้อง | *(รอสร้าง)* | ⚪️ **ไอเดียใน Backlog** | สมาคมศิษย์เก่า CS-VRU |
| **02** | **สหกิจศึกษา CS-VRU: ฝึกงานจริง ได้เบี้ยเลี้ยง พร้อมโอกาสรับเข้าทำงานทันที** | `coop-internship-corporate-partners` | Internship & Career | นักศึกษาชั้นปี 3-4, บริษัทคู่สัญญา | • รายชื่อบริษัทพันธมิตร (Tech Firms, ธนาคาร, รัฐวิสาหกิจ)<br>• ตัวอย่างผลงานโครงงานสหกิจศึกษา<br>• สถิติบัณฑิตได้งานทำทันทีก่อนจบการศึกษา | *(รอสร้าง)* | ⚪️ **ไอเดียใน Backlog** | อ.ผู้ประสานงานสหกิจศึกษา |
| **03** | **เรียนคอมพิวเตอร์ ป.ตรี วไลยอลงกรณ์ ไม่เก่งคณิตศาสตร์จะรอดไหม?** | `studying-computer-science-math-skills` | Student Mindset | นักเรียนสายศิลป์คำนวณ / กศน. | • ปลดล็อกความกลัวเรื่องคณิตศาสตร์ในคอมพิวเตอร์<br>• มีค่ายปรับพื้นฐาน (Pre-College Camp) ช่วยปูทักษะ<br>• เน้นคิดเป็นระบบ (Computational Thinking) | *(รอสร้าง)* | ⚪️ **ไอเดียใน Backlog** | ทีมคณาจารย์ผู้สอนวิชา Discrete Math |
| **04** | **โครงการ Upskill/Reskill ระยะสั้นสำหรับคนทำงานและบุคคลทั่วไป** | `lifelong-learning-short-courses` | Non-degree & Training | คนทำงาน, ผู้ประกอบการท้องถิ่น | • หลักสูตร Python for Data Analytics<br>• การประยุกต์ใช้ Generative AI ในธุรกิจ SME<br>• สะสมเป็น Micro-credentials ได้ | *(รอสร้าง)* | ⚪️ **ไอเดียใน Backlog** | ศูนย์บริการวิชาการคณะวิทยาศาสตร์ฯ |

---

## 🗓️ 4. ปฏิทินคอนเทนต์ตามช่วงเวลาการรับสมัครตรง (Direct Admission Content Calendar)

เนื่องจากหลักสูตรวิทยาการคอมพิวเตอร์เปิดรับสมัครตรงผ่านระบบของมหาวิทยาลัยตลอดปีโดยไม่เข้าร่วมระบบ TCAS การวางตารางปล่อยคอนเทนต์จึงเน้นสอดคล้องกับช่วงเวลาการตัดสินใจของผู้เรียนในแต่ละไตรมาส:

```mermaid
flowchart TD
    Phase1["ไตรมาสที่ 3 (ส.ค. - ต.ค.)<br><b>ช่วงเริ่มต้นหาที่เรียนของนักเรียน ม.6 / ปวช.</b>"] --> Content1["• สมัครรับตรงตลอดปี ไม่ต้องใช้คะแนน TCAS<br>• พาทัวร์ 10 ห้องแล็บคอมพิวเตอร์ CS-VRU<br>• 6 สายอาชีพเป้าหมายตาม มคอ. 2"]
    Phase2["ไตรมาสที่ 4 (พ.ย. - ม.ค.)<br><b>ช่วงรับสมัครโควตาโรงเรียน, ปวส. เทียบโอน & ภาคพิเศษ</b>"] --> Content2["• คู่มือเทียบโอน ปวส. ลดเวลาเรียน<br>• เปรียบเทียบภาคปกติ vs เสาร์-อาทิตย์<br>• คู่มือขอทุน กยศ. ค่าเทอม & ค่าครองชีพ"]
    Phase3["ไตรมาสที่ 1 (ก.พ. - เม.ย.)<br><b>ช่วงโค้งสุดท้ายหาที่เรียน & คนทำงานเรียนต่อ</b>"] --> Content3["• เจาะลึก 3 สายความเชี่ยวชาญวิชาเลือก<br>• สัมภาษณ์รุ่นพี่ศิษย์เก่าในบริษัทเทค<br>• โครงการสัมฤทธิบัตร Pre-Degree สะสมหน่วยกิต"]
    Phase4["ไตรมาสที่ 2 (พ.ค. - ก.ค.)<br><b>ช่วงเตรียมตัวก่อนเปิดภาคเรียน & ค่าย Coding Camp</b>"] --> Content4["• ใช้ AI ตัวไหนช่วยเรียนเขียนโปรแกรม<br>• ไม่เก่งเลขจะเรียนคอมพิวเตอร์รอดไหม<br>• สหกิจศึกษาและฝึกงานบริษัทเทคโนโลยี"]
```

---

## 🛠️ 5. เช็กลิสต์มาตรฐานการผลิตบทความ (Article Production Checklist)

ทุกบทความใหม่ที่จะนำขึ้นสู่ระบบ `content/*.php` ต้องผ่านเกณฑ์ประเมินด้านคุณภาพและสถาปัตยกรรมดังนี้:

### ด้านโครงสร้างเทคนิค (Architecture Checklist)
- [ ] **Standalone Document:** ไฟล์มีโครงสร้าง `<!DOCTYPE html>`, `<html>`, `<head>`, `<body>`, `</html>` ครบถ้วน (ห้ามฉีกหัว-ฉีกท้าย)
- [ ] **Component Injection:** เรียกใช้คอมโพเนนต์ส่วนกลางใน `content/components/` ครบถ้วน:
  - `article-styles.php`
  - `article-subbar.php`
  - `article-header.php`
  - `article-footer.php`
  - `article-related.php`
  - `article-scripts.php`
- [ ] **Relative Links:** ลิงก์ภายในทุกจุดระบุส่วนขยาย `.php` ชัดเจน และใช้ Relative Path เช่น `../admission.php`
- [ ] **PHP Syntax Check:** ผ่านการทดสอบ Linting ด้วยคำสั่ง `php -l content/ชื่อไฟล์.php` โดยไม่มี Syntax Error หรือ Warning

### ด้านเนื้อหาและรูปภาพ (Content & SEO Checklist)
- [ ] **Unique Thumbnail (ห้ามใช้รูปซ้ำ):** ทุกโพสต์ใหม่ต้องสร้างภาพหน้าปกเฉพาะตัว เก็บไว้ที่ `images/content/thumbnails/{slug}.jpg` (หรือ `.webp` สัดส่วน 16:9 / 1200x630px) ห้ามนำภาพแบนเนอร์กลางหรือภาพของบทความอื่นมาใช้ซ้ำ และ**ต้องไม่มี**แท็ก `<figure>` ภาพซ้ำที่บรรทัดแรกของเนื้อหา
- [ ] **Semantic Headings:** ใช้หัวข้อระดับ `<h2>` สำหรับประเด็นหลัก และ `<h3>` สำหรับประเด็นย่อย (ห้ามข้ามระดับ) เพื่อให้ระบบสารบัญอัตโนมัติ (TOC) สแกนหัวข้อได้ถูกต้อง
- [ ] **No External Boilerplate:** ปราศจากข้อความอ้างอิงของแพลตฟอร์มภายนอก (เช่น Medium / Blogger) และไม่มี Tracking Pixel
- [ ] **Institutional Branding:** แสดงชื่อสถาบันผู้สร้างเป็น *"หลักสูตรวิทยาการคอมพิวเตอร์ มรภ.วไลยอลงกรณ์"*
- [ ] **Conversion CTA:** มีกล่องแนะนำหลักสูตรหรือปุ่มนำทาง (CTA) สู่หน้า `admission.php` หรือ `structure.php` ท้ายบทความ
- [ ] **Archive Draft:** หลังสร้างไฟล์ `content/{slug}.php` เสร็จแล้ว ให้ย้ายไฟล์ `.md` ไปเก็บใน `content/drafts/published/` (และหลังจากนั้นให้ถือว่าไฟล์ `.php` คือต้นฉบับหลักเพียงจุดเดียว)

---

## 📊 6. เครื่องมือบริหารจัดการและถอดบทเรียน (Management Tools)

* **คู่มือสไตล์การเขียน (Human-First & Storytelling Style Guide):** [`content/drafts/WRITING-STYLE-GUIDE.md`](content/drafts/WRITING-STYLE-GUIDE.md) รวบรวมกฎป้องกัน "กลิ่น AI" และโครงสร้างการเล่าเรื่องกระชับเข้าใจง่าย
* **คลังรูปภาพเฉพาะของหมวดบทความ:** [`images/content/`](images/content/) แยกโฟลเดอร์ย่อย `thumbnails/` (ตั้งชื่อไฟล์ตรงตาม `{slug}`) และ `inline/` (ภาพประกอบในเนื้อหา) พร้อมคู่มือ [`images/content/README.md`](images/content/README.md)
* **โฟลเดอร์ร่างบทความ (Markdown Drafts):** [`content/drafts/`](content/drafts/) เก็บร่างที่กำลังเขียน และย้ายร่างที่ออนไลน์แล้วเข้า [`content/drafts/published/`](content/drafts/published/) พร้อมไฟล์ `.htaccess` ป้องกันการเข้าถึงจากภายนอก
* **หน้ารวมบทความสำหรับผู้ใช้งานทั่วไป:** [`content/index.php`](content/index.php) พร้อมระบบค้นหาแบบ Real-time และตัวกรองหมวดหมู่
* **ฐานข้อมูลกลาง:** [`json/articles.json`](json/articles.json) จัดเก็บข้อมูลบทความแบบ Flat-file Database รองรับ Git Version Control
