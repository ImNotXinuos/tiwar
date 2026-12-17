-- MySQL dump 10.15  Distrib 10.0.25-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: arg759_AlexFoxdb
-- ------------------------------------------------------
-- Server version	10.0.25-MariaDB-cll-lve

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `arena`
--

DROP TABLE IF EXISTS `arena`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `arena` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` int(11) NOT NULL DEFAULT '0',
  `opponent` int(11) NOT NULL DEFAULT '0',
  `time` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `arena`
--

LOCK TABLES `arena` WRITE;
/*!40000 ALTER TABLE `arena` DISABLE KEYS */;
INSERT INTO `arena` VALUES (1,1,0,1471866330);
/*!40000 ALTER TABLE `arena` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ban`
--

DROP TABLE IF EXISTS `ban`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ban` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` int(11) NOT NULL DEFAULT '0',
  `time` int(11) NOT NULL DEFAULT '0',
  `ip` text,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ban`
--

LOCK TABLES `ban` WRITE;
/*!40000 ALTER TABLE `ban` DISABLE KEYS */;
/*!40000 ALTER TABLE `ban` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `campaign`
--

DROP TABLE IF EXISTS `campaign`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `campaign` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `kol` int(11) NOT NULL DEFAULT '3',
  `grass` int(11) NOT NULL,
  `grass_stat` int(11) NOT NULL,
  `stone` int(11) NOT NULL,
  `stone_stat` int(11) NOT NULL,
  `udar` int(11) NOT NULL DEFAULT '9',
  `boss` int(11) NOT NULL,
  `boss_stat` int(11) NOT NULL,
  `boss_hp` int(11) NOT NULL,
  `agi` int(11) NOT NULL,
  `def` int(11) NOT NULL,
  `time` int(11) NOT NULL,
  `limit` int(11) NOT NULL,
  `user_hp` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `campaign`
--

LOCK TABLES `campaign` WRITE;
/*!40000 ALTER TABLE `campaign` DISABLE KEYS */;
INSERT INTO `campaign` VALUES (1,1,0,1,0,0,0,0,9,17,1,16591,1913,2338,1471871949,0,0);
/*!40000 ALTER TABLE `campaign` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `campaign_boss`
--

DROP TABLE IF EXISTS `campaign_boss`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `campaign_boss` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(25) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `campaign_boss`
--

LOCK TABLES `campaign_boss` WRITE;
/*!40000 ALTER TABLE `campaign_boss` DISABLE KEYS */;
INSERT INTO `campaign_boss` VALUES (1,'Орки'),(2,'Тролль'),(3,'Каменный Голум'),(4,'Древесный страж'),(5,'Летающий Ужас'),(6,'Ящерозавр'),(7,'Лесной Шаман'),(8,'Горный Великан'),(9,'Адский Вампир'),(10,'Князь Троллей'),(11,'Мифический Левиафан'),(12,'Владыка Камня'),(13,'Смертельный Шторм'),(14,'Повелитель Бури'),(15,'Каменный Ящер'),(16,'Телекинетик'),(17,'Земляной Червь'),(18,'Император Тьмы');
/*!40000 ALTER TABLE `campaign_boss` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `campaign_log`
--

DROP TABLE IF EXISTS `campaign_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `campaign_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `text` varchar(500) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `campaign_log`
--

LOCK TABLES `campaign_log` WRITE;
/*!40000 ALTER TABLE `campaign_log` DISABLE KEYS */;
INSERT INTO `campaign_log` VALUES (4,1,'Вы ударили <img src=\"/images/campaign/bot.png\" alt=\"Босс\"> Земляной Червь на 200'),(5,1,'<img src=\"/images/campaign/bot.png\" alt=\"Босс\"><span class=\"dred\"> Земляной Червь ударил Вас на 1991</span>'),(6,1,'<img src=\"/images/campaign/rip.png\" alt=\"Труп\"> <img src=\"/images/campaign/bot.png\" alt=\"Босс\"><span class=\"dred\"> Земляной Червь убил Вас</span>'),(7,1,'Вы ударили <img src=\"/images/campaign/bot.png\" alt=\"Босс\"> Земляной Червь на 209'),(8,1,'<img src=\"/images/campaign/bot.png\" alt=\"Босс\"><span class=\"dred\"> Земляной Червь ударил Вас на 2242</span>'),(9,1,'<img src=\"/images/campaign/rip.png\" alt=\"Труп\"> <img src=\"/images/campaign/bot.png\" alt=\"Босс\"><span class=\"dred\"> Земляной Червь убил Вас</span>');
/*!40000 ALTER TABLE `campaign_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cave`
--

DROP TABLE IF EXISTS `cave`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cave` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` int(11) NOT NULL DEFAULT '0',
  `dawn` enum('0','1') NOT NULL DEFAULT '0',
  `res_1` int(11) NOT NULL DEFAULT '0',
  `res_1_chanse` int(11) NOT NULL DEFAULT '0',
  `res_2` int(11) NOT NULL DEFAULT '0',
  `res_2_chanse` int(11) NOT NULL DEFAULT '0',
  `res_3` int(11) NOT NULL DEFAULT '0',
  `res_3_chanse` int(11) NOT NULL DEFAULT '0',
  `gather` int(11) NOT NULL DEFAULT '0',
  `time` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=26 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cave`
--

