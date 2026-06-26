-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 22, 2025 at 10:31 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bu-gad`
--

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE `activities` (
  `activity_id` char(36) NOT NULL,
  `date_start` date NOT NULL,
  `date_end` date NOT NULL,
  `time_start` time NOT NULL,
  `time_end` time NOT NULL,
  `location` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `full_content` longtext NOT NULL,
  `qr_code_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`qr_code_ids`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activities`
--

INSERT INTO `activities` (`activity_id`, `date_start`, `date_end`, `time_start`, `time_end`, `location`, `title`, `description`, `full_content`, `qr_code_ids`, `created_at`, `updated_at`, `deleted_at`) VALUES
('a04a0126-cfeb-4431-a812-54bf2833788f', '2025-11-18', '2025-11-19', '10:28:00', '13:30:00', 'BUP Gymnasium', 'Gender Sensitivity Orientation Seminar for Freshies and Seniors', 'To raise awareness on gender equality and sensitivity, equip students with knowledge to promote respectful and inclusive interactions, and empower them as advocates of gender equality.', '<p><b>Purpose:</b>&nbsp;To raise awareness on gender equality and sensitivity, equip students with knowledge to promote respectful and inclusive interactions, and empower them as advocates of gender equality.</p><p><br></p><p><b>Objectives:</b></p><ol><li>Raise awareness on gender equality and sensitivity.</li><li>Recognize and address gender stereotypes in academic and social settings.</li><li>Promote respectful, inclusive, and safe environments on campus.</li><li>Empower students to advocate for gender equality in their communities.</li></ol><p><b>Notes / Reminders:</b></p><ul><li>Proper school attire required.</li><li>Bring notebooks and pens for notes and activities.</li><li>Active participation encouraged.</li><li>Certificates of Participation will be awarded.</li></ul>', '[\"95230490-0e17-47f1-97b8-332c1ac47247\"]', '2025-11-06 10:44:33', '2025-11-07 23:20:08', NULL),
('a04afba3-7ccf-4240-9dac-879605481138', '2025-11-08', '2025-11-08', '09:00:00', '15:00:00', 'BUP Gymnasium', 'Intersex Awareness Day', 'To promote understanding, inclusion, and respect for intersex individuals, raise awareness about intersex rights and experiences, and empower students to become advocates for equality and body diversity.', '<p><b>Purpose</b>:\r\nTo promote understanding, inclusion, and respect for intersex individuals, raise awareness about intersex rights and experiences, and empower students to become advocates for equality and body diversity.</p><p><b><br></b></p><p><b>Objectives:</b></p><p>\r\n\r\nIncrease awareness about what it means to be intersex.\r\n\r\nBreak stereotypes and misconceptions about intersex individuals.\r\n\r\nPromote acceptance and inclusivity within the campus community.\r\n\r\nEncourage reflection on gender diversity and human rights.</p><p><br></p><p><b>Proposed Activities:\r\n</b></p><p>1. Opening Program: Welcome remarks and introduction to Intersex Awareness Day. </p><p>2. Educational Talk: Discussion on intersex identities, rights, and inclusion.</p><p>3. Wall of Inclusion: Participants write supportive messages for intersex awareness.</p><p>4. Creative Expression Activity: Art or poster-making on the theme “Every Body is Beautiful.” 5. Commitment Pledge: Participants sign a collective pledge to promote inclusivity and respect.</p><p><br></p><p><b>Notes / Reminders:</b>\r\n</p><ul><li>\r\nWear something yellow 💛 or purple 💜 to show support.</li><li>\r\n\r\nBring art materials (markers, paper, ribbons) for creative activities.\r\n</li><li>\r\nActive participation is encouraged during discussions and group sharing.</li><li>Certificates of Participation will be awarded.<br></li></ul><p><br></p>', '[\"987b0fdd-d499-4adf-af16-604f4714a2e9\"]', '2025-11-06 22:24:58', '2025-11-07 23:36:11', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `a_id` char(36) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `full_content` longtext NOT NULL,
  `attachments` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`attachments`)),
  `cover_image` varchar(255) NOT NULL DEFAULT 'announcements/default.jpg',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`a_id`, `title`, `description`, `full_content`, `attachments`, `cover_image`, `created_at`, `updated_at`, `deleted_at`) VALUES
('a04d22dd-c8f2-4e3f-8c39-2e2aa0aad736', 'Volunteer Hunt 2025', '“Uniting for Transformation, Inclusivity, Equality, and Women Empowerment” 🕷️', '<p><i>“Uniting for Transformation, Inclusivity, Equality, and Women Empowerment” </i>🕷️</p><p><br></p><p>\r\n\r\nA gathering of ghouls, beasts, and brilliance —\r\nwhere every monster finds their place, and every voice sparks change. ✨</p><p><b><br></b></p><p><b>\r\n\r\n📝 Registration is Now Open!\r\n</b></p><p>📅 October 13 – October 18, 2025\r\n🔗</p><p> Register here: https://forms.gle/JjDje7nzq3cWkYQ89\r\n</p><p>\r\n📸 You may also scan the QR code below.\r\n</p><p><br></p><p>\r\n💫 Be Yourself. Be Unique. Be on a Committee.\r\nJoin the hunt and become part of something electrifying —\r\nbecause even in the dark, leaders shine the brightest. 💀<br></p>', '[{\"filename\":\"7e28c3fc-0af0-4e9f-afd6-a8b203cb9cab_1762531902.webp\",\"filesize\":352856,\"filepath\":\"announcements\\/attachments\\/7e28c3fc-0af0-4e9f-afd6-a8b203cb9cab_1762531902.webp\",\"type\":\"image\"},{\"filename\":\"e21b6d5d-7e74-4639-a79a-1f1ef9119176_1762531902.webp\",\"filesize\":319958,\"filepath\":\"announcements\\/attachments\\/e21b6d5d-7e74-4639-a79a-1f1ef9119176_1762531902.webp\",\"type\":\"image\"},{\"filename\":\"1dabb8ca-e7b7-4eac-97c6-ce16fefd3f55_1762531903.webp\",\"filesize\":348722,\"filepath\":\"announcements\\/attachments\\/1dabb8ca-e7b7-4eac-97c6-ce16fefd3f55_1762531903.webp\",\"type\":\"image\"},{\"filename\":\"4dae0038-9e7a-4b5a-88cb-b253b95cc1c8_1762531903.webp\",\"filesize\":356540,\"filepath\":\"announcements\\/attachments\\/4dae0038-9e7a-4b5a-88cb-b253b95cc1c8_1762531903.webp\",\"type\":\"image\"},{\"filename\":\"b6f79104-6900-4f93-8ab3-4ff839dca4fa_1762531904.webp\",\"filesize\":351208,\"filepath\":\"announcements\\/attachments\\/b6f79104-6900-4f93-8ab3-4ff839dca4fa_1762531904.webp\",\"type\":\"image\"},{\"filename\":\"be2355bd-f18b-4a45-9b4c-9d5088e52ddf_1762531904.webp\",\"filesize\":337564,\"filepath\":\"announcements\\/attachments\\/be2355bd-f18b-4a45-9b4c-9d5088e52ddf_1762531904.webp\",\"type\":\"image\"},{\"filename\":\"85cbff7c-28b3-42c6-b782-d75185500642_1762531905.webp\",\"filesize\":348172,\"filepath\":\"announcements\\/attachments\\/85cbff7c-28b3-42c6-b782-d75185500642_1762531905.webp\",\"type\":\"image\"},{\"filename\":\"50734830-e149-4ed2-a176-ebcdc0071a5c_1762531906.webp\",\"filesize\":303842,\"filepath\":\"announcements\\/attachments\\/50734830-e149-4ed2-a176-ebcdc0071a5c_1762531906.webp\",\"type\":\"image\"},{\"filename\":\"eca870e0-9243-4510-8dcb-da7bb2005a28_1762531906.webp\",\"filesize\":143452,\"filepath\":\"announcements\\/attachments\\/eca870e0-9243-4510-8dcb-da7bb2005a28_1762531906.webp\",\"type\":\"image\"}]', 'announcements/101872e7-822c-4288-a8b6-671af62141dc_1762531573.webp', '2025-11-08 00:06:18', '2025-11-08 00:11:46', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chats`
--

