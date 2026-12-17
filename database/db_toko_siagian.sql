CREATE DATABASE IF NOT EXISTS db_toko_siagian;
USE db_toko_siagian;

DROP TABLE IF EXISTS detail_pesanan;
DROP TABLE IF EXISTS pesanan;
DROP TABLE IF EXISTS buah;

CREATE TABLE buah (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_buah VARCHAR(100) NOT NULL,
    harga_per_kg INT NOT NULL,
    stok_kg INT NOT NULL,
    deskripsi TEXT,
    gambar VARCHAR(255)
);

CREATE TABLE pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pelanggan VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    alamat TEXT NOT NULL,
    total_harga INT NOT NULL,
    tanggal_pesan DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE detail_pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pesanan_id INT NOT NULL,
    buah_id INT NOT NULL,
    jumlah_kg INT NOT NULL,
    subtotal INT NOT NULL,
    FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE,
    FOREIGN KEY (buah_id) REFERENCES buah(id) ON DELETE CASCADE
);

INSERT INTO buah (nama_buah, harga_per_kg, stok_kg, deskripsi, gambar) VALUES
('Mangga Harum Manis', 25000, 40, 'Manis legit, daging tebal, petikan langsung dari kebun pilihan.', 'https://images.unsplash.com/photo-1553279768-865429fa0078?w=500&q=80'),
('Jeruk Berastagi', 22000, 65, 'Segar kaya vitamin C, rasa manis asam pas dari dataran tinggi Karo.', 'https://images.unsplash.com/photo-1547514701-42782101795e?w=500&q=80'),
('Semangka Merah Tanpa Biji', 12000, 30, 'Sangat berair, renyah, dan manis menyegarkan untuk cuaca panas.', 'https://images.unsplash.com/photo-1563114773-84221bd62daa?w=500&q=80'),
('Alpukat Mentega', 35000, 25, 'Tekstur pulen, lembut, tidak berserat, cocok untuk jus maupun dimakan langsung.', 'https://images.unsplash.com/photo-1523049673857-eb18f1d7b578?w=500&q=80'),
('Apel Fuji Premium', 42000, 50, 'Renyah di setiap gigitan dengan aroma khas dan rasa manis alami.', 'https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?w=500&q=80'),
('Pisang Barangan Medan', 18000, 45, 'Pisang unggulan khas Medan dengan daging kuning kemerahan dan rasa manis khas.', 'https://images.unsplash.com/photo-1571771894821-ce9b6c11b08e?w=500&q=80');
