-- =========================================================
-- 1. MEMBUAT DATABASE DAN MEMILIHNYA
-- =========================================================

-- Membuat database bernama "university"
CREATE DATABASE university;

-- Menggunakan database "university"
USE university;



-- =========================================================
-- 2. MEMBUAT TABEL "majors" (DAFTAR JURUSAN)
-- =========================================================
--   id         : primary key, auto increment
--   major_name : nama jurusan (misal: Computer Science)
CREATE TABLE majors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    major_name VARCHAR(50) NOT NULL
);



-- =========================================================
-- 3. MEMBUAT TABEL "students" (DATA MAHASISWA)
-- =========================================================
--   id         : primary key, auto increment
--   full_name  : nama lengkap mahasiswa
--   major_id   : relasi (foreign key) ke tabel majors.id
--   semester   : semester aktif
--   age        : umur mahasiswa
--   created_at : waktu saat data dibuat (otomatis)
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    major_id INT NULL,
    semester INT,
    age INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_student_major
        FOREIGN KEY (major_id) REFERENCES majors(id)
);



-- =========================================================
-- 4. MENGISI DATA TABEL "majors" (DAFTAR JURUSAN)
-- =========================================================
-- Menambahkan beberapa jurusan contoh
INSERT INTO majors (major_name) VALUES
('Computer Science'),
('Information Systems'),
('Business Management'),
('Accounting'),
('Electrical Engineering');

-- Catatan:
--   id jurusan akan menjadi:
--     1 = Computer Science
--     2 = Information Systems
--     3 = Business Management
--     4 = Accounting
--     5 = Electrical Engineering



-- =========================================================
-- 5. MENGISI DATA TABEL "students" (DATA MAHASISWA)
-- =========================================================
-- Menggunakan major_id untuk relasi ke tabel majors
INSERT INTO students (full_name, major_id, semester, age) VALUES
('Andrew',   1, 4, 20),      -- Computer Science
('Brian',    2, 2, 19),      -- Information Systems
('Samantha', 3, 6, 21),      -- Business Management
('Riley',    4, 8, 22),      -- Accounting
('Alex',     1, 6, 21),      -- Computer Science
('Amy',   NULL, 1, 18),      -- Belum memilih jurusan
('Anita',    2, 4, 21);      -- Information Systems



-- =========================================================
-- 6. SELECT DASAR (MENAMPILKAN DATA)
-- =========================================================

-- Menampilkan semua kolom dari tabel students
SELECT * FROM students;

-- Menampilkan hanya nama dan semester
SELECT full_name, semester FROM students;

-- Menampilkan data mahasiswa beserta nama jurusan (JOIN)
SELECT 
    s.id,
    s.full_name,
    m.major_name,
    s.semester,
    s.age,
    s.created_at
FROM students AS s
LEFT JOIN majors AS m ON s.major_id = m.id;



-- =========================================================
-- 7. CONTOH WHERE DENGAN BERBAGAI OPERATOR
-- =========================================================

-- ---------------------------------------------------------
-- 7A. Operator perbandingan: =, !=, >, >=, <, <=
-- ---------------------------------------------------------

-- Mahasiswa dengan jurusan Computer Science
SELECT * FROM students
WHERE major_id = 1;

-- Mahasiswa yang bukan dari Information Systems
SELECT * FROM students
WHERE major_id != 2;

-- Mahasiswa dengan semester lebih dari 4
SELECT * FROM students
WHERE semester > 4;

-- Mahasiswa dengan semester minimal 6
SELECT * FROM students
WHERE semester >= 6;

-- Mahasiswa dengan umur di bawah 21
SELECT * FROM students
WHERE age < 21;

-- Mahasiswa dengan umur maksimal 19
SELECT * FROM students
WHERE age <= 19;



-- ---------------------------------------------------------
-- 7B. Rentang nilai dengan BETWEEN
-- ---------------------------------------------------------
-- BETWEEN termasuk batas bawah dan batas atas
SELECT * FROM students WHERE age BETWEEN 19 AND 21;