CREATE TABLE `chats` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ch_id` char(36) NOT NULL,
  `sender_id` char(36) NOT NULL,
  `receiver_id` char(36) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `c_id` char(36) NOT NULL,
  `user_id` char(36) NOT NULL,
  `reason` text NOT NULL,
  `regarding` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`regarding`)),
  `person_reported` varchar(255) NOT NULL,
  `status` enum('Pending','Resolved','On-Process') NOT NULL DEFAULT 'Pending',
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `complaint_proofs`
--

CREATE TABLE `complaint_proofs` (
  `cp_id` char(36) NOT NULL,
  `c_id` char(36) NOT NULL,
  `type` enum('image','video') NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_size` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contents`
--

CREATE TABLE `contents` (
  `c_id` char(36) NOT NULL,
  `page` enum('Home','About','Contact','Sage','Research','Terms') NOT NULL,
  `section` varchar(255) DEFAULT NULL,
  `value` longtext DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contents`
--

INSERT INTO `contents` (`c_id`, `page`, `section`, `value`, `order`, `created_at`, `updated_at`) VALUES
('04c9dfee-c4bc-4ee8-bf2a-026d428bb97f', 'About', 'Organization', 'Organization Chart', 7, '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('10607b30-b8bb-4a4d-abd5-ed3e3efa2757', 'Sage', 'Organization', 'A committed collective of advocates dedicated to promoting gender equality, empowerment, and inclusive development. Through collaboration and compassion, we strive to create spaces where every voice is valued and every individual can thrive.', 6, '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('1d642e5e-c3f4-4860-997b-239eabed7238', 'About', 'Dean', 'Dean Photo', 11, '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('1da9b5c8-383d-4ca6-b6e4-8fd0e146e567', 'Contact', 'Address', 'Centro Occidental, Polangui Rd, Polangui, 4506 Albay', 3, '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('34ae5c04-2452-452d-b480-58e98cdc6150', 'About', 'Agenda', 'BU-GAD Agenda', 6, '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('493d2589-da63-4da5-9931-61538f3b8412', 'About', 'Coordinator', 'As the GAD Coordinator, I uphold the vision of the BU Center for Gender and Development to foster a safe, inclusive, and gender-responsive academic community, where every individual is valued and empowered. Guided by our mission, we remain committed to integrating gender and development principles into all programs of the university ensuring that equity, respect, and inclusivity are not just ideals, but living practices that shape our learners, our leaders, and our shared future.', 13, '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('5455eb73-fe0a-449c-a06a-7e70a877dabf', 'About', 'Dean', 'Mary Joy B. Catangui, Ed. D', 9, '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('64293571-1f08-4b4f-8096-b3dc7adefe8f', 'About', 'Goals', 'To mainstream gender equality principles and perspectives in instruction, student services, research and extension;* To develop and implement plans, programs, and activities (PPAs) that will advance gender equality in the University;* To promote GAD sensitivity and awareness within Bicol University through trainings, workshops and seminars;* To integrate the principle of gender equality in the conduct of research and in the delivery of extension services to the community;* To establish sustainable partnerships and foster cooperation with networks and advocates within and outside of Bicol University to promote a gender responsive society.', 3, '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('64b56b7f-bd97-4838-b641-34d1cad9c99b', 'Sage', 'Vision', 'Vision', 3, '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('6bc6f8db-292b-4435-b0f7-052d73ab8619', 'Home', 'Hero', 'Building Inclusive Futures* Empowering Every Voices* Promoting Equity & Opportunity* Creating a Better Tomorrow* Fostering Leadership and Growth', 2, '2025-11-06 08:37:05', '2025-11-08 00:13:27'),
('6c5af50d-9a72-447e-ae1a-d3c8b7e0088d', 'Home', 'Hero', 'Gender and Development', 1, '2025-11-06 08:37:05', '2025-11-08 00:13:27'),
('735ab412-accf-4b64-ba66-06853a94d9ef', 'About', 'Coordinator', 'Marvin U. Velacruz', 12, '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('75c23b9d-9535-427c-b06e-d8e25eb17344', 'About', 'Vision', 'The BU Center for Gender and Development envisions a safe, inclusive and gender responsive academic community.', 2, '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('7e1ac254-0ca1-4bdf-bc86-25344ccfe39e', 'About', 'Mandates', 'Convention on the Elimination of all Forms of Discrimination Against Women (CEDAW)* Beijing Platform for Action (BPFA)* Republic Act No. 9710 (Magna Carta of Women) and its Implementing Rules and Regulations* Joint Circular No. 2012-01 from the Philippine Commission on Women, National Economic and Development Authority and the Department of Budget and Management: Annual Planning and Budgeting Guidelines* CHED Memorandum No 1, Series of 2015* Civil Service Commission Resolution No. 01-0940: Administrative Disciplinary Rules on Sexual Harassment Cases', 5, '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('89c10399-9571-4a41-a16f-7c4b8202966c', 'Sage', 'Mission', 'Mission', 1, '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('8f618231-1ab1-47ab-8de1-66d7e672115d', 'Terms', 'Terms', 'By filling out this form, you grant the Bicol University Polangui GAD permission to process, store, and view the information you provide. To the best of your knowledge and abilities, you hereby declare that the information given in this form is genuine, factual, and right. Only the BU Polangui GAD publishes and manages this form.\r\n\r\nPlease be assured that your concerns about personal privacy are handled with caution and secrecy. We are devoted to safeguarding your personal information and preserving your right to privacy as required by RA 1 0173 or the Data Privacy Act of 2012. Any confidential details you give to us is never leased or shared with a third party.\r\n\r\nYou are also giving consent/permission to BU Polangui GAD to contact you for possible appropriate or legal action or investigation.\r\n\r\nThank you!', 1, '2025-11-06 08:37:05', '2025-11-06 08:54:38'),
('919c592d-fbed-4592-976a-676df80c355a', 'About', 'Awards and Recognition', 'Award and Recognition is more than a celebration of achievements - it is a tribute to the hard work, resilience, and dedication of our awardees who embody the values of excellence, service, and leadership; may this recognition remind us that every effort, no matter how small, creates ripples of inspiration, and may it encourage everyone to keep striving for growth, not only for personal success but also for the betterment of our community and society.', 8, '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('9addd14f-6b5e-4650-a927-5c1d91a213ba', 'Contact', 'Email', 'bupolangui.gad@bicol-u.edu.ph', 2, '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('b72adcb2-b6cc-4e1e-86e6-5cf89d30f477', 'Home', 'Hero', 'At Bicol University Polangui Campus, we believe that gender equality is fundamental to education, leadership, and community growth. Our Gender and Development (GAD) Program is committed to fostering an inclusive, respectful, and safe learning environment where everyone regardless of gender can thrive and reach their full potential.', 3, '2025-11-06 08:37:05', '2025-11-08 00:13:27'),
('bdf98257-c853-4312-8db5-50ddc5aec480', 'About', 'Coordinator', 'Coordinator Photo', 14, '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('c85ea702-4148-4693-9598-a1fd4b5fd080', 'About', 'Mission', 'The BU Center for Gender and Development commits to mainstreaming gender and development in all programs of the university.', 1, '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('ca21a3e9-503f-4d53-b21c-d12388c63009', 'About', 'Dean', 'At Bicol University, we believe that true success is measured not only by academic excellence but by the strength of the values we uphold; may each of you strive to lead with wisdom, build your character with integrity, serve others with compassion, and embody the spirit of our university’s pillars, for in doing so, you do not just prepare for a career you prepare to make a lasting difference in the world.', 10, '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('d059bd6c-84f5-487b-a244-2a326ea43bf2', 'Sage', 'Organization', 'Our Members', 5, '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('d7433743-8234-419b-a907-a04d84f994d3', 'Sage', 'Vision', 'A just, inclusive, and gender-equal Bicol University where every student is empowered to live freely, express authentically, and thrive without fear of discrimination.', 4, '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('d95daea4-2a55-4f52-b89a-acf6505a8a07', 'Sage', 'Mission', 'The Bicol University Student Alliance for Gender Equality (BU SAGE) is committed to fostering a student-led movement that champions gender equality, inclusivity, and diversity. It seeks to educate the university community on gender rights and related issues, advocate for policies and practices that protect and uplift marginalized genders, and create safe spaces for dialogue, support, and empowerment. Through collective action and meaningful engagement, BU SAGE aims to cultivate a culture of respect, equity, and justice within and beyond the university.', 2, '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('e6116a51-9ac3-4584-a28b-c13182ba5ef8', 'Contact', 'Phone', '09616395754', 1, '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('eb82aa74-b67e-4856-9979-c385f72981ff', 'About', 'Objectives', 'Advocate for awareness and gender mainstreaming on development and influence gender and development policies.* Develop and implement plans, programs and activities that will advance the GAD perspective across colleges/unit and clienteles of the university;* Disseminate information on gender and development issues and women empowerment at all levels;* Initiate the integration of gender concepts in the academic curricula;* Enhance research and extension on gender and development programs and projects;* Function as a channel and coordination mechanism for funding of the gender and development activities of the university; and* Access fund sourcing windows to finance the conduct of gender and development research and extension programs, projects and activities.', 4, '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('f50dd456-86a5-4772-ab1a-98693ee1bfa7', 'Contact', 'Facebook', 'https://www.facebook.com/profile.php?id=61580614155058', 4, '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('f79d71d4-c7cf-44b0-8674-7ae1f3693336', 'Sage', 'Organization', 'Organization Chart', 7, '2025-11-06 08:37:05', '2025-11-06 08:37:05');

-- --------------------------------------------------------

--
-- Table structure for table `contents_attachments`
--

CREATE TABLE `contents_attachments` (
  `ca_id` char(36) NOT NULL,
  `c_id` char(36) NOT NULL,
  `attachment` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contents_attachments`
--

INSERT INTO `contents_attachments` (`ca_id`, `c_id`, `attachment`, `created_at`, `updated_at`) VALUES
('075195a0-a42e-4341-a900-b176b3a4297e', '1d642e5e-c3f4-4860-997b-239eabed7238', 'others/dean.webp', '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('1b1f22e6-0d54-4f1a-be91-9ee84dcb5ab1', 'f79d71d4-c7cf-44b0-8674-7ae1f3693336', 'others/organization-3.webp', '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('3f97cb57-4d8a-4c2c-b687-55e1057aaa0f', '04c9dfee-c4bc-4ee8-bf2a-026d428bb97f', 'others/organization-1.webp', '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('428b2f21-4361-4de2-b565-1648e018aa42', '919c592d-fbed-4592-976a-676df80c355a', 'awards/awards-1.jpg', '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('800d964a-bf0d-4552-9e1b-b95e9f0cfa69', '04c9dfee-c4bc-4ee8-bf2a-026d428bb97f', 'others/organization-2.webp', '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('db8a9ff8-1e67-4a6a-858a-8c2c72dab047', '919c592d-fbed-4592-976a-676df80c355a', 'awards/awards-4.jpg', '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('e9fcb656-d9e2-40cc-8640-651b60e892a4', '34ae5c04-2452-452d-b480-58e98cdc6150', 'others/agenda.pdf', '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('f0946e82-bb5d-432d-908e-d04dc01a212c', '919c592d-fbed-4592-976a-676df80c355a', 'awards/awards-3.jpg', '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('fc10d6e4-5f60-49b7-b3fd-08464ecdb5d9', 'bdf98257-c853-4312-8db5-50ddc5aec480', 'others/coordinator.webp', '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('fc2272f9-102a-4494-8e69-c2c85825a98b', '919c592d-fbed-4592-976a-676df80c355a', 'awards/awards-2.jpg', '2025-11-06 08:37:05', '2025-11-06 08:37:05');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `files`
--

CREATE TABLE `files` (
  `file_id` char(36) NOT NULL,
  `folder_id` char(36) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_type` varchar(255) DEFAULT NULL,
  `file_size` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `files`
--

INSERT INTO `files` (`file_id`, `folder_id`, `filename`, `file_path`, `file_type`, `file_size`, `created_at`, `updated_at`, `deleted_at`) VALUES
('a049deaa-b513-452a-a1d4-5fa6e0c6a4f0', 'a049de2b-ab29-452f-8e87-8cc691d68067', 'Estado ni Juana', 'files/Estado ni Juana_1762391287.pdf', 'document', 8706164, '2025-11-06 09:08:07', '2025-11-06 09:08:07', NULL),
('a049deff-4e30-4eca-9b97-b6cd74dba948', 'a049de2b-ab29-452f-8e87-8cc691d68067', 'GAD Accomplishment Report', 'files/GAD Univ_ARs_2024_1762391343.pdf', 'document', 1444730, '2025-11-06 09:09:03', '2025-11-06 09:09:03', NULL),
('a049df33-f221-48d9-9fe6-e3010c0e7be2', 'a049de2b-ab29-452f-8e87-8cc691d68067', 'GAD Plan and Budget', 'files/GAD GPB_UNIV_24_1762391377.pdf', 'document', 1954446, '2025-11-06 09:09:37', '2025-11-06 09:09:37', NULL),
('a049e103-8950-4ccf-8c64-a76ea97b568e', 'a049e045-c30a-484e-a41c-556117ad80e2', 'HIV AIDS Seminar and Screening', 'files/[SPECCTRA AR] HIV_AIDS Seminar and Screening_1759325512_1762391681.pdf', 'document', 421256, '2025-11-06 09:14:41', '2025-11-06 09:14:41', NULL),
('a049e12f-a6c1-4546-84fd-45bce4969e68', 'a049e045-c30a-484e-a41c-556117ad80e2', 'SPECCTRA AR Baklavan Booth', 'files/[SPECCTRA AR] Baklavan Booth_1759325433_1762391710.pdf', 'document', 428855, '2025-11-06 09:15:10', '2025-11-06 09:15:10', NULL),
('a049e169-e92d-4fd1-b1ce-78a58ea40823', 'a049e065-2329-4910-93e2-438de74d9b82', 'Women\'s Month Seminar', 'files/[SPECCTRA AR] Women\'s Month Seminar 2025_1759325623_1762391748.pdf', 'document', 624017, '2025-11-06 09:15:48', '2025-11-06 09:15:48', NULL),
('a049e187-f159-4adb-948b-12e2a431f828', 'a049e065-2329-4910-93e2-438de74d9b82', 'INSPOSLO Canvas of Empowerment', 'files/[SPECCTRA AR] INPOSLO 2025 Canvas of Empowerment_1759325597_1762391768.pdf', 'document', 755303, '2025-11-06 09:16:08', '2025-11-06 09:16:08', NULL),
('a049f474-9d90-44b3-8ade-3cfe1dcb9f45', 'a049f416-be53-4230-9d90-7d9087ffeb60', 'BU GAD Enabling Mechanisms', 'files/BU GAD Enabling Mechanisms_1759324943_1762394943.pdf', 'document', 2929768, '2025-11-06 10:09:03', '2025-11-06 10:09:03', NULL),
('a049f491-c352-43eb-ae42-bc936b105725', 'a049f416-be53-4230-9d90-7d9087ffeb60', 'Anti-Sexual Harassment Law', 'files/Ant-Sexual Harassment Law_1759324889_1762394962.pdf', 'document', 157569, '2025-11-06 10:09:22', '2025-11-06 10:09:22', NULL),
('a049f4c1-fbb6-4860-9345-87cbe6870d2e', 'a049f416-be53-4230-9d90-7d9087ffeb60', 'Magna Carta of Women', 'files/Magna Carta of Women_1759324856_1762394994.pdf', 'document', 622171, '2025-11-06 10:09:54', '2025-11-06 10:09:54', NULL),
('a049f631-f8b1-4d7d-a1e1-a9ad4fc8a40b', 'a049f56c-9299-454d-bb27-264210597426', 'Filipiniana HIV AIDS Brochure 2022', 'files/1Filipiniana-HIV-AIDS-Brochure-2022_1759325998_1762395235.pdf', 'document', 221971, '2025-11-06 10:13:55', '2025-11-06 10:13:55', NULL),
('a049f6fe-c280-401e-8589-6cd6c42a7d7c', 'a049f56c-9299-454d-bb27-264210597426', 'MaGADyon Mainstreaming', 'files/1MaGADyon Mainstreaming_1759326025_1762395369.pdf', 'document', 8234747, '2025-11-06 10:16:09', '2025-11-06 10:16:09', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `folders`
--

CREATE TABLE `folders` (
  `folder_id` char(36) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `category` enum('Program and Reports','SAGE Organization','Resources and Data','Downloadables') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `folders`
--

INSERT INTO `folders` (`folder_id`, `name`, `description`, `category`, `created_at`, `updated_at`, `deleted_at`) VALUES
('a049de2b-ab29-452f-8e87-8cc691d68067', 'GAD Reports', 'Contains all Gender and Development (GAD) documentation', 'Program and Reports', '2025-11-06 09:06:44', '2025-11-06 09:06:44', NULL),
('a049e045-c30a-484e-a41c-556117ad80e2', '1st Semester', 'Contains the transparency report of the 1st semester.', 'SAGE Organization', '2025-11-06 09:12:37', '2025-11-06 09:12:37', NULL),
('a049e065-2329-4910-93e2-438de74d9b82', '2nd Semester', 'Contains the transparency report of the 1st semester.', 'SAGE Organization', '2025-11-06 09:12:57', '2025-11-06 09:12:57', NULL),
('a049f416-be53-4230-9d90-7d9087ffeb60', 'GAD Related Laws', 'Contains national and local laws and policies.', 'Resources and Data', '2025-11-06 10:08:01', '2025-11-06 10:08:01', NULL),
('a049f56c-9299-454d-bb27-264210597426', 'IEC Materials', 'Contains usefull materials for public awareness, advocacy and services.', 'Downloadables', '2025-11-06 10:11:45', '2025-11-06 10:13:07', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_00_000000_create_roles_table', 1),
(2, '0001_01_01_000001_create_users_table', 1),
(3, '0001_01_01_000002_create_cache_table', 1),
(4, '0001_01_01_000003_create_jobs_table', 1),
(5, '2025_09_21_145228_create_complaints_table', 1),
(6, '2025_09_30_101923_create_chats_table', 1),
(7, '2025_10_12_213052_create_folders_and_files_tables', 1),
(8, '2025_10_12_215414_create_activities_table', 1),
(9, '2025_10_12_215429_create_qrcodes_table', 1),
(11, '2025_10_13_051140_create_news_and_articles_table', 1),
(12, '2025_10_15_123102_create_announcements_table', 1),
(13, '2025_10_28_061806_create_contents_tables', 1),
(14, '2025_10_28_141331_create_sliders_table', 1),
(15, '2025_10_28_200900_create_researches_table', 1),
(16, '2025_11_05_095830_create_sage_activities_table', 1),
(19, '2025_10_12_224106_create_sex_disaggregated_data_table', 2),
(20, '2025_11_05_185934_create_notifications_table', 2),
(21, '2025_11_07_151430_create_notification_recipients_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `news_and_articles`
--

CREATE TABLE `news_and_articles` (
  `na_id` char(36) NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` enum('News','Articles') NOT NULL,
  `description` text NOT NULL,
  `full_content` longtext NOT NULL,
  `cover_image` varchar(255) NOT NULL DEFAULT 'news-articles/default.jpg',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `news_and_articles`
--

INSERT INTO `news_and_articles` (`na_id`, `title`, `category`, `description`, `full_content`, `cover_image`, `created_at`, `updated_at`) VALUES
('a049d685-9f83-4821-b49d-6fc52a9257c4', 'Pride Month: Celebrating Diversity, Equality, and Inclusion', 'News', 'Every June, communities around the world celebrate Pride Month—a time to honor the history, struggles, and triumphs of the LGBTQ+ community. More than just a celebration, Pride Month serves as a reminder of the ongoing fight for equality, acceptance, and respect for people of all sexual orientations and gender identities. It is both a commemoration of past struggles and a call to action for a more inclusive future.', '<p>Every June, communities around the world celebrate Pride Month—a time to honor the history, struggles, and triumphs of the LGBTQ+ community. More than just a celebration, Pride Month serves as a reminder of the ongoing fight for equality, acceptance, and respect for people of all sexual orientations and gender identities. It is both a commemoration of past struggles and a call to action for a more inclusive future.</p><p><br></p><p><b>The Origins of Pride Month</b></p><p>\r\n\r\nPride Month traces its roots to the Stonewall Riots of June 1969 in New York City. Sparked by a police raid at the Stonewall Inn, the event ignited a movement demanding visibility, dignity, and equal rights for the LGBTQ+ community. What began as a protest has grown into a global movement, marked by parades, educational campaigns, cultural activities, and advocacy efforts.</p><p><br></p><p><b>Pride in Practice</b></p><p>\r\n\r\nAcross the globe, Pride is marked by vibrant parades, cultural festivals, educational forums, and advocacy initiatives. Schools, workplaces, and institutions use Pride Month as an opportunity to promote inclusivity, fight discrimination, and raise awareness about LGBTQ+ rights. More importantly, it provides a safe space where people can express themselves freely without fear of judgment or persecution.</p><p><br></p><p><b>Challenges That Remain</b></p><p>\r\n\r\nChallenges That Remain While progress has been made While progress has been made, discrimination, stigma, and inequality continue to affect LGBTQ+ individuals in many societies. Issues such as unequal legal protections, workplace discrimination, bullying, and violence remain pressing challenges. Pride Month, therefore, is not just a celebration—it is also a platform for advocacy, education, and reform.<br></p>', 'news-articles/pexels-ketchumcommunity-2306773_1762389921.webp', '2025-11-06 08:45:21', '2025-11-06 08:45:21'),
('a049d768-022c-42d7-a462-21684cb00ba2', 'Gender Sensitivity Training', 'Articles', 'Gender sensitivity training is a vital tool in promoting equality and fostering a respectful environment in workplaces, schools, and communities. It equips individuals with the knowledge, attitudes, and skills needed to recognize and challenge gender biases, stereotypes, and discrimination. By addressing issues of inequality, gender sensitivity training helps create spaces where people of all genders are valued, empowered, and given equal opportunities.', '<p>Gender sensitivity training is a vital tool in promoting equality and fostering a respectful environment in workplaces, schools, and communities. It equips individuals with the knowledge, attitudes, and skills needed to recognize and challenge gender biases, stereotypes, and discrimination. By addressing issues of inequality, gender sensitivity training helps create spaces where people of all genders are valued, empowered, and given equal opportunities.</p><p><br></p><p><b>What is Gender Sensitivity?</b></p><p>\r\n\r\nGender sensitivity refers to the awareness and understanding of how societal roles, expectations, and norms affect individuals based on their gender. It goes beyond recognizing differences between men and women; it emphasizes respect, fairness, and inclusivity. Being gender-sensitive means acknowledging barriers faced by marginalized genders and actively working to dismantle them.</p><p><br></p><p><b>Importance of Gender Sensitivity Training</b></p><ul><li><b>Promotes Equality:</b> Ensures fair treatment and opportunities regardless of gender.</li><li><b>Enhances Productivity: </b>Inclusive environments lead to stronger collaboration and creativity.</li><li><b>Prevents Discrimination: </b>Reduces workplace harassment and bias in schools, offices, or communities.</li><li><b>Builds Empathy:</b> Encourages participants to challenge harmful stereotypes and understand diverse experiences.</li></ul><p><br></p>', 'news-articles/pexels-fauxels-3183150_1762390069.webp', '2025-11-06 08:47:49', '2025-11-06 08:47:49'),
('a049d892-e651-4fa0-9c71-5dfc4adf490e', 'Mainstreaming Gender and Development in Universities', 'Articles', 'Universities are not only centers of knowledge but also catalysts for social change. As institutions entrusted with shaping future leaders, they play a critical role in advancing gender equality. In the Philippines, the Commission on Higher Education (CHED) mandates higher education institutions (HEIs) to integrate Gender and Development (GAD) principles into their systems, ensuring that campuses are safe, inclusive, and equitable.', '<p>Universities are not only centers of knowledge but also catalysts for social change. As institutions entrusted with shaping future leaders, they play a critical role in advancing gender equality. In the Philippines, the Commission on Higher Education (CHED) mandates higher education institutions (HEIs) to integrate Gender and Development (GAD) principles into their systems, ensuring that campuses are safe, inclusive, and equitable.</p><p><br></p><p><b>Why Gender and Development in Universities Matters:</b></p><p><b><br></b></p><p><b>\r\n\r\n\r\n\r\n1. Equal Access to Education</b></p><p>\r\n\r\nEducation is a fundamental right, but many students—particularly women, LGBTQ+ individuals, and persons with disabilities—still encounter barriers. Through GAD initiatives, universities can ensure equal opportunities in scholarships, admissions, and academic support.</p><p></p><p><br></p><p><b>2. Empowering Students and Faculty</b></p><p>\r\n\r\nBy incorporating gender perspectives into curricula, universities help students understand social inequalities and become advocates for inclusion. Gender sensitivity training for faculty and staff, meanwhile, fosters a respectful academic environment.</p><p><br></p><p><b>3. Safe Campus Culture</b></p><p>\r\n\r\nSexual harassment, bullying, and gender-based violence (GBV) remain pressing issues in higher education. Universities with functioning GAD Focal Point Systems (GFPS) can implement clear reporting mechanisms, establish safe spaces, and provide psychosocial support for survivors.</p><p><br></p><p><b>\r\n\r\n\r\n\r\nConclusion</b></p><p>\r\n\r\nGender and Development is not a side program—it is a central part of building inclusive universities. By mainstreaming GAD, higher education institutions can create a campus culture that values diversity, empowers marginalized groups, and nurtures socially responsible graduates. A gender-responsive university is not only a place of learning but also a beacon of equality for the wider community.\r\n\r\n<br></p>', 'news-articles/pexels-keira-burton-6146970_1762390265.webp', '2025-11-06 08:51:05', '2025-11-06 08:51:05');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `n_id` char(36) NOT NULL,
  `message` text NOT NULL,
  `category` enum('Complaint','Page Content','Account','Activity','Announcement','Folder') NOT NULL DEFAULT 'Folder',
  `route` varchar(255) DEFAULT NULL,
  `route_id` varchar(255) DEFAULT NULL,
  `roles` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`roles`)),
  `user_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`user_ids`)),
  `sender_id` char(36) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notification_recipients`
--

CREATE TABLE `notification_recipients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `n_id` char(36) NOT NULL,
  `user_id` char(36) NOT NULL,
  `read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `code` varchar(6) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `qrcodes`
--

CREATE TABLE `qrcodes` (
  `qr_id` char(36) NOT NULL,
  `qr_text` varchar(255) NOT NULL,
  `qr_label` varchar(255) DEFAULT NULL,
  `qr_size` int(11) NOT NULL DEFAULT 200,
  `qr_code_image` varchar(255) DEFAULT NULL,
  `qr_code_full_image` varchar(255) DEFAULT NULL,
  `qr_cover_image` varchar(255) DEFAULT NULL,
  `pos_x` int(11) DEFAULT NULL,
  `pos_y` int(11) DEFAULT NULL,
  `built_in` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `qrcodes`
--

INSERT INTO `qrcodes` (`qr_id`, `qr_text`, `qr_label`, `qr_size`, `qr_code_image`, `qr_code_full_image`, `qr_cover_image`, `pos_x`, `pos_y`, `built_in`, `created_at`, `updated_at`, `deleted_at`) VALUES
('7198c7e7-23d9-40a5-84bc-7af8df3c9aa4', 'https://v3.bu-gad.online/engage-with-us/create/complaint', NULL, 200, 'qr_codes/qr_690c0716ce995_code.png', 'qr_codes/qr_690c0716ce995_full.png', 'qr_codes/qr_default_cover.png', 122, 302, 1, NULL, '2025-11-06 10:25:26', NULL),
('95230490-0e17-47f1-97b8-332c1ac47247', 'https://docs.google.com/forms/d/e/1FAIpQLScVmodGqh8VfDDby9dsIQClqke8PGHq0cK2NmRcWImJ8nCNXg/viewform?usp=publish-editor', 'Feedback Form', 200, '/storage/qr_codes/qr_95230490-0e17-47f1-97b8-332c1ac47247.png', NULL, NULL, NULL, NULL, 0, '2025-11-07 23:20:08', '2025-11-07 23:20:08', NULL),
('987b0fdd-d499-4adf-af16-604f4714a2e9', 'https://docs.google.com/forms/d/e/1FAIpQLSdg0vO4STTM7pBQfpTbOcNRoz82lz0uzyOK9qMBGrrOAyI2kA/viewform?usp=publish-editor', 'Feedback Form', 200, '/storage/qr_codes/qr_987b0fdd-d499-4adf-af16-604f4714a2e9.png', NULL, NULL, NULL, NULL, 0, '2025-11-07 23:36:11', '2025-11-07 23:36:11', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `researches`
--

CREATE TABLE `researches` (
  `r_id` char(36) NOT NULL,
  `description` text NOT NULL,
  `cover_image` varchar(255) NOT NULL,
  `layout` enum('Left','Right') NOT NULL DEFAULT 'Left',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `researches`
--

INSERT INTO `researches` (`r_id`, `description`, `cover_image`, `layout`, `created_at`, `updated_at`) VALUES
('3e49947f-b7f3-47d9-8463-e5abcfd3a6a1', 'This group photo features the faculty, students, and community members who joined the ECONNECTS Project Launching. It reflects the spirit of collaboration and unity in working together for community development and empowerment.', 'research/extension-3.jpg', 'Left', '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('78901043-ae93-433f-8077-190387531cb9', 'The photo captures a resource speaker discussing the objectives of the ECONNECTS Project to participants. It shows the active engagement of the community as they learn about electronics and computer-related skills.', 'research/extension-2.jpg', 'Right', '2025-11-06 08:37:05', '2025-11-06 08:37:05'),
('bb4b2ca8-eb10-4a6a-b860-ed01eb5fecf7', ' This photo shows the official banner of the ECONNECTS Project Launching. It highlights the programâ€™s goal of bringing technical skills, resilience, and opportunities to Barangay Lulusan in partnership with Bicol University Polangui.', 'research/extension-1.jpg', 'Left', '2025-11-06 08:37:05', '2025-11-06 08:37:05');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `role_id` char(36) NOT NULL,
  `role_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`) VALUES
('a41cee08-4468-470a-92a4-bed9cb95b311', 'Admin'),
('bab7152a-ad86-4f0e-84d4-ea50a3ba5118', 'Student');

-- --------------------------------------------------------

--
-- Table structure for table `sage_activities`
--

CREATE TABLE `sage_activities` (
  `sa_id` char(36) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `full_content` longtext NOT NULL,
  `cover_image` varchar(255) NOT NULL DEFAULT 'sage-activity/default.jpg',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sage_activities`
--

INSERT INTO `sage_activities` (`sa_id`, `title`, `description`, `full_content`, `cover_image`, `created_at`, `updated_at`) VALUES
('a049f027-8931-4cdc-a947-e564d81ccd00', '1st General Assembly & Turnover Ceremony of SPECCTRA', 'The event that was postponed more times than a group project meeting has finally seen the light of day. Witness the grand passing of duty, the ceremonial changing of the leaders, and just a little bit of chaos (for tradition’s sake).', '<p><b><span style=\"font-size: 16px;\">The stars have aligned. The rainbow has met our eyes.</span></b></p><p><br></p><p>We proudly present the very 1st General Assembly &amp; Turnover Ceremony of SPECCTRA!</p><p><br></p><p>After countless delays, surprise plot twists, and enough suspense to rival a full season of your favorite teleserye - it\'s finally here.</p><p><br></p><p>Yes, you heard that right. The event that was postponed more times than a group project meeting has finally seen the light of day. Witness the grand passing of duty, the ceremonial changing of the leaders, and just a little bit of chaos (for tradition’s sake).</p><p><br></p><p>From heartfelt speeches to dramatic exits, this is the moment SPECCTRA steps into a new era — with flair, finesse, and probably a few memes.</p><p><br></p><p>Stay tuned, stay seated, and let the history books show: they made it happen - eventually.</p><p><br></p><div class=\"editor-grid\" style=\"grid-template-columns: repeat(2, 1fr);\"><div style=\"align-items:center; justify-content:center;\"><img src=\"https://v3.bu-gad.online/storage/sage-activity/OecYzZHIGI_1762394221.webp\" style=\"width: 100%;\" data-filename=\"SAGE_Activities1.jpg\"></div><div style=\"align-items:center; justify-content:center;\"><img src=\"https://v3.bu-gad.online/storage/sage-activity/TrcQcbxC4z_1762394221.webp\" style=\"width: 100%;\" data-filename=\"SAGE_Activities3.jpg\"></div></div>', 'sage-activity/SAGE_Activities2_1762394221.webp', '2025-11-06 09:57:01', '2025-11-06 09:57:01');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` char(36) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('qsLR9c7d58RGRCnzg2qi5MBY0Tg9CwP8y4pooTGQ', NULL, '10.17.229.8', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidURCdmRyb3lLVzQ1c1lFQmZ4SFFSM3AwTXdDSXVVVkxxWEYzc2FQNyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly8xMC4xNy4yMjkuODo4MDAwIjt9fQ==', 1763803893);

-- --------------------------------------------------------

--
-- Table structure for table `sex_disaggregated_personnel`
--

CREATE TABLE `sex_disaggregated_personnel` (
  `sdp_id` char(36) NOT NULL,
  `ssy_id` char(36) NOT NULL,
  `semester` enum('1st Semester','2nd Semester') NOT NULL,
  `type` enum('Teaching','Non-Teaching') NOT NULL,
  `male_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `female_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sex_disaggregated_personnel`
--

INSERT INTO `sex_disaggregated_personnel` (`sdp_id`, `ssy_id`, `semester`, `type`, `male_count`, `female_count`, `created_at`, `updated_at`) VALUES
('a06ac0af-0d14-4087-a86e-32d60bdd356e', 'a06abfe9-b15d-4b82-b716-7a194e731f6b', '1st Semester', 'Non-Teaching', 25, 29, '2025-11-22 09:26:36', '2025-11-22 09:26:36'),
('a06ac0f2-a01b-4676-b356-2b894c169034', 'a06abfe9-b15d-4b82-b716-7a194e731f6b', '1st Semester', 'Teaching', 36, 30, '2025-11-22 09:27:21', '2025-11-22 09:27:21');

-- --------------------------------------------------------

--
-- Table structure for table `sex_disaggregated_school_years`
--

CREATE TABLE `sex_disaggregated_school_years` (
  `ssy_id` char(36) NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sex_disaggregated_school_years`
--

INSERT INTO `sex_disaggregated_school_years` (`ssy_id`, `name`, `created_at`, `updated_at`) VALUES
('a06abfe9-b15d-4b82-b716-7a194e731f6b', '2025-2026', '2025-11-22 09:24:27', '2025-11-22 09:24:27');

-- --------------------------------------------------------

--
-- Table structure for table `sex_disaggregated_students`
--

CREATE TABLE `sex_disaggregated_students` (
  `sds_id` char(36) NOT NULL,
  `ssy_id` char(36) NOT NULL,
  `semester` enum('1st Semester','2nd Semester') NOT NULL,
  `program` varchar(255) NOT NULL,
  `first_yr_male` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `first_yr_female` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `second_yr_male` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `second_yr_female` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `third_yr_male` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `third_yr_female` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `fourth_yr_male` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `fourth_yr_female` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `grand_total_male` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `grand_total_female` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sex_disaggregated_students`
--

INSERT INTO `sex_disaggregated_students` (`sds_id`, `ssy_id`, `semester`, `program`, `first_yr_male`, `first_yr_female`, `second_yr_male`, `second_yr_female`, `third_yr_male`, `third_yr_female`, `fourth_yr_male`, `fourth_yr_female`, `grand_total_male`, `grand_total_female`, `created_at`, `updated_at`) VALUES
('a06ac1a8-25df-4cc8-9b8b-87c2c287ec71', 'a06abfe9-b15d-4b82-b716-7a194e731f6b', '1st Semester', 'BS in Nursing', 35, 125, 36, 127, 27, 96, 26, 101, 124, 449, '2025-11-22 09:29:20', '2025-11-22 09:29:20');

-- --------------------------------------------------------

--
-- Table structure for table `sliders`
--

CREATE TABLE `sliders` (
  `slider_id` char(36) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) NOT NULL,
  `order` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sliders`
--

INSERT INTO `sliders` (`slider_id`, `title`, `description`, `image_path`, `order`, `created_at`, `updated_at`) VALUES
('165da3cf-f227-4841-a36b-65ed84fe4593', 'Women’s Month Celebration', 'To honor women’s achievements and promote empowerment.', 'slides/slide-1.webp', 1, NULL, '2025-11-07 23:49:31'),
('48a6a725-73fd-4bd3-93e6-11df34d820d2', 'Men’s Involvement in Gender Equality Forum', 'To encourage men to take an active role in promoting equality and respect.', 'slides/dd105f8f-4839-434b-9dce-ab1e3bb20807_1762532007.webp', 2, NULL, '2025-11-08 00:13:28'),
('5fb75278-2ce7-4f1a-b201-75e573baa741', 'Gender Equality Advocacy Campaign', 'To promote gender-fair practices in campus or workplaces.', 'slides/slide-3.webp', 3, NULL, '2025-11-07 23:49:31'),
('e66df463-cbe6-4d6f-8829-328cfa62355c', 'Self-Care and Mental Health Seminar', 'To highlight the importance of emotional well-being and gender-sensitive support.', 'slides/slide-4.webp', 4, NULL, '2025-11-07 23:49:31'),
('f141d189-1d12-4e49-82ac-8cf0df2a79fa', 'LGBTQIA+ Awareness and Pride Celebration', 'To foster inclusion and respect for diverse gender identities.', 'slides/slide-5.webp', 5, NULL, '2025-11-07 23:49:31');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` char(36) NOT NULL,
  `role_id` char(36) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `middlename` varchar(255) DEFAULT NULL,
  `contact` varchar(11) NOT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `course` varchar(255) DEFAULT NULL,
  `profile_picture` varchar(255) NOT NULL DEFAULT 'account/default.jpg',
  `status` enum('Active','Deactivated') NOT NULL DEFAULT 'Active',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `built_in` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `role_id`, `email`, `password`, `firstname`, `lastname`, `middlename`, `contact`, `gender`, `course`, `profile_picture`, `status`, `email_verified_at`, `built_in`, `remember_token`, `created_at`, `updated_at`) VALUES
('ad71ea46-85c9-40b7-8760-d213b465ae59', 'a41cee08-4468-470a-92a4-bed9cb95b311', 'admin@email.com', '$2y$12$IyJSgKkAhvL2/C6Zm10RKuIfKmvPDUWRAM2WnKdceeHu7TrqkzAky', 'Default', 'Admin', NULL, '09999999999', 'Male', NULL, 'account/default.jpg', 'Active', '2025-11-06 08:37:05', 1, NULL, '2025-11-06 08:37:05', '2025-11-06 08:37:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`activity_id`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`a_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `chats`
--
ALTER TABLE `chats`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `chats_ch_id_unique` (`ch_id`),
  ADD KEY `chats_sender_id_foreign` (`sender_id`),
  ADD KEY `chats_receiver_id_foreign` (`receiver_id`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`c_id`),
  ADD KEY `complaints_user_id_foreign` (`user_id`);

--
-- Indexes for table `complaint_proofs`
--
ALTER TABLE `complaint_proofs`
  ADD PRIMARY KEY (`cp_id`),
  ADD KEY `complaint_proofs_c_id_foreign` (`c_id`);

--
-- Indexes for table `contents`
--
ALTER TABLE `contents`
  ADD PRIMARY KEY (`c_id`);

--
-- Indexes for table `contents_attachments`
--
ALTER TABLE `contents_attachments`
  ADD PRIMARY KEY (`ca_id`),
  ADD KEY `contents_attachments_c_id_foreign` (`c_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `files`
--
ALTER TABLE `files`
  ADD PRIMARY KEY (`file_id`),
  ADD KEY `files_folder_id_foreign` (`folder_id`);

--
-- Indexes for table `folders`
--
ALTER TABLE `folders`
  ADD PRIMARY KEY (`folder_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news_and_articles`
--
ALTER TABLE `news_and_articles`
  ADD PRIMARY KEY (`na_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`n_id`),
  ADD KEY `notifications_sender_id_foreign` (`sender_id`);

--
-- Indexes for table `notification_recipients`
--
ALTER TABLE `notification_recipients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notification_recipients_n_id_foreign` (`n_id`),
  ADD KEY `notification_recipients_user_id_foreign` (`user_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `qrcodes`
--
ALTER TABLE `qrcodes`
  ADD PRIMARY KEY (`qr_id`);

--
-- Indexes for table `researches`
--
ALTER TABLE `researches`
  ADD PRIMARY KEY (`r_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`),
  ADD UNIQUE KEY `roles_role_name_unique` (`role_name`);

--
-- Indexes for table `sage_activities`
--
ALTER TABLE `sage_activities`
  ADD PRIMARY KEY (`sa_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `sex_disaggregated_personnel`
--
ALTER TABLE `sex_disaggregated_personnel`
  ADD PRIMARY KEY (`sdp_id`),
  ADD KEY `sex_disaggregated_personnel_ssy_id_foreign` (`ssy_id`);

--
-- Indexes for table `sex_disaggregated_school_years`
--
ALTER TABLE `sex_disaggregated_school_years`
  ADD PRIMARY KEY (`ssy_id`);

--
-- Indexes for table `sex_disaggregated_students`
--
ALTER TABLE `sex_disaggregated_students`
  ADD PRIMARY KEY (`sds_id`),
  ADD KEY `sex_disaggregated_students_ssy_id_foreign` (`ssy_id`);

--
-- Indexes for table `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`slider_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_contact_unique` (`contact`),
  ADD KEY `users_role_id_foreign` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chats`
--
ALTER TABLE `chats`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `notification_recipients`
--
ALTER TABLE `notification_recipients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chats`
--
ALTER TABLE `chats`
  ADD CONSTRAINT `chats_receiver_id_foreign` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chats_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `complaints_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `complaint_proofs`
--
ALTER TABLE `complaint_proofs`
  ADD CONSTRAINT `complaint_proofs_c_id_foreign` FOREIGN KEY (`c_id`) REFERENCES `complaints` (`c_id`) ON DELETE CASCADE;

--
-- Constraints for table `contents_attachments`
--
ALTER TABLE `contents_attachments`
  ADD CONSTRAINT `contents_attachments_c_id_foreign` FOREIGN KEY (`c_id`) REFERENCES `contents` (`c_id`) ON DELETE CASCADE;

--
-- Constraints for table `files`
--
ALTER TABLE `files`
  ADD CONSTRAINT `files_folder_id_foreign` FOREIGN KEY (`folder_id`) REFERENCES `folders` (`folder_id`) ON UPDATE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `notification_recipients`
--
ALTER TABLE `notification_recipients`
  ADD CONSTRAINT `notification_recipients_n_id_foreign` FOREIGN KEY (`n_id`) REFERENCES `notifications` (`n_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notification_recipients_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `sex_disaggregated_personnel`
--
ALTER TABLE `sex_disaggregated_personnel`
  ADD CONSTRAINT `sex_disaggregated_personnel_ssy_id_foreign` FOREIGN KEY (`ssy_id`) REFERENCES `sex_disaggregated_school_years` (`ssy_id`) ON DELETE CASCADE;

--
-- Constraints for table `sex_disaggregated_students`
--
ALTER TABLE `sex_disaggregated_students`
  ADD CONSTRAINT `sex_disaggregated_students_ssy_id_foreign` FOREIGN KEY (`ssy_id`) REFERENCES `sex_disaggregated_school_years` (`ssy_id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`role_id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
