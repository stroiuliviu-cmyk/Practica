-- =====================================================================
-- Schema BD pentru site-ul Infinity Doors
-- Practica P.08.O.004 - Tehnician site-uri web (CEITI)
-- Catalog: 6 colectii x 7 usi = 42 produse interior (LuxDoors / Stroylux)
-- =====================================================================

DROP DATABASE IF EXISTS infinity_db;
CREATE DATABASE infinity_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE infinity_db;

/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `categorii`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categorii` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nume` varchar(120) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `parinte_id` int(11) DEFAULT NULL,
  `descriere` text DEFAULT NULL,
  `imagine` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `parinte_id` (`parinte_id`),
  CONSTRAINT `categorii_ibfk_1` FOREIGN KEY (`parinte_id`) REFERENCES `categorii` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `categorii` VALUES (1,'Ecotex Trend','colectia-ecotex-trend',NULL,'Uși eco accesibile, cu finisaj texturat tip lemn — gama de start.',NULL),(2,'CPL Sonoma','colectia-cpl-sonoma',NULL,'Suprafață CPL rezistentă, în tonuri sonoma snow și sonoma golden, cu sticlă mată sau bronz.',NULL),(3,'Soft Touch','colectia-soft-touch',NULL,'Suprafață catifelată anti-amprentă, în nuanțe crem, perla și graphit.',NULL),(4,'Vinil Premium','colectia-vinil-premium',NULL,'Gama superioară din vinil, cu patine, sticlă clasică și finisaje de lux.',NULL),(5,'Vinil Modern · Loft','colectia-vinil-modern-loft',NULL,'Linii minimaliste, sticlă neagră și tonuri loft gri pentru interioare contemporane.',NULL),(6,'PVC & Gleanetz','colectia-pvc-gleanetz',NULL,'Uși PVC practice cu finisaj chiparos și modele Gleanetz cu luciu, pentru spații umede.',NULL);
DROP TABLE IF EXISTS `comanda_produse`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `comanda_produse` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `comanda_id` int(11) NOT NULL,
  `produs_id` int(11) NOT NULL,
  `cantitate` int(11) NOT NULL,
  `pret_unitar` decimal(10,2) NOT NULL,
  `nume_produs` varchar(180) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `comanda_id` (`comanda_id`),
  KEY `produs_id` (`produs_id`),
  CONSTRAINT `comanda_produse_ibfk_1` FOREIGN KEY (`comanda_id`) REFERENCES `comenzi` (`id`) ON DELETE CASCADE,
  CONSTRAINT `comanda_produse_ibfk_2` FOREIGN KEY (`produs_id`) REFERENCES `produse` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