-- ---------------------------------------------------------
-- 7C. Pilihan banyak nilai: IN dan NOT IN
-- ---------------------------------------------------------

-- Mahasiswa yang jurusannya Computer Science atau Business Management
SELECT * FROM students WHERE major_id IN (1, 3, 4);

-- Mahasiswa yang semesternya bukan 1 dan bukan 2
SELECT * FROM students
WHERE semester NOT IN (1, 2);



-- ---------------------------------------------------------
-- 7D. Pencarian pola teks dengan LIKE, %, _
-- ---------------------------------------------------------
-- %  : wildcard untuk banyak karakter (0 atau lebih)
-- _  : wildcard untuk tepat 1 karakter

-- Nama yang dimulai dengan huruf 'A'
SELECT * FROM students
WHERE full_name LIKE 'A%';

-- Nama yang diakhiri dengan huruf 'y'
SELECT * FROM students
WHERE full_name LIKE '%y';

-- Nama yang mengandung teks 'ni'
SELECT * FROM students
WHERE full_name LIKE '%ni%';

-- Nama dengan pola:
--   huruf pertama 'A', huruf kedua bebas, huruf ketiga 'i'
--   contoh yang cocok: "Ani"
SELECT * FROM students
WHERE full_name LIKE 'A__i';



-- ---------------------------------------------------------
-- 7E. Mengecek nilai NULL: IS NULL dan IS NOT NULL
-- ---------------------------------------------------------

-- Mahasiswa yang belum memilih jurusan (major_id kosong)
SELECT * FROM students
WHERE major_id IS NULL;

-- Mahasiswa yang sudah memiliki jurusan
SELECT * FROM students
WHERE major_id IS NOT NULL;



-- ---------------------------------------------------------
-- 7F. Logika gabungan: AND, OR, NOT
-- ---------------------------------------------------------

-- Mahasiswa Computer Science dengan semester >= 5
SELECT * FROM students
WHERE major_id = 1
  AND semester >= 5;

-- Mahasiswa dari Information Systems ATAU yang semesternya 6
SELECT * FROM students
WHERE major_id = 2
   OR semester = 6;

-- Mahasiswa yang jurusannya BUKAN Accounting
SELECT * FROM students
WHERE NOT major_id = 4;



-- =========================================================
-- 8. ORDER BY DAN LIMIT
-- =========================================================

-- Mengurutkan mahasiswa berdasarkan semester dari terbesar ke terkecil
SELECT * FROM students
ORDER BY semester DESC;

-- Mengurutkan berdasarkan nama (A-Z) dan ambil hanya 3 data pertama
SELECT * FROM students
ORDER BY full_name ASC
LIMIT 3;



-- =========================================================
-- 9. UPDATE DATA
-- =========================================================

-- Mengubah jurusan Andrew menjadi Electrical Engineering (major_id = 5)
UPDATE students
SET major_id = 5
WHERE full_name = 'Andrew';

-- Menaikkan semester semua mahasiswa yang masih di bawah semester 8
UPDATE students
SET semester = semester + 1
WHERE semester < 8;



-- =========================================================
-- 10. DELETE DATA
-- =========================================================

-- Menghapus mahasiswa dengan id = 4
DELETE FROM students
WHERE id = 4;

-- Menghapus semua mahasiswa yang berumur di bawah 19 tahun
DELETE FROM students
WHERE age < 19;



-- =========================================================
-- 11. MENGOSONGKAN TABEL TANPA MENGHAPUS STRUKTUR
-- =========================================================
-- PERINGATAN: TRUNCATE akan menghapus semua data di tabel
TRUNCATE TABLE students;



-- =========================================================
-- 12. MENGHAPUS TABEL & DATABASE (OPSIONAL)
-- =========================================================
-- Bagian ini OPSIONAL. Jalankan hanya jika ingin benar-benar
-- menghapus struktur tabel dan database.

-- Menghapus tabel students dan majors
-- DROP TABLE students;
-- DROP TABLE majors;

-- Menghapus database university
-- DROP DATABASE university;
