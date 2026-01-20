-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 06, 2024 at 03:42 PM
-- Server version: 10.11.7-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pulso`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `school_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `status` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`school_id`, `username`, `password`, `email`, `status`, `created_at`) VALUES
(123, 'Gabriel De Mesa', '123', '', 'admin', '2024-11-20 12:51:57');

-- --------------------------------------------------------

--
-- Table structure for table `candidates`
--

CREATE TABLE `candidates` (
  `candidate_id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `position` enum('student regent','deputy student regent','councilor','representative','president','vice president','secretary','treasurer','auditor','public relations officer','business manager','sergeant at arms') NOT NULL,
  `position_type` enum('USC','CSC') NOT NULL,
  `college` enum('CAS','CBA','CCJ','COA','CITCS','CTE','IPPG') NOT NULL,
  `candidate_platform` varchar(255) DEFAULT 'No Platform',
  `partylist` varchar(255) DEFAULT 'NA',
  `profile_picture` varchar(50) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `election_id` int(11) DEFAULT NULL,
  `year_level` varchar(50) DEFAULT NULL,
  `academic_standing` varchar(50) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `platform_1_title` varchar(255) DEFAULT NULL,
  `platform_1_description` text DEFAULT NULL,
  `platform_2_title` varchar(255) DEFAULT NULL,
  `platform_2_description` text DEFAULT NULL,
  `platform_3_title` varchar(255) DEFAULT NULL,
  `platform_3_description` text DEFAULT NULL,
  `achievements` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `candidates`
--

INSERT INTO `candidates` (`candidate_id`, `first_name`, `last_name`, `position`, `position_type`, `college`, `candidate_platform`, `partylist`, `profile_picture`, `status`, `created_at`, `election_id`, `year_level`, `academic_standing`, `image`, `platform_1_title`, `platform_1_description`, `platform_2_title`, `platform_2_description`, `platform_3_title`, `platform_3_description`, `achievements`) VALUES
(19, 'Mark Anthony', 'Dela Cruz Jr.', 'student regent', 'USC', 'CITCS', 'lorem ipsum', 'SIBOL', 'pexels-cottonbro-4669107.jpg', 'approved', '2024-11-25 12:31:08', 8, '2nd Year', 'Top 1', NULL, 'Sustainability Initiatives', 'Focus on creating eco-friendly campus initiatives and reducing the university\\\'s carbon footprint.', 'Digital Transformation', 'Advocating for a shift to a more digital-centric campus experience, improving online resources for students.', 'Student Engagement', 'Working towards increasing student participation in extra-curricular activities and leadership programs.', 'Vice President of Student Council | Founder of the Student Volunteer Program | Winner of Campus Hackathon 2024'),
(20, 'Reynaldo Jaymie', 'De Zuniga IV', 'student regent', 'USC', 'CITCS', 'lorem ipsum', 'TINDIG', 'pexels-429124762-27946709.jpg', 'approved', '2024-11-25 12:32:12', 8, '3rd Year', 'Dean\'s Lister', NULL, 'Academic Excellence', 'Implementation of peer tutoring programs and academic support systems to help students excel\n                            in their studies.', 'Student Welfare', 'Creation of mental health support programs and improved campus facilities for better student\n                            life.', 'Campus Development', 'Advocacy for modernized classrooms and improved internet connectivity across campus.', 'President of Psychology Society (2023-2024)\n|\nStudent Council Secretary (2022-2023)\n|\nAcademic Excellence Awardee\n|\nLeadership Training Program Certificate'),
(21, 'Jhay-Em', 'Calleja', 'deputy student regent', 'USC', 'CCJ', 'lorem ipsum', 'SIBOL', 'pexels-cottonbro-7339621.jpg', 'approved', '2024-11-25 12:32:52', 8, '3rd Year', 'Dean\'s Lister', NULL, 'Community Building', 'Fostering a greater sense of community and inclusivity within campus clubs and organizations.', 'Educational Resources', 'Improving access to study materials and tutoring for all students across disciplines.', 'Mental Health Awareness', 'Advocating for greater mental health support and awareness campaigns throughout the academic year.', 'Founder of Mental Health Club | President of Student Government | Dean\\\'s Lister 2023'),
(22, 'Morrow', 'Elara', 'councilor', 'USC', 'CAS', 'lorem ipsum', 'SIBOL', 'pexels-cottonbro-8453954.jpg', 'approved', '2024-11-25 12:34:16', 8, '3rd Year', 'Magna Cum Laude', NULL, 'Scholarships and Grants', 'Advocating for more scholarships and financial aid for students from diverse economic backgrounds.', 'Public Speaking', 'Promoting public speaking opportunities for students to build confidence and leadership.', 'Community Service', 'Encouraging volunteer work and community service among students to give back to society.', 'Best Public Speaker Award | President of Volunteer Organization | Dean\\\'s Lister'),
(23, 'Gabriel', 'De Mesa', 'deputy student regent', 'USC', 'CBA', 'lorem ipsum', 'TINDIG', 'pexels-cottonbro-7339624.jpg', 'approved', '2024-11-25 12:34:42', 8, '1st Year', 'Freshman', NULL, 'Freshman Suppor', 'Creating a welcoming environment for freshmen through orientation programs and mentorship.', 'Study Spaces', 'Advocating for more quiet study areas and group collaboration spaces on campus.', 'Peer Tutoring', 'Providing peer tutoring sessions to help freshmen adjust to the academic workload.', 'Student Council Member | Active Volunteer at Freshman Orientation'),
(24, 'Liora', 'Voss', 'councilor', 'USC', 'CAS', 'lorem ipsum', 'TINDIG', 'pexels-cottonbro-8466233.jpg', 'approved', '2024-11-25 12:35:56', 8, '2nd Year\'', 'Cum Laude', NULL, 'Academic Support', 'Increasing access to academic resources and tutoring for struggling students.', 'Technology Access', 'Ensuring all students have access to necessary technology, including laptops and software.', 'Student Mental Health', 'Creating workshops and activities focused on managing stress and mental health.', 'Top of Class in History | Organizer of Peer Mentoring Program'),
(25, 'Crane', 'Nolan', 'councilor', 'USC', 'CBA', 'lorem ipsum', 'SIBOL', 'pexels-edmond-dantes-4344878.jpg', 'approved', '2024-11-25 12:37:54', 8, '3rd Year', 'Magna Cum Laude', NULL, 'Cultural Awareness', 'Promoting cultural exchange programs and activities to celebrate diversity.', 'Student Transportation', 'Providing efficient and affordable transportation options for students across campus.', 'Sustainability Initiatives', 'Implementing sustainable practices to reduce campus waste and energy consumption.', 'Founder of Diversity Club | Recipient of Campus Green Award | President of Sustainability Society'),
(26, 'Willow', 'Banks', 'councilor', 'USC', 'CBA', 'lorem ipsum', 'TINDIG', 'pexels-karolina-grabowska-5398962.jpg', 'approved', '2024-11-25 12:38:25', 8, '4th Year', 'Summa Cum Laude', NULL, 'Career Development', 'Expanding career services to provide better job placement, internships, and networking opportunities.', 'International Collaboration', 'Creating partnerships with global universities for student exchange and research programs.', 'Alumni Engagement', 'Strengthening the relationship with alumni through mentorship programs and career fairs.', 'Winner of Leadership Excellence Award | Speaker at Career Conference | Member of University Research Team'),
(27, 'Luna', 'Reed', 'councilor', 'USC', 'CCJ', 'lorem ipsum', 'SIBOL', 'pexels-karolina-grabowska-6028665.jpg', 'approved', '2024-11-25 12:39:17', 8, '1st Year', 'Dean\'s List', NULL, 'Campus Outreach', 'Improving communication between students and faculty through events and open forums.', 'Inclusive Events', 'Organizing events that cater to a diverse student body and create a sense of community.', 'Transportation Solutions', 'Ensuring better public transport access for students commuting to campus.', 'Event Organizer | Volunteer for University Open House'),
(28, 'Sterling', 'Delilah', 'councilor', 'USC', 'CCJ', 'lorem ipsum', 'TINDIG', 'pexels-kooldark-17052319.jpg', 'approved', '2024-11-25 12:40:11', 8, '3rd Year', 'Magna Cum Laude', NULL, 'Technology Integration', 'Integrating technology into classrooms to enhance learning through digital tools and platforms.', 'Student Advocacy', 'Fighting for student rights and fair treatment in all aspects of university life.', 'Career Readiness', 'Helping students prepare for the workforce by offering workshops, networking events, and resume-building assistance.', 'President of Tech Club | Member of Student Advocacy Team | Volunteer at Career Center'),
(29, 'Mariella', 'Raveche', 'councilor', 'USC', 'CITCS', 'lorem ipsum', 'SIBOL', 'pexels-kooldark-17052320.jpg', 'approved', '2024-11-25 12:41:47', 8, '2nd Year', 'Dean\'s List', NULL, 'Student Services Improvement', 'Working to streamline student services like enrollment, financial aid, and career counseling.', 'Health Initiatives', 'Providing more access to health services, including mental health counseling and physical wellness programs.', 'Environmental Responsibility', 'Advocating for more sustainable campus practices, such as recycling programs and reducing waste.', 'Dean\'s List Member | Environmental Volunteer | Co-chair of Student Services Committee'),
(30, 'Sanghyeok', 'Lee', 'councilor', 'USC', 'CITCS', 'lorem ipsum', 'TINDIG', 'pexels-mart-production-7222954.jpg', 'approved', '2024-11-25 12:42:34', 8, '4th Year', 'Cum Laude', NULL, 'Student Engagement', 'Improving student engagement through clubs, activities, and volunteer programs.', 'Cultural Representation', 'Supporting cultural clubs and advocating for more inclusive representation across the campus.', 'Sustainability Initiatives', 'Launching new sustainability projects to reduce campus waste and carbon footprint.', 'Head of Cultural Awareness Committee | Founder of Green Campus Initiative'),
(31, 'Seraphine', 'Frost', 'councilor', 'USC', 'COA', 'lorem ipsum', 'SIBOL', 'pexels-mike-alviza-205954711-11668001.jpg', 'approved', '2024-11-25 12:43:46', 8, '2nd Year', 'Magna Cum Laude', NULL, 'Alumni Connections', 'Building stronger connections with alumni to enhance networking and career opportunities for students.', 'Leadership Development', 'Providing workshops and programs to cultivate leadership skills among students.', 'Wellness Programs', 'Increasing awareness of physical, emotional, and mental wellness initiatives available to students.', 'Recipient of Leadership Award | Member of Alumni Relations Committee'),
(32, 'Oreon', 'Hawke', 'councilor', 'USC', 'COA', 'lorem ipsum', 'TINDIG', 'pexels-mikhail-nilov-8846010.jpg', 'approved', '2024-11-25 12:44:12', 8, '1st Year', 'Freshman', NULL, 'Campus Activities', 'Increasing student participation in campus activities such as sports and arts events.', 'Student Recognition', 'Highlighting achievements of students in all aspects of their academic and extracurricular lives.', 'Mental Health Advocacy', 'Raising awareness about mental health and offering resources to support students.', 'Active Member of Freshman Class | Volunteer at Student Mental Health Awareness Campaign'),
(33, 'Serena', 'Jasmine', 'councilor', 'USC', 'CTE', 'lorem ipsum', 'SIBOL', 'pexels-mikhail-nilov-8846265.jpg', 'approved', '2024-11-25 12:45:02', 8, '3rd Year', 'Cum Laude', NULL, 'Financial Aid', 'Improving access to scholarships and financial aid for all students, regardless of background.', 'Student Safety', 'Advocating for better campus security and emergency response systems for all students.', 'Career Networking', 'Facilitating more networking events with professionals in various industries.', 'President of Student Safety Club | Scholarship Fundraiser Organizer'),
(34, 'Amber', 'Jasmine', 'councilor', 'USC', 'CTE', 'lorem ipsum', 'TINDIG', 'pexels-mikhail-nilov-8846994.jpg', 'approved', '2024-11-25 12:45:24', 8, '4th Year', 'Magna Cum Laude', NULL, 'Global Partnerships', 'Expanding international exchange programs to increase the university\'s global presence.', 'Technology in Education', 'Advocating for integrating advanced technology into classrooms to enhance learning outcomes.', 'Academic Excellence', 'Supporting faculty and students in reaching new heights of academic achievement.', 'Global Exchange Program Coordinator | Technology in Education Awardee'),
(35, 'Cressida', 'Vale', 'councilor', 'USC', 'IPPG', 'lorem ipsum', 'SIBOL', 'pexels-mikhail-nilov-8847141.jpg', 'approved', '2024-11-25 12:45:59', 8, '1st Year', 'Freshman', NULL, 'Diversity and Inclusion', 'Promoting an inclusive campus environment through support for diverse student groups and events.', 'Campus Safety', 'Ensuring the safety of all students by enhancing campus security measures and emergency preparedness.', 'Peer Mentorship', 'Establishing a peer mentorship program to help freshmen transition into college life.', 'Peer Mentor for Freshmen | Volunteer at Campus Safety Initiatives'),
(36, 'Evelyn', 'Storm', 'councilor', 'USC', 'IPPG', 'lorem ipsum', 'TINDIG', 'pexels-mikhail-nilov-8847167.jpg', 'approved', '2024-11-25 12:46:40', 8, '2nd Year', 'Dean\'s List', NULL, 'Sustainability Initiatives', 'Promoting environmental sustainability on campus through waste reduction and recycling programs.', 'Health and Wellness', 'Expanding access to physical and mental health resources for students.', 'Student Empowerment', 'Creating opportunities for students to get involved in leadership roles and campus activities.', 'Sustainability Volunteer | Member of Health and Wellness Committee'),
(37, 'Cassy', 'Rivers', 'representative', 'USC', 'CAS', 'lorem ipsum', 'SIBOL', 'pexels-mikhail-nilov-8937548.jpg', 'approved', '2024-11-25 12:48:27', 8, '3rd Year', 'Magna Cum Laude', NULL, 'Career Preparation', 'Expanding career readiness resources for students, including workshops and internships.', 'Cultural Awareness', 'Promoting cultural awareness through events and collaborations with diverse student groups.', 'Student Advocacy', 'Advocating for student rights and ensuring a fair and supportive campus environment.', 'Leadership Award | President of Cultural Club'),
(38, 'Silas', 'Grey', 'representative', 'USC', 'CAS', 'lorem ipsum', 'TINDIG', 'pexels-norton-alpheu-300282358-17218597.jpg', 'approved', '2024-11-25 12:48:59', 8, '4th Year', 'Cum Laude', NULL, 'Academic Excellence', 'Supporting academic achievement by advocating for better resources and study programs.', 'Student Wellness', 'Providing better access to mental health resources and wellness programs for students.', 'Financial Literacy', 'Implementing workshops and resources to improve financial literacy among students.', 'Dean\'s List | Financial Literacy Volunteer'),
(39, 'Lana', 'Fox', 'representative', 'USC', 'CBA', 'lorem ipsum', 'SIBOL', 'pexels-rdne-5922538.jpg', 'approved', '2024-11-25 12:49:26', 8, '1st Year', 'Freshman', NULL, 'Campus Improvement', 'Enhancing the campus environment by improving facilities and student accessibility.', 'Community Engagement', 'Increasing student involvement in community service and local outreach programs.', 'Student Voices', 'Ensuring that the student body has a strong voice in campus decisions.', 'Freshman Class Leader | Volunteer at Local Community Events'),
(40, 'Amarra', 'Wells', 'representative', 'USC', 'CBA', 'lorem ipsum', 'TINDIG', 'pexels-rdne-7648245.jpg', 'approved', '2024-11-25 12:49:55', 8, '2nd Year', 'Cum Laude', NULL, 'Student Leadership', 'Creating more leadership opportunities for students to get involved on campus.', 'Innovation and Creativity', 'Fostering an environment of innovation through student-led initiatives and creative projects.', 'Diversity Advocacy', 'Supporting underrepresented student groups and promoting diversity in campus leadership.', 'Leadership Program Graduate | Chair of Diversity Club'),
(41, 'Felix', 'Skysong', 'representative', 'USC', 'CCJ', 'lorem ipsum', 'SIBOL', 'pexels-rdne-9034264.jpg', 'approved', '2024-11-25 12:50:30', 8, '3rd Year', 'Magna Cum Laude', NULL, 'Mental Health Support', 'Expanding mental health resources and reducing stigma surrounding mental health on campus.', 'Student Empowerment', 'Creating more avenues for students to voice their concerns and suggestions to administration.', 'Sustainability Projects', 'Supporting sustainable campus initiatives such as green energy and waste reduction.', 'Mental Health Campaign Organizer | Sustainability Advocate'),
(42, 'Jasper', 'Holo', 'representative', 'USC', 'CCJ', 'lorem ipsum', 'TINDIG', 'pexels-resumegenius-18848929.jpg', 'approved', '2024-11-25 12:53:32', 8, '4th Year', 'Summa Cum Laude', NULL, 'Interdisciplinary Collaboration', 'Promoting collaboration between different departments to create interdisciplinary learning opportunities.', 'Academic Resources', 'Expanding access to academic resources such as tutoring, workshops, and research opportunities.', 'Global Outreach', 'Building partnerships with universities around the world for academic exchange and collaboration.', 'Research Grant Recipient | Volunteer at Study Abroad Fair'),
(43, 'Jack', 'Frost', 'representative', 'USC', 'CITCS', 'lorem ipsum', 'SIBOL', 'pexels-shazardr-14156521.jpg', 'approved', '2024-11-25 12:53:57', 8, '1st Year', 'Freshman', NULL, 'Campus Engagement', 'Encouraging students to participate in campus activities through events and outreach programs.', 'Inclusive Leadership', 'Supporting inclusive leadership through student-run initiatives and leadership development programs.', 'Academic Support', 'Providing better academic support through tutoring services and study groups.', 'Student Volunteer | Freshman Class Representative'),
(44, 'Caitlyn', 'Ciraman', 'representative', 'USC', 'CITCS', 'lorem ipsum', 'TINDIG', 'pexels-shazardr-14156541.jpg', 'approved', '2024-11-25 12:54:33', 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(45, 'Celeste', 'Winter', 'representative', 'USC', 'COA', 'lorem ipsum', 'SIBOL', 'pexels-shvetsa-4225927.jpg', 'approved', '2024-11-25 12:55:05', 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(46, 'Nitrate ', 'Silver', 'representative', 'USC', 'COA', 'lorem ipsum', 'TINDIG', 'pexels-shvetsa-4226115.jpg', 'approved', '2024-11-25 12:55:27', 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(47, 'Narra', 'Fairheart', 'representative', 'USC', 'CTE', 'lorem ipsum', 'SIBOL', 'pexels-silverkblack-23496902.jpg', 'approved', '2024-11-25 12:55:57', 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(48, 'Freya', 'Monroe', 'representative', 'USC', 'CTE', 'lorem ipsum', 'TINDIG', 'pexels-sora-shimazaki-5926291.jpg', 'approved', '2024-11-25 12:56:32', 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(49, 'Gray', 'Astrid', 'representative', 'USC', 'IPPG', 'lorem ipsum', 'SIBOL', 'pexels-tima-miroshnichenko-5439153.jpg', 'approved', '2024-11-25 12:57:01', 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(50, 'Lara', 'Ottoman', 'representative', 'USC', 'IPPG', 'lorem ipsum', 'TINDIG', 'pexels-tima-miroshnichenko-5439379.jpg', 'approved', '2024-11-25 04:57:28', 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `elections`
--

CREATE TABLE `elections` (
  `election_id` int(11) NOT NULL,
  `election_name` enum('CAS ELECTION','CBA ELECTION','CCJ ELECTION','CITCS ELECTION','COA ELECTION','CTE ELECTION','IPPG ELECTION') NOT NULL,
  `college` enum('CASSC','CBASC','CCJSC','CITCSC','COASC','CTESC','IPPGSC') NOT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime DEFAULT NULL,
  `status` enum('Upcoming','Ongoing','Completed') DEFAULT 'Upcoming',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `elections`
--

INSERT INTO `elections` (`election_id`, `election_name`, `college`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`) VALUES
(8, 'CITCS ELECTION', 'CITCSC', '2024-11-25 21:30:00', '2024-11-26 21:30:00', 'Ongoing', '2024-11-25 12:29:18', '2024-11-26 12:49:01'),
(9, 'CBA ELECTION', 'CITCSC', '2024-11-25 21:30:00', '2024-11-26 09:30:00', 'Upcoming', '2024-11-25 12:29:45', '2024-11-26 12:49:05'),
(10, 'CITCS ELECTION', 'CITCSC', '2024-12-07 11:36:00', '2024-12-08 11:36:00', 'Upcoming', '2024-12-06 14:35:48', '2024-12-06 14:35:48');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `school_id` int(50) NOT NULL,
  `school_email` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `college` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  `profile_picture` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`school_id`, `school_email`, `password`, `first_name`, `last_name`, `college`, `status`, `profile_picture`, `created_at`) VALUES
