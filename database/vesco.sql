-- ---------------------------------------------------------------
--  VESCO Robotic Welding Institute of Technology – full database
--  Schema and all website content (courses, gallery, blog, settings, admin login).
--  The lead tables (admissions, enquiries) are created empty.
--  Import in phpMyAdmin, or:  mysql -u root < database/vesco.sql
--  Admin login: username "admin" with the password currently set in the admin panel.
-- ---------------------------------------------------------------
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS `vesco` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `vesco`;


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admins` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(60) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `name` varchar(120) NOT NULL DEFAULT '',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
INSERT INTO `admins` VALUES (1,'admin','$2y$10$Amqd3KNybA10IwjMVPMaau9EdiPXnnk0rHCKDS9SSGpm7fFpuqtIK','Administrator','2026-12-24 12:48:59','2026-12-23 13:05:55');
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `course_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `course_categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `icon` varchar(30) NOT NULL DEFAULT 'flame',
  `summary` varchar(255) NOT NULL DEFAULT '',
  `highlights` text DEFAULT NULL,
  `sort` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `course_categories` WRITE;
/*!40000 ALTER TABLE `course_categories` DISABLE KEYS */;
INSERT INTO `course_categories` VALUES (1,'Welding','welding','flame','TIG, ARC and MIG/MAG welding with hands-on booth practice.','TIG & ARC welding (GTAW / SMAW)\nMIG & ARC welding (GMAW / SMAW)\n3 – 4 months, practical in welding booths\nCertificate on completion',1),(2,'Fitting & Electrical','fitting-electrical','layers','Structural, pipe and tank fitting, and industrial electrician training.','Structural & pipe fitter\nIndustrial electrician\nIsometric drawing and pipe fit-up\n2 – 3 months',2),(3,'NDT & QA/QC','ndt-qaqc','shield','ASNT NDT certification, CSWIP preparation and welding QA/QC.','ASNT Level II: RT, UT, MPT, LPT, VT\nASNT Level III preparatory\nCSWIP 3.1 & 3.2 preparatory\nQA/QC welding',3);
/*!40000 ALTER TABLE `course_categories` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `courses` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(10) unsigned NOT NULL,
  `title` varchar(150) NOT NULL,
  `slug` varchar(160) NOT NULL,
  `duration` varchar(60) NOT NULL DEFAULT '',
  `short_desc` varchar(300) NOT NULL DEFAULT '',
  `description` text DEFAULT NULL,
  `syllabus` text DEFAULT NULL,
  `eligibility` varchar(255) NOT NULL DEFAULT '',
  `fee` int(10) unsigned DEFAULT NULL,
  `offer_fee` int(10) unsigned DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `sort` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `fk_course_cat` (`category_id`),
  CONSTRAINT `fk_course_cat` FOREIGN KEY (`category_id`) REFERENCES `course_categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `courses` WRITE;
