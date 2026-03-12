CREATE DATABASE IF NOT EXISTS travel_db;
USE travel_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE kendaraan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_mobil VARCHAR(100) NOT NULL,
    plat_nomor VARCHAR(20) NOT NULL,
    jumlah_kursi INT NOT NULL
);

CREATE TABLE jadwal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    asal VARCHAR(100) NOT NULL,
    tujuan VARCHAR(100) NOT NULL,
    tanggal DATE NOT NULL,
    jam TIME NOT NULL,
    harga INT NOT NULL,
    kendaraan_id INT NOT NULL,
    CONSTRAINT fk_jadwal_kendaraan FOREIGN KEY (kendaraan_id) REFERENCES kendaraan(id) ON DELETE CASCADE
);

CREATE TABLE kursi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jadwal_id INT NOT NULL,
    nomor_kursi VARCHAR(5) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'available',
    UNIQUE KEY uniq_kursi (jadwal_id, nomor_kursi),
    CONSTRAINT fk_kursi_jadwal FOREIGN KEY (jadwal_id) REFERENCES jadwal(id) ON DELETE CASCADE
);

CREATE TABLE booking (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    jadwal_id INT NOT NULL,
    kursi VARCHAR(5) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'confirmed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_booking_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_booking_jadwal FOREIGN KEY (jadwal_id) REFERENCES jadwal(id) ON DELETE CASCADE
);

CREATE TABLE lokasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jadwal_id INT NOT NULL UNIQUE,
    latitude DECIMAL(10,6) NOT NULL,
    longitude DECIMAL(10,6) NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_lokasi_jadwal FOREIGN KEY (jadwal_id) REFERENCES jadwal(id) ON DELETE CASCADE
);

INSERT INTO kendaraan (nama_mobil, plat_nomor, jumlah_kursi) VALUES
('Toyota Hiace', 'B 1234 TRV', 8),
('Isuzu Elf', 'D 8888 AIR', 8);

INSERT INTO jadwal (asal, tujuan, tanggal, jam, harga, kendaraan_id) VALUES
('Bandung', 'Soekarno Hatta', CURDATE(), '08:00:00', 150000, 1),
('Jakarta', 'Bandung', CURDATE(), '10:00:00', 120000, 2);

INSERT INTO kursi (jadwal_id, nomor_kursi, status)
SELECT j.id, s.nomor, 'available'
FROM jadwal j
CROSS JOIN (
    SELECT 'A1' AS nomor UNION ALL SELECT 'A2' UNION ALL SELECT 'B1' UNION ALL SELECT 'B2'
    UNION ALL SELECT 'C1' UNION ALL SELECT 'C2' UNION ALL SELECT 'D1' UNION ALL SELECT 'D2'
) s;
