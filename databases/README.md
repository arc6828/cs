# คู่มือและข้อกำหนดฐานข้อมูลผลงานตีพิมพ์ (Publications Database Documentation)

เอกสารนี้บันทึกข้อตกลง โครงสร้างข้อมูล และแนวทางปฏิบัติสำหรับการจัดเก็บและบริหารจัดการข้อมูลผลงานทางวิชาการและงานวิจัยของหลักสูตรวิทยาการคอมพิวเตอร์

---

## 📌 1. โครงสร้างรหัสประจำผลงาน (Publication ID Scheme)

* **รูปแบบที่ใช้ในปัจจุบัน:** **`PUB-NNN`** (Prefix `PUB-` ตามด้วยตัวเลข Running 3 หลัก)
  * ตัวอย่าง: `PUB-001`, `PUB-002`, ..., `PUB-093`
* **ทิศทางการรันเลข (Numbering Sequence):**
  * รันตามลำดับเวลาจาก **อดีตมาปัจจุบัน (เก่าสุด ➔ ใหม่สุด)**
  * ผลงานชิ้นแรกในอดีต (ปี 2018) เริ่มต้นที่ `PUB-001`
  * ผลงานล่าสุดปัจจุบัน (ปี 2026) อยู่ที่ `PUB-093`
  * **ผลงานใหม่ที่เพิ่มเข้ามาในอนาคต:** ให้รันเลขต่อท้ายเป็น `PUB-094`, `PUB-095`, `PUB-096` ไปเรื่อย ๆ

---

## ⚠️ 2. นโยบายเมื่อมีการลบข้อมูล (Deletion & Gap Policy)

* **ห้ามรันเลขใหม่เพื่อถมช่องว่าง (Immutable ID):**
  * รหัส ID มีสถานะเป็นตัวตนถาวร (Unique Identifier) 
  * หากมีการลบผลงานชิ้นใดออกไป (เช่น ลบ `PUB-050`) **ให้ปล่อยให้รหัสนั้นว่าง (Gap) ไปเลย ห้ามเลื่อนรหัสชิ้นอื่นมาแทนที่เด็ดขาด**
  * เพื่อป้องกันปัญหา Broken Links, การอ้างอิงผิดพลาด และความเสียหายต่อความสัมพันธ์ของข้อมูลกับอาจารย์ (`teacher_ids`)
* **การแสดงผลบนหน้าเว็บไซต์:**
  * หน้าเว็บใช้ตัวนับแถว (Display Row Index: 1, 2, 3...) แยกขาดจากรหัส `id`
  * ดังนั้น ต่อให้ ID มีการแหว่ง ลำดับที่แสดงบนตารางและหน้ารวมผลงานจะยังคงเรียงลำดับ 1, 2, 3 สวยงามตามปกติ 100%

---

## 🔮 3. แนวทางพิจารณาในอนาคต (Future Roadmap)

* หากในอนาคตปริมาณข้อมูลเพิ่มขึ้นมาก หรือต้องการให้รหัสสื่อปีที่เผยแพร่อย่างชัดเจน สามารถพิจารณาปรับใช้รูปแบบ:
  * **`PUB-YYYY-NN`** (เช่น `PUB-2026-01`, `PUB-2026-02`, `PUB-2027-01`)
  * ซึ่งจะรีเซ็ตนับ `01` ใหม่ในแต่ละปี ค้นหาและจัดการรายปีได้สะดวกรวดเร็ว

---

## 📚 4. มาตรฐานการกำหนดค่า Tier ของวารสาร (Journal Tier Standard)

