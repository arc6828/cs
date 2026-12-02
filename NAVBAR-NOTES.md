# บันทึกการวิเคราะห์และแนวทางปรับปรุง Navbar (Desktop & Mobile)

วันที่บันทึก: 2026-12-03  
ไฟล์ที่เกี่ยวข้อง:
- `layouts/navbar.php`
- `layouts/meta.php`
- `layouts/main-js.php`
- `css/style.css`

---

## สรุปภาพรวม

Navbar ปัจจุบันเป็นการนำ Bootstrap 4 Dropdown มาผสมกับโครงสร้าง Template เดิม ทำให้เกิดความขัดแย้งทั้งในโหมด **Desktop** และ **Mobile/Tablet** รวมถึงการจัดลำดับความสำคัญของเมนูที่ยังซ่อนหน้าสำคัญไว้ลึกเกินไป

---

## 1. ประเด็นที่ต้องปรับปรุงในโหมด Mobile และ Tablet

1. **Dropdown ในเมนูมือถือไม่ทำงานตามโครงสร้าง Template เดิม**
   - `layouts/main-js.php` (บรรทัด 14–44) โคลนเมนู `.js-clone-nav` ไปใส่ `.site-mobile-menu-body` และค้นหา `.has-children` เพื่อสร้างปุ่มพับ/กาง (`arrow-collapse`) ให้ `> ul`
   - แต่ `layouts/navbar.php` (บรรทัด 40–83) ใช้โครงสร้าง Bootstrap (`<li class="nav-link dropdown">` + `<div class="dropdown-menu">`) จึงไม่เข้ากับสคริปต์และ CSS ของ `.site-mobile-menu`

2. **Breakpoint ไม่สอดคล้องกัน (ช่วงหน้าจอ 769px – 1199px)**
   - เมนู Desktop ซ่อนจนถึง `xl` (`d-none d-xl-block` ใน `layouts/navbar.php` บรรทัด 34) และแสดงปุ่มแฮมเบอร์เกอร์จนถึง `1199px` (`d-xl-none` บรรทัด 93)
   - แต่ `layouts/main-js.php` (บรรทัด 61–65) สั่งปิด `offcanvas-menu` ทันทีเมื่อ `w > 768` ทำให้บน Tablet/จอขนาดกลาง หากหน้าจอมีการ resize เมนูมือถือจะถูกปิดเอง
   - พบคลาส `d-l-block` ใน `layouts/navbar.php` (บรรทัด 93) ซึ่งเป็น typo (ไม่มีใน Bootstrap 4)

3. **การแสดงผลโลโก้และชื่อสาขาบนมือถือ**
   - รูปโลโก้ถูกซ่อนบนจอเล็กกว่า `lg` (`d-lg-block d-md-none d-sm-none d-none` ใน `layouts/navbar.php` บรรทัด 25) ทำให้บนมือถือไม่เห็นโลโก้
   - ชื่อสาขาใช้ `line-height: 0.3` และ `<small style="font-size: 0.35em;">` (`layouts/navbar.php` บรรทัด 26–28) เสี่ยงต่อการซ้อนทับของบรรทัดบนจอแคบ และตัวหนังสือเล็กเกินไป

4. **UX ของ Mobile Drawer**
   - ยังไม่มีฉากหลังมืด (Backdrop/Overlay) เมื่อเปิด Drawer ด้านข้าง

---

## 2. ประเด็นที่ต้องปรับปรุงในโหมด Desktop

1. **คลาส Bootstrap ซ้อนกันและการจัดแนว**
   - ใส่ `class="nav-link"` ซ้ำทั้งบน `<li>` และ `<a>` (`layouts/navbar.php` บรรทัด 37–89) ทำให้รับ padding ซ้อนกัน
   - `.site-navbar` ถูกกำหนด `text-align: center !important;` ใน `layouts/meta.php` (บรรทัด 106) ขัดแย้งกับ `<nav class="... text-right">` ใน `layouts/navbar.php` (บรรทัด 35)

2. **ซ่อนเมนู Desktop บนจอ `lg` (992px – 1199px)**
   - จอโน้ตบุ๊กขนาดเล็กหรือแท็บเล็ตแนวนอนถูกบังคับให้ใช้แฮมเบอร์เกอร์ ควรปรับระยะห่างและคอลัมน์ให้แสดงเมนูเต็มได้ตั้งแต่ `lg` ขึ้นไป

3. **Active State และสีธีมไม่เป็นเอกภาพ**
   - มีการเช็ก Active เฉพาะเมนู `"บทความ"` (`layouts/navbar.php` บรรทัด 84–85) หน้าอื่นๆ ไม่มีสถานะ Active
   - สีธีมปะปนกันระหว่าง `purple` (`layouts/meta.php` บรรทัด 137), `text-primary` (`layouts/navbar.php` บรรทัด 85) และ `#37cfa2` (`css/style.css` บรรทัด 343, 584)

4. **CSS Override ที่กระทบทั้งเว็บไซต์ใน `layouts/meta.php`**
   - บรรทัด 109–112 มี `.d-block { display: block !important; width: 50% !important; }` ซึ่งทับ utility class มาตรฐานของ Bootstrap ทำให้ทุก element ที่ใช้ `d-block` กว้างเพียง 50% ควรลบออกหรือเปลี่ยนไปใช้คลาสเฉพาะ

---

## 3. ข้อเสนอแนะด้านโครงสร้างเมนู (UX / Information Architecture)

- **ดึง "รับสมัครนักศึกษาใหม่" (`admission.php`) ออกมาเป็นปุ่ม CTA เด่น** ด้านขวาสุดของ Navbar แทนการซ่อนไว้ในเมนู `"นักศึกษา"`
- **ลดความยาวและความซ้ำซ้อนใน Dropdown:**
  - `"เกี่ยวกับหลักสูตร"` มี 9 รายการ ควรจัดกลุ่มหรือรวมหน้าที่ใกล้เคียงกัน (เช่น โครงสร้างหลักสูตร / รายละเอียดหลักสูตร)
  - `"อาจารย์และบุคลากร"` มีทั้ง `publication.php` และ `publication-new.php` คู่กัน ควรรวมให้เหลือลิงก์หลักเพียงอันเดียว
  - ลิงก์ `CHE QA 3D ONLINE SYSTEM` (`http://www.cheqa.mua.go.th/`) ควรตรวจสอบการเปลี่ยนเป็น `https://`
- **เพิ่มการเข้าถึงหน้า "กิจกรรม" (`activities.php`)** ใน Navbar เพื่อให้นักศึกษาและผู้เยี่ยมชมเข้าถึงภาพกิจกรรมของหลักสูตรได้สะดวกขึ้น
- **ปรับระบบเมนูให้เป็นมาตรฐานเดียวกัน** (เช่น ใช้ Bootstrap 4 `navbar-expand-lg` เต็มรูปแบบ หรือปรับโครงสร้างให้สอดคล้องกับ Mobile Drawer ทั้งระบบ) เพื่อให้ง่ายต่อการดูแลรักษาและไม่มีบั๊กข้ามอุปกรณ์