/*!40000 ALTER TABLE `courses` DISABLE KEYS */;
INSERT INTO `courses` VALUES (1,1,'TIG & ARC Welding (GTAW / SMAW)','tig-arc-welding','3 – 4 Months','Practical training in Shielded Metal Arc (SMAW / MMA) and Gas Tungsten Arc (GTAW / TIG) welding, to produce sound welds.','This 3 – 4 month course gives you practical training and exposure in Shielded Metal Arc Welding (SMAW) / Manual Metal Arc (MMA) welding and Gas Tungsten Arc Welding (GTAW) / Tungsten Inert Gas (TIG) welding. You learn the principles and technology of each process and practise in the booths until you can produce a sound weld.','Hands-on practice on SMAW / MMA in basic positions\nUsage of welding consumables: electrodes\nHands-on practice on GTAW / TIG in basic positions\nUsage of welding consumables: filler rod and shielding gas\nBasic functions of GTAW / TIG and SMAW / MMA welding equipment','Freshers and experienced candidates',NULL,NULL,'courses/tig-welding.jpg',1,1,1,'2026-12-24 06:39:31'),(2,1,'MIG & ARC Welding (GMAW / SMAW)','mig-arc-welding','3 – 4 Months','Hands-on Gas Metal Arc welding (GMAW / MIG-MAG) together with ARC welding, for fabrication and structural work.','This 3 – 4 month course gives you practical training and exposure in Gas Metal Arc Welding (GMAW): Metal Inert Gas (MIG) and Metal Active Gas (MAG) welding, together with ARC welding, so that you can produce a sound weld.','Hands-on practice on GMAW / MIG-MAG in basic positions\nUsage of welding consumables: wire electrode and shielding gas\nBasic functions of GMAW / MIG-MAG welding equipment\nHands-on ARC (SMAW) practice','Freshers and experienced candidates',NULL,NULL,'courses/mig-welding.jpg',1,1,2,'2026-12-24 06:39:31'),(3,2,'Structural & Pipe Fitter','structural-pipe-fitter','2 – 3 Months','Pipe, structural and tank fitting: drawings, fit-up, alignment, gas cutting and grinding.','Pipe fitters work with many types of piping systems on industrial projects such as steel plants, refineries and dockyards. This programme covers safety, isometric drawings, tools, structural alignment, tank construction and pipe fit-up: the skills employers check at trade tests.','Safety\nIsometric drawing\nUsage of power tools and hand tools\nColumn, beam and truss alignment\nParts of a tank and tank construction\nGas cutting and grinding\nPipe fit-up\nPipe system types and design\nPiping equipment and material\nMeasurement and basic maths for pipe fitters\nTrade terminology and communication','Freshers and experienced candidates',NULL,NULL,'courses/pipe-fabrication.jpg',1,1,1,'2026-12-24 06:39:31'),(4,2,'Industrial Electrician','industrial-electrician','2 – 3 Months','Theory and practical industrial electrician training for plant, project and overseas jobs.','Theory and practical electrician training covering the basic principles and technology needed for industrial applications.',NULL,'Freshers and experienced candidates',NULL,NULL,'courses/industrial-wiring.jpg',1,1,2,'2026-12-24 06:39:31'),(5,3,'ASNT Level II NDT Training & Certification','asnt-level-2','30 Days','One-month theory and practical NDT programme, with a certification valid for 5 years.','A one-month programme of theory and practical training. A certification valid for 5 years is issued after you show proficiency in the theory and practical examinations. Training follows the ASNT recommended practice SNT-TC-1A (latest edition).','Radiographic Testing (RT)\nUltrasonic Testing (UT)\nMagnetic Particle Testing (MPT)\nLiquid Penetrant Testing (LPT)\nVisual Testing (VT)\nAlso offered: RTFI, PAUT and ECT','Freshers and working professionals',18000,NULL,'courses/asnt-level-2.jpg',1,1,1,'2026-12-24 06:39:31'),(6,3,'ASNT Level III Preparatory Training','asnt-level-3','As applicable','Preparation for the ASNT NDT Level III certification examination.','A preparatory programme for professionals appearing for the certification examination conducted by ASNT. It covers the BASIC examination, and theory training on the method you choose.','BASIC examination: material processing\nKnowledge of all NDT methods\nPersonnel qualification and certification: SNT-TC-1A and CP-189\nTheory training on the selected method','Experienced NDT professionals',NULL,NULL,'courses/asnt-level-3.jpg',0,1,2,'2026-12-24 06:39:31'),(7,3,'CSWIP 3.1 & 3.2 Preparatory Training','cswip','20 Days','Preparation for the TWI (UK) CSWIP 3.1 Welding Inspector and 3.2 Senior Welding Inspector examinations.','A preparatory programme for candidates appearing for CSWIP 3.1 (Welding Inspector) and CSWIP 3.2 (Senior Welding Inspector), conducted by TWI, UK. Theory follows the prescribed TWI course material, and practicals use plastic weld specimens similar to the TWI specimens. The duration and fee shown are for CSWIP 3.1.','Theory as per the TWI course material\nWeld inspection practicals on plastic weld specimens\nExam preparation for CSWIP 3.1\nExam preparation for CSWIP 3.2','Welding and inspection professionals',24000,NULL,'courses/cswip.jpg',0,1,3,'2026-12-24 06:39:31'),(8,3,'QA/QC Welding','qa-qc-welding','7 Days','A short course for freshers and working professionals to learn welding QA/QC.','A short programme for freshers and working professionals to gain knowledge of welding and QA/QC for better job opportunities.','Welding nomenclature\nWelding processes\nElectrodes\nWelding defects\nASME Section IX\nQA/QC documentation','Freshers and working professionals',15000,NULL,'courses/stainless-steel-welding.jpg',1,1,4,'2026-12-24 06:39:31');
/*!40000 ALTER TABLE `courses` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `faqs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `faqs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `page` varchar(30) NOT NULL DEFAULT 'home',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `sort` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `faqs` WRITE;
/*!40000 ALTER TABLE `faqs` DISABLE KEYS */;
INSERT INTO `faqs` VALUES (10,'Which courses do you offer?','Welding (TIG & ARC, MIG & ARC), Structural & Pipe Fitter and Industrial Electrician courses, plus NDT and inspection courses: ASNT Level II, ASNT Level III preparatory, CSWIP 3.1 & 3.2 preparatory and QA/QC welding.','home',1,1),(11,'How long are the courses?','Welding courses take 3 – 4 months. Structural & Pipe Fitter and Industrial Electrician take 2 – 3 months. ASNT Level II takes 30 days, CSWIP 3.1 takes 20 days and QA/QC welding takes 7 days.','home',1,2),(12,'Is accommodation provided?','Yes. Accommodation and utensils are provided during the training. Food expenses are borne by the candidates.','home',1,3),(13,'Do you help with placement?','Yes, in India and abroad. VESCO Recruitment & Consultancy is a licensed recruiting agency (Licence No. B-2402/AP/PER/10015/10869/2024) working with clients in the Gulf, Russia, Europe and Asia. Local placements carry no service charge and are available for about 10 – 15% of candidates. For abroad placements a service charge applies, depending on the company, country and salary.','home',1,4),(14,'What certificate will I get?','Welding, fitter and electrician trainees receive a certificate in the institute\'s name, based on their skill and the material they trained on. ASNT Level II candidates receive a certification valid for 5 years after passing the theory and practical examinations.','home',1,5),(15,'Which NDT methods do you cover?','RT, UT, MPT, LPT and VT, as well as RTFI, PAUT and ECT, following ASNT SNT-TC-1A.','testing',1,1),(16,'Can companies test candidates at your institute?','Yes. We have 30 welding booths and 5 interview cabins (10 × 12 ft) where clients conduct trade tests and interviews.','testing',1,2),(17,'Do you supply flawed specimens for NDT?','Yes. We make weld specimens with the defects you specify, for training and qualification in different NDT methods.','testing',1,3);
/*!40000 ALTER TABLE `faqs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `gallery`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `gallery` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL DEFAULT '',
  `category` varchar(60) NOT NULL DEFAULT 'Workshop',
  `image` varchar(255) DEFAULT NULL,
  `sort` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `gallery` WRITE;
/*!40000 ALTER TABLE `gallery` DISABLE KEYS */;
INSERT INTO `gallery` VALUES (9,'Pipe welding on site','Workshop','gallery/photo-01.jpg',101,'2026-12-23 13:21:43'),(10,'Welding at the fixture table','Workshop','gallery/photo-02.jpg',102,'2026-12-23 13:21:43'),(11,'Welding training class','Classroom','gallery/photo-03.jpg',103,'2026-12-23 13:21:43'),(12,'Finished weld bead on pipe','Testing','gallery/photo-04.jpg',104,'2026-12-23 13:21:43'),(13,'Trainer with a student','Events','gallery/photo-05.jpg',105,'2026-12-23 13:21:43'),(14,'Motor rewinding practice','Workshop','gallery/photo-06.jpg',106,'2026-12-23 13:21:43'),(15,'Weld bead close-up for inspection','Testing','gallery/photo-08.jpg',107,'2026-12-23 13:21:43'),(16,'TIG welding at the bench','Workshop','gallery/photo-09.jpg',108,'2026-12-23 13:21:43'),(17,'Gas cutting practice','Workshop','gallery/photo-10.jpg',109,'2026-12-23 13:21:43'),(18,'TIG root run on pipe','Workshop','gallery/photo-11.jpg',110,'2026-12-23 13:21:43'),(19,'Grinding and finishing','Workshop','gallery/photo-12.jpg',111,'2026-12-23 13:21:43'),(20,'Welding with full PPE','Workshop','gallery/vesco-01-welding-ppe.jpg',1,'2026-12-24 06:55:28'),(21,'NDT practical session with trainees','Classroom','gallery/vesco-02-ndt-practical.jpg',2,'2026-12-24 06:55:28'),(22,'Flawed weld specimens for NDT','Testing','gallery/vesco-03-flawed-specimens.jpg',3,'2026-12-24 06:55:28'),(23,'Ultrasonic thickness testing','Testing','gallery/vesco-04-ut-thickness.jpg',4,'2026-12-24 06:55:28'),(24,'Ultrasonic flaw detector','Testing','gallery/vesco-05-ut-flaw-detector.jpg',5,'2026-12-24 06:55:28'),(25,'Weld bead on pipe','Testing','gallery/vesco-06-weld-bead.jpg',6,'2026-12-24 06:55:28'),(26,'Welding sparks','Workshop','gallery/vesco-07-welding-sparks.jpg',7,'2026-12-24 06:55:28');
/*!40000 ALTER TABLE `gallery` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `posts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `excerpt` varchar(400) NOT NULL DEFAULT '',
  `body` mediumtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `published_at` date NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `posts` WRITE;
/*!40000 ALTER TABLE `posts` DISABLE KEYS */;
INSERT INTO `posts` VALUES (1,'6G Welding: Why It Is the Highest-Paid Welding Position','6g-welding-highest-paid-position','The 6G test is the benchmark for pipe welders. Here is what makes it hard, and why employers pay more for it.','<p>In the 6G position, the pipe is fixed at a 45° angle and cannot be rotated. In a single joint the welder moves through flat, vertical and overhead positions, so the test proves complete control of the arc.</p><h2>Where 6G welders work</h2><ul><li>Oil & gas pipelines and refineries</li><li>Power plants and boiler work</li><li>Offshore platforms and shipyards</li><li>Gulf and international projects</li></ul><h2>How to prepare</h2><p>Most welders reach 6G after mastering 3G, 4G and 5G. At VESCO, TIG & ARC trainees practise root runs with ARC fill and cap in our welding booths, the same booths where overseas clients run their trade tests.</p>','posts/6g-welding-highest-paid-position.jpg',1,'2026-11-20'),(2,'TIG vs MIG vs ARC: Which Welding Course Should You Choose?','tig-vs-mig-vs-arc','Each process suits different jobs. Compare the three to pick the course that fits your career plans.','<p><strong>ARC (SMAW)</strong> is the most common process on Indian sites. Equipment is simple and portable, so it is the best place to start.</p><p><strong>MIG (GMAW)</strong> is fast and productive, and is used in automobile, sheet-metal and production fabrication shops.</p><p><strong>TIG (GTAW)</strong> gives the cleanest, highest-quality welds and is used for stainless steel, aluminium and pipe root runs. It is slower but highly valued.</p><h2>Our advice</h2><p>Both of our welding courses include ARC. Choose TIG & ARC for pipe and stainless work, or MIG & ARC for fabrication and production jobs. Our counsellors can help you plan the right path.</p>','posts/tig-vs-mig-vs-arc.jpg',1,'2026-11-05'),(3,'5 Safety Rules Every Welding Student Must Follow','welding-safety-rules','Welding is a skilled trade, and a safe one when you follow the basics. These are the rules we teach on day one.','<ol><li><strong>Always wear full PPE:</strong> helmet with the correct shade, gloves, jacket and safety shoes.</li><li><strong>Check your cables and earth clamp</strong> before striking an arc.</li><li><strong>Keep flammables away</strong> and know where the fire extinguisher is.</li><li><strong>Ventilate the area</strong> to avoid inhaling fumes.</li><li><strong>Never weld on containers</strong> that held fuel or chemicals unless they are cleaned and certified.</li></ol><p>At VESCO, safety is the first module of every course.</p>','posts/welding-safety-ppe.jpg',1,'2026-10-18');
/*!40000 ALTER TABLE `posts` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `services` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `description` varchar(400) NOT NULL DEFAULT '',
  `icon` varchar(30) NOT NULL DEFAULT 'tool',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `sort` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES (10,'Radiographic Testing (RT)','Radiography of welds and components to find internal defects, with film interpretation and reports.','monitor',1,1),(11,'Ultrasonic Testing (UT)','Ultrasonic flaw detection and thickness measurement of welds, plates and pipes.','gear',1,2),(12,'Magnetic Particle Testing (MPT)','Detection of surface and near-surface cracks in ferromagnetic materials.','bolt',1,3),(13,'Liquid Penetrant Testing (LPT)','Detection of surface-breaking defects in welds and castings on non-porous materials.','check',1,4),(14,'Heat Treatment','Pre-heating and post-weld heat treatment (PWHT) of welded joints.','flame',1,5),(15,'Structural & Piping Fabrication','Fabrication of structures and piping by our trained welders and fitters.','layers',1,6),(16,'Flawed Specimens for NDT','Weld specimens with the defects you specify, for training and qualification in different NDT methods.','award',1,7),(17,'Manpower Supply & Recruitment','Licensed supply of welders, fitters, riggers, electricians, painters, QA/QC and NDT staff for India and abroad.','users',1,8),(18,'Client Trade Tests & Interviews','30 welding booths and 5 interview cabins where employers can test and select candidates.','brief',1,9);
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settings` (
  `key` varchar(60) NOT NULL,
  `value` text NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES ('about_text','VESCO Robotic Welding Institute of Technology, Visakhapatnam, was established in 2014. It grew out of VESCO-MTO, Malaysia, which has worked in logistics, offshore rig safety training, submerged motor rewinding and medical/pharmacy supply since 1999.\nWe train and supply skilled manpower: welders, fitters, fabricators, riggers, scaffolders, electricians, painters and blasters, specialised alloy welders, and welding and painting QA/QC and NDT personnel. VESCO is an ISO 9001:2015 certified, MSME registered organisation and a corporate partner of ASNT.\nOur 9,000 sq ft premises at B-Block, Autonagar house the administration office, 30 welding booths for training and testing, the training facility and 5 interview cabins where overseas clients test and select candidates.'),('address','B-Block, Site-D, Near Nookambika Temple,\nBeside Water Tank, Autonagar,\nVisakhapatnam – 530012, Andhra Pradesh'),('brand_sub','Robotic Welding Institute of Technology'),('brochure',''),('email','vescoprasadweld@gmail.com'),('email2','vescogulf@gmail.com'),('facebook',''),('footer_about','Established in 2014 in Visakhapatnam, VESCO trains welders, fitters, electricians and NDT / QA-QC professionals, and places them with oil & gas, marine, power and construction companies in India and abroad.'),('founded_year','2014'),('hours','Mon – Sat: 9:00 AM – 7:00 PM'),('instagram',''),('license_no','B-2402/AP/PER/10015/10869/2024'),('linkedin',''),('map_query','Nookambika Temple, Autonagar, Visakhapatnam 530012'),('meta_description','VESCO Robotic Welding Institute, Visakhapatnam: TIG, MIG & ARC welding, pipe fitter, electrician, ASNT NDT, CSWIP and QA/QC training with overseas placement.'),('mission','To surpass the expectations of our clients by providing qualified manpower, and to keep extending our services so that industry gets the technical expertise it needs in every category.'),('phone1','+91 86863 23540'),('phone2','+91 93982 10263'),('phone3','+91 83411 23540, +91 72076 37177, +91 95502 37203'),('site_name','VESCO'),('stat_booths','30'),('stat_clients','34'),('stat_countries','15'),('stat_deployed','8000'),('tagline','Welding, NDT & QA/QC Training and Overseas Placement, Visakhapatnam'),('vision','To be the premier organisation in manpower supply for oil and gas, marine, power plants and other process industries in welding, fabrication, electrical, QA/QC, NDT and safety.'),('whatsapp','918686323540'),('whatsapp_message','Hello VESCO, I would like to know more about your training courses.'),('youtube','');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `testimonials` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `role` varchar(150) NOT NULL DEFAULT '',
  `message` text NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `rating` tinyint(3) unsigned NOT NULL DEFAULT 5,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `sort` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES (1,'Ramesh K.','6G Welder · Oil & Gas, Dubai','The training is completely practical. Trainers have real site experience and the workshop feels like a real industrial site. I cleared my 6G test on the first attempt.',NULL,5,0,1),(2,'Suresh P.','Pipe Fabricator · Refinery Project','Best welding institute in Visakhapatnam. I learned isometric reading and spool fabrication here and got placed within a month of finishing.',NULL,5,0,2),(3,'Anil M.','Electrical Technician · Steel Plant','AC classrooms, modern workshops and good placement support. The panel wiring practice helped me a lot in my interview.',NULL,5,0,3),(4,'Kiran D.','TIG Welder · Pharma Plant','I came with no experience. In two months I was doing stainless steel TIG welds with purging. Hostel facility made it easy to stay and learn.',NULL,5,0,4);
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `admissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admissions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(120) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `email` varchar(150) NOT NULL DEFAULT '',
  `course_id` int(10) unsigned DEFAULT NULL,
  `qualification` varchar(80) NOT NULL DEFAULT '',
  `experience` varchar(80) NOT NULL DEFAULT '',
  `batch` varchar(60) NOT NULL DEFAULT '',
  `hostel` tinyint(1) NOT NULL DEFAULT 0,
  `address` varchar(400) NOT NULL DEFAULT '',
  `message` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'new',
  `notes` text DEFAULT NULL,
  `ip` varchar(45) NOT NULL DEFAULT '',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `status` (`status`),
  KEY `created_at` (`created_at`),
  KEY `fk_adm_course` (`course_id`),
  CONSTRAINT `fk_adm_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `enquiries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `enquiries` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `source` varchar(30) NOT NULL DEFAULT 'contact',
  `name` varchar(120) NOT NULL,
  `mobile` varchar(20) NOT NULL,
  `email` varchar(150) NOT NULL DEFAULT '',
  `subject` varchar(200) NOT NULL DEFAULT '',
  `message` text DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'new',
  `notes` text DEFAULT NULL,
  `ip` varchar(45) NOT NULL DEFAULT '',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `status` (`status`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