ฟิลด์ `"tier"` ในข้อมูลบทความวารสาร (`"type": "journal"`) กำหนดมาตรฐานค่าไว้ดังนี้:
1. **`TCI 1`:** วารสารระดับชาติที่ผ่านการรับรองคุณภาพในฐานข้อมูล TCI กลุ่มที่ 1 (เช่น วารสารวิจัยและพัฒนา วไลยอลงกรณ์ฯ, วารสารบัณฑิตศึกษา มรภ.วไลยอลงกรณ์ฯ, วารสารวิทยาศาสตร์ฯ ม.มหาสารคาม)
2. **`TCI 2`:** วารสารระดับชาติที่ผ่านการรับรองคุณภาพในฐานข้อมูล TCI กลุ่มที่ 2 (เช่น วารสารวิทยาศาสตร์ฯ มรภ.อุดรธานี, วารสารวิจัยและนวัตกรรมทางศึกษา, วารสารพัฒนาการเรียนการสอน ม.รังสิต, Advance Science Journal)
3. **`เกณฑ์ กพอ.`:** วารสารวิชาการที่จัดทำตามเกณฑ์มาตรฐาน ก.พ.อ. (ผู้ทรงคุณวุฒิประเมิน 3 ท่านแบบ Double-blind) เช่น วารสารวิจัยและนวัตกรรมทางวิทยาศาสตร์และเทคโนโลยี (JRIST) ของคณะวิทยาศาสตร์ฯ วไลยอลงกรณ์ฯ
4. **`Scopus Q1` - `Scopus Q4`:** วารสารระดับนานาชาติที่จัดอยู่ในฐานข้อมูล Scopus / SCImago Journal Rank (เช่น Information MDPI ➔ Scopus Q2, ICIC Express Letters ➔ Scopus Q4)

---

## 📖 5. ฐานข้อมูลอ้างอิงวารสารหลัก (Master Journal Database: `journals.json`)

เพื่อป้องกันความผิดพลาดและลดความซ้ำซ้อนในการบันทึกข้อมูล ได้จัดทำฐานข้อมูลอ้างอิงวารสารไว้ที่:
* `databases/journals.json` (และ mirrored ที่ `json/journals.json`)

### โครงสร้างข้อมูลวารสาร (Journal Schema พร้อมประวัติการปรับฐาน):
```json
{
  "id": "JRN-002",
  "name_th": "วารสารวิจัยและพัฒนา วไลยอลงกรณ์ ในพระบรมราชูปถัมภ์ (สาขาวิทยาศาสตร์และเทคโนโลยี)",
  "name_en": "VRU Research and Development Journal Science and Technology",
  "abbr": "VRDJ-Sci",
  "category": "วารสารระดับชาติ",
  "tier": "TCI 1",
  "current_tier": "TCI 1",
  "tier_history": [
    {
      "round": "TCI รอบที่ 5 (พ.ศ. 2568 - 2572)",
      "tier": "TCI 1",
      "period": "2025 - 2029",
      "status": "active"
    },
    {
      "round": "TCI รอบที่ 4 (พ.ศ. 2563 - 2567)",
      "tier": "TCI 1",
      "period": "2020 - 2024",
      "status": "historical"
    },
    {
      "round": "TCI รอบที่ 3 (พ.ศ. 2558 - 2562)",
      "tier": "TCI 1",
      "period": "2015 - 2019",
      "status": "historical"
    }
  ],
  "indexing": ["TCI 1", "ThaiJO"],
  "publisher": "สถาบันวิจัยและพัฒนา มหาวิทยาลัยราชภัฏวไลยอลงกรณ์ ในพระบรมราชูปถัมภ์",
  "issn_print": "2651-1274",
  "issn_online": "2651-1282",
  "peer_review_type": "Double-blind (3 Reviewers)",
  "frequency": "3 ฉบับ/ปี",
  "url": "https://ph01.tci-thaijo.org/index.php/vrdj_sci"
}
```

### ประโยชน์ในการใช้งาน:
1. **Single Source of Truth:** เมื่อ TCI หรือ Scopus ประกาศผลรอบใหม่ อัปเดต `current_tier` และเพิ่มประวัติลงใน `tier_history` ที่เดียว
2. **Snapshot vs History:** ในบทความ (`publications.json`) ล็อกค่า Tier ณ ปีที่ตีพิมพ์ไว้ถาวร ส่วนในวารสาร (`journals.json`) เก็บทั้งฐานปัจจุบันและประวัติย้อนหลัง ทำให้ตอบโจทย์ทั้งการส่งบทความใหม่ และการตรวจประเมินประกันคุณภาพ/ขอกำหนดตำแหน่งทางวิชาการ
3. **Auto-fill / Lookup:** ในอนาคตเมื่อเพิ่มผลงานใหม่ เพียงระบุ `journal_id` หรือเลือกชื่อวารสาร ระบบสามารถดึงข้อมูล Tier, ผู้จัดพิมพ์, ISSN, ลิงก์ TCI มาแสดงผลได้ทันทีโดยไม่ต้องพิมพ์ซ้ำ
4. **Data Consistency:** หมดปัญหาการสะกดชื่อวารสารผิด หรือเขียนชื่อย่อไม่ตรงกันในแต่ละผลงาน

---