(22143087, 'demesagabriel_bsit@plmun.edu.ph', '12345', 'Gabriel', 'De Mesas', 'CITCSC', 'STUDENT', NULL, '2024-11-20 12:36:52'),
(22143088, 'demesagabriel_bsba@plmun.edu.ph', '12345', 'Gabriel', 'De Mesa', 'CITCSC', 'STUDENT', '', '2024-11-25 11:09:48'),
(22143090, 'demesagabriel_bsit@plmun.edu.ph', '123', 'Gabriel', 'De Mesa', 'BSIT', 'student', NULL, '2024-12-06 14:32:51');

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `vote_id` int(11) NOT NULL,
  `election_id` int(11) NOT NULL,
  `school_id` varchar(50) NOT NULL,
  `candidate_id` int(11) DEFAULT NULL,
  `position` varchar(100) NOT NULL,
  `college` varchar(100) NOT NULL,
  `vote_date` datetime DEFAULT current_timestamp(),
  `is_valid` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `votes`
--

INSERT INTO `votes` (`vote_id`, `election_id`, `school_id`, `candidate_id`, `position`, `college`, `vote_date`, `is_valid`) VALUES
(115, 8, '22143087', 20, 'student regent', 'CITCSC', '2024-12-06 18:58:49', 1),
(116, 8, '22143087', 23, 'deputy student regent', 'CITCSC', '2024-12-06 18:58:49', 1),
(117, 8, '22143087', 22, 'councilor', 'CAS', '2024-12-06 18:58:49', 1),
(118, 8, '22143087', 26, 'councilor', 'CBA', '2024-12-06 18:58:49', 1),
(119, 8, '22143087', 28, 'councilor', 'CCJ', '2024-12-06 18:58:49', 1),
(120, 8, '22143087', 31, 'councilor', 'COA', '2024-12-06 18:58:49', 1),
(121, 8, '22143087', 30, 'councilor', 'CITCS', '2024-12-06 18:58:49', 1),
(122, 8, '22143087', 34, 'councilor', 'CTE', '2024-12-06 18:58:49', 1),
(123, 8, '22143087', 36, 'councilor', 'IPPG', '2024-12-06 18:58:49', 1),
(124, 8, '22143087', 38, 'representative', 'CAS', '2024-12-06 18:58:49', 1),
(125, 8, '22143087', 39, 'representative', 'CBA', '2024-12-06 18:58:49', 1),
(126, 8, '22143087', 42, 'representative', 'CCJ', '2024-12-06 18:58:49', 1),
(127, 8, '22143087', 46, 'representative', 'COA', '2024-12-06 18:58:49', 1),
(128, 8, '22143087', 44, 'representative', 'CITCS', '2024-12-06 18:58:49', 1),
(129, 8, '22143087', 47, 'representative', 'CTE', '2024-12-06 18:58:49', 1),
(130, 8, '22143087', 49, 'representative', 'IPPG', '2024-12-06 18:58:49', 1);

