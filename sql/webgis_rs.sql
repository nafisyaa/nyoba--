-- SQL script to create database and sample table for WebGIS Rumah Sakit
CREATE DATABASE IF NOT EXISTS webgis_rs CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE webgis_rs;

DROP TABLE IF EXISTS rumahsakit;
CREATE TABLE rumahsakit (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(200) NOT NULL,
  alamat TEXT,
  lat DOUBLE NOT NULL,
  lng DOUBLE NOT NULL,
  kapasitas INT DEFAULT 0,
  jenis VARCHAR(50) DEFAULT 'Umum'
);

-- Sample data (coordinates roughly within Bandar Lampung)
INSERT INTO rumahsakit (nama, alamat, lat, lng, kapasitas, jenis) VALUES
('RSUD Abdul Moeloek','Jl. Dr. Susilo No.1', -5.392, 105.268, 400, 'Umum'),
('RS Martha Friska','Jl. Zainal Abidin Pagar Alam', -5.417, 105.273, 180, 'Umum'),
('RS Tipe Khusus Contoh','Jl. Contoh No.10', -5.382, 105.280, 50, 'Khusus');

-- If you want to export to GeoJSON from DB, use the api/rumahsakit.php endpoint provided.
