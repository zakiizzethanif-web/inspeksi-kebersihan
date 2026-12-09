CREATE DATABASE IF NOT EXISTS db_kebersihan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_kebersihan;

CREATE TABLE IF NOT EXISTS checklist_items (
 id INT AUTO_INCREMENT PRIMARY KEY,
 area VARCHAR(100) NOT NULL,
 indicator TEXT NOT NULL,
 frequency VARCHAR(50) NOT NULL DEFAULT 'Setiap shift',
 sort_order INT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS checklists (
 id INT AUTO_INCREMENT PRIMARY KEY,
 airport_name VARCHAR(180) NOT NULL,
 area_scope VARCHAR(180) NOT NULL,
 inspection_date DATE NOT NULL,
 shift ENUM('Pagi','Siang','Malam') NOT NULL,
 supervisor VARCHAR(150) NOT NULL,
 cleaning_officer VARCHAR(150) NULL,
 general_notes TEXT NULL,
 cleaning_sign VARCHAR(150) NULL,
 supervisor_sign VARCHAR(150) NULL,
 coordinator_sign VARCHAR(150) NULL,
 total_score INT NOT NULL DEFAULT 0,
 max_score INT NOT NULL DEFAULT 0,
 average_score DECIMAL(4,2) NOT NULL DEFAULT 0,
 compliance_percent DECIMAL(5,2) NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS checklist_scores (
 id INT AUTO_INCREMENT PRIMARY KEY,
 checklist_id INT NOT NULL,
 item_id INT NOT NULL,
 score TINYINT NOT NULL,
 note TEXT NULL,
 UNIQUE KEY unique_checklist_item (checklist_id,item_id),
 CONSTRAINT fk_scores_checklist FOREIGN KEY (checklist_id) REFERENCES checklists(id) ON DELETE CASCADE,
 CONSTRAINT fk_scores_item FOREIGN KEY (item_id) REFERENCES checklist_items(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS findings (
 id INT AUTO_INCREMENT PRIMARY KEY,
 checklist_id INT NOT NULL,
 item_id INT NULL,
 location VARCHAR(150) NOT NULL,
 description TEXT NOT NULL,
 action_pic TEXT NULL,
 target_date DATE NULL,
 status ENUM('Open','Closed') NOT NULL DEFAULT 'Open',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NULL DEFAULT NULL,
 CONSTRAINT fk_findings_checklist FOREIGN KEY (checklist_id) REFERENCES checklists(id) ON DELETE CASCADE,
 CONSTRAINT fk_findings_item FOREIGN KEY (item_id) REFERENCES checklist_items(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO checklist_items (area,indicator,frequency,sort_order) VALUES
('A. Terminal Penumpang','Lantai bersih, tidak berdebu, tidak lengket','Setiap shift',1),
('A. Terminal Penumpang','Tidak terdapat sampah berserakan','Setiap shift',2),
('A. Terminal Penumpang','Kursi tunggu bersih dan bebas noda','Setiap shift',3),
('A. Terminal Penumpang','Meja/counter bersih','Setiap shift',4),
('A. Terminal Penumpang','Kaca/pintu kaca bersih dan bebas noda','Harian',5),
('A. Terminal Penumpang','Dinding/plafon bebas debu dan sarang laba-laba','Mingguan',6),
('A. Terminal Penumpang','Jalur berjalan bersih dan bebas hambatan','Setiap shift',7),
('A. Terminal Penumpang','Area tangga/lift dan handrail bersih','Setiap shift',8),
('A. Terminal Penumpang','Tempat sampah tersedia, bersih, tidak penuh/meluap','Setiap shift',9),
('B. Toilet','Lantai bersih dan tidak licin','Setiap shift',10),
('B. Toilet','Kloset/urinal bersih','Setiap shift',11),
('B. Toilet','Wastafel bersih dan tidak tersumbat','Setiap shift',12),
('B. Toilet','Cermin bersih','Setiap shift',13),
('B. Toilet','Sabun tersedia','Setiap shift',14),
('B. Toilet','Tissue/hand dryer tersedia dan berfungsi','Setiap shift',15),
('B. Toilet','Tidak terdapat bau tidak sedap','Setiap shift',16),
('B. Toilet','Tempat sampah tidak penuh','Setiap shift',17),
('C. Landside','Area drop-off/pick-up bebas sampah','Setiap shift',18),
('C. Landside','Area parkir bersih dari sampah','Harian',19),
('C. Landside','Trotoar bersih dan tidak terdapat genangan','Harian',20),
('C. Landside','Drainase tidak tersumbat dan bebas sampah','Mingguan',21),
('D. Airside','Tidak terdapat sampah/debris pada apron','Setiap shift',22),
('D. Airside','Jalur akses bersih dan bebas material yang mengganggu','Setiap shift',23),
('D. Airside','Area boarding bersih dan rapi','Setiap shift',24),
('D. Airside','Area sekitar fasilitas bebas sampah dan tumpahan','Setiap shift',25),
('E. Gudang Cargo','Lantai gudang bersih dan bebas debu berlebihan','Setiap shift',26),
('E. Gudang Cargo','Tidak terdapat sampah/sisa material di gudang','Setiap shift',27),
('E. Gudang Cargo','Area loading/unloading bersih dan tertata','Setiap shift',28),
('E. Gudang Cargo','Area penyimpanan cargo bersih dan rapi','Setiap shift',29),
('E. Gudang Cargo','Pallet/rak bersih dan dalam kondisi layak','Harian',30),
('E. Gudang Cargo','Tidak terdapat tumpahan cairan/minyak','Setiap shift',31),
('E. Gudang Cargo','Tidak terdapat genangan air','Setiap shift',32),
('E. Gudang Cargo','Tidak terdapat hama/tanda keberadaan hama','Harian',33),
('E. Gudang Cargo','Drainase tidak tersumbat','Mingguan',34),
('F. Personel & Pelaksanaan','Petugas menggunakan perlengkapan kerja/APD sesuai kebutuhan','Setiap shift',35),
('F. Personel & Pelaksanaan','Petugas melaksanakan pembersihan sesuai jadwal','Setiap shift',36),
('F. Personel & Pelaksanaan','Checklist/logbook diisi lengkap','Setiap shift',37),
('F. Personel & Pelaksanaan','Peralatan kebersihan tersedia dan layak','Harian',38),
('F. Personel & Pelaksanaan','Pengangkutan sampah dilakukan sesuai jadwal','Harian',39),
('F. Personel & Pelaksanaan','Temuan sebelumnya telah ditindaklanjuti','Harian',40);
