-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 14, 2025 at 10:20 PM
-- Server version: 10.11.14-MariaDB-cll-lve
-- PHP Version: 8.4.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dollarwe_etickets`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_privileges`
--

CREATE TABLE `admin_privileges` (
  `admin_id` int(11) NOT NULL,
  `privilege_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin_privileges`
--

INSERT INTO `admin_privileges` (`admin_id`, `privilege_id`) VALUES
(7, 1),
(7, 2),
(7, 27),
(7, 28),
(7, 33),
(7, 35),
(7, 36),
(7, 117),
(7, 118),
(7, 119),
(7, 120),
(7, 121),
(7, 122),
(14, 1),
(14, 36),
(14, 117),
(14, 118),
(14, 119),
(14, 120),
(14, 121);

-- --------------------------------------------------------

--
-- Table structure for table `admission_report`
--

CREATE TABLE `admission_report` (
  `id` int(11) NOT NULL,
  `client_name` varchar(255) NOT NULL,
  `acc_type` varchar(100) NOT NULL,
  `report_date` date NOT NULL,
  `casualty_admission` int(11) DEFAULT 0,
  `casualty_referral` int(11) DEFAULT 0,
  `maternity_admission` int(11) DEFAULT 0,
  `maternity_referral` int(11) DEFAULT 0,
  `obama_admission` int(11) DEFAULT 0,
  `obama_referral` int(11) DEFAULT 0,
  `rta_admission` int(11) DEFAULT 0,
  `rta_referral` int(11) DEFAULT 0,
  `prime_care_admission` int(11) DEFAULT 0,
  `prime_care_referral` int(11) DEFAULT 0,
  `physical_assault_admission` int(11) DEFAULT 0,
  `physical_assault_referral` int(11) DEFAULT 0,
  `sexual_assault_admission` int(11) DEFAULT 0,
  `sexual_assault_referral` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admission_report`
--

INSERT INTO `admission_report` (`id`, `client_name`, `acc_type`, `report_date`, `casualty_admission`, `casualty_referral`, `maternity_admission`, `maternity_referral`, `obama_admission`, `obama_referral`, `rta_admission`, `rta_referral`, `prime_care_admission`, `prime_care_referral`, `physical_assault_admission`, `physical_assault_referral`, `sexual_assault_admission`, `sexual_assault_referral`, `created_at`) VALUES
(1, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-16', 9, 9, 67, 7, 8, 90, 6, 7, 9, 7, 9, 7, 7, 8, '2025-06-16 17:44:35'),
(2, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-18', 12, 0, 20, 2, 3, 0, 1, 0, 2, 0, 0, 0, 0, 0, '2025-06-18 06:09:56'),
(3, 'Isaac Okumu', 'Jootrh-Nurse ', '2025-06-21', 23, 5, 40, 10, 12, 1, 2, 1, 5, 0, 0, 0, 0, 0, '2025-06-21 10:01:14'),
(4, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-25', 5, 5, 7, 4, 7, 5, 8, 6, 8, 7, 8, 7, 8, 5, '2025-06-25 09:31:33'),
(5, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-26', 3, 1, 4, 1, 4, 2, 1, 2, 12, 2, 1, 2, 0, 0, '2025-06-26 04:40:45'),
(6, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-26', 2, 4, 33, 54, 3, 4, 4, 4, 4, 6, 4, 0, 0, 0, '2025-06-26 05:10:56'),
(7, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 3, 2, 44, 3, 4, 4, 44, 5, 46, 6, 5, 6, 0, 0, '2025-06-30 06:02:04'),
(8, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 5, 5, 5, 5, 5, 5, 5, 55, 5, 5, 5, 5, 5, 5, '2025-06-30 06:06:12'),
(9, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 5, 5, 5, 5, 5, 5, 5, 55, 5, 5, 5, 5, 5, 5, '2025-06-30 06:07:23'),
(10, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 5, 5, 5, 5, 5, 5, 5, 55, 5, 5, 5, 5, 5, 5, '2025-06-30 06:07:31'),
(11, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, '2025-06-30 06:14:47'),
(12, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 4, 4, 4, 5, 4, 5, 5, 7, 7, 7, 4, 7, 3, 7, '2025-06-30 06:17:57'),
(13, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 5, 5, 5, 5, 5, 5, 5, 5, 5, 5, 5, 5, 5, 5, '2025-06-30 06:23:17'),
(14, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 5, 6, 6, 7, 6, 6, 6, 7, 7, 4, 5, 6, 4, 7, '2025-06-30 06:32:55'),
(15, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 2, 2, 2, 3, 2, 6, 2, 6, 2, 5, 2, 6, 2, 6, '2025-06-30 09:31:40'),
(16, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 2, 2, 1, 5, 4, 5, 1, 8, 4, 5, 4, 5, 5, 4, '2025-06-30 11:31:52'),
(17, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-07-01', 45, 12, 33, 4, 33, 4, 33, 3, 3, 6, 3, 2, 1, 1, '2025-07-01 04:56:46'),
(18, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-07-05', 12, 4, 44, 5, 44, 8, 2, 5, 44, 8, 5, 8, 4, 4, '2025-07-05 10:00:43'),
(19, 'Isaac Okumu', 'Jootrh-Nurse ', '2025-07-07', 21, 25, 3, 62, 5, 32, 2, 35, 25, 23, 56, 32, 26, 62, '2025-07-07 05:16:55');

-- --------------------------------------------------------

--
-- Table structure for table `asset_transfers`
--

CREATE TABLE `asset_transfers` (
  `id` int(10) UNSIGNED NOT NULL,
  `asset_id` int(10) UNSIGNED NOT NULL,
  `from_department` int(10) UNSIGNED NOT NULL,
  `to_department` int(10) UNSIGNED NOT NULL,
  `transfer_date` date NOT NULL,
  `remarks` text DEFAULT NULL,
  `transferred_by` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `asset_transfers`
--

INSERT INTO `asset_transfers` (`id`, `asset_id`, `from_department`, `to_department`, `transfer_date`, `remarks`, `transferred_by`, `created_at`) VALUES
(1, 1, 45, 6, '2025-08-17', 'Uregntly needed', 'jootrh', '2025-08-17 10:14:21'),
(2, 2, 6, 7, '2025-08-17', '', 'jootrh', '2025-08-17 14:32:08'),
(3, 2, 7, 6, '2025-08-17', '', 'jootrh', '2025-08-17 14:32:29'),
(4, 1, 6, 43, '2025-08-17', 'Service need', 'jootrh', '2025-08-17 14:33:05'),
(5, 1, 43, 29, '2025-08-18', 'Service need', 'jootrh', '2025-08-18 04:47:03'),
(6, 1, 29, 12, '2025-08-18', 'service need', 'jootrh', '2025-08-18 04:54:40'),
(7, 6, 5, 6, '2025-08-18', '', 'jootrh', '2025-08-18 16:22:22'),
(8, 6, 6, 7, '2025-08-18', '', 'jootrh', '2025-08-18 16:23:14'),
(9, 6, 7, 50, '2025-08-18', '', 'jootrh', '2025-08-18 16:26:39');

-- --------------------------------------------------------

--
-- Table structure for table `attachment_applications`
--

CREATE TABLE `attachment_applications` (
  `id` int(11) NOT NULL,
  `program_name` varchar(255) NOT NULL,
  `level_of_study` varchar(100) NOT NULL,
  `training_institution` varchar(255) NOT NULL,
  `year_of_study` varchar(50) DEFAULT NULL,
  `surname` varchar(100) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `other_names` varchar(100) DEFAULT NULL,
  `nationality` varchar(100) NOT NULL,
  `id_passport` varchar(50) NOT NULL,
  `dob` date NOT NULL,
  `gender` varchar(10) NOT NULL,
  `marital_status` varchar(20) NOT NULL,
  `religion` varchar(100) DEFAULT NULL,
  `full_address` varchar(255) NOT NULL,
  `town` varchar(100) NOT NULL,
  `postal_code` varchar(20) NOT NULL,
  `county` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `kin_name` varchar(150) NOT NULL,
  `kin_relationship` varchar(50) NOT NULL,
  `kin_phone` varchar(50) NOT NULL,
  `kin_alt_phone` varchar(50) DEFAULT NULL,
  `supervisor_name` varchar(150) DEFAULT NULL,
  `supervisor_phone` varchar(50) DEFAULT NULL,
  `supervisor_email` varchar(150) DEFAULT NULL,
  `id_card_path` varchar(255) DEFAULT NULL,
  `passport_photo_path` varchar(255) DEFAULT NULL,
  `institution_letter_path` varchar(255) DEFAULT NULL,
  `hep_b_card_path` varchar(255) DEFAULT NULL,
  `declaration` tinyint(1) NOT NULL DEFAULT 0,
  `submitted_at` timestamp NULL DEFAULT current_timestamp(),
  `tracking_token` varchar(50) DEFAULT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `department` varchar(255) DEFAULT NULL,
  `rejection_reason` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attachment_applications`
--

INSERT INTO `attachment_applications` (`id`, `program_name`, `level_of_study`, `training_institution`, `year_of_study`, `surname`, `first_name`, `other_names`, `nationality`, `id_passport`, `dob`, `gender`, `marital_status`, `religion`, `full_address`, `town`, `postal_code`, `county`, `email`, `phone`, `kin_name`, `kin_relationship`, `kin_phone`, `kin_alt_phone`, `supervisor_name`, `supervisor_phone`, `supervisor_email`, `id_card_path`, `passport_photo_path`, `institution_letter_path`, `hep_b_card_path`, `declaration`, `submitted_at`, `tracking_token`, `status`, `created_at`, `department`, `rejection_reason`) VALUES
(7, 'ICT', 'Diploma', 'KABIANGA', '6', 'George', 'Opano', 'ouma', 'Kenyan', '3488990', '2025-05-06', 'Male', 'Single', 'Christian', 'Kisumu', 'Kisumu', '40100', 'Kisumu', 'opanogeorge7@gmail.com', '0798045521', 'Mbuya Erick', 'Spouse', '0745669908', '', 'Dr Kuka', '0745008899', '', 'uploads/attachments/1755007967_surgical_report_2025-07-02_to_2025-07-02__1_.pdf', 'uploads/attachments/1755007967_WhatsApp_Image_2025-07-30_at_12.52.49.jpeg', 'uploads/attachments/1755007967_HELB_compliance_certificate-GEORGE.pdf', 'uploads/attachments/1755007967_GEORGE_TCC.pdf', 1, '2025-08-12 14:12:47', '89100000', 'Accepted', '2025-08-12 14:32:02', '6', 'fhfhfhf'),
(8, 'ICT', 'Bachelor\'s Degree', 'JOOTRH', 'YEAR 4', 'Okumu', 'Isack', 'OTIENO', 'Kenyan', '36375390', '2024-11-22', 'Male', 'Single', 'Muslim', '14-00', 'kisumu', '14000', 'Nakuru', 'isaac.okumu36@gmail.com', '0748282808', 'George Opano', 'Sibling', '0798045521', '0745282808', 'JOOTRH', '0715746609', 'isaac.okumu36@gmail.com', 'uploads/attachments/1755008581_acc.pdf', 'uploads/attachments/1755008581_WhatsApp_Image_2025-08-04_at_15.51.08.jpeg', 'uploads/attachments/1755008581_acc.pdf', 'uploads/attachments/1755008581_ECitizen_SIT_Sign_off.pdf', 1, '2025-08-12 14:23:04', 'c7ec565a2c44e4845740b0c8', 'Accepted', '2025-08-12 14:32:02', '6', 'trhrf'),
(9, 'Computer Science', 'Bachelor\'s Degree', 'Masinde Muliro', '4', 'George', 'opano', 'omondi', 'Kenyan', '35538130', '2025-02-11', 'Male', 'Single', '', 'Kisumu', 'Kisumu', '40100', 'Homa Bay', 'opanogeorge7@gmail.com', '0798045521', 'Erick ouma', 'Relative', '0756445566', '', 'Dr. oluga', '0745889900', '', 'uploads/attachments/1755082889_PCC-YLTPYMYE-DCI_RECEIPT.pdf', 'uploads/attachments/1755082889_WhatsApp_Image_2025-07-30_at_12.52.49.jpeg', 'uploads/attachments/1755082889_George-Opano-Cybersecurity-and-Emerging-Technologies-Awareness-Training-IBM-Cybersec-Oct-Nov-Digital-Skills-Training.pdf', '', 1, '2025-08-13 11:01:30', 'cbb82198a773bbb061c8014a', 'Accepted', '2025-08-13 11:01:30', '6', 'cancel');

-- --------------------------------------------------------

--
-- Table structure for table `borrowed_items`
--

CREATE TABLE `borrowed_items` (
  `id` int(11) NOT NULL,
  `borrow_code` varchar(50) NOT NULL,
  `item_id` int(11) NOT NULL,
  `borrower_name` varchar(100) NOT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `department` varchar(100) NOT NULL,
  `place_of_use` varchar(255) NOT NULL,
  `borrow_datetime` datetime NOT NULL,
  `return_datetime` datetime DEFAULT NULL,
  `quantity` int(11) DEFAULT 1,
  `returned_at` datetime DEFAULT NULL,
  `created_by` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `borrowed_items`
--

INSERT INTO `borrowed_items` (`id`, `borrow_code`, `item_id`, `borrower_name`, `phone_number`, `department`, `place_of_use`, `borrow_datetime`, `return_datetime`, `quantity`, `returned_at`, `created_by`, `created_at`) VALUES
(1, 'ICT-ITEM-5428', 10, 'ouma', '254798045521', 'Dental', 'Dental Hall', '2025-08-20 23:07:00', '2025-08-21 13:09:00', 1, NULL, 'jootrh', '2025-08-20 23:09:26');

-- --------------------------------------------------------

--
-- Table structure for table `clinic_bookings`
--

CREATE TABLE `clinic_bookings` (
  `id` int(11) NOT NULL,
  `clinic` varchar(100) NOT NULL,
  `visit_type` enum('New','Revisit') NOT NULL,
  `patient_name` varchar(100) NOT NULL,
  `patient_id` varchar(50) NOT NULL,
  `booking_date` date NOT NULL,
  `booking_priority` enum('Normal','Urgent','Very Urgent','Fairly Urgent') NOT NULL DEFAULT 'Normal',
  `is_overbooked` tinyint(1) DEFAULT 0,
  `reported_by` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `phone_number` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `is_confirmed` tinyint(4) DEFAULT 0,
  `rejection_reason` text DEFAULT NULL,
  `patient_source` varchar(50) DEFAULT NULL,
  `comments` text DEFAULT NULL,
  `age` varchar(200) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `residence` varchar(100) DEFAULT NULL,
  `seen_status` varchar(20) DEFAULT NULL,
  `not_seen_reason` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `clinic_bookings`
--

INSERT INTO `clinic_bookings` (`id`, `clinic`, `visit_type`, `patient_name`, `patient_id`, `booking_date`, `booking_priority`, `is_overbooked`, `reported_by`, `created_at`, `phone_number`, `email`, `is_confirmed`, `rejection_reason`, `patient_source`, `comments`, `age`, `gender`, `residence`, `seen_status`, `not_seen_reason`) VALUES
(75, 'Oncology Clinic', 'New', 'carolyne indusa', '104324/25', '2025-08-05', 'Urgent', 0, 'Victor Lusi', '2025-08-01 09:16:20', '254740078233', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', 'ca cervix', '36', 'Female', 'tigoi', 'Seen', NULL),
(76, 'Oncology Clinic', 'New', 'FIBI ATIENO', '098936/25', '2025-08-21', 'Urgent', 0, 'Victor Lusi', '2025-08-01 10:15:30', '254724367448', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', 'CA BREAST', '55', 'Female', 'TIGARE', 'Seen', NULL),
(77, 'Oncology Clinic', 'New', 'epha alosa', '091421/25', '2025-08-06', 'Normal', 0, 'Victor Lusi', '2025-08-01 10:21:32', '254711221929', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', 'ca breast', '86', 'Female', 'nyawita', 'Seen', NULL),
(80, 'Oncology Clinic', 'New', 'margaret adhiambo', '104014/25', '2025-08-05', 'Fairly Urgent', 0, 'Nelly Atieno Oyange', '2025-08-04 14:25:38', '254719174354', 'lochiel48@gmail.com', 1, NULL, 'Outpatient', 'ca cervix', '61', 'Female', 'ugunja', 'Seen', NULL),
(81, 'Oncology Clinic', 'New', 'naum owino odeyo', '400499', '2025-08-06', 'Fairly Urgent', 0, 'Nelly Atieno Oyange', '2025-08-04 14:30:59', '254717901189', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', 'ca oesophogus', '67', 'Male', 'maseno', 'Seen', NULL),
(83, 'Oncology Clinic', 'New', 'BETTY MUHONJA OLUOCH', '22968449', '2025-08-12', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-05 08:07:37', '25474671498', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', 'CA CERVIX', '44', 'Female', 'UKWELI', 'Seen', NULL),
(84, 'Oncology Clinic', 'New', 'ROSE ODEMBO ATIENO', '28492208', '2025-08-12', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-05 08:15:27', '254703399925', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', 'CA CERVIX', '36', 'Female', 'ASEMBO', 'Seen', NULL),
(85, 'Oncology Clinic', 'New', 'JUDITH ACHIENG OKAMBO', '20425941', '2025-09-03', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-05 08:18:57', '254707360010', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', 'GIST', '49', 'Female', 'SINDO', NULL, NULL),
(86, 'Oncology Clinic', 'New', 'LILIAN AKINYI OMONDI', '13455741', '2025-10-28', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-05 08:26:06', '254714878105', 'jootrhe@gmail.com', 2, 'WRONG DATE', 'Outpatient', 'CA CERVIX', '50', 'Female', 'RABUOR', NULL, NULL),
(87, 'Oncology Clinic', 'New', 'LILIAN AKINYI OMONDI', '13455741', '2025-11-04', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-05 08:33:23', '254714878105', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', 'CA CERVIX', '50', 'Female', 'RABUOR', NULL, NULL),
(88, 'Oncology Clinic', 'New', 'MONICA AKEY OTIENO', '3988388', '2025-08-12', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-05 08:34:58', '254716849712', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', 'CA CERVIX', '62', 'Female', 'MIWANI', NULL, NULL),
(89, 'Oncology Clinic', 'New', 'LIVINGSTONE OMFUOKO', '0960984', '2025-08-06', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-05 08:41:48', '254714814288', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', 'CA RECTAL', '81', 'Male', 'LUANDA', 'Seen', NULL),
(90, 'Oncology Clinic', 'New', 'MAURINE ACHIENG', '27860891', '2025-09-02', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-05 08:43:36', '254797524038', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', 'CA CERVIX', '36', 'Female', 'SIAYA', NULL, NULL),
(91, 'Oncology Clinic', 'New', 'ALBERT AKOYO AWUOR', '16002443', '2025-08-06', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-05 08:53:04', '254707268462', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', 'CA PROSTATE', '71', 'Male', 'SEME', 'Seen', NULL),
(92, 'Oncology Clinic', 'New', 'CAROLINE SIRIMA', '11820870', '2025-08-12', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-05 09:32:33', '254711726450', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', 'CA CERVIX', '52', 'Female', 'NYALENDA', NULL, NULL),
(93, 'Oncology Clinic', 'New', 'MUENI KIMILU', '7826556', '2025-08-06', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-05 09:35:06', '254707681697', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', 'CA CERVIX', '67', 'Female', 'RAKUOM', 'Seen', NULL),
(94, 'Oncology Clinic', 'New', 'PELESIA PTIENO', '9895209', '2025-11-04', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-05 09:39:02', '254796112353', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', '', '56', 'Female', 'CHIGA', NULL, NULL),
(95, 'Oncology Clinic', 'New', 'ROSA ADHIAMBO', '5221999', '2025-09-09', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-05 09:43:30', '254797799793', '', 0, NULL, 'Outpatient', '', '68', 'Female', 'NDHIWA', NULL, NULL),
(97, 'Oncology Clinic', 'New', 'BENEDETTO NUDI', '108756/25', '2025-08-06', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-05 10:33:17', '254723485003', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', 'CA ESOPHAGUS', '60', 'Female', 'KATOLO', 'Seen', NULL),
(98, 'Oncology Clinic', 'New', 'COLLETA AKINYI OTIENO', '076432/20', '2025-09-02', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-05 10:36:53', '254713387747', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', 'CA OVARY', '39', 'Female', 'KISUMU', NULL, NULL),
(99, 'Oncology Clinic', 'New', 'ANASTACIA AKOTH ONYANGO', '04930/24', '2025-09-09', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-05 10:59:38', '254705573319', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', '', '45', 'Female', 'GEM', NULL, NULL),
(100, 'Oncology Clinic', 'New', 'JUDITH ADERA', '102877/25', '2025-08-11', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-05 11:16:20', '254790427318', '', 1, NULL, 'Outpatient', '', '38', 'Female', 'NYAKACH', 'Seen', NULL),
(101, 'Oncology Clinic', 'New', 'HELLEN SAVAI VUTUNDU', '043947/24', '2025-08-26', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-05 11:22:14', '254717053955', '', 0, NULL, 'Outpatient', '', '62', 'Female', 'CHAVAKALI', NULL, NULL),
(102, 'Oncology Clinic', 'New', 'ROSELINE ACHIENG ', '082190/25', '2025-08-26', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-05 11:24:13', '254723741772', '', 0, NULL, 'Outpatient', '', '48', 'Female', 'OYUGIS', NULL, NULL),
(103, 'Oncology Clinic', 'New', 'Nancy Atieno', '087120/25', '2025-08-19', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-05 13:51:25', '254712849277', 'cindyasande@gmail.com', 1, NULL, 'Outpatient', 'Ca Cervix', '43', 'Female', 'Masogo', NULL, NULL),
(104, 'Oncology Clinic', 'New', 'Christine Achieng Olulo', '038361/24', '2026-02-09', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-05 13:54:20', '254701184849', 'cindyasande@gmail.com', 0, NULL, 'Outpatient', 'Ca cervix', '40', 'Female', 'Nyakach', NULL, NULL),
(105, 'Oncology Clinic', 'New', 'margaret adhiambo', '104014/25', '2025-08-06', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-05 13:56:57', '254719174354', 'lochiel48@gmail.com', 1, NULL, 'Outpatient', 'Ca cervix', '61', 'Female', 'ugunja', 'Seen', NULL),
(106, 'Oncology Clinic', 'New', 'Everlyne Ayugi', '010693/21', '2025-08-26', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-05 13:58:58', '254710533685', 'cindyasande@gmail.com', 0, NULL, 'Outpatient', 'Ca cervix ', '48', 'Female', 'Lolwe', NULL, NULL),
(107, 'Oncology Clinic', 'New', 'Benard Orua', '01286/23', '2025-10-06', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-05 14:02:19', '254702323079', 'cindyasande@gmail.com', 0, NULL, 'Outpatient', 'Ca prostate', '65', 'Male', 'Homabay ', NULL, NULL),
(108, 'Oncology Clinic', 'New', 'DINAH JUMA', '090991/25', '2025-08-13', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 05:45:59', '254727996035', 'jootrhe@gmail.com', 2, 'WRONG DATE', 'Outpatient', 'CA STOMACH', '67', 'Female', 'KAKAMEGA', NULL, NULL),
(109, 'Oncology Clinic', 'New', 'DINAH AYUMA', '090991/25', '2025-08-25', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 05:49:12', '254727996035', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', 'CA STOMACH', '67', 'Female', 'KAKAMEGA', NULL, NULL),
(110, 'Oncology Clinic', 'Revisit', 'RAPHAEL PETER OSOLO', '058749/22', '2025-10-08', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 06:45:30', '254713326383', '', 0, NULL, 'Outpatient', '', '81', 'Male', 'YALA', NULL, NULL),
(111, 'Oncology Clinic', 'New', 'KENNEDY OTHIM RAGA', '105267/25', '2025-11-05', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 06:47:48', '254720206863', '', 0, NULL, 'Outpatient', '', '67', 'Male', 'HOMABAY', NULL, NULL),
(112, 'Oncology Clinic', 'Revisit', 'TABITHA AMEK', '042785/23', '2025-08-26', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 07:36:30', '254714141901', '', 0, NULL, 'Outpatient', 'Ca Cervix', '63', 'Female', 'NYAKACH', NULL, NULL),
(113, 'Oncology Clinic', 'New', 'beatrice oyugi', '060988/20', '2025-11-05', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 08:34:39', '254733404684', '', 0, NULL, 'Outpatient', '', '53', 'Female', 'migosi', NULL, NULL),
(114, 'Oncology Clinic', 'New', 'ephraim nandiemo', '020829/22', '2025-08-11', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 08:39:47', '254702455467', '', 1, NULL, 'Outpatient', '', '72', 'Male', 'sabatia', 'Seen', NULL),
(115, 'Oncology Clinic', 'Revisit', 'MAXWELL MBALIZI', '089707/25', '2025-08-25', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 08:44:41', '254713723450', '', 0, NULL, 'Outpatient', '', '39', 'Male', 'VIHIGA', NULL, NULL),
(116, 'Oncology Clinic', 'Revisit', 'ALFRED ADENDE', '093450/25', '2025-08-07', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 08:51:00', '254723040927', '', 1, NULL, 'Outpatient', '', '61', 'Male', 'NYALENDA', 'Seen', NULL),
(117, 'Oncology Clinic', 'New', 'Caroline Sarah Oronje', '08612/25', '2025-08-26', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 09:01:43', '254706615792', '', 0, NULL, 'Outpatient', '', '59', 'Female', 'Khwisero', NULL, NULL),
(118, 'Oncology Clinic', 'New', 'agneta nyunja', '108446/25', '2025-08-11', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 09:21:39', '254740477900', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', 'TUMOR', '76', 'Female', 'anyuongi', 'Seen', NULL),
(119, 'Oncology Clinic', 'New', 'AUGUSTINE OKECH', '056681/22', '2025-10-06', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 09:23:45', '254724099733', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', '', '75', 'Male', 'KANYADERA', NULL, NULL),
(120, 'Oncology Clinic', 'New', 'PHOEBE ATIENO', '062385/24', '2025-08-19', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 09:26:22', '254712528477', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', 'CA CERVIX', '44', 'Female', 'DUNGA', NULL, NULL),
(121, 'Oncology Clinic', 'New', 'judith onyango', '094005/25', '2025-08-26', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 10:10:24', '254722957091', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', '', '67', 'Female', 'siaya', NULL, NULL),
(122, 'Oncology Clinic', 'New', 'elizabeth anyango', '064796/20', '2025-08-18', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 10:30:57', '254721845563', '', 1, NULL, 'Outpatient', '', '68', 'Female', 'manyatta', NULL, NULL),
(123, 'Oncology Clinic', 'New', 'brigiter juma', '090783/25', '2025-08-27', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 10:57:59', '254721720964', '', 0, NULL, 'Outpatient', '', '39', 'Female', 'wathorego', NULL, NULL),
(124, 'Oncology Clinic', 'New', 'markvin odhiambo', '063168/24', '2025-08-25', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 11:12:04', '254745727823', '', 0, NULL, 'Outpatient', '', '20', 'Male', 'kibos', NULL, NULL),
(125, 'Oncology Clinic', 'New', 'raphael odoyo', '394984', '2025-08-20', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 11:28:22', '254787759038', '', 1, NULL, 'Outpatient', '', '32', 'Male', 'otonglo', NULL, NULL),
(126, 'Oncology Clinic', 'Revisit', 'HESBORN OTIENO', '062505/24', '2025-08-07', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 11:50:45', '254728462681', '', 1, NULL, 'Outpatient', '', '', 'Male', 'AHERO', 'Seen', NULL),
(127, 'Oncology Clinic', 'Revisit', 'ALAN ODHIAMBO', '104018/25', '2025-08-13', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 12:12:18', '254729788110', '', 1, NULL, 'Outpatient', '', '33', 'Male', 'NYAGANDE', NULL, NULL),
(128, 'Oncology Clinic', 'Revisit', 'MILLICENT ABISAGI', '027912/24', '2025-08-07', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 12:22:10', '254113187822', '', 1, NULL, 'Outpatient', '', '37', 'Female', 'MASENO', 'Seen', NULL),
(129, 'Oncology Clinic', 'Revisit', 'PETER OLANGO', '069423/24', '2025-09-03', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 12:25:43', '254721717837', '', 0, NULL, 'Outpatient', '', '77', 'Male', 'SAKWA', NULL, NULL),
(130, 'Oncology Clinic', 'Revisit', 'margaret adhiambo', '104014/25', '2025-09-02', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 12:32:07', '254719174354', 'lochiel48@gmail.com', 0, NULL, 'Outpatient', '', '61', 'Female', 'ugunja', NULL, NULL),
(131, 'Oncology Clinic', 'Revisit', 'IMMACULATE ATIENO OKITE', '081995/25', '2025-08-27', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 12:45:02', '254720671726', '', 0, NULL, 'Outpatient', '', '42', 'Female', 'RIAT', NULL, NULL),
(132, 'Oncology Clinic', 'Revisit', 'JOSEPH ODONGO', '104059/25', '2025-08-07', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 13:05:45', '254705373783', '', 1, NULL, 'Outpatient', '', '79', 'Male', 'URURI', 'Seen', NULL),
(133, 'Oncology Clinic', 'Revisit', 'RACHEL ORESO JUMA', '048243/23', '2025-08-27', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 13:21:09', '', '', 0, NULL, 'Outpatient', '', '57', 'Female', 'NYAKACH', NULL, NULL),
(134, 'Oncology Clinic', 'Revisit', 'EUNICE AKEYO', '102611/25', '2025-08-07', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 13:33:21', '254716619097', '', 1, NULL, 'Outpatient', '', '50', 'Female', 'NYAKACH', 'Seen', NULL),
(135, 'Oncology Clinic', 'Revisit', 'HELLEN AMOTE', '041399/17', '2025-08-07', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 13:35:31', '254726709045', '', 1, NULL, 'Outpatient', '', '44', 'Female', 'MANYATTA', 'Seen', NULL),
(136, 'Oncology Clinic', 'Revisit', 'MICHAEL OBONGO OKEYO', '073605/25', '2025-08-13', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 13:37:34', '254714316177', '', 2, 'WRONG DATE', 'Outpatient', '', '62', 'Male', 'ACHEGO', NULL, NULL),
(137, 'Oncology Clinic', 'Revisit', 'MICHAEL OBONGO OKEYO', '073605/25', '2025-08-07', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-06 13:43:33', '254714316177', '', 1, NULL, 'Outpatient', '', '62', 'Male', 'ACHEGO', 'Seen', NULL),
(138, 'Oncology Clinic', 'Revisit', 'jane anyango', '084360/25', '2025-08-11', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 06:26:36', '254729370630', '', 1, NULL, 'Outpatient', '', '62', 'Female', 'rachuonyo', 'Seen', NULL),
(139, 'Oncology Clinic', 'New', 'DORIS MOTH', '009289/23', '2025-09-17', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 07:09:14', '254740153264', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', 'CA SOMACH', '60', 'Female', 'HOMABAY', NULL, NULL),
(140, 'Oncology Clinic', 'New', 'ALFRED ETASI', '044000/20', '2025-08-13', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 07:30:30', '254715560737', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', 'CA ESOPHAGUS', '57', 'Male', 'MADEYA', NULL, NULL),
(141, 'Oncology Clinic', 'New', 'GRACE KANINI', '08875/21', '2025-11-06', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 07:53:36', '254723296996', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', 'GIST', '71', 'Male', 'MASENO', NULL, NULL),
(142, 'Oncology Clinic', 'New', 'TOMMY OANO', '010912/23', '2025-11-13', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 07:58:51', '254791751406', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', 'GIST', '50', 'Male', 'AHERO', NULL, NULL),
(143, 'Oncology Clinic', 'New', 'RISPER ADONGO', '109166/25', '2025-08-14', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 08:13:28', '254794155258', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', 'CA BREAST', '33', 'Female', 'UGUNJA', 'Seen', NULL),
(144, 'Oncology Clinic', 'New', 'ALICE ATIENO', '108848/25', '2025-08-11', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 09:10:57', '254728493648', '', 1, NULL, 'Outpatient', '', '51', 'Female', 'KISII', 'Seen', NULL),
(145, 'Oncology Clinic', 'New', 'MAUREEN ATIENO', '069452/24', '2025-08-28', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 09:15:49', '254713015003', '', 0, NULL, 'Outpatient', '', '47', 'Female', 'BONDO', NULL, NULL),
(146, 'Oncology Clinic', 'New', 'MARGARET ABIRA', '076293/23', '2025-08-11', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 09:17:11', '254720932027', '', 1, NULL, 'Outpatient', '', '64', 'Female', 'KOROWE', 'Seen', NULL),
(147, 'Oncology Clinic', 'New', 'STEPHEN ONYANGO ', '061302/24', '2025-08-21', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 09:20:01', '254710297715', '', 1, NULL, 'Outpatient', '', '50', 'Male', 'SIAYA', 'Seen', NULL),
(148, 'Oncology Clinic', 'Revisit', 'john ochieng oketch', '011786/15', '2025-08-11', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 09:43:05', '254734896832', '', 1, NULL, 'Outpatient', '', '72', 'Male', 'lolwe', 'Seen', NULL),
(149, 'Oncology Clinic', 'Revisit', 'DORCAS OWITI', '087344/25', '2025-08-13', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 09:45:17', '254759744146', '', 1, NULL, 'Outpatient', '', '30', 'Female', 'GEM', NULL, NULL),
(150, 'Oncology Clinic', 'Revisit', 'MARASHANA RAYAH', '062913/24', '2025-08-18', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 09:46:40', '254742483627', '', 1, NULL, 'Outpatient', '', '10', 'Female', 'KITMIKAY', NULL, NULL),
(151, 'Oncology Clinic', 'New', 'JOSEPH ODONGO', '104059/25', '2025-08-11', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 10:01:40', '254705373783', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', 'ca prostate', '79', 'Female', 'URURI', 'Seen', NULL),
(152, 'Oncology Clinic', 'New', 'TIMOTHY OSUKUKU', '09449/25', '2025-08-28', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 10:08:10', '254715651855', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', '', '21', 'Male', 'KOLANYA', NULL, NULL),
(153, 'Oncology Clinic', 'New', 'BENIDA MUHONJA', '039625/24', '2025-08-11', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 10:13:51', '254721553023', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', 'CA BREAST', '77', 'Female', 'VIHIGA', 'Seen', NULL),
(154, 'Oncology Clinic', 'New', 'ALFRED MIGOT', '035272/24', '2025-11-06', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 11:33:56', '254729174954', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', '', '67', 'Male', 'SEME', NULL, NULL),
(155, 'Oncology Clinic', 'New', 'JANE WASANG OGANGA', '090395/25', '2025-08-14', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 11:36:13', '254746507827', 'cindyasande@gmail.com', 1, NULL, 'Outpatient', '', '80', 'Male', 'BONDO', 'Seen', NULL),
(156, 'Oncology Clinic', 'New', 'ZACHARIA BUSIENEI', '107342/25', '2025-08-28', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 11:38:05', '254705323310', 'cindyasande@gmail.com', 0, NULL, 'Outpatient', '', '59', 'Male', 'SIGOWET', NULL, NULL),
(157, 'Oncology Clinic', 'Revisit', 'ROSE OWOKO', '019231/19', '2026-02-12', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 11:43:36', '254714021738', '', 0, NULL, 'Outpatient', '', '30', 'Female', 'KORU', NULL, NULL),
(158, 'Oncology Clinic', 'Revisit', 'JULIUS OBONYO', '098967/25', '2025-08-13', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 11:46:11', '254791185119', '', 2, 'WRONG DATE', 'Outpatient', '', '51', 'Male', 'HOMABAY', NULL, NULL),
(159, 'Oncology Clinic', 'Revisit', 'LEWNIDA ATIENO', '091585/25', '2025-08-27', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 11:50:41', '254712948273', '', 0, NULL, 'Outpatient', '', '43', 'Female', 'SIAYA', NULL, NULL),
(160, 'Oncology Clinic', 'New', 'MONICA OWITI', '096841/25', '2025-08-20', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 11:54:17', '254728128137', '', 1, NULL, 'Outpatient', '', '73', 'Female', 'BONDO', NULL, NULL),
(161, 'Oncology Clinic', 'New', 'JOHN OREMO', '076330/25', '2025-08-14', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 11:55:45', '254742592970', '', 1, NULL, 'Outpatient', '', '70', 'Male', 'MAMBOLEO', 'Seen', NULL),
(162, 'Oncology Clinic', 'New', 'MILLICENT ABISAGI', '027912/24', '2025-08-14', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 11:56:45', '254113187822', '', 1, NULL, 'Outpatient', '', '37', 'Female', 'MASENO', 'Seen', NULL),
(163, 'Oncology Clinic', 'New', 'JANE ATIENO', '059631/2018', '2025-08-27', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 12:00:03', '254788638570', '', 0, NULL, 'Outpatient', '', '51', 'Female', 'KOMBEWA', NULL, NULL),
(164, 'Oncology Clinic', 'New', 'ANAH ACHIENG MBAYI', '078200/25', '2025-08-26', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 12:02:21', '254715594091', '', 0, NULL, 'Outpatient', '', '67', 'Female', 'SEME', NULL, NULL),
(165, 'Oncology Clinic', 'New', 'CHARLES OMWONYO', '049685/23', '2025-11-06', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 12:36:08', '254722162910', '', 0, NULL, 'Outpatient', '', '58', 'Male', 'MILIMANI', NULL, NULL),
(166, 'Oncology Clinic', 'New', 'MARGARET ACHULA', '052544/2016', '2025-08-11', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 13:09:07', '254790887083', '', 2, 'WRONG OUTPATIENT NUMBER', 'Outpatient', '', '74', 'Female', 'KISUMU', NULL, NULL),
(167, 'Oncology Clinic', 'Revisit', 'MARGARET ACHULA', '109221/25', '2025-08-11', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 13:12:37', '254790887083', '', 1, NULL, 'Outpatient', '', '74', 'Female', 'NYAKACH', 'Seen', NULL),
(168, 'Oncology Clinic', 'Revisit', 'MERINE ATIENO', '052544/2016', '2025-08-12', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 13:14:02', '254703779725', '', 1, NULL, 'Outpatient', '', '49', 'Female', 'KISUMU', NULL, NULL),
(169, 'Oncology Clinic', 'New', 'PETER NGERE', '089896/25', '2025-08-19', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 13:16:24', '254714250698', '', 1, NULL, 'Outpatient', '', '70', 'Male', 'KENDUBAY', NULL, NULL),
(170, 'Oncology Clinic', 'New', 'JOASH OKORE', '108482/25', '2025-08-11', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-07 13:18:07', '254718759790', '', 1, NULL, 'Outpatient', '', '47', 'Male', 'NYAHERA', 'Seen', NULL),
(171, 'Oncology Clinic', 'New', 'JULIUS OBONYO', '0791185/19', '2025-08-21', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-08 06:53:09', '254791185119', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', 'CA RECTUM', '51', 'Male', 'KASIPUL KABONDO', 'Seen', NULL),
(172, 'Oncology Clinic', 'New', 'CONSTANCI ATIENO', '101252/25', '2025-08-13', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-08 07:04:25', '254719594883', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', 'CA ESOPHAGUS', '69', 'Female', 'SEME', NULL, NULL),
(173, 'Oncology Clinic', 'New', 'JOSEPH MAKUHA ALINYO', '106796/25', '2025-08-13', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-08 07:12:50', '254743699481', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', 'CA PROSTATE', '64', 'Male', 'VIHIGA', NULL, NULL),
(174, 'Oncology Clinic', 'Revisit', 'ALEX MWANDA', '074782/25', '2025-08-25', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-08 08:21:09', '254723035273', '', 0, NULL, 'Outpatient', '', '12', 'Male', 'ALEGO', NULL, NULL),
(175, 'Oncology Clinic', 'New', 'GAUDENCIA ADHIAMBO JUMA', '065391/24', '2025-08-26', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-08 11:21:34', '254725265978', '', 0, NULL, 'Outpatient', '', '61', 'Female', 'AWASI', NULL, NULL),
(176, 'Oncology Clinic', 'New', 'GEOFREY ODHIAMBO ODIMA', '065415/23', '2025-08-25', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-08 11:36:51', '254712794725', '', 0, NULL, 'Outpatient', '', '42', 'Male', 'NYAKACH', NULL, NULL),
(177, 'Oncology Clinic', 'New', 'PAUL OCHIENG NGASI', '024861/24', '2025-08-25', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-08 11:38:59', '254742132267', '', 0, NULL, 'Outpatient', '', '', 'Male', 'SINYOLO', NULL, NULL),
(178, 'Oncology Clinic', 'Revisit', 'DIVONNE OWUOR', '108699/25', '2025-08-20', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-08 12:42:45', '254705978024', '', 1, NULL, 'Outpatient', '', '47', 'Male', 'OJOLA', NULL, NULL),
(179, 'Oncology Clinic', 'Revisit', 'LAWRENCE OSAWA', '102283/25', '2025-08-11', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-08 12:44:18', '254711121064', '', 1, NULL, 'Outpatient', '', '60', 'Male', 'SEME', 'Seen', NULL),
(180, 'Oncology Clinic', 'Revisit', 'JAMES ASIENGWA', '077171/2025', '2025-08-21', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 06:06:25', '254718105956', '', 1, NULL, 'Outpatient', '', '67', 'Male', 'MIGOSI', 'Seen', NULL),
(181, 'Oncology Clinic', 'New', 'ELIJAH OCHIENG', '093859/25', '2025-08-13', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 06:07:55', '254798855253', '', 1, NULL, 'Outpatient', '', '26', 'Male', 'MAMBOLEO', NULL, NULL),
(182, 'Oncology Clinic', 'Revisit', 'EPHA ALOSA', '408492', '2025-08-12', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 06:14:44', '254759861066', '', 1, NULL, 'Outpatient', '', '86', 'Female', 'NYAWITA', NULL, NULL),
(183, 'Oncology Clinic', 'New', 'JANE ACHIENG', '29265/13', '2025-08-13', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 07:04:43', '25472757983', '', 1, NULL, 'Outpatient', '', '53', 'Female', 'KADIJO', NULL, NULL),
(184, 'Oncology Clinic', 'New', 'JAMES CHEPKOI', '393747', '2025-08-21', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 07:28:45', '254706420844', '', 1, NULL, 'Outpatient', '', '60', 'Male', 'KAPSENGERE', 'Not Seen', 'CLIENT DID NOT COME'),
(185, 'Oncology Clinic', 'New', 'MESHACK OGADI', '078855/25', '2025-08-20', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 07:57:45', '254722475782', '', 2, 'WRONG DATE', 'Outpatient', '', '77', 'Male', 'GEM', NULL, NULL),
(186, 'Oncology Clinic', 'New', 'LIVINGSTONE OMFUOKO', '046311/24', '2025-08-25', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 08:37:18', '254712613388', '', 0, NULL, 'Outpatient', '', '81', 'Male', 'KISUMU', NULL, NULL),
(187, 'Oncology Clinic', 'New', 'MARY ADUR', '065992/24', '2026-02-10', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 09:20:24', '254724305889', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', 'CA VULVA', '49', 'Female', 'BONDO', NULL, NULL),
(188, 'Oncology Clinic', 'New', 'DOLPHIN ADOYO PIUS', '001561/19', '2025-09-01', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 10:14:38', '254705292829', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', '', '75', 'Female', 'MANYATTA', NULL, NULL),
(189, 'Oncology Clinic', 'Revisit', 'MARGARET ABIRA', '076293/23', '2025-08-13', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 10:37:13', '254720932027', '', 1, NULL, 'Outpatient', '', '64', 'Female', 'KOROWE', NULL, NULL),
(190, 'Oncology Clinic', 'New', 'david odunga', '015510/24', '2025-09-10', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 11:07:50', '254707512967', '', 0, NULL, 'Outpatient', '', '', 'Male', 'kadibo', NULL, NULL),
(191, 'Oncology Clinic', 'New', 'john mikwaya', '085673/23', '2025-09-04', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 11:18:07', '254711718521', '', 0, NULL, 'Outpatient', '', '73', 'Male', 'uyoma', NULL, NULL),
(192, 'Oncology Clinic', 'New', 'elizabeth waga', '413062', '2025-08-20', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 11:23:15', '254708281920', '', 1, NULL, 'Outpatient', '', '68', 'Female', 'gem', NULL, NULL),
(193, 'Oncology Clinic', 'New', 'florence adamba', '412412', '2025-08-20', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 11:25:37', '254703287386', '', 1, NULL, 'Outpatient', '', '75', 'Female', 'hamisi', NULL, NULL),
(194, 'Oncology Clinic', 'New', 'faith chebet', '044396/24', '2025-11-06', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 11:27:18', '254723207662', '', 0, NULL, 'Outpatient', '', '32', 'Female', 'kericho', NULL, NULL),
(195, 'Oncology Clinic', 'New', 'lydia luta', '100742/25', '2025-08-14', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 11:43:59', '254727810822', '', 1, NULL, 'Outpatient', '', '63', 'Female', 'maseno', 'Seen', NULL),
(196, 'Oncology Clinic', 'New', 'brenda atieno', '094615/25', '2025-09-01', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 11:48:17', '254759666108', '', 0, NULL, 'Outpatient', '', '29', 'Female', 'nyakach', NULL, NULL),
(197, 'Oncology Clinic', 'New', 'caleb ouma', '099205/25', '2025-08-18', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 11:55:10', '254723891608', '', 1, NULL, 'Outpatient', '', '52', 'Male', 'GEM', NULL, NULL),
(198, 'Oncology Clinic', 'New', 'susan adhiambo', '109770/25', '2025-08-13', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 11:56:27', '254706990536', '', 1, NULL, 'Outpatient', '', '', 'Female', 'seme', NULL, NULL),
(199, 'Oncology Clinic', 'New', 'catherine micere', '089247/25', '2025-09-01', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 13:07:11', '254720001664', '', 0, NULL, 'Outpatient', '', '', 'Female', 'bumala', NULL, NULL),
(200, 'Oncology Clinic', 'New', 'Joseph Owaka', '411399', '2025-08-13', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 13:14:21', '254721893179', 'jootrh@gmail.com', 1, NULL, 'Outpatient', '', '45', 'Male', 'Chiga', NULL, NULL),
(201, 'Oncology Clinic', 'New', 'EUNICE AKEYO', '102611/25', '2025-09-01', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 13:15:58', '254716619097', 'jootrh@gmail.com', 0, NULL, 'Outpatient', '', '50', 'Female', 'NYAKACH', NULL, NULL),
(202, 'Oncology Clinic', 'New', 'JOASH OKORE', '108482/25', '2025-09-01', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 13:20:02', '254718759790', 'jootrh@gmail.com', 0, NULL, 'Outpatient', '', '47', 'Male', 'NYAHERA', NULL, NULL),
(203, 'Oncology Clinic', 'New', 'Brian Omondi', '077730/21', '2025-08-18', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 13:22:06', '254759132568', 'jootrh@gmail.com', 1, NULL, 'Outpatient', '', '14', 'Male', 'Kapuonja', NULL, NULL),
(204, 'Oncology Clinic', 'Revisit', 'Alfred Odende', '093450/23', '2025-09-01', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 13:24:10', '254723040927', 'jootrh@gmail.com', 0, NULL, 'Outpatient', '', '61', 'Male', 'Nyalenda', NULL, NULL),
(205, 'Oncology Clinic', 'New', 'Dorcus Awino', '103643/25', '2025-08-13', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 13:26:33', '254721857346', 'jootrh@gmail.com', 1, NULL, 'Outpatient', '', '51', 'Female', 'Kanyamedha', NULL, NULL),
(206, 'Oncology Clinic', 'New', 'Jane Atieno', '069876/24', '2025-09-01', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 13:28:47', '254769591595', 'jootrh@gmail.com', 0, NULL, 'Outpatient', '', '35', 'Female', 'Kanyamedha', NULL, NULL),
(207, 'Oncology Clinic', 'New', 'JOAN OCHIENG', '095114/25', '2025-09-01', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 13:30:37', '254702405166', '', 0, NULL, 'Outpatient', '', '3', 'Female', 'MIGORI', NULL, NULL),
(208, 'Oncology Clinic', 'Revisit', 'LAWRENCE OSAWA', '102283/25', '2025-08-21', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 13:36:48', '254711121064', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', '', '60', 'Male', 'SEME', 'Seen', NULL),
(209, 'Oncology Clinic', 'New', 'CHARLES OKOLO', '108704/25', '2025-08-13', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 13:39:00', '254710897727', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', '', '46', 'Male', 'LWANDA', NULL, NULL),
(210, 'Oncology Clinic', 'New', 'DAVID OTIENO BODO', '406661', '2025-09-01', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 14:14:36', '254722118493', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', '', '46', 'Male', 'KIREMBE', NULL, NULL),
(211, 'Oncology Clinic', 'Revisit', 'jane anyango', '084360/25', '2025-09-02', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-11 14:21:58', '254729370630', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', '', '62', 'Female', 'rachuonyo', NULL, NULL),
(212, 'Oncology Clinic', 'New', 'merine atieno amollo', '052544/2016', '2025-11-11', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-12 07:10:29', '254703777925', '', 0, NULL, 'Outpatient', '', '74', 'Female', 'KISUMU', NULL, NULL),
(213, 'Oncology Clinic', 'New', 'JOYCE PAMELA', '015873/24', '2025-09-02', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-12 07:35:21', '254722671466', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', '', '70', 'Female', 'UKWALA', NULL, NULL),
(214, 'Oncology Clinic', 'New', 'MARY OKONGO', '102798/25', '2025-08-18', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-12 07:44:42', '254769357935', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', 'CA ESOPHAGUS', '65', 'Female', 'KAJULU', NULL, NULL),
(215, 'Oncology Clinic', 'New', 'OLGA AOKO OCHIENG', '094464/25', '2025-08-13', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-12 07:57:47', '254792494946', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', 'CA SINUS', '37', 'Female', 'RUSINGA', NULL, NULL),
(216, 'Oncology Clinic', 'New', 'BENTA AUMA', '072894/25', '2025-09-02', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-12 08:03:43', '254710124985', '', 0, NULL, 'Outpatient', '', '50', 'Female', 'UKWALA', NULL, NULL),
(217, 'Oncology Clinic', 'Revisit', 'BETTY MHONJA', '015779/14', '2025-08-19', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-12 08:22:15', '254714671498', '', 1, NULL, 'Outpatient', '', '44', 'Female', 'UKWELI', NULL, NULL),
(218, 'Oncology Clinic', 'Revisit', 'SILIBIA ORWA', '085739/18', '2025-08-14', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-12 08:41:54', '254768584676', '', 1, NULL, 'Outpatient', '', '80', 'Female', 'SIAYA', 'Seen', NULL),
(219, 'Oncology Clinic', 'Revisit', 'SYPROSA OLUOCH', '078298/25', '2025-08-19', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-12 08:43:47', '254721322320', '', 1, NULL, 'Outpatient', '', '70', 'Female', 'OBAMBO', NULL, NULL),
(220, 'Oncology Clinic', 'Revisit', 'EDWIN OGOT', '099556/25', '2025-09-03', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-12 08:47:41', '254718887435', '', 0, NULL, 'Outpatient', '', '28', 'Male', 'RABUOR', NULL, NULL),
(221, 'Oncology Clinic', 'Revisit', 'ephraim nandiemo', '020829/22', '2025-10-01', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-12 08:51:45', '254702455467', '', 0, NULL, 'Outpatient', '', '72', 'Male', 'sabatia', NULL, NULL),
(222, 'Oncology Clinic', 'Revisit', 'MWANAIDI OMOR ODHIAMBO', '005509/23', '2026-02-10', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-12 09:16:47', '254724291756', '', 0, NULL, 'Outpatient', '', '58', 'Female', 'SAKWA', NULL, NULL),
(223, 'Oncology Clinic', 'Revisit', 'ZILPER OKIRO', '090530/19', '2025-08-14', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-12 09:19:16', '254713510957', '', 1, NULL, 'Outpatient', '', '74', 'Female', 'OSIRI', 'Seen', NULL),
(224, 'Oncology Clinic', 'New', 'JULUA AKONGO', '109963/25', '2025-08-20', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-12 09:31:53', '254712344730', '', 1, NULL, 'Outpatient', '', '73', 'Female', 'SEME', NULL, NULL),
(225, 'Oncology Clinic', 'Revisit', 'JAPHETH OBONYO', '014985/23', '2025-10-01', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-12 09:38:24', '254722983847', '', 0, NULL, 'Outpatient', '', '70', 'Male', 'KACHOGO', NULL, NULL),
(226, 'Oncology Clinic', 'Revisit', 'REGINAH OUMA', ' 106366/25', '2025-08-19', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-12 10:07:40', '254701522386', '', 1, NULL, 'Outpatient', '', '66', 'Female', 'NYAKACH', NULL, NULL),
(227, 'Oncology Clinic', 'Revisit', 'NAUM OWINO', '082645/25', '2025-08-28', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-12 10:56:39', '254712975189', '', 0, NULL, 'Outpatient', '', '67', 'Male', 'MASENO', NULL, NULL),
(228, 'Oncology Clinic', 'Revisit', 'ABIGAEL FAVOUR ARAKA', '049462/24', '2025-08-26', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-12 11:02:21', '254725116301', '', 0, NULL, 'Outpatient', '', '18', 'Female', 'SIAYA', NULL, NULL),
(229, 'Oncology Clinic', 'Revisit', 'ELIZABETH OSODO', '031285/24', '2025-11-11', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-12 11:04:21', '254718345321', '', 0, NULL, 'Outpatient', '', '40', 'Female', 'MANYATTA', NULL, NULL),
(230, 'Oncology Clinic', 'New', 'MAURICE ODONGO', '081201/22', '2025-09-03', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-12 11:16:29', '254722634864', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', '', '51', 'Male', 'BONDO', NULL, NULL),
(231, 'Oncology Clinic', 'Revisit', 'EPHA ALOSA', '408492', '2025-09-03', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-12 11:25:22', '254759861066', 'cindyasande@gmail.com', 0, NULL, 'Outpatient', 'CA BREAST', '86', 'Female', 'NYAWITA', NULL, NULL),
(232, 'Oncology Clinic', 'New', 'JENIPHER ALUOCH ADALA', '023431/24', '2025-09-02', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-12 11:32:23', '254722629633', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', 'CA BREAST', '60', 'Female', 'NYAMASARIA', NULL, NULL),
(233, 'Oncology Clinic', 'Revisit', 'SAMWEL OKADO ABONYO', '092490/25', '2025-11-12', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-12 12:34:15', '254734902585', '', 0, NULL, 'Outpatient', '', '75', 'Male', 'KOKWIRI', NULL, NULL),
(234, 'Oncology Clinic', 'New', 'JABBY JENIFER', '110011/25', '2025-11-11', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-12 12:35:55', '254713978958', '', 0, NULL, 'Outpatient', '', '35', 'Female', 'RABUOR', NULL, NULL),
(235, 'Oncology Clinic', 'Revisit', 'fredrick otieno', '072817/21', '2025-08-20', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 06:47:52', '254720174387', '', 1, NULL, 'Outpatient', '', '19', 'Male', 'kisumu', NULL, NULL),
(236, 'Oncology Clinic', 'Revisit', 'Dorcus Awino', '103643/25', '2025-11-12', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 07:11:50', '254721857346', 'jootrh@gmail.com', 0, NULL, 'Outpatient', '', '51', 'Female', 'Kanyamedha', NULL, NULL),
(237, 'Oncology Clinic', 'Revisit', 'ALFRED ETASI', '044000/20', '2025-08-14', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 07:41:35', '254715560737', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', '', '57', 'Male', 'MADEYA', 'Seen', NULL),
(238, 'Oncology Clinic', 'New', 'clinton odiwuor', '090360/25', '2025-09-10', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 08:00:13', '254768358183', '', 0, NULL, 'Outpatient', '', '', 'Male', 'kocha7', NULL, NULL),
(239, 'Oncology Clinic', 'New', 'EDWARD MAHONGA', '089316/21', '2025-11-12', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 08:04:06', '254710841971', '', 0, NULL, 'Outpatient', '', '', 'Male', 'VIHIGA', NULL, NULL),
(240, 'Oncology Clinic', 'New', 'DUNCAN ALOUCH OMONDI', '036983/24', '2025-08-14', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 08:24:27', '254758471468', '', 1, NULL, 'Outpatient', '', '', 'Male', 'BWOYE', 'Seen', NULL),
(241, 'Oncology Clinic', 'New', 'LILIAN ATIENO OKUOGA', '0085519/25', '2025-09-03', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 08:56:49', '254713592235', '', 0, NULL, 'Outpatient', '', '', 'Female', 'RIAT', NULL, NULL),
(242, 'Oncology Clinic', 'Revisit', 'ALICE AUMA ONYANGO', '105045/25', '2025-08-26', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 09:27:54', '254769924976', '', 0, NULL, 'Outpatient', '', '46', 'Female', 'AHERO', NULL, NULL),
(243, 'Oncology Clinic', 'Revisit', 'OLGA AOKO OCHIENG', '094464/25', '2025-08-18', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 09:32:39', '254792494946', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', '', '37', 'Female', 'RUSINGA', NULL, NULL),
(244, 'Oncology Clinic', 'Revisit', 'CHRIS BRIGHTONE', '092839/25', '2025-08-27', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 09:34:58', '254721706668', '', 0, NULL, 'Outpatient', '', '10', 'Male', 'SEME', NULL, NULL),
(245, 'Oncology Clinic', 'Revisit', 'MARGARET ABIRA', '076292/23', '2025-08-14', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 09:36:29', '254720703680', '', 1, NULL, 'Outpatient', '', '64', 'Female', 'KOROWE', 'Seen', NULL),
(246, 'Oncology Clinic', 'New', 'JAMES OTIENO', '110154/25', '2025-08-20', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 09:38:03', '254792139396', '', 1, NULL, 'Outpatient', '', '72', 'Male', 'RARIEDA', NULL, NULL),
(247, 'Oncology Clinic', 'Revisit', 'MARGARET ACHULA', '10922`1/25', '2025-09-03', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 11:13:32', '254790887083', '', 0, NULL, 'Outpatient', '', '74', 'Female', 'NYAKACH', NULL, NULL),
(248, 'Oncology Clinic', 'Revisit', 'alice nyalanga chogo', '102568/25', '2025-08-18', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 11:15:38', '254711450105', '', 1, NULL, 'Outpatient', '', '58', 'Female', 'luanda', NULL, NULL),
(249, 'Oncology Clinic', 'Revisit', 'CARREN JALANGO', '055033/20', '2025-09-10', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 11:17:49', '254716873166', '', 0, NULL, 'Outpatient', '', '60', 'Female', 'AHERO', NULL, NULL),
(250, 'Oncology Clinic', 'Revisit', 'ROSE ATIENO ADIYO', '412554', '2025-08-20', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 11:42:13', '254740067552', '', 1, NULL, 'Outpatient', '', '68', 'Female', 'SEME', NULL, NULL),
(251, 'Oncology Clinic', 'Revisit', 'MARGARET WAHETO', '060498/23', '2025-11-13', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 11:50:50', '254722216004', '', 0, NULL, 'Outpatient', '', '61', 'Female', 'NYAWITA', NULL, NULL),
(252, 'Oncology Clinic', 'Revisit', 'CHRISTINE JEMIMA', '098500/25', '2025-08-19', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 11:53:46', '254740943440', '', 1, NULL, 'Outpatient', '', '48', 'Female', 'EBUSAKAMI', NULL, NULL),
(253, 'Oncology Clinic', 'Revisit', 'GETANGE ALICE', '098519/25', '2025-08-27', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 12:05:03', '254711914469', '', 0, NULL, 'Outpatient', '', '67', 'Female', 'NYAMACHE', NULL, NULL),
(254, 'Oncology Clinic', 'Revisit', 'TAMIRA ATIENO', '108535/25', '2025-08-20', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 12:06:37', '254758382431', '', 1, NULL, 'Outpatient', '', '2', 'Female', 'SIAYA', NULL, NULL),
(255, 'Oncology Clinic', 'Revisit', 'WILFRIDA ATIENO', '099787/25', '2025-09-03', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 12:08:47', '254706675870', '', 0, NULL, 'Outpatient', '', '78', 'Female', 'AWASI', NULL, NULL),
(256, 'Oncology Clinic', 'Revisit', 'ROSE ODIEMBA', '098482/25', '2025-09-03', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 12:10:27', '254797632811', '', 0, NULL, 'Outpatient', '', '36', 'Female', 'ASEMBO', NULL, NULL),
(257, 'Oncology Clinic', 'Revisit', 'CAROLINE SIRIMA', '095162/25', '2025-09-02', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 12:11:56', '254700794465', '', 0, NULL, 'Outpatient', '', '52', 'Female', 'NYALENDA', NULL, NULL),
(258, 'Oncology Clinic', 'Revisit', 'PRISCA ADHIAMBO', '107750/25', '2025-09-03', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 12:14:43', '254710373033', '', 0, NULL, 'Outpatient', '', '56', 'Female', 'KENDUBAY', NULL, NULL),
(259, 'Oncology Clinic', 'Revisit', 'MONICA AKEYO', '089734/25', '2025-09-03', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 12:15:57', '254716849712', '', 0, NULL, 'Outpatient', '', '62', 'Female', 'MIWANI', NULL, NULL),
(260, 'Oncology Clinic', 'Revisit', 'MARY ATIENO', '106612/25', '2025-09-03', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 12:17:27', '254716346137', '', 0, NULL, 'Outpatient', '', '54', 'Female', 'NYAMASARIA', NULL, NULL),
(261, 'Oncology Clinic', 'Revisit', 'JOSEPH OWAKA', '110186/25', '2025-08-27', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 12:22:00', '254721893179', '', 2, 'WRONG DATE', 'Outpatient', '', '75', 'Male', 'CHIGA', NULL, NULL),
(262, 'Oncology Clinic', 'Revisit', 'MILKA AUMA', '093114/25', '2025-08-18', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 12:23:28', '254710305380', '', 1, NULL, 'Outpatient', '', '30', 'Female', 'MIGINGO', NULL, NULL),
(263, 'Oncology Clinic', 'Revisit', 'SIMON OKOTH', '081657/23', '2025-08-14', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 12:31:21', '254729440477', '', 1, NULL, 'Outpatient', '', '46', 'Male', 'CHEMELIL', 'Seen', NULL),
(264, 'Oncology Clinic', 'Revisit', 'CHRISTINE AWUOR', '099746', '2025-09-03', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 12:33:35', '254111328673', '', 0, NULL, 'Outpatient', '', '29', 'Female', 'ALEGO', NULL, NULL),
(265, 'Oncology Clinic', 'Revisit', 'MARY ADHIAMBO OKOTH', '057439/24', '2025-09-03', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 12:39:56', '254717759835', '', 0, NULL, 'Outpatient', '', '75', 'Female', 'SIDINDI', NULL, NULL),
(266, 'Oncology Clinic', 'New', 'KELLAN MINYARI', '110184/25', '2025-08-20', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 12:42:05', '254715866328', '', 1, NULL, 'Outpatient', '', '47', 'Female', 'MAJENGO', NULL, NULL),
(267, 'Oncology Clinic', 'Revisit', 'AGNETA NYUNJA', '108946/25', '2025-08-27', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 12:47:20', '254740477900', '', 0, NULL, 'Outpatient', '', '76', 'Female', 'ANYUONGI', NULL, NULL),
(268, 'Oncology Clinic', 'Revisit', 'JOSEPH MAKUHA ALINYO', '106796/25', '2025-08-20', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 12:51:49', '254743699481', 'jootrhe@gmail.com', 1, NULL, 'Outpatient', '', '64', 'Male', 'VIHIGA', NULL, NULL),
(269, 'Oncology Clinic', 'Revisit', 'GLADYS NGINA', '098997/25', '2025-08-20', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 13:00:49', '254729742306', '', 2, 'WRONG DATE', 'Outpatient', '', '47', 'Female', 'ALEGO', NULL, NULL),
(270, 'Oncology Clinic', 'New', 'GRACE LUMUMBA', '110178/25', '2025-08-14', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 13:03:24', '254799251010', '', 1, NULL, 'Outpatient', '', '33', 'Female', 'HOMABAY', 'Seen', NULL),
(271, 'Oncology Clinic', 'New', 'GLADYS NGINA', '098997/25', '2025-08-21', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 13:07:30', '254729742306', '', 1, NULL, 'Outpatient', '', '47', 'Female', 'ALEGO', 'Seen', NULL),
(272, 'Oncology Clinic', 'New', 'JOSEPH OWAKA', 'JOSEPH OWAKA', '2025-09-11', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 13:24:50', '254721893179', '', 0, NULL, 'Outpatient', 'CA PENILE', '75', 'Male', 'CHIGA', NULL, NULL),
(273, 'Oncology Clinic', 'Revisit', 'susan adhiambo', '109770/25', '2025-08-20', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 13:40:39', '254706990536', 'jootrhe@gmail.com', 2, 'WRONG DATE', 'Outpatient', 'DIFFUSE LARGE B CELL LYMPHOMA\r\n', '33', 'Female', 'seme', NULL, NULL),
(274, 'Oncology Clinic', 'New', 'JOYCE NAFULA NATO', '110204/25', '2025-08-14', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-13 14:19:09', '254705491699', 'cindyasande@gmail.com', 1, NULL, 'Outpatient', 'CA RECTUM', '63', 'Female', 'BUNGOMA', 'Seen', NULL),
(275, 'Oncology Clinic', 'Revisit', 'CHARLES OKOLO', '108704/25', '2025-09-03', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-14 06:21:14', '254710897727', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', '', '46', 'Male', 'LWANDA', NULL, NULL),
(276, 'Oncology Clinic', 'Revisit', 'MILCAH A OCHERE', '106579/25', '2025-09-04', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-14 07:26:36', '254718735572', '', 0, NULL, 'Outpatient', '', '29', 'Female', 'BONDO', NULL, NULL),
(277, 'Oncology Clinic', 'New', 'WALTER ADERO OKONGO', '017713/2017', '2025-09-11', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-14 08:48:30', '254720661075', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', 'CA PROSTATE', '82', 'Male', 'KARATENG', NULL, NULL),
(278, 'Oncology Clinic', 'New', 'SILIBIA ORWA', '085739/18', '2025-09-03', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-14 09:21:07', '254710278290', '', 0, NULL, 'Outpatient', '', '80', 'Female', 'SIAYA', NULL, NULL),
(279, 'Oncology Clinic', 'New', 'SAMSON OTIENO', '103869/25', '2025-08-18', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-14 09:25:47', '254768390555', '', 1, NULL, 'Outpatient', 'PYOGENIC GRANULOMA', '43', 'Male', 'MANYATTA', NULL, NULL),
(280, 'Oncology Clinic', 'Revisit', 'DORCUS OWITI', '087344/25', '2025-08-20', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-14 09:46:43', '254759744140', '', 1, NULL, 'Outpatient', '', '30', 'Female', 'SIAYA', NULL, NULL),
(281, 'Oncology Clinic', 'Revisit', 'JANE WASANG OGANGA', '090395/25', '2025-08-18', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-14 10:05:40', '254746507827', 'cindyasande@gmail.com', 1, NULL, 'Outpatient', '', '80', 'Female', 'BONDO', NULL, NULL),
(282, 'Oncology Clinic', 'New', 'MARY ATIENO', '106567/25', '2025-08-21', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-14 10:25:14', '254710360653', '', 1, NULL, 'Outpatient', 'CA BREAST', '43', 'Female', 'KADONGO', 'Seen', NULL),
(283, 'Oncology Clinic', 'New', 'MARY ANYANGO', '110369/25', '2025-08-20', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-14 10:36:03', '254707971354', '', 1, NULL, 'Outpatient', '', '41', 'Female', 'NYANDO', NULL, NULL),
(284, 'Oncology Clinic', 'Revisit', 'MILLICENT ABISAGI', '027912/24', '2025-08-28', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-14 10:39:03', '254113187822', '', 0, NULL, 'Outpatient', '', '37', 'Female', 'MASENO', NULL, NULL),
(285, 'Oncology Clinic', 'New', 'MILKA ATIENO', '072698/25', '2025-09-09', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-14 10:42:04', '254724340656', '', 0, NULL, 'Outpatient', 'CA CERVIX', '46', 'Female', 'SEME', NULL, NULL),
(286, 'Oncology Clinic', 'Revisit', 'lydia luta', '100742/25', '2025-09-08', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-14 10:43:27', '254727810822', '', 0, NULL, 'Outpatient', '', '63', 'Female', 'maseno', NULL, NULL),
(287, 'Oncology Clinic', 'Revisit', 'ZILPER OKIRO', '090530/19', '2025-09-04', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-14 11:01:10', '254713510957', '', 0, NULL, 'Outpatient', 'CA BREAST', '74', 'Female', 'OSIRI', NULL, NULL),
(288, 'Oncology Clinic', 'New', 'TERESA OGUTU', '096001/25', '2025-08-21', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-14 11:08:27', '254727110356', '', 1, NULL, 'Outpatient', 'CA NASOPHARENGEAL', '83', 'Female', 'HOMABAY', 'Seen', NULL),
(289, 'Oncology Clinic', 'New', 'ROSLIDA OUMA', '104406/25', '2025-08-21', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-14 11:34:18', '254743372084', '', 1, NULL, 'Outpatient', '', '73', 'Female', 'NYAKACH', 'Seen', NULL),
(290, 'Oncology Clinic', 'Revisit', 'ANNA AKINYI AMUNA', '092125/25', '2025-08-28', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-14 11:40:52', '254717022271', '', 0, NULL, 'Outpatient', '', '69', 'Female', 'OYUGIS', NULL, NULL),
(291, 'Oncology Clinic', 'Revisit', 'JOSEPH ODONGO', '104059/25', '2025-08-18', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-14 12:48:40', '254705373783', '', 1, NULL, 'Outpatient', '', '79', 'Male', 'URURI', NULL, NULL),
(292, 'Oncology Clinic', 'New', 'SARAH ACHIENG OUMA', '058936/24', '2025-09-04', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-14 13:39:35', '254743916641', '', 0, NULL, 'Outpatient', 'CA BREAST', '35', 'Female', 'MANYATTA', NULL, NULL),
(293, 'Oncology Clinic', 'New', 'JUDITH OUMA', '061992/22', '2025-09-04', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-14 13:40:59', '254715202116', '', 0, NULL, 'Outpatient', 'CA BRAST', '54', 'Female', 'KOMBEWA', NULL, NULL),
(294, 'Oncology Clinic', 'New', 'MIRIAM ADHIAMBO', '088481/25', '2025-09-04', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-14 13:42:50', '254717325224', '', 0, NULL, 'Outpatient', '', '84', 'Female', 'SEME', NULL, NULL);
INSERT INTO `clinic_bookings` (`id`, `clinic`, `visit_type`, `patient_name`, `patient_id`, `booking_date`, `booking_priority`, `is_overbooked`, `reported_by`, `created_at`, `phone_number`, `email`, `is_confirmed`, `rejection_reason`, `patient_source`, `comments`, `age`, `gender`, `residence`, `seen_status`, `not_seen_reason`) VALUES
(295, 'Oncology Clinic', 'Revisit', 'GEORGE WARINDA', '047661/15', '2025-09-04', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-15 05:11:18', '254723909368', '', 0, NULL, 'Outpatient', '', '75', 'Male', 'RARIEDA', NULL, NULL),
(296, 'Oncology Clinic', 'New', 'merab maureen', '069372/24', '2025-08-18', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-15 06:06:13', '254700721488', '', 1, NULL, 'Outpatient', '', '46', 'Female', 'Kanyamedha', NULL, NULL),
(297, 'Oncology Clinic', 'Revisit', 'ELIJAH OCHIENG', '093859/25', '2025-08-20', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-15 06:16:21', '254798855253', '', 1, NULL, 'Outpatient', '', '26', 'Male', 'MAMBOLEO', NULL, NULL),
(298, 'Oncology Clinic', 'Revisit', 'JOHN MATENGO', '093832/25', '2025-08-28', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-15 07:34:34', '254700224241', '', 0, NULL, 'Outpatient', '', '57', 'Male', 'CHEMELIL', NULL, NULL),
(299, 'Oncology Clinic', 'Revisit', 'stephen eboko okutoyi', '101086/25', '2025-09-11', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-15 08:10:53', '254721568793', '', 0, NULL, 'Outpatient', '', '25', 'Male', 'kisumu', NULL, NULL),
(300, 'Oncology Clinic', 'New', 'ROBERT MBAI', '410250', '2025-09-01', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-15 11:28:33', '254727368088', '', 0, NULL, 'Outpatient', '', '73', 'Male', 'KENDU BAY', NULL, NULL),
(301, 'Oncology Clinic', 'Revisit', 'JOYCE NAFULA NATO', '110204/25', '2025-08-25', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-15 12:00:24', '254705491699', 'cindyasande@gmail.com', 0, NULL, 'Outpatient', '', '63', 'Female', 'BUNGOMA', NULL, NULL),
(302, 'Oncology Clinic', 'Revisit', '085343/25', 'JANET AWINO OCHIENG', '2025-09-02', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-15 12:06:15', '254794681493', '', 0, NULL, 'Outpatient', '', '39', 'Female', 'SEME', NULL, NULL),
(303, 'Oncology Clinic', 'New', 'CHRISTINE AWUOR ACHIENG', '099746/25', '2025-09-08', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-18 06:59:35', '254745882604', '', 0, NULL, 'Outpatient', '', '29', 'Female', 'ALEGO', NULL, NULL),
(304, 'Oncology Clinic', 'Revisit', 'GEORGE ALOKA OCHIENG', '021005/24', '2025-08-25', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-18 07:40:24', '254700669575', '', 0, NULL, 'Outpatient', '', '51', 'Male', 'SEME', NULL, NULL),
(305, 'Oncology Clinic', 'Revisit', 'MAURICE ODONGO', '077171/25', '2025-08-26', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-18 07:48:56', '254723719626', '', 2, 'WRONG DATE', 'Outpatient', '', '71', 'Male', 'ASEMBO', NULL, NULL),
(306, 'Oncology Clinic', 'Revisit', 'MILKA  OKOTH ACHIENG', '043461/24', '2025-09-02', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-18 07:52:59', '254729285667', '', 0, NULL, 'Outpatient', '', '47', 'Female', 'MANYATTA', NULL, NULL),
(307, 'Oncology Clinic', 'Revisit', 'ANN ACHIENG', '006748/19', '2025-09-04', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-18 07:58:12', '254723938257', '', 0, NULL, 'Outpatient', '', '50', 'Female', 'RABUOR', NULL, NULL),
(308, 'Oncology Clinic', 'Revisit', 'ALICE ATIENO', '108848/25', '2025-09-08', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-18 08:05:19', '254728493648', '', 0, NULL, 'Outpatient', '', '51', 'Female', 'KISII', NULL, NULL),
(309, 'Oncology Clinic', 'New', 'MARK OBUYA', '108445/25', '2025-08-27', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-18 08:29:38', '254723863645', '', 0, NULL, 'Outpatient', 'CA PROSTATE', '65', 'Male', 'NGERE', NULL, NULL),
(310, 'Oncology Clinic', 'New', 'MAEGRET AKELO', '108504/25', '2025-09-01', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-18 09:01:10', '25472179477', '', 0, NULL, 'Outpatient', 'MULTIPLE MYELOMA', '73', 'Female', 'MBITA', NULL, NULL),
(311, 'Oncology Clinic', 'New', 'LILIAN ATIENO', '029323/21', '2025-09-18', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-18 09:39:58', '254726899489', '', 0, NULL, 'Outpatient', '', '43', 'Female', 'FEMALE', NULL, NULL),
(312, 'Oncology Clinic', 'New', 'SILVIA AJWANG', '022746/23', '2025-09-18', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-18 09:46:55', '254729737860', '', 0, NULL, 'Outpatient', 'CA BREAST', '77', 'Female', 'ASEMBO', NULL, NULL),
(313, 'Oncology Clinic', 'New', 'WILKISTA OKONGO', '101064/25', '2025-09-08', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-18 09:55:00', '254792801570', '', 0, NULL, 'Outpatient', '', '51', 'Female', 'RABUOR', NULL, NULL),
(314, 'Oncology Clinic', 'Revisit', 'JOSEPH ODONGO', '104059/25', '2025-11-17', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-18 10:40:49', '254705373783', '', 0, NULL, 'Outpatient', '', '79', 'Male', 'URURI', NULL, NULL),
(315, 'Oncology Clinic', 'New', 'rosemary anyango', '069625/24', '2025-09-08', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-18 11:47:25', '254773805936', '', 0, NULL, 'Outpatient', '', '40', 'Female', 'BONDO', NULL, NULL),
(316, 'Oncology Clinic', 'New', 'WALTWE OMBOGO', '067566/24', '2025-09-18', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-18 12:06:12', '254746582397', '', 0, NULL, 'Outpatient', '', '73', 'Male', 'SEME', NULL, NULL),
(317, 'Oncology Clinic', 'Revisit', 'ROSLIDA OUMA', '110397/25', '2025-09-01', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-18 12:27:12', '254743372084', '', 0, NULL, 'Outpatient', '', '73', 'Female', 'NYAKACH', NULL, NULL),
(318, 'Oncology Clinic', 'Revisit', 'CAROLINE ADHIAMBO', '006787/21', '2025-11-18', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-18 12:31:56', '254715295877', '', 0, NULL, 'Outpatient', '', '34', 'Female', 'NYALENDA', NULL, NULL),
(319, 'Oncology Clinic', 'New', 'JAMES OWINO', '110961/25', '2025-08-20', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-18 12:43:41', '254727129918', '', 1, NULL, 'Outpatient', '', '66', 'Male', 'GEM', NULL, NULL),
(320, 'Oncology Clinic', 'Revisit', 'MARGARET ABIRA', '076292/23', '2025-09-01', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-18 12:46:31', '254720703680', '', 2, 'WRONG DATE', 'Outpatient', '', '64', 'Female', 'KOROWE', NULL, NULL),
(321, 'Oncology Clinic', 'Revisit', 'merab maureen', '069372/24', '2025-09-01', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-18 12:47:33', '254700721488', '', 0, NULL, 'Outpatient', '', '46', 'Female', 'Kanyamedha', NULL, NULL),
(322, 'Oncology Clinic', 'Revisit', 'MARGARET ABIRA', '076292/23', '2025-09-08', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-18 12:49:23', '254720703680', '', 0, NULL, 'Outpatient', '', '64', 'Female', 'KOROWE', NULL, NULL),
(323, 'Oncology Clinic', 'Revisit', 'DUNCAN ALOUCH OMONDI', '036983/24', '2025-09-01', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-18 12:54:18', '254758471468', '', 0, NULL, 'Outpatient', '', '12', 'Male', 'BWOYE', NULL, NULL),
(324, 'Oncology Clinic', 'New', 'BENARD WERE', '110925/25', '2025-08-20', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-18 14:26:23', '254727740574', '', 1, NULL, 'Outpatient', 'CA ANAL', '75', 'Male', 'KADIBO', NULL, NULL),
(325, 'Oncology Clinic', 'Revisit', 'TABITHA AUMA', '017246/17', '2025-11-19', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-19 07:05:07', '254729569266', '', 0, NULL, 'Outpatient', '', '60', 'Female', 'KASIPUL', NULL, NULL),
(326, 'Oncology Clinic', 'Revisit', 'SHADRACK OUMA', '061804/20', '2025-09-08', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-19 07:24:01', '254718591681', '', 0, NULL, 'Outpatient', '', '66', 'Male', 'KISUMU', NULL, NULL),
(327, 'Oncology Clinic', 'New', 'GEORGE CHIANDO', '074351/22', '2025-08-25', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-19 07:41:27', '254728306483', '', 0, NULL, 'Outpatient', 'CA PENILE', '56', 'Female', 'OTONGLO', NULL, NULL),
(328, 'Oncology Clinic', 'New', 'EUNICE AUMA', '055078/23', '2025-11-18', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-19 07:43:28', '254728952108', '', 0, NULL, 'Outpatient', '', '50', 'Female', 'NYAKACH', NULL, NULL),
(329, 'Oncology Clinic', 'Revisit', 'BETTY MHONJA', '015779/14', '2025-08-21', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-19 07:52:13', '254714671498', '', 1, NULL, 'Outpatient', '', '44', 'Female', 'UKWELI', 'Seen', NULL),
(330, 'Oncology Clinic', 'Revisit', 'ROSE  AKINYI OTIENO', '050341/24', '2025-09-09', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-19 07:56:33', '254725179585', '', 0, NULL, 'Outpatient', '', '50', 'Female', 'SORI', NULL, NULL),
(331, 'Oncology Clinic', 'Revisit', 'BEATRICE AWUOR', '048062/24', '2025-09-02', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-19 08:04:51', '25479978822', '', 0, NULL, 'Outpatient', '', '42', 'Female', 'RABUOR', NULL, NULL),
(332, 'Oncology Clinic', 'Revisit', 'CHARLES ODHIAMBO', '095213/23', '2025-09-09', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-19 08:09:58', '254759787890', '', 0, NULL, 'Outpatient', '', '60', 'Male', 'SIAYA', NULL, NULL),
(333, 'Oncology Clinic', 'New', 'FEBE MMOVE ANDIVA', '108745/25', '2025-08-26', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-19 08:38:55', '254727941036', '', 0, NULL, 'Outpatient', '', '58', 'Female', 'VIHIGA', NULL, NULL),
(334, 'Oncology Clinic', 'New', 'SYPROSA MUNGU', '066736/22', '2025-08-26', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-19 08:46:06', '254714167944', '', 0, NULL, 'Outpatient', 'CA OVARY', '67', 'Female', 'OBAMBO', NULL, NULL),
(335, 'Oncology Clinic', 'New', 'WILLIAMSON ODOYO', '110840/25', '2025-08-25', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-19 09:33:17', '254720850119', '', 0, NULL, 'Outpatient', 'CA GASTRIC', '58', 'Male', 'KAKAMEGA', NULL, NULL),
(336, 'Oncology Clinic', 'Revisit', 'EDDAH AUMA OKINYO', '068406/24', '2025-09-23', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-19 09:41:36', '254746267480', '', 0, NULL, 'Outpatient', '', '55', 'Female', 'BONDO', NULL, NULL),
(337, 'Oncology Clinic', 'New', 'LENICE ACHIENG', '090819/25', '2025-08-25', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-19 10:01:59', '254703857920', '', 0, NULL, 'Outpatient', '', '31', 'Female', 'KISUMU', NULL, NULL),
(338, 'Oncology Clinic', 'Revisit', 'JENIPHER ACHIENG OGOLLA', '082908/25', '2025-09-09', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-19 10:25:29', '25472985861', '', 0, NULL, 'Outpatient', '', '50', 'Female', 'OTONGLO', NULL, NULL),
(339, 'Oncology Clinic', 'Revisit', 'caleb ouma', '099205/25', '2025-08-27', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-19 10:28:19', '254723891608', '', 0, NULL, 'Outpatient', '', '52', 'Male', 'GEM', NULL, NULL),
(340, 'Oncology Clinic', 'New', 'JOHNJ OMULLO PIEMO', '111129/25', '2025-08-25', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-19 10:41:01', '254725860687', '', 0, NULL, 'Outpatient', '', '75', 'Male', 'KARIANY', NULL, NULL),
(341, 'Oncology Clinic', 'Revisit', 'PENINA ABONYO', '108232/25', '2025-08-21', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-19 10:44:30', '254723983742', '', 1, NULL, 'Outpatient', '', '78', 'Female', 'NYAKACH', 'Seen', NULL),
(342, 'Oncology Clinic', 'New', 'BENARD OBONYO OJIN', '111127/25', '2025-11-11', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-19 11:01:55', '254745839858', '', 0, NULL, 'Outpatient', '', '', 'Male', 'RARIEDA', NULL, NULL),
(343, 'Oncology Clinic', 'Revisit', 'MARY ATIENO', '042748/24', '2025-09-09', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-19 12:22:41', '254711688610', '', 0, NULL, 'Outpatient', '', '60', 'Female', 'SIAYA', NULL, NULL),
(344, 'Oncology Clinic', 'New', 'caren atieno', '073464/15', '2025-11-19', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-19 12:56:54', '254720426983', '', 0, NULL, 'Outpatient', '', '49', 'Female', 'daraja mbili', NULL, NULL),
(345, 'Oncology Clinic', 'New', 'ALAN ODHIAMBO', '104018/25', '2025-09-03', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-19 13:44:54', '254729788110', '', 0, NULL, 'Outpatient', '', '33', 'Male', 'NYAGANDE', NULL, NULL),
(346, 'Oncology Clinic', 'New', 'NANCY ATIENO OUMA', '111252/25', '2025-08-25', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-20 07:01:55', '254701909692', '', 0, NULL, 'Outpatient', '', '33', 'Female', 'MADIANY', NULL, NULL),
(347, 'Oncology Clinic', 'New', 'EUNICE ADHIAMBO OCHIENG', '  086578/25', '2025-09-08', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-20 07:14:00', '254720640620', '', 0, NULL, 'Outpatient', 'CA COLON', '37', 'Female', 'SIDINDI', NULL, NULL),
(348, 'Oncology Clinic', 'New', 'JOSIAH OKUMU', '111254/25', '2025-08-25', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-20 07:15:35', '254700579208', '', 0, NULL, 'Outpatient', 'CA GASTRIC', '30', 'Male', 'MBEME', NULL, NULL),
(349, 'Oncology Clinic', 'New', 'RUBEN OCHORO', '090457/25', '2025-09-09', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-20 07:43:15', '254714901202', '', 2, 'WRONG DATE', 'Outpatient', '', '73', 'Male', 'MUHORONI', NULL, NULL),
(354, 'Oncology Clinic', 'New', 'APOLLO GEORGE ONYANGO', '053755/24', '2025-09-22', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-20 07:50:49', '254728636596', '', 0, NULL, 'Outpatient', '', '82', 'Male', 'SIAYA', NULL, NULL),
(355, 'Oncology Clinic', 'New', 'FRANCIS AMBWA', '11069/25', '2025-09-22', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-20 08:00:43', '254713736129', '', 0, NULL, 'Outpatient', '', '53', 'Female', 'BUTERE', NULL, NULL),
(356, 'Oncology Clinic', 'Revisit', 'SYPROSA OLUOCH', '078298/25', '2025-09-10', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-20 09:12:25', '254721322320', '', 0, NULL, 'Outpatient', '', '70', 'Female', 'OBAMBO', NULL, NULL),
(357, 'Oncology Clinic', 'Revisit', 'MESHACK OGADI', '078855/25', '2025-08-27', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-20 09:20:04', '254722475782', '', 0, NULL, 'Outpatient', '', '77', 'Male', 'GEM', NULL, NULL),
(358, 'Oncology Clinic', 'Revisit', 'susan adhiambo', '109770/25', '2025-09-10', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-20 09:27:42', '254706990536', '', 0, NULL, 'Outpatient', '', '50', 'Female', 'seme', NULL, NULL),
(359, 'Oncology Clinic', 'Revisit', 'PAMELA ATIENO', '058486/24', '2025-09-08', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-20 10:47:51', '254707189474', '', 0, NULL, 'Outpatient', '', '44', 'Female', 'MIURU', NULL, NULL),
(360, 'Oncology Clinic', 'Revisit', 'SALINA ATIENO MICHIRA', '103032/25', '2025-12-25', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-20 10:53:22', '254706421952', '', 0, NULL, 'Outpatient', '', '70', 'Female', 'MAGWAGWA', NULL, NULL),
(361, 'Oncology Clinic', 'Revisit', 'MARY ANYANGO', '110369/25', '2025-08-25', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-20 10:55:05', '254707971354', '', 0, NULL, 'Outpatient', '', '41', 'Female', 'NYANDO', NULL, NULL),
(362, 'Oncology Clinic', 'Revisit', 'DORCAS OWITI', '087344/24', '2025-08-27', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-20 11:36:57', '254759744140', '', 0, NULL, 'Outpatient', '', '30', 'Female', 'SIAYA', NULL, NULL),
(363, 'Oncology Clinic', 'New', 'DAVID OLAKHI', '101417/25', '2025-08-28', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-20 11:38:48', '254717335536', '', 0, NULL, 'Outpatient', '', '71', 'Male', 'BUDALANGI', NULL, NULL),
(364, 'Oncology Clinic', 'New', 'JAMES OTIENO', '110154/25', '2025-08-27', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-20 11:59:22', '254792139396', '', 0, NULL, 'Outpatient', '', '72', 'Male', 'RARIEDA', NULL, NULL),
(365, 'Oncology Clinic', 'New', 'DIVONNE OWUOR', '108699/25', '2025-09-03', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-20 12:16:06', '254705978024', '', 0, NULL, 'Outpatient', '', '47', 'Male', 'OJOLA', NULL, NULL),
(366, 'Oncology Clinic', 'Revisit', 'EUNICE AWINO WAKANGA', '106112/25', '2025-09-10', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-20 12:26:16', '254719627124', '', 0, NULL, 'Outpatient', '', '64', 'Female', 'NYADORERA', NULL, NULL),
(367, 'Oncology Clinic', 'Revisit', 'MARY WERE', '105994/25', '2025-09-10', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-20 12:28:47', '254727990349', '', 0, NULL, 'Outpatient', '', '67', 'Female', 'HOMABAY', NULL, NULL),
(368, 'Oncology Clinic', 'Revisit', 'TAMIRA ATIENO', '108535/25', '2025-09-03', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-20 12:47:00', '254758382431', '', 0, NULL, 'Outpatient', '', '2', 'Female', 'SIAYA', NULL, NULL),
(369, 'Oncology Clinic', 'New', 'STELLA OKUMU', '080873/22', '2025-11-19', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-20 12:48:55', '254715468856', '', 0, NULL, 'Outpatient', '', '51', 'Female', 'SEME', NULL, NULL),
(370, 'Oncology Clinic', 'New', 'EDGAR OWINO', '100304/25', '2025-09-04', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 05:55:41', '254717171515', '', 0, NULL, 'Outpatient', '', '35', 'Male', 'SIAYA', NULL, NULL),
(371, 'Oncology Clinic', 'Revisit', 'ZARY AKINYI ODHIAMBO', '058990/24', '2025-11-20', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 06:46:18', '254701843103', '', 0, NULL, 'Outpatient', '', '8', 'Female', 'KAJULU', NULL, NULL),
(372, 'Oncology Clinic', 'Revisit', 'elizabeth achieng', '109703/25', '2025-08-25', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 07:42:38', '254768160258', '', 0, NULL, 'Outpatient', '', '42', 'Female', 'oyugis', NULL, NULL),
(373, 'Oncology Clinic', 'Revisit', 'james onunga', '042756/23', '2025-09-22', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 08:37:17', '254701985325', '', 0, NULL, 'Outpatient', '', '82', 'Male', 'kano', NULL, NULL),
(374, 'Oncology Clinic', 'Revisit', 'JULIUS OBONYO', '098967/25', '2025-09-08', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 08:38:22', '254791185119', '', 2, 'wrong date', 'Outpatient', '', '51', 'Male', 'HOMABAY', NULL, NULL),
(375, 'Oncology Clinic', 'Revisit', 'JULIUS OBONYO', '098967/25', '2025-09-04', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 08:41:20', '254791185119', '', 0, NULL, 'Outpatient', '', '51', 'Male', 'HOMABAY', NULL, NULL),
(376, 'Oncology Clinic', 'Revisit', 'Nancy Atieno', '087120/25', '2025-08-26', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 08:41:54', '254712849277', 'cindyasande@gmail.com', 0, NULL, 'Outpatient', '', '43', 'Female', 'Masogo', NULL, NULL),
(377, 'Oncology Clinic', 'New', 'RAPHAEL ODOYO', '031376/24', '2025-08-25', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 09:40:01', '254117241026', '', 0, NULL, 'Outpatient', '', '', 'Male', 'KISUMU', NULL, NULL),
(378, 'Oncology Clinic', 'New', 'NANCY MUHINDI', '111503/25', '2025-08-25', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 09:46:34', '254792939852', '', 0, NULL, 'Outpatient', 'CA BREAST', '50', 'Female', 'VIHIGA', NULL, NULL),
(379, 'Oncology Clinic', 'Revisit', 'MARY OKONGO', '102798/25', '2025-08-25', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 09:47:34', '254769357935', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', '', '65', 'Female', 'KAJULU', NULL, NULL),
(380, 'Oncology Clinic', 'New', 'CHRISTINE ANDEKU', '111327/25', '2025-08-28', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 09:52:33', '25411327125', '', 0, NULL, 'Outpatient', '', '', 'Female', 'VIHIGA', NULL, NULL),
(381, 'Oncology Clinic', 'New', 'LILIAN ANYANGO', '023836/19', '2025-08-26', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 10:36:42', '254768707698', '', 0, NULL, 'Outpatient', '', '', 'Female', 'NYAKACH', NULL, NULL),
(382, 'Oncology Clinic', 'Revisit', 'FIBI ATIENO', '098936/25', '2025-09-04', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 10:50:51', '254724367448', 'jootrhe@gmail.com', 0, NULL, 'Outpatient', '', '55', 'Female', 'TIGARE', NULL, NULL),
(383, 'Oncology Clinic', 'New', 'ROSELINE ONYANGO', '098978/25', '2025-09-22', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 11:14:07', '254721294464', '', 0, NULL, 'Outpatient', '', '38', 'Female', 'SIAYA', NULL, NULL),
(384, 'Oncology Clinic', 'New', 'JACKTON OYANGE', '102349/25', '2025-08-28', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 11:16:30', '254795981900', '', 0, NULL, 'Outpatient', '', '73', 'Male', 'KABONYO', NULL, NULL),
(385, 'Oncology Clinic', 'New', 'JAMES ASIENWA', '077171/15', '2025-08-27', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 12:42:44', '254722446610', '', 0, NULL, 'Outpatient', '', '67', 'Male', 'VIHIGA', NULL, NULL),
(386, 'Oncology Clinic', 'Revisit', 'REGINAH OUMA', '106566/25', '2025-09-16', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 12:51:39', '254701522386', '', 0, NULL, 'Outpatient', '', '66', 'Female', 'NYAKACH', NULL, NULL),
(387, 'Oncology Clinic', 'New', 'FRANCISCA ADHIAMBO', '111355/25', '2025-09-16', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 12:53:29', '254703403594', '', 0, NULL, 'Outpatient', '', '53', 'Female', 'NYAKACH', NULL, NULL),
(388, 'Oncology Clinic', 'Revisit', 'JOSHUA ARUM', '102040/25', '2025-08-27', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 12:58:16', '254791712025', '', 0, NULL, 'Outpatient', '', '73', 'Male', 'KASAYE', NULL, NULL),
(389, 'Oncology Clinic', 'New', 'WASHINGTON AWITI', '111549/25', '2025-08-27', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 13:00:05', '254717046450', '', 0, NULL, 'Outpatient', '', '70', 'Male', 'USOMA', NULL, NULL),
(390, 'Oncology Clinic', 'Revisit', 'KELLAN MINYARI', '110184/25', '2025-09-17', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 13:01:49', '254715866328', '', 0, NULL, 'Outpatient', '', '47', 'Female', 'MAJENGO', NULL, NULL),
(391, 'Oncology Clinic', 'Revisit', 'TERESA OGUTU', '096001/25', '2025-09-08', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 13:03:43', '254727110356', '', 0, NULL, 'Outpatient', '', '83', 'Female', 'HOMABAY', NULL, NULL),
(392, 'Oncology Clinic', 'Revisit', 'MARASHANA RAYAH', '062913/24', '2025-09-09', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 13:04:54', '254742483627', '', 2, 'WRONG DATE', 'Outpatient', '', '10', 'Male', 'KITMIKAY', NULL, NULL),
(393, 'Oncology Clinic', 'Revisit', 'STACY OKUMU', '074799/25', '2025-08-27', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 13:08:22', '254791024434', '', 0, NULL, 'Outpatient', '', '12', 'Female', 'AWASI', NULL, NULL),
(394, 'Oncology Clinic', 'Revisit', 'MARASHANA RAYAH', '062913/24', '2025-09-04', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 13:10:31', '254742483627', '', 0, NULL, 'Outpatient', '', '10', 'Male', 'KITMIKAY', NULL, NULL),
(395, 'Oncology Clinic', 'New', 'EMILY ATIENO MAGARE', '052048/21', '2025-08-28', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 13:23:28', '254798553868', '', 0, NULL, 'Outpatient', 'CA BREAST', '38', 'Female', 'OBUNGA', NULL, NULL),
(396, 'Oncology Clinic', 'New', 'SARAH ACHIENG', '030072/15', '2025-11-20', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-21 13:44:53', '254716931823', '', 0, NULL, 'Outpatient', '', '54', 'Female', 'KIBOS', NULL, NULL),
(397, 'Oncology Clinic', 'New', 'TIMOTHY KAYI', '061214/24', '2025-08-27', 'Normal', 0, 'Cyndy Asande oyuke', '2025-08-22 04:47:12', '254701781355', '', 0, NULL, 'Outpatient', '', '56', 'Male', 'RABUOR', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `clinic_capacity`
--

CREATE TABLE `clinic_capacity` (
  `id` int(11) NOT NULL,
  `department_id` int(11) NOT NULL,
  `capacity` int(11) NOT NULL,
  `clinic_days` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `allow_overbook` tinyint(1) DEFAULT 0,
  `overbook_capacity` int(11) DEFAULT 0,
  `max_age` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `clinic_capacity`
--

INSERT INTO `clinic_capacity` (`id`, `department_id`, `capacity`, `clinic_days`, `created_at`, `updated_at`, `allow_overbook`, `overbook_capacity`, `max_age`) VALUES
(8, 47, 20, 'Monday,Tuesday,Wednesday,Thursday,Friday', '2025-07-23 08:27:28', '2025-07-30 10:29:50', 0, 0, NULL),
(9, 48, 40, 'Monday,Thursday', '2025-07-23 08:30:50', '2025-07-30 10:28:35', 0, 0, NULL),
(10, 49, 50, 'Monday', '2025-07-23 08:31:29', '2025-07-30 10:28:49', 0, 0, NULL),
(11, 50, 10, 'Monday', '2025-07-23 08:32:34', '2025-07-23 08:32:34', 0, 0, NULL),
(12, 51, 25, 'Tuesday', '2025-07-23 08:33:23', '2025-07-30 10:26:49', 0, 0, NULL),
(13, 41, 40, 'Wednesday,Friday', '2025-07-23 08:33:49', '2025-07-31 14:32:46', 0, 0, NULL),
(14, 52, 20, 'Wednesday,Friday', '2025-07-23 08:36:29', '2025-07-30 10:30:38', 0, 0, NULL),
(15, 53, 11, 'Wednesday,Friday', '2025-07-23 08:37:41', '2025-07-29 14:20:21', 0, 0, NULL),
(16, 54, 30, 'Thursday', '2025-07-23 08:38:33', '2025-07-30 10:34:50', 0, 0, 13),
(17, 55, 30, 'Thursday', '2025-07-23 08:39:08', '2025-07-30 10:24:08', 0, 0, NULL),
(18, 46, 15, 'Friday', '2025-07-23 08:40:50', '2025-07-30 10:23:15', 0, 0, NULL),
(20, 57, 50, 'Wednesday', '2025-07-30 10:20:24', '2025-07-30 10:20:24', 0, 0, NULL),
(21, 42, 40, 'Monday', '2025-07-30 10:20:40', '2025-07-30 10:20:40', 0, 0, NULL),
(22, 58, 30, 'Friday', '2025-07-30 10:20:52', '2025-07-30 10:20:52', 0, 0, NULL),
(23, 59, 20, 'Monday,Tuesday,Wednesday,Thursday,Friday', '2025-07-30 10:30:10', '2025-07-31 14:44:16', 0, 0, NULL),
(24, 5, 20, 'Tuesday,Friday', '2025-07-30 10:32:29', '2025-07-30 10:32:29', 0, 0, NULL),
(25, 60, 20, 'Tuesday,Thursday', '2025-07-30 10:33:17', '2025-07-30 10:33:17', 0, 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `clinic_staff_assignment`
--

CREATE TABLE `clinic_staff_assignment` (
  `id` int(11) NOT NULL,
  `department_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `assigned_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `clinic_staff_assignment`
--

INSERT INTO `clinic_staff_assignment` (`id`, `department_id`, `client_id`, `assigned_at`) VALUES
(3, 51, 40, '2025-07-28 15:26:26'),
(5, 47, 40, '2025-07-28 15:33:21'),
(9, 53, 20, '2025-07-28 16:13:11'),
(10, 41, 20, '2025-07-28 16:13:59'),
(11, 52, 20, '2025-07-28 16:14:06'),
(12, 48, 20, '2025-07-28 16:14:14'),
(14, 51, 20, '2025-07-28 16:14:32'),
(15, 46, 20, '2025-07-28 16:16:44'),
(16, 54, 40, '2025-07-29 03:57:10'),
(17, 54, 20, '2025-07-29 03:57:10'),
(18, 56, 40, '2025-07-29 06:12:00'),
(19, 56, 20, '2025-07-29 06:12:00'),
(20, 57, 20, '2025-07-30 18:35:41'),
(21, 60, 20, '2025-07-30 18:37:43'),
(22, 5, 20, '2025-07-30 18:37:54'),
(23, 58, 20, '2025-07-30 18:38:44'),
(25, 59, 20, '2025-07-31 14:25:04'),
(26, 59, 43, '2025-08-04 13:32:23'),
(27, 59, 44, '2025-08-04 13:32:23');

-- --------------------------------------------------------

--
-- Table structure for table `deaths_register`
--

CREATE TABLE `deaths_register` (
  `id` int(11) NOT NULL,
  `patient_no` varchar(100) NOT NULL,
  `mortuary_no` varchar(100) NOT NULL,
  `name` varchar(255) NOT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `age` varchar(20) NOT NULL,
  `residence` varchar(255) DEFAULT NULL,
  `place_of_death` varchar(255) DEFAULT NULL,
  `doa` date NOT NULL,
  `death_date` date NOT NULL,
  `discharge_date` date DEFAULT NULL,
  `date_registered` date NOT NULL,
  `registered_by` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `diagnosis` text DEFAULT NULL,
  `referral_from` varchar(255) DEFAULT NULL,
  `county` varchar(100) DEFAULT NULL,
  `sub_county` varchar(100) DEFAULT NULL,
  `time_of_birth` time DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `birth_weight` decimal(5,2) DEFAULT NULL,
  `apgar_score` tinyint(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `deaths_register`
--

INSERT INTO `deaths_register` (`id`, `patient_no`, `mortuary_no`, `name`, `gender`, `age`, `residence`, `place_of_death`, `doa`, `death_date`, `discharge_date`, `date_registered`, `registered_by`, `created_at`, `updated_at`, `diagnosis`, `referral_from`, `county`, `sub_county`, `time_of_birth`, `date_of_birth`, `birth_weight`, `apgar_score`) VALUES
(7, '412171', 'INT30624', 'EVELYNE AKUMU AKOKO', 'Female', '64 Years', 'Nyakach', 'Surgical Ward 1', '2025-07-09', '2025-08-03', '0000-00-00', '2025-08-08', 'Pauline Akoko', '2025-08-08 10:32:50', '2025-08-08 10:32:50', 'Sepsis gangrene left lower limb in a known Diabetes Mellitus, hypertension septicaemia / AKI', '', 'Kisumu', 'Nyakach', '00:00:00', NULL, 0.00, NULL),
(8, '413040', 'INT30625', 'Absolom Lihasi', 'Male', '81 Years', 'Musiri', 'Ward 7B', '2025-07-29', '2025-08-03', '0000-00-00', '2025-08-08', 'Pauline Akoko', '2025-08-08 11:20:26', '2025-08-08 11:20:26', '', '', 'Vihiga', 'Hamisi', '00:00:00', '0000-00-00', 0.00, NULL),
(9, '414038', 'INT30733', 'Clarkson Otieno Juma', 'Male', '28 Years', 'Molem', 'Surgical Ward 2', '2025-08-13', '2025-08-15', '0000-00-00', '2025-08-15', 'Pauline Akoko', '2025-08-15 10:59:14', '2025-08-15 10:59:14', 'Head injury secondary to RTA; hit by a motorbike', '', 'Kisumu', 'Kisumu east ', '00:00:00', '0000-00-00', 0.00, NULL),
(10, '414078', 'INT30731', 'Emmanuel Owino', 'Male', '40 Years', 'Manyatta', 'Ward 7B', '2025-08-14', '2025-08-15', '0000-00-00', '2025-08-15', 'Pauline Akoko', '2025-08-15 11:09:07', '2025-08-15 11:09:07', 'Severe Malaria with Syphyllis', '', 'Kisumu', 'Kisumu central', '00:00:00', '0000-00-00', 0.00, NULL),
(11, '413683', 'INT30730', 'Alfred Muholo Edwin', 'Male', '60 Years', 'Ugunja', 'Ward 7B', '2025-08-08', '2025-08-15', '0000-00-00', '2025-08-15', 'Pauline Akoko', '2025-08-15 11:16:17', '2025-08-15 11:16:17', 'Known Hypertensive, chronic kidney disease, obstructive Uropathy', 'Bondo Subcounty hospital', 'Siaya', 'Unguja', '00:00:00', '0000-00-00', 0.00, NULL),
(12, '413024', 'INT30727', 'John Ouma Kaenga', 'Male', '50 Years', 'Ahero', 'Ward 7B', '2025-07-26', '2025-08-14', '0000-00-00', '2025-08-15', 'Pauline Akoko', '2025-08-15 11:20:36', '2025-08-15 11:20:36', 'Gastric Outlet obstruction', '', 'Kisumu', 'Kisumu east ', '00:00:00', '0000-00-00', 0.00, NULL),
(13, '413704', 'INT30729', 'Carren Auma Ndege', 'Male', '61 Years', 'Nyakach', 'Ward 8 Female', '2025-08-07', '2025-08-15', '0000-00-00', '2025-08-15', 'Pauline Akoko', '2025-08-15 11:25:44', '2025-08-15 11:25:44', 'Acute kidney injury with severe Anaemia', '', 'Kisumu', 'Nyakach', '00:00:00', '0000-00-00', 0.00, NULL),
(14, '413804', 'INT30726', 'Jane Adhiambo Ateto', 'Female', '41 Years', 'Pap Onditi', 'Surgical Ward 1', '2025-08-09', '2025-08-14', '0000-00-00', '2025-08-15', 'Pauline Akoko', '2025-08-15 11:32:19', '2025-08-15 11:32:19', 'Necrotizing fascitis. Cancer cervix stage 4', '', 'Kisumu', 'Nyakach', '00:00:00', '0000-00-00', 0.00, NULL),
(15, '413980', 'INT30728', 'Wycliffe Omoke Nyagol', 'Male', '32 Years', 'Manyatta', 'Surgical Ward 2', '2025-08-13', '2025-08-14', '0000-00-00', '2025-08-15', 'Pauline Akoko', '2025-08-15 11:39:07', '2025-08-15 11:39:07', 'Severe head injury Subdural haematoma secondary to RTA ', '', 'Kisumu', 'Kisumu central', '00:00:00', '0000-00-00', 0.00, NULL),
(16, '411841', 'INT30724', 'Maureen Awino Onyango', 'Female', '44 Years', 'siaya', 'ORTHO', '2025-07-03', '2025-08-14', '2025-08-14', '2025-08-15', 'Pauline Akoko', '2025-08-15 11:49:23', '2025-08-15 11:49:23', 'Breast cancer with pathological hip fracture', '', 'Siaya', 'Alego usonga', '00:00:00', '0000-00-00', 0.00, NULL),
(17, '413327', 'INT30720', 'Kennedy Otieno Ouma', 'Male', '27 Years', 'Ombeyi', 'Ward 7B', '2025-07-31', '2025-08-13', '0000-00-00', '2025-08-15', 'Pauline Akoko', '2025-08-15 11:55:01', '2025-08-15 11:55:01', 'Disseminated karposis sarcoma in RVD', '', 'Kisumu', 'Mohoroni', '00:00:00', '0000-00-00', 0.00, NULL),
(18, '413338', 'INT30721', 'Francis Onyango Obuembe', 'Male', '73 Years', 'Ukwala', 'Ward 7B', '2025-08-01', '2025-08-13', '2025-08-14', '2025-08-15', 'Pauline Akoko', '2025-08-15 12:00:31', '2025-08-15 12:00:31', 'AKI / in CKD / Diabetes Mellitus', '', 'Siaya', 'Unguja', '00:00:00', '0000-00-00', 0.00, NULL),
(19, '413206', 'INT30716', 'Julius Odhiambo', 'Male', '50 Years', 'Chemelil', 'Ward 7B', '2025-07-30', '2025-08-13', '0000-00-00', '2025-08-15', 'Pauline Akoko', '2025-08-15 12:05:54', '2025-08-15 12:05:54', 'Brain abscess TB meningitis', '', 'Kisumu', 'Mohoroni', '00:00:00', '0000-00-00', 0.00, NULL),
(20, '413965', 'INT30723', 'Ernest makotsi Shikuku', 'Male', '83 Years', 'Kakamega', 'Surgical Ward 2', '2025-08-12', '2025-08-13', '2025-08-14', '2025-08-15', 'Pauline Akoko', '2025-08-15 12:15:26', '2025-08-15 12:15:26', 'Septic decubitus ulcers grade 4, pancytopenia, prostate cancer', '', 'Kakamega', 'Kakamega central', '00:00:00', '0000-00-00', 0.00, NULL),
(21, '413753', 'INT30722', 'Asenath Otieno Owak', 'Female', '48 Years', 'Kasipul kabondo', 'Accident and Emergency Department (Casualty)', '2025-08-05', '2025-08-13', '0000-00-00', '2025-08-15', 'Pauline Akoko', '2025-08-15 12:29:06', '2025-08-15 12:29:06', 'Bilateral haemothorax mild head injury polytrauma secondary to RTA', '', 'Homa Bay', 'Kasipul', '00:00:00', '0000-00-00', 0.00, NULL),
(22, '413128', 'INT30718', 'Justine Adoyo Owiti', 'Female', '40 Years', 'victoria', 'Accident and Emergency Department (Casualty)', '2025-08-11', '2025-08-13', '0000-00-00', '2025-08-15', 'Pauline Akoko', '2025-08-15 12:32:29', '2025-08-15 12:32:29', 'Brain infarct in known HPT / RVD', '', 'Kisumu', 'Kisumu central', '00:00:00', '0000-00-00', 0.00, NULL),
(23, '413575', 'INT30709', 'Philister Anyango', 'Female', '21 Years', 'seme', 'Accident and Emergency Department (Casualty)', '2025-08-12', '2025-08-12', '2025-08-12', '2025-08-15', 'Pauline Akoko', '2025-08-15 12:41:44', '2025-08-15 12:41:44', 'Severe malaria with Anaemia', '', 'Kisumu', 'Kisumu west', '00:00:00', '0000-00-00', 0.00, NULL),
(24, '413938', 'INT30711', 'Godfrey Oluga', 'Male', '25 Years', 'Ongalo', 'Accident and Emergency Department (Casualty)', '2025-08-12', '2025-08-12', '2025-08-12', '2025-08-15', 'Pauline Akoko', '2025-08-15 12:46:05', '2025-08-15 12:46:05', 'Pneumonia ? Haemothorax', '', 'Kisumu', 'Kisumu west', '00:00:00', '0000-00-00', 0.00, NULL),
(25, '413913', 'INT30707', 'John Otianga Owino', 'Male', '76 Years', 'Siaya', 'Accident and Emergency Department (Casualty)', '2025-08-11', '2025-08-12', '0000-00-00', '2025-08-15', 'Pauline Akoko', '2025-08-15 12:51:20', '2025-08-15 12:51:20', 'Fourniers Gangrene / AKI / Septicaemia Day 2 post debridement', '', 'Siaya', 'Bondo', '00:00:00', '0000-00-00', 0.00, NULL),
(26, '413905', 'INT30706', 'Ivy Atieno', 'Female', '14 Days', 'Kondele', '', '2025-08-11', '2025-08-12', '2025-08-12', '2025-08-15', 'Pauline Akoko', '2025-08-15 12:57:39', '2025-08-15 12:57:39', 'AKI / Neonatal sepsis', '', 'Kisumu', 'Kisumu central', '00:00:00', '2025-07-29', 0.00, NULL),
(27, '413918', 'INT30705', 'Pamela Adhiambo Otieno', 'Female', '5 Years', 'Awasi', 'Obama', '2025-08-11', '2025-08-12', '2025-08-12', '2025-08-15', 'Pauline Akoko', '2025-08-15 13:01:45', '2025-08-15 13:01:45', 'Severe pneumonia severe acute malnutrition', '', 'Kisumu', 'Nyando', '00:00:00', '0000-00-00', 0.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `head` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `name`, `description`, `head`, `created_at`) VALUES
(1, 'ICT', 'Department for ICT', 'Semmo', '2025-07-18 14:09:09'),
(2, 'Admin', 'Administration', 'CEO', '2025-07-18 14:19:55'),
(3, 'Physiotherapy', 'Physiotherapy', 'N/A', '2025-07-18 14:31:28'),
(4, 'Occupational of Therapy', 'OT', 'Benard', '2025-07-18 14:32:44'),
(5, 'EYE Clinic', 'Eye Cases', 'Dr.Ojuma', '2025-07-18 14:33:32'),
(6, 'ENT', 'Eye,Nose and Throat', 'Dr Jacob', '2025-07-18 14:35:02'),
(7, 'Dental', 'Tooth extraction Cases', 'N/A', '2025-07-18 14:35:51'),
(8, 'Consultant Clinic', 'Clinics', 'N/A', '2025-07-18 14:36:41'),
(9, 'PSC', 'Clinics', 'N/A', '2025-07-18 14:37:32'),
(10, 'Renal', 'Renal Cases', 'N/A', '2025-07-18 14:38:24'),
(11, 'Theatre', 'Surgeries ', 'N/A', '2025-07-18 14:39:30'),
(12, 'Maternity', 'Maternity cases', 'N/A', '2025-07-18 14:40:48'),
(13, 'Nutrition & Dietetics', 'Nutrional cases', 'N/A', '2025-07-18 14:42:39'),
(14, 'Blood Bank', 'Blood tranfusion', 'N/A', '2025-07-18 14:43:13'),
(15, 'Accident and Emergency Department (Casualty)', 'Registration of the patients', 'N/A', '2025-07-18 14:44:32'),
(16, 'Intensive Care Unit (ICU)', 'ICU', 'N/A', '2025-07-18 14:45:06'),
(17, 'High Dependency Unit (HDU)', 'HDU', 'N/A', '2025-07-18 14:45:36'),
(18, 'Records / Medical Record', 'Patient records', 'Asenath', '2025-07-18 14:46:58'),
(20, 'Maintenance / Engineering', 'Engineering', 'Mr.Opiyo', '2025-07-18 14:48:51'),
(21, 'Security', 'Security purposes', 'Nyerere', '2025-07-18 14:49:32'),
(22, 'Surgical Ward 1', 'Surgical wards', 'N/A', '2025-07-18 14:51:31'),
(23, 'Surgical Ward 2', 'Surgical ward', 'N/A', '2025-07-18 14:51:56'),
(24, 'Gynecology Ward 4', 'Gynecology', 'N/A', '2025-07-18 14:52:56'),
(25, 'Psychiatric Ward', 'Pedestricians', 'N/A', '2025-07-18 14:53:33'),
(26, 'Human Resource (HR) Department', 'Human capital', 'Madam Nerea', '2025-07-18 14:54:33'),
(27, 'Finance and Accounts Department', 'Financeses', 'N/A', '2025-07-18 14:55:30'),
(28, 'Ward 3', 'ward', 'N/A', '2025-07-18 14:58:20'),
(29, 'Obama', 'Children\'s home', 'N/A', '2025-07-18 14:58:49'),
(30, 'Ward 7 Annex', 'An extension of Ward 7', 'N/A', '2025-07-18 15:00:54'),
(31, 'Ward 8 Female', 'A ward dedicated to female patients', 'N/A', '2025-07-18 15:01:25'),
(32, 'Ward 7B', 'A section of Ward 7', 'N/A', '2025-07-18 15:01:54'),
(33, 'Ward 9 (Eye Ward)', 'Specializes in ophthalmology', 'Dr.Ojuma', '2025-07-18 15:02:31'),
(34, 'Post Natal Ward', 'PNW', 'N/A', '2025-07-18 15:03:19'),
(35, 'Prime Care Centre(PCC)', 'Private wing', 'N/A', '2025-07-18 15:04:14'),
(37, 'Revenue Department', 'Revenue', 'Mr.Agollah', '2025-07-18 15:06:27'),
(38, 'Labor and Delivery', 'Delivery Area', 'N/A', '2025-07-18 15:07:07'),
(39, 'Out Patient(OPD)', 'Out patient cases', 'N/A', '2025-07-18 15:10:52'),
(40, 'Mat Welness Department', 'Kichwa Kuruka', 'Mr.Tom', '2025-07-18 15:28:24'),
(41, 'MOPC Clinic', 'Medical clinic', 'N/A', '2025-07-21 05:38:13'),
(42, 'POPC', 'Medical work', 'N/A', '2025-07-21 14:34:39'),
(43, 'Diabetics Clinic', 'Medical', 'N/A', '2025-07-21 14:35:00'),
(44, 'Pharmacy', 'Pharmacy department', 'N/A', '2025-07-22 05:53:05'),
(45, 'Laboratory', 'Lab ', 'N/A', '2025-07-22 05:53:59'),
(46, 'Renal Clinic', 'Renal clinic department', 'N/A', '2025-07-23 05:09:14'),
(47, 'GOPC', 'Clinic', 'N/A', '2025-07-23 08:26:55'),
(48, 'SOPC-GEN', 'Clinic', 'N/A', '2025-07-23 08:28:24'),
(49, 'ORTHO', 'Clinic', 'N/A', '2025-07-23 08:31:11'),
(50, 'Cardiothoracic', 'Clinic', 'N/A', '2025-07-23 08:32:18'),
(51, 'Neurosurgery', 'Clinic', 'N/A', '2025-07-23 08:32:58'),
(52, 'Psychatric Clinic', 'Clinic', 'N/A', '2025-07-23 08:36:09'),
(53, 'DOPC', 'Clinic', 'N/A', '2025-07-23 08:36:48'),
(54, 'SOPC-PAEDS', 'Clinic', 'N/A', '2025-07-23 08:38:15'),
(55, 'Urology', 'Clinic', 'N/A', '2025-07-23 08:38:52'),
(56, 'Obama Clinic', 'clinic', 'N/A', '2025-07-29 06:09:55'),
(57, 'POPC Sickle Cell Clinic', 'Clinic', 'N/A', '2025-07-30 10:19:20'),
(58, 'NOPC', 'Clinic', 'N/A', '2025-07-30 10:19:47'),
(59, 'Oncology Clinic', 'Clinic', 'N/A', '2025-07-30 10:29:15'),
(60, 'ENT Clinic', 'Clinic', 'N/A', '2025-07-30 10:32:53'),
(61, 'Main Theatre', 'Theatre', 'N/A', '2025-08-02 05:00:19'),
(62, 'EYE Theatre', 'Theatre', 'Ojuma', '2025-08-02 05:00:35'),
(63, 'Martenity Theatre', 'Theatre', 'N/a', '2025-08-02 05:00:54'),
(64, 'NBU', 'Newborn', 'N/A', '2025-08-08 08:54:05'),
(65, 'Sales', 'Ticket Sales', 'n/a', '2025-08-24 14:58:42');

-- --------------------------------------------------------

--
-- Table structure for table `department_capacity`
--

CREATE TABLE `department_capacity` (
  `id` int(11) NOT NULL,
  `department_id` int(11) NOT NULL,
  `capacity` int(11) NOT NULL DEFAULT 0,
  `allow_over_admission` tinyint(1) NOT NULL DEFAULT 0,
  `over_admission_capacity` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `department_capacity`
--

INSERT INTO `department_capacity` (`id`, `department_id`, `capacity`, `allow_over_admission`, `over_admission_capacity`, `created_at`, `updated_at`) VALUES
(1, 6, 20, 0, 0, '2025-08-13 09:07:10', '2025-08-13 11:07:21'),
(2, 1, 1, 0, 0, '2025-08-13 14:02:34', '2025-08-13 14:27:32');

-- --------------------------------------------------------

--
-- Table structure for table `eticket_transactions`
--

CREATE TABLE `eticket_transactions` (
  `id` int(10) UNSIGNED NOT NULL,
  `reference` varchar(50) NOT NULL COMMENT 'Unique transaction reference',
  `event_id` int(10) UNSIGNED NOT NULL COMMENT 'ID of the event',
  `ticket_details` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL COMMENT 'JSON object of ticket IDs and quantities' CHECK (json_valid(`ticket_details`)),
  `amount` decimal(10,2) NOT NULL COMMENT 'Total amount of the transaction',
  `status` enum('Pending','Completed','Failed','Cancelled') NOT NULL DEFAULT 'Pending' COMMENT 'Transaction status',
  `assigned_phone` varchar(15) DEFAULT NULL COMMENT 'Phone number associated with completed transaction',
  `email` varchar(100) DEFAULT NULL COMMENT 'Customer email (optional)',
  `created_at` timestamp NULL DEFAULT current_timestamp() COMMENT 'Transaction creation timestamp',
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'Last update timestamp',
  `phone` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `eticket_transactions`
--

INSERT INTO `eticket_transactions` (`id`, `reference`, `event_id`, `ticket_details`, `amount`, `status`, `assigned_phone`, `email`, `created_at`, `updated_at`, `phone`) VALUES
(99, 'INV-1756200756776-2171', 5, '{\"19\":1}', 200.00, 'Failed', '254798045521', 'info@jootrh.go.ke', '2025-08-26 09:32:40', '2025-08-26 09:32:50', ''),
(100, 'INV-1756206837266-5284', 5, '{\"19\":1}', 200.00, 'Failed', '254798045521', 'opano@gmail.com', '2025-08-26 11:14:01', '2025-08-26 11:14:09', ''),
(101, 'INV-1756442225048-6692', 5, '{\"19\":1}', 200.00, 'Failed', '254798045521', 'opanogeorge7@gmail.com', '2025-08-29 04:37:04', '2025-08-29 04:37:10', ''),
(102, 'INV-1756442241860-440', 5, '{\"19\":1}', 200.00, 'Failed', '254798045521', 'opanogeorge7@gmail.com', '2025-08-29 04:37:21', '2025-08-29 04:37:26', ''),
(103, 'INV-1756442292749-2617', 5, '{\"19\":1}', 200.00, 'Failed', '254798045521', 'opanogeorge7@gmail.com', '2025-08-29 04:38:12', '2025-08-29 04:38:17', ''),
(104, 'INV-1756443893048-9080', 5, '{\"19\":1}', 200.00, 'Failed', '254798045521', 'opano@gmail.com', '2025-08-29 05:05:00', '2025-08-29 05:05:19', ''),
(105, 'INV-1756443998732-5769', 5, '{\"19\":1}', 200.00, 'Failed', '254798045521', 'opano@gmail.com', '2025-08-29 05:06:46', '2025-08-29 05:06:57', ''),
(106, 'INV-1756444115706-3735', 5, '{\"19\":1}', 200.00, 'Completed', '254798045521', 'georgeopano@jootrh.go.ke', '2025-08-29 05:08:35', '2025-08-29 05:08:46', ''),
(107, 'INV-1756445228099-516', 5, '{\"19\":1}', 200.00, 'Failed', '0710951080', 'E-Ticket User', '2025-08-29 05:27:08', '2025-08-29 05:27:41', ''),
(108, 'INV-1756445312078-9753', 5, '{\"19\":1}', 200.00, 'Failed', '0722442176', 'E-Ticket User', '2025-08-29 05:28:32', '2025-08-29 05:29:04', ''),
(109, 'INV-1756445368342-2455', 5, '{\"19\":1}', 200.00, 'Failed', '0798045521', 'E-Ticket User', '2025-08-29 05:29:28', '2025-08-29 05:29:49', ''),
(110, 'INV-1756445399262-2020', 5, '{\"19\":1}', 200.00, 'Failed', '0798045521', 'E-Ticket User', '2025-08-29 05:29:59', '2025-08-29 05:30:19', ''),
(111, 'INV-1756445427606-163', 5, '{\"19\":1}', 200.00, 'Failed', '0798045521', 'E-Ticket User', '2025-08-29 05:30:27', '2025-08-29 05:30:59', ''),
(112, 'INV-1756454533065-7956', 5, '{\"19\":1}', 200.00, 'Failed', '254798045521', 'opano@gmail.com', '2025-08-29 08:02:20', '2025-08-29 08:02:31', ''),
(113, 'INV-1756455404754-2901', 5, '{\"19\":1}', 200.00, 'Completed', '254746446959', 'ondiekjuda@gmail.com', '2025-08-29 08:16:45', '2025-08-29 08:17:03', ''),
(114, 'INV-1756470678481-7820', 5, '{\"19\":1}', 200.00, 'Pending', '2547724506970', 'ochola65@gmail.com', '2025-08-29 12:31:19', '2025-08-29 12:31:19', ''),
(115, 'INV-1756470709027-7227', 5, '{\"19\":1}', 200.00, 'Failed', '254724506970', 'ochola65@gmail.com', '2025-08-29 12:31:49', '2025-08-29 12:32:05', ''),
(116, 'INV-1756470736163-1483', 5, '{\"19\":1}', 200.00, 'Failed', '254724506970', 'ochola65@gmail.com', '2025-08-29 12:32:16', '2025-08-29 12:32:45', ''),
(117, 'INV-1756482516757-8062', 5, '{\"19\":1}', 200.00, 'Pending', '254798045521', 'opano@jootrh.go.ke', '2025-08-29 15:48:44', '2025-08-29 15:48:44', ''),
(118, 'INV-1756482774106-9530', 5, '{\"19\":1}', 200.00, 'Pending', '254798045521', 'opano@jootrh.go.ke', '2025-08-29 15:53:01', '2025-08-29 15:53:01', ''),
(119, 'INV-1756482783606-9649', 5, '{\"19\":1}', 200.00, 'Pending', '254798045521', 'opano@jootrh.go.ke', '2025-08-29 15:53:11', '2025-08-29 15:53:11', ''),
(120, 'INV-1756482826799-461', 5, '{\"19\":1}', 200.00, 'Pending', '254798045521', 'opano@jootrh.go.ke', '2025-08-29 15:53:54', '2025-08-29 15:53:54', ''),
(121, 'INV-1756483121298-3785', 5, '{\"19\":1}', 200.00, 'Failed', '254798045521', 'james@gmail.com', '2025-08-29 15:58:48', '2025-08-29 15:58:59', ''),
(122, 'INV-1756487668171-9977', 5, '{\"19\":1}', 200.00, 'Failed', '254798045521', 'opano@gmail.com', '2025-08-29 17:14:36', '2025-08-29 17:15:06', ''),
(123, 'INV-1756488120195-9145', 5, '{\"24\":1}', 1.00, 'Completed', '254798045521', 'dollarweb2@gmail.com', '2025-08-29 17:22:07', '2025-08-29 17:22:33', ''),
(124, 'INV-1756546899782-1084', 6, '{\"25\":1}', 1.00, 'Completed', '254798045521', 'opano@gmail.com', '2025-08-30 09:41:48', '2025-08-30 09:42:01', ''),
(125, 'INV-1756549462357-896', 6, '{\"25\":1}', 1.00, 'Completed', '254798045521', 'opano@gmail.com', '2025-08-30 10:24:30', '2025-08-30 10:24:44', ''),
(126, 'INV-1756551789743-4203', 5, '{\"24\":1}', 1.00, 'Completed', '254798045521', 'dollarwe2@gmail.com', '2025-08-30 11:03:18', '2025-08-30 11:03:34', ''),
(127, 'INV-1756551890643-1352', 6, '{\"25\":1}', 1.00, 'Completed', '254798045521', 'dollarwe2@gmail.com', '2025-08-30 11:04:59', '2025-08-30 11:05:12', ''),
(128, 'INV-1756552046077-1106', 6, '{\"25\":2}', 2.00, 'Completed', '254798045521', 'dollarweb2@gmail.com', '2025-08-30 11:07:35', '2025-08-30 11:07:48', ''),
(129, 'INV-1756617035568-3254', 6, '{\"26\":1}', 20.00, 'Failed', '254798045521', 'opano@gmail.com', '2025-08-31 05:10:45', '2025-08-31 05:10:54', ''),
(130, 'INV-1756618415984-5504', 6, '{\"26\":1}', 18.00, 'Failed', '254798045521', 'opano@gmail.com', '2025-08-31 05:33:45', '2025-08-31 05:33:59', ''),
(131, 'INV-1756619496203-5539', 6, '{\"26\":1}', 9.00, 'Completed', '254798045521', 'opano@gmail.com', '2025-08-31 05:51:45', '2025-08-31 05:51:58', ''),
(132, 'INV-1756621778744-9694', 6, '{\"26\":1}', 8.00, 'Completed', '254798045521', NULL, '2025-08-31 06:29:48', '2025-08-31 06:30:04', ''),
(133, 'INV-1756622143604-3377', 6, '{\"25\":1}', 1.00, 'Completed', '254798045521', NULL, '2025-08-31 06:35:53', '2025-08-31 06:36:07', ''),
(134, 'INV-1756622209698-9529', 6, '{\"25\":1}', 1.00, 'Completed', '254798045521', 'dollarweb2@gmail.com', '2025-08-31 06:36:59', '2025-08-31 06:37:13', ''),
(135, 'INV-1756623152853-5743', 6, '{\"26\":1}', 8.00, 'Completed', '254798045521', 'dollarweb2@gmail.com', '2025-08-31 06:52:42', '2025-08-31 06:52:54', ''),
(136, 'INV-1756625498845-3913', 6, '{\"27\":1}', 5.00, 'Completed', '254798045521', 'dollarweb2@gmail.com', '2025-08-31 07:31:48', '2025-08-31 07:32:01', ''),
(137, 'INV-1756625932488-4290', 6, '{\"27\":1}', 5.00, 'Completed', '254798045521', 'dollarweb2@gmail.com', '2025-08-31 07:39:01', '2025-08-31 07:39:17', ''),
(138, 'INV-1756626383932-8862', 6, '{\"27\":1}', 5.00, 'Completed', '254798045521', 'dollarweb2@gmail.com', '2025-08-31 07:46:33', '2025-08-31 07:46:47', ''),
(139, 'INV-1756626972491-5021', 6, '{\"27\":1}', 5.00, 'Failed', '254798045521', 'dollarweb2@gmail.com', '2025-08-31 07:56:21', '2025-08-31 07:56:33', ''),
(140, 'INV-1756627087751-9856', 6, '{\"27\":1}', 5.00, 'Completed', '254798045521', 'dollarweb2@gmail.com', '2025-08-31 07:58:18', '2025-08-31 07:58:31', ''),
(141, 'INV-1756627621356-2831', 6, '{\"27\":1}', 5.00, 'Completed', '254798045521', 'dollarweb2@gmail.com', '2025-08-31 08:07:10', '2025-08-31 08:07:24', ''),
(142, 'INV-1756627956817-7593', 6, '{\"27\":1}', 5.00, 'Failed', '254798045521', 'dollarweb2@gmail.com', '2025-08-31 08:12:46', '2025-08-31 08:12:59', ''),
(143, 'INV-1756628010033-8438', 6, '{\"25\":1,\"27\":2}', 10.00, 'Failed', '254798045521', 'dollarweb2@gmail.com', '2025-08-31 08:13:39', '2025-08-31 08:13:50', ''),
(144, 'INV-1756628066855-2470', 6, '{\"25\":1,\"27\":2}', 10.00, 'Completed', '254798045521', 'dollarweb2@gmail.com', '2025-08-31 08:14:37', '2025-08-31 08:14:49', ''),
(145, 'INV-1756628670739-6881', 6, '{\"25\":1}', 1.00, 'Completed', '254798045521', 'dollarweb2@gmail.com', '2025-08-31 08:24:40', '2025-08-31 08:24:52', ''),
(146, 'INV-1756629018697-5981', 6, '{\"25\":1}', 1.00, 'Completed', '254798045521', 'dollarweb2@gmail.com', '2025-08-31 08:30:28', '2025-08-31 08:30:41', ''),
(147, 'INV-1756629580036-6501', 6, '{\"25\":1}', 1.00, 'Completed', '254798045521', 'dollarweb2@gmail.com', '2025-08-31 08:39:49', '2025-08-31 08:40:03', ''),
(148, 'INV-1756629886982-9112', 6, '{\"25\":1}', 1.00, 'Completed', '254798045521', 'dollarweb2@gmail.com', '2025-08-31 08:44:56', '2025-08-31 08:45:11', ''),
(149, 'INV-1756630564632-8810', 6, '{\"25\":2}', 2.00, 'Failed', '254798045521', 'dollarweb2@gmail.com', '2025-08-31 08:56:14', '2025-08-31 08:56:26', ''),
(150, 'INV-1756630607188-6787', 6, '{\"25\":2}', 2.00, 'Failed', '254798045521', 'dollarweb2@gmail.com', '2025-08-31 08:56:56', '2025-08-31 08:57:04', ''),
(151, 'INV-1756630655089-7158', 6, '{\"25\":2}', 2.00, 'Completed', '254798045521', 'dollarweb2@gmail.com', '2025-08-31 08:57:45', '2025-08-31 08:58:00', ''),
(152, 'INV-1756630772687-6568', 6, '{\"25\":1}', 1.00, 'Completed', '254798045521', 'dollarweb2@gmail.com', '2025-08-31 08:59:42', '2025-08-31 08:59:57', ''),
(153, 'INV-1756630893554-2252', 6, '{\"25\":1}', 1.00, 'Completed', '254798045521', 'dollarweb2@gmail.com', '2025-08-31 09:01:43', '2025-08-31 09:02:02', '');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `client_id` int(11) DEFAULT NULL,
  `channel_id` varchar(255) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `event_date` date NOT NULL,
  `event_time` time NOT NULL,
  `organized_by` varchar(255) DEFAULT NULL,
  `customer_id` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `banner` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `client_id`, `channel_id`, `title`, `location`, `event_date`, `event_time`, `organized_by`, `customer_id`, `description`, `banner`, `created_at`) VALUES
(5, 7, '2446', 'SCD Football', 'Moi Stadium', '2025-09-27', '08:00:00', 'Jootrh & Tumainisww', 0, 'Sickle Cell Disease Awareness & Fundraising Football Match', 'uploads/events/1756132029_match_event.jpeg', '2025-08-25 12:59:57'),
(6, 14, '2241', 'Atoti Atella', 'Dunga Kisumu', '2025-09-02', '08:00:00', '3Dollarweb', 0, 'Futaaaa', 'uploads/events/1756545984_WhatsApp Image 2025-08-13 at 17.50.47.jpeg', '2025-08-30 09:26:24');

-- --------------------------------------------------------

--
-- Table structure for table `event_tickets`
--

CREATE TABLE `event_tickets` (
  `id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `type` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `discount_percent` decimal(5,2) DEFAULT 0.00,
  `quantity` int(11) NOT NULL,
  `sold` int(11) DEFAULT 0,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `event_tickets`
--

INSERT INTO `event_tickets` (`id`, `event_id`, `type`, `price`, `discount_percent`, `quantity`, `sold`, `deleted_at`) VALUES
(19, 5, 'Regular', 200.00, 10.00, 500, 2, NULL),
(20, 5, 'VIP', 500.00, 0.00, 500, 0, NULL),
(21, 5, 'Participating Team (corporate)', 5000.00, 0.00, 500, 0, NULL),
(24, 5, 'Early Bird', 1.00, 0.00, 40, 2, NULL),
(25, 6, 'Early Bird', 1.00, 0.00, 20, 16, NULL),
(26, 6, 'Flash Sales', 10.00, 20.00, 20, 4, NULL),
(27, 6, 'Regular', 5.00, 10.00, 30, 7, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `feedback_reminders`
--

CREATE TABLE `feedback_reminders` (
  `id` int(11) NOT NULL,
  `last_reminder_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `feedback_reminders`
--

INSERT INTO `feedback_reminders` (`id`, `last_reminder_count`) VALUES
(1, 19);

-- --------------------------------------------------------

--
-- Table structure for table `hospital_branches`
--

CREATE TABLE `hospital_branches` (
  `id` int(11) NOT NULL,
  `branch_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `hospital_branches`
--

INSERT INTO `hospital_branches` (`id`, `branch_name`) VALUES
(1, 'JOOTRH-Main'),
(4, 'Kosawo'),
(3, 'Prime Care'),
(2, 'Victoria Annex');

-- --------------------------------------------------------

--
-- Table structure for table `ib_acc_types`
--

CREATE TABLE `ib_acc_types` (
  `acctype_id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `description` longtext NOT NULL,
  `rate` varchar(200) NOT NULL,
  `code` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ib_acc_types`
--

INSERT INTO `ib_acc_types` (`acctype_id`, `name`, `description`, `rate`, `code`) VALUES
(12, 'Jootrh-Nurse', 'JOOTRH Nurses Account', '100', 'ACC-CAT-9O1HA'),
(13, 'Medical Social Work', 'Social Assessment Report', '100', 'ACC-CAT-PFV8L'),
(14, 'System-Admin', 'Overal system admin with superrights', '100', 'ACC-CAT-ZKX1C'),
(15, 'HMIS', 'Hospital management information system (officers)', '100', 'ACC-CAT-OXJBR'),
(16, 'SHA', 'Social health authority', '100', 'ACC-CAT-1BRTU'),
(17, 'Finance', 'Finance dept', '100', 'ACC-CAT-9FXOA'),
(18, 'Quality Assurance', 'Quality', '100', 'ACC-CAT-PHFX2'),
(19, 'ICT', 'ICT', '100', 'ACC-CAT-WL2AX'),
(20, 'Events', 'Events with Tickets', '100', 'ACC-CAT-YGMDF');

-- --------------------------------------------------------

--
-- Table structure for table `ib_admin`
--

CREATE TABLE `ib_admin` (
  `admin_id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `number` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `role` varchar(100) NOT NULL,
  `profile_pic` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ib_admin`
--

INSERT INTO `ib_admin` (`admin_id`, `name`, `email`, `number`, `password`, `role`, `profile_pic`) VALUES
(7, 'System Admin', 'georgeopano@jootrh.go.ke', '0798045521', 'a32ba868236b7a6caf44359f03f90353db52f7b9', 'Super Admin', '873e8c29-5486-4ebf-838b-50694b56a2b4.jpg'),
(14, 'Yvone June', 'yvone@gmail.com', '0798045523', 'adcd7048512e64b48da55b027577886ee5a36350', 'Client', '4.png');

-- --------------------------------------------------------

--
-- Table structure for table `ib_bankaccounts`
--

CREATE TABLE `ib_bankaccounts` (
  `account_id` int(11) NOT NULL,
  `acc_name` varchar(200) NOT NULL,
  `account_number` varchar(200) NOT NULL,
  `acc_type` varchar(200) NOT NULL,
  `acc_rates` varchar(200) NOT NULL,
  `acc_status` varchar(200) NOT NULL,
  `acc_amount` varchar(200) NOT NULL,
  `client_id` varchar(200) NOT NULL,
  `client_name` varchar(200) NOT NULL,
  `client_national_id` varchar(200) NOT NULL,
  `client_phone` varchar(200) NOT NULL,
  `client_number` varchar(200) NOT NULL,
  `client_email` varchar(200) NOT NULL,
  `client_adr` varchar(200) NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ib_bankaccounts`
--

INSERT INTO `ib_bankaccounts` (`account_id`, `acc_name`, `account_number`, `acc_type`, `acc_rates`, `acc_status`, `acc_amount`, `client_id`, `client_name`, `client_national_id`, `client_phone`, `client_number`, `client_email`, `client_adr`, `created_at`) VALUES
(35, 'jootrh', '75093812', 'HMIS', '100', 'Active', '0', '20', 'jootrh', '35538181', '0798045521', 'JOOTRH-NURSE-2436', 'ict@jootrh.go.ke', 'Kisumu City', '2025-07-28 16:06:21.105556'),
(36, 'Eunice Gor', '21706453', 'medical social work', '100', 'Active', '0', '21', 'Eunice Gor', '23617521', '0725313650', 'JOOTRH-NURSE-1857', 'awgnice@yahoo.com', 'Kisumu', '2025-07-16 12:42:32.248102'),
(37, 'Gladys Akinyi', '21375490', 'medical social work', '100', 'Active', '0', '22', 'Gladys Akinyi', '28706495', '0726220812', 'JOOTRH-NURSE-3061', 'gladysmbui2@yahoo.com', 'Kisumu', '2025-07-16 12:47:07.925441'),
(38, 'Gaudencia Wanzala', '90536178', 'medical social work', '100', 'Active', '0', '23', 'Gaudencia Wanzala', '26089505', '0723810140', 'JOOTRH-NURSE-9582', 'gaudenciawanzala@gmail.com', 'Kisumu', '2025-07-16 13:00:01.959554'),
(39, 'Christine Athing', '04793526', 'medical social work', '100', 'Active', '0', '24', 'Christine Athing', '32795461', '0705915262', 'JOOTRH-NURSE-0438', 'athingchris@gmail.com', 'Kisumu', '2025-07-16 13:02:01.596544'),
(40, 'Dorothy Ochieng', '36970214', 'medical social work', '100', 'Active', '0', '25', 'Dorothy Ochieng', '23353779', '0723863344', 'JOOTRH-NURSE-7816', 'dorotiah16@yahoo.com', 'Kisumu', '2025-07-16 13:03:59.454382'),
(41, 'Shaline Auma', '47150986', 'medical social work', '100', 'Active', '0', '26', 'Shaline Auma', '31893239', '0748233654', 'JOOTRH-NURSE-3245', 'movinshalo48@gmail.com', 'Kisumu', '2025-07-16 13:06:47.121587'),
(44, 'Okumu Isack', '13095468', 'jootrh-nurse', '100', 'Active', '0', '34', 'Okumu Isack', '35537677', '0748282808', 'JOOTRH-Staff-2571', 'isaackokumu@jootrh.go.ke', 'Kisumu', '2025-07-17 16:20:28.864896'),
(46, 'Rachael Kassam', '54067912', 'medical social work', '100', 'Active', '0', '36', 'Rachael Kassam', '24633523', '0723408814', 'JOOTRH-Staff-2807', 'kassam_racheal@yahoo.com', 'Kisumu', '2025-07-18 06:09:42.449597'),
(47, 'Hariet Sharon Were', '26830154', 'medical social work', '100', 'Active', '0', '37', 'Hariet Sharon Were', '40063938', '0768174561', 'JOOTRH-Staff-0261', 'harietwere15@gmail.com', 'Kisumu', '2025-07-18 06:36:14.502475'),
(49, 'Irine Akinyi Ogalo', '26185473', 'medical social work', '100', 'Active', '0', '38', 'Irine Akinyi Ogalo', '24961681', '0725203124', 'JOOTRH-Staff-6714', 'agaloirineakinyi@gmail.com', 'Kisumu ', '2025-07-18 08:05:20.242148'),
(50, 'Ooro Eunice', '63912074', 'medical social work', '100', 'Active', '0', '28', 'Ooro Eunice', '27875861', '0704701864', 'JOOTRH-NURSE-1208', 'ooroeunice@gmail.com', 'Kisumu', '2025-07-18 08:08:48.204298'),
(53, 'Isack Okumu', '01759263', 'hmis', '100', 'Active', '0', '40', 'Isack Okumu', '36375390', '0748282808', 'JOOTRH-Staff-2398', 'isaac.okumu36@gmail.com', 'Kisumu', '2025-07-28 14:51:54.489581'),
(54, 'Alfred Guoma', '10893762', 'finance', '100', 'Active', '0', '41', 'Alfred Guoma', '27056361', '0715220467', 'JOOTRH-Staff-3421', 'guomaalfred@gmail.com', 'Kisumu', '2025-07-30 05:43:01.169313'),
(55, 'Victor Lusi', '40376925', 'hmis', '100', 'Active', '0', '42', 'Victor Lusi', '33642512', '0792208652', 'JOOTRH-Staff-6705', 'lusivictor97@gmail.com', 'Kisumu', '2025-07-31 11:51:57.994575'),
(56, 'Cyndy Asande oyuke', '87029145', 'hmis', '100', 'Active', '0', '43', 'Cyndy Asande oyuke', '37286307', '0792421410', 'JOOTRH-Staff-6901', 'cindyasande@gmail.com', 'Kisumu', '2025-08-04 13:30:00.856716'),
(57, 'Nelly Atieno Oyange', '26751083', 'hmis', '100', 'Active', '0', '44', 'Nelly Atieno Oyange', '30324247', '0700807875', 'JOOTRH-Staff-5860', 'oyangenelly@gmail.com', 'Kisumu', '2025-08-04 13:31:58.302798'),
(58, 'Pauline Akoko', '48653910', 'quality assurance', '100', 'Active', '0', '45', 'Pauline Akoko', '21961218', '0720202598', 'JOOTRH-Staff-8349', 'paulineakoko@jootrh.go.ke', 'Kisumu', '2025-08-07 12:23:44.626588'),
(59, 'Tom Oliver', '12380965', 'ict', '100', 'Active', '0', '46', 'Tom Oliver', '34283753', '0740498127', 'JOOTRH-Staff-1943', 'tomoliver@jootrh.go.ke', 'Kisumu', '2025-08-18 05:01:08.011804'),
(60, 'Shirley Cathy', '71809653', 'ict', '100', 'Active', '0', '47', 'Shirley Cathy', '37128698', '0706930803', 'JOOTRH-Staff-4629', 'shirleycathy@jootrh.go.ke', 'KISUMU', '2025-08-20 09:08:55.794171');

-- --------------------------------------------------------

--
-- Table structure for table `ib_clients`
--

CREATE TABLE `ib_clients` (
  `client_id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `national_id` varchar(200) NOT NULL,
  `phone` varchar(200) NOT NULL,
  `address` varchar(200) NOT NULL,
  `ward` varchar(100) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `profile_pic` varchar(200) NOT NULL,
  `client_number` varchar(200) NOT NULL,
  `acc_type` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ib_clients`
--

INSERT INTO `ib_clients` (`client_id`, `name`, `national_id`, `phone`, `address`, `ward`, `email`, `password`, `profile_pic`, `client_number`, `acc_type`) VALUES
(20, 'jootrh', '35538181', '0798045521', 'Kisumu City', 'ward 1', 'ict@jootrh.go.ke', '$2y$10$32ZYwXal3Snrnec4vsDXterOclD4Ma/QoUMshFexuoTuMlAO/Y4IS', '5.png', 'JOOTRH-NURSE-2436', 'HMIS'),
(21, 'Eunice Gor', '23617521', '0725313650', 'Kisumu', 'social work', 'awgnice@yahoo.com', '$2y$10$B9V3Sp3qHnuhTFenqzvHb.mPU1F7Fstb0qzipNNfbyQxTiW91DS6y', 'download.jpeg', 'JOOTRH-NURSE-1857', 'medical social work'),
(22, 'Gladys Akinyi', '28706495', '0726220812', 'Kisumu', 'social work', 'gladysmbui2@yahoo.com', '$2y$10$kol6TJti1QKKXMxQxj8sDupDzrMQQ.JRDj5A8O59SS9LYxtCs87Ly', 'download.jpeg', 'JOOTRH-NURSE-3061', 'medical social work'),
(23, 'Gaudencia Wanzala', '26089505', '0723810140', 'Kisumu', 'social work', 'gaudenciawanzala@gmail.com', '$2y$10$nP2fX7HinZdVRxh5DwODTuNddkveOqhDp5IIitvtRT3ffNOkcPg7u', 'download.jpeg', 'JOOTRH-NURSE-9582', 'medical social work'),
(24, 'Christine Athing', '32795461', '0705915262', 'Kisumu', 'social work', 'athingchris@gmail.com', 'adcd7048512e64b48da55b027577886ee5a36350', 'download.jpeg', 'JOOTRH-NURSE-0438', 'medical social work'),
(25, 'Dorothy Ochieng', '23353779', '0723863344', 'Kisumu', 'social work', 'dorotiah16@yahoo.com', '$2y$10$Gmy9HjTEkf8dJZRvJ7uwIejgFFCwK9LKcIPCMR0ZZcg8J1BxDpjR6', 'download.jpeg', 'JOOTRH-NURSE-7816', 'medical social work'),
(26, 'Shaline Auma', '31893239', '0748233654', 'Kisumu', 'social work', 'movinshalo48@gmail.com', '$2y$10$CHV9a02KayHe1i95jGOW/uoIy3HGuPYxDcDVurvI29/7NuABn5WYu', 'download.jpeg', 'JOOTRH-NURSE-3245', 'medical social work'),
(28, 'Ooro Eunice', '27875861', '0704701864', 'Kisumu', 'social work', 'ooroeunice@gmail.com', '$2y$10$vTPkoQNY6vXKptmDylNlDOt/vvYk6JKRDGepGBealaiYmkrF/Vmme', 'download.jpeg', 'JOOTRH-NURSE-1208', 'medical social work'),
(34, 'Okumu Isack', '35537677', '0748282808', 'Kisumu', 'renal', 'isaackokumu@jootrh.go.ke', '$2y$10$D0RBYNip3djlsmmyPaRh8edA9N32ZBLTeHtFEV1sK4Ig.wo77eNhG', '2.png', 'JOOTRH-Staff-2571', 'jootrh-nurse'),
(36, 'Rachael Kassam', '24633523', '0723408814', 'Kisumu', 'social work', 'kassam_racheal@yahoo.com', '$2y$10$KGwd0jPaYwr31/Qt0B9kOukTGSI1hkyuBj5mpvz1Pk.prmNTc8WYC', '6.png', 'JOOTRH-Staff-2807', 'medical social work'),
(37, 'Hariet Sharon Were', '40063938', '0768174561', 'Kisumu', 'social work', 'harietwere15@gmail.com', '$2y$10$3BraN/GFZ3eo0z1ou3s9buf1eNCoYiHRtyU.OQvFan4W1BSB8CXEq', '4.png', 'JOOTRH-Staff-0261', 'medical social work'),
(38, 'Irine Akinyi Ogalo', '24961681', '0725203124', 'Kisumu ', 'social work', 'agaloirineakinyi@gmail.com', '$2y$10$2z24T6ysBBfUphiBpA3WuOe1or1YqNCC2aG.Qvs.2zzPdTiaHyI5S', 'IMG-20250714-WA0006.jpeg', 'JOOTRH-Staff-6714', 'medical social work'),
(40, 'Isack Okumu', '36375390', '0748282808', 'Kisumu', '8', 'isaac.okumu36@gmail.com', '$2y$10$pq6x8o9FqNdAyHfk9QI0cO03gvXfO6.WMxATcYqsjl4ZcwWymZzIK', '7.png', 'JOOTRH-Staff-2398', 'hmis'),
(41, 'Alfred Guoma', '27056361', '0715220467', 'Kisumu', '2', 'guomaalfred@gmail.com', '$2y$10$hV6k4.3S2RVba/qoDCniculznFfTrgCWuMOW5dZtCvbZfBRoaUkPG', '3.png', 'JOOTRH-Staff-3421', 'finance'),
(42, 'Victor Lusi', '33642512', '0792208652', 'Kisumu', '59', 'lusivictor97@gmail.com', '$2y$10$lfQXRhs1uiybU2R9/8YuV.4HFNopBvdZWKTJYX9br15QMDZX.xNti', '7.png', 'JOOTRH-Staff-6705', 'hmis'),
(43, 'Cyndy Asande oyuke', '37286307', '0792421410', 'Kisumu', '59', 'cindyasande@gmail.com', '$2y$10$EpWKHvYtCAgsGI3eVBX6UuJ9ckVhvzUaCYRq91v76HazEOeXg5rzm', '4.png', 'JOOTRH-Staff-6901', 'hmis'),
(44, 'Nelly Atieno Oyange', '30324247', '0700807875', 'Kisumu', '59', 'oyangenelly@gmail.com', '$2y$10$B6UG.tqZVjcPacmupp7ujugPNCwvcatro7mKHep0Dyz//H5EZRY7e', '2.png', 'JOOTRH-Staff-5860', 'hmis'),
(45, 'Pauline Akoko', '21961218', '0720202598', 'Kisumu', '2', 'paulineakoko@jootrh.go.ke', '$2y$10$onDc.B6xrcNDYvGrkVYfX.d9Ms/cFMtasMKfeV2IxiVOhvjs3.ILe', '2.png', 'JOOTRH-Staff-8349', 'quality assurance'),
(46, 'Tom Oliver', '34283753', '0740498127', 'Kisumu', '1', 'tomoliver@jootrh.go.ke', '$2y$10$EKhmXny1tNQoMCfJ731BWuOORKDDTzyJYHVpatq7fxn2jDULAN1cS', '3.png', 'JOOTRH-Staff-1943', 'ict'),
(47, 'Shirley Cathy', '37128698', '0706930803', 'KISUMU', '1', 'shirleycathy@jootrh.go.ke', '$2y$10$jxoJ8DxyIhn4p4mK0HKuZucmo.PbwsYQ9Ht6FmMdQTA1GK7GNrdZK', '4.png', 'JOOTRH-Staff-4629', 'ict');

-- --------------------------------------------------------

--
-- Table structure for table `ib_loans`
--

CREATE TABLE `ib_loans` (
  `ln_id` int(11) NOT NULL,
  `ln_code` varchar(255) DEFAULT NULL,
  `account_id` varchar(225) DEFAULT NULL,
  `client_email` varchar(225) DEFAULT NULL,
  `acc_name` varchar(225) DEFAULT NULL,
  `account_number` varchar(225) DEFAULT NULL,
  `acc_type` varchar(255) DEFAULT NULL,
  `ln_amount` varchar(225) DEFAULT NULL,
  `interest_rate` varchar(225) DEFAULT NULL,
  `ln_status` varchar(225) DEFAULT '',
  `client_id` varchar(225) DEFAULT NULL,
  `client_name` varchar(225) DEFAULT NULL,
  `client_national_id` varchar(225) DEFAULT NULL,
  `client_phone` varchar(225) DEFAULT NULL,
  `ln_period` varchar(225) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ib_login_logs`
--

CREATE TABLE `ib_login_logs` (
  `log_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_type` enum('Admin','Client') NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` text NOT NULL,
  `login_time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ib_notifications`
--

CREATE TABLE `ib_notifications` (
  `notification_id` int(11) NOT NULL,
  `notification_details` text NOT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ib_staff`
--

CREATE TABLE `ib_staff` (
  `staff_id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `staff_number` varchar(200) NOT NULL,
  `phone` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `sex` varchar(200) NOT NULL,
  `profile_pic` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ib_systemsettings`
--

CREATE TABLE `ib_systemsettings` (
  `id` int(11) NOT NULL,
  `sys_name` longtext NOT NULL,
  `sys_tagline` longtext NOT NULL,
  `sys_logo` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ib_systemsettings`
--

INSERT INTO `ib_systemsettings` (`id`, `sys_name`, `sys_tagline`, `sys_logo`) VALUES
(1, '3Dollarweb Company', 'Tech World', '3dollarweb.png');

-- --------------------------------------------------------

--
-- Table structure for table `ib_transactions`
--

CREATE TABLE `ib_transactions` (
  `tr_id` int(11) NOT NULL,
  `tr_code` varchar(200) NOT NULL,
  `account_id` varchar(200) NOT NULL,
  `acc_name` varchar(200) NOT NULL,
  `account_number` varchar(200) NOT NULL,
  `acc_type` varchar(200) NOT NULL,
  `acc_amount` varchar(200) DEFAULT NULL,
  `tr_type` varchar(200) NOT NULL,
  `tr_status` varchar(200) NOT NULL,
  `client_id` varchar(200) NOT NULL,
  `client_name` varchar(200) NOT NULL,
  `client_national_id` varchar(200) NOT NULL,
  `transaction_amt` varchar(200) NOT NULL,
  `client_phone` varchar(200) NOT NULL,
  `receiving_acc_no` varchar(200) DEFAULT NULL,
  `created_at` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6),
  `receiving_acc_name` varchar(200) DEFAULT NULL,
  `receiving_acc_holder` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ict_assets`
--

CREATE TABLE `ict_assets` (
  `id` int(11) NOT NULL,
  `item_category` varchar(100) DEFAULT NULL,
  `item_description` varchar(255) NOT NULL,
  `serial_number` varchar(150) NOT NULL,
  `purchase_date` date NOT NULL,
  `vendor` varchar(255) NOT NULL,
  `assigned_user` varchar(255) NOT NULL,
  `department` varchar(150) NOT NULL,
  `branch` varchar(100) NOT NULL,
  `warranty_maintenance` text NOT NULL,
  `license_info` text NOT NULL,
  `created_by` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `warranty_months` int(11) DEFAULT NULL,
  `warranty_expiry` date DEFAULT NULL,
  `attachment_path` varchar(255) DEFAULT NULL,
  `status` enum('New','Good','With Minor Issues','Refurbished') NOT NULL DEFAULT 'New',
  `can_be_borrowed` enum('Yes','No') DEFAULT 'No'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ict_assets`
--

INSERT INTO `ict_assets` (`id`, `item_category`, `item_description`, `serial_number`, `purchase_date`, `vendor`, `assigned_user`, `department`, `branch`, `warranty_maintenance`, `license_info`, `created_by`, `created_at`, `warranty_months`, `warranty_expiry`, `attachment_path`, `status`, `can_be_borrowed`) VALUES
(8, '36', 'hp elitebook 840G6', '5CG0347FT5', '2025-08-19', 'britcom', 'Tom Oliver', '1', '1', 'Repair', 'NA', 'Tom Oliver', '2025-08-19 16:44:18', 6, '2026-02-19', '', 'New', 'No'),
(9, '36', 'Dell Laptops', 'FGJHKRTU', '2025-07-01', 'BUTROSS', 'Mr. John', '6', '1', 'Repair', 'N/A', 'jootrh', '2025-08-20 19:33:32', 12, '2026-08-20', '', 'New', 'Yes'),
(10, '40', 'HP Mouse', 'DFHSJSJ', '2025-06-03', 'DFURI', 'Ouma', '1', '1', 'Repair', 'N/A', 'jootrh', '2025-08-20 19:53:53', 12, '2026-08-20', '', 'New', 'Yes'),
(11, '41', 'Cable', 'GHKL90HDGH', '2025-06-12', '4', 'Donn Yien', '29', '1', 'Repair', 'N/A', 'jootrh', '2025-08-21 04:39:51', 12, '2026-08-21', '', 'New', 'Yes'),
(12, '41', 'Cable', 'FGLKJHL9', '2025-06-04', '3', 'June', '1', '1', 'Repair', 'N/A', 'jootrh', '2025-08-21 04:50:19', 12, '2026-08-21', '', 'New', 'Yes');

-- --------------------------------------------------------

--
-- Table structure for table `issues_items`
--

CREATE TABLE `issues_items` (
  `id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `department_issuing_id` int(11) NOT NULL,
  `department_issuing_name` varchar(255) NOT NULL,
  `department_receiving_id` int(11) NOT NULL,
  `department_receiving_name` varchar(255) NOT NULL,
  `irq_number` varchar(100) NOT NULL,
  `department_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_type` varchar(50) NOT NULL,
  `serial_number` varchar(100) DEFAULT NULL,
  `issued_by` varchar(150) NOT NULL,
  `received_by` varchar(150) NOT NULL,
  `issue_date` date NOT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `receipt_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `item_code` varchar(50) DEFAULT NULL,
  `item_classification` varchar(50) DEFAULT NULL,
  `created_by` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `name`, `item_code`, `item_classification`, `created_by`, `created_at`, `description`) VALUES
(20, 'Toner 83A', 'T001', 'Consumables', 'Tom Oliver', '2025-08-19 18:26:24', 'Cartridge'),
(21, 'Toner 150 A', 'T002', 'Consumables', 'Tom Oliver', '2025-08-19 18:27:13', 'Cartridge'),
(22, 'Toner 17A', 'T003', 'Consumables', 'Tom Oliver', '2025-08-19 18:28:40', 'Cartridge'),
(23, 'Toner 151 A', 'T004', 'Consumables', 'Tom Oliver', '2025-08-19 18:29:33', 'Cartridge'),
(24, 'TK 4105', 'T005', 'Consumables', 'Tom Oliver', '2025-08-19 18:30:26', 'Cartridge'),
(25, 'Toner 05 A', 'T006', 'Consumables', 'Tom Oliver', '2025-08-19 18:31:58', 'Cartridge'),
(26, 'Toner 12A', 'T007', 'Consumables', 'Tom Oliver', '2025-08-19 18:32:45', 'Cartridge'),
(27, 'TK 6115', 'T008', 'Consumables', 'Tom Oliver', '2025-08-19 18:34:33', 'Cartridge'),
(28, 'TK 475', 'T009', 'Consumables', 'Tom Oliver', '2025-08-19 18:35:40', 'Cartridge'),
(29, 'TK 8555', 'T010', 'Consumables', 'Tom Oliver', '2025-08-19 18:36:25', 'Cartridge'),
(30, 'Toner 30A', 'T011', 'Consumables', 'Tom Oliver', '2025-08-19 18:37:41', 'Cartridge'),
(31, 'Toner 85A', 'T012', 'Consumables', 'Tom Oliver', '2025-08-19 18:38:45', 'Cartridge'),
(33, 'TK 4175', 'T015', 'Consumables', 'Tom Oliver', '2025-08-19 18:41:09', 'Cartridge'),
(34, 'Toner 59A', 'T014', 'Consumables', 'Tom Oliver', '2025-08-19 18:43:04', 'Cartridge'),
(35, 'Toner 106A', '016', 'Consumables', 'Tom Oliver', '2025-08-19 19:13:24', 'Cartridge'),
(36, 'Laptops', 'LAP001', 'Assets', 'jootrh', '2025-08-19 19:22:22', 'Laptop Computers'),
(37, 'Toner 81A', 'T017', 'Consumables', 'Tom Oliver', '2025-08-19 19:32:09', 'Cartridge'),
(38, 'Toner 312A', 'T018', 'Consumables', 'Tom Oliver', '2025-08-19 19:33:18', 'Cartridge'),
(39, 'Toner 26A', 'T019', 'Consumables', 'Tom Oliver', '2025-08-19 19:34:30', 'Cartridge'),
(40, 'Mouse', 'M10067', 'Assets', 'jootrh', '2025-08-20 22:53:00', 'Computer Mouse'),
(41, 'HDMI Cable', 'h100', 'Assets', 'jootrh', '2025-08-21 07:38:04', 'Cable for connection'),
(42, 'APC SMART UPS 750VA 230V', 'smartUPS', 'Assets', 'Shirley Cathy', '2025-08-21 14:12:21', 'A device that provides backup power to electrical equipment during a power outage '),
(43, '3 USER KASPERSKY ANTIVIRUS', 'KasperskyStandard', 'Assets', 'Shirley Cathy', '2025-08-21 14:22:04', 'An antivirus software designed to protect computers and other electronic devices from malicious software, commonly known as malware');

-- --------------------------------------------------------

--
-- Table structure for table `medical_social_assessments`
--

CREATE TABLE `medical_social_assessments` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `client_name` varchar(255) DEFAULT NULL,
  `ward` varchar(100) DEFAULT NULL,
  `date_admitted` date DEFAULT NULL,
  `date_discharged` date DEFAULT NULL,
  `next_of_kin` varchar(255) DEFAULT NULL,
  `kin_contact` varchar(50) DEFAULT NULL,
  `no_of_children` int(11) DEFAULT NULL,
  `family_members` int(11) DEFAULT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `house` varchar(255) DEFAULT NULL,
  `residence` varchar(255) DEFAULT NULL,
  `case_history` text DEFAULT NULL,
  `report_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `case_referred_by` varchar(255) DEFAULT NULL,
  `brought_by` varchar(255) DEFAULT NULL,
  `brought_by_contact` varchar(50) DEFAULT NULL,
  `reason_for_admission` varchar(255) DEFAULT NULL,
  `nationality` varchar(100) DEFAULT NULL,
  `county` varchar(100) DEFAULT NULL,
  `subcounty` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `sublocation` varchar(100) DEFAULT NULL,
  `area_ass_chief` varchar(100) DEFAULT NULL,
  `residence1` varchar(100) DEFAULT NULL,
  `area_chief` varchar(100) DEFAULT NULL,
  `village_elder` varchar(100) DEFAULT NULL,
  `village` varchar(100) DEFAULT NULL,
  `homestead` varchar(100) DEFAULT NULL,
  `nearest_school` varchar(100) DEFAULT NULL,
  `nearest_market` varchar(100) DEFAULT NULL,
  `nearest_church` varchar(100) DEFAULT NULL,
  `next_police_station` varchar(100) DEFAULT NULL,
  `client_contact` varchar(100) DEFAULT NULL,
  `op_ip_no` varchar(50) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `sex` varchar(10) DEFAULT NULL,
  `marital_status` varchar(50) DEFAULT NULL,
  `education` varchar(100) DEFAULT NULL,
  `relationship_kin` varchar(50) DEFAULT NULL,
  `registered_to_sha` varchar(10) DEFAULT NULL,
  `sha_reason` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `medical_social_assessments`
--

INSERT INTO `medical_social_assessments` (`id`, `client_id`, `client_name`, `ward`, `date_admitted`, `date_discharged`, `next_of_kin`, `kin_contact`, `no_of_children`, `family_members`, `occupation`, `house`, `residence`, `case_history`, `report_date`, `created_at`, `case_referred_by`, `brought_by`, `brought_by_contact`, `reason_for_admission`, `nationality`, `county`, `subcounty`, `location`, `sublocation`, `area_ass_chief`, `residence1`, `area_chief`, `village_elder`, `village`, `homestead`, `nearest_school`, `nearest_market`, `nearest_church`, `next_police_station`, `client_contact`, `op_ip_no`, `age`, `sex`, `marital_status`, `education`, `relationship_kin`, `registered_to_sha`, `sha_reason`) VALUES
(5, 26, 'David Otieno Amisi', 'Ward2', '2025-06-18', '2025-07-25', 'Reginah otieno', '0108295303', 2, 0, 'Unemployed', 'N/A', '', 'David was brought in by his wife,after she admitted him she disappeared on was willing to come and see how the patient is processed. Now he has already discharged   nobody to pay hospital bill he is seek assistance ', '2025-07-18', '2025-07-18 06:58:11', 'Nurse ', 'Reginah Atieno', '0108295303', 'Diabetic ', 'Kenyan ', 'Kisumu', 'Kisumu east ', 'Nyalenda', 'Nyalenda ', 'Abeli', NULL, 'Kahisala', 'Omboko', 'Bala', 'Onyango', 'Nang\'a primary ', 'Dunga', 'Catholic ', 'Simba', '078884413', '411097', 36, 'Male', 'Married', 'Secondary', 'Wife', 'No', 'Has no ID');

-- --------------------------------------------------------

--
-- Table structure for table `mortality_review`
--

CREATE TABLE `mortality_review` (
  `id` int(11) NOT NULL,
  `patient_name` varchar(255) DEFAULT NULL,
  `sex` enum('Male','Female') DEFAULT NULL,
  `age` varchar(50) DEFAULT NULL,
  `weight` varchar(50) DEFAULT NULL,
  `height` varchar(50) DEFAULT NULL,
  `dfa` varchar(50) DEFAULT NULL,
  `ip_no` varchar(50) DEFAULT NULL,
  `doa` date DEFAULT NULL,
  `ward` varchar(100) DEFAULT NULL,
  `room_no` varchar(50) DEFAULT NULL,
  `bed_no` varchar(50) DEFAULT NULL,
  `dod` date DEFAULT NULL,
  `patient_source` enum('Referral','Self referral') DEFAULT NULL,
  `review_date` date DEFAULT NULL,
  `case_summary` text DEFAULT NULL,
  `diagnosis` text DEFAULT NULL,
  `treatment` text DEFAULT NULL,
  `immediate_cause` text DEFAULT NULL,
  `underlying_conditions` text DEFAULT NULL,
  `other_diagnoses` text DEFAULT NULL,
  `modifiable_factors` text DEFAULT NULL,
  `action_improve` text DEFAULT NULL,
  `action_taken` text DEFAULT NULL,
  `action_levels` text DEFAULT NULL,
  `timelines` text DEFAULT NULL,
  `person_responsible` text DEFAULT NULL,
  `outcome` text DEFAULT NULL,
  `other_action` text DEFAULT NULL,
  `reported_by` varchar(255) DEFAULT NULL,
  `created_by` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `mortality_review`
--

INSERT INTO `mortality_review` (`id`, `patient_name`, `sex`, `age`, `weight`, `height`, `dfa`, `ip_no`, `doa`, `ward`, `room_no`, `bed_no`, `dod`, `patient_source`, `review_date`, `case_summary`, `diagnosis`, `treatment`, `immediate_cause`, `underlying_conditions`, `other_diagnoses`, `modifiable_factors`, `action_improve`, `action_taken`, `action_levels`, `timelines`, `person_responsible`, `outcome`, `other_action`, `reported_by`, `created_by`, `created_at`) VALUES
(1, 'george opano', 'Male', '67 Years', '89', '177', 'hh', '404040', '2025-07-12', 'Surgical Ward 1', '55', '7', '2025-07-19', 'Self referral', '2025-07-17', 'ggddd', 'dd', 'dd', 'ddd', 'dd', 'ddd', 'dd', 'dd', 'dd', 'dd', 'dd', 'dd', 'dd', 'dd', 'jootrh', 'jootrh', '2025-07-20 06:05:19'),
(2, 'Erick ogalo', 'Male', '33 Years', '67', '144', 'yu', '404041', '2025-07-20', 'Surgical Ward 1', '77', '8', '2025-08-08', 'Self referral', '2025-07-18', 'gdvdd', 'dgdvdd', 'dfdfd', 'dgdd', 'ddfd', 'dfdfd', 'dmdndnd', 'djdndbd', 'ddjdnd', 'djdjd', 'ddjd', 'dhdhd', 'dndd', 'ddd', 'jootrh', 'jootrh', '2025-07-20 06:17:24'),
(3, 'Ombura jane', 'Female', '16 Months', '23', '56', 'hdd', '404042', '2025-07-18', 'Ward 3', '7', '55', '2025-07-20', 'Self referral', '2025-07-19', 'evdgdhdd', 'dgdgdd', 'dgdvd', 'ddd', 'dd', 'dd', 'dndbd bd', 'dbdvd', 'ddd', 'ddd', 'dd', 'ddd', 'dd', 'ddd', 'jootrh', 'jootrh', '2025-07-20 06:25:52');

-- --------------------------------------------------------

--
-- Table structure for table `out_patient_daily_summary`
--

CREATE TABLE `out_patient_daily_summary` (
  `id` int(11) NOT NULL,
  `clinic` varchar(150) NOT NULL,
  `month` varchar(10) NOT NULL,
  `year` varchar(10) NOT NULL,
  `booked_patients` int(11) DEFAULT 0,
  `visited_booked` int(11) DEFAULT 0,
  `new_visits` int(11) DEFAULT 0,
  `not_booked` int(11) DEFAULT 0,
  `total_seen` int(11) DEFAULT 0,
  `total_not_seen` int(11) DEFAULT 0,
  `reported_by` varchar(200) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `out_patient_rebooked`
--

CREATE TABLE `out_patient_rebooked` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `clinic` varchar(150) NOT NULL,
  `total` int(11) DEFAULT 0,
  `reason` text DEFAULT NULL,
  `reported_by` varchar(200) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(10) UNSIGNED NOT NULL,
  `client_id` varchar(50) NOT NULL,
  `token` varchar(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `client_id`, `token`, `expires_at`, `created_at`) VALUES
(8, '14', 'f80573659dcfd434386963eb9236089438ba0d5f993b88cd908b5cd456455a27', '2025-07-18 03:41:49', '2025-07-18 02:41:49'),
(9, '35', '83329725d99f84b6b8354b1db8e6dbd44c1aaafd51f8b0404e20b99d6df2642f', '2025-07-18 07:31:32', '2025-07-18 06:31:32'),
(12, '21', 'fea81c8139b13253f0cd68446bc34d1bf1dbf9f08c6de866cda8e916e78966cd', '2025-07-18 08:06:17', '2025-07-18 07:06:17'),
(16, '19', '94faca742e3b15ba723f12012d3c97f313e8903277cfc32bedaef486d8fb0f8a', '2025-07-23 14:20:33', '2025-07-23 13:20:33');

-- --------------------------------------------------------

--
-- Table structure for table `patient_feedback`
--

CREATE TABLE `patient_feedback` (
  `id` int(11) NOT NULL,
  `token` varchar(64) NOT NULL,
  `booking_id` int(11) DEFAULT NULL,
  `clinic_name` varchar(100) DEFAULT NULL,
  `patient_name` varchar(100) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `comment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `submitted_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `phone_number` varchar(20) DEFAULT NULL,
  `status` enum('unread','read') DEFAULT 'unread',
  `is_read` tinyint(1) DEFAULT 0,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `patient_feedback`
--

INSERT INTO `patient_feedback` (`id`, `token`, `booking_id`, `clinic_name`, `patient_name`, `rating`, `comment`, `submitted_at`, `created_at`, `phone_number`, `status`, `is_read`, `image_path`) VALUES
(39, '9b6423cc9bf69648e883c2cf3adda0d1', 75, 'Oncology Clinic', 'carolyne indusa', NULL, NULL, NULL, '2025-08-01 12:16:20', '254740078233', 'unread', 0, NULL),
(40, '394aad0f40eac4b4f364366c2c0132e5', 76, 'Oncology Clinic', 'FIBI ATIENO', NULL, NULL, NULL, '2025-08-01 13:15:30', '254724367448', 'unread', 0, NULL),
(41, '0e4a5411093727ccdd6193cc1334535a', 77, 'Oncology Clinic', 'epha alosa', NULL, NULL, NULL, '2025-08-01 13:21:32', '254711221929', 'unread', 0, NULL),
(42, '8c411b6ac1a5410fc7ec131065facd74', 78, 'Oncology Clinic', 'Mark Gwea', 3, 'I waited for long on the line and i came early.', '2025-08-04 16:48:04', '2025-08-04 16:45:18', '254792421410', 'unread', 0, NULL),
(43, '1e6399420161d7e8a4af97387eec09d6', 79, 'Oncology Clinic', 'abok winny', NULL, NULL, NULL, '2025-08-04 16:53:55', '254700807875', 'unread', 0, NULL),
(44, '97bf0febb6f4823bc5f78a7da7d2a594', 80, 'Oncology Clinic', 'margaret adhiambo', NULL, NULL, NULL, '2025-08-04 17:25:38', '254719174354', 'unread', 0, NULL),
(45, 'a4b97a63dd4d2ef84e178fe4f1977552', 81, 'Oncology Clinic', 'naum owino odeyo', NULL, NULL, NULL, '2025-08-04 17:30:59', '254717901189', 'unread', 0, NULL),
(46, '4f41bb257f2a58f07355b172d2ff4bff', 82, 'Oncology Clinic', 'opanieza', NULL, NULL, NULL, '2025-08-04 22:14:17', '254798045521', 'unread', 0, NULL),
(47, '030289727411851b0fd4f5ec410337be', 83, 'Oncology Clinic', 'BETTY MUHONJA OLUOCH', NULL, NULL, NULL, '2025-08-05 11:07:37', '25474671498', 'unread', 0, NULL),
(48, 'd45ab4b1af8d6eeff7308de273cf15c4', 84, 'Oncology Clinic', 'ROSE ODEMBO ATIENO', NULL, NULL, NULL, '2025-08-05 11:15:27', '254703399925', 'unread', 0, NULL),
(49, '511dda7ac172cbce05ddc2f2a7635fe0', 85, 'Oncology Clinic', 'JUDITH ACHIENG OKAMBO', NULL, NULL, NULL, '2025-08-05 11:18:57', '254707360010', 'unread', 0, NULL),
(50, '4fd178c9d006f6cf69478011653474dc', 86, 'Oncology Clinic', 'LILIAN AKINYI OMONDI', NULL, NULL, NULL, '2025-08-05 11:26:06', '254714878105', 'unread', 0, NULL),
(51, '602deb457dcfe29b2f735d90e86f6576', 87, 'Oncology Clinic', 'LILIAN AKINYI OMONDI', NULL, NULL, NULL, '2025-08-05 11:33:23', '254714878105', 'unread', 0, NULL),
(52, '836a8e08c914637e9f17a8c4b362b7aa', 88, 'Oncology Clinic', 'MONICA AKEY OTIENO', NULL, NULL, NULL, '2025-08-05 11:34:58', '254716849712', 'unread', 0, NULL),
(53, '4d079098299f74f13a56ac0fd660b394', 89, 'Oncology Clinic', 'LIVINGSTONE OMFUOKO', NULL, NULL, NULL, '2025-08-05 11:41:48', '254714814288', 'unread', 0, NULL),
(54, '14199fba854adf622ab2a1668198cc15', 90, 'Oncology Clinic', 'MAURINE ACHIENG', NULL, NULL, NULL, '2025-08-05 11:43:36', '254797524038', 'unread', 0, NULL),
(55, '77bddc3d57c38ab9798d3d61e2ccaa02', 91, 'Oncology Clinic', 'ALBERT AKOYO AWUOR', NULL, NULL, NULL, '2025-08-05 11:53:04', '254707268462', 'unread', 0, NULL),
(56, '70f52ab1ccc50eaab58ac22d49726bf1', 92, 'Oncology Clinic', 'CAROLINE SIRIMA', NULL, NULL, NULL, '2025-08-05 12:32:33', '254711726450', 'unread', 0, NULL),
(57, '6e112d6825dff8878238212bf6f1ee63', 93, 'Oncology Clinic', 'MUENI KIMILU', NULL, NULL, NULL, '2025-08-05 12:35:06', '254707681697', 'unread', 0, NULL),
(58, 'f1ee5e1512038b98462a4aee84296969', 94, 'Oncology Clinic', 'PELESIA PTIENO', NULL, NULL, NULL, '2025-08-05 12:39:02', '254796112353', 'unread', 0, NULL),
(59, 'f0e4d303e39381fc1555a9468e74a7ad', 95, 'Oncology Clinic', 'ROSA ADHIAMBO', NULL, NULL, NULL, '2025-08-05 12:43:30', '254797799793', 'unread', 0, NULL),
(60, 'e45775acf3a7b5de4e854cfd8240a430', 96, 'POPC Sickle Cell Clinic', 'opano', NULL, NULL, NULL, '2025-08-05 13:27:37', '254798045521', 'unread', 0, NULL),
(61, 'e3cd72af9736b727345f2046b80f0d68', 97, 'Oncology Clinic', 'BENEDETTO NUDI', NULL, NULL, NULL, '2025-08-05 13:33:17', '254723485003', 'unread', 0, NULL),
(62, '8c727e9a96c0d9f17c484fe515d3f2bc', 98, 'Oncology Clinic', 'COLLETA AKINYI OTIENO', NULL, NULL, NULL, '2025-08-05 13:36:53', '254713387747', 'unread', 0, NULL),
(63, '38abbad0444fa31d787e9e97d23a3827', 99, 'Oncology Clinic', 'ANASTACIA AKOTH ONYANGO', NULL, NULL, NULL, '2025-08-05 13:59:38', '254705573319', 'unread', 0, NULL),
(64, 'b10546d01f09f4275f8746177223fdb8', 100, 'Oncology Clinic', 'JUDITH ADERA', NULL, NULL, NULL, '2025-08-05 14:16:20', '254790427318', 'unread', 0, NULL),
(65, '8113966b2e3d6562739cbccd553bbef4', 101, 'Oncology Clinic', 'HELLEN SAVAI VUTUNDU', NULL, NULL, NULL, '2025-08-05 14:22:14', '254717053955', 'unread', 0, NULL),
(66, '589de245002ec2925a22397b1107294c', 102, 'Oncology Clinic', 'ROSELINE ACHIENG ', NULL, NULL, NULL, '2025-08-05 14:24:13', '254723741772', 'unread', 0, NULL),
(67, 'afe63cbf08f1420fa41611b48a54ae47', 103, 'Oncology Clinic', 'Nancy Atieno', NULL, NULL, NULL, '2025-08-05 16:51:25', '254712849277', 'unread', 0, NULL),
(68, '4cb1704df72ff7ba8e8af9e35bc9b763', 104, 'Oncology Clinic', 'Christine Achieng Olulo', NULL, NULL, NULL, '2025-08-05 16:54:20', '254701184849', 'unread', 0, NULL),
(69, 'e6bafe382972f841b61d2999e2464faf', 105, 'Oncology Clinic', 'margaret adhiambo', NULL, NULL, NULL, '2025-08-05 16:56:57', '254719174354', 'unread', 0, NULL),
(70, '16088a6c28aebce6d895371e702d42a0', 106, 'Oncology Clinic', 'Everlyne Ayugi', NULL, NULL, NULL, '2025-08-05 16:58:58', '254710533685', 'unread', 0, NULL),
(71, 'c2ce32e70600ca4f21cb34b3f3a71876', 107, 'Oncology Clinic', 'Benard Orua', NULL, NULL, NULL, '2025-08-05 17:02:19', '254702323079', 'unread', 0, NULL),
(72, '66a13bd204e478cca8f5a36a1340b874', 108, 'Oncology Clinic', 'DINAH JUMA', NULL, NULL, NULL, '2025-08-06 08:45:59', '254727996035', 'unread', 0, NULL),
(73, '76d65c6688564a1c83db212e03edd39c', 109, 'Oncology Clinic', 'DINAH AYUMA', NULL, NULL, NULL, '2025-08-06 08:49:12', '254727996035', 'unread', 0, NULL),
(74, '242bb8914ed4ebc41bc318e63538eb11', 110, 'Oncology Clinic', 'RAPHAEL PETER OSOLO', NULL, NULL, NULL, '2025-08-06 09:45:30', '254713326383', 'unread', 0, NULL),
(75, '18e29d0708c378e2ab3a9cc01f28f174', 111, 'Oncology Clinic', 'KENNEDY OTHIM RAGA', NULL, NULL, NULL, '2025-08-06 09:47:48', '254720206863', 'unread', 0, NULL),
(76, '0dde6d5eb6421092696d60c0b9f06db5', 112, 'Oncology Clinic', 'TABITHA AMEK', NULL, NULL, NULL, '2025-08-06 10:36:30', '254714141901', 'unread', 0, NULL),
(77, 'bfdb2a13be9f0e1f936776ccbd839364', 113, 'Oncology Clinic', 'beatrice oyugi', NULL, NULL, NULL, '2025-08-06 11:34:39', '254733404684', 'unread', 0, NULL),
(78, '995a9495b4aa98318d19ce827ae39b7e', 114, 'Oncology Clinic', 'ephraim nandiemo', NULL, NULL, NULL, '2025-08-06 11:39:47', '254702455467', 'unread', 0, NULL),
(79, 'dfe25839d6140164f875a41199e057f2', 115, 'Oncology Clinic', 'MAXWELL MBALIZI', NULL, NULL, NULL, '2025-08-06 11:44:41', '254713723450', 'unread', 0, NULL),
(80, 'a0938c087a33512f7c98253839eb1f58', 116, 'Oncology Clinic', 'ALFRED ADENDE', NULL, NULL, NULL, '2025-08-06 11:51:00', '254723040927', 'unread', 0, NULL),
(81, 'c2d4390310e50aff5263fe61cb5f93ce', 117, 'Oncology Clinic', 'Caroline Sarah Oronje', NULL, NULL, NULL, '2025-08-06 12:01:43', '254706615792', 'unread', 0, NULL),
(82, 'ee9159beff7e9d2024cba20e92a3ba4b', 118, 'Oncology Clinic', 'agneta nyunja', NULL, NULL, NULL, '2025-08-06 12:21:39', '254740477900', 'unread', 0, NULL),
(83, '903cc05db3e128c411957c680020927b', 119, 'Oncology Clinic', 'AUGUSTINE OKECH', NULL, NULL, NULL, '2025-08-06 12:23:45', '254724099733', 'unread', 0, NULL),
(84, '480d8169bf891af3c4a6787941dfda24', 120, 'Oncology Clinic', 'PHOEBE ATIENO', NULL, NULL, NULL, '2025-08-06 12:26:22', '254712528477', 'unread', 0, NULL),
(85, 'e95aa30a7b488bd1a8eb296f51ca77d6', 121, 'Oncology Clinic', 'judith onyango', NULL, NULL, NULL, '2025-08-06 13:10:24', '254722957091', 'unread', 0, NULL),
(86, '4fa21d6a6391dc68f96330c2d2db1523', 122, 'Oncology Clinic', 'elizabeth anyango', NULL, NULL, NULL, '2025-08-06 13:30:57', '254721845563', 'unread', 0, NULL),
(87, '44649bf74e8c0164284c0c59ad6e0c1a', 123, 'Oncology Clinic', 'brigiter juma', NULL, NULL, NULL, '2025-08-06 13:57:59', '254721720964', 'unread', 0, NULL),
(88, 'ff04819b8b2f6e95d883f207c14bff58', 124, 'Oncology Clinic', 'markvin odhiambo', NULL, NULL, NULL, '2025-08-06 14:12:04', '254745727823', 'unread', 0, NULL),
(89, 'a6642234c64693052e3831a01c8c314f', 125, 'Oncology Clinic', 'raphael odoyo', NULL, NULL, NULL, '2025-08-06 14:28:22', '254787759038', 'unread', 0, NULL),
(90, '4f0539e6f93cf6e79724a9051bdb6524', 126, 'Oncology Clinic', 'HESBORN OTIENO', NULL, NULL, NULL, '2025-08-06 14:50:45', '254728462681', 'unread', 0, NULL),
(91, '9c9729528822f7b4e79ed7e63cde385f', 127, 'Oncology Clinic', 'ALAN ODHIAMBO', NULL, NULL, NULL, '2025-08-06 15:12:18', '254729788110', 'unread', 0, NULL),
(92, 'aaffdcf6069b02fc5225f29209a75f24', 128, 'Oncology Clinic', 'MILLICENT ABISAGI', NULL, NULL, NULL, '2025-08-06 15:22:10', '254113187822', 'unread', 0, NULL),
(93, 'c7c88e2a7d318716b87143670740f504', 129, 'Oncology Clinic', 'PETER OLANGO', NULL, NULL, NULL, '2025-08-06 15:25:43', '254721717837', 'unread', 0, NULL),
(94, '162266cf3728adf395eedc246a3da451', 130, 'Oncology Clinic', 'margaret adhiambo', NULL, NULL, NULL, '2025-08-06 15:32:07', '254719174354', 'unread', 0, NULL),
(95, 'd996274cef3c9468ae288c42c0186c95', 131, 'Oncology Clinic', 'IMMACULATE ATIENO OKITE', NULL, NULL, NULL, '2025-08-06 15:45:02', '254720671726', 'unread', 0, NULL),
(96, '506f48e24c3a5917e2ed4f2b1a85d557', 132, 'Oncology Clinic', 'JOSEPH ODONGO', NULL, NULL, NULL, '2025-08-06 16:05:45', '254705373783', 'unread', 0, NULL),
(97, '012f349b73e044eca3d8b083b205c95b', 133, 'Oncology Clinic', 'RACHEL ORESO JUMA', NULL, NULL, NULL, '2025-08-06 16:21:09', '', 'unread', 0, NULL),
(98, 'b01b9bf217c95f72dcf9635f349c1f6d', 134, 'Oncology Clinic', 'EUNICE AKEYO', NULL, NULL, NULL, '2025-08-06 16:33:21', '254716619097', 'unread', 0, NULL),
(99, '2d33012ccd1a2826a944658e961adcfa', 135, 'Oncology Clinic', 'HELLEN AMOTE', NULL, NULL, NULL, '2025-08-06 16:35:31', '254726709045', 'unread', 0, NULL),
(100, '117c5a7872e078c21e119e1da216806b', 136, 'Oncology Clinic', 'MICHAEL OBONGO OKEYO', NULL, NULL, NULL, '2025-08-06 16:37:34', '254714316177', 'unread', 0, NULL),
(101, '2d0d524cd6baca96a260e6f3e4b99c6f', 137, 'Oncology Clinic', 'MICHAEL OBONGO OKEYO', NULL, NULL, NULL, '2025-08-06 16:43:33', '254714316177', 'unread', 0, NULL),
(102, '8cc9b15aaa42b9fc9f6812093f37f3a5', 138, 'Oncology Clinic', 'jane anyango', NULL, NULL, NULL, '2025-08-07 09:26:36', '254729370630', 'unread', 0, NULL),
(103, 'dd291cdc8658845d308ca68281f26532', 139, 'Oncology Clinic', 'DORIS MOTH', NULL, NULL, NULL, '2025-08-07 10:09:14', '254740153264', 'unread', 0, NULL),
(104, 'b7a8d0ae474afd630c7ed25e620cd15f', 140, 'Oncology Clinic', 'ALFRED ETASI', NULL, NULL, NULL, '2025-08-07 10:30:30', '254715560737', 'unread', 0, NULL),
(105, '47e47baedda58030d17606e9fe427ffc', 141, 'Oncology Clinic', 'GRACE KANINI', NULL, NULL, NULL, '2025-08-07 10:53:36', '254723296996', 'unread', 0, NULL),
(106, '669f33278cdfdc07ab58a3e8f266b757', 142, 'Oncology Clinic', 'TOMMY OANO', NULL, NULL, NULL, '2025-08-07 10:58:51', '254791751406', 'unread', 0, NULL),
(107, '498131246f66aba9c830b0efc84ea88e', 143, 'Oncology Clinic', 'RISPER ADONGO', NULL, NULL, NULL, '2025-08-07 11:13:28', '254794155258', 'unread', 0, NULL),
(108, 'cc025dfcf4d16955721d8cb063804ebe', 144, 'Oncology Clinic', 'ALICE ATIENO', NULL, NULL, NULL, '2025-08-07 12:10:57', '254728493648', 'unread', 0, NULL),
(109, '7733535f2fbb81245ecc3e1038719c41', 145, 'Oncology Clinic', 'MAUREEN ATIENO', NULL, NULL, NULL, '2025-08-07 12:15:49', '254713015003', 'unread', 0, NULL),
(110, 'a53c402a5e91ca858cdd540b8198b66c', 146, 'Oncology Clinic', 'MARGARET ABIRA', NULL, NULL, NULL, '2025-08-07 12:17:11', '254720932027', 'unread', 0, NULL),
(111, '61961411f84782e49e8d972128e88b59', 147, 'Oncology Clinic', 'STEPHEN ONYANGO ', NULL, NULL, NULL, '2025-08-07 12:20:01', '254710297715', 'unread', 0, NULL),
(112, '1ef24bfcec067978088db0df4eb76f6d', 148, 'Oncology Clinic', 'john ochieng oketch', NULL, NULL, NULL, '2025-08-07 12:43:05', '254734896832', 'unread', 0, NULL),
(113, '12a70ff294922b93d3637647b934c89f', 149, 'Oncology Clinic', 'DORCAS OWITI', NULL, NULL, NULL, '2025-08-07 12:45:17', '254759744146', 'unread', 0, NULL),
(114, '8be8516d3d3d46af70d4d164021e4e1a', 150, 'Oncology Clinic', 'MARASHANA RAYAH', NULL, NULL, NULL, '2025-08-07 12:46:40', '254742483627', 'unread', 0, NULL),
(115, '998763b3345cf35b4d98dcc9733c5f8f', 151, 'Oncology Clinic', 'JOSEPH ODONGO', NULL, NULL, NULL, '2025-08-07 13:01:40', '254705373783', 'unread', 0, NULL),
(116, 'f101d6e61e70b9e2b99e96049d8fe2b9', 152, 'Oncology Clinic', 'TIMOTHY OSUKUKU', NULL, NULL, NULL, '2025-08-07 13:08:10', '254715651855', 'unread', 0, NULL),
(117, '17591bc828833fec392cb8e59fb4bbfc', 153, 'Oncology Clinic', 'BENIDA MUHONJA', NULL, NULL, NULL, '2025-08-07 13:13:51', '254721553023', 'unread', 0, NULL),
(118, '059c3d8e71fead851a95dc96b54415ec', 154, 'Oncology Clinic', 'ALFRED MIGOT', NULL, NULL, NULL, '2025-08-07 14:33:56', '254729174954', 'unread', 0, NULL),
(119, '5c88aacc9c41dd66e8b8b261e679ecb1', 155, 'Oncology Clinic', 'JANE WASANG OGANGA', NULL, NULL, NULL, '2025-08-07 14:36:13', '254746507827', 'unread', 0, NULL),
(120, 'e3903bbe5d9915758b7820cb8a292e2f', 156, 'Oncology Clinic', 'ZACHARIA BUSIENEI', NULL, NULL, NULL, '2025-08-07 14:38:05', '254705323310', 'unread', 0, NULL),
(121, 'c1812921b980353e03014f8fd8473056', 157, 'Oncology Clinic', 'ROSE OWOKO', NULL, NULL, NULL, '2025-08-07 14:43:36', '254714021738', 'unread', 0, NULL),
(122, '09f2f77485c8b4124246531e80833292', 158, 'Oncology Clinic', 'JULIUS OBONYO', NULL, NULL, NULL, '2025-08-07 14:46:11', '254791185119', 'unread', 0, NULL),
(123, '11ba4a3dfde2eb7d1c45d10e76d3d437', 159, 'Oncology Clinic', 'LEWNIDA ATIENO', NULL, NULL, NULL, '2025-08-07 14:50:41', '254712948273', 'unread', 0, NULL),
(124, 'c30e2ed4c035fc21c2a0188782b81fc9', 160, 'Oncology Clinic', 'MONICA OWITI', NULL, NULL, NULL, '2025-08-07 14:54:17', '254728128137', 'unread', 0, NULL),
(125, '601b626074f74d59782db2a75b0a8515', 161, 'Oncology Clinic', 'JOHN OREMO', NULL, NULL, NULL, '2025-08-07 14:55:45', '254742592970', 'unread', 0, NULL),
(126, '84b4a6293fc2cfee527a65736e6f6c09', 162, 'Oncology Clinic', 'MILLICENT ABISAGI', NULL, NULL, NULL, '2025-08-07 14:56:45', '254113187822', 'unread', 0, NULL),
(127, 'b864068d202f6c669038a8c9eb4b90f9', 163, 'Oncology Clinic', 'JANE ATIENO', NULL, NULL, NULL, '2025-08-07 15:00:03', '254788638570', 'unread', 0, NULL),
(128, '5a3d70c9e7b97f0f8c5f039043afd900', 164, 'Oncology Clinic', 'ANAH ACHIENG MBAYI', NULL, NULL, NULL, '2025-08-07 15:02:21', '254715594091', 'unread', 0, NULL),
(129, '82023bace7d12daa6764df16dbb8bc29', 165, 'Oncology Clinic', 'CHARLES OMWONYO', NULL, NULL, NULL, '2025-08-07 15:36:08', '254722162910', 'unread', 0, NULL),
(130, '65c9f71f61cabf6ca746983eb222d31b', 166, 'Oncology Clinic', 'MARGARET ACHULA', NULL, NULL, NULL, '2025-08-07 16:09:07', '254790887083', 'unread', 0, NULL),
(131, '587094085f86d0eab44afb9ae3c1c3f1', 167, 'Oncology Clinic', 'MARGARET ACHULA', NULL, NULL, NULL, '2025-08-07 16:12:37', '254790887083', 'unread', 0, NULL),
(132, '7333c571b1ec334b3c2d400952058431', 168, 'Oncology Clinic', 'MERINE ATIENO', NULL, NULL, NULL, '2025-08-07 16:14:02', '254703779725', 'unread', 0, NULL),
(133, '28dae89267efcadf7e0c2a75cc3cc9be', 169, 'Oncology Clinic', 'PETER NGERE', NULL, NULL, NULL, '2025-08-07 16:16:24', '254714250698', 'unread', 0, NULL),
(134, 'cc012554dff2dc368887b23330b453c0', 170, 'Oncology Clinic', 'JOASH OKORE', NULL, NULL, NULL, '2025-08-07 16:18:07', '254718759790', 'unread', 0, NULL),
(135, '0b6e775993f5ffac447cd2e83e6a890a', 171, 'Oncology Clinic', 'JULIUS OBONYO', NULL, NULL, NULL, '2025-08-08 09:53:09', '254791185119', 'unread', 0, NULL),
(136, '08f24ab5b41dceac489ca1ac156292af', 172, 'Oncology Clinic', 'CONSTANCI ATIENO', NULL, NULL, NULL, '2025-08-08 10:04:25', '254719594883', 'unread', 0, NULL),
(137, 'b2791b5735634fd3925ae612b2f078b0', 173, 'Oncology Clinic', 'JOSEPH MAKUHA ALINYO', NULL, NULL, NULL, '2025-08-08 10:12:50', '254743699481', 'unread', 0, NULL),
(138, '576cb0356939427aed1be4286000f044', 174, 'Oncology Clinic', 'ALEX MWANDA', NULL, NULL, NULL, '2025-08-08 11:21:09', '254723035273', 'unread', 0, NULL),
(139, 'cefeb62dd69d0df61faa03c36a7bdc0b', 175, 'Oncology Clinic', 'GAUDENCIA ADHIAMBO JUMA', NULL, NULL, NULL, '2025-08-08 14:21:34', '254725265978', 'unread', 0, NULL),
(140, 'cb71b1dd185d6a492f74586936ca861d', 176, 'Oncology Clinic', 'GEOFREY ODHIAMBO ODIMA', NULL, NULL, NULL, '2025-08-08 14:36:51', '254712794725', 'unread', 0, NULL),
(141, 'e4f3d09120c0429c1e8664448e7e9603', 177, 'Oncology Clinic', 'PAUL OCHIENG NGASI', NULL, NULL, NULL, '2025-08-08 14:38:59', '254742132267', 'unread', 0, NULL),
(142, 'a9d508b1876dcff383c9c9460c66edc9', 178, 'Oncology Clinic', 'DIVONNE OWUOR', NULL, NULL, NULL, '2025-08-08 15:42:45', '254705978024', 'unread', 0, NULL),
(143, '7ad0053ed590e949da21844dc963a8c4', 179, 'Oncology Clinic', 'LAWRENCE OSAWA', NULL, NULL, NULL, '2025-08-08 15:44:18', '254711121064', 'unread', 0, NULL),
(144, '02171e8b828b695797f929c999477d7b', 180, 'Oncology Clinic', 'JAMES ASIENGWA', NULL, NULL, NULL, '2025-08-11 09:06:25', '254718105956', 'unread', 0, NULL),
(145, 'd4d78da4f95f50a3e6947da6bf243794', 181, 'Oncology Clinic', 'ELIJAH OCHIENG', NULL, NULL, NULL, '2025-08-11 09:07:55', '254798855253', 'unread', 0, NULL),
(146, '604cb17603a44caaf18be5a1dd3af595', 182, 'Oncology Clinic', 'EPHA ALOSA', NULL, NULL, NULL, '2025-08-11 09:14:44', '254759861066', 'unread', 0, NULL),
(147, 'c07e21cbeac7f6d0cc8bd0fd0884591b', 183, 'Oncology Clinic', 'JANE ACHIENG', NULL, NULL, NULL, '2025-08-11 10:04:43', '25472757983', 'unread', 0, NULL),
(148, 'e4b0799e37e7709a129ef7dc5fa9e215', 184, 'Oncology Clinic', 'JAMES CHEPKOI', NULL, NULL, NULL, '2025-08-11 10:28:45', '254706420844', 'unread', 0, NULL),
(149, 'e2da6ac9ccbec578d0b354bbd9a7f31f', 185, 'Oncology Clinic', 'MESHACK OGADI', NULL, NULL, NULL, '2025-08-11 10:57:45', '254722475782', 'unread', 0, NULL),
(150, '65c6bd32b5d11ceb7e1e2e93f4869f30', 186, 'Oncology Clinic', 'LIVINGSTONE OMFUOKO', NULL, NULL, NULL, '2025-08-11 11:37:18', '254712613388', 'unread', 0, NULL),
(151, 'e214538f3794a263c8663a376ca277f2', 187, 'Oncology Clinic', 'MARY ADUR', NULL, NULL, NULL, '2025-08-11 12:20:24', '254724305889', 'unread', 0, NULL),
(152, '60bb86ac37e2f66ff3ae82ecb3c703e0', 188, 'Oncology Clinic', 'DOLPHIN ADOYO PIUS', NULL, NULL, NULL, '2025-08-11 13:14:38', '254705292829', 'unread', 0, NULL),
(153, '311bcc36027887697bb089d1cdbdbbca', 189, 'Oncology Clinic', 'MARGARET ABIRA', NULL, NULL, NULL, '2025-08-11 13:37:13', '254720932027', 'unread', 0, NULL),
(154, '88cc5b88a3f04db33978f7a9bbdb4bfd', 190, 'Oncology Clinic', 'david odunga', NULL, NULL, NULL, '2025-08-11 14:07:50', '254707512967', 'unread', 0, NULL),
(155, 'd4ebdbcb38b30d9d9063163e14f4387d', 191, 'Oncology Clinic', 'john mikwaya', NULL, NULL, NULL, '2025-08-11 14:18:07', '254711718521', 'unread', 0, NULL),
(156, '0de2e36d829ed088656fb2301afffef2', 192, 'Oncology Clinic', 'elizabeth waga', NULL, NULL, NULL, '2025-08-11 14:23:15', '254708281920', 'unread', 0, NULL),
(157, '61777cef5513b959156572963a811ae2', 193, 'Oncology Clinic', 'florence adamba', NULL, NULL, NULL, '2025-08-11 14:25:37', '254703287386', 'unread', 0, NULL),
(158, '82978cbee195fd97822d0e9662e44072', 194, 'Oncology Clinic', 'faith chebet', NULL, NULL, NULL, '2025-08-11 14:27:18', '254723207662', 'unread', 0, NULL),
(159, '2c01cebe783478beefc71861fa03a56c', 195, 'Oncology Clinic', 'lydia luta', NULL, NULL, NULL, '2025-08-11 14:43:59', '254727810822', 'unread', 0, NULL),
(160, '0897375f9b5fdfcbe6a7d6183fe22537', 196, 'Oncology Clinic', 'brenda atieno', NULL, NULL, NULL, '2025-08-11 14:48:17', '254759666108', 'unread', 0, NULL),
(161, '737a134dd9c84520b0d86bda68dd02d6', 197, 'Oncology Clinic', 'caleb ouma', NULL, NULL, NULL, '2025-08-11 14:55:10', '254723891608', 'unread', 0, NULL),
(162, '17424327fad24e3e818bcc3ee691f7e7', 198, 'Oncology Clinic', 'susan adhiambo', NULL, NULL, NULL, '2025-08-11 14:56:27', '254706990536', 'unread', 0, NULL),
(163, '16b617cca23a1573589f8b2d8d4266e0', 199, 'Oncology Clinic', 'catherine micere', NULL, NULL, NULL, '2025-08-11 16:07:11', '254720001664', 'unread', 0, NULL),
(164, 'aea6f40742dd22b490f6d11af490567c', 200, 'Oncology Clinic', 'Joseph Owaka', NULL, NULL, NULL, '2025-08-11 16:14:21', '254721893179', 'unread', 0, NULL),
(165, '538e85b64df6cf6210a97eb65a61609a', 201, 'Oncology Clinic', 'EUNICE AKEYO', NULL, NULL, NULL, '2025-08-11 16:15:58', '254716619097', 'unread', 0, NULL),
(166, 'ee307c703cc4db82887fc2ebffd7ec67', 202, 'Oncology Clinic', 'JOASH OKORE', NULL, NULL, NULL, '2025-08-11 16:20:02', '254718759790', 'unread', 0, NULL),
(167, '45f59fa6b7f035dcf02bb151dcdb1d7f', 203, 'Oncology Clinic', 'Brian Omondi', NULL, NULL, NULL, '2025-08-11 16:22:06', '254759132568', 'unread', 0, NULL),
(168, '70c6f1f6e95df2b835e6c43f53355931', 204, 'Oncology Clinic', 'Alfred Odende', NULL, NULL, NULL, '2025-08-11 16:24:10', '254723040927', 'unread', 0, NULL),
(169, '507a183f569923cff67139aff072dbde', 205, 'Oncology Clinic', 'Dorcus Awino', NULL, NULL, NULL, '2025-08-11 16:26:33', '254721857346', 'unread', 0, NULL),
(170, '7d5f22c176ada896e9f4d5052b50b838', 206, 'Oncology Clinic', 'Jane Atieno', NULL, NULL, NULL, '2025-08-11 16:28:47', '254769591595', 'unread', 0, NULL),
(171, '271a08fba1fad6400d33e542f2f4da13', 207, 'Oncology Clinic', 'JOAN OCHIENG', NULL, NULL, NULL, '2025-08-11 16:30:37', '254702405166', 'unread', 0, NULL),
(172, 'd348e696f22049e25282817daa423eb2', 208, 'Oncology Clinic', 'LAWRENCE OSAWA', NULL, NULL, NULL, '2025-08-11 16:36:48', '254711121064', 'unread', 0, NULL),
(173, '9e064ade96c27fab9979494c68137619', 209, 'Oncology Clinic', 'CHARLES OKOLO', NULL, NULL, NULL, '2025-08-11 16:39:00', '254710897727', 'unread', 0, NULL),
(174, '76ac0270eeed32397d1905c4979430ac', 210, 'Oncology Clinic', 'DAVID OTIENO BODO', NULL, NULL, NULL, '2025-08-11 17:14:36', '254722118493', 'unread', 0, NULL),
(175, 'f2c40b49a68db9c975bab69d7346dd96', 211, 'Oncology Clinic', 'jane anyango', NULL, NULL, NULL, '2025-08-11 17:21:58', '254729370630', 'unread', 0, NULL),
(176, '3f6f5520c1a45b8f4a3cac72137c58fc', 212, 'Oncology Clinic', 'merine atieno amollo', NULL, NULL, NULL, '2025-08-12 10:10:29', '254703777925', 'unread', 0, NULL),
(177, '6f85bc2a95eafbe87f2911e969c3f9c9', 213, 'Oncology Clinic', 'JOYCE PAMELA', NULL, NULL, NULL, '2025-08-12 10:35:21', '254722671466', 'unread', 0, NULL),
(178, '906809751618cd4d4301bc3a49d1bf86', 214, 'Oncology Clinic', 'MARY OKONGO', NULL, NULL, NULL, '2025-08-12 10:44:42', '254769357935', 'unread', 0, NULL),
(179, 'efbb3fa4ad583fac5a7bcfb8b875b1c2', 215, 'Oncology Clinic', 'OLGA AOKO OCHIENG', NULL, NULL, NULL, '2025-08-12 10:57:47', '254792494946', 'unread', 0, NULL),
(180, 'd11c6bc02d59a91aa9a7b1829464207b', 216, 'Oncology Clinic', 'BENTA AUMA', NULL, NULL, NULL, '2025-08-12 11:03:43', '254710124985', 'unread', 0, NULL),
(181, '85d4f1e41c0293d5bae14fbfc22833e2', 217, 'Oncology Clinic', 'BETTY MHONJA', NULL, NULL, NULL, '2025-08-12 11:22:15', '254714671498', 'unread', 0, NULL),
(182, 'f8c00efa20b371009196176adbfc026c', 218, 'Oncology Clinic', 'SILIBIA ORWA', NULL, NULL, NULL, '2025-08-12 11:41:54', '254768584676', 'unread', 0, NULL),
(183, 'bd7636df2d238359628586e1b9df3ea8', 219, 'Oncology Clinic', 'SYPROSA OLUOCH', NULL, NULL, NULL, '2025-08-12 11:43:47', '254721322320', 'unread', 0, NULL),
(184, 'a4b2d64c24206a397baf9efec8930568', 220, 'Oncology Clinic', 'EDWIN OGOT', NULL, NULL, NULL, '2025-08-12 11:47:41', '254718887435', 'unread', 0, NULL),
(185, 'c258d066b785a224b4ea514a2210731b', 221, 'Oncology Clinic', 'ephraim nandiemo', NULL, NULL, NULL, '2025-08-12 11:51:45', '254702455467', 'unread', 0, NULL),
(186, '94902aabc4362590668a49fa77fbb383', 222, 'Oncology Clinic', 'MWANAIDI OMOR ODHIAMBO', NULL, NULL, NULL, '2025-08-12 12:16:47', '254724291756', 'unread', 0, NULL),
(187, 'c9f104a04d3ae328e3c34e05d7fd636a', 223, 'Oncology Clinic', 'ZILPER OKIRO', NULL, NULL, NULL, '2025-08-12 12:19:16', '254713510957', 'unread', 0, NULL),
(188, '3ee8e4b02db58cbe58ef6f899c123341', 224, 'Oncology Clinic', 'JULUA AKONGO', NULL, NULL, NULL, '2025-08-12 12:31:53', '254712344730', 'unread', 0, NULL),
(189, '59feecb563c336691c2850aef136d7ba', 225, 'Oncology Clinic', 'JAPHETH OBONYO', NULL, NULL, NULL, '2025-08-12 12:38:24', '254722983847', 'unread', 0, NULL),
(190, 'c7660804e092952aec1ae4c813aab773', 226, 'Oncology Clinic', 'REGINAH OUMA', NULL, NULL, NULL, '2025-08-12 13:07:40', '254701522386', 'unread', 0, NULL),
(191, 'bc6e980072008d7ce7bf67a121e07acc', 227, 'Oncology Clinic', 'NAUM OWINO', NULL, NULL, NULL, '2025-08-12 13:56:39', '254712975189', 'unread', 0, NULL),
(192, '81e10ac7a634cdb2d732cc2bb651b558', 228, 'Oncology Clinic', 'ABIGAEL FAVOUR ARAKA', NULL, NULL, NULL, '2025-08-12 14:02:21', '254725116301', 'unread', 0, NULL),
(193, '274b28ad8a2e39a3521ce641cd4dda59', 229, 'Oncology Clinic', 'ELIZABETH OSODO', NULL, NULL, NULL, '2025-08-12 14:04:21', '254718345321', 'unread', 0, NULL),
(194, '361e41edf80be977431d1c651ed2e293', 230, 'Oncology Clinic', 'MAURICE ODONGO', NULL, NULL, NULL, '2025-08-12 14:16:29', '254722634864', 'unread', 0, NULL),
(195, '2b754e8a37f3571510e4557b131d3a52', 231, 'Oncology Clinic', 'EPHA ALOSA', NULL, NULL, NULL, '2025-08-12 14:25:22', '254759861066', 'unread', 0, NULL),
(196, '93603207c8ff26116377444d7ee45cc8', 232, 'Oncology Clinic', 'JENIPHER ALUOCH ADALA', NULL, NULL, NULL, '2025-08-12 14:32:23', '254722629633', 'unread', 0, NULL),
(197, '61202af220393f60e24ec9e76d399a61', 233, 'Oncology Clinic', 'SAMWEL OKADO ABONYO', NULL, NULL, NULL, '2025-08-12 15:34:15', '254734902585', 'unread', 0, NULL),
(198, '2cb13367e26e87bacb22bdfa573de176', 234, 'Oncology Clinic', 'JABBY JENIFER', NULL, NULL, NULL, '2025-08-12 15:35:55', '254713978958', 'unread', 0, NULL),
(199, '9c443b731b6213d8dd17263463245353', 235, 'Oncology Clinic', 'fredrick otieno', NULL, NULL, NULL, '2025-08-13 09:47:52', '254720174387', 'unread', 0, NULL),
(200, '584428ba47820d9f608eacd30820d400', 236, 'Oncology Clinic', 'Dorcus Awino', NULL, NULL, NULL, '2025-08-13 10:11:50', '254721857346', 'unread', 0, NULL),
(201, 'ef4eb0e918b0c756f0e28cf171889d38', 237, 'Oncology Clinic', 'ALFRED ETASI', NULL, NULL, NULL, '2025-08-13 10:41:35', '254715560737', 'unread', 0, NULL),
(202, '56154ad2fc73a81f2338c3181b64f13b', 238, 'Oncology Clinic', 'clinton odiwuor', NULL, NULL, NULL, '2025-08-13 11:00:13', '254768358183', 'unread', 0, NULL),
(203, '064d0b987d2ad1c06a21b007aefdb34a', 239, 'Oncology Clinic', 'EDWARD MAHONGA', NULL, NULL, NULL, '2025-08-13 11:04:06', '254710841971', 'unread', 0, NULL),
(204, '198a4a7279974abb4eb71dacbab4a11a', 240, 'Oncology Clinic', 'DUNCAN ALOUCH OMONDI', NULL, NULL, NULL, '2025-08-13 11:24:27', '254758471468', 'unread', 0, NULL),
(205, '1bda7229525a49139904e84ba768f23e', 241, 'Oncology Clinic', 'LILIAN ATIENO OKUOGA', NULL, NULL, NULL, '2025-08-13 11:56:49', '254713592235', 'unread', 0, NULL),
(206, '972db330be79393ed0d6c1a3a8c1f1b9', 242, 'Oncology Clinic', 'ALICE AUMA ONYANGO', NULL, NULL, NULL, '2025-08-13 12:27:54', '254769924976', 'unread', 0, NULL),
(207, 'd1ff15e0521fef1c7e89385833a2205b', 243, 'Oncology Clinic', 'OLGA AOKO OCHIENG', NULL, NULL, NULL, '2025-08-13 12:32:39', '254792494946', 'unread', 0, NULL),
(208, 'e2f2ebb5e048af7d4f276e6bdfc5856b', 244, 'Oncology Clinic', 'CHRIS BRIGHTONE', NULL, NULL, NULL, '2025-08-13 12:34:58', '254721706668', 'unread', 0, NULL),
(209, 'fb7dc0198c2c182efdc25f24666f5c5b', 245, 'Oncology Clinic', 'MARGARET ABIRA', NULL, NULL, NULL, '2025-08-13 12:36:29', '254720703680', 'unread', 0, NULL),
(210, '4c2fd4bdc7960c85bd4ca8c5dfe1888d', 246, 'Oncology Clinic', 'JAMES OTIENO', NULL, NULL, NULL, '2025-08-13 12:38:03', '254792139396', 'unread', 0, NULL),
(211, 'bda400da691d9c6ad8a975ca0290fa7a', 247, 'Oncology Clinic', 'MARGARET ACHULA', NULL, NULL, NULL, '2025-08-13 14:13:32', '254790887083', 'unread', 0, NULL),
(212, 'e4216a0391ef0925c102480f7a6d5db5', 248, 'Oncology Clinic', 'alice nyalanga chogo', NULL, NULL, NULL, '2025-08-13 14:15:38', '254711450105', 'unread', 0, NULL),
(213, '4604e2dbb0a5278a337486865b61a502', 249, 'Oncology Clinic', 'CARREN JALANGO', NULL, NULL, NULL, '2025-08-13 14:17:49', '254716873166', 'unread', 0, NULL),
(214, '2bc2c28ef1b769ef06fbb7c850d91bbd', 250, 'Oncology Clinic', 'ROSE ATIENO ADIYO', NULL, NULL, NULL, '2025-08-13 14:42:13', '254740067552', 'unread', 0, NULL),
(215, 'ef225c50a80b53d3cfcb283d4b0d7ec0', 251, 'Oncology Clinic', 'MARGARET WAHETO', NULL, NULL, NULL, '2025-08-13 14:50:50', '254722216004', 'unread', 0, NULL),
(216, '051fde91742994442d6f863ab811e0e3', 252, 'Oncology Clinic', 'CHRISTINE JEMIMA', NULL, NULL, NULL, '2025-08-13 14:53:46', '254740943440', 'unread', 0, NULL),
(217, '79e73a6f9ab482ff1721fe08cbd11ec6', 253, 'Oncology Clinic', 'GETANGE ALICE', NULL, NULL, NULL, '2025-08-13 15:05:03', '254711914469', 'unread', 0, NULL),
(218, '468860925a644530a122c3ed58c6b9a2', 254, 'Oncology Clinic', 'TAMIRA ATIENO', NULL, NULL, NULL, '2025-08-13 15:06:37', '254758382431', 'unread', 0, NULL),
(219, '7d800412a2198d8f67d26424f1e22ec0', 255, 'Oncology Clinic', 'WILFRIDA ATIENO', NULL, NULL, NULL, '2025-08-13 15:08:47', '254706675870', 'unread', 0, NULL),
(220, '0d06c763c0216c3b324649505302cefd', 256, 'Oncology Clinic', 'ROSE ODIEMBA', NULL, NULL, NULL, '2025-08-13 15:10:27', '254797632811', 'unread', 0, NULL),
(221, '52a93c7ebb09645b5866e7e3d7b60204', 257, 'Oncology Clinic', 'CAROLINE SIRIMA', NULL, NULL, NULL, '2025-08-13 15:11:56', '254700794465', 'unread', 0, NULL),
(222, '41d0e88b498d11cdde0b8419f05008d2', 258, 'Oncology Clinic', 'PRISCA ADHIAMBO', NULL, NULL, NULL, '2025-08-13 15:14:43', '254710373033', 'unread', 0, NULL),
(223, '83db962f52cb2ff252d635e198216aaf', 259, 'Oncology Clinic', 'MONICA AKEYO', NULL, NULL, NULL, '2025-08-13 15:15:57', '254716849712', 'unread', 0, NULL),
(224, '3bcdf13c0bd49a5d1e35793df3ea7813', 260, 'Oncology Clinic', 'MARY ATIENO', NULL, NULL, NULL, '2025-08-13 15:17:27', '254716346137', 'unread', 0, NULL),
(225, '990673152b45cb3d50279043b3273d05', 261, 'Oncology Clinic', 'JOSEPH OWAKA', NULL, NULL, NULL, '2025-08-13 15:22:00', '254721893179', 'unread', 0, NULL),
(226, '67ea5d4a0e742aa6063a11bfb0d03ff5', 262, 'Oncology Clinic', 'MILKA AUMA', NULL, NULL, NULL, '2025-08-13 15:23:28', '254710305380', 'unread', 0, NULL),
(227, '18533fa3c7c78b781c06eadb761e23c3', 263, 'Oncology Clinic', 'SIMON OKOTH', NULL, NULL, NULL, '2025-08-13 15:31:21', '254729440477', 'unread', 0, NULL),
(228, 'e46ee67016536594202fb614b75e62d1', 264, 'Oncology Clinic', 'CHRISTINE AWUOR', NULL, NULL, NULL, '2025-08-13 15:33:35', '254111328673', 'unread', 0, NULL),
(229, 'aacc7d0d9ac4e3c9626be3117315baa2', 265, 'Oncology Clinic', 'MARY ADHIAMBO OKOTH', NULL, NULL, NULL, '2025-08-13 15:39:56', '254717759835', 'unread', 0, NULL),
(230, '9c3929e0ebcfe82d7c1c77588b28b98c', 266, 'Oncology Clinic', 'KELLAN MINYARI', NULL, NULL, NULL, '2025-08-13 15:42:05', '254715866328', 'unread', 0, NULL),
(231, 'e7cc3528defa474722ee075d22e3f4b4', 267, 'Oncology Clinic', 'AGNETA NYUNJA', NULL, NULL, NULL, '2025-08-13 15:47:20', '254740477900', 'unread', 0, NULL),
(232, '80c96326a6c05908901fbf60e612f275', 268, 'Oncology Clinic', 'JOSEPH MAKUHA ALINYO', NULL, NULL, NULL, '2025-08-13 15:51:49', '254743699481', 'unread', 0, NULL),
(233, '85625b947a63ee4679278d44d7714e0d', 269, 'Oncology Clinic', 'GLADYS NGINA', NULL, NULL, NULL, '2025-08-13 16:00:49', '254729742306', 'unread', 0, NULL),
(234, '9b56d718c5e66b9660a107399c7c4835', 270, 'Oncology Clinic', 'GRACE LUMUMBA', NULL, NULL, NULL, '2025-08-13 16:03:24', '254799251010', 'unread', 0, NULL),
(235, 'edd21892946133d931f66be428398a82', 271, 'Oncology Clinic', 'GLADYS NGINA', NULL, NULL, NULL, '2025-08-13 16:07:30', '254729742306', 'unread', 0, NULL),
(236, 'd1ec2d94edb7db7e38666f99eb1dcddc', 272, 'Oncology Clinic', 'JOSEPH OWAKA', NULL, NULL, NULL, '2025-08-13 16:24:50', '254721893179', 'unread', 0, NULL),
(237, '79428cc8745b7647178d2eef460b2d43', 273, 'Oncology Clinic', 'susan adhiambo', NULL, NULL, NULL, '2025-08-13 16:40:39', '254706990536', 'unread', 0, NULL),
(238, '812cbc0b0e3accb37afcd2d4267d466a', 274, 'Oncology Clinic', 'JOYCE NAFULA NATO', NULL, NULL, NULL, '2025-08-13 17:19:09', '254705491699', 'unread', 0, NULL),
(239, 'c80c600ec48a143e7ba5fe997aae1295', 275, 'Oncology Clinic', 'CHARLES OKOLO', NULL, NULL, NULL, '2025-08-14 09:21:14', '254710897727', 'unread', 0, NULL),
(240, '1eedbb54c6d249fc05782e4fd9952f3d', 276, 'Oncology Clinic', 'MILCAH A OCHERE', NULL, NULL, NULL, '2025-08-14 10:26:36', '254718735572', 'unread', 0, NULL),
(241, '5458a528093dfed498297154df5be830', 277, 'Oncology Clinic', 'WALTER ADERO OKONGO', NULL, NULL, NULL, '2025-08-14 11:48:30', '254720661075', 'unread', 0, NULL),
(242, '3f7362805864f4d3e2f5b6d82925d0a0', 278, 'Oncology Clinic', 'SILIBIA ORWA', NULL, NULL, NULL, '2025-08-14 12:21:07', '254710278290', 'unread', 0, NULL),
(243, 'c969e564379730581d60709fe6907cfd', 279, 'Oncology Clinic', 'SAMSON OTIENO', NULL, NULL, NULL, '2025-08-14 12:25:47', '254768390555', 'unread', 0, NULL),
(244, '0d542bc0f976ed32482908307927cf86', 280, 'Oncology Clinic', 'DORCUS OWITI', NULL, NULL, NULL, '2025-08-14 12:46:43', '254759744140', 'unread', 0, NULL),
(245, '0ebffedc05a85a61aaa8fac8132b813d', 281, 'Oncology Clinic', 'JANE WASANG OGANGA', NULL, NULL, NULL, '2025-08-14 13:05:40', '254746507827', 'unread', 0, NULL),
(246, '564a952f45d3a0e46217e8fc0f58724b', 282, 'Oncology Clinic', 'MARY ATIENO', NULL, NULL, NULL, '2025-08-14 13:25:14', '254710360653', 'unread', 0, NULL),
(247, 'eb243e9e8747b1dfd20de5b3d50fb7dc', 283, 'Oncology Clinic', 'MARY ANYANGO', NULL, NULL, NULL, '2025-08-14 13:36:03', '254707971354', 'unread', 0, NULL),
(248, '01a7a18d4737c8a6d91a41cd80943ec1', 284, 'Oncology Clinic', 'MILLICENT ABISAGI', NULL, NULL, NULL, '2025-08-14 13:39:03', '254113187822', 'unread', 0, NULL),
(249, '1bb861f6bc28ba823a2ca816ee43d6a3', 285, 'Oncology Clinic', 'MILKA ATIENO', NULL, NULL, NULL, '2025-08-14 13:42:04', '254724340656', 'unread', 0, NULL),
(250, 'd3348b5010c620f000b11a0c36e9cf5d', 286, 'Oncology Clinic', 'lydia luta', NULL, NULL, NULL, '2025-08-14 13:43:27', '254727810822', 'unread', 0, NULL),
(251, '0f0f06caf5dc5d6f98543c8046b873ce', 287, 'Oncology Clinic', 'ZILPER OKIRO', NULL, NULL, NULL, '2025-08-14 14:01:10', '254713510957', 'unread', 0, NULL),
(252, '665d60091546c31bc56e9c2385b4112a', 288, 'Oncology Clinic', 'TERESA OGUTU', NULL, NULL, NULL, '2025-08-14 14:08:27', '254727110356', 'unread', 0, NULL),
(253, '44d3ce1906bf96eddc185b455046a6fd', 289, 'Oncology Clinic', 'ROSLIDA OUMA', NULL, NULL, NULL, '2025-08-14 14:34:18', '254743372084', 'unread', 0, NULL),
(254, 'ab232d545f94af3e0e383be4630c87d9', 290, 'Oncology Clinic', 'ANNA AKINYI AMUNA', NULL, NULL, NULL, '2025-08-14 14:40:52', '254717022271', 'unread', 0, NULL),
(255, '2ebbf850db2674c61ef021db4178e0b9', 291, 'Oncology Clinic', 'JOSEPH ODONGO', NULL, NULL, NULL, '2025-08-14 15:48:40', '254705373783', 'unread', 0, NULL),
(256, 'aa5dff35ed633fcfdee3190dc0406754', 292, 'Oncology Clinic', 'SARAH ACHIENG OUMA', NULL, NULL, NULL, '2025-08-14 16:39:35', '254743916641', 'unread', 0, NULL),
(257, '0d51d4d830ae8968bd9daced99632737', 293, 'Oncology Clinic', 'JUDITH OUMA', NULL, NULL, NULL, '2025-08-14 16:40:59', '254715202116', 'unread', 0, NULL),
(258, '797a3f49c080dcfccf3f001b3d9e2ba4', 294, 'Oncology Clinic', 'MIRIAM ADHIAMBO', NULL, NULL, NULL, '2025-08-14 16:42:50', '254717325224', 'unread', 0, NULL),
(259, 'f1d3e055a6b85db8e50019b9a726f77c', 295, 'Oncology Clinic', 'GEORGE WARINDA', NULL, NULL, NULL, '2025-08-15 08:11:18', '254723909368', 'unread', 0, NULL),
(260, 'd14605f6e71010a02fe488378fe3e908', 296, 'Oncology Clinic', 'merab maureen', NULL, NULL, NULL, '2025-08-15 09:06:13', '254700721488', 'unread', 0, NULL),
(261, 'b57e3a035d30f8ab0c78d1a10c9c5bfa', 297, 'Oncology Clinic', 'ELIJAH OCHIENG', NULL, NULL, NULL, '2025-08-15 09:16:21', '254798855253', 'unread', 0, NULL),
(262, '9c24ad67c670899a39f053248438ef2e', 298, 'Oncology Clinic', 'JOHN MATENGO', NULL, NULL, NULL, '2025-08-15 10:34:34', '254700224241', 'unread', 0, NULL),
(263, '14d79b6148954d066bc74eb3d1415298', 299, 'Oncology Clinic', 'stephen eboko okutoyi', NULL, NULL, NULL, '2025-08-15 11:10:53', '254721568793', 'unread', 0, NULL),
(264, 'd884114936d9f6e040bb4e4329df1250', 300, 'Oncology Clinic', 'ROBERT MBAI', NULL, NULL, NULL, '2025-08-15 14:28:33', '254727368088', 'unread', 0, NULL),
(265, '8afcf874fa255bcac158d6ab48dfd744', 301, 'Oncology Clinic', 'JOYCE NAFULA NATO', NULL, NULL, NULL, '2025-08-15 15:00:24', '254705491699', 'unread', 0, NULL),
(266, 'acc7031baa7fc5d93490b9ee8a524053', 302, 'Oncology Clinic', '085343/25', NULL, NULL, NULL, '2025-08-15 15:06:15', '254794681493', 'unread', 0, NULL),
(267, '010f9a5158a05eb21efd59d1b7fd034c', 303, 'Oncology Clinic', 'CHRISTINE AWUOR ACHIENG', NULL, NULL, NULL, '2025-08-18 09:59:35', '254745882604', 'unread', 0, NULL),
(268, '2aae8e3439f1eb70fada821b0cff832f', 304, 'Oncology Clinic', 'GEORGE ALOKA OCHIENG', NULL, NULL, NULL, '2025-08-18 10:40:24', '254700669575', 'unread', 0, NULL),
(269, '184bb1aec89e5a7b8b913e3daf664649', 305, 'Oncology Clinic', 'MAURICE ODONGO', NULL, NULL, NULL, '2025-08-18 10:48:56', '254723719626', 'unread', 0, NULL),
(270, '6313a56e2b0b78d2de94f664636a21f0', 306, 'Oncology Clinic', 'MILKA  OKOTH ACHIENG', NULL, NULL, NULL, '2025-08-18 10:52:59', '254729285667', 'unread', 0, NULL),
(271, 'b24c783744f931490277722ad9cd2594', 307, 'Oncology Clinic', 'ANN ACHIENG', NULL, NULL, NULL, '2025-08-18 10:58:12', '254723938257', 'unread', 0, NULL),
(272, 'f2910552ebdaaff95115e86a04bbc17e', 308, 'Oncology Clinic', 'ALICE ATIENO', NULL, NULL, NULL, '2025-08-18 11:05:19', '254728493648', 'unread', 0, NULL),
(273, '619a5dce927e53eecc3734bbe5423177', 309, 'Oncology Clinic', 'MARK OBUYA', NULL, NULL, NULL, '2025-08-18 11:29:38', '254723863645', 'unread', 0, NULL),
(274, 'af27b8b70f01deb8bd4381711bd3f259', 310, 'Oncology Clinic', 'MAEGRET AKELO', NULL, NULL, NULL, '2025-08-18 12:01:10', '25472179477', 'unread', 0, NULL),
(275, 'dc57cb8c3880c7cf2b38b73592149902', 311, 'Oncology Clinic', 'LILIAN ATIENO', NULL, NULL, NULL, '2025-08-18 12:39:58', '254726899489', 'unread', 0, NULL),
(276, '207259af4fe892b3bf41b31e28aa50e1', 312, 'Oncology Clinic', 'SILVIA AJWANG', NULL, NULL, NULL, '2025-08-18 12:46:55', '254729737860', 'unread', 0, NULL),
(277, '6cba0886b9ca43ef1bfee54cc874c4ce', 313, 'Oncology Clinic', 'WILKISTA OKONGO', NULL, NULL, NULL, '2025-08-18 12:55:00', '254792801570', 'unread', 0, NULL),
(278, '1a892486ab6ca4fd9da34e427cd6ab8f', 314, 'Oncology Clinic', 'JOSEPH ODONGO', NULL, NULL, NULL, '2025-08-18 13:40:49', '254705373783', 'unread', 0, NULL),
(279, '5aa7f2709ebbdf5ebd8bf3e065bd29ec', 315, 'Oncology Clinic', 'rosemary anyango', NULL, NULL, NULL, '2025-08-18 14:47:25', '254773805936', 'unread', 0, NULL),
(280, '86baadc49150d86326e13d6a4361bdc3', 316, 'Oncology Clinic', 'WALTWE OMBOGO', NULL, NULL, NULL, '2025-08-18 15:06:12', '254746582397', 'unread', 0, NULL),
(281, 'c389b1df3119a930c201e4ef68134499', 317, 'Oncology Clinic', 'ROSLIDA OUMA', NULL, NULL, NULL, '2025-08-18 15:27:12', '254743372084', 'unread', 0, NULL),
(282, '5c0cb775d59efeac3920cf745af3b7f8', 318, 'Oncology Clinic', 'CAROLINE ADHIAMBO', NULL, NULL, NULL, '2025-08-18 15:31:56', '254715295877', 'unread', 0, NULL),
(283, 'ed70047a4c94b09e0b9f4ad30a4b0317', 319, 'Oncology Clinic', 'JAMES OWINO', NULL, NULL, NULL, '2025-08-18 15:43:41', '254727129918', 'unread', 0, NULL),
(284, '4bb9a24824080b843854ce48a94db78e', 320, 'Oncology Clinic', 'MARGARET ABIRA', NULL, NULL, NULL, '2025-08-18 15:46:31', '254720703680', 'unread', 0, NULL),
(285, '30f0d0653fd12950baea2a0c6bf9b252', 321, 'Oncology Clinic', 'merab maureen', NULL, NULL, NULL, '2025-08-18 15:47:33', '254700721488', 'unread', 0, NULL),
(286, '4d63e66171e75c805f2fb6d354c89def', 322, 'Oncology Clinic', 'MARGARET ABIRA', NULL, NULL, NULL, '2025-08-18 15:49:23', '254720703680', 'unread', 0, NULL),
(287, '2a42ab5fe77dfaabb55f19a74709c80e', 323, 'Oncology Clinic', 'DUNCAN ALOUCH OMONDI', NULL, NULL, NULL, '2025-08-18 15:54:18', '254758471468', 'unread', 0, NULL),
(288, '89d54b97e165b663debf838ebe320839', 324, 'Oncology Clinic', 'BENARD WERE', NULL, NULL, NULL, '2025-08-18 17:26:23', '254727740574', 'unread', 0, NULL),
(289, '1279b7b4c566e2196d660c18aa52b681', 325, 'Oncology Clinic', 'TABITHA AUMA', NULL, NULL, NULL, '2025-08-19 10:05:07', '254729569266', 'unread', 0, NULL),
(290, '2cc04c7510b1063769522a5462f6ddd1', 326, 'Oncology Clinic', 'SHADRACK OUMA', NULL, NULL, NULL, '2025-08-19 10:24:01', '254718591681', 'unread', 0, NULL),
(291, '5e59a5edb86d801558054ba5a1716c46', 327, 'Oncology Clinic', 'GEORGE CHIANDO', NULL, NULL, NULL, '2025-08-19 10:41:27', '254728306483', 'unread', 0, NULL),
(292, 'aad6d44796237d7f9d5ef63223558c61', 328, 'Oncology Clinic', 'EUNICE AUMA', NULL, NULL, NULL, '2025-08-19 10:43:28', '254728952108', 'unread', 0, NULL),
(293, '0491f1b1e1425585f665655bb250ae71', 329, 'Oncology Clinic', 'BETTY MHONJA', NULL, NULL, NULL, '2025-08-19 10:52:13', '254714671498', 'unread', 0, NULL),
(294, '2d9fc222fae880a7ecc5b2ee49aa7fce', 330, 'Oncology Clinic', 'ROSE  AKINYI OTIENO', NULL, NULL, NULL, '2025-08-19 10:56:33', '254725179585', 'unread', 0, NULL),
(295, 'ace0644e7ee4ad1d9cf8debdc790aefd', 331, 'Oncology Clinic', 'BEATRICE AWUOR', NULL, NULL, NULL, '2025-08-19 11:04:51', '25479978822', 'unread', 0, NULL),
(296, 'e7113dbf9797605ec1cd580f85f518a3', 332, 'Oncology Clinic', 'CHARLES ODHIAMBO', NULL, NULL, NULL, '2025-08-19 11:09:58', '254759787890', 'unread', 0, NULL),
(297, '1a1285f7a6b7ecd5515c081feb6c8af6', 333, 'Oncology Clinic', 'FEBE MMOVE ANDIVA', NULL, NULL, NULL, '2025-08-19 11:38:55', '254727941036', 'unread', 0, NULL),
(298, 'b4fa8a24f81673013e7c97448657a4c5', 334, 'Oncology Clinic', 'SYPROSA MUNGU', NULL, NULL, NULL, '2025-08-19 11:46:06', '254714167944', 'unread', 0, NULL),
(299, '453c6eec510dc3b8f8939108b775f7b3', 335, 'Oncology Clinic', 'WILLIAMSON ODOYO', NULL, NULL, NULL, '2025-08-19 12:33:17', '254720850119', 'unread', 0, NULL),
(300, 'f14810eb023fb562b946d04f8424de51', 336, 'Oncology Clinic', 'EDDAH AUMA OKINYO', NULL, NULL, NULL, '2025-08-19 12:41:36', '254746267480', 'unread', 0, NULL),
(301, 'b8617257433474cf5dc0be7e5fd940b7', 337, 'Oncology Clinic', 'LENICE ACHIENG', NULL, NULL, NULL, '2025-08-19 13:01:59', '254703857920', 'unread', 0, NULL),
(302, '5e870f83acaa50859886f922ba935b4e', 338, 'Oncology Clinic', 'JENIPHER ACHIENG OGOLLA', NULL, NULL, NULL, '2025-08-19 13:25:29', '25472985861', 'unread', 0, NULL),
(303, '27de075f619750266b7e08cde8e9201b', 339, 'Oncology Clinic', 'caleb ouma', NULL, NULL, NULL, '2025-08-19 13:28:19', '254723891608', 'unread', 0, NULL),
(304, '75d5c9d21d233a4bded0493c858c89f0', 340, 'Oncology Clinic', 'JOHNJ OMULLO PIEMO', NULL, NULL, NULL, '2025-08-19 13:41:01', '254725860687', 'unread', 0, NULL),
(305, '08e98f72d92a93154d0e4bd9280c297f', 341, 'Oncology Clinic', 'PENINA ABONYO', NULL, NULL, NULL, '2025-08-19 13:44:30', '254723983742', 'unread', 0, NULL),
(306, 'c748dfef362d38f998b031aff8335ade', 342, 'Oncology Clinic', 'BENARD OBONYO OJIN', NULL, NULL, NULL, '2025-08-19 14:01:55', '254745839858', 'unread', 0, NULL),
(307, '7671643fd087b08f89e36b63dee81682', 343, 'Oncology Clinic', 'MARY ATIENO', NULL, NULL, NULL, '2025-08-19 15:22:41', '254711688610', 'unread', 0, NULL),
(308, '30a7facfd2f49bed8b6e1bff2559566c', 344, 'Oncology Clinic', 'caren atieno', NULL, NULL, NULL, '2025-08-19 15:56:54', '254720426983', 'unread', 0, NULL),
(309, 'ddba14bbd116dc2a7dcad73701d0f4dc', 345, 'Oncology Clinic', 'ALAN ODHIAMBO', NULL, NULL, NULL, '2025-08-19 16:44:54', '254729788110', 'unread', 0, NULL),
(310, 'eb8d99f4ea50f59f30e4aae22e50e581', 346, 'Oncology Clinic', 'NANCY ATIENO OUMA', NULL, NULL, NULL, '2025-08-20 10:01:55', '254701909692', 'unread', 0, NULL),
(311, '138db577d1becb0f5b366b74d79894b8', 347, 'Oncology Clinic', 'EUNICE ADHIAMBO OCHIENG', NULL, NULL, NULL, '2025-08-20 10:14:00', '254720640620', 'unread', 0, NULL),
(312, '8996d54b38521c938da9c30c146e4893', 348, 'Oncology Clinic', 'JOSIAH OKUMU', NULL, NULL, NULL, '2025-08-20 10:15:35', '254700579208', 'unread', 0, NULL),
(313, '7e269885d109e763702a9de09fca84ec', 349, 'Oncology Clinic', 'RUBEN OCHORO', NULL, NULL, NULL, '2025-08-20 10:43:15', '254714901202', 'unread', 0, NULL),
(314, '00a333cf4bbad8baf5d14d539007109e', 354, 'Oncology Clinic', 'APOLLO GEORGE ONYANGO', NULL, NULL, NULL, '2025-08-20 10:50:49', '254728636596', 'unread', 0, NULL),
(315, '67e798def6c267f0dc3f86ab2ea1e20d', 355, 'Oncology Clinic', 'FRANCIS AMBWA', NULL, NULL, NULL, '2025-08-20 11:00:43', '254713736129', 'unread', 0, NULL),
(316, '22c35ab14896c8dc9270d4ab02a388e1', 356, 'Oncology Clinic', 'SYPROSA OLUOCH', NULL, NULL, NULL, '2025-08-20 12:12:25', '254721322320', 'unread', 0, NULL),
(317, 'e39bcd5a56088f0294b3ad7c3bc90f5f', 357, 'Oncology Clinic', 'MESHACK OGADI', NULL, NULL, NULL, '2025-08-20 12:20:04', '254722475782', 'unread', 0, NULL),
(318, 'c2b44820463c483b706d78ac6d6e7737', 358, 'Oncology Clinic', 'susan adhiambo', NULL, NULL, NULL, '2025-08-20 12:27:42', '254706990536', 'unread', 0, NULL),
(319, 'c1364a9380b11e130f5293d2889814e6', 359, 'Oncology Clinic', 'PAMELA ATIENO', NULL, NULL, NULL, '2025-08-20 13:47:51', '254707189474', 'unread', 0, NULL),
(320, '6a9e62577b268b090a8f9e6b87ef86b0', 360, 'Oncology Clinic', 'SALINA ATIENO MICHIRA', NULL, NULL, NULL, '2025-08-20 13:53:22', '254706421952', 'unread', 0, NULL),
(321, '3de38d4a5b1d56f30d089d57a533b3db', 361, 'Oncology Clinic', 'MARY ANYANGO', NULL, NULL, NULL, '2025-08-20 13:55:05', '254707971354', 'unread', 0, NULL),
(322, '4f646ed32fae017c6b17206419bc77a4', 362, 'Oncology Clinic', 'DORCAS OWITI', NULL, NULL, NULL, '2025-08-20 14:36:57', '254759744140', 'unread', 0, NULL),
(323, '8ed2bb52172411fb3565a8d8e38ed317', 363, 'Oncology Clinic', 'DAVID OLAKHI', NULL, NULL, NULL, '2025-08-20 14:38:48', '254717335536', 'unread', 0, NULL),
(324, '80179a2badf94ae7c24263733e32018b', 364, 'Oncology Clinic', 'JAMES OTIENO', NULL, NULL, NULL, '2025-08-20 14:59:22', '254792139396', 'unread', 0, NULL),
(325, '3f61a77078c7b3dd040f05dfdf882e6f', 365, 'Oncology Clinic', 'DIVONNE OWUOR', NULL, NULL, NULL, '2025-08-20 15:16:06', '254705978024', 'unread', 0, NULL),
(326, 'd2ffbcd094200e75a76bfa77153e4ffc', 366, 'Oncology Clinic', 'EUNICE AWINO WAKANGA', NULL, NULL, NULL, '2025-08-20 15:26:16', '254719627124', 'unread', 0, NULL),
(327, '0a9594b2d863747da5a76e2d1a9db126', 367, 'Oncology Clinic', 'MARY WERE', NULL, NULL, NULL, '2025-08-20 15:28:47', '254727990349', 'unread', 0, NULL),
(328, '4bc794f608d7f1ee8ac959d60edeff15', 368, 'Oncology Clinic', 'TAMIRA ATIENO', NULL, NULL, NULL, '2025-08-20 15:47:00', '254758382431', 'unread', 0, NULL),
(329, '0fb306a5c825eda14542d9f8800417d0', 369, 'Oncology Clinic', 'STELLA OKUMU', NULL, NULL, NULL, '2025-08-20 15:48:55', '254715468856', 'unread', 0, NULL),
(330, '5dd21395982b3c2a497b29f6f528bbf1', 370, 'Oncology Clinic', 'EDGAR OWINO', NULL, NULL, NULL, '2025-08-21 08:55:41', '254717171515', 'unread', 0, NULL),
(331, 'ed40e86ba5ac8a07f7b875afdf8e795d', 371, 'Oncology Clinic', 'ZARY AKINYI ODHIAMBO', NULL, NULL, NULL, '2025-08-21 09:46:18', '254701843103', 'unread', 0, NULL),
(332, '9cfd8815c88d22c22bfc007cad900d3c', 372, 'Oncology Clinic', 'elizabeth achieng', NULL, NULL, NULL, '2025-08-21 10:42:38', '254768160258', 'unread', 0, NULL),
(333, '06264ef778f8974a5d0fc4d43c68e1a3', 373, 'Oncology Clinic', 'james onunga', NULL, NULL, NULL, '2025-08-21 11:37:17', '254701985325', 'unread', 0, NULL),
(334, '02d5e4e6c99bbacab01bb4d7b3cc9e1c', 374, 'Oncology Clinic', 'JULIUS OBONYO', NULL, NULL, NULL, '2025-08-21 11:38:22', '254791185119', 'unread', 0, NULL),
(335, '00e11e5086cbe3eeb0c58c7075cf3ce6', 375, 'Oncology Clinic', 'JULIUS OBONYO', NULL, NULL, NULL, '2025-08-21 11:41:20', '254791185119', 'unread', 0, NULL),
(336, 'd810b59c9fc0d4262b02a934055a44fa', 376, 'Oncology Clinic', 'Nancy Atieno', NULL, NULL, NULL, '2025-08-21 11:41:54', '254712849277', 'unread', 0, NULL),
(337, 'c3d23ecf3eb13401594afb61adc4056a', 377, 'Oncology Clinic', 'RAPHAEL ODOYO', NULL, NULL, NULL, '2025-08-21 12:40:01', '254117241026', 'unread', 0, NULL),
(338, 'a82171277d1b59f58fef72b92dde0e06', 378, 'Oncology Clinic', 'NANCY MUHINDI', NULL, NULL, NULL, '2025-08-21 12:46:34', '254792939852', 'unread', 0, NULL),
(339, 'f2364032b65c54f09bddba5712e520d6', 379, 'Oncology Clinic', 'MARY OKONGO', NULL, NULL, NULL, '2025-08-21 12:47:34', '254769357935', 'unread', 0, NULL),
(340, 'cad64596ac21bfbfbb9fc559183db369', 380, 'Oncology Clinic', 'CHRISTINE ANDEKU', NULL, NULL, NULL, '2025-08-21 12:52:33', '25411327125', 'unread', 0, NULL),
(341, 'afa8dc7d3b60f4cadae91cd7241e5ff1', 381, 'Oncology Clinic', 'LILIAN ANYANGO', NULL, NULL, NULL, '2025-08-21 13:36:42', '254768707698', 'unread', 0, NULL),
(342, 'be7faec13bdce793c189868753df1772', 382, 'Oncology Clinic', 'FIBI ATIENO', NULL, NULL, NULL, '2025-08-21 13:50:51', '254724367448', 'unread', 0, NULL),
(343, '970f0c1c2b4f909860d22c8b59b26ccf', 383, 'Oncology Clinic', 'ROSELINE ONYANGO', NULL, NULL, NULL, '2025-08-21 14:14:07', '254721294464', 'unread', 0, NULL),
(344, 'a3a23b2bcdb8c5dc1ac4129f4e73fa49', 384, 'Oncology Clinic', 'JACKTON OYANGE', NULL, NULL, NULL, '2025-08-21 14:16:30', '254795981900', 'unread', 0, NULL),
(345, '3e6c7da63a6e1d9775e2536b493d82b6', 385, 'Oncology Clinic', 'JAMES ASIENWA', NULL, NULL, NULL, '2025-08-21 15:42:44', '254722446610', 'unread', 0, NULL),
(346, 'db47d45a80fff63f28167d749288e592', 386, 'Oncology Clinic', 'REGINAH OUMA', NULL, NULL, NULL, '2025-08-21 15:51:39', '254701522386', 'unread', 0, NULL),
(347, '664e540d44ce77566587e2e4dca892ad', 387, 'Oncology Clinic', 'FRANCISCA ADHIAMBO', NULL, NULL, NULL, '2025-08-21 15:53:29', '254703403594', 'unread', 0, NULL),
(348, '7554d8e1cf85011bf0e0e43226e57098', 388, 'Oncology Clinic', 'JOSHUA ARUM', NULL, NULL, NULL, '2025-08-21 15:58:16', '254791712025', 'unread', 0, NULL),
(349, '5ac6a8875f4d193190b0ec9539d91cd3', 389, 'Oncology Clinic', 'WASHINGTON AWITI', NULL, NULL, NULL, '2025-08-21 16:00:05', '254717046450', 'unread', 0, NULL),
(350, '451ee39caacf271bd5829a89406b8906', 390, 'Oncology Clinic', 'KELLAN MINYARI', NULL, NULL, NULL, '2025-08-21 16:01:49', '254715866328', 'unread', 0, NULL);
INSERT INTO `patient_feedback` (`id`, `token`, `booking_id`, `clinic_name`, `patient_name`, `rating`, `comment`, `submitted_at`, `created_at`, `phone_number`, `status`, `is_read`, `image_path`) VALUES
(351, '3800464ec88ea7acbb80875b71e4f6e2', 391, 'Oncology Clinic', 'TERESA OGUTU', NULL, NULL, NULL, '2025-08-21 16:03:43', '254727110356', 'unread', 0, NULL),
(352, '17e9f9e0f9e37c1f8b84fd9fa26dc549', 392, 'Oncology Clinic', 'MARASHANA RAYAH', NULL, NULL, NULL, '2025-08-21 16:04:54', '254742483627', 'unread', 0, NULL),
(353, '57b76ada06633101474ac6ba77b96aff', 393, 'Oncology Clinic', 'STACY OKUMU', NULL, NULL, NULL, '2025-08-21 16:08:22', '254791024434', 'unread', 0, NULL),
(354, '864672f574f5b3bc0aeefac73de0b3d2', 394, 'Oncology Clinic', 'MARASHANA RAYAH', NULL, NULL, NULL, '2025-08-21 16:10:31', '254742483627', 'unread', 0, NULL),
(355, 'ef40a24213dbbbaa5fd8b49e487be5bb', 395, 'Oncology Clinic', 'EMILY ATIENO MAGARE', NULL, NULL, NULL, '2025-08-21 16:23:28', '254798553868', 'unread', 0, NULL),
(356, 'd000c3140b8340aee97d181bdb79a358', 396, 'Oncology Clinic', 'SARAH ACHIENG', NULL, NULL, NULL, '2025-08-21 16:44:53', '254716931823', 'unread', 0, NULL),
(357, '3d67c48e760026b7f15564bca2e3a4f4', 397, 'Oncology Clinic', 'TIMOTHY KAYI', NULL, NULL, NULL, '2025-08-22 07:47:12', '254701781355', 'unread', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `patient_reports`
--

CREATE TABLE `patient_reports` (
  `id` int(11) NOT NULL,
  `client_name` varchar(255) DEFAULT NULL,
  `acc_type` varchar(100) DEFAULT NULL,
  `report_date` date DEFAULT NULL,
  `adults` int(11) DEFAULT NULL,
  `children` int(11) DEFAULT NULL,
  `mothers` int(11) DEFAULT NULL,
  `babies` int(11) DEFAULT NULL,
  `total` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `patient_reports`
--

INSERT INTO `patient_reports` (`id`, `client_name`, `acc_type`, `report_date`, `adults`, `children`, `mothers`, `babies`, `total`, `created_at`) VALUES
(1, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-16', 12, 22, 23, 33, 90, '2025-06-16 13:55:51'),
(2, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-16', 9, 78, 89, 89, 265, '2025-06-16 14:09:34'),
(5, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-17', 66, 8, 6, 9, 89, '2025-06-17 18:46:34'),
(6, 'Isaac Okumu', 'Jootrh-Nurse ', '2025-06-21', 3, 3, 4, 45, 55, '2025-06-21 09:56:35'),
(7, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-25', NULL, NULL, NULL, NULL, NULL, '2025-06-25 17:40:26'),
(8, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-26', 23, 3, 4, 4, 34, '2025-06-26 05:00:11'),
(9, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-26', NULL, NULL, NULL, NULL, NULL, '2025-06-26 05:33:06'),
(10, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 3, 4, 54, 4, 65, '2025-06-30 05:39:16'),
(11, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 3, 4, 4, 5, 16, '2025-06-30 05:41:41'),
(12, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 3, 4, 4, 5, 0, '2025-06-30 05:42:54'),
(13, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 5, 5, 67, 8, 85, '2025-06-30 05:50:49'),
(14, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', NULL, NULL, NULL, NULL, NULL, '2025-06-30 07:23:05'),
(15, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', NULL, NULL, NULL, NULL, NULL, '2025-06-30 07:33:40'),
(16, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', NULL, NULL, NULL, NULL, NULL, '2025-06-30 07:57:13'),
(17, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', NULL, NULL, NULL, NULL, NULL, '2025-06-30 07:58:44'),
(18, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', NULL, NULL, NULL, NULL, NULL, '2025-06-30 07:58:56'),
(19, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 5, 5, 5, 5, 20, '2025-06-30 10:06:44'),
(20, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 5, 5, 5, 5, 20, '2025-06-30 10:07:18'),
(21, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 5, 5, 5, 1, 16, '2025-06-30 10:10:05'),
(22, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 5, 5, 5, 9, 24, '2025-06-30 10:12:49'),
(23, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 3, 4, 5, 6, 18, '2025-06-30 10:16:08'),
(24, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 23, 45, 67, 44, 179, '2025-06-30 10:18:23'),
(25, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 3, 3, 3, 3, 12, '2025-06-30 11:11:41'),
(26, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 3, 5, 5, 7, 20, '2025-06-30 11:29:22'),
(27, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 88, 55, 88, 36, 267, '2025-06-30 11:33:20'),
(28, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 5, 7, 6, 8, 26, '2025-06-30 13:32:26'),
(29, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-07-01', 45, 5, 5, 5, 60, '2025-07-01 10:35:21'),
(30, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-07-01', 6, 6, 6, 8, 26, '2025-07-01 11:42:05'),
(31, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-07-02', NULL, NULL, NULL, NULL, NULL, '2025-07-02 08:07:11'),
(32, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-07-02', NULL, NULL, NULL, NULL, NULL, '2025-07-02 09:32:56'),
(33, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-07-02', NULL, NULL, NULL, NULL, NULL, '2025-07-02 10:04:52'),
(34, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-07-02', NULL, NULL, NULL, NULL, NULL, '2025-07-02 10:09:57'),
(35, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-07-05', 22, 22, 55, 11, 110, '2025-07-05 09:59:37'),
(36, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-07-06', 5, 8, 8, 4, 25, '2025-07-06 15:35:17'),
(37, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-07-13', 55, 5, 8, 8, 76, '2025-07-13 12:07:22'),
(38, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-07-15', NULL, NULL, NULL, NULL, NULL, '2025-07-15 05:17:04');

-- --------------------------------------------------------

--
-- Table structure for table `privileges`
--

CREATE TABLE `privileges` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `code` varchar(100) NOT NULL,
  `parent_code` varchar(100) DEFAULT NULL,
  `is_menu` tinyint(1) DEFAULT 0,
  `menu_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `privileges`
--

INSERT INTO `privileges` (`id`, `name`, `code`, `parent_code`, `is_menu`, `menu_order`) VALUES
(1, 'Dashboard', 'pages_dashboard.php', NULL, 0, 1),
(2, 'Account', 'pages_account.php', NULL, 0, 2),
(3, 'Administration', 'admin_group', NULL, 1, 3),
(4, 'Add Staff', 'pages_add_client.php', 'admin_group', 0, 1),
(5, 'Manage Staff', 'pages_manage_clients.php', 'admin_group', 0, 2),
(6, 'Accounts', 'accounts_group', NULL, 1, 4),
(7, 'Add Acc Type', 'pages_add_acc_type.php', 'accounts_group', 0, 1),
(8, 'Manage Acc Types', 'pages_manage_accs.php', 'accounts_group', 0, 2),
(9, 'Open Acc', 'pages_open_acc.php', 'accounts_group', 0, 3),
(10, 'Manage Acc Openings', 'pages_manage_acc_openings.php', 'accounts_group', 0, 4),
(13, 'Patient Type Report', 'pages_financial_reporting_deposits.php', 'covering_reports', 0, 1),
(14, 'Adm & Ref', 'pages_financial_reporting_withdrawals.php', 'covering_reports', 0, 2),
(15, 'Daily Stats', 'pages_financial_reporting_transfers.php', 'covering_reports', 0, 3),
(16, 'Pending Surgeries', 'pages_surgical_report.php', 'covering_reports', 0, 4),
(17, 'Daily Summary Report', 'pages_daily_summary_report.php', 'covering_reports', 0, 5),
(18, 'Social Work', 'social_work_reports', 'reports_group', 1, 2),
(19, 'Cardex Report', 'pages_psychosocial_notes.php', 'social_work_reports', 0, 1),
(20, 'Patients Register', 'pages_patients_register.php', 'social_work_reports', 0, 2),
(21, 'Patient File', 'pages_manage_register.php', 'social_work_reports', 0, 3),
(22, 'Staff Reports', 'staff_reports', 'reports_group', 1, 3),
(23, 'Staff List', 'pages_staff_attendance.php', 'staff_reports', 0, 1),
(24, 'Staff Performance', 'pages_staff_performance.php', 'staff_reports', 0, 2),
(25, 'General Reports', 'general_reports', 'reports_group', 1, 4),
(26, 'Departments', 'pages_general_report_departments.php', 'general_reports', 0, 1),
(27, 'Master Setup', 'settings_group', NULL, 1, 6),
(28, 'System Setup', 'pages_system_settings.php', 'settings_group', 0, 1),
(29, 'System Logs', 'pages_system_logs.php', 'settings_group', 0, 2),
(30, 'Add Bed', 'pages_add_bed.php', 'settings_group', 0, 3),
(31, 'Manage Bed', 'pages_manage_bed.php', 'settings_group', 0, 4),
(32, 'Add Surgeon', 'pages_add_surgeon.php', 'settings_group', 0, 5),
(33, 'Add Admin', 'pages_add_admin.php', 'settings_group', 0, 6),
(34, 'Create Department', 'pages_create_department.php', 'settings_group', 0, 7),
(35, 'Privileges', 'pages_privileges.php', 'settings_group', 0, 8),
(36, 'Log Out', 'pages_logout.php', NULL, 0, 99),
(54, 'Dashboard (Client)', 'client_dashboard', NULL, 0, 1),
(55, '24-Hour Report', 'client_reports', NULL, 1, 2),
(56, 'General Stats', 'pages_deposits.php', 'client_reports', 0, 1),
(57, 'Admissions', 'pages_withdrawals.php', 'client_reports', 0, 2),
(58, 'Ward Stats', 'pages_transfers.php', 'client_reports', 0, 3),
(59, 'Social Work', 'client_social_work', NULL, 1, 3),
(60, 'Assessment Form', 'pages_assessment_form.php', 'client_social_work', 0, 1),
(61, 'Psychosocial', 'client_psychosocial', 'client_social_work', 1, 2),
(62, 'Register Patient', 'pages_register_patient.php', 'client_psychosocial', 0, 1),
(63, 'Cardex Notes', 'pages_cardex_notes.php', 'client_psychosocial', 0, 2),
(64, 'Discharge Patient', 'pages_discharge_patient.php', 'client_psychosocial', 0, 3),
(65, 'Mortality Review', 'client_mortality', NULL, 1, 4),
(66, 'Deaths', 'pages_deaths.php', 'client_mortality', 0, 1),
(67, 'Log Out (Client)', 'client_logout', NULL, 0, 99),
(68, 'Rights Report', 'pages_privileges_report.php', 'staff_reports', 0, 3),
(71, 'Waiting Surgeries', 'pages_view_client_bank_acc.php', 'client_reports', 0, 4),
(72, 'MOH Reports', 'moh_reports', 'reports_group', 1, 5),
(73, 'Moh 364', 'pages_view_death_reports.php', 'moh_reports', 0, 1),
(74, 'HMIS', 'client_hmis', NULL, 1, 5),
(75, 'Daily Report Summary(OT)', 'patient_daily_report_summary.php', 'client_hmis', 0, 1),
(76, 'Daily Report Summary', 'pages_daily_report_summary.php', 'moh_reports', 0, 2),
(77, 'Clinic Capacity', 'pages_add_clinic_capacity.php', 'settings_group', 0, 9),
(78, 'Clinic Booking', 'pages_clinic_booking.php', 'client_hmis', 0, 2),
(79, 'Clinic List', 'pages_clinic_list.php', 'moh_reports', 0, 3),
(80, 'Confirm Bookings', 'pages_confirm_bookings.php', 'client_hmis', 0, 3),
(83, 'Booking Per Clinic', 'booking_per_clinic.php', 'moh_reports', 0, 4),
(84, 'Clinic & Appointments', 'clinic_and_appointments.php', 'moh_reports', 0, 5),
(85, 'Patients Feedback', 'pages_patients_feedback.php', 'moh_reports', 0, 6),
(86, 'SHA', 'client_sha', NULL, 1, 6),
(87, 'Claims Management', 'sha_claims_management.php', 'client_sha', 0, 1),
(88, 'Finance', 'finance_group', NULL, 1, 7),
(89, 'Insurance', 'insurance_report', 'finance_group', 1, 1),
(90, 'SHA Report', 'pages_claims_report.php', 'insurance_report', 0, 1),
(91, 'Cash', 'cash_report', 'finance_group', 1, 2),
(92, 'SHA Totals', 'pages_sha_totals.php', 'insurance_report', 0, 2),
(93, 'SHA Coopay', 'pages_sha_cash_top_up.php', 'client_sha', 0, 2),
(94, 'Coopay Report', 'coopay_report.php', 'cash_report', 0, 1),
(95, 'Cash/Sha Totals', 'sha_cash_total_bills_accrued.php', 'cash_report', 0, 2),
(96, 'Assign Clinic', 'pages_assign_conc_clinic.php', 'settings_group', 0, 10),
(97, 'Clinic Attendance', 'pages_booked_patients_attendance.php', 'client_hmis', 0, 4),
(98, 'Attendance Register', 'pages_booked_patient_register.php', 'moh_reports', 0, 7),
(99, 'Booking Analytics', 'pages_booking_analytics.php', 'general_reports', 0, 2),
(100, 'Theatre Module', 'pages_theatre_module.php', 'client_hmis', 0, 5),
(101, 'Theatre Procedure', 'pages_theatre_procedures.php', 'settings_group', 0, 11),
(102, 'Death Register', 'pages_death_register.php', 'client_mortality', 0, 2),
(103, 'Death Report', 'pages_death_register_report.php', 'general_reports', 0, 3),
(104, 'Research', 'research_reports', 'reports_group', 1, 6),
(105, 'Reception', 'pages_application_reception.php', 'research_reports', 0, 1),
(106, 'Department Capacity', 'pages_dept_capacity_attch.php', 'settings_group', 0, 12),
(108, 'Inventory', 'client_inventory', NULL, 1, 7),
(109, 'Assets Register', 'pages_ict_items_assets_register.php', 'client_inventory', 0, 1),
(110, 'Receive Item', 'pages_receiving_items.php', 'client_inventory', 0, 2),
(111, 'Issue Items', 'pages_issue_items.php', 'client_inventory', 0, 3),
(112, 'Assets Transfers', 'pages_assets_movement.php', 'client_inventory', 0, 4),
(113, 'Inventory Report', 'inventory_group', NULL, 1, 8),
(114, 'Assets Report', 'pages_assets_register_report.php', 'inventory_group', 0, 1),
(115, 'Add Item Category', 'pages_add_item_category.php', 'client_inventory', 0, 5),
(116, 'Borrow Item', 'pages_borrow_ict_items.php', 'client_inventory', 0, 6),
(117, 'Events', 'events_group', NULL, 1, 9),
(118, 'Manage Events', 'manage_events.php', 'events_group', 0, 1),
(119, 'Tickets', 'manage_tickets.php', 'events_group', 0, 2),
(120, 'Ticket Type', 'pages_add_ticket_type.php', 'events_group', 0, 3),
(121, 'Ticket Sales', 'pages_ticket_sales.php', 'events_group', 0, 4),
(122, 'Ticket Control', 'pages_events_tickets_control.php', 'events_group', 0, 5);

-- --------------------------------------------------------

--
-- Table structure for table `psychosocial`
--

CREATE TABLE `psychosocial` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `client_name` varchar(255) DEFAULT NULL,
  `ward` varchar(100) DEFAULT NULL,
  `date_admitted` date DEFAULT NULL,
  `date_discharged` date DEFAULT NULL,
  `next_of_kin` varchar(255) DEFAULT NULL,
  `kin_contact` varchar(50) DEFAULT NULL,
  `no_of_children` int(11) DEFAULT NULL,
  `family_members` text DEFAULT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `house` varchar(100) DEFAULT NULL,
  `residence` varchar(255) DEFAULT NULL,
  `case_history` text DEFAULT NULL,
  `report_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `case_referred_by` varchar(255) DEFAULT NULL,
  `brought_by` varchar(255) DEFAULT NULL,
  `brought_by_contact` varchar(50) DEFAULT NULL,
  `reason_for_admission` text DEFAULT NULL,
  `nationality` varchar(100) DEFAULT NULL,
  `county` varchar(100) DEFAULT NULL,
  `subcounty` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `sublocation` varchar(100) DEFAULT NULL,
  `area_ass_chief` varchar(255) DEFAULT NULL,
  `residence1` varchar(255) DEFAULT NULL,
  `area_chief` varchar(255) DEFAULT NULL,
  `village_elder` varchar(255) DEFAULT NULL,
  `village` varchar(100) DEFAULT NULL,
  `homestead` varchar(100) DEFAULT NULL,
  `nearest_school` varchar(100) DEFAULT NULL,
  `nearest_market` varchar(100) DEFAULT NULL,
  `nearest_church` varchar(100) DEFAULT NULL,
  `next_police_station` varchar(100) DEFAULT NULL,
  `client_contact` varchar(50) DEFAULT NULL,
  `op_ip_no` varchar(100) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `sex` enum('Male','Female','Other') DEFAULT NULL,
  `marital_status` varchar(50) DEFAULT NULL,
  `education` varchar(100) DEFAULT NULL,
  `relationship_kin` varchar(100) DEFAULT NULL,
  `registered_to_sha` enum('Yes','No') DEFAULT NULL,
  `sha_reason` text DEFAULT NULL,
  `medical_social_assessment` text DEFAULT NULL,
  `plan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `psychosocial_notes`
--

CREATE TABLE `psychosocial_notes` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `entry_date` date NOT NULL,
  `psychosocial_assessment` text NOT NULL,
  `plan_of_care` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `psychosocial_notes`
--

INSERT INTO `psychosocial_notes` (`id`, `patient_id`, `entry_date`, `psychosocial_assessment`, `plan_of_care`, `created_at`, `created_by`) VALUES
(24, 13, '2025-07-18', 'The patient was brought to the hospital with the mother who is a single mum after the separation with the father. The mother has no National ID and that makes her not to register to SHavand can also not pay the bill since she is not working .', 'To be presented to the committee for waiver so as to release the mother to go and register for national ID and register SHA ', '2025-07-18 07:22:42', 'Rachael Kassam'),
(25, 14, '2025-07-18', 'The patient is seeking for assistance because he can\'t afford that bill', 'Represent him for waiver', '2025-07-18 07:25:53', 'Shaline Auma'),
(26, 17, '2025-07-18', 'The patient was presented for waiver but was referred for home visit ', 'We are arranging for home visit ', '2025-07-18 09:59:11', 'Ooro Eunice'),
(27, 14, '2025-07-18', 'The above patient is a diabetic who has a injury in his left leg.He has no ID to register Sha.', 'I\'m planning for a home visit for this patient to get more information from where he is coming from.If the patient is truly not able to pay bills then I will present him for waiver ', '2025-07-18 12:45:42', 'Hariet Sharon Were'),
(29, 22, '2025-07-22', 'Harriet is an intern who began experiencing general body weakness and needed to seek medical attention but could not afford to pay the required amount.', 'To assist her get medical attention thruogh waiver \r\nHas SHA which cannot assist outpatient cases', '2025-07-22 09:34:01', 'Gaudencia Wanzala'),
(30, 23, '2025-07-22', 'Mary was brought in the facility by well-wisher following mild head injury she doesn\'t have SHA because of luck of ID and phone.No one has visited her since admission ', 'To trace the sister who stays at Kona legion ', '2025-07-22 12:42:04', 'Ooro Eunice'),
(31, 24, '2025-07-29', 'The patient was brought to the hospital as a referral from kombewa  after being sodomised by the father. The mother has been staying with the man for two months and together with his other brother. The mother was counseled and made aware of the next procedure which was the surgery. ', 'The case has been referred to GBVRC for further management', '2025-07-29 06:34:01', 'Rachael Kassam');

-- --------------------------------------------------------

--
-- Table structure for table `register_patient`
--

CREATE TABLE `register_patient` (
  `id` int(11) NOT NULL,
  `case_referred_by` varchar(255) DEFAULT NULL,
  `brought_by` varchar(255) DEFAULT NULL,
  `reason_for_admission` text DEFAULT NULL,
  `brought_by_contact` varchar(50) DEFAULT NULL,
  `ward` varchar(100) DEFAULT NULL,
  `client_name` varchar(255) DEFAULT NULL,
  `client_contact` varchar(50) DEFAULT NULL,
  `op_ip_no` varchar(100) DEFAULT NULL,
  `age` varchar(40) DEFAULT NULL,
  `sex` enum('Male','Female') DEFAULT NULL,
  `marital_status` enum('Single','Married','Divorced','Widowed') DEFAULT NULL,
  `date_admitted` date DEFAULT NULL,
  `date_removed_from_ward` date DEFAULT NULL,
  `date_discharged` date DEFAULT NULL,
  `education` varchar(100) DEFAULT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `occupation_other` varchar(100) DEFAULT NULL,
  `no_of_children` int(11) DEFAULT NULL,
  `next_of_kin` varchar(255) DEFAULT NULL,
  `relationship_kin` varchar(100) DEFAULT NULL,
  `kin_contact` varchar(50) DEFAULT NULL,
  `registered_to_sha` enum('Yes','No') DEFAULT NULL,
  `sha_reason` text DEFAULT NULL,
  `nationality` varchar(100) DEFAULT NULL,
  `county` varchar(100) DEFAULT NULL,
  `subcounty` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `sublocation` varchar(100) DEFAULT NULL,
  `area_ass_chief` varchar(100) DEFAULT NULL,
  `house` varchar(100) DEFAULT NULL,
  `area_chief` varchar(100) DEFAULT NULL,
  `village_elder` varchar(100) DEFAULT NULL,
  `village` varchar(100) DEFAULT NULL,
  `homestead` varchar(100) DEFAULT NULL,
  `nearest_school` varchar(100) DEFAULT NULL,
  `nearest_market` varchar(100) DEFAULT NULL,
  `nearest_church` varchar(100) DEFAULT NULL,
  `next_police_station` varchar(100) DEFAULT NULL,
  `case_history` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reason_closed` text DEFAULT NULL,
  `reason_opened` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `register_patient`
--

INSERT INTO `register_patient` (`id`, `case_referred_by`, `brought_by`, `reason_for_admission`, `brought_by_contact`, `ward`, `client_name`, `client_contact`, `op_ip_no`, `age`, `sex`, `marital_status`, `date_admitted`, `date_removed_from_ward`, `date_discharged`, `education`, `occupation`, `occupation_other`, `no_of_children`, `next_of_kin`, `relationship_kin`, `kin_contact`, `registered_to_sha`, `sha_reason`, `nationality`, `county`, `subcounty`, `location`, `sublocation`, `area_ass_chief`, `house`, `area_chief`, `village_elder`, `village`, `homestead`, `nearest_school`, `nearest_market`, `nearest_church`, `next_police_station`, `case_history`, `created_at`, `reason_closed`, `reason_opened`) VALUES
(12, 'Nurse incharge', 'Wife (Valary Bala)', 'Severe Anemia ', '', 'CAS', 'Henry Gor Bala', '', '412508', '43', 'Male', 'Married', '2025-07-17', NULL, NULL, 'Secondary', 'Police ', NULL, 0, 'Valary Bala', 'Spouse', '', 'Yes', '', 'Kenya', 'Kisumu', 'Kisumu central', 'Nyawita', 'Kondele', '', '', '', '', 'Arina', '', 'Arina ', 'Kubuye', 'Pefa', 'Kondele', 'The named patient was brought accompanied by the wife at casualty with complains of abdominal pain and general body weakness.The patient has active SHA', '2025-07-17 13:28:46', NULL, NULL),
(13, 'Nurse incharge', 'Eveline Akinyi ', 'Pneumonia ', '0790081537', 'L/WD', 'Shelby Bovin', 'Na', '410685', '6', 'Female', 'Single', '2025-06-10', '2025-07-03', NULL, 'Other', 'A child', NULL, 0, 'Eveline Akinyi', 'Parent', '0790081537', 'No', 'No ID, No Birth Certificate', 'Kenya', 'Kisumu', 'Kisumu east ', 'Kolua Central', 'Mbeme', 'Joshua', 'Na', 'Na', 'Jakadiju', 'Mbeme', 'Oricho', 'Mbeme primary ', 'Daraja Mbili', 'Mbeme catholic', 'Nyamasaria', 'The patient was brought to the hospital with the mother sick looking though breastfeeding. ', '2025-07-18 07:16:47', NULL, NULL),
(14, 'Nurse ', 'Reginah Atieno', 'Diabetic ', '0108295303', 'Ward2', 'David Otieno', '0707888413', '411097', '36', 'Male', 'Married', '2025-06-18', '2025-06-26', NULL, 'Primary', 'Unemployed', NULL, 2, 'Reginah otieno', 'Spouse', '0108295303', 'No', 'No ID', 'Kenya', 'Kisumu', 'Kisumu east ', 'Nyalenda', 'Nyalenda ', 'Abeli', 'N/A', 'Kahisala', 'Omboko', 'Bala', 'Onyango', 'Nang\'a primary ', 'Dunga', 'Catholic ', 'Simba', 'The patient has no ID that make him difficult to register for SHA', '2025-07-18 07:18:28', NULL, NULL),
(15, 'Hospital Administration Officer', 'Self', 'Severe tooth ache', '', 'CAS', 'Alice Moraa Nyachae', '0728361249', '0009244', '55', 'Female', 'Widowed', '2025-07-15', '2025-07-15', NULL, 'Primary', 'Works in peoples farms', NULL, 4, 'Kepha Nyachae', 'Sibling', '0725696311', 'Yes', '', 'Kenya', 'Kisumu', 'Kisumu east ', 'Kadero', 'Kajulu', 'Mr.Evans Jora', 'N/A', 'Mr.Tom Opondo', 'N/A', 'Gita', 'Mr.Joseph Apida', 'Got Nyabondo', 'Got Nyabondo', 'Got Nyabondo', 'Got Nyabondo', 'Alice is a 55 years old female and a resident of Kajulu.she is widowed with 4 children,2 in School,two completed school but one of them is currently admitted at Jootrh for a month now \r\nAlice is enrolled to SHA but cannot afford to pay for a year.\r\nShe needs to go for tooth extraction but cannot afford to pay since she has been in the ward  with her daughter.', '2025-07-18 07:50:24', NULL, NULL),
(16, ' Nurse in charge ', 'CHRISTINE AWUOR', 'MALERIA', '0790258481', 'Obama', 'ASHA PENDO', '0790258481', '412269', '8', 'Female', 'Single', '2025-07-11', NULL, NULL, 'Primary', 'Unemployed', NULL, 0, 'CHRISTINE AWUOR', 'Parent', '0790258487', 'No', 'No Birth Certificate', 'Kenya', 'Migori', 'Awendo', 'AWENDO', 'BWEMBU', 'N/A', 'CHRISTINE AWUOR', 'N/A', 'N/A', 'BWEMBU', 'JOHN', 'BWEMBU PRIMARY SCHOOL', 'MABERA', 'PEFA CHURCH BWEMBE', 'AWENDO', 'THE PETIENT NAMED ABOVE IS 8YEARS OLD, STAYING WITH HER MOTHER WHO IS A SINGLE PARENT.THE FATHER RAN AWAY FROM THEM AND LEFT THEM WITH THEIR MOTHER WHO IS NOT WORKING AND FOR THATSHE NEEDS THE SURPPOT FROM FACILITY TO HELP HER CLIER HER CHILD\'S BILL.', '2025-07-18 09:21:11', NULL, NULL),
(17, 'Nurse incharge ', 'Good Samaritan ', 'Assault ', 'N/A', 'CAS', 'Naman Aketch', '0707019415', '412355', '24', 'Male', 'Single', '2025-07-14', NULL, NULL, 'Primary', 'Bodaboda', NULL, 0, 'Joel Maxwell ', 'Sibling', '0792405294', 'Yes', '', 'Kenya', 'Kisumu', 'Kisumu central', 'West Kochieng', 'Nyando', 'Awuor', 'N/A', 'Dero', 'Okuku', 'Nyamware', 'Rabuor', 'Migingo', 'Oyuma', 'Benedict ', 'Rabuor', 'Mild head injury and Assault ', '2025-07-18 09:56:08', NULL, NULL),
(21, 'ward in charge', 'Jacintah Obara (Mother)', 'assaulted ', '0710313650', 'EYE Clinic', 'Calvins Otieno', 'n/a', '00031320', '10 Years', 'Male', 'Single', '0000-00-00', NULL, NULL, 'Primary', 'Student', NULL, 0, 'Jacintah Obara', 'Parent', '0710313650', 'No', 'Minor(Child)', 'Uganda', 'Busia', 'Budalangi', 'Teso', 'Alupe', 'Mr. Opama', 'n/a', 'Mr. Okitoi', 'Mr. Otwane', 'Angorom', 'Mbweka', 'Alupe primary', 'Angurom', 'Angurom Catholic Church', 'Adungosi', 'The patient was brought in by a single teenage mother with assault claims from their neighbour\'s child. the mother is jobless, does casual jobs (hawks groundnuts at Kondele). The mother has no ID, hence the patient can\'t be enrolled in SHA. She claims that the father of the boy left them 5 years ago. The patient is sent to the Eye clinic for clinical management yet cant raise the required amount of Ksh. 1500.', '2025-07-19 17:26:15', NULL, NULL),
(22, 'Hospital Administration Officer', 'Self', 'Body weakness', 'N/A', 'Out Patient(OPD)', 'Harriet Sharon Were', '0746623230', '000193', '24 Years', 'Female', 'Married', '2025-07-22', NULL, NULL, 'Tertiary', 'Intern', NULL, 0, 'Linet Achieng', 'Parent', '0768174561', 'Yes', '', 'Kenya', 'Kisumu', 'Kisumu central', 'Kondele', 'Migosi', 'Mr.Charles', 'N/A', 'N/A', 'N/A', 'Migosi', 'Lolwe', 'Migosi Primary', 'Car Wash', 'Migosi SDA', 'Migosi', 'The patient is an intern at JOOTRH(medical social work office).She fell ill and needs to seek medical attention due to general body weakness.\r\nShe is enrolled to SHA but she cannot use it as an outpatient.she cannot afford to cater for her bill.', '2025-07-22 08:59:42', NULL, NULL),
(23, 'Nurse incharge ', 'Well-wisher ', 'Mild head injury ', 'N/A', 'Accident and Emergency Department (Casualty)', 'Mary Achieng', 'N/A', '412641', '18 Years', 'Female', 'Single', '2025-07-19', NULL, NULL, 'Primary', 'Unemployed', NULL, 0, 'N/A', 'Other', 'N/A', 'No', 'No ID', 'Kenya', 'Kisumu', 'Kisumu central', 'Manyatta', 'Kona legion ', 'N/A', 'N/A', 'N/A', 'N/A', 'N/A', 'Manyatta ', 'Manyatta ', 'Manyatta ', 'Kona legion ', 'Kondele ', 'The patient was brought in the facility by well-wisher as an out patient following mild head injury.', '2025-07-22 12:36:53', NULL, NULL),
(24, 'Nurse incharge', 'Mother(Diana Odhiambo)', 'Sodomy from the father', '0745317468', 'Gynecology Ward 4', 'Darian Max', 'NA', '412753', '9 Months', 'Male', 'Single', '2025-07-21', NULL, NULL, 'Other', 'A child', NULL, 0, 'Diana Odhiambo', 'Parent', '0745317468', 'No', 'Can\'t Afford', 'Kenya', 'Kisumu', 'Kisumu west', 'Kajulu', 'Bao beach', '', '', '', '', 'Waware', '', 'Likeye primary', 'Goal beach', 'Vosh church', 'Bodi', 'The patient was brought to the hospital as a referral case from kombewa after he was sodomised by the father ', '2025-07-29 06:24:49', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `service_categories`
--

CREATE TABLE `service_categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `service_categories`
--

INSERT INTO `service_categories` (`id`, `name`, `created_at`) VALUES
(1, 'General Surgery', '2025-08-01 13:55:27'),
(2, 'Orthopedics', '2025-08-01 13:55:27'),
(3, 'ENT', '2025-08-01 13:55:27'),
(4, 'Neurosurgery', '2025-08-01 13:55:27'),
(5, 'Obstetrics & Gynecology', '2025-08-01 13:55:27'),
(6, 'Cardiothoracic', '2025-08-01 13:55:27'),
(7, 'Urology', '2025-08-01 13:55:27'),
(8, 'Ophthalmology', '2025-08-01 13:55:27'),
(9, 'Dental', '2025-08-01 13:55:27'),
(10, 'Other', '2025-08-01 13:55:27'),
(11, 'EYE', '2025-08-01 14:17:32'),
(12, 'Physio', '2025-08-01 14:19:35'),
(13, 'Occupational Therapy', '2025-08-01 14:21:06'),
(14, 'Ward', '2025-08-01 14:21:21'),
(15, 'Head', '2025-08-02 04:30:35');

-- --------------------------------------------------------

--
-- Table structure for table `sha_claims`
--

CREATE TABLE `sha_claims` (
  `id` int(11) NOT NULL,
  `entry_date` date NOT NULL,
  `claim_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`claim_data`)),
  `emergency_cases` decimal(10,2) DEFAULT 0.00,
  `grand_total` decimal(10,2) DEFAULT 0.00,
  `created_by` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sha_late_notifications`
--

CREATE TABLE `sha_late_notifications` (
  `id` int(11) NOT NULL,
  `patient_name` varchar(255) NOT NULL,
  `ip_no` varchar(100) NOT NULL,
  `doa` date NOT NULL,
  `sha_notified_date` date NOT NULL,
  `amount_sha` decimal(10,2) DEFAULT 0.00,
  `amount_cash` decimal(10,2) DEFAULT 0.00,
  `total_bill` decimal(10,2) DEFAULT 0.00,
  `days_without_sha` int(11) DEFAULT 0,
  `sha_member_no` varchar(100) NOT NULL,
  `cash_payment_method` enum('Mpesa','Cheque') NOT NULL,
  `mpesa_ref_code` varchar(10) DEFAULT NULL,
  `reported_by` varchar(100) DEFAULT NULL,
  `created_by` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `cheque_number` varchar(50) DEFAULT NULL,
  `bank_name` varchar(100) DEFAULT NULL,
  `cheque_file` varchar(255) DEFAULT NULL,
  `ward_id` int(11) DEFAULT NULL,
  `date_of_discharge` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `store_items`
--

CREATE TABLE `store_items` (
  `id` int(11) NOT NULL,
  `item_code` int(11) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `quantity` decimal(10,2) NOT NULL,
  `unit_type` enum('Boxes','Pcs','Kg','Litres','Grams','Rolls') NOT NULL,
  `serial_number` varchar(255) DEFAULT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `supplier` varchar(255) DEFAULT NULL,
  `date_received` date NOT NULL,
  `received_by` varchar(255) NOT NULL,
  `date_registered` date NOT NULL,
  `dnote_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `store_items`
--

INSERT INTO `store_items` (`id`, `item_code`, `item_name`, `department`, `quantity`, `unit_type`, `serial_number`, `unit_price`, `supplier`, `date_received`, `received_by`, `date_registered`, `dnote_path`, `created_at`) VALUES
(10, 20, 'Toner 83A', 'ICT', 5.00, 'Pcs', 'NA', 17000.00, 'SANKARA GENERAL MERCHANTS', '2025-08-15', 'Tom Oliver', '2025-08-19', '', '2025-08-19 16:05:19'),
(13, 35, 'Toner 106A', 'ICT', 2.00, 'Pcs', '0106', 15000.00, 'SANKARA GENERAL MERCHANTS', '2025-08-15', 'jootrh', '2025-08-19', '', '2025-08-19 16:18:54'),
(14, 21, 'Toner 150 A', 'ICT', 6.00, 'Pcs', '0150', 15000.00, 'SANKARA GENERAL MERCHANTS', '2025-08-15', 'jootrh', '2025-08-19', '', '2025-08-19 16:19:23');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `contact`, `created_at`) VALUES
(1, 'Ndoti', NULL, '2025-08-17 06:56:09'),
(2, 'Jwenge Maestro', '0798045521', '2025-08-17 06:58:59'),
(3, 'Bright Lights', '0745678899', '2025-08-17 07:02:52'),
(4, 'Kendu Massive', '0734556677', '2025-08-17 07:03:28'),
(5, 'Nimrod ENT', '0734990099', '2025-08-17 07:13:19'),
(6, 'Bilmat ENT', '0745678800', '2025-08-18 04:43:21'),
(7, 'SANKARA GENERAL MERCHANTS', '-', '2025-08-19 14:56:11'),
(8, 'Barbados', '0734009988', '2025-08-19 15:58:03');

-- --------------------------------------------------------

--
-- Table structure for table `surgeons`
--

CREATE TABLE `surgeons` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `number` varchar(20) NOT NULL,
  `role` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `surgeons`
--

INSERT INTO `surgeons` (`id`, `name`, `email`, `number`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Dr. Olago', 'olago@gmail.com', '0756565656', 'Senior Surgeon', '2025-07-15 05:04:33', '2025-07-15 05:04:33'),
(2, 'Dr. John Ouma', 'johnouma@gmail.com', '0745454545', 'Associate Surgeon', '2025-07-15 05:05:27', '2025-07-15 05:05:27'),
(3, 'Dr. Bruno', 'bruno@gmail.com', '0798045521', 'Consultant', '2025-07-25 16:53:25', '2025-07-25 16:53:25'),
(4, 'Dr. Diego Jota', 'jota@gmail.com', '0798045523', 'Consultant', '2025-08-02 08:03:16', '2025-08-02 08:03:16');

-- --------------------------------------------------------

--
-- Table structure for table `surgical_reports`
--

CREATE TABLE `surgical_reports` (
  `id` int(11) NOT NULL,
  `client_name` varchar(255) DEFAULT NULL,
  `acc_type` varchar(100) DEFAULT NULL,
  `report_date` date DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `diagnosis` text DEFAULT NULL,
  `operation` text DEFAULT NULL,
  `surgeon` varchar(255) DEFAULT NULL,
  `ward` varchar(100) DEFAULT NULL,
  `reported_by` text DEFAULT NULL,
  `special_report` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `surgical_reports`
--

INSERT INTO `surgical_reports` (`id`, `client_name`, `acc_type`, `report_date`, `name`, `age`, `diagnosis`, `operation`, `surgeon`, `ward`, `reported_by`, `special_report`, `created_at`) VALUES
(1, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-17', 'Enock mbata', 12, 'malaria', 'head', 'engineer', 'ward 3', 'ejejjejejjeje', 'ccjcjcjcjcjcjcjc', '2025-06-17 10:09:11'),
(2, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-17', 'Enock mbata', 13, 'typhoid', 'chest', 'john oluga', 'ward 5', 'ejejjejejjeje', 'ccjcjcjcjcjcjcjc', '2025-06-17 10:09:11'),
(3, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-25', 'Enock mbata', 34, 'malaria', 'head', 'engineer', 'ward 3', 'George opano', 'djdjdjdjd', '2025-06-25 17:40:26'),
(4, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-26', 'Elius ouma', 12, 'Typhoid', 'stomach', 'engineer oluga', 'ward 7', 'sjshjsjhshshhs', 'jjwhwgww', '2025-06-26 05:33:06'),
(5, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-26', 'john paul', 13, 'malaria', 'head', 'engineer', 'ward 3', 'sjshjsjhshshhs', 'jjwhwgww', '2025-06-26 05:33:06'),
(6, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 'Ouma onyango', 12, 'Typhoid', 'head', 'engineer oluga', 'L/WD', 'dhdhdhdd', 'dhdhdhd', '2025-06-30 07:23:05'),
(7, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 'Enock mbata', 12, 'malaria', 'stomach', 'engineer oluga', 'ward 2', 'leoee', 'epee', '2025-06-30 07:33:40'),
(8, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 'george opano', 34, 'Typhoid', 'stomach', 'engineer oluga', 'ward 8', 'eyytegefece', 'fyfgfgfgfgfd', '2025-06-30 07:57:13'),
(9, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 'george opano', 34, 'Typhoid', 'stomach', 'engineer oluga', 'ward 8', 'eyytegefece', 'fyfgfgfgfgfd', '2025-06-30 07:58:44'),
(10, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-06-30', 'george opano', 35, 'Typhoid', 'stomach', 'engineer oluga', 'ward 8', 'eyytegefece', 'fyfgfgfgfgfd', '2025-06-30 07:58:56'),
(11, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-07-02', 'Erick Opano', 12, 'minor stomachache', 'doctor away', 'Dr. Oginga', 'ward 9', 'George Opano', 'djdjhdhdhdhd sick patients', '2025-07-02 08:07:11'),
(12, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-07-02', 'Jeremiah ochieng', 13, 'Legache', 'doctow not picking calls', 'Dr. oburu', 'ward 9', 'George Opano', 'djdjhdhdhdhd sick patients', '2025-07-02 08:07:11'),
(13, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-07-02', 'george opano', 12, 'minor stomachache', 'doctor away', 'Dr. Oginga', 'NBU', 'opano', 'jsjsjhshshhs', '2025-07-02 09:32:56'),
(14, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-07-02', 'Ouma oluga', 12, 'Stomach', 'Doctor sick', 'Ochienc', 'ICU', 'Fjfjfjfk', 'Xjxjdjdj', '2025-07-02 10:04:52'),
(15, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-07-02', 'John ochieng', 55, 'Head', 'Doctor away', 'Ochieng', 'CAS', 'Fjfjfjfk', 'Xjxjdjdj', '2025-07-02 10:04:52'),
(16, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-07-02', 'Laviii', 23, 'Stomach', 'Doctor sick', 'engineer opano', 'ward 8', 'Opano g', 'Bhhjjj', '2025-07-02 10:09:57'),
(17, 'OPANO OMONDI', 'Jootrh-Nurse ', '2025-07-15', 'Enock mbata', 22, 'head injury', 'doc missing', 'Dr. Olago', 'primecare', 'wgwgwgw', 'wiwiwjw', '2025-07-15 05:17:04');

-- --------------------------------------------------------

--
-- Table structure for table `theatre_bookings`
--

CREATE TABLE `theatre_bookings` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `booking_date` date NOT NULL,
  `procedure` varchar(255) NOT NULL,
  `surgeon` varchar(255) NOT NULL,
  `theatre` varchar(255) NOT NULL,
  `priority` enum('Normal','Urgent') NOT NULL,
  `patient_source` int(11) DEFAULT NULL,
  `created_by` varchar(255) DEFAULT NULL,
  `extra_services` text DEFAULT NULL,
  `comments` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `theatre_bookings`
--

INSERT INTO `theatre_bookings` (`id`, `patient_id`, `booking_date`, `procedure`, `surgeon`, `theatre`, `priority`, `patient_source`, `created_by`, `extra_services`, `comments`, `created_at`) VALUES
(1, 76, '2025-08-16', 'head', 'Dr. Bruno', 'Main Theatre', '', 57, 'jootrh', '3:120000.00', 'jhdhdhdhd', '2025-08-02 05:32:16'),
(3, 77, '2025-08-15', 'head', 'Dr. Bruno', 'EYE Theatre', 'Normal', 5, 'jootrh', '3:120000.00; 2:43000.00', 'dddoptaa', '2025-08-02 05:38:32');

-- --------------------------------------------------------

--
-- Table structure for table `theatre_services`
--

CREATE TABLE `theatre_services` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `code` varchar(50) NOT NULL,
  `cost` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `theatre_services`
--

INSERT INTO `theatre_services` (`id`, `name`, `category`, `code`, `cost`, `description`, `created_at`) VALUES
(1, 'HDHHDHD', 'ENT', '100', 2000.00, 'DGDGDGDGD', '2025-08-01 14:11:28'),
(2, 'fixing the  orthopedic Appliance', 'Occupational Therapy', '101', 43000.00, 'hshshs', '2025-08-01 14:22:26'),
(3, 'Skull Repair', 'Head', '102', 120000.00, 'skull or head repair', '2025-08-02 04:30:58'),
(4, 'Skull Repair and maintenance', 'General Surgery', '103', 40000.00, 'skull repair', '2025-08-02 07:58:41');

-- --------------------------------------------------------

--
-- Table structure for table `ticket_sales`
--

CREATE TABLE `ticket_sales` (
  `id` int(11) NOT NULL,
  `transaction_id` int(11) NOT NULL,
  `ticket_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ticket_sales`
--

INSERT INTO `ticket_sales` (`id`, `transaction_id`, `ticket_id`, `quantity`, `unit_price`, `total_price`, `created_at`, `updated_at`) VALUES
(1, 132, 26, 1, 8.00, 8.00, '2025-08-31 06:29:48', '2025-08-31 06:29:48');

-- --------------------------------------------------------

--
-- Table structure for table `ticket_types`
--

CREATE TABLE `ticket_types` (
  `id` int(11) NOT NULL,
  `ticket_name` varchar(100) NOT NULL,
  `ticket_code` varchar(50) NOT NULL,
  `ticket_description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ticket_types`
--

INSERT INTO `ticket_types` (`id`, `ticket_name`, `ticket_code`, `ticket_description`, `created_at`, `updated_at`) VALUES
(1, 'Early Bird', '001', 'Tickets for ealy sales', '2025-08-23 14:29:28', '2025-08-23 14:29:28'),
(2, 'VIP', '002', 'VIP Treatment', '2025-08-23 14:37:11', '2025-08-23 14:37:11'),
(3, 'VIP Advance', '003', 'VIP More treatment', '2025-08-23 14:39:19', '2025-08-23 14:39:19'),
(4, 'Flash Sales', '004', 'Flash deals', '2025-08-23 14:41:27', '2025-08-23 14:41:27'),
(5, 'Regular ', 'SCD1', 'Football fans and cheering squad', '2025-08-25 08:03:41', '2025-08-25 08:03:41'),
(6, 'Participating Team (corporate)', 'SCD2', 'Participation fees', '2025-08-25 08:05:02', '2025-08-25 08:05:02'),
(7, 'Vendors', 'SCD3', 'Vendors selling foodstaff and refreshments and display of products', '2025-08-25 08:13:54', '2025-08-25 08:13:54');

-- --------------------------------------------------------

--
-- Table structure for table `user_privileges`
--

CREATE TABLE `user_privileges` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `privilege_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user_privileges`
--

INSERT INTO `user_privileges` (`id`, `user_id`, `privilege_id`) VALUES
(92, 28, 2),
(93, 28, 63),
(94, 28, 1),
(95, 28, 64),
(96, 28, 36),
(97, 28, 61),
(98, 28, 62),
(99, 28, 59),
(121, 37, 2),
(122, 37, 63),
(123, 37, 1),
(124, 37, 64),
(125, 37, 36),
(126, 37, 61),
(127, 37, 62),
(128, 37, 59),
(129, 24, 2),
(130, 24, 63),
(131, 24, 1),
(132, 24, 64),
(133, 24, 36),
(134, 24, 61),
(135, 24, 62),
(136, 24, 59),
(137, 25, 2),
(138, 25, 63),
(139, 25, 1),
(140, 25, 64),
(141, 25, 36),
(142, 25, 61),
(143, 25, 62),
(144, 25, 59),
(145, 36, 2),
(146, 36, 63),
(147, 36, 1),
(148, 36, 64),
(149, 36, 36),
(150, 36, 61),
(151, 36, 62),
(152, 36, 59),
(153, 26, 2),
(154, 26, 63),
(155, 26, 1),
(156, 26, 64),
(157, 26, 36),
(158, 26, 61),
(159, 26, 62),
(160, 26, 59),
(161, 38, 1),
(171, 22, 2),
(172, 22, 1),
(173, 22, 36),
(418, 23, 2),
(419, 23, 63),
(420, 23, 1),
(421, 23, 64),
(422, 23, 36),
(423, 23, 61),
(424, 23, 62),
(425, 23, 59),
(426, 19, 2),
(427, 19, 63),
(428, 19, 78),
(429, 19, 80),
(430, 19, 64),
(431, 19, 74),
(556, 40, 2),
(557, 40, 78),
(558, 40, 80),
(559, 40, 1),
(560, 40, 74),
(561, 40, 36),
(594, 41, 2),
(595, 41, 1),
(596, 41, 36),
(597, 41, 86),
(598, 41, 93),
(599, 42, 2),
(600, 42, 97),
(601, 42, 78),
(602, 42, 80),
(603, 42, 1),
(604, 42, 74),
(605, 42, 36),
(674, 43, 2),
(675, 43, 97),
(676, 43, 78),
(677, 43, 77),
(678, 43, 80),
(679, 43, 1),
(680, 43, 74),
(681, 43, 36),
(682, 44, 2),
(683, 44, 97),
(684, 44, 78),
(685, 44, 80),
(686, 44, 1),
(687, 44, 74),
(688, 44, 36),
(693, 45, 2),
(694, 45, 1),
(695, 45, 102),
(696, 45, 36),
(697, 45, 65),
(902, 46, 2),
(903, 46, 115),
(904, 46, 109),
(905, 46, 112),
(906, 46, 1),
(907, 46, 108),
(908, 46, 111),
(909, 46, 36),
(910, 46, 110),
(929, 47, 2),
(930, 47, 115),
(931, 47, 109),
(932, 47, 114),
(933, 47, 112),
(934, 47, 96),
(935, 47, 1),
(936, 47, 108),
(937, 47, 111),
(938, 47, 36),
(939, 47, 110),
(940, 20, 55),
(941, 20, 2),
(942, 20, 115),
(943, 20, 57),
(944, 20, 109),
(945, 20, 112),
(946, 20, 116),
(947, 20, 63),
(948, 20, 87),
(949, 20, 97),
(950, 20, 78),
(951, 20, 80),
(952, 20, 75),
(953, 20, 15),
(954, 20, 1),
(955, 20, 102),
(956, 20, 66),
(957, 20, 64),
(958, 20, 56),
(959, 20, 74),
(960, 20, 108),
(961, 20, 111),
(962, 20, 36),
(963, 20, 65),
(964, 20, 13),
(965, 20, 16),
(966, 20, 61),
(967, 20, 110),
(968, 20, 62),
(969, 20, 86),
(970, 20, 93),
(971, 20, 59),
(972, 20, 100),
(973, 20, 71),
(974, 20, 58);

-- --------------------------------------------------------

--
-- Table structure for table `ward_bed_capacity`
--

CREATE TABLE `ward_bed_capacity` (
  `id` int(11) NOT NULL,
  `report_date` date NOT NULL,
  `ward` varchar(50) NOT NULL,
  `b_capacity` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ward_bed_capacity`
--

INSERT INTO `ward_bed_capacity` (`id`, `report_date`, `ward`, `b_capacity`, `created_at`) VALUES
(187, '2025-07-10', 'Ward1', 51, '2025-07-10 05:29:36'),
(188, '2025-07-10', 'Ward2', 55, '2025-07-10 05:29:46'),
(189, '2025-07-10', 'Ward7 Annex', 36, '2025-07-10 05:30:08'),
(191, '2025-07-10', 'Ward7', 60, '2025-07-10 05:31:54'),
(192, '2025-07-10', 'Ward8', 52, '2025-07-10 05:32:02'),
(193, '2025-07-10', 'Obama', 80, '2025-07-10 05:32:09'),
(194, '2025-07-10', 'HDU', 7, '2025-07-10 05:32:16'),
(195, '2025-07-10', 'ICU', 6, '2025-07-10 05:32:22'),
(196, '2025-07-10', 'CAS', 8, '2025-07-10 05:32:35'),
(197, '2025-07-10', 'L/WD', 19, '2025-07-10 05:32:44'),
(198, '2025-07-10', 'P/Natal', 52, '2025-07-10 05:32:54'),
(199, '2025-07-10', 'NBU', 49, '2025-07-10 05:33:02'),
(200, '2025-07-10', 'Ward4', 60, '2025-07-10 05:33:12'),
(201, '2025-07-10', 'Ward9', 26, '2025-07-10 05:33:23'),
(202, '2025-07-10', 'Neuro/Ortho', 50, '2025-07-10 05:33:34'),
(203, '2025-07-10', 'Prime Care', 80, '2025-07-10 05:33:44'),
(204, '2025-07-10', 'Renal', 17, '2025-07-10 05:33:51'),
(205, '2025-07-10', 'Theatre', 0, '2025-07-10 05:34:09');

-- --------------------------------------------------------

--
-- Table structure for table `ward_daily_stats`
--

CREATE TABLE `ward_daily_stats` (
  `id` int(11) NOT NULL,
  `report_date` date NOT NULL,
  `ward` varchar(50) NOT NULL,
  `client_name` varchar(100) NOT NULL,
  `acc_type` varchar(50) NOT NULL,
  `bed_capacity` int(11) DEFAULT 0,
  `no_of_pts` int(11) DEFAULT 0,
  `caretakers` int(11) DEFAULT 0,
  `discharges` int(11) DEFAULT 0,
  `discharge_in` int(11) DEFAULT 0,
  `abscondees` int(11) DEFAULT 0,
  `oncology_pts` int(11) DEFAULT 0,
  `deaths` int(11) DEFAULT 0,
  `oxygen_therapy` int(11) DEFAULT 0,
  `ngt` int(11) DEFAULT 0,
  `pending_surgeries` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `ward_daily_stats`
--

INSERT INTO `ward_daily_stats` (`id`, `report_date`, `ward`, `client_name`, `acc_type`, `bed_capacity`, `no_of_pts`, `caretakers`, `discharges`, `discharge_in`, `abscondees`, `oncology_pts`, `deaths`, `oxygen_therapy`, `ngt`, `pending_surgeries`, `created_at`) VALUES
(91, '2025-06-26', 'wd1', 'OPANO OMONDI', 'Jootrh-Nurse ', 51, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, '2025-06-26 05:28:55'),
(92, '2025-06-26', 'wd2', 'OPANO OMONDI', 'Jootrh-Nurse ', 55, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, '2025-06-26 05:28:55'),
(93, '2025-06-26', 'w7A', 'OPANO OMONDI', 'Jootrh-Nurse ', 36, 2, 3, 2, 3, 2, 2, 2, 3, 3, 3, '2025-06-26 05:28:55'),
(94, '2025-06-26', 'w7B', 'OPANO OMONDI', 'Jootrh-Nurse ', 60, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, '2025-06-26 05:28:55'),
(95, '2025-06-26', 'w8', 'OPANO OMONDI', 'Jootrh-Nurse ', 52, 3, 3, 3, 3, 3, 3, 3, 33, 3, 3, '2025-06-26 05:28:55'),
(96, '2025-06-26', 'obama', 'OPANO OMONDI', 'Jootrh-Nurse ', 80, 3, 13, 3, 3, 3, 3, 3, 3, 3, 3, '2025-06-26 05:28:55'),
(97, '2025-06-26', 'hdu', 'OPANO OMONDI', 'Jootrh-Nurse ', 7, 3, 3, 3, 3, 3, 3, 3, 3, 3, 7, '2025-06-26 05:28:55'),
(98, '2025-06-26', 'icu', 'OPANO OMONDI', 'Jootrh-Nurse ', 6, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, '2025-06-26 05:28:55'),
(99, '2025-06-26', 'cas', 'OPANO OMONDI', 'Jootrh-Nurse ', 8, 3, 3, 3, 3, 3, 3, 3, 3, 3, 13, '2025-06-26 05:28:55'),
(100, '2025-06-26', 'l/wd', 'OPANO OMONDI', 'Jootrh-Nurse ', 19, 15, 3, 3, 3, 3, 3, 3, 3, 3, 3, '2025-06-26 05:28:55'),
(101, '2025-06-26', 'p/natal', 'OPANO OMONDI', 'Jootrh-Nurse ', 52, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, '2025-06-26 05:28:55'),
(102, '2025-06-26', 'nbu', 'OPANO OMONDI', 'Jootrh-Nurse ', 49, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, '2025-06-26 05:28:55'),
(103, '2025-06-26', 'w4', 'OPANO OMONDI', 'Jootrh-Nurse ', 60, 3, 3, 3, 3, 3, 3, 3, 3, 3, 13, '2025-06-26 05:28:55'),
(104, '2025-06-26', 'w9', 'OPANO OMONDI', 'Jootrh-Nurse ', 26, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, '2025-06-26 05:28:55'),
(105, '2025-06-26', 'ortho', 'OPANO OMONDI', 'Jootrh-Nurse ', 50, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, '2025-06-26 05:28:55'),
(106, '2025-06-26', 'prime care', 'OPANO OMONDI', 'Jootrh-Nurse ', 80, 3, 3, 3, 3, 3, 1, 3, 14, 3, 3, '2025-06-26 05:28:55'),
(107, '2025-06-26', 'renal', 'OPANO OMONDI', 'Jootrh-Nurse ', 17, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, '2025-06-26 05:28:55'),
(108, '2025-06-26', 'theatre', 'OPANO OMONDI', 'Jootrh-Nurse ', 0, 33, 3, 3, 3, 3, 3, 3, 3, 3, 3, '2025-06-26 05:28:55'),
(109, '2025-06-30', 'wd1', 'OPANO OMONDI', 'Jootrh-Nurse ', 51, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, '2025-06-30 11:47:41'),
(110, '2025-06-30', 'wd2', 'OPANO OMONDI', 'Jootrh-Nurse ', 55, 4, 4, 4, 4, 4, 4, 1, 4, 4, 4, '2025-06-30 11:47:41'),
(111, '2025-06-30', 'w7A', 'OPANO OMONDI', 'Jootrh-Nurse ', 36, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, '2025-06-30 11:47:41'),
(112, '2025-06-30', 'w7B', 'OPANO OMONDI', 'Jootrh-Nurse ', 60, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, '2025-06-30 11:47:41'),
(113, '2025-06-30', 'w8', 'OPANO OMONDI', 'Jootrh-Nurse ', 52, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, '2025-06-30 11:47:41'),
(114, '2025-06-30', 'obama', 'OPANO OMONDI', 'Jootrh-Nurse ', 80, 4, 44, 4, 4, 4, 4, 4, 4, 4, 14, '2025-06-30 11:47:41'),
(115, '2025-06-30', 'hdu', 'OPANO OMONDI', 'Jootrh-Nurse ', 7, 4, 4, 4, 44, 4, 44, 4, 4, 4, 4, '2025-06-30 11:47:41'),
(116, '2025-06-30', 'icu', 'OPANO OMONDI', 'Jootrh-Nurse ', 6, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, '2025-06-30 11:47:41'),
(117, '2025-06-30', 'cas', 'OPANO OMONDI', 'Jootrh-Nurse ', 8, 4, 4, 3, 4, 4, 4, 4, 4, 4, 4, '2025-06-30 11:47:41'),
(118, '2025-06-30', 'l/wd', 'OPANO OMONDI', 'Jootrh-Nurse ', 19, 4, 4, 3, 3, 4, 4, 4, 4, 4, 14, '2025-06-30 11:47:41'),
(119, '2025-06-30', 'p/natal', 'OPANO OMONDI', 'Jootrh-Nurse ', 52, 4, 4, 3, 3, 3, 3, 33, 3, 4, 4, '2025-06-30 11:47:41'),
(120, '2025-06-30', 'nbu', 'OPANO OMONDI', 'Jootrh-Nurse ', 49, 4, 4, 3, 3, 3, 8, 3, 3, 4, 4, '2025-06-30 11:47:41'),
(121, '2025-06-30', 'w4', 'OPANO OMONDI', 'Jootrh-Nurse ', 60, 4, 4, 7, 3, 3, 3, 3, 3, 4, 4, '2025-06-30 11:47:41'),
(122, '2025-06-30', 'w9', 'OPANO OMONDI', 'Jootrh-Nurse ', 26, 3, 3, 3, 3, 3, 3, 3, 3, 4, 4, '2025-06-30 11:47:41'),
(123, '2025-06-30', 'ortho', 'OPANO OMONDI', 'Jootrh-Nurse ', 50, 3, 13, 3, 3, 3, 3, 3, 3, 4, 4, '2025-06-30 11:47:41'),
(124, '2025-06-30', 'prime care', 'OPANO OMONDI', 'Jootrh-Nurse ', 80, 31, 3, 3, 3, 3, 3, 0, 3, 5, 5, '2025-06-30 11:47:41'),
(125, '2025-06-30', 'renal', 'OPANO OMONDI', 'Jootrh-Nurse ', 17, 3, 33, 3, 3, 3, 3, 3, 3, 3, 3, '2025-06-30 11:47:41'),
(126, '2025-06-30', 'theatre', 'OPANO OMONDI', 'Jootrh-Nurse ', 0, 3, 3, 3, 7, 3, 3, 3, 3, 3, 3, '2025-06-30 11:47:41'),
(127, '2025-07-01', 'wd1', 'OPANO OMONDI', 'Jootrh-Nurse ', 51, 3, 4, 4, 3, 2, 4, 4, 4, 3, 2, '2025-07-01 05:13:50'),
(128, '2025-07-01', 'wd2', 'OPANO OMONDI', 'Jootrh-Nurse ', 55, 2, 2, 2, 1, 2, 2, 2, 2, 2, 2, '2025-07-01 05:13:50'),
(129, '2025-07-01', 'w7A', 'OPANO OMONDI', 'Jootrh-Nurse ', 36, 2, 2, 2, 2, 2, 2, 2, 2, 2, 2, '2025-07-01 05:13:50'),
(130, '2025-07-01', 'w7B', 'OPANO OMONDI', 'Jootrh-Nurse ', 60, 2, 2, 2, 2, 2, 2, 2, 2, 2, 1, '2025-07-01 05:13:50'),
(131, '2025-07-01', 'w8', 'OPANO OMONDI', 'Jootrh-Nurse ', 52, 2, 2, 2, 2, 2, 2, 2, 2, 2, 2, '2025-07-01 05:13:50'),
(132, '2025-07-01', 'obama', 'OPANO OMONDI', 'Jootrh-Nurse ', 80, 2, 2, 2, 2, 2, 2, 2, 2, 2, 2, '2025-07-01 05:13:50'),
(133, '2025-07-01', 'hdu', 'OPANO OMONDI', 'Jootrh-Nurse ', 7, 2, 2, 2, 2, 2, 2, 2, 2, 2, 22, '2025-07-01 05:13:50'),
(134, '2025-07-01', 'icu', 'OPANO OMONDI', 'Jootrh-Nurse ', 6, 2, 2, 2, 2, 2, 2, 2, 2, 2, 2, '2025-07-01 05:13:50'),
(135, '2025-07-01', 'cas', 'OPANO OMONDI', 'Jootrh-Nurse ', 8, 2, 2, 2, 2, 2, 2, 2, 2, 2, 2, '2025-07-01 05:13:50'),
(136, '2025-07-01', 'l/wd', 'OPANO OMONDI', 'Jootrh-Nurse ', 19, 2, 2, 2, 2, 2, 2, 2, 2, 2, 2, '2025-07-01 05:13:50'),
(137, '2025-07-01', 'p/natal', 'OPANO OMONDI', 'Jootrh-Nurse ', 52, 2, 2, 2, 2, 2, 2, 2, 2, 2, 2, '2025-07-01 05:13:50'),
(138, '2025-07-01', 'nbu', 'OPANO OMONDI', 'Jootrh-Nurse ', 49, 2, 2, 2, 2, 2, 2, 2, 2, 2, 2, '2025-07-01 05:13:50'),
(139, '2025-07-01', 'w4', 'OPANO OMONDI', 'Jootrh-Nurse ', 60, 2, 2, 2, 2, 2, 2, 2, 2, 2, 2, '2025-07-01 05:13:50'),
(140, '2025-07-01', 'w9', 'OPANO OMONDI', 'Jootrh-Nurse ', 26, 2, 2, 2, 2, 2, 2, 2, 2, 2, 1, '2025-07-01 05:13:50'),
(141, '2025-07-01', 'ortho', 'OPANO OMONDI', 'Jootrh-Nurse ', 50, 2, 2, 2, 2, 2, 2, 2, 2, 2, 2, '2025-07-01 05:13:50'),
(142, '2025-07-01', 'prime care', 'OPANO OMONDI', 'Jootrh-Nurse ', 80, 2, 2, 2, 2, 2, 2, 2, 2, 2, 1, '2025-07-01 05:13:50'),
(143, '2025-07-01', 'renal', 'OPANO OMONDI', 'Jootrh-Nurse ', 17, 2, 2, 2, 2, 2, 2, 2, 2, 2, 2, '2025-07-01 05:13:50'),
(144, '2025-07-01', 'theatre', 'OPANO OMONDI', 'Jootrh-Nurse ', 1, 2, 2, 2, 2, 2, 2, 2, 2, 2, 2, '2025-07-01 05:13:50'),
(145, '2025-07-05', 'wd1', 'OPANO OMONDI', 'Jootrh-Nurse ', 51, 5, 55, 5, 5, 8, 8, 8, 8, 5, 5, '2025-07-05 10:04:59'),
(146, '2025-07-05', 'wd2', 'OPANO OMONDI', 'Jootrh-Nurse ', 55, 4, 8, 8, 8, 8, 8, 8, 8, 8, 8, '2025-07-05 10:04:59'),
(147, '2025-07-05', 'w7A', 'OPANO OMONDI', 'Jootrh-Nurse ', 36, 8, 7, 8, 7, 4, 7, 8, 5, 8, 8, '2025-07-05 10:04:59'),
(148, '2025-07-05', 'w7B', 'OPANO OMONDI', 'Jootrh-Nurse ', 60, 8, 77, 8, 4, 4, 7, 8, 8, 8, 8, '2025-07-05 10:04:59'),
(149, '2025-07-05', 'w8', 'OPANO OMONDI', 'Jootrh-Nurse ', 52, 2, 8, 4, 4, 4, 7, 46, 5, 8, 8, '2025-07-05 10:04:59'),
(150, '2025-07-05', 'obama', 'OPANO OMONDI', 'Jootrh-Nurse ', 80, 4, 4, 77, 7, 4, 7, 4, 5, 5, 55, '2025-07-05 10:04:59'),
(151, '2025-07-05', 'hdu', 'OPANO OMONDI', 'Jootrh-Nurse ', 7, 7, 7, 0, 7, 4, 7, 4, 8, 8, 8, '2025-07-05 10:04:59'),
(152, '2025-07-05', 'icu', 'OPANO OMONDI', 'Jootrh-Nurse ', 6, 7, 7, 8, 7, 4, 7, 7, 8, 7, 8, '2025-07-05 10:04:59'),
(153, '2025-07-05', 'cas', 'OPANO OMONDI', 'Jootrh-Nurse ', 8, 7, 7, 7, 7, 4, 7, 7, 7, 8, 8, '2025-07-05 10:04:59'),
(154, '2025-07-05', 'l/wd', 'OPANO OMONDI', 'Jootrh-Nurse ', 19, 8, 7, 8, 7, 4, 7, 5, 8, 5, 8, '2025-07-05 10:04:59'),
(155, '2025-07-05', 'p/natal', 'OPANO OMONDI', 'Jootrh-Nurse ', 52, 4, 7, 7, 7, 4, 7, 5, 8, 5, 8, '2025-07-05 10:04:59'),
(156, '2025-07-05', 'nbu', 'OPANO OMONDI', 'Jootrh-Nurse ', 49, 7, 7, 4, 7, 4, 7, 5, 8, 5, 8, '2025-07-05 10:04:59'),
(157, '2025-07-05', 'w4', 'OPANO OMONDI', 'Jootrh-Nurse ', 60, 7, 7, 7, 7, 8, 7, 5, 8, 8, 8, '2025-07-05 10:04:59'),
(158, '2025-07-05', 'w9', 'OPANO OMONDI', 'Jootrh-Nurse ', 26, 8, 7, 7, 7, 7, 7, 4, 4, 21, 4, '2025-07-05 10:04:59'),
(159, '2025-07-05', 'ortho', 'OPANO OMONDI', 'Jootrh-Nurse ', 50, 5, 7, 7, 7, 7, 7, 8, 8, 4, 4, '2025-07-05 10:04:59'),
(160, '2025-07-05', 'prime care', 'OPANO OMONDI', 'Jootrh-Nurse ', 80, 4, 7, 4, 7, 7, 7, 7, 7, 7, 7, '2025-07-05 10:04:59'),
(161, '2025-07-05', 'renal', 'OPANO OMONDI', 'Jootrh-Nurse ', 17, 77, 7, 7, 7, 5, 7, 7, 7, 7, 7, '2025-07-05 10:04:59'),
(162, '2025-07-05', 'theatre', 'OPANO OMONDI', 'Jootrh-Nurse ', 1, 7, 4, 7, 7, 7, 7, 7, 8, 8, 8, '2025-07-05 10:04:59'),
(163, '2025-07-07', 'wd1', 'Isaac Okumu', 'Jootrh-Nurse ', 53, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, '2025-07-07 05:13:24'),
(164, '2025-07-07', 'wd2', 'Isaac Okumu', 'Jootrh-Nurse ', 55, 3, 3, 3, 3, 3, 3, 3, 3, 5, 8, '2025-07-07 05:13:24'),
(165, '2025-07-07', 'w7A', 'Isaac Okumu', 'Jootrh-Nurse ', 36, 3, 3, 3, 3, 3, 3, 3, 3, 2, 2, '2025-07-07 05:13:24'),
(166, '2025-07-07', 'w7B', 'Isaac Okumu', 'Jootrh-Nurse ', 60, 3, 3, 3, 3, 3, 3, 3, 3, 3, 6, '2025-07-07 05:13:24'),
(167, '2025-07-07', 'w8', 'Isaac Okumu', 'Jootrh-Nurse ', 52, 3, 3, 3, 3, 3, 3, 3, 3, 2, 3, '2025-07-07 05:13:24'),
(168, '2025-07-07', 'obama', 'Isaac Okumu', 'Jootrh-Nurse ', 80, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, '2025-07-07 05:13:24'),
(169, '2025-07-07', 'hdu', 'Isaac Okumu', 'Jootrh-Nurse ', 7, 3, 3, 3, 3, 3, 3, 3, 3, 3, 5, '2025-07-07 05:13:24'),
(170, '2025-07-07', 'icu', 'Isaac Okumu', 'Jootrh-Nurse ', 6, 3, 3, 3, 3, 3, 3, 3, 3, 2, 5, '2025-07-07 05:13:24'),
(171, '2025-07-07', 'cas', 'Isaac Okumu', 'Jootrh-Nurse ', 8, 3, 3, 3, 3, 3, 3, 3, 3, 56, 6, '2025-07-07 05:13:24'),
(172, '2025-07-07', 'l/wd', 'Isaac Okumu', 'Jootrh-Nurse ', 19, 3, 3, 3, 3, 3, 3, 3, 3, 5, 5, '2025-07-07 05:13:24'),
(173, '2025-07-07', 'p/natal', 'Isaac Okumu', 'Jootrh-Nurse ', 52, 3, 3, 3, 3, 3, 3, 3, 3, 8, 9, '2025-07-07 05:13:24'),
(174, '2025-07-07', 'nbu', 'Isaac Okumu', 'Jootrh-Nurse ', 49, 3, 3, 3, 3, 3, 3, 3, 3, 5, 8, '2025-07-07 05:13:24'),
(175, '2025-07-07', 'w4', 'Isaac Okumu', 'Jootrh-Nurse ', 60, 3, 3, 3, 3, 2, 3, 3, 3, 9, 6, '2025-07-07 05:13:24'),
(176, '2025-07-07', 'w9', 'Isaac Okumu', 'Jootrh-Nurse ', 26, 3, 3, 3, 3, 3, 3, 3, 3, 5, 9, '2025-07-07 05:13:24'),
(177, '2025-07-07', 'ortho', 'Isaac Okumu', 'Jootrh-Nurse ', 50, 3, 3, 3, 3, 3, 3, 3, 3, 2, 5, '2025-07-07 05:13:24'),
(178, '2025-07-07', 'prime care', 'Isaac Okumu', 'Jootrh-Nurse ', 80, 3, 3, 3, 3, 3, 3, 3, 3, 6, 6, '2025-07-07 05:13:24'),
(179, '2025-07-07', 'renal', 'Isaac Okumu', 'Jootrh-Nurse ', 17, 3, 3, 3, 3, 3, 3, 3, 3, 5, 9, '2025-07-07 05:13:24'),
(180, '2025-07-07', 'theatre', 'Isaac Okumu', 'Jootrh-Nurse ', 2, 3, 3, 3, 33, 3, 3, 3, 3, 8, 9, '2025-07-07 05:13:24'),
(181, '2025-07-08', 'Ortho Ward', 'OPANO OMONDI', 'Jootrh-Nurse ', 45, 4, 4, 44, 44, 5, 5, 5, 5, 5, 5, '2025-07-08 19:26:26'),
(182, '2025-07-08', 'ward1', 'OPANO OMONDI', 'Jootrh-Nurse ', 61, 4, 0, 5, 55, 5, 5, 1, 5, 5, 5, '2025-07-08 19:26:26'),
(183, '2025-07-08', 'ward2', 'OPANO OMONDI', 'Jootrh-Nurse ', 56, 4, 5, 0, 5, 5, 5, 5, 5, 5, 5, '2025-07-08 19:26:26'),
(184, '2025-07-08', 'Ward9', 'OPANO OMONDI', 'Jootrh-Nurse ', 67, 4, 5, 5, 5, 5, 5, 5, 5, 5, 5, '2025-07-08 19:26:26'),
(185, '2025-07-10', 'CAS', 'OPANO OMONDI', '', 8, 4, 4, 4, 4, 4, 4, 4, 4, 4, 3, '2025-07-10 08:38:17'),
(186, '2025-07-10', 'HDU', 'OPANO OMONDI', '', 7, 4, 4, 4, 4, 4, 4, 4, 4, 4, 3, '2025-07-10 08:38:17'),
(187, '2025-07-10', 'ICU', 'OPANO OMONDI', '', 6, 4, 4, 4, 4, 4, 4, 4, 4, 17, 3, '2025-07-10 08:38:17'),
(188, '2025-07-10', 'L/WD', 'OPANO OMONDI', '', 19, 3, 3, 4, 4, 4, 4, 4, 4, 4, 4, '2025-07-10 08:38:17'),
(189, '2025-07-10', 'NBU', 'OPANO OMONDI', '', 49, 3, 3, 4, 4, 4, 4, 4, 4, 4, 4, '2025-07-10 08:38:17'),
(190, '2025-07-10', 'Neuro/Ortho', 'OPANO OMONDI', '', 50, 3, 3, 4, 4, 4, 15, 4, 4, 4, 4, '2025-07-10 08:38:17'),
(191, '2025-07-10', 'Obama', 'OPANO OMONDI', '', 80, 3, 3, 4, 4, 4, 4, 4, 4, 4, 4, '2025-07-10 08:38:17'),
(192, '2025-07-10', 'P/Natal', 'OPANO OMONDI', '', 52, 9, 3, 6, 4, 4, 44, 4, 4, 4, 4, '2025-07-10 08:38:17'),
(193, '2025-07-10', 'Prime Care', 'OPANO OMONDI', '', 80, 6, 6, 6, 4, 4, 4, 4, 4, 4, 4, '2025-07-10 08:38:17'),
(194, '2025-07-10', 'Renal', 'OPANO OMONDI', '', 17, 6, 6, 4, 4, 4, 4, 4, 4, 4, 4, '2025-07-10 08:38:17'),
(195, '2025-07-10', 'Theatre', 'OPANO OMONDI', '', 0, 12, 6, 4, 4, 1, 44, 4, 4, 4, 4, '2025-07-10 08:38:17'),
(196, '2025-07-10', 'Ward1', 'OPANO OMONDI', '', 51, 9, 4, 4, 4, 4, 4, 4, 4, 4, 4, '2025-07-10 08:38:17'),
(197, '2025-07-10', 'Ward2', 'OPANO OMONDI', '', 55, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, '2025-07-10 08:38:17'),
(198, '2025-07-10', 'Ward4', 'OPANO OMONDI', '', 60, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, '2025-07-10 08:38:17'),
(199, '2025-07-10', 'Ward7', 'OPANO OMONDI', '', 60, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, '2025-07-10 08:38:17'),
(200, '2025-07-10', 'Ward7 Annex', 'OPANO OMONDI', '', 36, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, '2025-07-10 08:38:17'),
(201, '2025-07-10', 'Ward8', 'OPANO OMONDI', '', 52, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, '2025-07-10 08:38:17'),
(202, '2025-07-10', 'Ward9', 'OPANO OMONDI', '', 26, 4, 4, 4, 4, 4, 4, 4, 4, 4, 4, '2025-07-10 08:38:17');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_privileges`
--
ALTER TABLE `admin_privileges`
  ADD PRIMARY KEY (`admin_id`,`privilege_id`),
  ADD KEY `privilege_id` (`privilege_id`);

--
-- Indexes for table `admission_report`
--
ALTER TABLE `admission_report`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `asset_transfers`
--
ALTER TABLE `asset_transfers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attachment_applications`
--
ALTER TABLE `attachment_applications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tracking_token` (`tracking_token`);

--
-- Indexes for table `borrowed_items`
--
ALTER TABLE `borrowed_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `borrow_code` (`borrow_code`),
  ADD KEY `fk_borrowed_item` (`item_id`);

--
-- Indexes for table `clinic_bookings`
--
ALTER TABLE `clinic_bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_patient_booking` (`patient_id`,`booking_date`);

--
-- Indexes for table `clinic_capacity`
--
ALTER TABLE `clinic_capacity`
  ADD PRIMARY KEY (`id`),
  ADD KEY `department_id` (`department_id`);

--
-- Indexes for table `clinic_staff_assignment`
--
ALTER TABLE `clinic_staff_assignment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `department_id` (`department_id`),
  ADD KEY `client_id` (`client_id`);

--
-- Indexes for table `deaths_register`
--
ALTER TABLE `deaths_register`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `patient_no` (`patient_no`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`),
  ADD UNIQUE KEY `unique_department_name` (`name`);

--
-- Indexes for table `department_capacity`
--
ALTER TABLE `department_capacity`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_department` (`department_id`);

--
-- Indexes for table `eticket_transactions`
--
ALTER TABLE `eticket_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reference` (`reference`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `event_tickets`
--
ALTER TABLE `event_tickets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `feedback_reminders`
--
ALTER TABLE `feedback_reminders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hospital_branches`
--
ALTER TABLE `hospital_branches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `branch_name` (`branch_name`);

--
-- Indexes for table `ib_acc_types`
--
ALTER TABLE `ib_acc_types`
  ADD PRIMARY KEY (`acctype_id`);

--
-- Indexes for table `ib_admin`
--
ALTER TABLE `ib_admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `ib_bankaccounts`
--
ALTER TABLE `ib_bankaccounts`
  ADD PRIMARY KEY (`account_id`);

--
-- Indexes for table `ib_clients`
--
ALTER TABLE `ib_clients`
  ADD PRIMARY KEY (`client_id`);

--
-- Indexes for table `ib_loans`
--
ALTER TABLE `ib_loans`
  ADD PRIMARY KEY (`ln_id`);

--
-- Indexes for table `ib_login_logs`
--
ALTER TABLE `ib_login_logs`
  ADD PRIMARY KEY (`log_id`);

--
-- Indexes for table `ib_notifications`
--
ALTER TABLE `ib_notifications`
  ADD PRIMARY KEY (`notification_id`);

--
-- Indexes for table `ib_staff`
--
ALTER TABLE `ib_staff`
  ADD PRIMARY KEY (`staff_id`);

--
-- Indexes for table `ib_systemsettings`
--
ALTER TABLE `ib_systemsettings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ib_transactions`
--
ALTER TABLE `ib_transactions`
  ADD PRIMARY KEY (`tr_id`);

--
-- Indexes for table `ict_assets`
--
ALTER TABLE `ict_assets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `issues_items`
--
ALTER TABLE `issues_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_irq_number` (`irq_number`),
  ADD KEY `idx_issue_item` (`item_id`),
  ADD KEY `idx_issue_date` (`issue_date`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `medical_social_assessments`
--
ALTER TABLE `medical_social_assessments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mortality_review`
--
ALTER TABLE `mortality_review`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `out_patient_daily_summary`
--
ALTER TABLE `out_patient_daily_summary`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `out_patient_rebooked`
--
ALTER TABLE `out_patient_rebooked`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_token` (`token`),
  ADD KEY `token` (`token`);

--
-- Indexes for table `patient_feedback`
--
ALTER TABLE `patient_feedback`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`);

--
-- Indexes for table `patient_reports`
--
ALTER TABLE `patient_reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `privileges`
--
ALTER TABLE `privileges`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `psychosocial`
--
ALTER TABLE `psychosocial`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `psychosocial_notes`
--
ALTER TABLE `psychosocial_notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`);

--
-- Indexes for table `register_patient`
--
ALTER TABLE `register_patient`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `service_categories`
--
ALTER TABLE `service_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `sha_claims`
--
ALTER TABLE `sha_claims`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sha_late_notifications`
--
ALTER TABLE `sha_late_notifications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ip_no` (`ip_no`);

--
-- Indexes for table `store_items`
--
ALTER TABLE `store_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `surgeons`
--
ALTER TABLE `surgeons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `number` (`number`);

--
-- Indexes for table `surgical_reports`
--
ALTER TABLE `surgical_reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `theatre_bookings`
--
ALTER TABLE `theatre_bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `patient_source` (`patient_source`);

--
-- Indexes for table `theatre_services`
--
ALTER TABLE `theatre_services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `ticket_sales`
--
ALTER TABLE `ticket_sales`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ticket_types`
--
ALTER TABLE `ticket_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ticket_code` (`ticket_code`);

--
-- Indexes for table `user_privileges`
--
ALTER TABLE `user_privileges`
  ADD PRIMARY KEY (`id`),
  ADD KEY `privilege_id` (`privilege_id`);

--
-- Indexes for table `ward_bed_capacity`
--
ALTER TABLE `ward_bed_capacity`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ward_daily_stats`
--
ALTER TABLE `ward_daily_stats`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admission_report`
--
ALTER TABLE `admission_report`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `asset_transfers`
--
ALTER TABLE `asset_transfers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `attachment_applications`
--
ALTER TABLE `attachment_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `borrowed_items`
--
ALTER TABLE `borrowed_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `clinic_bookings`
--
ALTER TABLE `clinic_bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=398;

--
-- AUTO_INCREMENT for table `clinic_capacity`
--
ALTER TABLE `clinic_capacity`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `clinic_staff_assignment`
--
ALTER TABLE `clinic_staff_assignment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `deaths_register`
--
ALTER TABLE `deaths_register`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `department_capacity`
--
ALTER TABLE `department_capacity`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `eticket_transactions`
--
ALTER TABLE `eticket_transactions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=154;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `event_tickets`
--
ALTER TABLE `event_tickets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `hospital_branches`
--
ALTER TABLE `hospital_branches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ib_acc_types`
--
ALTER TABLE `ib_acc_types`
  MODIFY `acctype_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `ib_admin`
--
ALTER TABLE `ib_admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `ib_bankaccounts`
--
ALTER TABLE `ib_bankaccounts`
  MODIFY `account_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `ib_clients`
--
ALTER TABLE `ib_clients`
  MODIFY `client_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `ib_loans`
--
ALTER TABLE `ib_loans`
  MODIFY `ln_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ib_login_logs`
--
ALTER TABLE `ib_login_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ib_notifications`
--
ALTER TABLE `ib_notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ib_staff`
--
ALTER TABLE `ib_staff`
  MODIFY `staff_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ib_systemsettings`
--
ALTER TABLE `ib_systemsettings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ib_transactions`
--
ALTER TABLE `ib_transactions`
  MODIFY `tr_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ict_assets`
--
ALTER TABLE `ict_assets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `issues_items`
--
ALTER TABLE `issues_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `medical_social_assessments`
--
ALTER TABLE `medical_social_assessments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `mortality_review`
--
ALTER TABLE `mortality_review`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `out_patient_daily_summary`
--
ALTER TABLE `out_patient_daily_summary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `out_patient_rebooked`
--
ALTER TABLE `out_patient_rebooked`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `patient_feedback`
--
ALTER TABLE `patient_feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=358;

--
-- AUTO_INCREMENT for table `patient_reports`
--
ALTER TABLE `patient_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `privileges`
--
ALTER TABLE `privileges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=123;

--
-- AUTO_INCREMENT for table `psychosocial`
--
ALTER TABLE `psychosocial`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `psychosocial_notes`
--
ALTER TABLE `psychosocial_notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `register_patient`
--
ALTER TABLE `register_patient`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `service_categories`
--
ALTER TABLE `service_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `sha_claims`
--
ALTER TABLE `sha_claims`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sha_late_notifications`
--
ALTER TABLE `sha_late_notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `store_items`
--
ALTER TABLE `store_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `surgeons`
--
ALTER TABLE `surgeons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `surgical_reports`
--
ALTER TABLE `surgical_reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `theatre_bookings`
--
ALTER TABLE `theatre_bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `theatre_services`
--
ALTER TABLE `theatre_services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ticket_sales`
--
ALTER TABLE `ticket_sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ticket_types`
--
ALTER TABLE `ticket_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user_privileges`
--
ALTER TABLE `user_privileges`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=975;

--
-- AUTO_INCREMENT for table `ward_bed_capacity`
--
ALTER TABLE `ward_bed_capacity`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=206;

--
-- AUTO_INCREMENT for table `ward_daily_stats`
--
ALTER TABLE `ward_daily_stats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=203;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_privileges`
--
ALTER TABLE `admin_privileges`
  ADD CONSTRAINT `admin_privileges_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `ib_admin` (`admin_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `admin_privileges_ibfk_2` FOREIGN KEY (`privilege_id`) REFERENCES `privileges` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `borrowed_items`
--
ALTER TABLE `borrowed_items`
  ADD CONSTRAINT `fk_borrowed_item` FOREIGN KEY (`item_id`) REFERENCES `ict_assets` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `clinic_capacity`
--
ALTER TABLE `clinic_capacity`
  ADD CONSTRAINT `clinic_capacity_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `clinic_staff_assignment`
--
ALTER TABLE `clinic_staff_assignment`
  ADD CONSTRAINT `clinic_staff_assignment_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `clinic_staff_assignment_ibfk_2` FOREIGN KEY (`client_id`) REFERENCES `ib_clients` (`client_id`) ON DELETE CASCADE;

--
-- Constraints for table `department_capacity`
--
ALTER TABLE `department_capacity`
  ADD CONSTRAINT `fk_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `event_tickets`
--
ALTER TABLE `event_tickets`
  ADD CONSTRAINT `event_tickets_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `issues_items`
--
ALTER TABLE `issues_items`
  ADD CONSTRAINT `fk_issue_item` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `psychosocial_notes`
--
ALTER TABLE `psychosocial_notes`
  ADD CONSTRAINT `psychosocial_notes_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `register_patient` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `theatre_bookings`
--
ALTER TABLE `theatre_bookings`
  ADD CONSTRAINT `theatre_bookings_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `clinic_bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `theatre_bookings_ibfk_2` FOREIGN KEY (`patient_source`) REFERENCES `departments` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `user_privileges`
--
ALTER TABLE `user_privileges`
  ADD CONSTRAINT `user_privileges_ibfk_1` FOREIGN KEY (`privilege_id`) REFERENCES `privileges` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
