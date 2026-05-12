-- ============================================
-- Yoga Studio Rezervace - Databáze
-- ============================================

CREATE DATABASE IF NOT EXISTS yoga_rezervace CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE yoga_rezervace;

CREATE TABLE uzivatele (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jmeno VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    heslo VARCHAR(255) NOT NULL,
    datum_registrace DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE lekce (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nazev VARCHAR(100) NOT NULL,
    popis TEXT,
    instruktor VARCHAR(100) NOT NULL,
    datum DATE NOT NULL,
    cas TIME NOT NULL,
    trvani_min INT DEFAULT 60,
    kapacita INT DEFAULT 10,
    emoji VARCHAR(10) DEFAULT '🧘'
);

CREATE TABLE rezervace (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uzivatel_id INT NOT NULL,
    lekce_id INT NOT NULL,
    datum_rezervace DATETIME DEFAULT CURRENT_TIMESTAMP,
    stav ENUM('aktivni','zrusena') DEFAULT 'aktivni',
    FOREIGN KEY (uzivatel_id) REFERENCES uzivatele(id),
    FOREIGN KEY (lekce_id) REFERENCES lekce(id),
    UNIQUE KEY unikr (uzivatel_id, lekce_id)
);

-- Vzorové lekce (příští týden)
INSERT INTO lekce (nazev, popis, instruktor, datum, cas, trvani_min, kapacita, emoji) VALUES
('Hatha Yoga pro začátečníky', 'Klidná lekce zaměřená na základní pozice a dechová cvičení.', 'Tereza Nováková', DATE_ADD(CURDATE(), INTERVAL 1 DAY), '08:00:00', 60, 10, '🧘'),
('Vinyasa Flow', 'Dynamická lekce propojující pohyb s dechem. Střední obtížnost.', 'Martin Svoboda', DATE_ADD(CURDATE(), INTERVAL 1 DAY), '10:00:00', 75, 8, '🌊'),
('Yin Yoga', 'Hluboké protažení a uvolnění. Vhodné pro všechny úrovně.', 'Lucie Procházková', DATE_ADD(CURDATE(), INTERVAL 2 DAY), '17:30:00', 90, 12, '🌙'),
('Power Yoga', 'Intenzivní silová lekce. Doporučujeme zkušeným cvičencům.', 'Martin Svoboda', DATE_ADD(CURDATE(), INTERVAL 3 DAY), '07:00:00', 60, 8, '💪'),
('Meditace a Pranayama', 'Dechová cvičení a meditace pro klid mysli.', 'Tereza Nováková', DATE_ADD(CURDATE(), INTERVAL 3 DAY), '19:00:00', 45, 15, '🌸'),
('Restorative Yoga', 'Regenerační lekce s použitím pomůcek. Ideální po náročném týdnu.', 'Lucie Procházková', DATE_ADD(CURDATE(), INTERVAL 5 DAY), '10:00:00', 90, 10, '✨'),
('Ashtanga Yoga', 'Tradiční série pozic. Pro pokročilé cvičence.', 'Martin Svoboda', DATE_ADD(CURDATE(), INTERVAL 6 DAY), '08:00:00', 90, 6, '🔥'),
('Yoga Nidra', 'Hluboká relaxace a jóga spánku. Vhodné pro každého.', 'Tereza Nováková', DATE_ADD(CURDATE(), INTERVAL 7 DAY), '20:00:00', 60, 20, '💤');