## 🛠️ 6. การสร้าง/กู้คืนฐานข้อมูลจาก Backup ล่าสุด (Build from Backup Script)

มีสคริปต์ [databases/build_publications.php](build_publications.php) (หรือเรียกผ่าน [databases/restore_from_backup.php](restore_from_backup.php)) สำหรับสร้าง `publications.json` จากไฟล์สำรอง:

### วิธีใช้งานผ่าน Terminal:
```bash
# 1. ค้นหาและสร้างจากไฟล์ backup ล่าสุดอัตโนมัติ (เช่น publications-backup-20261125.json)
php databases/build_publications.php

# หรือเรียกผ่าน alias
php databases/restore_from_backup.php

# 2. หรือระบุชื่อไฟล์ backup ที่ต้องการเจาะจง
php databases/build_publications.php publications-backup-20261116.json
```

### ความสามารถของสคริปต์:
1. **Auto-Detect Latest Backup:** ค้นหาและเลือกไฟล์สำรองล่าสุดจาก `databases/backups/verified/publications-backup-*.json` ตามวันที่ `YYYYMMDD` และ modification time โดยอัตโนมัติ (รองรับการระบุชื่อไฟล์จากทั้ง `backups/verified/` และ `backups/auto/`)
2. **Metadata Preservation:** รักษาฟิลด์ใหม่ทั้งหมด (เช่น `journal_id`, `tier`, `status`, `verified_at`, `verified_by`) ไม่ให้สูญหาย
3. **Faculty & Date Normalization:** ซิงค์รหัสอาจารย์ (`teacher_ids`) และวันที่ไทย/สากลให้ครบถ้วน
4. **Chronological Sorting:** เรียงลำดับจากปีล่าสุด (พ.ศ. ใหม่สุด ➔ เก่าสุด) ตามข้อกำหนดระบบ
5. **UTF-8 Clean JSON:** บันทึกแบบ UTF-8 without BOM พร้อมรายงานสถิติตัวชี้วัด (Journals, Conferences, Tiers) ใน Terminal

---

## 🖥️ 7. การตั้งค่าสิทธิ์บน Server จริง (CentOS / Apache + PHP-FPM)

เนื่องจาก Web Server (`httpd` และ `php-fpm`) บน CentOS รันด้วย user `apache` ขณะที่ SSH/Git รันด้วย user `cs` หลังจาก `git pull` และรัน `php databases/build_publications.php` แล้ว **ต้องกำหนดสิทธิ์เฉพาะจุดที่เว็บต้องเขียน** เพื่อให้บันทึกผ่านหน้าเว็บได้โดยไม่กระทบ `git pull`:

```bash
# 1. ให้สิทธิ์ user apache เขียนไฟล์ฐานข้อมูล publications.json
sudo chown cs:apache databases/publications.json
sudo chmod 664 databases/publications.json

# 2. ให้สิทธิ์ user apache สร้างไฟล์ Auto-Backup รายวันใน databases/backups/auto/
sudo chown -R cs:apache databases/backups/auto/
sudo chmod 775 databases/backups/auto/
```

### กรณี Server เปิด SELinux (`Enforcing`)
ตรวจสอบสถานะด้วย `getenforce` หากผลลัพธ์ขึ้นว่า `Enforcing` ให้รันคำสั่งเพิ่ม:

```bash
sudo chcon -t httpd_sys_rw_content_t databases/publications.json
sudo chcon -R -t httpd_sys_rw_content_t databases/backups/auto/
```

*(หรือตั้งค่าถาวรด้วย `semanage fcontext` + `restorecon`:)*
```bash
sudo semanage fcontext -a -t httpd_sys_rw_content_t "$(pwd)/databases/publications\.json"
sudo semanage fcontext -a -t httpd_sys_rw_content_t "$(pwd)/databases/backups/auto(/.*)?"
sudo restorecon -Rv databases/publications.json databases/backups/auto/
```

### โครงสร้างโฟลเดอร์ Backup:
* `databases/backups/verified/` — เก็บไฟล์ Backup ที่ผ่านการตรวจสอบแล้ว (**Track ใน Git**)
* `databases/backups/auto/` — เก็บไฟล์ Auto-Backup รายวันที่สร้างอัตโนมัติก่อนแก้ไข/ยืนยัน/ลบ (**Ignore ใน Git**)

---

*บันทึกข้อตกลงเมื่อ: 17 พฤศจิกายน 2569 (ปรับปรุงล่าสุด: 15 ธันวาคม 2569)*
