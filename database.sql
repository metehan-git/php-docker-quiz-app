CREATE DATABASE IF NOT EXISTS quiz_db;
USE quiz_db;

CREATE TABLE sorular (
    id INT AUTO_INCREMENT PRIMARY KEY,
    soru_metni TEXT NOT NULL,
    cevap_a VARCHAR(255) NOT NULL,
    cevap_b VARCHAR(255) NOT NULL,
    cevap_c VARCHAR(255) NOT NULL,
    cevap_d VARCHAR(255) NOT NULL,
    dogru_cevap VARCHAR(1) NOT NULL
);

-- Örnek sorular ekle
INSERT INTO sorular (soru_metni, cevap_a, cevap_b, cevap_c, cevap_d, dogru_cevap) VALUES
('Türkiye'nin başkenti neresidir?', 'Ankara', 'İstanbul', 'İzmir', 'Bursa', 'a'),
('En büyük okyanus hangisidir?', 'Atlas Okyanusu', 'Hint Okyanusu', 'Arktik Okyanusu', 'Pasifik Okyanusu', 'd'),
('HTML ne anlama gelir?', 'Hyper Text Markup Language', 'High Tech Modern Language', 'Hyperlink and Text Management Language', 'Home Tool Markup Language', 'a');