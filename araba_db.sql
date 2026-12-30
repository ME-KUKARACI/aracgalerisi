CREATE DATABASE IF NOT EXISTS araba_db CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci;
USE araba_db;

DROP TABLE IF EXISTS araclar;
DROP TABLE IF EXISTS uyeler;

CREATE TABLE uyeler (
  uye_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  uye_adi VARCHAR(50) NOT NULL,
  uye_soyadi VARCHAR(50) NOT NULL,
  uye_email VARCHAR(50) NOT NULL,
  uye_sifre VARCHAR(255) NOT NULL,
  uye_rol VARCHAR(50) NOT NULL DEFAULT 'personel'
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

CREATE TABLE araclar (
  arac_no INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  arac_adi VARCHAR(50) NOT NULL,
  arac_plaka VARCHAR(20) NOT NULL,
  arac_km INT NOT NULL,
  arac_fiyat INT NOT NULL DEFAULT 0,
  hasar_tarihi DATE NULL,
  hasar_aciklama TEXT NULL,
  uye_id INT NULL
) DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

INSERT INTO araclar (arac_no, arac_adi, arac_plaka, arac_km, arac_fiyat) VALUES
(7, 'Mercedes AMG', '16SFK025', 50000, 4500000),
(8, 'Renault Clio', '16ABC101', 45000, 750000),
(9, 'Fiat Egea', '16ABC102', 22000, 890000),
(10, 'Toyota Corolla', '16ABC103', 60000, 1250000),
(11, 'Ford Focus', '16ABC104', 135000, 720000);