LOCK TABLES `cave` WRITE;
/*!40000 ALTER TABLE `cave` DISABLE KEYS */;
INSERT INTO `cave` VALUES (1,3,'0',0,13,0,7,0,23,0,0),(2,15,'1',0,0,0,0,0,0,0,1449943781),(3,23,'1',7,15,7,7,9,12,1,1449997902),(4,29,'1',6,14,8,8,4,21,1,1449985634),(5,24,'1',0,0,0,0,0,0,0,1449947043),(6,42,'1',9,11,9,9,8,3,1,1450003348),(7,47,'1',7,7,7,7,6,21,1,1449955302),(8,54,'0',0,0,0,0,0,0,0,0),(9,56,'1',0,11,0,4,0,24,0,1449974260),(10,58,'1',0,0,0,0,0,0,0,1449965101),(11,62,'1',0,21,0,2,0,15,0,1450005031),(12,65,'1',4,12,1,1,3,1,1,1450005791),(13,41,'1',1,10,5,5,1,13,1,1449985478),(14,69,'1',0,20,0,8,0,19,0,1449999597),(15,78,'1',5,20,3,3,4,6,1,1449999303),(16,76,'1',0,0,0,0,0,0,0,1449987410),(17,79,'1',0,0,0,0,0,0,0,1449988064),(18,75,'1',1,24,5,5,5,19,1,1449995419),(19,86,'1',0,0,0,0,0,0,0,1449993648),(20,89,'1',0,0,0,0,0,0,0,1449997121),(21,90,'1',0,18,0,5,0,14,0,1450004679),(22,91,'1',0,0,0,0,0,0,0,1449997967),(23,95,'1',5,24,3,3,6,6,1,1450004365),(24,93,'1',0,0,0,0,0,0,0,1450002879),(25,97,'1',0,0,0,0,0,0,0,1450003391);
/*!40000 ALTER TABLE `cave` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `chat`
--

DROP TABLE IF EXISTS `chat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `chat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` int(11) NOT NULL DEFAULT '0',
  `to` int(11) NOT NULL DEFAULT '0',
  `text` text,
  `time` int(11) NOT NULL DEFAULT '0',
  `read` enum('0','1') NOT NULL DEFAULT '0',
  `clan` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chat`
--

LOCK TABLES `chat` WRITE;
/*!40000 ALTER TABLE `chat` DISABLE KEYS */;
/*!40000 ALTER TABLE `chat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clan_invite`
--

DROP TABLE IF EXISTS `clan_invite`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `clan_invite` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `clan` int(11) NOT NULL DEFAULT '0',
  `user` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clan_invite`
--

LOCK TABLES `clan_invite` WRITE;
/*!40000 ALTER TABLE `clan_invite` DISABLE KEYS */;
/*!40000 ALTER TABLE `clan_invite` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clan_memb`
--

DROP TABLE IF EXISTS `clan_memb`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `clan_memb` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `clan` int(11) NOT NULL DEFAULT '0',
  `user` int(11) NOT NULL DEFAULT '0',
  `rank` enum('0','1','2','3','4') NOT NULL DEFAULT '0',
  `g` int(11) NOT NULL DEFAULT '0',
  `s` int(11) NOT NULL DEFAULT '0',
  `exp` int(11) NOT NULL DEFAULT '0',
  `time` int(11) NOT NULL DEFAULT '0',
  `last_update` int(11) NOT NULL DEFAULT '0',
  `v` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clan_memb`
--

LOCK TABLES `clan_memb` WRITE;
/*!40000 ALTER TABLE `clan_memb` DISABLE KEYS */;
INSERT INTO `clan_memb` VALUES (1,1,1,'4',0,0,9,1471862386,1471948786,0),(2,1,2,'0',0,0,0,1471867631,1471954031,0);
/*!40000 ALTER TABLE `clan_memb` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clan_msg`
--

DROP TABLE IF EXISTS `clan_msg`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `clan_msg` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `clan` int(11) NOT NULL DEFAULT '0',
  `user` int(11) NOT NULL DEFAULT '0',
  `text` text,
  `time` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clan_msg`
--

LOCK TABLES `clan_msg` WRITE;
/*!40000 ALTER TABLE `clan_msg` DISABLE KEYS */;
/*!40000 ALTER TABLE `clan_msg` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clan_msg_read`
--

DROP TABLE IF EXISTS `clan_msg_read`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `clan_msg_read` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `msg` int(11) NOT NULL DEFAULT '0',
  `user` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clan_msg_read`
--

LOCK TABLES `clan_msg_read` WRITE;
/*!40000 ALTER TABLE `clan_msg_read` DISABLE KEYS */;
INSERT INTO `clan_msg_read` VALUES (1,1,23),(2,1,78),(3,1,69),(4,1,75);
/*!40000 ALTER TABLE `clan_msg_read` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clan_poxod`
--

DROP TABLE IF EXISTS `clan_poxod`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `clan_poxod` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` varchar(33) NOT NULL,
  `user_id` int(11) NOT NULL,
  `clan` int(11) NOT NULL,
  `death` int(11) NOT NULL,
  `nagr` int(11) NOT NULL,
  `start` int(11) NOT NULL,
  `time` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=125 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clan_poxod`
--

LOCK TABLES `clan_poxod` WRITE;
/*!40000 ALTER TABLE `clan_poxod` DISABLE KEYS */;
INSERT INTO `clan_poxod` VALUES (123,'AlexFox',1,1,0,0,0,0),(124,'Test',2,1,0,0,0,0);
/*!40000 ALTER TABLE `clan_poxod` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clan_poxod_boss`
--

DROP TABLE IF EXISTS `clan_poxod_boss`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `clan_poxod_boss` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `clan` int(11) NOT NULL,
  `hp` int(11) NOT NULL,
  `max_hp` int(11) NOT NULL,
  `sila` int(11) NOT NULL,
  `zashita` int(11) NOT NULL,
  `nagr` int(11) NOT NULL,
  `etap` int(11) NOT NULL,
  `time` int(33) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=68 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clan_poxod_boss`
--

LOCK TABLES `clan_poxod_boss` WRITE;
/*!40000 ALTER TABLE `clan_poxod_boss` DISABLE KEYS */;
/*!40000 ALTER TABLE `clan_poxod_boss` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clan_poxod_klon`
--

DROP TABLE IF EXISTS `clan_poxod_klon`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `clan_poxod_klon` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` int(11) NOT NULL,
  `time` int(22) NOT NULL,
  `time_udar` int(22) NOT NULL,
  `death` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clan_poxod_klon`
--

LOCK TABLES `clan_poxod_klon` WRITE;
/*!40000 ALTER TABLE `clan_poxod_klon` DISABLE KEYS */;
/*!40000 ALTER TABLE `clan_poxod_klon` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clan_poxod_log`
--

DROP TABLE IF EXISTS `clan_poxod_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `clan_poxod_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` varchar(33) NOT NULL,
  `clan` int(11) NOT NULL,
  `text` text NOT NULL,
  `death` int(11) NOT NULL,
  `time` int(33) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5736 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clan_poxod_log`
--

LOCK TABLES `clan_poxod_log` WRITE;
/*!40000 ALTER TABLE `clan_poxod_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `clan_poxod_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clan_poxod_open`
--

DROP TABLE IF EXISTS `clan_poxod_open`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `clan_poxod_open` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `clan` int(11) NOT NULL,
  `start` int(11) NOT NULL,
  `nagr` int(11) NOT NULL,
  `time` int(22) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=86 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clan_poxod_open`
--

LOCK TABLES `clan_poxod_open` WRITE;
/*!40000 ALTER TABLE `clan_poxod_open` DISABLE KEYS */;
INSERT INTO `clan_poxod_open` VALUES (1,0,1,0,0);
/*!40000 ALTER TABLE `clan_poxod_open` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clans`
--

DROP TABLE IF EXISTS `clans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `clans` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `gerb` int(11) NOT NULL DEFAULT '0',
  `level` int(11) NOT NULL DEFAULT '1',
  `exp` int(11) NOT NULL DEFAULT '0',
  `g` int(11) NOT NULL DEFAULT '0',
  `s` int(11) NOT NULL DEFAULT '0',
  `r` enum('0','1') NOT NULL DEFAULT '0',
  `rank_for_invite` enum('0','1','2','3','4') NOT NULL DEFAULT '0',
  `rank_for_delete` enum('0','1','2','3','4') NOT NULL DEFAULT '0',
  `built_1` int(11) NOT NULL DEFAULT '0',
  `built_2` int(11) NOT NULL DEFAULT '0',
  `built_2_time` int(11) NOT NULL DEFAULT '0',
  `built_3` int(11) NOT NULL DEFAULT '0',
  `built_3_time` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clans`
--

LOCK TABLES `clans` WRITE;
/*!40000 ALTER TABLE `clans` DISABLE KEYS */;
INSERT INTO `clans` VALUES (1,'Тест',0,1,9,0,0,'0','0','0',0,0,0,0,0);
/*!40000 ALTER TABLE `clans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coliseum`
--

DROP TABLE IF EXISTS `coliseum`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `coliseum` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `start` enum('0','1') NOT NULL DEFAULT '0',
  `end` enum('0','1') NOT NULL DEFAULT '0',
  `time` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coliseum`
--

LOCK TABLES `coliseum` WRITE;
/*!40000 ALTER TABLE `coliseum` DISABLE KEYS */;
INSERT INTO `coliseum` VALUES (1,'0','0',1471862571);
/*!40000 ALTER TABLE `coliseum` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coliseum_log`
--

DROP TABLE IF EXISTS `coliseum_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `coliseum_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `battle` int(11) NOT NULL DEFAULT '0',
  `user` int(11) NOT NULL DEFAULT '0',
  `text` text,
  `show` int(11) NOT NULL DEFAULT '0',
  `object` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coliseum_log`
--

LOCK TABLES `coliseum_log` WRITE;
/*!40000 ALTER TABLE `coliseum_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `coliseum_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coliseum_member`
--

DROP TABLE IF EXISTS `coliseum_member`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `coliseum_member` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `battle` int(11) NOT NULL DEFAULT '0',
  `user` int(11) NOT NULL DEFAULT '0',
  `object` int(11) NOT NULL DEFAULT '0',
  `kills` int(11) NOT NULL DEFAULT '0',
  `time` int(11) NOT NULL DEFAULT '0',
  `exit` enum('0','1') NOT NULL DEFAULT '0',
  `dead` enum('0','1') NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coliseum_member`
--

LOCK TABLES `coliseum_member` WRITE;
/*!40000 ALTER TABLE `coliseum_member` DISABLE KEYS */;
/*!40000 ALTER TABLE `coliseum_member` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `complects`
--

DROP TABLE IF EXISTS `complects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `complects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quality` enum('0','1','2','3','4','5','6') NOT NULL DEFAULT '0',
  `name` varchar(100) DEFAULT NULL,
  `w_1` int(11) NOT NULL DEFAULT '0',
  `w_2` int(11) NOT NULL DEFAULT '0',
  `w_3` int(11) NOT NULL DEFAULT '0',
  `w_4` int(11) NOT NULL DEFAULT '0',
  `w_5` int(11) NOT NULL DEFAULT '0',
  `w_6` int(11) NOT NULL DEFAULT '0',
  `w_7` int(11) NOT NULL DEFAULT '0',
  `w_8` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=54 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `complects`
--

LOCK TABLES `complects` WRITE;
/*!40000 ALTER TABLE `complects` DISABLE KEYS */;
INSERT INTO `complects` VALUES (1,'1','Комплект воина',9,10,11,12,13,14,15,16),(36,'0','',0,0,0,0,0,0,0,0),(37,'3','Комплект стервятника',105,106,107,108,109,110,111,112),(34,'0','',0,0,0,0,0,0,0,0),(35,'3','Комплект паладина',81,82,83,84,85,86,87,88),(32,'0','',0,0,0,0,0,0,0,0),(33,'3','Комплект зверобоя',57,58,59,60,61,62,63,64),(30,'0','',0,0,0,0,0,0,0,0),(31,'3','Комплект возмездия',49,50,51,52,53,54,55,56),(28,'0','',0,0,0,0,0,0,0,0),(29,'3','Комплект ветерана',41,42,43,44,45,46,47,48),(26,'0','',0,0,0,0,0,0,0,0),(27,'2','Комплект рыцаря',73,74,75,76,77,78,79,80),(24,'0','',0,0,0,0,0,0,0,0),(25,'2','Комплект искателя',65,66,67,68,69,70,71,72),(22,'0','',0,0,0,0,0,0,0,0),(23,'2','Комплект ассасина',33,34,35,36,37,38,39,40),(21,'1','Комплект охотника',25,26,27,28,29,30,31,32),(20,'1','Комплект ополченца',17,18,19,20,21,22,23,24),(38,'0','',0,0,0,0,0,0,0,0),(39,'3','Комплект стойкости',113,114,115,116,117,118,119,120),(40,'0','',0,0,0,0,0,0,0,0),(41,'4','Комплект призрака',89,90,91,92,93,94,95,96),(42,'4','Комплект скалы',97,98,99,100,101,102,103,104),(43,'4','Комплект страха',121,122,123,124,125,126,127,128),(44,'4','Комплект атакера',129,130,131,132,133,134,135,136),(45,'5','Комплект мстителя',202,203,204,205,206,207,208,209),(46,'5','Комплект инквизитора',186,187,188,189,190,191,192,193),(47,'5','Комплект хранителя',194,195,196,197,198,199,200,201),(48,'5','Комплект избранного',178,179,180,181,182,183,184,185),(49,'4','Комплект гладиатора',137,138,139,140,141,142,143,144),(50,'4','Комплект элиты',145,146,147,148,149,150,151,152),(51,'4','Комплект молотобоя',161,162,163,164,165,166,167,168),(52,'0','',0,0,0,0,0,0,0,0),(53,'5','Комплект палача',210,211,212,213,214,215,216,217);
/*!40000 ALTER TABLE `complects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contacts` (
  `user` int(11) NOT NULL DEFAULT '0',
  `ho` int(11) NOT NULL DEFAULT '0',
  `time` int(11) NOT NULL DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contacts`
--

LOCK TABLES `contacts` WRITE;
/*!40000 ALTER TABLE `contacts` DISABLE KEYS */;
INSERT INTO `contacts` VALUES (3,2,1449930955),(2,3,1449930955),(3,5,1449931251),(5,3,1449931251),(3,6,1449931320),(6,3,1449931320),(3,15,1449945054),(15,3,1449945054),(26,24,1449942935),(24,26,1449942935),(24,23,1449944245),(23,24,1449944245),(23,29,1449983242),(29,23,1449983242),(41,29,1449949192),(29,41,1449949192),(43,44,1449951003),(44,43,1449951003),(29,1,1449950962),(1,29,1449950962),(29,13,1449951271),(13,29,1449951271),(29,43,1449953622),(43,29,1449953622),(29,44,1449953964),(44,29,1449953964),(47,29,1449982875),(29,47,1449982875),(54,1,1449959010),(1,54,1449959010),(54,56,1449961183),(56,54,1449961183),(54,58,1449964120),(58,54,1449964120),(62,1,1449971337),(1,62,1449971337),(62,56,1449973566),(56,62,1449973566),(41,62,1449978923),(62,41,1449978923),(3,41,1449979831),(41,3,1449979831),(23,65,1449980845),(65,23,1449980845),(23,62,1449980801),(62,23,1449980801),(23,41,1449980849),(41,23,1449980849),(41,65,1449993363),(65,41,1449993363),(23,3,1449984449),(3,23,1449984449),(23,42,1449983632),(42,23,1449983632),(76,43,1449986048),(43,76,1449986048),(23,69,1449989915),(69,23,1449989915),(23,78,1449987380),(78,23,1449987380),(84,1,1449988581),(1,84,1449988581),(23,82,1449989813),(82,23,1449989813),(86,69,1449992345),(69,86,1449992345),(75,1,1449993036),(1,75,1449993036),(65,1,1449994326),(1,65,1449994326),(42,29,1449994651),(29,42,1449994651),(23,89,1449995299),(89,23,1449995299),(89,1,1449995757),(1,89,1449995757),(69,42,1450001501),(42,69,1450001501),(42,90,1450002281),(90,42,1450002281),(93,1,1450001545),(1,93,1450001545),(97,93,1450002389),(93,97,1450002389),(97,90,1450002567),(90,97,1450002567),(97,42,1450002423),(42,97,1450002423),(65,97,1450004051),(97,65,1450004051),(62,90,1450003619),(90,62,1450003619),(41,44,1450004015),(44,41,1450004015);
/*!40000 ALTER TABLE `contacts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dragonEvent`
--

DROP TABLE IF EXISTS `dragonEvent`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `dragonEvent` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `start` int(11) NOT NULL DEFAULT '0',
  `end` int(11) NOT NULL DEFAULT '0',
  `time` int(11) NOT NULL DEFAULT '0',
  `dragon` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=1397 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dragonEvent`
--

LOCK TABLES `dragonEvent` WRITE;
/*!40000 ALTER TABLE `dragonEvent` DISABLE KEYS */;
INSERT INTO `dragonEvent` VALUES (1396,0,0,1471872644,15000000);
/*!40000 ALTER TABLE `dragonEvent` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dragonEventLog`
--

DROP TABLE IF EXISTS `dragonEventLog`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `dragonEventLog` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `event_id` int(11) NOT NULL DEFAULT '0',
  `text` text,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=93 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dragonEventLog`
--

LOCK TABLES `dragonEventLog` WRITE;
/*!40000 ALTER TABLE `dragonEventLog` DISABLE KEYS */;
/*!40000 ALTER TABLE `dragonEventLog` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dragonEventMemb`
--

DROP TABLE IF EXISTS `dragonEventMemb`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `dragonEventMemb` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `event_id` int(11) NOT NULL DEFAULT '0',
  `user_id` int(11) NOT NULL DEFAULT '0',
  `hp` int(11) NOT NULL DEFAULT '0',
  `opponent` int(11) NOT NULL DEFAULT '0',
  `lastAttack` int(11) NOT NULL DEFAULT '0',
  `dragon` int(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2344 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dragonEventMemb`
--

LOCK TABLES `dragonEventMemb` WRITE;
/*!40000 ALTER TABLE `dragonEventMemb` DISABLE KEYS */;
INSERT INTO `dragonEventMemb` VALUES (2343,1396,1,20,0,0,0);
/*!40000 ALTER TABLE `dragonEventMemb` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `duel`
--

DROP TABLE IF EXISTS `duel`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `duel` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` int(11) NOT NULL DEFAULT '0',
  `opponent` int(11) NOT NULL DEFAULT '0',
  `time` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `duel`
--

LOCK TABLES `duel` WRITE;
/*!40000 ALTER TABLE `duel` DISABLE KEYS */;
INSERT INTO `duel` VALUES (1,1,0,0);
/*!40000 ALTER TABLE `duel` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `farm`
--

DROP TABLE IF EXISTS `farm`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `farm` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` int(11) NOT NULL DEFAULT '0',
  `h` int(11) NOT NULL DEFAULT '0',
  `time` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=25 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `farm`
--

LOCK TABLES `farm` WRITE;
/*!40000 ALTER TABLE `farm` DISABLE KEYS */;
INSERT INTO `farm` VALUES (1,3,0,0),(2,15,1,1449946393),(3,23,3,1449995754),(4,29,3,1449993637),(5,24,1,1449949477),(6,45,1,1449954407),(7,44,0,0),(8,47,2,1449961941),(9,56,4,1449987418),(10,58,2,1449970969),(11,62,0,0),(12,65,3,1450004702),(13,42,4,1450014304),(14,76,1,1449989680),(15,78,2,1450002311),(16,79,1,1449991437),(17,69,4,1450012621),(18,82,0,0),(19,75,3,1450005538),(20,90,4,1450017492),(21,93,2,1450008718),(22,95,1,1450005388),(23,97,2,1450009488),(24,1,3,1471874441);
/*!40000 ALTER TABLE `farm` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `forum_comments`
--

DROP TABLE IF EXISTS `forum_comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `forum_comments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `topic` int(11) NOT NULL DEFAULT '0',
  `user` int(11) NOT NULL DEFAULT '0',
  `to` int(11) NOT NULL DEFAULT '0',
  `text` text,
  `time` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `forum_comments`
--

LOCK TABLES `forum_comments` WRITE;
/*!40000 ALTER TABLE `forum_comments` DISABLE KEYS */;
/*!40000 ALTER TABLE `forum_comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `forum_sub`
--

DROP TABLE IF EXISTS `forum_sub`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `forum_sub` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `access` enum('0','1','2') NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `forum_sub`
--

LOCK TABLES `forum_sub` WRITE;
/*!40000 ALTER TABLE `forum_sub` DISABLE KEYS */;
INSERT INTO `forum_sub` VALUES (2,'Помощь/FAQ','0'),(3,'Общение','0'),(4,'Жалобы/Предложения','0'),(5,'Оплата','0'),(6,'Ошибки/Баги/Дыры','0'),(7,'Асура','0'),(8,'Борея','0'),(1,'news','2');
/*!40000 ALTER TABLE `forum_sub` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `forum_topic`
--

DROP TABLE IF EXISTS `forum_topic`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `forum_topic` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sub` int(11) NOT NULL DEFAULT '0',
  `close` enum('0','1') NOT NULL DEFAULT '0',
  `stick` enum('0','1') NOT NULL DEFAULT '0',
  `user` int(11) NOT NULL DEFAULT '0',
  `name` varchar(100) DEFAULT NULL,
  `text` text,
  `time` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `forum_topic`
--

LOCK TABLES `forum_topic` WRITE;
/*!40000 ALTER TABLE `forum_topic` DISABLE KEYS */;
INSERT INTO `forum_topic` VALUES (1,2,'0','0',3,'test','dadada',1449934965),(2,9,'0','0',1,'Игра запущена!','Игра запущена в режиме бета тестирования ! :)',1471872924),(3,1,'0','0',1,'Gfffgg','Fgfggg',1471873189),(4,1,'0','0',1,'Ghcvy','Yfucyv',1471873783),(5,1,'0','0',1,'Тест','Тестирую',1471873954),(6,1,'0','0',1,'Кпкркрк','О',1471874292),(7,1,'0','0',1,'Ооо','Ррр',1471874589),(8,1,'0','0',1,'Ff','Gh',1471874964),(9,1,'0','0',1,'Ggg','Ff',1471875260),(10,1,'0','0',1,'Fff','Fffff',1471875316),(11,1,'0','0',1,'Ggg','Ggghh',1471875803);
/*!40000 ALTER TABLE `forum_topic` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inv`
--

DROP TABLE IF EXISTS `inv`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inv` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` int(11) NOT NULL DEFAULT '0',
  `item` int(11) NOT NULL DEFAULT '0',
  `quality` enum('0','1','2','3','4','5','6') NOT NULL DEFAULT '0',
  `bonus` int(11) NOT NULL DEFAULT '0',
  `smith` int(11) NOT NULL DEFAULT '0',
  `equip` enum('0','1') NOT NULL DEFAULT '0',
  `new` enum('0','1') NOT NULL DEFAULT '0',
  `rune` enum('0','1','2','3','4','5') NOT NULL DEFAULT '0',
  `_str` int(11) NOT NULL DEFAULT '0',
  `_vit` int(11) NOT NULL DEFAULT '0',
  `_agi` int(11) NOT NULL DEFAULT '0',
  `_def` int(11) NOT NULL DEFAULT '0',
  `place` enum('0','1') NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=707 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inv`
--

LOCK TABLES `inv` WRITE;
/*!40000 ALTER TABLE `inv` DISABLE KEYS */;
INSERT INTO `inv` VALUES (1,3,78,'2',10,0,'0','1','0',45,45,45,45,'0'),(2,3,15,'1',5,0,'0','1','0',31,31,31,31,'0'),(3,3,20,'1',5,0,'0','1','0',31,31,31,31,'0'),(4,3,33,'2',10,0,'0','1','0',45,45,45,45,'0'),(5,3,22,'1',5,0,'1','1','0',31,31,31,31,'0'),(6,3,64,'2',10,0,'0','1','0',52,52,52,52,'0'),(7,12,78,'2',10,0,'0','0','0',45,45,45,45,'0'),(8,12,27,'1',5,0,'0','0','0',31,31,31,31,'0'),(9,15,79,'2',10,0,'1','1','0',45,45,45,45,'0'),(10,15,73,'2',10,0,'1','1','0',45,45,45,45,'0'),(11,15,31,'1',5,0,'0','1','0',31,31,31,31,'0'),(407,76,12,'1',5,0,'0','1','0',31,31,31,31,'0'),(13,3,9,'0',5,0,'0','1','0',31,31,31,31,'0'),(14,3,10,'0',5,0,'0','1','0',31,31,31,31,'0'),(15,3,11,'0',5,0,'0','1','0',31,31,31,31,'0'),(16,3,12,'0',5,0,'0','1','0',31,31,31,31,'0'),(17,3,13,'0',5,0,'0','1','0',31,31,31,31,'0'),(18,3,14,'0',5,0,'0','1','0',31,31,31,31,'0'),(19,3,15,'0',5,0,'0','1','0',31,31,31,31,'0'),(20,3,16,'0',5,0,'0','1','0',31,31,31,31,'0'),(21,3,14,'1',5,0,'0','0','0',31,31,31,31,'0'),(22,27,178,'0',38,0,'1','1','5',1568,568,568,568,'0'),(23,27,179,'0',10,0,'1','1','5',120,1120,120,120,'0'),(24,27,180,'0',10,0,'1','1','5',120,120,120,1120,'0'),(25,27,181,'0',10,0,'1','1','5',120,120,1120,120,'0'),(26,27,182,'0',10,0,'1','1','5',1120,120,120,120,'0'),(27,27,183,'0',10,0,'1','1','5',1120,120,120,120,'0'),(28,27,184,'0',10,0,'1','1','5',120,120,120,1120,'0'),(29,27,185,'0',10,0,'1','1','5',120,1120,120,120,'0'),(30,28,36,'2',10,0,'0','0','5',45,45,1045,45,'0'),(31,28,14,'1',5,0,'0','0','1',106,31,31,31,'0'),(32,23,186,'0',50,1,'1','1','5',1784,784,784,784,'0'),(33,23,187,'0',50,1,'1','1','5',784,1784,784,784,'0'),(34,23,188,'0',50,0,'1','1','5',760,760,760,1760,'0'),(35,23,189,'0',50,0,'1','1','5',760,760,1760,760,'0'),(36,23,190,'0',50,0,'1','1','5',1760,760,760,760,'0'),(37,23,191,'0',50,0,'1','1','5',1760,760,760,760,'0'),(38,23,192,'0',50,0,'1','1','5',760,760,760,1760,'0'),(39,23,193,'0',50,0,'1','1','5',760,1760,760,760,'0'),(40,29,186,'0',50,0,'1','1','5',1760,760,760,760,'0'),(41,29,187,'0',50,0,'1','1','5',760,1760,760,760,'0'),(42,29,188,'0',50,0,'1','1','5',760,760,760,1760,'0'),(43,29,189,'0',50,0,'1','1','5',760,760,1760,760,'0'),(44,29,190,'0',50,0,'1','1','5',1760,760,760,760,'0'),(45,29,191,'0',50,0,'1','1','5',1760,760,760,760,'0'),(46,29,192,'0',50,0,'1','1','5',760,760,760,1760,'0'),(47,29,193,'0',50,0,'1','1','5',760,1760,760,760,'0'),(386,76,186,'0',10,0,'1','1','5',1120,120,120,120,'0'),(439,78,180,'0',50,0,'1','1','5',760,760,760,1760,'0'),(440,78,181,'0',50,0,'1','1','5',760,760,1760,760,'0'),(441,78,182,'0',50,0,'1','1','5',1760,760,760,760,'0'),(437,78,178,'0',50,0,'1','1','5',1760,760,760,760,'0'),(451,82,178,'0',50,0,'1','1','5',1760,760,760,760,'0'),(413,69,181,'5',50,0,'1','1','5',760,760,1760,760,'0'),(412,69,180,'5',50,0,'1','1','5',760,760,760,1760,'0'),(388,76,188,'0',10,0,'1','1','5',120,120,120,1120,'0'),(58,24,178,'0',50,0,'1','1','5',1760,760,760,760,'0'),(59,24,179,'0',50,0,'1','1','5',760,1760,760,760,'0'),(60,24,180,'0',50,0,'1','1','5',760,760,760,1760,'0'),(61,24,181,'0',50,0,'1','1','5',760,760,1760,760,'0'),(62,24,182,'0',50,0,'1','1','5',1760,760,760,760,'0'),(63,24,183,'0',50,0,'1','1','5',1760,760,760,760,'0'),(64,24,184,'0',50,0,'1','1','5',760,760,760,1760,'0'),(65,24,185,'0',50,0,'1','1','5',760,1760,760,760,'0'),(405,76,71,'2',10,0,'0','1','0',45,45,45,45,'0'),(389,76,189,'0',10,0,'1','1','5',120,120,1120,120,'0'),(391,76,191,'0',10,0,'1','1','5',1120,120,120,120,'0'),(387,76,187,'0',50,0,'1','1','5',760,1760,760,760,'0'),(406,76,14,'1',5,0,'0','1','0',31,31,31,31,'0'),(411,69,179,'5',50,0,'1','1','5',760,1760,760,760,'0'),(392,76,192,'0',10,0,'1','1','5',120,120,120,1120,'0'),(394,76,19,'1',5,0,'0','1','0',31,31,31,31,'0'),(393,76,193,'0',10,0,'1','1','5',120,1120,120,120,'0'),(454,82,181,'0',50,0,'1','1','5',760,760,1760,760,'0'),(452,82,179,'0',50,0,'1','1','5',760,1760,760,760,'0'),(453,82,180,'0',50,0,'1','1','5',760,760,760,1760,'0'),(99,42,194,'0',50,0,'1','1','5',1760,760,760,760,'0'),(98,24,75,'2',10,0,'0','0','0',45,45,45,45,'0'),(101,42,196,'0',50,0,'1','1','5',760,760,760,1760,'0'),(102,42,197,'0',50,0,'1','1','5',760,760,1760,760,'0'),(100,42,195,'0',50,0,'1','1','5',760,1760,760,760,'0'),(103,42,198,'0',50,0,'1','1','5',1760,760,760,760,'0'),(104,42,199,'0',50,1,'1','1','5',1784,784,784,784,'0'),(108,45,202,'0',10,0,'1','1','5',1120,120,120,120,'0'),(105,42,200,'0',50,0,'1','1','5',760,760,760,1760,'0'),(106,42,201,'0',50,0,'1','1','5',760,1760,760,760,'0'),(390,76,190,'0',10,0,'1','1','5',1120,120,120,120,'0'),(109,45,203,'0',10,0,'0','1','5',120,1120,120,120,'1'),(110,45,204,'0',10,0,'0','1','5',120,120,120,1120,'1'),(111,45,205,'0',10,0,'0','1','5',120,120,1120,120,'1'),(112,45,206,'0',10,0,'1','1','5',1120,120,120,120,'0'),(113,45,207,'0',10,0,'1','1','5',1120,120,120,120,'0'),(114,45,208,'0',10,0,'1','1','5',120,120,120,1120,'0'),(115,45,209,'0',10,0,'1','1','5',120,1120,120,120,'0'),(116,45,186,'0',10,0,'0','1','5',1120,120,120,120,'1'),(117,45,187,'0',10,0,'1','1','5',120,1120,120,120,'0'),(118,45,188,'0',10,0,'1','1','5',120,120,120,1120,'0'),(119,45,189,'0',27,0,'1','1','5',392,392,1392,392,'0'),(120,45,190,'0',10,0,'0','1','0',120,120,120,120,'1'),(121,45,191,'0',10,0,'0','1','0',120,120,120,120,'1'),(122,45,192,'0',10,0,'0','1','0',120,120,120,120,'1'),(123,45,193,'0',10,0,'0','1','5',120,1120,120,120,'1'),(124,45,17,'1',5,0,'0','1','0',31,31,31,31,'1'),(125,45,27,'1',5,0,'0','1','0',31,31,31,31,'1'),(126,45,21,'1',5,0,'0','1','0',31,31,31,31,'1'),(127,43,194,'0',50,0,'1','1','5',1760,760,760,760,'0'),(128,43,195,'0',50,0,'1','1','5',760,1760,760,760,'0'),(129,43,196,'0',50,0,'1','1','5',760,760,760,1760,'0'),(130,43,197,'0',50,0,'1','1','5',760,760,1760,760,'0'),(131,43,198,'0',50,0,'1','1','5',1760,760,760,760,'0'),(132,43,199,'0',50,0,'1','1','5',1760,760,760,760,'0'),(133,43,200,'0',50,0,'1','1','5',760,760,760,1760,'0'),(134,43,201,'0',50,0,'1','1','5',760,1760,760,760,'0'),(135,44,194,'0',50,1,'0','1','5',1784,784,784,784,'1'),(136,44,195,'0',50,0,'1','1','5',760,1760,760,760,'1'),(137,44,196,'0',50,0,'1','1','5',760,760,760,1760,'1'),(138,44,197,'0',50,0,'1','1','5',760,760,1760,760,'1'),(139,44,198,'0',50,0,'1','1','5',1760,760,760,760,'1'),(140,44,199,'0',50,0,'1','1','5',1760,760,760,760,'1'),(141,44,200,'0',50,0,'1','1','5',760,760,760,1760,'1'),(142,44,201,'0',50,0,'1','1','5',760,1760,760,760,'1'),(143,44,68,'2',10,0,'0','1','0',45,45,45,45,'0'),(144,44,79,'2',10,0,'0','1','0',45,45,45,45,'0'),(145,43,37,'2',10,0,'0','1','0',45,45,45,45,'0'),(146,44,69,'2',10,0,'0','1','0',45,45,45,45,'0'),(147,44,74,'2',10,0,'0','1','0',45,45,45,45,'0'),(148,43,69,'2',10,0,'0','1','0',45,45,45,45,'0'),(149,43,37,'2',10,0,'0','1','0',45,45,45,45,'0'),(150,43,27,'1',5,0,'0','1','0',31,31,31,31,'0'),(151,44,19,'1',5,0,'0','1','0',31,31,31,31,'0'),(152,43,9,'1',5,0,'0','1','0',31,31,31,31,'0'),(153,43,39,'2',10,0,'0','1','0',45,45,45,45,'0'),(189,47,76,'2',10,0,'0','0','0',45,45,45,45,'0'),(155,43,77,'2',10,0,'0','1','0',45,45,45,45,'0'),(156,43,76,'2',10,0,'0','1','0',45,45,45,45,'0'),(157,43,19,'1',5,0,'0','1','0',31,31,31,31,'0'),(158,43,31,'1',5,0,'0','1','0',31,31,31,31,'0'),(159,43,25,'1',5,0,'0','1','0',31,31,31,31,'0'),(160,44,69,'2',10,0,'0','1','0',45,45,45,45,'0'),(161,47,214,'5',50,0,'1','1','5',1760,760,760,760,'0'),(162,47,196,'5',50,0,'1','1','5',760,760,760,1760,'0'),(163,47,201,'5',50,0,'1','1','5',760,1760,760,760,'0'),(164,47,186,'5',50,0,'1','1','5',1760,760,760,760,'0'),(165,47,191,'5',50,0,'1','1','5',1760,760,760,760,'0'),(166,41,186,'0',50,1,'1','1','5',1784,784,784,784,'0'),(167,41,187,'0',50,0,'1','1','5',760,1760,760,760,'0'),(168,41,188,'0',50,0,'1','1','5',760,760,760,1760,'0'),(169,41,189,'0',50,0,'1','1','5',760,760,1760,760,'0'),(170,41,190,'0',50,0,'1','1','5',1760,760,760,760,'0'),(171,41,191,'0',50,0,'1','1','5',1760,760,760,760,'0'),(172,41,192,'0',50,0,'1','1','5',760,760,760,1760,'0'),(173,41,193,'0',50,0,'1','1','5',760,1760,760,760,'0'),(174,47,181,'5',50,0,'1','1','5',760,760,1760,760,'0'),(175,47,184,'5',50,0,'1','1','5',760,760,760,1760,'0'),(176,47,203,'5',50,0,'1','1','5',760,1760,760,760,'0'),(177,50,68,'2',10,0,'0','0','0',45,45,45,45,'0'),(178,44,28,'1',5,0,'0','1','0',31,31,31,31,'0'),(179,44,31,'1',5,0,'0','1','0',31,31,31,31,'0'),(180,44,10,'1',5,0,'0','1','0',31,31,31,31,'0'),(190,47,34,'2',10,0,'0','0','0',45,45,45,45,'0'),(182,47,27,'1',5,0,'0','0','0',31,31,31,31,'0'),(183,47,25,'1',5,0,'0','0','0',31,31,31,31,'0'),(184,47,18,'1',5,0,'0','0','0',31,31,31,31,'0'),(185,51,22,'1',5,0,'0','0','0',31,31,31,31,'0'),(186,51,13,'1',5,0,'0','0','0',31,31,31,31,'0'),(187,51,31,'1',5,0,'0','0','0',31,31,31,31,'0'),(188,51,13,'1',5,0,'0','0','0',31,31,31,31,'0'),(191,47,38,'2',10,0,'0','0','0',45,45,45,45,'0'),(192,47,71,'2',10,0,'0','0','0',45,45,45,45,'0'),(193,47,20,'1',5,0,'0','0','0',31,31,31,31,'0'),(194,47,70,'2',10,0,'0','0','0',45,45,45,45,'0'),(195,47,20,'1',5,0,'0','0','0',31,31,31,31,'0'),(196,47,80,'2',10,0,'0','0','0',45,45,45,45,'0'),(197,41,18,'1',5,0,'0','1','0',31,31,31,31,'0'),(198,41,11,'1',5,0,'0','1','0',31,31,31,31,'0'),(199,41,72,'2',10,0,'0','1','0',45,45,45,45,'0'),(200,41,73,'2',10,0,'0','1','0',45,45,45,45,'0'),(201,41,9,'1',5,0,'0','1','0',31,31,31,31,'0'),(202,41,37,'2',10,0,'0','1','0',45,45,45,45,'0'),(203,41,28,'1',5,0,'0','1','0',31,31,31,31,'0'),(204,41,39,'2',10,0,'0','1','0',45,45,45,45,'0'),(205,41,24,'1',5,0,'0','1','0',31,31,31,31,'0'),(206,41,69,'2',10,0,'0','1','0',45,45,45,45,'0'),(207,41,80,'2',10,0,'0','1','0',45,45,45,45,'0'),(216,56,186,'0',50,0,'1','1','5',1760,760,760,760,'1'),(217,56,187,'0',50,0,'1','1','5',760,1760,760,760,'1'),(218,56,188,'0',50,0,'1','1','5',760,760,760,1760,'1'),(229,54,217,'5',10,0,'1','1','0',120,120,120,120,'0'),(220,56,190,'0',50,0,'1','1','5',1760,760,760,760,'1'),(221,56,191,'0',50,0,'1','1','5',1760,760,760,760,'1'),(222,56,192,'0',50,0,'1','1','5',760,760,760,1760,'1'),(223,56,193,'0',50,0,'1','1','5',760,1760,760,760,'1'),(224,54,178,'5',10,0,'1','1','0',120,120,120,120,'0'),(225,54,195,'5',10,0,'1','1','0',120,120,120,120,'0'),(226,54,196,'5',10,0,'1','1','0',120,120,120,120,'0'),(227,54,206,'5',10,0,'1','1','0',120,120,120,120,'0'),(228,54,207,'5',10,0,'1','1','0',120,120,120,120,'0'),(230,56,189,'5',50,0,'1','1','5',760,760,1760,760,'1'),(231,54,184,'5',10,0,'1','1','0',120,120,120,120,'0'),(232,54,181,'5',50,0,'1','1','5',760,760,1760,760,'0'),(233,56,78,'2',10,0,'0','1','0',45,45,45,45,'0'),(234,56,25,'1',5,0,'0','1','0',31,31,31,31,'0'),(235,56,66,'2',10,0,'0','1','0',45,45,45,45,'0'),(236,56,37,'2',10,0,'0','1','0',45,45,45,45,'0'),(237,54,75,'2',10,0,'0','1','0',45,45,45,45,'0'),(238,54,69,'2',10,0,'0','1','0',45,45,45,45,'0'),(239,56,67,'2',10,0,'0','1','0',45,45,45,45,'0'),(240,58,202,'0',50,0,'1','1','5',1760,760,760,760,'0'),(241,58,203,'0',18,0,'1','1','5',248,1248,248,248,'0'),(242,58,204,'0',10,0,'1','1','5',120,120,120,1120,'0'),(243,58,205,'0',10,0,'1','1','5',120,120,1120,120,'0'),(244,58,206,'0',10,0,'1','1','5',1120,120,120,120,'0'),(245,58,207,'0',10,0,'1','1','5',1120,120,120,120,'0'),(246,58,208,'0',10,0,'1','1','5',120,120,120,1120,'0'),(247,58,209,'0',10,0,'1','1','5',120,1120,120,120,'0'),(248,56,39,'2',10,0,'0','1','0',45,45,45,45,'0'),(249,56,26,'1',5,0,'0','1','0',31,31,31,31,'0'),(250,56,69,'2',10,0,'0','1','0',45,45,45,45,'0'),(251,58,39,'2',10,0,'0','1','0',45,45,45,45,'0'),(252,56,30,'1',5,0,'0','1','0',31,31,31,31,'0'),(253,58,75,'2',10,0,'0','1','0',45,45,45,45,'0'),(254,58,74,'2',10,0,'0','1','0',45,45,45,45,'0'),(255,56,70,'2',10,0,'0','1','0',45,45,45,45,'0'),(256,58,20,'1',5,0,'0','1','0',31,31,31,31,'0'),(257,56,72,'2',10,0,'0','1','0',45,45,45,45,'0'),(258,58,22,'1',5,0,'0','1','0',31,31,31,31,'0'),(260,56,25,'1',5,0,'0','1','0',31,31,31,31,'0'),(261,56,71,'2',10,0,'0','1','0',45,45,45,45,'0'),(262,56,37,'2',10,0,'0','1','0',45,45,45,45,'0'),(263,56,35,'2',10,0,'0','1','0',45,45,45,45,'0'),(264,56,71,'2',10,0,'0','1','0',45,45,45,45,'0'),(265,56,68,'2',10,0,'0','1','0',45,45,45,45,'0'),(266,56,73,'2',10,0,'0','1','0',45,45,45,45,'0'),(267,56,67,'2',10,0,'0','1','0',45,45,45,45,'0'),(268,61,28,'1',5,0,'0','1','0',31,31,31,31,'0'),(269,61,34,'2',10,0,'0','1','0',45,45,45,45,'0'),(270,61,74,'2',10,0,'0','0','0',45,45,45,45,'0'),(271,61,22,'1',5,0,'0','0','0',31,31,31,31,'0'),(272,61,10,'1',5,0,'0','0','0',31,31,31,31,'0'),(273,61,21,'1',5,0,'0','0','0',31,31,31,31,'0'),(303,62,200,'0',50,1,'1','1','5',784,784,784,1784,'0'),(298,62,195,'0',50,1,'1','1','5',784,1784,784,784,'0'),(299,62,196,'0',50,1,'1','1','5',784,784,784,1784,'0'),(327,65,125,'0',10,0,'0','1','5',1060,60,60,60,'1'),(364,65,65,'2',10,0,'0','1','0',45,45,45,45,'0'),(365,65,26,'1',5,0,'0','1','0',31,31,31,31,'0'),(300,62,197,'0',50,1,'1','1','5',784,784,1784,784,'0'),(323,65,121,'0',10,0,'0','1','5',1060,60,60,60,'1'),(324,65,122,'0',10,0,'0','1','5',60,1060,60,60,'1'),(302,62,199,'0',50,1,'1','1','5',1784,784,784,784,'0'),(301,62,198,'0',50,1,'1','1','5',1784,784,784,784,'0'),(297,62,194,'0',50,1,'1','1','5',1784,784,784,784,'0'),(326,65,124,'0',10,0,'0','1','5',60,60,1060,60,'0'),(328,65,126,'0',10,0,'0','1','5',1060,60,60,60,'1'),(304,62,201,'0',50,0,'1','1','5',760,1760,760,760,'0'),(329,65,127,'0',10,0,'0','1','5',60,60,60,1060,'0'),(330,65,128,'0',10,0,'0','1','5',60,1060,60,60,'1'),(366,65,34,'2',10,0,'0','1','0',45,45,45,45,'0'),(695,90,24,'1',5,0,'0','1','0',31,31,31,31,'0'),(691,97,37,'2',10,0,'0','0','0',45,45,45,45,'0'),(370,65,178,'0',50,0,'1','1','5',1760,760,760,760,'0'),(371,65,179,'0',50,0,'1','1','5',760,1760,760,760,'0'),(372,65,180,'0',50,0,'1','1','5',760,760,760,1760,'0'),(373,65,181,'0',50,0,'1','1','5',760,760,1760,760,'0'),(697,90,194,'0',11,0,'0','1','5',1136,136,136,136,'0'),(699,90,196,'0',10,0,'0','1','5',120,120,120,1120,'0'),(701,90,198,'0',10,0,'0','1','5',1120,120,120,120,'0'),(702,90,199,'0',10,0,'0','1','5',1120,120,120,120,'0'),(704,90,201,'0',10,0,'0','1','5',120,1120,120,120,'0'),(374,65,182,'0',50,0,'1','1','5',1760,760,760,760,'0'),(375,65,183,'0',50,0,'1','1','5',1760,760,760,760,'0'),(376,65,184,'0',50,0,'1','1','5',760,760,760,1760,'0'),(377,65,185,'0',50,0,'1','1','5',760,1760,760,760,'0'),(409,76,12,'1',5,0,'0','1','0',31,31,31,31,'0'),(410,76,24,'1',5,0,'0','1','0',31,31,31,31,'0'),(414,69,184,'5',50,0,'1','1','5',760,760,760,1760,'0'),(415,69,185,'5',50,0,'1','1','5',760,1760,760,760,'0'),(447,79,77,'2',10,0,'1','1','0',45,45,45,45,'0'),(460,75,194,'0',50,0,'1','1','5',1760,760,760,760,'0'),(459,44,37,'2',10,0,'0','1','0',45,45,45,45,'0'),(419,69,186,'5',50,1,'1','1','5',1784,784,784,784,'0'),(461,75,195,'0',50,0,'1','1','5',760,1760,760,760,'0'),(421,79,11,'1',5,0,'1','1','0',31,31,31,31,'0'),(422,69,191,'5',50,0,'1','1','5',1760,760,760,760,'0'),(423,69,190,'5',50,0,'1','1','5',1760,760,760,760,'0'),(438,78,179,'0',50,0,'1','1','5',760,1760,760,760,'0'),(442,78,183,'0',50,0,'1','1','5',1760,760,760,760,'0'),(443,78,184,'0',50,0,'1','1','5',760,760,760,1760,'0'),(444,78,185,'0',50,0,'1','1','5',760,1760,760,760,'0'),(445,79,15,'1',5,0,'1','1','0',31,31,31,31,'0'),(446,79,26,'1',5,0,'1','1','0',31,31,31,31,'0'),(455,82,182,'0',50,0,'1','1','5',1760,760,760,760,'0'),(456,82,183,'0',50,0,'1','1','5',1760,760,760,760,'0'),(457,82,184,'0',50,0,'1','1','5',760,760,760,1760,'0'),(458,82,185,'0',50,0,'1','1','5',760,1760,760,760,'0'),(462,75,196,'0',50,0,'1','1','5',760,760,760,1760,'0'),(484,82,18,'1',5,0,'0','0','0',31,31,31,31,'0'),(464,75,198,'0',50,0,'1','1','5',1760,760,760,760,'0'),(465,75,199,'0',50,0,'1','1','5',1760,760,760,760,'0'),(466,75,200,'0',50,0,'1','1','5',760,760,760,1760,'0'),(467,75,201,'0',50,0,'1','1','5',760,1760,760,760,'0'),(488,75,197,'5',50,0,'1','1','5',760,760,1760,760,'0'),(489,82,72,'2',10,0,'0','0','0',45,45,45,45,'0'),(490,82,13,'1',5,0,'0','0','0',31,31,31,31,'0'),(471,44,65,'2',10,0,'0','1','0',45,45,45,45,'0'),(491,82,68,'2',10,0,'0','0','0',45,45,45,45,'0'),(492,82,30,'1',5,0,'0','0','0',31,31,31,31,'0'),(487,82,70,'2',10,0,'0','0','0',45,45,45,45,'0'),(475,83,186,'0',10,0,'0','1','5',1120,120,120,120,'0'),(476,83,187,'0',10,0,'0','1','5',120,1120,120,120,'0'),(477,83,188,'0',10,0,'0','1','5',120,120,120,1120,'0'),(478,83,189,'0',10,0,'0','1','5',120,120,1120,120,'0'),(479,83,190,'0',10,0,'0','1','5',1120,120,120,120,'0'),(480,83,191,'0',10,0,'0','1','5',1120,120,120,120,'0'),(481,83,192,'0',10,0,'0','1','5',120,120,120,1120,'0'),(482,83,193,'0',10,0,'0','1','5',120,1120,120,120,'0'),(483,82,69,'2',10,0,'0','0','0',45,45,45,45,'0'),(485,82,66,'2',10,0,'0','0','0',45,45,45,45,'0'),(486,82,31,'1',5,0,'0','0','0',31,31,31,31,'0'),(493,82,14,'1',5,0,'0','0','0',31,31,31,31,'0'),(494,82,27,'1',5,0,'0','0','0',31,31,31,31,'0'),(508,44,12,'1',5,0,'0','1','0',31,31,31,31,'0'),(509,44,32,'1',5,0,'0','1','0',31,31,31,31,'0'),(510,44,9,'1',5,0,'0','1','0',31,31,31,31,'0'),(511,44,71,'2',10,0,'0','1','0',45,45,45,45,'0'),(512,44,26,'1',5,0,'0','1','0',31,31,31,31,'0'),(513,44,13,'1',5,0,'0','1','0',31,31,31,31,'0'),(679,97,191,'0',50,0,'1','1','5',1760,760,760,760,'0'),(647,93,183,'0',50,0,'1','1','5',1760,760,760,760,'0'),(648,93,184,'0',50,0,'1','1','5',760,760,760,1760,'0'),(649,93,185,'0',50,0,'1','1','5',760,1760,760,760,'0'),(642,93,178,'0',50,0,'1','1','5',1760,760,760,760,'0'),(678,97,190,'0',50,0,'1','1','5',1760,760,760,760,'0'),(643,93,179,'0',50,0,'1','1','5',760,1760,760,760,'0'),(681,97,193,'0',50,0,'1','1','5',760,1760,760,760,'0'),(535,86,81,'0',10,0,'1','1','0',52,52,52,52,'0'),(646,93,182,'0',50,0,'1','1','5',1760,760,760,760,'0'),(680,97,192,'0',50,0,'1','1','5',760,760,760,1760,'0'),(700,90,197,'0',10,0,'0','1','5',120,120,1120,120,'0'),(645,93,181,'0',50,0,'1','1','5',760,760,1760,760,'0'),(703,90,200,'0',10,0,'0','1','5',120,120,120,1120,'0'),(644,93,180,'0',50,0,'1','1','5',760,760,760,1760,'0'),(705,95,201,'5',21,0,'0','1','5',296,1296,296,296,'0'),(698,90,195,'0',10,0,'0','1','5',120,1120,120,120,'0'),(600,90,65,'2',10,0,'0','1','0',45,45,45,45,'1'),(571,89,186,'0',50,0,'1','1','5',1760,760,760,760,'0'),(536,86,82,'0',10,0,'1','1','0',52,52,52,52,'0'),(537,86,83,'0',10,0,'1','1','0',52,52,52,52,'0'),(538,86,84,'0',10,0,'1','1','0',52,52,52,52,'0'),(539,86,85,'0',10,0,'1','1','0',52,52,52,52,'0'),(540,86,86,'0',10,0,'1','1','0',52,52,52,52,'0'),(541,86,87,'0',10,0,'1','1','0',52,52,52,52,'0'),(542,86,88,'0',10,0,'1','1','0',52,52,52,52,'0'),(543,86,33,'2',10,0,'0','1','0',45,45,45,45,'0'),(544,86,29,'1',5,0,'0','1','0',31,31,31,31,'0'),(545,86,74,'2',10,0,'0','1','0',45,45,45,45,'0'),(546,86,17,'1',5,0,'0','1','0',31,31,31,31,'0'),(547,86,10,'1',5,0,'0','1','0',31,31,31,31,'0'),(548,86,38,'2',10,0,'0','1','0',45,45,45,45,'0'),(549,86,71,'2',10,0,'0','1','0',45,45,45,45,'0'),(550,86,18,'1',5,0,'0','1','0',31,31,31,31,'0'),(551,86,23,'1',5,0,'0','1','0',31,31,31,31,'0'),(572,89,187,'0',50,0,'1','1','5',760,1760,760,760,'0'),(573,89,188,'0',50,0,'1','1','5',760,760,760,1760,'0'),(561,44,22,'1',5,0,'0','1','0',31,31,31,31,'0'),(574,89,189,'0',50,0,'1','1','5',760,760,1760,760,'0'),(575,89,190,'0',50,0,'1','1','5',1760,760,760,760,'0'),(564,44,79,'2',10,0,'0','1','0',45,45,45,45,'0'),(576,89,191,'0',50,0,'1','1','5',1760,760,760,760,'0'),(577,89,192,'0',50,0,'1','1','5',760,760,760,1760,'0'),(578,89,193,'0',50,0,'1','1','5',760,1760,760,760,'0'),(579,90,78,'2',10,0,'0','1','0',45,45,45,45,'1'),(580,90,9,'1',5,0,'0','1','0',31,31,31,31,'1'),(581,89,18,'1',5,0,'0','0','0',31,31,31,31,'0'),(582,89,30,'1',5,0,'0','0','0',31,31,31,31,'0'),(583,89,31,'1',5,0,'0','0','0',31,31,31,31,'0'),(584,89,38,'2',10,0,'0','0','0',45,45,45,45,'0'),(585,90,137,'0',10,0,'0','1','5',1060,60,60,60,'1'),(586,90,138,'0',10,0,'0','1','5',60,1060,60,60,'1'),(587,90,139,'0',10,0,'0','1','5',60,60,60,1060,'1'),(588,90,140,'0',10,0,'0','1','5',60,60,1060,60,'1'),(589,90,141,'0',10,0,'0','1','5',1060,60,60,60,'1'),(590,90,142,'0',10,0,'0','1','5',1060,60,60,60,'1'),(591,90,143,'0',10,0,'0','1','5',60,60,60,1060,'1'),(592,90,144,'0',10,0,'0','1','5',60,1060,60,60,'1'),(599,90,28,'1',5,0,'0','1','0',31,31,31,31,'1'),(627,91,38,'2',10,0,'0','1','0',45,45,45,45,'0'),(628,91,27,'1',5,0,'0','1','0',31,31,31,31,'0'),(629,91,30,'1',5,0,'0','1','0',31,31,31,31,'0'),(630,91,21,'1',5,0,'0','1','0',31,31,31,31,'0'),(631,76,70,'2',10,0,'0','0','0',45,45,45,45,'0'),(606,90,18,'1',5,0,'0','1','0',31,31,31,31,'1'),(607,90,9,'1',5,0,'0','1','0',31,31,31,31,'1'),(608,90,74,'2',10,0,'0','1','0',45,45,45,45,'1'),(609,89,37,'2',10,0,'0','0','0',45,45,45,45,'0'),(610,89,28,'1',5,0,'0','0','0',31,31,31,31,'0'),(611,78,31,'1',5,0,'0','0','0',31,31,31,31,'0'),(612,78,79,'2',10,0,'0','0','0',45,45,45,45,'0'),(613,78,77,'2',10,0,'0','0','0',45,45,45,45,'0'),(614,78,39,'2',10,0,'0','0','0',45,45,45,45,'0'),(615,90,20,'1',5,0,'0','1','0',31,31,31,31,'1'),(616,90,15,'1',5,0,'0','1','0',31,31,31,31,'1'),(617,90,75,'2',10,0,'0','1','0',45,45,45,45,'1'),(618,90,14,'1',5,0,'0','1','0',31,31,31,31,'1'),(619,91,178,'0',50,0,'1','1','5',1760,760,760,760,'1'),(620,91,179,'0',50,0,'1','1','5',760,1760,760,760,'1'),(621,91,180,'0',50,0,'1','1','5',760,760,760,1760,'1'),(622,91,181,'0',50,0,'1','1','5',760,760,1760,760,'1'),(623,91,182,'0',50,0,'1','1','5',1760,760,760,760,'1'),(624,91,183,'0',50,0,'1','1','5',1760,760,760,760,'1'),(625,91,184,'0',50,0,'1','1','5',760,760,760,1760,'1'),(626,91,185,'0',50,0,'1','1','5',760,1760,760,760,'1'),(632,76,77,'2',10,0,'0','0','0',45,45,45,45,'0'),(633,90,210,'0',50,0,'1','1','5',1760,760,760,760,'0'),(634,90,211,'0',50,0,'1','1','5',760,1760,760,760,'0'),(635,90,212,'0',50,0,'1','1','5',760,760,760,1760,'0'),(636,90,213,'0',50,0,'1','1','5',760,760,1760,760,'0'),(637,90,214,'0',50,0,'1','1','5',1760,760,760,760,'0'),(638,90,215,'0',50,0,'1','1','5',1760,760,760,760,'0'),(639,90,216,'0',50,0,'1','1','5',760,760,760,1760,'0'),(640,90,217,'0',50,0,'1','1','5',760,1760,760,760,'0'),(650,94,66,'2',10,0,'0','0','0',45,45,45,45,'0'),(689,93,74,'2',10,0,'0','0','0',45,45,45,45,'0'),(690,97,80,'2',10,0,'0','0','0',45,45,45,45,'0'),(674,97,186,'0',50,0,'1','1','5',1760,760,760,760,'0'),(675,97,187,'0',50,0,'1','1','5',760,1760,760,760,'0'),(676,97,188,'0',50,0,'1','1','5',760,760,760,1760,'0'),(665,90,34,'2',10,0,'0','1','0',45,45,45,45,'1'),(666,65,21,'1',5,0,'0','1','0',31,31,31,31,'0'),(692,97,23,'1',5,0,'0','0','0',31,31,31,31,'0'),(677,97,189,'0',50,0,'1','1','5',760,760,1760,760,'0'),(693,97,79,'2',10,0,'0','0','0',45,45,45,45,'0'),(694,97,70,'2',10,0,'0','0','0',45,45,45,45,'0'),(696,95,210,'5',50,0,'1','1','5',1760,760,760,760,'0'),(706,1,14,'0',5,0,'0','1','0',31,31,31,31,'0');
/*!40000 ALTER TABLE `inv` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `items`
--

DROP TABLE IF EXISTS `items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `w` enum('1','2','3','4','5','6','7','8') NOT NULL DEFAULT '1',
  `name` varchar(100) DEFAULT NULL,
  `quality` enum('0','1','2','3','4','5','6') NOT NULL DEFAULT '0',
  `skill` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=314 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `items`
--

LOCK TABLES `items` WRITE;
/*!40000 ALTER TABLE `items` DISABLE KEYS */;
INSERT INTO `items` VALUES (1,'1','Шлем бродяги','0',0),(2,'2','Наплечник бродяги','0',0),(3,'3','Рубашка бродяги','0',0),(4,'4','Перчатки бродяги','0',0),(5,'5','Щит бродяги','0',0),(6,'6','Нож бродяги','0',0),(7,'7','Штаны бродяги','0',0),(8,'8','Ботинки бродяги','0',0),(9,'1','Шлем воина','1',1),(10,'2','Наплечник воина','1',1),(11,'3','Броня воина','1',1),(12,'4','Перчатки воина','1',1),(13,'5','Щит воина','1',1),(14,'6','Меч воина','1',1),(15,'7','Штаны воина','1',1),(16,'8','Сапоги воина','1',1),(17,'1','Шлем ополченца','1',1),(18,'2','Наплечник ополченца','1',1),(19,'3','Броня ополченца','1',1),(20,'4','Перчатки ополченца','1',1),(21,'5','Щит ополченца','1',1),(22,'6','Топор ополченца','1',1),(23,'7','Штаны ополченца','1',1),(24,'8','Сапоги ополченца','1',1),(25,'1','Маска охотника','1',1),(26,'2','Наплечник охотника','1',1),(27,'3','Броня охотника','1',1),(28,'4','Перчатки охотника','1',1),(29,'5','Катар охотника инь','1',1),(30,'6','Катар охотника янь','1',1),(31,'7','Штаны охотника','1',1),(32,'8','Сапоги охотника','1',1),(33,'1','Шлем ассасина','2',10),(34,'2','Наплечник ассасина','2',10),(35,'3','Броня ассасина','2',10),(36,'4','Перчатки ассасина','2',10),(37,'5','Веер ассасина инь','2',10),(38,'6','Веер ассасина инь','2',10),(39,'7','Штаны ассасина','2',10),(40,'8','Сапоги ассасина','2',10),(41,'1','Шлем ветерана','3',24),(42,'2','Наплечник ветерана','3',24),(43,'3','Броня ветерана','3',24),(44,'4','Перчатки ветерана','3',24),(45,'5','Щит ветерана','3',24),(46,'6','Топор ветерана','3',24),(47,'7','Штаны ветерана','3',24),(48,'8','Сапоги ветерана','3',24),(49,'1','Шлем возмездия','3',24),(50,'2','Наплечник возмездия','3',24),(51,'3','Броня возмездия','3',24),(52,'4','Перчатки возмездия','3',24),(53,'5','Меч возмездия инь','3',24),(54,'6','Меч возмездия янь','3',24),(55,'7','Штаны возмездия','3',24),(56,'8','Сапоги возмездия','3',24),(57,'1','Шлем зверобоя','3',24),(58,'2','Наплечник зверобоя','3',24),(59,'3','Броня зверобоя','3',24),(60,'4','Перчатки зверобоя','3',24),(61,'5','Щит зверобоя','3',24),(62,'6','Меч зверобоя','3',24),(63,'7','Штаны зверобоя','3',24),(64,'8','Сапоги зверобоя','3',24),(65,'1','Шлем искателя','2',10),(66,'2','Наплечник искателя','2',10),(67,'3','Броня искателя','2',10),(68,'4','Перчатки искателя','2',10),(69,'5','Коготь искателя инь','2',10),(70,'6','Коготь искателя янь','2',10),(71,'7','Штаны искател','2',10),(72,'8','Сапоги искателя','2',10),(73,'1','Шлем рыцаря','2',10),(74,'2','Наплечник рыцаря','2',10),(75,'3','Броня рыцаря','2',10),(76,'4','Перчатки рыцаря','2',10),(77,'5','Щит рыцаря','2',10),(78,'6','Топор рыцаря','2',10),(79,'7','Штаны рыцаря','2',10),(80,'8','Сапоги рыцаря','2',10),(81,'1','Шлем паладина','3',24),(82,'2','Наплечник паладина','3',24),(83,'3','Броня паладина','3',24),(84,'4','Перчатки паладина','3',24),(85,'5','Меч паладина инь','3',24),(86,'6','Меч паладина янь','3',24),(87,'7','Штаны паладина','3',24),(88,'8','Сапоги паладина','3',24),(89,'1','Шлем призрака','4',48),(90,'2','Наплечник призрака','4',48),(91,'3','Броня призрака','4',48),(92,'4','Перчатки призрака','4',48),(93,'5','Когти призрака инь','4',48),(94,'6','Когти призрака янь','4',48),(95,'7','Штаны призрака','4',48),(96,'8','Сапоги призрака','4',48),(97,'1','Шлем скалы','4',48),(98,'2','Наплечник скалы','4',48),(99,'3','Броня скалы','4',48),(100,'4','Перчатки скалы','4',48),(101,'5','Щит скалы','4',48),(102,'6','Тесак скалы','4',48),(103,'7','Штаны скалы','4',48),(104,'8','Сапоги скалы','4',48),(105,'1','Шлем стервятника','3',24),(106,'2','Наплечники стервятника','3',24),(107,'3','Броня стервятника','3',24),(108,'4','Перчатки стервятника','3',24),(109,'5','Клинок стервятника инь','3',24),(110,'6','Клинок стервятника янь','3',24),(111,'7','Штаны стервятника','3',24),(112,'8','Сапоги стервятника','3',24),(113,'1','Шлем стойкости','3',24),(114,'2','Наплечник стойкости','3',24),(115,'3','Броня стойкости','3',24),(116,'4','Перчатки стойкости','3',24),(117,'5','Щит стойкости','3',24),(118,'6','Топор стойкости','3',24),(120,'8','Сапоги стойкости','3',24),(119,'7','Штаны стойкости','3',24),(121,'1','Шлем страха','4',48),(122,'2','Наплечник страха','4',48),(123,'3','Броня страха','4',48),(124,'4','Перчатки страха','4',48),(125,'5','Меч страха инь','4',48),(126,'6','Меч страха янь','4',48),(127,'7','Штаны страха','4',48),(128,'8','Сапоги страха','4',48),(129,'1','Шлем атакера','4',48),(130,'2','Наплечник атакера','4',48),(131,'3','Броня атакера','4',48),(132,'4','Перчатки атакера','4',48),(133,'5','Щит атакера','4',48),(134,'6','Меч атакера','4',48),(135,'7','Штаны атакера','4',48),(136,'8','Сапоги атакера','4',48),(137,'1','Шлем гладиатора','4',48),(138,'2','Наплечник гладиатора','4',48),(139,'3','Броня гладиатора','4',48),(140,'4','Перчатки гладиатора','4',48),(141,'5','Меч гладиатора инь','4',48),(142,'6','Меч гладиатора янь','4',48),(143,'7','Штаны гладиатора','4',48),(144,'8','Сапоги гладиатора','4',48),(145,'1','Шлем элиты','4',48),(146,'2','Наплечник элиты','4',48),(147,'3','Броня элиты','4',48),(148,'4','Перчатки элиты','4',48),(149,'5','Щит элиты','4',48),(150,'6','Меч элиты','4',48),(151,'7','Штаны элиты','4',48),(152,'8','Сапоги элиты','4',48),(161,'1','Шлем молотобоя','4',48),(162,'2','Наплечник молотобоя','4',48),(163,'3','Броня молотобоя','4',48),(164,'4','Перчатки молотобоя','4',48),(165,'5','Молот молотобоя инь','4',48),(166,'6','Молот молотобоя янь','4',48),(167,'7','Штаны молотобоя','4',48),(168,'8','Сапоги молотобоя','4',48),(169,'1','Маска тени','4',48),(170,'2','Наплечник тени','4',48),(171,'3','Броня тени','4',48),(172,'4','Перчатки тени','4',48),(173,'5','Зубья тени инь','4',48),(174,'6','Зубья тени янь','4',48),(175,'7','Штаны тени','4',48),(176,'8','Сапоги тени','4',48),(178,'1','Шлем избранного','5',200),(179,'2','Наплечник избранного','5',200),(180,'3','Броня избранного','5',200),(181,'4','Перчатки избранного','5',200),(182,'5','Меч избранного инь','5',200),(183,'6','Меч избранного янь','5',200),(184,'7','Штаны избранного','5',200),(185,'8','Сапоги избранного','5',200),(186,'1','Шлем инквизитора','5',200),(187,'2','Наплечник инквизитора','5',200),(188,'3','Кираса инквизитора','5',200),(189,'4','Перчатки инквизитора','5',200),(190,'5','Щит инквизитора','5',200),(191,'6','Меч инквизитора','5',200),(192,'7','Штаны инквизитора','5',200),(193,'8','Сапоги инквизитора','5',200),(194,'1','Шлем хранителя','5',200),(195,'2','Наплечник хранителя','5',200),(196,'3','Броня хранителя','5',200),(197,'4','Перчатки хранителя','5',200),(198,'5','Щит хранителя','5',200),(199,'6','Меч хранителя','5',200),(200,'7','Штаны хранителя','5',200),(201,'8','Сапоги хранителя','5',200),(202,'1','Шлем мстителя','5',200),(203,'2','Наплечник мстителя','5',200),(204,'3','Броня мстителя','5',200),(205,'4','Перчатки мстителя','5',200),(206,'5','Меч мстителя инь','5',200),(207,'6','Меч мстителя янь','5',200),(208,'7','Штаны мстителя','5',200),(209,'8','Сапоги мстителя','5',200),(210,'1','Шлем палача','5',200),(211,'2','Наплечник палача','5',200),(212,'3','Кираса палача','5',200),(213,'4','Перчатки палача','5',200),(214,'5','Шипастый круг палача','5',200),(215,'6','Топор палача','5',200),(216,'7','Штаны палача','5',200),(217,'8','Сапоги палача','5',200),(218,'1','Шлем анархии','6',200),(219,'2','Наплечник анархии','6',200),(220,'3','Броня анархии','6',200),(221,'4','Перчатки анархии','6',200),(222,'5','Щит анархии','6',200),(223,'6','Посох анархии','6',200),(224,'7','Штаны анархии','6',200),(225,'8','Сапоги анархии','6',200),(226,'1','Шлем дракона','6',200),(227,'2','Наплечник дракона','6',200),(228,'3','Броня дракона','6',200),(229,'4','Перчатки дракона','6',200),(230,'5','Коса дракона инь','6',200),(231,'6','Коса дракона янь','6',200),(232,'7','Штаны дракона','6',200),(233,'8','Сапоги дракона','6',200),(234,'1','Шлем молнии','6',200),(235,'2','Наплечник молнии','6',200),(236,'3','Броня молнии','6',200),(237,'4','Перчатки молнии','6',200),(238,'5','Меч молнии инь','6',200),(239,'6','Меч молнии янь','6',200),(240,'7','Штаны молнии','6',200),(241,'8','Сапоги молнии','6',200),(242,'1','Шлем осквернителя','6',200),(243,'2','Наплечник осквернителя','6',200),(244,'3','Броня осквернителя','6',200),(245,'4','Перчатки осквернителя','6',200),(246,'5','Щит осквернителя','6',200),(247,'6','Меч осквернителя','6',200),(248,'7','Штаны осквернителя','6',200),(249,'8','Сапоги осквернителя','6',200),(250,'1','Шлем ястреба','6',200),(251,'2','Наплечник ястреба','6',200),(252,'3','Броня ястреба','6',200),(253,'4','Перчатки ястреба','6',200),(254,'5','Арбалет ястреба инь','6',200),(255,'6','Арбалет ястреба янь','6',200),(256,'7','Штаны ястреба','6',200),(257,'8','Сапоги ястреба','6',200),(258,'1','Шлем атланта','6',200),(259,'2','Наплечник атланта','6',200),(260,'3','Броня атланта','6',200),(261,'4','Перчатки атланта','6',200),(262,'5','Щит атланта','6',200),(263,'6','Молот атланта','6',200),(264,'7','Штаны атланта','6',200),(265,'8','Сапоги атланта','6',200),(266,'1','Шлем эльфийца','6',200),(267,'2','Наплечник эльфийца','6',200),(268,'3','Броня эльфийца','6',200),(269,'4','Перчатки эльфийца','6',200),(270,'5','Клинок эльфийца инь','6',200),(271,'6','Клинок эльфийца янь','6',200),(272,'7','Штаны эльфийца','6',200),(273,'8','Сапоги эльфийца','6',200),(274,'1','Шлем проклятого','6',200),(275,'2','Наплечник проклятого','6',200),(276,'3','Доспех проклятого','6',200),(277,'4','Перчатки проклятого','6',200),(278,'5','Щит проклятого','6',200),(279,'6','Молот проклятого','6',200),(280,'7','Штаны проклятого','6',200),(281,'8','Сапоги проклятого','6',200),(282,'1','Шлем солнца','6',200),(283,'2','Наплечник солнца','6',200),(284,'3','Доспех солнца','6',200),(285,'4','Перчатки солнца','6',200),(286,'5','Клинок солнца инь','6',200),(287,'6','Клинок солнца янь','6',200),(288,'7','Штаны солнца','6',200),(289,'8','Сапоги солнца','6',200),(290,'1','Шлем циклопа','6',200),(291,'2','Наплечник циклопа','6',200),(292,'3','Доспех циклопа','6',200),(293,'4','Перчатки циклопа','6',200),(294,'5','Щит циклопа','6',200),(295,'6','Меч циклопа','6',200),(296,'7','Штаны циклопа','6',200),(297,'8','Сапоги циклопа','6',200),(298,'1','Шлем олимпийца','5',200),(299,'2','Наплечник олимпийца','5',200),(300,'3','Броня олимпийца','5',200),(301,'4','Перчатки олимпийца','5',200),(302,'5','Щит олимпийца','5',200),(303,'6','Меч олимпийца','5',200),(304,'7','Штаны олимпийца','5',200),(305,'8','Сапоги олимпийца','5',200),(306,'1','Шлем луны','5',200),(307,'2','Наплечник луны','5',200),(308,'3','Броня луны','5',200),(309,'4','Перчатки луны','5',200),(310,'5','Щит луны','5',200),(311,'6','Меч луны','5',200),(312,'7','Штаны луны','5',200),(313,'8','Сапоги луны','5',200),(177,'5','Автомат Калашникова','4',48);
/*!40000 ALTER TABLE `items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mail`
--

DROP TABLE IF EXISTS `mail`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mail` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `from` int(11) NOT NULL DEFAULT '0',
  `to` int(11) NOT NULL DEFAULT '0',
  `text` text,
  `time` int(11) NOT NULL DEFAULT '0',
  `read` enum('0','1') NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mail`
--

LOCK TABLES `mail` WRITE;
/*!40000 ALTER TABLE `mail` DISABLE KEYS */;
/*!40000 ALTER TABLE `mail` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `maneken`
--

DROP TABLE IF EXISTS `maneken`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `maneken` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` int(11) NOT NULL DEFAULT '0',
  `w_1` int(11) NOT NULL DEFAULT '0',
  `w_2` int(11) NOT NULL DEFAULT '0',
  `w_3` int(11) NOT NULL DEFAULT '0',
  `w_4` int(11) NOT NULL DEFAULT '0',
  `w_5` int(11) NOT NULL DEFAULT '0',
  `w_6` int(11) NOT NULL DEFAULT '0',
  `w_7` int(11) NOT NULL DEFAULT '0',
  `w_8` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `maneken`
--

LOCK TABLES `maneken` WRITE;
/*!40000 ALTER TABLE `maneken` DISABLE KEYS */;
/*!40000 ALTER TABLE `maneken` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `premium`
--

DROP TABLE IF EXISTS `premium`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `premium` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` int(11) NOT NULL DEFAULT '0',
  `time` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=32 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `premium`
--

LOCK TABLES `premium` WRITE;
/*!40000 ALTER TABLE `premium` DISABLE KEYS */;
INSERT INTO `premium` VALUES (1,3,1451141684),(2,30,1451153508),(3,29,1451154146),(4,23,1451154357),(5,24,1451155491),(6,42,1451158101),(7,45,1451159966),(8,43,1451160198),(9,44,1451160476),(10,47,1451163058),(11,41,1451165305),(12,54,1451168412),(13,56,1451171884),(14,58,1451173208),(15,62,1451178669),(16,65,1451189524),(17,73,1451192930),(18,76,1451195116),(19,78,1451196308),(20,82,1451197245),(21,79,1451197290),(22,83,1451197827),(23,69,1451197929),(24,75,1451198695),(25,86,1451202415),(26,89,1451204823),(27,90,1451205761),(28,91,1451206043),(29,93,1451211075),(30,97,1451211530),(31,1,1473078528);
/*!40000 ALTER TABLE `premium` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pvp_event`
--

DROP TABLE IF EXISTS `pvp_event`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pvp_event` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `start` int(11) NOT NULL DEFAULT '0',
  `end` int(11) NOT NULL DEFAULT '0',
  `time` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=210 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pvp_event`
--

LOCK TABLES `pvp_event` WRITE;
/*!40000 ALTER TABLE `pvp_event` DISABLE KEYS */;
/*!40000 ALTER TABLE `pvp_event` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pvp_log`
--

DROP TABLE IF EXISTS `pvp_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pvp_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_event` int(11) NOT NULL DEFAULT '0',
  `text` text,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=279 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pvp_log`
--

LOCK TABLES `pvp_log` WRITE;
/*!40000 ALTER TABLE `pvp_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `pvp_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pvp_memb`
--

DROP TABLE IF EXISTS `pvp_memb`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pvp_memb` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_event` int(11) NOT NULL DEFAULT '0',
  `team` int(11) NOT NULL DEFAULT '0',
  `id_user` int(11) NOT NULL DEFAULT '0',
  `hp` int(11) NOT NULL DEFAULT '0',
  `last_opponent` int(11) NOT NULL DEFAULT '0',
  `last_attack` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=207 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pvp_memb`
--

LOCK TABLES `pvp_memb` WRITE;
/*!40000 ALTER TABLE `pvp_memb` DISABLE KEYS */;
/*!40000 ALTER TABLE `pvp_memb` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quest`
--

DROP TABLE IF EXISTS `quest`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `quest` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `place` int(11) NOT NULL DEFAULT '0',
  `c` int(11) NOT NULL DEFAULT '0',
  `type` int(11) NOT NULL DEFAULT '0',
  `_gold` int(11) NOT NULL DEFAULT '0',
  `_plat` int(11) NOT NULL DEFAULT '0',
  `_exp` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quest`
--

LOCK TABLES `quest` WRITE;
/*!40000 ALTER TABLE `quest` DISABLE KEYS */;
INSERT INTO `quest` VALUES (1,'Только победы!','Победи противников на арене 10 раз подряд',1,10,0,2,490,37),(2,'Задание мудреца','Выполни любые 10 заданий в хижине мудреца',2,10,0,2,460,32),(3,'Бои на арене','Проведи 5 боев на арене',1,5,0,2,330,29),(4,'Дуэли','Проведи 2 боя в дуэлях',3,2,0,2,330,29),(5,'Выполни все задания','Выполни 5 заданий в хижине мудреца',2,5,0,1,260,19),(6,'Поход','Отправься в поход на 1 час',4,1,1,0,0,64),(7,'Поиск ресурсов','Найди 1 ресурс в пещере',5,1,1,2,330,29),(8,'Гладиатор','Проведи 3 боя в колизее',6,3,0,1,420,27),(9,'Жажда крови!','Убей 5 врагов в долине бессмертных',7,5,1,0,1240,0);
/*!40000 ALTER TABLE `quest` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ref`
--

DROP TABLE IF EXISTS `ref`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ref` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` int(11) NOT NULL DEFAULT '0',
  `ho` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ref`
--

LOCK TABLES `ref` WRITE;
/*!40000 ALTER TABLE `ref` DISABLE KEYS */;
INSERT INTO `ref` VALUES (1,1,17),(2,3,18),(3,3,19);
/*!40000 ALTER TABLE `ref` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sack`
--

DROP TABLE IF EXISTS `sack`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sack` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user` int(11) NOT NULL DEFAULT '0',
  `1` int(11) NOT NULL DEFAULT '0',
  `2` int(11) NOT NULL DEFAULT '0',
  `3` int(11) NOT NULL DEFAULT '0',
  `4` int(11) NOT NULL DEFAULT '0',
  `5` int(11) NOT NULL DEFAULT '0',
  `6` int(11) NOT NULL DEFAULT '0',
  `7` int(11) NOT NULL DEFAULT '0',
  `8` int(11) NOT NULL DEFAULT '0',
  `9` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=32 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sack`
--

LOCK TABLES `sack` WRITE;
/*!40000 ALTER TABLE `sack` DISABLE KEYS */;
INSERT INTO `sack` VALUES (1,3,2,2,0,3,0,0,1,3,0),(2,7,0,0,0,0,0,0,0,0,0),(3,15,0,0,0,0,0,0,0,0,0),(4,23,13,19,16,21,8,31,31,16,4),(5,29,3,2,1,3,1,6,7,5,5),(6,24,0,0,0,0,0,0,0,0,0),(7,42,3,7,7,0,4,5,11,11,2),(8,47,0,0,0,0,0,0,1,3,0),(9,45,0,0,0,0,0,0,0,0,0),(10,44,10,1,7,6,2,6,5,2,4),(11,43,0,3,0,0,0,3,1,2,0),(12,41,2,5,21,12,14,3,15,13,11),(13,54,0,0,0,0,0,0,0,0,0),(14,56,0,0,1,0,1,6,4,0,3),(15,58,0,1,0,1,0,0,0,0,0),(16,62,23,26,17,5,0,40,28,27,17),(17,65,13,1,3,8,6,0,4,8,9),(18,69,12,15,0,4,19,13,17,9,10),(19,78,0,2,0,1,2,3,0,0,0),(20,76,0,0,0,0,0,0,0,0,0),(21,79,0,0,0,0,0,0,0,0,0),(22,82,0,0,3,0,0,4,3,0,2),(23,75,2,6,0,3,3,3,1,5,3),(24,86,0,0,0,0,0,0,0,0,0),(25,89,0,0,0,0,0,0,1,0,0),(26,90,5,7,8,9,21,2,7,6,14),(27,91,0,0,0,0,0,0,2,0,0),(28,95,0,0,0,0,0,0,0,0,0),(29,93,0,0,0,4,0,0,0,0,0),(30,97,0,0,0,0,0,3,0,0,1),(31,1,0,0,0,0,0,0,0,0,0);
/*!40000 ALTER TABLE `sack` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shop`
--

DROP TABLE IF EXISTS `shop`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `shop` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quality` enum('0','1','2','3','4','5','6') NOT NULL DEFAULT '0',
  `bonus` int(11) NOT NULL DEFAULT '0',
  `cost` int(11) NOT NULL DEFAULT '0',
  `_str` int(11) NOT NULL DEFAULT '0',
  `_vit` int(11) NOT NULL DEFAULT '0',
  `_agi` int(11) NOT NULL DEFAULT '0',
  `_def` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=218 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shop`
--

LOCK TABLES `shop` WRITE;
/*!40000 ALTER TABLE `shop` DISABLE KEYS */;
INSERT INTO `shop` VALUES (9,'1',5,10,31,31,31,31),(10,'1',5,10,31,31,31,31),(11,'1',5,10,31,31,31,31),(12,'1',5,10,31,31,31,31),(13,'1',5,10,31,31,31,31),(14,'1',5,10,31,31,31,31),(15,'1',5,10,31,31,31,31),(16,'1',5,10,31,31,31,31),(198,'5',10,2000,120,120,120,120),(199,'5',10,2000,120,120,120,120),(17,'1',5,10,31,31,31,31),(18,'1',5,10,31,31,31,31),(19,'1',5,10,31,31,31,31),(20,'1',5,10,31,31,31,31),(21,'1',5,10,31,31,31,31),(22,'1',5,10,31,31,31,31),(23,'1',5,10,31,31,31,31),(24,'1',5,10,31,31,31,31),(25,'1',5,10,31,31,31,31),(26,'1',5,10,31,31,31,31),(27,'1',5,10,31,31,31,31),(28,'1',5,10,31,31,31,31),(29,'1',5,10,31,31,31,31),(30,'1',5,10,31,31,31,31),(31,'1',5,10,31,31,31,31),(32,'1',5,10,31,31,31,31),(33,'2',10,30,45,45,45,45),(34,'2',10,30,45,45,45,45),(35,'2',10,30,45,45,45,45),(36,'2',10,30,45,45,45,45),(37,'2',10,30,45,45,45,45),(38,'2',10,30,45,45,45,45),(39,'2',10,30,45,45,45,45),(40,'2',10,30,45,45,45,45),(65,'2',10,30,45,45,45,45),(66,'2',10,30,45,45,45,45),(67,'2',10,30,45,45,45,45),(68,'2',10,30,45,45,45,45),(69,'2',10,30,45,45,45,45),(70,'2',10,30,45,45,45,45),(71,'2',10,30,45,45,45,45),(72,'2',10,30,45,45,45,45),(73,'2',10,30,45,45,45,45),(74,'2',10,30,45,45,45,45),(75,'2',10,30,45,45,45,45),(76,'2',10,30,45,45,45,45),(77,'2',10,30,45,45,45,45),(78,'2',10,30,45,45,45,45),(79,'2',10,30,45,45,45,45),(80,'2',10,30,45,45,45,45),(41,'3',10,60,52,52,52,52),(42,'3',10,60,52,52,52,52),(43,'3',10,60,52,52,52,52),(44,'3',10,60,52,52,52,52),(45,'3',10,60,52,52,52,52),(46,'3',10,60,52,52,52,52),(47,'3',10,60,52,52,52,52),(48,'3',10,60,52,52,52,52),(49,'3',10,60,52,52,52,52),(50,'3',10,60,52,52,52,52),(51,'3',10,60,52,52,52,52),(52,'3',10,60,52,52,52,52),(53,'3',10,60,52,52,52,52),(54,'3',10,60,52,52,52,52),(55,'3',10,60,52,52,52,52),(56,'3',10,60,52,52,52,52),(57,'3',10,60,52,52,52,52),(58,'3',10,60,52,52,52,52),(59,'3',10,60,52,52,52,52),(60,'3',10,60,52,52,52,52),(61,'3',10,60,52,52,52,52),(62,'3',10,60,52,52,52,52),(63,'3',10,60,52,52,52,52),(64,'3',10,60,52,52,52,52),(81,'3',10,60,52,52,52,52),(82,'3',10,60,52,52,52,52),(83,'3',10,60,52,52,52,52),(84,'3',10,60,52,52,52,52),(85,'3',10,60,52,52,52,52),(86,'3',10,60,52,52,52,52),(87,'3',10,60,52,52,52,52),(88,'3',10,60,52,52,52,52),(105,'3',10,60,52,52,52,52),(106,'3',10,60,52,52,52,52),(107,'3',10,60,52,52,52,52),(108,'3',10,60,52,52,52,52),(109,'3',10,60,52,52,52,52),(110,'3',10,60,52,52,52,52),(111,'3',10,60,52,52,52,52),(112,'3',10,60,52,52,52,52),(113,'3',10,60,52,52,52,52),(114,'3',10,60,52,52,52,52),(115,'3',10,60,52,52,52,52),(116,'3',10,60,52,52,52,52),(117,'3',10,60,52,52,52,52),(118,'3',10,60,52,52,52,52),(119,'3',10,60,52,52,52,52),(120,'3',10,60,52,52,52,52),(89,'4',10,200,60,60,60,60),(90,'4',10,200,60,60,60,60),(91,'4',10,200,60,60,60,60),(92,'4',10,200,60,60,60,60),(93,'4',10,200,60,60,60,60),(94,'4',10,200,60,60,60,60),(95,'4',10,200,60,60,60,60),(96,'4',10,200,60,60,60,60),(97,'4',10,200,60,60,60,60),(98,'4',10,200,60,60,60,60),(99,'4',10,200,60,60,60,60),(100,'4',10,200,60,60,60,60),(101,'4',10,200,60,60,60,60),(102,'4',10,200,60,60,60,60),(103,'4',10,200,60,60,60,60),(104,'4',10,200,60,60,60,60),(121,'4',10,200,60,60,60,60),(122,'4',10,200,60,60,60,60),(123,'4',10,200,60,60,60,60),(124,'4',10,200,60,60,60,60),(125,'4',10,200,60,60,60,60),(126,'4',10,200,60,60,60,60),(127,'4',10,200,60,60,60,60),(128,'4',10,200,60,60,60,60),(129,'4',10,200,60,60,60,60),(130,'4',10,200,60,60,60,60),(131,'4',10,200,60,60,60,60),(132,'4',10,200,60,60,60,60),(133,'4',10,200,60,60,60,60),(134,'4',10,200,60,60,60,60),(135,'4',10,200,60,60,60,60),(136,'4',10,200,60,60,60,60),(202,'5',10,2000,120,120,120,120),(203,'5',10,2000,120,120,120,120),(204,'5',10,2000,120,120,120,120),(205,'5',10,2000,120,120,120,120),(206,'5',10,2000,120,120,120,120),(207,'5',10,2000,120,120,120,120),(208,'5',10,2000,120,120,120,120),(209,'5',10,2000,120,120,120,120),(186,'5',10,2000,120,120,120,120),(187,'5',10,2000,120,120,120,120),(188,'5',10,2000,120,120,120,120),(189,'5',10,2000,120,120,120,120),(190,'5',10,2000,120,120,120,120),(191,'5',10,2000,120,120,120,120),(192,'5',10,2000,120,120,120,120),(193,'5',10,2000,120,120,120,120),(194,'5',10,2000,120,120,120,120),(195,'5',10,2000,120,120,120,120),(196,'5',10,2000,120,120,120,120),(197,'5',10,2000,120,120,120,120),(200,'5',10,2000,120,120,120,120),(201,'5',10,2000,120,120,120,120),(178,'5',10,2000,120,120,120,120),(179,'5',10,2000,120,120,120,120),(180,'5',10,2000,120,120,120,120),(181,'5',10,2000,120,120,120,120),(182,'5',10,2000,120,120,120,120),(183,'5',10,2000,120,120,120,120),(184,'5',10,2000,120,120,120,120),(185,'5',10,2000,120,120,120,120),(137,'4',10,200,60,60,60,60),(138,'4',10,200,60,60,60,60),(139,'4',10,200,60,60,60,60),(140,'4',10,200,60,60,60,60),(141,'4',10,200,60,60,60,60),(142,'4',10,200,60,60,60,60),(143,'4',10,200,60,60,60,60),(144,'4',10,200,60,60,60,60),(145,'4',10,200,60,60,60,60),(146,'4',10,200,60,60,60,60),(147,'4',10,200,60,60,60,60),(148,'4',10,200,60,60,60,60),(149,'4',10,200,60,60,60,60),(150,'4',10,200,60,60,60,60),(151,'4',10,200,60,60,60,60),(152,'4',10,200,60,60,60,60),(161,'4',10,200,60,60,60,60),(162,'4',10,200,60,60,60,60),(163,'4',10,200,60,60,60,60),(164,'4',10,200,60,60,60,60),(165,'4',10,200,60,60,60,60),(166,'4',10,200,60,60,60,60),(167,'4',10,200,60,60,60,60),(168,'4',10,200,60,60,60,60),(210,'5',10,2000,120,120,120,120),(211,'5',10,2000,120,120,120,120),(212,'5',10,2000,120,120,120,120),(213,'5',10,2000,120,120,120,120),(214,'5',10,2000,120,120,120,120),(215,'5',10,2000,120,120,120,120),(216,'5',10,2000,120,120,120,120),(217,'5',10,2000,120,120,120,120);
/*!40000 ALTER TABLE `shop` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `undying`
--

DROP TABLE IF EXISTS `undying`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `undying` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `time` int(11) NOT NULL DEFAULT '0',
  `end` enum('0','1') NOT NULL DEFAULT '0',
  `start` enum('0','1') NOT NULL DEFAULT '0',
  `opponents` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `undying`
--

LOCK TABLES `undying` WRITE;
/*!40000 ALTER TABLE `undying` DISABLE KEYS */;
INSERT INTO `undying` VALUES (1,1449928857,'1','1',4),(2,1449946111,'0','1',5),(3,1449963977,'1','1',10),(4,1449978899,'0','1',5),(5,1449989702,'1','1',0),(6,1450000578,'1','1',0),(7,1450011191,'0','0',17);
/*!40000 ALTER TABLE `undying` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `undying_member`
--

DROP TABLE IF EXISTS `undying_member`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `undying_member` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `battle` int(11) NOT NULL DEFAULT '0',
  `user` int(11) NOT NULL DEFAULT '0',
  `dead` enum('0','1') NOT NULL DEFAULT '0',
  `exit` enum('0','1') NOT NULL DEFAULT '0',
  `time` int(11) NOT NULL DEFAULT '0',
  `kills` int(11) NOT NULL DEFAULT '0',
  `dmg` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=29 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `undying_member`
--

LOCK TABLES `undying_member` WRITE;
/*!40000 ALTER TABLE `undying_member` DISABLE KEYS */;
INSERT INTO `undying_member` VALUES (1,1,3,'1','1',1449928613,0,0),(2,2,3,'0','0',1449928626,0,0),(3,3,23,'0','1',1449945815,0,0),(4,3,29,'0','1',1449946001,0,0),(5,3,45,'0','0',1449950753,0,0),(6,4,56,'0','0',1449963683,0,0),(7,5,62,'0','0',1449978602,0,0),(8,5,23,'0','1',1449989480,6,74492),(9,5,29,'0','0',1449982949,0,0),(10,5,44,'0','1',1449989486,6,9554),(11,5,69,'0','1',1449989477,6,63997),(12,6,23,'0','0',1449989483,0,0),(13,6,44,'0','1',1450000390,8,32862),(14,6,69,'0','1',1450000396,1,8660),(15,6,82,'0','0',1449989738,0,0),(16,6,42,'0','1',1450000400,9,59900),(17,6,86,'0','0',1449994256,0,0),(18,6,65,'0','1',1450000397,9,29427),(19,6,89,'0','0',1449995732,0,0),(20,6,91,'0','0',1449997567,0,0),(21,6,90,'0','1',1450000393,7,8004),(22,7,69,'0','0',1450000397,0,0),(23,7,90,'0','0',1450000403,0,0),(24,7,65,'0','0',1450000408,0,0),(25,7,42,'0','0',1450000425,0,0),(26,7,44,'0','0',1450000426,0,0),(27,7,93,'0','0',1450001538,0,0),(28,7,95,'0','0',1450003437,0,0);
/*!40000 ALTER TABLE `undying_member` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_q`
--

DROP TABLE IF EXISTS `user_q`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_q` (
  `user` int(11) NOT NULL DEFAULT '0',
  `q` int(11) NOT NULL DEFAULT '0',
  `c` int(11) NOT NULL DEFAULT '0',
  `complete` int(11) NOT NULL DEFAULT '0',
  `time` int(11) NOT NULL DEFAULT '0'
) ENGINE=MyISAM DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_q`
--

LOCK TABLES `user_q` WRITE;
/*!40000 ALTER TABLE `user_q` DISABLE KEYS */;
INSERT INTO `user_q` VALUES (4140,1,10,1,1425305825),(4140,2,4,0,0),(4140,3,5,1,1425305826),(4140,4,2,1,1425305756),(4140,5,4,0,0),(4140,6,1,1,1425305839),(4140,7,0,0,0),(4140,8,0,0,0),(4140,9,0,0,0),(4748,1,0,0,0),(4748,2,0,0,0),(4748,3,0,0,0),(4748,4,0,0,0),(4748,5,0,0,0),(4748,6,0,0,0),(4748,7,0,0,0),(4748,8,0,0,0),(4748,9,0,0,0),(5822,1,1,0,0),(5822,2,0,0,0),(5822,3,1,0,0),(5822,4,0,0,0),(5822,5,0,0,0),(5822,6,0,0,0),(5822,7,0,0,0),(5822,8,0,0,0),(5822,9,0,0,0),(1,1,20,0,0),(1,2,0,0,0),(1,3,20,0,0),(1,4,0,0,0),(1,5,0,0,0),(1,6,0,0,0),(1,7,0,0,0),(1,8,0,0,0),(1,9,0,0,0);
/*!40000 ALTER TABLE `user_q` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `login` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `sex` enum('0','1') NOT NULL DEFAULT '0',
  `online` int(11) NOT NULL DEFAULT '0',
  `last_update` int(11) NOT NULL DEFAULT '0',
  `r` enum('0','1') NOT NULL DEFAULT '0',
  `level` int(11) NOT NULL DEFAULT '1',
  `hp` int(11) NOT NULL DEFAULT '0',
  `mp` int(11) NOT NULL DEFAULT '0',
  `exp` int(11) NOT NULL DEFAULT '0',
  `g` int(11) NOT NULL DEFAULT '0',
  `s` int(11) NOT NULL DEFAULT '0',
  `skill` int(11) NOT NULL DEFAULT '0',
  `str` int(11) NOT NULL DEFAULT '10',
  `_str` int(11) NOT NULL DEFAULT '0',
  `vit` int(11) NOT NULL DEFAULT '10',
  `_vit` int(11) NOT NULL DEFAULT '0',
  `agi` int(11) NOT NULL DEFAULT '10',
  `_agi` int(11) NOT NULL DEFAULT '0',
  `def` int(11) NOT NULL DEFAULT '10',
  `_def` int(11) NOT NULL DEFAULT '0',
  `mana` int(11) NOT NULL DEFAULT '1000',
  `_mana` int(11) NOT NULL DEFAULT '0',
  `w_1` int(11) NOT NULL DEFAULT '0',
  `w_2` int(11) NOT NULL DEFAULT '0',
  `w_3` int(11) NOT NULL DEFAULT '0',
  `w_4` int(11) NOT NULL DEFAULT '0',
  `w_5` int(11) NOT NULL DEFAULT '0',
  `w_6` int(11) NOT NULL DEFAULT '0',
  `w_7` int(11) NOT NULL DEFAULT '0',
  `w_8` int(11) NOT NULL DEFAULT '0',
  `save` enum('0','1') NOT NULL DEFAULT '0',
  `duel_rating` int(11) NOT NULL DEFAULT '0',
  `duel_fights` int(11) NOT NULL DEFAULT '0',
  `duel_last_update` int(11) NOT NULL DEFAULT '0',
  `duel_changes` int(11) NOT NULL DEFAULT '0',
  `ip` text,
  `ua` text,
  `coliseum_rating` int(11) NOT NULL DEFAULT '0',
  `self` text,
  `ability_1` int(11) NOT NULL DEFAULT '0',
  `ability_1_quality` enum('0','1','2','3','4','5','6') NOT NULL DEFAULT '0',
  `ability_2` int(11) NOT NULL DEFAULT '0',
  `ability_2_quality` enum('0','1','2','3','4','5','6') NOT NULL DEFAULT '0',
  `ability_3` int(11) NOT NULL DEFAULT '0',
  `ability_3_quality` enum('0','1','2','3','4','5','6') NOT NULL DEFAULT '0',
  `ability_4` int(11) NOT NULL DEFAULT '0',
  `ability_4_quality` enum('0','1','2','3','4','5','6') NOT NULL DEFAULT '0',
  `ability_5` int(11) NOT NULL DEFAULT '0',
  `ability_5_quality` enum('0','1','2','3','4','5','6') NOT NULL DEFAULT '0',
  `bg` enum('0','1','2','3','4') NOT NULL DEFAULT '0',
  `chest` enum('0','1') NOT NULL DEFAULT '0',
  `duel_trophy` int(11) NOT NULL DEFAULT '0',
  `arena_opponent` int(11) NOT NULL DEFAULT '0',
  `arena_time` int(11) NOT NULL DEFAULT '0',
  `res_1` int(11) NOT NULL DEFAULT '0',
  `res_2` int(11) NOT NULL DEFAULT '0',
  `res_3` int(11) NOT NULL DEFAULT '0',
  `res_4` int(11) NOT NULL DEFAULT '0',
  `res_5` int(11) NOT NULL DEFAULT '0',
  `res_6` int(11) NOT NULL DEFAULT '0',
  `res_7` int(11) NOT NULL DEFAULT '0',
  `res_8` int(11) NOT NULL DEFAULT '0',
  `res_9` int(11) NOT NULL DEFAULT '0',
  `access` int(11) DEFAULT '0',
  `lair` int(11) NOT NULL DEFAULT '1',
  `lair_time` int(11) NOT NULL,
  `cb` int(11) NOT NULL,
  `dres_rating` int(11) NOT NULL,
  `am` int(11) NOT NULL,
  `bon` int(11) NOT NULL,
  `grass` int(11) NOT NULL,
  `stone` int(11) NOT NULL,
  `pvp_rating` int(11) NOT NULL DEFAULT '0',
  `news_read` enum('0','1') NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=cp1251;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'AlexFox','Alex123223','0',1471878414,1471878414,'0',15,420,1000,329,100058601,99970931,0,210,0,210,0,210,0,210,0,1000,0,0,0,0,0,0,0,0,0,'1',0,11,925200,11,'176.59.150.155','Mozilla/5.0 (Linux; Android 4.1.1; TAB7iD Build/JRO03C) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/50.0.2661.102 YaBrowser/16.6.0.8810.01 Safari/537.36',0,'/index.php',0,'0',0,'0',0,'0',0,'0',0,'0','0','0',0,0,0,0,0,0,0,0,0,0,0,0,2,1,1471866972,0,0,0,0,0,0,0,'0'),(2,'Test','Test321098','0',1471873734,1471873732,'0',10,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,'1',0,11,77400,11,'176.59.150.155','Mozilla/5.0 (Linux; Android 4.1.1; TAB7iD Build/JRO03C) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/50.0.2661.102 YaBrowser/16.6.0.8810.01 Safari/537.36',0,'/index.php',0,'',0,'',0,'',0,'',0,'','','',0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,'1');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2016-08-22 18:32:34