-- --------------------------------------------------------

--
-- Table structure for table `voting_logs`
--

CREATE TABLE `voting_logs` (
  `log_id` int(11) NOT NULL,
  `school_id` int(50) NOT NULL,
  `election_id` int(11) NOT NULL,
  `vote_timestamp` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`school_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `candidates`
--
ALTER TABLE `candidates`
  ADD PRIMARY KEY (`candidate_id`),
  ADD KEY `fk_election_id` (`election_id`);

--
-- Indexes for table `elections`
--
ALTER TABLE `elections`
  ADD PRIMARY KEY (`election_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`school_id`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`vote_id`),
  ADD UNIQUE KEY `unique_vote_per_position_college` (`election_id`,`school_id`,`position`,`college`),
  ADD KEY `idx_votes_election_school` (`election_id`,`school_id`),
  ADD KEY `idx_votes_candidate` (`candidate_id`);

--
-- Indexes for table `voting_logs`
--
ALTER TABLE `voting_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `school_id` (`school_id`),
  ADD KEY `election_id` (`election_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `school_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=124;

--
-- AUTO_INCREMENT for table `candidates`
--
ALTER TABLE `candidates`
  MODIFY `candidate_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `elections`
--
ALTER TABLE `elections`
  MODIFY `election_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `votes`
--
ALTER TABLE `votes`
  MODIFY `vote_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=131;

--
-- AUTO_INCREMENT for table `voting_logs`
--
ALTER TABLE `voting_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `candidates`
--
ALTER TABLE `candidates`
  ADD CONSTRAINT `fk_election_id` FOREIGN KEY (`election_id`) REFERENCES `elections` (`election_id`) ON DELETE CASCADE;

--
-- Constraints for table `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `votes_ibfk_1` FOREIGN KEY (`election_id`) REFERENCES `elections` (`election_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `votes_ibfk_2` FOREIGN KEY (`candidate_id`) REFERENCES `candidates` (`candidate_id`) ON DELETE CASCADE;

--
-- Constraints for table `voting_logs`
--
ALTER TABLE `voting_logs`
  ADD CONSTRAINT `voting_logs_ibfk_1` FOREIGN KEY (`school_id`) REFERENCES `students` (`school_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `voting_logs_ibfk_2` FOREIGN KEY (`election_id`) REFERENCES `elections` (`election_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
