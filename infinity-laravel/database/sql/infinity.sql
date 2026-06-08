-- =====================================================================
-- Schema BD pentru site-ul Infinity (uși de interior + intrare)
-- Practica P.08.O.004 - Tehnician site-uri web
-- Date populate cu produse reale BESTDOORS din catalogul oficial
-- =====================================================================

DROP DATABASE IF EXISTS infinity_db;
CREATE DATABASE infinity_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE infinity_db;

-- ---------------------------------------------------------------------
-- Tabel utilizatori (clienți + administratori)
-- ---------------------------------------------------------------------
CREATE TABLE utilizatori (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    nume            VARCHAR(80)  NOT NULL,
    prenume         VARCHAR(80)  NOT NULL,
    email           VARCHAR(120) NOT NULL UNIQUE,
    parola_hash     VARCHAR(255) NOT NULL,
    telefon         VARCHAR(30)  NULL,
    rol             ENUM('client','admin') NOT NULL DEFAULT 'client',
    created_at      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Tabel categorii (suportă subcategorii prin parinte_id)
-- ---------------------------------------------------------------------
CREATE TABLE categorii (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nume        VARCHAR(120) NOT NULL,
    slug        VARCHAR(150) NOT NULL UNIQUE,
    parinte_id  INT          NULL,
    descriere   TEXT         NULL,
    imagine     VARCHAR(255) NULL,
    FOREIGN KEY (parinte_id) REFERENCES categorii(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Tabel produse
-- ---------------------------------------------------------------------
CREATE TABLE produse (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    categorie_id        INT          NOT NULL,
    nume                VARCHAR(180) NOT NULL,
    slug                VARCHAR(200) NOT NULL UNIQUE,
    descriere           TEXT         NULL,
    pret                DECIMAL(10,2) NOT NULL,
    stoc                INT          NOT NULL DEFAULT 0,
    material            VARCHAR(80)  NULL,
    culoare             VARCHAR(80)  NULL,
    dimensiuni          VARCHAR(80)  NULL,
    producator          VARCHAR(120) NULL,
    imagine_principala  VARCHAR(255) NULL,
    activ               TINYINT(1)   NOT NULL DEFAULT 1,
    created_at          DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_categorie (categorie_id),
    INDEX idx_activ (activ),
    FOREIGN KEY (categorie_id) REFERENCES categorii(id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Galerie imagini produs
-- ---------------------------------------------------------------------
CREATE TABLE produse_imagini (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    produs_id   INT          NOT NULL,
    url         VARCHAR(255) NOT NULL,
    ordine      INT          NOT NULL DEFAULT 0,
    FOREIGN KEY (produs_id) REFERENCES produse(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Tabel comenzi
-- ---------------------------------------------------------------------
CREATE TABLE comenzi (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    utilizator_id       INT          NULL,
    total               DECIMAL(10,2) NOT NULL,
    status              ENUM('noua','confirmata','livrata','anulata') NOT NULL DEFAULT 'noua',
    nume_livrare        VARCHAR(120) NOT NULL,
    telefon             VARCHAR(30)  NOT NULL,
    email               VARCHAR(120) NOT NULL,
    adresa              VARCHAR(255) NOT NULL,
    oras                VARCHAR(80)  NOT NULL,
    observatii          TEXT         NULL,
    created_at          DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_utilizator (utilizator_id),
    FOREIGN KEY (utilizator_id) REFERENCES utilizatori(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE comanda_produse (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    comanda_id      INT          NOT NULL,
    produs_id       INT          NOT NULL,
    cantitate       INT          NOT NULL,
    pret_unitar     DECIMAL(10,2) NOT NULL,
    nume_produs     VARCHAR(180) NOT NULL,
    FOREIGN KEY (comanda_id) REFERENCES comenzi(id) ON DELETE CASCADE,
    FOREIGN KEY (produs_id)  REFERENCES produse(id)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Mesaje de la formularul de contact
-- ---------------------------------------------------------------------
CREATE TABLE mesaje_contact (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nume        VARCHAR(120) NOT NULL,
    email       VARCHAR(120) NOT NULL,
    telefon     VARCHAR(30)  NULL,
    mesaj       TEXT         NOT NULL,
    citit       TINYINT(1)   NOT NULL DEFAULT 0,
    created_at  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================================
-- DATE INIȚIALE (SEED)
-- =====================================================================

-- Cont administrator implicit
-- Email: admin@infinity.md
-- Parola: admin123 (hash bcrypt)
INSERT INTO utilizatori (nume, prenume, email, parola_hash, telefon, rol) VALUES
('Admin', 'Infinity', 'admin@infinity.md',
 '$2y$10$wadwD039dAjL67YWP6Pbeum9jHzErzLPn3GFAtPs88hKcPncqKlZm',
 '+37360000000', 'admin');

-- Categorii
INSERT INTO categorii (nume, slug, descriere) VALUES
('Uși interior clasice',  'usi-interior-clasice',  'Uși de interior cu design clasic, vopsite sau cu vinil — colecțiile Paint, Versal, Leonardo, Ermitaj.'),
('Uși interior moderne',  'usi-interior-moderne',  'Uși cu linii contemporane — colecțiile Megapolis, UNIC, Porto, Sevilia, Madrid, Soft Touch.'),
('Uși interior premium',  'usi-interior-premium',  'Uși premium din colecțiile CPL, lucioase și uși invizibile pentru spații deosebite.'),
('Uși de intrare',        'usi-de-intrare',        'Uși metalice de intrare, izolate fonic și termic, în comlectările Favorite și Premium.'),
('Accesorii',             'accesorii',             'Mânere, broaște, cilindri și balamale de la KEDR și Morelli.');

-- Produse - colecția CLASICE (vopsite + vinil clasic)
INSERT INTO produse (categorie_id, nume, slug, descriere, pret, stoc, material, culoare, dimensiuni, producator, imagine_principala) VALUES
(1, 'Ușă Paint 2 Plină Albă',                'usa-paint-2-plina-alba',           'Ușă de interior vopsită alb mat, model clasic Paint 2, suprafață MDF 4mm. Bloc complet cu cutie telescop 100×32mm și pervaz plat 70×10mm pe o parte.',                3200.00, 12, 'MDF 4mm vopsit',     'Alb mat',         '60×200, 70×200, 80×200',     'BESTDOORS Paint', 'usa-paint-2-plina-alba.jpg'),
(1, 'Ușă Paint 2 cu Sticlă',                  'usa-paint-2-cu-sticla',            'Ușa Paint 2 în varianta cu sticlă mată decorativă. MDF 4mm, vopsită alb mat. Adaugă luminozitate camerelor fără pierderea intimității.',                              3500.00,  8, 'MDF 4mm vopsit',     'Alb mat',         '70×200, 80×200',             'BESTDOORS Paint', 'usa-paint-2-cu-sticla.jpg'),
(1, 'Ușă Paint 11 Patina Aurie',              'usa-paint-11-patina-aurie',        'Model premium din colecția Paint cu finisaj patină aurie. MDF 6mm cu detalii sculptate. Aspect elegant, recomandată pentru living și dormitor matrimonial.',         4350.00,  4, 'MDF 6mm vopsit',     'Alb cu patină aurie', '70×200, 80×200',         'BESTDOORS Paint', 'usa-paint-11-patina-aurie.jpg'),
(1, 'Ușă Versal-1 Plină',                     'usa-versal-1-plina',               'Ușă din colecția Renaissance, model Versal-1 cu finisaj vinil alb. Design clasic cu panouri sculptate. Disponibilă și pentru deschideri 400mm.',                    5000.00,  3, 'MDF + vinil',        'Alb / Vanilie',   '60×200, 70×200, 80×200',     'BESTDOORS Renaissance', 'usa-versal-1-plina.jpg'),
(1, 'Ușă Leonardo Plină',                     'usa-leonardo-plina',               'Model Leonardo din colecția Renaissance, finisaj vinil ”Frasin Gold” sau ”Frasin Grey”. Stil clasic-italian, recomandat pentru ansambluri interioare distinse.',     5000.00,  2, 'MDF + vinil',        'Frasin Gold',     '70×200, 80×200',             'BESTDOORS Renaissance', 'usa-leonardo-plina.jpg'),
(1, 'Ușă Ermitaj-1 cu Sticlă Romb',           'usa-ermitaj-1-cu-sticla-romb',     'Colecția Galerie, model Ermitaj-1, finisaj vinil alb. Sticlă decorativă în model ”Romb” sau ”Galerie” la alegere. Disponibilă și pe lățime 400mm.',                3900.00,  6, 'MDF + vinil',        'Alb / Vanilie',   '60×200, 70×200, 80×200',     'BESTDOORS Galerie', 'usa-ermitaj-1-cu-sticla-romb.jpg');

-- Produse - colecția MODERNE
INSERT INTO produse (categorie_id, nume, slug, descriere, pret, stoc, material, culoare, dimensiuni, producator, imagine_principala) VALUES
(2, 'Ușă Megapolis VIENA Sticlă Mată',        'usa-megapolis-viena-sticla-mata',  'Ușă modernă cu inserții orizontale de sticlă mată. Acoperire ECO-shpon Chiparos, finisaje variate (Snow, Alb, Nordic, Cenușă, Mokko, Natural, Negru, Gri).',        2400.00, 18, 'MDF + ECO-shpon',    'Chiparos Snow',   '60×200, 70×200, 80×200',     'BESTDOORS Megapolis', 'usa-megapolis-viena-sticla-mata.jpg'),
(2, 'Ușă Megapolis PRAHA Sticlă Neagră',      'usa-megapolis-praha-sticla-neagra','Model PRAHA cu sticlă neagră (sau grafit pentru tonurile întunecate). Linii verticale moderne, finisaj rezistent la zgârieturi.',                                  2500.00, 14, 'MDF + ECO-shpon',    'Chiparos Negru',  '70×200, 80×200',             'BESTDOORS Megapolis', 'usa-megapolis-praha-sticla-neagra.jpg'),
(2, 'Ușă UNIC-1 cu Cant Decorativ',           'usa-unic-1-cu-cant-decorativ',     'Design ultra-minimalist din colecția UNIC, vinil alb cu cant decorativ alb sau negru la alegere. Recomandată pentru interioare nordice.',                          2800.00, 10, 'MDF + vinil',        'Alb cu cant',     '70×200, 80×200',             'BESTDOORS UNIC', 'usa-unic-1-cu-cant-decorativ.jpg'),
(2, 'Ușă PORTO cu Sticlă Mată',                'usa-porto-cu-sticla-mata',         'Model PORTO din colecția Vinil. Sticlă mată subțire pe o coloană verticală. Aspect modern, neutru.',                                                                2850.00,  9, 'MDF + vinil',        'Alb / Vanilie',   '70×200, 80×200',             'BESTDOORS Vinil', 'usa-porto-cu-sticla-mata.jpg'),
(2, 'Ușă SEVILIA cu Sticlă Neagră',           'usa-sevilia-cu-sticla-neagra',     'Inserții orizontale de sticlă neagră pe vinil alb. SUPER ACȚIE - preț redus.',                                                                                     2900.00,  7, 'MDF + vinil',        'Alb',             '70×200, 80×200',             'BESTDOORS Vinil', 'usa-sevilia-cu-sticla-neagra.jpg'),
(2, 'Ușă MADRID cu Sticlă Mată',              'usa-madrid-cu-sticla-mata',        'Stil contemporan cu mai multe inserții orizontale de sticlă mată. Vinil în 4 culori: Alb, Vanilie, LOFT Gri, Platina.',                                            2850.00, 11, 'MDF + vinil',        'Vinil LOFT Gri',  '70×200, 80×200',             'BESTDOORS Vinil', 'usa-madrid-cu-sticla-mata.jpg'),
(2, 'Ușă NEVADA Soft Touch Sticlă Mată',      'usa-nevada-soft-touch-sticla-mata','Acoperire Soft Touch în culorile Pearl sau Cream. Suprafața catifelată, plăcută la atingere și anti-amprentă.',                                                    2520.00,  6, 'MDF + Soft Touch',   'Soft Touch Pearl','70×200, 80×200',             'BESTDOORS Soft Touch', 'usa-nevada-soft-touch-sticla-mata.jpg'),
(2, 'Ușă MONTANA Soft Touch Sticlă Bronz',    'usa-montana-soft-touch-sticla-bronz','Model MONTANA cu inserții de sticlă bronz pe acoperire Soft Touch Cream. Eleganță discretă pentru dormitoare.',                                                  2520.00,  5, 'MDF + Soft Touch',   'Soft Touch Cream','70×200, 80×200',             'BESTDOORS Soft Touch', 'usa-montana-soft-touch-sticla-bronz.jpg');

-- Produse - colecția PREMIUM
INSERT INTO produse (categorie_id, nume, slug, descriere, pret, stoc, material, culoare, dimensiuni, producator, imagine_principala) VALUES
(3, 'Ușă BOSTON CPL Sticlă Mată',             'usa-boston-cpl-sticla-mata',       'Acoperire CPL extrem de rezistentă la zgârieturi și UV. Finisaj Sonoma Golden / Sonoma Snow / Sonoma Negru. Disponibilă și pe lățime 400mm.',                       2525.00,  8, 'MDF + CPL',          'Sonoma Snow',     '60×200, 70×200, 80×200',     'BESTDOORS ALIANS', 'usa-boston-cpl-sticla-mata.jpg'),
(3, 'Ușă MEXIKO CPL Sticlă Bronz',            'usa-mexiko-cpl-sticla-bronz',      'CPL premium cu sticlă bronz. Combinație rafinată Sonoma Golden + bronz. Disponibilă și pe lățime 400mm.',                                                          2625.00,  4, 'MDF + CPL',          'Sonoma Golden',   '70×200, 80×200',             'BESTDOORS ALIANS', 'usa-mexiko-cpl-sticla-bronz.jpg'),
(3, 'Ușă GAVANA CPL Sticlă Mată',             'usa-gavana-cpl-sticla-mata',       'Top range CPL - ușă cu inserții multiple de sticlă mată. Aspect business / hotel premium.',                                                                       2725.00,  3, 'MDF + CPL',          'Sonoma Snow',     '80×200',                     'BESTDOORS ALIANS', 'usa-gavana-cpl-sticla-mata.jpg'),
(3, 'Ușă VENA Lucioasă cu Sticlă Mată',       'usa-vena-lucioasa-sticla-mata',    'Acoperire glanez (lucioasă) - reflectă lumina și mărește spațiul vizual. Disponibilă în Glanez Alb sau Glanez Mokko. Pentru lățime 400mm.',                       2300.00,  5, 'MDF lucios',         'Glanez Alb',      '60×200, 70×200, 80×200',     'BESTDOORS Megapolis', 'usa-vena-lucioasa-sticla-mata.jpg'),
(3, 'Ușă INVISIBLE Cant Aluminiu Crom',       'usa-invisible-cant-aluminiu-crom', 'Ușă invizibilă (skrytogo montaja) cu canturi aluminiu cromat. Grosime 45mm, deschidere universală OUTSIDE/INSIDE. Bloc cu cutie aluminiu, lacăt magnetic și balamale ascunse incluse. Grund pentru vopsire.', 6600.00,  2, 'Aluminiu + MDF',     'Sub vopsire',     '80×200, 90×210',             'DANAPRIS Invisible', 'usa-invisible-cant-aluminiu-crom.jpg');

-- Produse - colecția UȘI DE INTRARE (metalice)
INSERT INTO produse (categorie_id, nume, slug, descriere, pret, stoc, material, culoare, dimensiuni, producator, imagine_principala) VALUES
(4, 'Ușă intrare MIAMI Stejar Grifel Favorite',   'usa-intrare-miami-favorite',       'Ușă de intrare 70mm Favorite, model MIAMI culori Stejar Grifel + Alb pe interior. 2 contururi etanșare, 2 balamale 20×100mm, broască DAF 252 (Turcia) cu rigle 16mm + KEDR 10/S-60.3R14 sufală. 6 nervuri rigidizare, izolație vată minerală.',                                  6600.00,  6, 'Metal 1.2mm + MDF 10mm', 'Stejar Grifel / Alb', '860×2050 R/L, 960×2050 R/L', 'BESTDOORS Favorite', 'usa-intrare-miami-favorite.jpg'),
(4, 'Ușă intrare MALDIVES Antracit Favorite',     'usa-intrare-maldives-favorite',    'Model MALDIVES, comlectare Favorite 70mm. Antracit pe exterior, alb pe interior. Cadru îndoit 90mm, fără izolație cadru. Broasca telescop bilaterală.',                                                                                                                       6600.00,  5, 'Metal 1.2mm + MDF 10mm', 'Antracit / Alb', '860×2050 R/L, 960×2050 R/L', 'BESTDOORS Favorite', 'usa-intrare-maldives-favorite.jpg'),
(4, 'Ușă intrare CORFU Graffit Premium',          'usa-intrare-corfu-premium',        'Premium 95mm - 3 contururi etanșare, 3 balamale 20×100mm, metal 1.4mm. Broască DAF 252 cilindrică + DAF 257 sufală (rigle 16mm). 9 nervuri rigidizare, izolație dublă vată minerală. Cadru îndoit 125mm zidit + izolat. Prag inox.',                                          9000.00,  4, 'Metal 1.4mm + MDF 16mm', 'Graffit / Alb',  '860×2050 R/L, 960×2050 R/L', 'BESTDOORS Premium', 'usa-intrare-corfu-premium.jpg'),
(4, 'Ușă intrare DUBAI Ciment Morengo Premium',   'usa-intrare-dubai-premium',        'Model DUBAI Premium 90mm. Ciment Morengo + alb interior. Apex 2800 inferioară + Avers96/S6 superioară. Cadru îndoit 100mm zidit + izolat. Regulator închidere + protecție cadru.',                                                                                          9000.00,  3, 'Metal 1.5mm + MDF 16mm', 'Ciment Morengo / Alb', '860×2050 R/L, 960×2050 R/L', 'BESTDOORS Premium', 'usa-intrare-dubai-premium.jpg'),
(4, 'Ușă intrare IBIZA Antracit Premium',         'usa-intrare-ibiza-premium',        'Model IBIZA - design contemporan cu inserții decorative. Premium 90mm cu broască Kale 252 cilindrică + Kale 257 sufală. 5 nervuri, 3 antitere, ochi de noapte.',                                                                                                       9000.00,  2, 'Metal 1.5mm + MDF 16mm', 'Antracit / Alb', '860×2050 R/L, 960×2050 R/L', 'BESTDOORS Premium', 'usa-intrare-ibiza-premium.jpg'),
(4, 'Ușă intrare ANTALYA Beton Ashy Favorite+',   'usa-intrare-antalya-favorite-plus','Model ANTALYA în comlectare Favorite cu suprapreț pentru finisajul Beton Ashy. Cadru 80mm, izolație vată minerală.',                                                                                                                                                7100.00,  3, 'Metal 1.2mm + MDF 8mm',  'Beton Ashy / Alb','860×2050 R/L, 960×2050 R/L', 'BESTDOORS Favorite', 'usa-intrare-antalya-favorite-plus.jpg');

-- Produse - ACCESORII
INSERT INTO produse (categorie_id, nume, slug, descriere, pret, stoc, material, culoare, dimensiuni, producator, imagine_principala) VALUES
(5, 'Mâner KEDR 081 SUPER Black',             'maner-kedr-081-super-black',       'Mâner pe rozetă pătrată, finisaj negru mat. Colecția BLACK SUPER de la KEDR.',                                                                                       200.00, 30, 'Aliaj zinc',         'Negru mat',       '-',                          'KEDR',                   NULL),
(5, 'Mâner KEDR 045 SN/CP Standard',          'maner-kedr-045-standard',          'Mâner clasic cu rozetă rotundă, finisaj satin/crom. Colecția STANDART de la KEDR.',                                                                                  200.00, 50, 'Aliaj zinc',         'Satin / Crom',    '-',                          'KEDR',                   NULL),
(5, 'Mâner Morelli 028 Black Premium',        'maner-morelli-028-black-premium',  'Mâner premium Morelli, design italian, finisaj negru mat pe rozetă pătrată. Mecanism silențios.',                                                                    330.00, 18, 'Aliaj zinc',         'Negru mat',       '-',                          'Morelli',                NULL),
(5, 'Broască magnetică KEDR MAGNET 410',      'broasca-magnetica-kedr-magnet-410','Broască magnetică silențioasă pentru uși de interior. Disponibilă în CP, AB, BL, W. Recomandată pentru toate ușile MEGAPOLIS și UNIC.',                            190.00, 40, 'Oțel + magnet',      'CP (crom)',       '-',                          'KEDR',                   NULL),
(5, 'Cilindru M70ZN 35×35',                   'cilindru-m70zn-35x35',             'Cilindru standard 70mm (35×35), finisaj crom. Compatibil cu broaștele DAF/Kale și MAGNET 410. 5 chei incluse.',                                                       120.00, 60, 'Alamă nichelată',    'Crom',            '70mm (35×35)',               'KEDR',                   NULL),
(5, 'Set 5 balamale neîncastrate 100×75',     'set-balamale-neincastrate-100x75', 'Set 5 bucăți balamale neîncastrate (butterfly) 100×75×2.5mm. Disponibile în CP, AB, BL, W, BN. Recomandate pentru montaj rapid fără freză.',                       175.00, 25, 'Oțel',               'CP (crom)',       '100×75×2.5mm',               'KEDR',                   NULL);