DROP TABLE IF EXISTS `comenzi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `comenzi` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `utilizator_id` int(11) DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` enum('noua','confirmata','livrata','anulata') NOT NULL DEFAULT 'noua',
  `nume_livrare` varchar(120) NOT NULL,
  `telefon` varchar(30) NOT NULL,
  `email` varchar(120) NOT NULL,
  `adresa` varchar(255) NOT NULL,
  `oras` varchar(80) NOT NULL,
  `observatii` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_utilizator` (`utilizator_id`),
  CONSTRAINT `comenzi_ibfk_1` FOREIGN KEY (`utilizator_id`) REFERENCES `utilizatori` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

DROP TABLE IF EXISTS `mesaje_contact`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mesaje_contact` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nume` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `telefon` varchar(30) DEFAULT NULL,
  `mesaj` text NOT NULL,
  `citit` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `mesaje_contact` VALUES (1,'Test QA','test@infinity.md','060123456','Acesta este un mesaj de test pentru verificare',0,'2026-05-14 16:25:48'),(2,'Tester Laravel','tester@infinity.md','060111222','Mesaj test via Laravel pentru verificare functionalitate.',0,'2026-05-14 17:22:13'),(3,'<script>alert(\'xss\')</script>','attacker@x.md',NULL,'<script>alert(\'xss\')</script> acest mesaj are payload XSS',0,'2026-05-15 18:47:22');
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(120) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

DROP TABLE IF EXISTS `produse`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `produse` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `categorie_id` int(11) NOT NULL,
  `nume` varchar(180) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `cod` varchar(50) DEFAULT NULL,
  `descriere` text DEFAULT NULL,
  `pret` decimal(10,2) NOT NULL,
  `stoc` int(11) NOT NULL DEFAULT 0,
  `material` varchar(80) DEFAULT NULL,
  `culoare` varchar(80) DEFAULT NULL,
  `dimensiuni` varchar(80) DEFAULT NULL,
  `producator` varchar(120) DEFAULT NULL,
  `imagine_principala` varchar(255) DEFAULT NULL,
  `activ` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_categorie` (`categorie_id`),
  KEY `idx_activ` (`activ`),
  CONSTRAINT `produse_ibfk_1` FOREIGN KEY (`categorie_id`) REFERENCES `categorii` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `produse` VALUES (1,1,'Ecotex Trend T-1 Bella salcâm','ecotex-trend-t-1-bella-salcm','374086','Model cu trei casete, finisaj salcâm cald. Cod produs: 374086. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1260.00,5,'Eco-Tex texturat','Alb','60×200, 70×200, 80×200','LuxDoors / Stroylux','ecotex-trend-t-1-bella-salcm.jpg',1,'2026-06-09 12:42:50'),(2,1,'Ecotex Trend T-1 Bella stejar alb','ecotex-trend-t-1-bella-stejar-alb','374087','Aceeași linie Bella, în stejar alb luminos. Cod produs: 374087. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1260.00,5,'Eco-Tex texturat','Stejar alb','60×200, 70×200, 80×200','LuxDoors / Stroylux','ecotex-trend-t-1-bella-stejar-alb.jpg',1,'2026-06-09 12:42:50'),(3,1,'Ecotex Trend T-2 Flora salcâm','ecotex-trend-t-2-flora-salcm','375204','Tăietură verticală fină, sticlă mată, salcâm. Cod produs: 375204. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1300.00,5,'Eco-Tex texturat','Alb','60×200, 70×200, 80×200','LuxDoors / Stroylux','ecotex-trend-t-2-flora-salcm.jpg',1,'2026-06-09 12:42:50'),(4,1,'Ecotex Trend T-2 Flora stejar gri','ecotex-trend-t-2-flora-stejar-gri','375207','Variantă gri rece, potrivită interioarelor moderne. Cod produs: 375207. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1300.00,5,'Eco-Tex texturat','Stejar gri','60×200, 70×200, 80×200','LuxDoors / Stroylux','ecotex-trend-t-2-flora-stejar-gri.jpg',1,'2026-06-09 12:42:50'),(5,1,'Ecotex Trend T-3 Bianca salcâm','ecotex-trend-t-3-bianca-salcm','375858','Design cu linii orizontale și sticlă mată. Cod produs: 375858. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1480.00,5,'Eco-Tex texturat','Alb','60×200, 70×200, 80×200','LuxDoors / Stroylux','ecotex-trend-t-3-bianca-salcm.jpg',1,'2026-06-09 12:42:50'),(6,1,'Ecotex Trend T-5 Tina stejar alb','ecotex-trend-t-5-tina-stejar-alb','374113','Compoziție geometrică, finisaj stejar alb. Cod produs: 374113. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1480.00,5,'Eco-Tex texturat','Stejar alb','60×200, 70×200, 80×200','LuxDoors / Stroylux','ecotex-trend-t-5-tina-stejar-alb.jpg',1,'2026-06-09 12:42:50'),(7,1,'Ecotex Trend T-7 Praga salcâm','ecotex-trend-t-7-praga-salcm','377685','Model Praga cu inserții de sticlă, salcâm. Cod produs: 377685. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1320.00,5,'Eco-Tex texturat','Alb','60×200, 70×200, 80×200','LuxDoors / Stroylux','ecotex-trend-t-7-praga-salcm.jpg',1,'2026-06-09 12:42:50'),(8,2,'CPL Boston sticlă bronz, sonoma golden','cpl-boston-sticla-bronz-sonoma-golden','379914','Sticlă bronz pe ton cald sonoma golden. Cod produs: 379914. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1700.00,5,'MDF + CPL','Sonoma golden','60×200, 70×200, 80×200','LuxDoors / Stroylux','cpl-boston-sticla-bronz-sonoma-golden.jpg',1,'2026-06-09 12:42:50'),(9,2,'CPL Boston sticlă mat, sonoma snow','cpl-boston-sticla-mat-sonoma-snow','379904','Sticlă mată pe ton deschis sonoma snow. Cod produs: 379904. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1700.00,5,'MDF + CPL','Sonoma snow','60×200, 70×200, 80×200','LuxDoors / Stroylux','cpl-boston-sticla-mat-sonoma-snow.jpg',1,'2026-06-09 12:42:50'),(10,2,'CPL Havana sticlă bronz, sonoma golden','cpl-havana-sticla-bronz-sonoma-golden','380009','Model Havana cu casete și sticlă bronz. Cod produs: 380009. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1900.00,5,'MDF + CPL','Sonoma golden','60×200, 70×200, 80×200','LuxDoors / Stroylux','cpl-havana-sticla-bronz-sonoma-golden.jpg',1,'2026-06-09 12:42:50'),(11,2,'CPL Havana sticlă mat, sonoma snow','cpl-havana-sticla-mat-sonoma-snow','380002','Havana în finisaj deschis, sticlă mată. Cod produs: 380002. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1900.00,5,'MDF + CPL','Sonoma snow','60×200, 70×200, 80×200','LuxDoors / Stroylux','cpl-havana-sticla-mat-sonoma-snow.jpg',1,'2026-06-09 12:42:50'),(12,2,'CPL Malta sticlă bronz, sonoma golden','cpl-malta-sticla-bronz-sonoma-golden','380020','Linii verticale Malta, sticlă bronz caldă. Cod produs: 380020. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1700.00,5,'MDF + CPL','Sonoma golden','60×200, 70×200, 80×200','LuxDoors / Stroylux','cpl-malta-sticla-bronz-sonoma-golden.jpg',1,'2026-06-09 12:42:50'),(13,2,'CPL Mehico sticlă bronz, sonoma golden','cpl-mehico-sticla-bronz-sonoma-golden','380049','Model Mehico cu inserții de sticlă bronz. Cod produs: 380049. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1800.00,5,'MDF + CPL','Sonoma golden','60×200, 70×200, 80×200','LuxDoors / Stroylux','cpl-mehico-sticla-bronz-sonoma-golden.jpg',1,'2026-06-09 12:42:50'),(14,2,'CPL Mehico sticlă mat, sonoma snow','cpl-mehico-sticla-mat-sonoma-snow','380033','Mehico în ton deschis, cu sticlă mată. Cod produs: 380033. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1800.00,5,'MDF + CPL','Sonoma snow','60×200, 70×200, 80×200','LuxDoors / Stroylux','cpl-mehico-sticla-mat-sonoma-snow.jpg',1,'2026-06-09 12:42:50'),(15,3,'Soft Touch Montana sticlă bronz, Crem','soft-touch-montana-sticla-bronz-crem','419145','Montana crem cu sticlă bronz, atingere fină. Cod produs: 419145. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1770.00,5,'MDF + Soft Touch','Crem','60×200, 70×200, 80×200','LuxDoors / Stroylux','soft-touch-montana-sticla-bronz-crem.jpg',1,'2026-06-09 12:42:50'),(16,3,'Soft Touch Montana sticlă mat, Perla','soft-touch-montana-sticla-mat-perla','419140','Ton perlat delicat, sticlă mată. Cod produs: 419140. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1770.00,5,'MDF + Soft Touch','Perla','60×200, 70×200, 80×200','LuxDoors / Stroylux','soft-touch-montana-sticla-mat-perla.jpg',1,'2026-06-09 12:42:50'),(17,3,'Soft Touch Nevada sticlă bronz, Crem','soft-touch-nevada-sticla-bronz-crem',NULL,'Nevada crem, accent de sticlă bronz. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1425.00,0,'MDF + Soft Touch','Crem','60×200, 70×200, 80×200','LuxDoors / Stroylux','soft-touch-nevada-sticla-bronz-crem.jpg',1,'2026-06-09 12:42:50'),(18,3,'Soft Touch Nevada sticlă mat, Graphit','soft-touch-nevada-sticla-mat-graphit',NULL,'Ton graphit modern, sticlă mată. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1425.00,0,'MDF + Soft Touch','Graphit','60×200, 70×200, 80×200','LuxDoors / Stroylux','soft-touch-nevada-sticla-mat-graphit.jpg',1,'2026-06-09 12:42:50'),(19,3,'Soft Touch Nevada sticlă neagră, Graphit','soft-touch-nevada-sticla-neagra-graphit',NULL,'Graphit cu sticlă neagră, aspect contrastant. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1425.00,0,'MDF + Soft Touch','Graphit','60×200, 70×200, 80×200','LuxDoors / Stroylux','soft-touch-nevada-sticla-neagra-graphit.jpg',1,'2026-06-09 12:42:50'),(20,3,'Soft Touch Texas sticlă mat, Crem','soft-touch-texas-sticla-mat-crem',NULL,'Texas crem, suprafață mată plăcută. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1425.00,0,'MDF + Soft Touch','Crem','60×200, 70×200, 80×200','LuxDoors / Stroylux','soft-touch-texas-sticla-mat-crem.jpg',1,'2026-06-09 12:42:50'),(21,3,'Soft Touch Texas sticlă mat, Perla','soft-touch-texas-sticla-mat-perla',NULL,'Variantă perla, ton cald și discret. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1425.00,0,'MDF + Soft Touch','Perla','60×200, 70×200, 80×200','LuxDoors / Stroylux','soft-touch-texas-sticla-mat-perla.jpg',1,'2026-06-09 12:42:50'),(22,4,'Vinil Leonardo cu sticlă, stejar gold patină șampanie','vinil-leonardo-cu-sticla-stejar-gold-patina-sampanie','375618','Model clasic Leonardo, patină șampanie. Cod produs: 375618. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',3875.00,5,'MDF + vinil premium','Stejar gold','60×200, 70×200, 80×200','LuxDoors / Stroylux','vinil-leonardo-cu-sticla-stejar-gold-patina-sampanie.jpg',1,'2026-06-09 12:42:50'),(23,4,'Vinil Leonardo simplă, stejar grey patină argint','vinil-leonardo-simpla-stejar-grey-patina-argint','376921','Leonardo fără sticlă, patină argintie. Cod produs: 376921. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',3875.00,5,'MDF + vinil premium','Stejar grey','60×200, 70×200, 80×200','LuxDoors / Stroylux','vinil-leonardo-simpla-stejar-grey-patina-argint.jpg',1,'2026-06-09 12:42:50'),(24,4,'Vinil Prado sticlă, vanil','vinil-prado-sticla-vanil','375577','Prado vanil cu sticlă, eleganță sobră. Cod produs: 375577. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',3050.00,5,'MDF + vinil premium','Vanilie','60×200, 70×200, 80×200','LuxDoors / Stroylux','vinil-prado-sticla-vanil.jpg',1,'2026-06-09 12:42:50'),(25,4,'Ermitaj-2 sticlă „Galerie”, alb','ermitaj-2-sticla-galerie-alb','375520','Ușă albă cu sticlă decorativă tip galerie. Cod produs: 375520. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',3050.00,5,'MDF + vinil premium','Alb','60×200, 70×200, 80×200','LuxDoors / Stroylux','ermitaj-2-sticla-galerie-alb.jpg',1,'2026-06-09 12:42:50'),(26,4,'Ermitaj-1 nuc','ermitaj-1-nuc','375174','Model plin Ermitaj-1 în finisaj nuc cald. Cod produs: 375174. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',3050.00,5,'MDF + vinil premium','Nuc','60×200, 70×200, 80×200','LuxDoors / Stroylux','ermitaj-1-nuc.jpg',1,'2026-06-09 12:42:50'),(27,4,'Vinil Rome simplă, vanil','vinil-rome-simpla-vanil','375263','Rome vanil, suprafață plină, linii curate. Cod produs: 375263. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',2340.00,5,'MDF + vinil premium','Vanilie','60×200, 70×200, 80×200','LuxDoors / Stroylux','vinil-rome-simpla-vanil.jpg',1,'2026-06-09 12:42:50'),(28,4,'Vinil Titian-1 sticlă clasică, stejar grey patină argint','vinil-titian-1-sticla-clasica-stejar-grey-patina-argint',NULL,'Titian-1 cu sticlă clasică și patină argint. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',3925.00,0,'MDF + vinil premium','Stejar grey','60×200, 70×200, 80×200','LuxDoors / Stroylux','vinil-titian-1-sticla-clasica-stejar-grey-patina-argint.jpg',1,'2026-06-09 12:42:50'),(29,5,'Vinil Delta simplă, Loft Gri','vinil-delta-simpla-loft-gri','419149','Delta gri loft, suprafață plină modernă. Cod produs: 419149. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1950.00,5,'MDF + vinil','Loft Gri','60×200, 70×200, 80×200','LuxDoors / Stroylux','vinil-delta-simpla-loft-gri.jpg',1,'2026-06-09 12:42:50'),(30,5,'Vinil Drezden oglindă, alb','vinil-drezden-oglinda-alb','380883','Ușă albă cu oglindă integrată. Cod produs: 380883. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',2350.00,5,'MDF + vinil','Alb','60×200, 70×200, 80×200','LuxDoors / Stroylux','vinil-drezden-oglinda-alb.jpg',1,'2026-06-09 12:42:50'),(31,5,'Vinil Dublin sticlă neagră, alb','vinil-dublin-sticla-neagra-alb','380885','Contrast alb cu inserție de sticlă neagră. Cod produs: 380885. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',2050.00,5,'MDF + vinil','Alb','60×200, 70×200, 80×200','LuxDoors / Stroylux','vinil-dublin-sticla-neagra-alb.jpg',1,'2026-06-09 12:42:50'),(32,5,'Vinil Gamma simplă, alb','vinil-gamma-simpla-alb','380121','Gamma alb, design minimalist plin. Cod produs: 380121. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1950.00,5,'MDF + vinil','Alb','60×200, 70×200, 80×200','LuxDoors / Stroylux','vinil-gamma-simpla-alb.jpg',1,'2026-06-09 12:42:50'),(33,5,'Vinil Mono simplă, alb','vinil-mono-simpla-alb','379831','Mono alb, suprafață netedă, linii drepte. Cod produs: 379831. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1950.00,5,'MDF + vinil','Alb','60×200, 70×200, 80×200','LuxDoors / Stroylux','vinil-mono-simpla-alb.jpg',1,'2026-06-09 12:42:50'),(34,5,'Vinil Praga sticlă neagră, Loft Gri','vinil-praga-sticla-neagra-loft-gri','381879','Praga loft gri cu sticlă neagră elegantă. Cod produs: 381879. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',2050.00,5,'MDF + vinil','Loft Gri','60×200, 70×200, 80×200','LuxDoors / Stroylux','vinil-praga-sticla-neagra-loft-gri.jpg',1,'2026-06-09 12:42:50'),(35,5,'Vinil Vena sticlă graffit, Platina','vinil-vena-sticla-graffit-platina','420221','Vena platina cu sticlă graffit fumurie. Cod produs: 420221. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',2050.00,5,'MDF + vinil','Platină','60×200, 70×200, 80×200','LuxDoors / Stroylux','vinil-vena-sticla-graffit-platina.jpg',1,'2026-06-09 12:42:50'),(36,6,'Gleanetz Praga luciu, alb','gleanetz-praga-luciu-alb','377721','Suprafață lucioasă alb, sticlă mată. Cod produs: 377721. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1960.00,5,'MDF + PVC / Glanez','Alb','60×200, 70×200, 80×200','LuxDoors / Stroylux','gleanetz-praga-luciu-alb.jpg',1,'2026-06-09 12:42:50'),(37,6,'Gleanetz Vena luciu, alb','gleanetz-vena-luciu-alb','379252','Vena lucioasă albă, accent de sticlă mată. Cod produs: 379252. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1960.00,5,'MDF + PVC / Glanez','Alb','60×200, 70×200, 80×200','LuxDoors / Stroylux','gleanetz-vena-luciu-alb.jpg',1,'2026-06-09 12:42:50'),(38,6,'PVC Madrid sticlă chiparos mokko, 800','pvc-madrid-sticla-chiparos-mokko-800','378448','PVC Madrid în ton mokko cald, 80 cm. Cod produs: 378448. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1750.00,5,'MDF + PVC / Glanez','Chiparos Mokko','60×200, 70×200, 80×200','LuxDoors / Stroylux','pvc-madrid-sticla-chiparos-mokko-800.jpg',1,'2026-06-09 12:42:50'),(39,6,'PVC Riga sticlă mat chiparos negru, 800','pvc-riga-sticla-mat-chiparos-negru-800','375880','Riga chiparos negru, sticlă mată, 80 cm. Cod produs: 375880. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1650.00,5,'MDF + PVC / Glanez','Chiparos negru','60×200, 70×200, 80×200','LuxDoors / Stroylux','pvc-riga-sticla-mat-chiparos-negru-800.jpg',1,'2026-06-09 12:42:50'),(40,6,'PVC Vena sticlă mat chiparos alb, 800','pvc-vena-sticla-mat-chiparos-alb-800',NULL,'Vena chiparos alb, sticlă mată, 80 cm. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1370.00,0,'MDF + PVC / Glanez','Chiparos alb','60×200, 70×200, 80×200','LuxDoors / Stroylux','pvc-vena-sticla-mat-chiparos-alb-800.jpg',1,'2026-06-09 12:42:50'),(41,6,'Vinil Madrid sticlă mat, alb','vinil-madrid-sticla-mat-alb',NULL,'Madrid alb cu sticlă mată, aspect curat. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1875.00,0,'MDF + PVC / Glanez','Alb','60×200, 70×200, 80×200','LuxDoors / Stroylux','vinil-madrid-sticla-mat-alb.jpg',1,'2026-06-09 12:42:50'),(42,6,'Vinil Praga sticlă mat, alb','vinil-praga-sticla-mat-alb','381495','Praga alb clasic, sticlă mată. Cod produs: 381495. Bloc complet cu cutie telescop 100×32mm + pervaz plat 70×10mm pe o parte.',1950.00,5,'MDF + PVC / Glanez','Alb','60×200, 70×200, 80×200','LuxDoors / Stroylux','vinil-praga-sticla-mat-alb.jpg',1,'2026-06-09 12:42:50');
DROP TABLE IF EXISTS `produse_imagini`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `produse_imagini` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `produs_id` int(11) NOT NULL,
  `url` varchar(255) NOT NULL,
  `ordine` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `produs_id` (`produs_id`),
  CONSTRAINT `produse_imagini_ibfk_1` FOREIGN KEY (`produs_id`) REFERENCES `produse` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

DROP TABLE IF EXISTS `utilizatori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `utilizatori` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nume` varchar(80) NOT NULL,
  `prenume` varchar(80) NOT NULL,
  `email` varchar(120) NOT NULL,
  `parola_hash` varchar(255) NOT NULL,
  `telefon` varchar(30) DEFAULT NULL,
  `rol` enum('client','admin') NOT NULL DEFAULT 'client',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

INSERT INTO `utilizatori` VALUES (1,'Admin','Infinity','admin@infinity.md','$2y$12$yBABdu6./QLkwH8zBbjr6OguJoID84LRQg1zW.umm.K8HlLkEuq1u','+37369880418','admin',NULL,'2026-06-09 12:42:50');
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

