-- Buat database
CREATE DATABASE IF NOT EXISTS db_absensi;
USE db_absensi;

-- Tabel siswa
CREATE TABLE IF NOT EXISTS siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL
);

-- Tabel absensi
CREATE TABLE IF NOT EXISTS absensi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    siswa_id INT NOT NULL,
    status ENUM('Hadir','Tidak Hadir','Izin') NOT NULL,
    tanggal DATE NOT NULL,
    waktu DATETIME NOT NULL,
    FOREIGN KEY (siswa_id) REFERENCES siswa(id)
);

-- Isi data siswa
INSERT INTO siswa (nama) VALUES
('Agra Fawaz Budiansyah'),
('Amira Aurelia Hanifa'),
('Ayuni Dwi Arifin'),
('Calista Nafisa Putri Alifia'),
('Chelsea Dwi Lestari'),
('Destianti Nurhasanah'),
('Devita Lestari'),
('Dini Puspa Novelina'),
('Eris Amalia'),
('Genio Heavendy Santoso'),
('Hamza Nurrohman'),
('Kania Ratna Dewi'),
('Luqman Firlana Nur Fallah'),
('Luvita'),
('Maman Nursalim'),
('Marshal Oktavia Marbun'),
('Muhammad Abdul Azid'),
('Muhammad Fadhlan Nugraha'),
('Mutiara'),
('Mutiara Elya Zahra'),
('Nabililah Zain'),
('Nayla Maharani Putri'),
('Nuraini Ramadhani'),
('Rafi Kumaini'),
('Rehan'),
('Rina Herlina'),
('Sherina Lusiyanti'),
('Siti Hoirunnisa'),
('Siti Rheina Azzahra'),
('Sri Ayu Juwita'),
('Sri Ayu Wulandari'),
('Syafa Nadira Herman'),
('Syifa Lutfiana Putri'),
('Tita Puspita Dewi'),
('Zaky Abid Ma’Arif');
