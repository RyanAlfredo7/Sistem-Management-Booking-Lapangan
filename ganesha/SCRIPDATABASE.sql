-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: db_bookingbadminton
-- ------------------------------------------------------
-- Server version	9.7.1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
SET @MYSQLDUMP_TEMP_LOG_BIN = @@SESSION.SQL_LOG_BIN;
SET @@SESSION.SQL_LOG_BIN= 0;

--
-- GTID state at the beginning of the backup 
--

SET @@GLOBAL.GTID_PURGED=/*!80000 '+'*/ '70783103-abfb-11f1-ac2e-05b789870b9f:1-289';

--
-- Table structure for table `booking`
--

DROP TABLE IF EXISTS `booking`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `booking` (
  `booking_ID` varchar(10) NOT NULL,
  `customer_ID` varchar(10) NOT NULL,
  `booking_date` date NOT NULL,
  `bookingStatus` varchar(45) NOT NULL,
  PRIMARY KEY (`booking_ID`),
  KEY `fk_booking_customer` (`customer_ID`),
  CONSTRAINT `fk_booking_customer` FOREIGN KEY (`customer_ID`) REFERENCES `customer` (`customer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `booking`
--

LOCK TABLES `booking` WRITE;
/*!40000 ALTER TABLE `booking` DISABLE KEYS */;
INSERT INTO `booking` VALUES ('B001','C001','2026-11-20','Cancelled'),('B002','C002','2026-11-21','Cancelled'),('B003','C002','2026-12-03','Cancelled'),('B004','C003','2026-12-03','Confirmed'),('B005','C004','2026-12-03','Cancelled'),('B006','C004','2026-12-03','Cancelled'),('B007','C003','2026-12-04','Confirmed'),('B008','C001','2026-12-03','Cancelled'),('B009','C005','2026-12-03','Cancelled'),('B010','C001','2026-12-06','Confirmed'),('B011','C001','2026-12-06','Confirmed'),('B012','C001','2026-12-06','Cancelled'),('B013','C006','2026-12-10','Confirmed'),('B014','C002','2026-12-04','Confirmed'),('B015','C016','2026-12-04','Confirmed'),('B016','C009','2026-12-04','Confirmed'),('B017','C013','2026-12-04','Confirmed'),('B018','C014','2026-12-04','Cancelled'),('B019','C010','2026-12-04','Confirmed'),('B020','C006','2026-12-04','Confirmed'),('B021','C002','2026-12-04','Confirmed'),('B022','C011','2026-12-04','Confirmed'),('B023','C007','2026-12-05','Confirmed'),('B024','C002','2026-12-05','Confirmed'),('B025','C015','2026-12-05','Confirmed'),('B026','C017','2026-12-05','Confirmed'),('B027','C012','2026-12-07','Confirmed'),('B028','C008','2026-12-07','Cancelled'),('B029','C005','2026-12-05','Cancelled'),('B030','C006','2026-12-08','Cancelled');
/*!40000 ALTER TABLE `booking` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customer`
--

DROP TABLE IF EXISTS `customer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customer` (
  `customer_id` varchar(10) NOT NULL,
  `nama_customer` varchar(100) NOT NULL,
  `no_telepon` varchar(15) NOT NULL,
  PRIMARY KEY (`customer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer`
--

LOCK TABLES `customer` WRITE;
/*!40000 ALTER TABLE `customer` DISABLE KEYS */;
INSERT INTO `customer` VALUES ('C001','Ryan','081234567890'),('C002','Leo','082345678901'),('C003','Agung','08123000123'),('C004','Lia','081137497254'),('C005','Andy','0823748230'),('C006','Koko Hansen','089917893377'),('C007','Lia','088342765431'),('C008','Roni','032765986672'),('C009','Dewi','083277645913'),('C010','Intan','037654837277'),('C011','Merry','081324753380'),('C012','Rahayu','081237699991'),('C013','Edbert','087349712234'),('C014','Gusti','087234689943'),('C015','Jayden','083271775649'),('C016','Bayu','032458977346'),('C017','Nico','087344211758'),('C018','Yudi','081726339867');
/*!40000 ALTER TABLE `customer` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detail_booking`
--

DROP TABLE IF EXISTS `detail_booking`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detail_booking` (
  `booking_ID` varchar(10) NOT NULL,
  `lapangan_ID` varchar(10) NOT NULL,
  `time_ID` varchar(10) NOT NULL,
  `detailBooking_ID` varchar(10) DEFAULT NULL,
  `subTotal` decimal(12,2) NOT NULL,
  PRIMARY KEY (`booking_ID`,`lapangan_ID`,`time_ID`),
  UNIQUE KEY `detailBooking_ID` (`detailBooking_ID`),
  KEY `fk_detail_lapangan` (`lapangan_ID`),
  KEY `fk_detail_time` (`time_ID`),
  CONSTRAINT `fk_detail_booking` FOREIGN KEY (`booking_ID`) REFERENCES `booking` (`booking_ID`),
  CONSTRAINT `fk_detail_lapangan` FOREIGN KEY (`lapangan_ID`) REFERENCES `lapangan` (`lapangan_Id`),
  CONSTRAINT `fk_detail_time` FOREIGN KEY (`time_ID`) REFERENCES `time_slot` (`time_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_booking`
--

LOCK TABLES `detail_booking` WRITE;
/*!40000 ALTER TABLE `detail_booking` DISABLE KEYS */;
INSERT INTO `detail_booking` VALUES ('B001','L001','T001','DB075',40000.00),('B001','L001','T002','DB076',40000.00),('B002','L003','T003','DB077',40000.00),('B003','L001','T001','DB001',40000.00),('B003','L001','T002','DB002',40000.00),('B004','L002','T009','DB003',40000.00),('B004','L003','T009','DB004',40000.00),('B004','L004','T009','DB005',30000.00),('B005','L002','T001','DB006',40000.00),('B005','L002','T002','DB007',40000.00),('B006','L002','T003','DB008',40000.00),('B006','L002','T004','DB009',40000.00),('B007','L001','T001','DB010',40000.00),('B007','L001','T002','DB011',40000.00),('B008','L003','T003','DB012',40000.00),('B008','L003','T004','DB013',40000.00),('B009','L003','T012','DB014',40000.00),('B009','L003','T013','DB015',40000.00),('B009','L003','T014','DB016',40000.00),('B010','L001','T009','DB017',40000.00),('B010','L001','T010','DB018',40000.00),('B010','L001','T011','DB019',40000.00),('B011','L003','T009','DB020',40000.00),('B011','L003','T010','DB021',40000.00),('B011','L003','T011','DB022',40000.00),('B012','L001','T012','DB023',40000.00),('B013','L001','T011','DB024',40000.00),('B013','L001','T012','DB025',40000.00),('B013','L001','T013','DB026',40000.00),('B013','L002','T011','DB027',40000.00),('B013','L002','T012','DB028',40000.00),('B013','L002','T013','DB029',40000.00),('B013','L003','T011','DB030',40000.00),('B013','L003','T012','DB031',40000.00),('B013','L003','T013','DB032',40000.00),('B013','L004','T011','DB033',30000.00),('B013','L004','T012','DB034',30000.00),('B013','L004','T013','DB035',30000.00),('B014','L001','T010','DB036',40000.00),('B014','L001','T011','DB037',40000.00),('B014','L002','T010','DB038',40000.00),('B014','L002','T011','DB039',40000.00),('B015','L001','T013','DB040',40000.00),('B015','L001','T014','DB041',40000.00),('B016','L002','T013','DB042',40000.00),('B016','L002','T014','DB043',40000.00),('B016','L003','T013','DB044',40000.00),('B016','L003','T014','DB045',40000.00),('B016','L004','T013','DB046',30000.00),('B016','L004','T014','DB047',30000.00),('B017','L001','T009','DB048',40000.00),('B017','L002','T009','DB049',40000.00),('B017','L003','T009','DB050',40000.00),('B017','L004','T009','DB051',30000.00),('B018','L001','T012','DB052',40000.00),('B018','L002','T012','DB053',40000.00),('B019','L001','T012','DB054',40000.00),('B019','L002','T012','DB055',40000.00),('B020','L003','T010','DB056',40000.00),('B020','L003','T011','DB057',40000.00),('B020','L003','T012','DB058',40000.00),('B021','L004','T010','DB059',30000.00),('B022','L004','T011','DB060',30000.00),('B022','L004','T012','DB061',30000.00),('B023','L001','T001','DB062',40000.00),('B023','L001','T002','DB063',40000.00),('B023','L001','T003','DB064',40000.00),('B024','L003','T013','DB065',40000.00),('B024','L003','T014','DB066',40000.00),('B025','L001','T004','DB067',40000.00),('B025','L001','T005','DB068',40000.00),('B026','L002','T001','DB069',40000.00),('B026','L002','T002','DB070',40000.00),('B027','L002','T003','DB071',40000.00),('B027','L002','T004','DB072',40000.00),('B028','L001','T009','DB073',40000.00),('B028','L001','T010','DB074',40000.00),('B029','L001','T008','DB078',40000.00),('B029','L001','T009','DB079',40000.00),('B030','L001','T011','DB080',40000.00);
/*!40000 ALTER TABLE `detail_booking` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jenis_lapangan`
--

DROP TABLE IF EXISTS `jenis_lapangan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jenis_lapangan` (
  `id_jenisLapangan` varchar(10) NOT NULL,
  `jenis_lapangan` varchar(50) NOT NULL,
  PRIMARY KEY (`id_jenisLapangan`),
  UNIQUE KEY `jenis_lapangan_UNIQUE` (`jenis_lapangan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jenis_lapangan`
--

LOCK TABLES `jenis_lapangan` WRITE;
/*!40000 ALTER TABLE `jenis_lapangan` DISABLE KEYS */;
INSERT INTO `jenis_lapangan` VALUES ('JL002','Reguler'),('JL001','Standar Internasional'),('JL003','Standar Nasional');
/*!40000 ALTER TABLE `jenis_lapangan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lapangan`
--

DROP TABLE IF EXISTS `lapangan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lapangan` (
  `lapangan_Id` varchar(10) NOT NULL,
  `nama_Lapangan` varchar(100) NOT NULL,
  `jenisLapangan` varchar(10) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  PRIMARY KEY (`lapangan_Id`),
  UNIQUE KEY `nama_Lapangan_UNIQUE` (`nama_Lapangan`),
  KEY `fk_lapangan_jenis_idx` (`jenisLapangan`),
  CONSTRAINT `fk_lapangan_jenis` FOREIGN KEY (`jenisLapangan`) REFERENCES `jenis_lapangan` (`id_jenisLapangan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lapangan`
--

LOCK TABLES `lapangan` WRITE;
/*!40000 ALTER TABLE `lapangan` DISABLE KEYS */;
INSERT INTO `lapangan` VALUES ('L001','Lapangan 1','JL001',50000.00),('L002','Lapangan 2','JL001',40000.00),('L003','Lapangan 3','JL001',40000.00),('L004','Lapangan 4','JL002',30000.00);
/*!40000 ALTER TABLE `lapangan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment`
--

DROP TABLE IF EXISTS `payment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payment` (
  `payment_ID` varchar(10) NOT NULL,
  `booking_ID` varchar(10) NOT NULL,
  `payment_date` date DEFAULT NULL,
  `payment_method` varchar(30) NOT NULL,
  `payment_status` varchar(20) DEFAULT NULL,
  `totalBayar` decimal(12,2) NOT NULL,
  PRIMARY KEY (`payment_ID`),
  UNIQUE KEY `booking_ID` (`booking_ID`),
  KEY `fk_payment_method_idx` (`payment_method`),
  CONSTRAINT `fk_payment_booking` FOREIGN KEY (`booking_ID`) REFERENCES `booking` (`booking_ID`),
  CONSTRAINT `fk_payment_method` FOREIGN KEY (`payment_method`) REFERENCES `paymentmethod` (`method_Id`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment`
--

LOCK TABLES `payment` WRITE;
/*!40000 ALTER TABLE `payment` DISABLE KEYS */;
INSERT INTO `payment` VALUES ('P001','B001','2026-11-19','PM001','Refund',80000.00),('P002','B002','2026-11-19','PM002','Refund',40000.00),('P003','B003','2026-12-02','PM001','Refund',80000.00),('P004','B004','2026-12-02','PM001','Paid',110000.00),('P005','B005','2026-12-02','PM001','Refund',80000.00),('P006','B006','2026-12-02','PM001','Refund',80000.00),('P007','B007','2026-12-02','PM001','Paid',80000.00),('P008','B008','2026-12-03','PM002','Refund',80000.00),('P009','B009','2026-12-03','PM001','Refund',120000.00),('P010','B010','2026-12-03','PM002','Paid',120000.00),('P011','B011','2026-12-03','PM002','Paid',120000.00),('P012','B012','2026-12-03','PM002','Refund',40000.00),('P013','B013','2026-12-04','PM001','Paid',450000.00),('P014','B014','2026-12-04','PM001','Paid',160000.00),('P015','B015','2026-12-04','PM001','Paid',80000.00),('P016','B016','2026-12-04','PM001','Paid',220000.00),('P017','B017','2026-12-04','PM001','Paid',150000.00),('P018','B018','2026-12-04','PM001','Refund',80000.00),('P019','B019','2026-12-04','PM001','Paid',80000.00),('P020','B020','2026-12-04','PM001','Paid',120000.00),('P021','B021','2026-12-04','PM001','Paid',30000.00),('P022','B022','2026-12-04','PM001','Paid',60000.00),('P023','B023','2026-12-04','PM001','Paid',120000.00),('P024','B024','2026-12-04','PM001','Paid',80000.00),('P025','B025','2026-12-04','PM001','Paid',80000.00),('P026','B026','2026-12-04','PM001','Paid',80000.00),('P027','B027','2026-12-04','PM001','Paid',80000.00),('P028','B028','2026-12-04','PM001','Refund',80000.00),('P029','B029','2026-12-04','PM002','Refund',80000.00),('P030','B030','2026-12-07','PM001','Refund',40000.00);
/*!40000 ALTER TABLE `payment` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `paymentmethod`
--

DROP TABLE IF EXISTS `paymentmethod`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `paymentmethod` (
  `method_Id` varchar(10) NOT NULL,
  `paymentMethod` varchar(50) NOT NULL,
  PRIMARY KEY (`method_Id`),
  UNIQUE KEY `paymentMethod_UNIQUE` (`paymentMethod`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `paymentmethod`
--

LOCK TABLES `paymentmethod` WRITE;
/*!40000 ALTER TABLE `paymentmethod` DISABLE KEYS */;
INSERT INTO `paymentmethod` VALUES ('PM001','BRIVA'),('PM002','Tunai');
/*!40000 ALTER TABLE `paymentmethod` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `time_slot`
--

DROP TABLE IF EXISTS `time_slot`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `time_slot` (
  `time_ID` varchar(10) NOT NULL,
  `start_time` time NOT NULL,
  `end_Time` time NOT NULL,
  `durasi` tinyint unsigned NOT NULL,
  PRIMARY KEY (`time_ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `time_slot`
--

LOCK TABLES `time_slot` WRITE;
/*!40000 ALTER TABLE `time_slot` DISABLE KEYS */;
INSERT INTO `time_slot` VALUES ('T001','08:00:00','09:00:00',1),('T002','09:00:00','10:00:00',1),('T003','10:00:00','11:00:00',1),('T004','11:00:00','12:00:00',1),('T005','12:00:00','13:00:00',1),('T006','13:00:00','14:00:00',1),('T007','14:00:00','15:00:00',1),('T008','15:00:00','16:00:00',1),('T009','16:00:00','17:00:00',1),('T010','17:00:00','18:00:00',1),('T011','18:00:00','19:00:00',1),('T012','19:00:00','20:00:00',1),('T013','20:00:00','21:00:00',1),('T014','21:00:00','22:00:00',1);
/*!40000 ALTER TABLE `time_slot` ENABLE KEYS */;
UNLOCK TABLES;
SET @@SESSION.SQL_LOG_BIN = @MYSQLDUMP_TEMP_LOG_BIN;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-08  1:34:42
