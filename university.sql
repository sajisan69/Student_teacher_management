-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 29, 2026 at 09:01 PM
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
-- Database: `university`
--

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `teacher_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `full_name`, `email`, `password`, `phone`, `address`, `dob`, `teacher_id`, `created_at`) VALUES
(1, 'Sabbir Ahmed', 'sabbir.ahmed@student.edu', '12345', '01810000001', 'Dhaka', '2003-01-15', 1, '2026-07-30 00:54:47'),
(2, 'Nusrat Jahan', 'nusrat.jahan@student.edu', '12345', '01810000002', 'Dhaka', '2003-03-20', 1, '2026-07-30 00:54:47'),
(3, 'Rakib Hasan', 'rakib.hasan@student.edu', '12345', '01810000003', 'Bogura', '2002-05-18', 2, '2026-07-30 00:54:47'),
(4, 'Sumaiya Akter', 'sumaiya.akter@student.edu', '12345', '01810000004', 'Bogura', '2003-07-25', 2, '2026-07-30 00:54:47'),
(5, 'Tanvir Hossain', 'tanvir.hossain@student.edu', '12345', '01810000005', 'Rajshahi', '2004-02-11', 3, '2026-07-30 00:54:47'),
(6, 'Mim Islam', 'mim.islam@student.edu', '12345', '01810000006', 'Rajshahi', '2003-10-08', 3, '2026-07-30 00:54:47'),
(7, 'Mehedi Hasan', 'mehedi.student@student.edu', '12345', '01810000007', 'Khulna', '2002-09-12', 4, '2026-07-30 00:54:47'),
(8, 'Farzana Rahman', 'farzana.rahman@student.edu', '12345', '01810000008', 'Khulna', '2004-01-19', 4, '2026-07-30 00:54:47'),
(9, 'Arif Hossain', 'arif.hossain@student.edu', '12345', '01810000009', 'Barisal', '2003-06-22', 5, '2026-07-30 00:54:47'),
(10, 'Tania Sultana', 'tania.sultana@student.edu', '12345', '01810000010', 'Barisal', '2003-08-15', 5, '2026-07-30 00:54:47'),
(11, 'Mahmudul Hasan', 'mahmudul.hasan@student.edu', '12345', '01810000011', 'Sylhet', '2002-12-04', 6, '2026-07-30 00:54:47'),
(12, 'Sadia Afrin', 'sadia.afrin@student.edu', '12345', '01810000012', 'Sylhet', '2004-05-17', 6, '2026-07-30 00:54:47'),
(13, 'Rifat Ahmed', 'rifat.ahmed@student.edu', '12345', '01810000013', 'Cumilla', '2003-09-30', 7, '2026-07-30 00:54:47'),
(14, 'Jannatul Islam', 'jannatul.islam@student.edu', '12345', '01810000014', 'Cumilla', '2002-04-14', 7, '2026-07-30 00:54:47'),
(15, 'Hasib Chowdhury', 'hasib.chowdhury@student.edu', '12345', '01810000015', 'Noakhali', '2003-02-26', 8, '2026-07-30 00:54:47'),
(16, 'Mst. Nabila', 'nabila@student.edu', '12345', '01810000016', 'Noakhali', '2004-07-13', 8, '2026-07-30 00:54:47'),
(17, 'Nayeem Hasan', 'nayeem.hasan@student.edu', '12345', '01810000017', 'Dhaka', '2003-11-02', 9, '2026-07-30 00:54:47'),
(18, 'Anika Noor', 'anika.noor@student.edu', '12345', '01810000018', 'Dhaka', '2004-06-27', 9, '2026-07-30 00:54:47'),
(19, 'Sohan Islam', 'sohan.islam@student.edu', '12345', '01810000019', 'Gazipur', '2002-08-09', 10, '2026-07-30 00:54:47'),
(20, 'Raisa Ahmed', 'raisa.ahmed@student.edu', '12345', '01810000020', 'Gazipur', '2003-01-30', 10, '2026-07-30 00:54:47'),
(21, 'Adnan Kabir', 'adnan.kabir@student.edu', '12345', '01810000021', 'Narsingdi', '2003-03-12', 11, '2026-07-30 00:54:47'),
(22, 'Taslima Akter', 'taslima.akter@student.edu', '12345', '01810000022', 'Narsingdi', '2004-02-18', 11, '2026-07-30 00:54:47'),
(23, 'Shahriar Rahman', 'shahriar.rahman@student.edu', '12345', '01810000023', 'Mymensingh', '2002-10-21', 12, '2026-07-30 00:54:47'),
(24, 'Faria Tasnim', 'faria.tasnim@student.edu', '12345', '01810000024', 'Mymensingh', '2003-05-10', 12, '2026-07-30 00:54:47'),
(25, 'Saif Hasan', 'saif.hasan@student.edu', '12345', '01810000025', 'Rangpur', '2003-12-15', 13, '2026-07-30 00:54:47'),
(26, 'Ritu Akter', 'ritu.akter@student.edu', '12345', '01810000026', 'Rangpur', '2004-04-09', 13, '2026-07-30 00:54:47'),
(27, 'Nafis Ahmed', 'nafis.ahmed@student.edu', '12345', '01810000027', 'Dinajpur', '2002-11-08', 14, '2026-07-30 00:54:47'),
(28, 'Maliha Noor', 'maliha.noor@student.edu', '12345', '01810000028', 'Dinajpur', '2003-06-16', 14, '2026-07-30 00:54:47'),
(29, 'Shakib Hossain', 'shakib.hossain@student.edu', '12345', '01810000029', 'Jessore', '2004-01-12', 15, '2026-07-30 00:54:47'),
(30, 'Afsana Mimi', 'afsana.mimi@student.edu', '12345', '01810000030', 'Jessore', '2003-07-22', 15, '2026-07-30 00:54:47'),
(31, 'Imran Ahmed', 'imran.ahmed@student.edu', '12345', '01810000031', 'Pabna', '2002-02-11', 16, '2026-07-30 00:54:47'),
(32, 'Sharmin Sultana', 'sharmin.sultana@student.edu', '12345', '01810000032', 'Pabna', '2004-09-17', 16, '2026-07-30 00:54:47'),
(33, 'Nahid Hasan', 'nahid.hasan@student.edu', '12345', '01810000033', 'Kushtia', '2003-08-05', 17, '2026-07-30 00:54:47'),
(34, 'Tumpa Akter', 'tumpa.akter@student.edu', '12345', '01810000034', 'Kushtia', '2003-03-03', 17, '2026-07-30 00:54:47'),
(35, 'Fahim Islam', 'fahim.islam@student.edu', '12345', '01810000035', 'Faridpur', '2004-05-05', 18, '2026-07-30 00:54:47'),
(36, 'Nishi Rahman', 'nishi.rahman@student.edu', '12345', '01810000036', 'Faridpur', '2002-12-20', 18, '2026-07-30 00:54:47'),
(37, 'Jubayer Ahmed', 'jubayer.ahmed@student.edu', '12345', '01810000037', 'Tangail', '2003-09-18', 19, '2026-07-30 00:54:47'),
(38, 'Sanjida Akter', 'sanjida.akter@student.edu', '12345', '01810000038', 'Tangail', '2003-10-10', 19, '2026-07-30 00:54:47'),
(39, 'Omar Faruk', 'omar.faruk@student.edu', '12345', '01810000039', 'Dhaka', '2002-04-01', 20, '2026-07-30 00:54:47'),
(40, 'Maria Islam', 'maria.islam@student.edu', '12345', '01810000040', 'Dhaka', '2004-06-02', 20, '2026-07-30 00:54:47'),
(41, 'Tamim Hasan', 'tamim.hasan@student.edu', '12345', '01810000041', 'Comilla', '2003-01-05', 21, '2026-07-30 00:54:47'),
(42, 'Israt Jahan', 'israt.jahan@student.edu', '12345', '01810000042', 'Comilla', '2004-11-11', 21, '2026-07-30 00:54:47'),
(43, 'Asif Mahmud', 'asif.mahmud@student.edu', '12345', '01810000043', 'Sylhet', '2003-05-23', 22, '2026-07-30 00:54:47'),
(44, 'Nadia Ahmed', 'nadia.ahmed@student.edu', '12345', '01810000044', 'Sylhet', '2002-08-30', 22, '2026-07-30 00:54:47'),
(45, 'Arian Islam', 'arian.islam@student.edu', '12345', '01810000045', 'Rajshahi', '2004-07-07', 23, '2026-07-30 00:54:47'),
(46, 'Labiba Noor', 'labiba.noor@student.edu', '12345', '01810000046', 'Rajshahi', '2003-09-14', 23, '2026-07-30 00:54:47'),
(47, 'Rony Hossain', 'rony.hossain@student.edu', '12345', '01810000047', 'Khulna', '2002-03-16', 24, '2026-07-30 00:54:47'),
(48, 'Mou Akter', 'mou.akter@student.edu', '12345', '01810000048', 'Khulna', '2004-04-22', 24, '2026-07-30 00:54:47'),
(49, 'Siam Ahmed', 'siam.ahmed@student.edu', '12345', '01810000049', 'Bogura', '2003-12-01', 25, '2026-07-30 00:54:47'),
(50, 'Rimsha Islam', 'rimsha.islam@student.edu', '12345', '01810000050', 'Bogura', '2003-08-19', 25, '2026-07-30 00:54:47'),
(51, 'Ashik Rahman', 'ashik.rahman@student.edu', '12345', '01810000051', 'Dhaka', '2002-09-09', 26, '2026-07-30 00:54:47'),
(52, 'Nabila Sultana', 'nabila.sultana@student.edu', '12345', '01810000052', 'Dhaka', '2004-02-13', 26, '2026-07-30 00:54:47'),
(53, 'Shawon Hasan', 'shawon.hasan@student.edu', '12345', '01810000053', 'Barisal', '2003-07-01', 27, '2026-07-30 00:54:47'),
(54, 'Mst. Riya', 'riya@student.edu', '12345', '01810000054', 'Barisal', '2004-05-25', 27, '2026-07-30 00:54:47'),
(55, 'Mahin Ahmed', 'mahin.ahmed@student.edu', '12345', '01810000055', 'Chattogram', '2003-11-17', 28, '2026-07-30 00:54:47'),
(56, 'Samia Rahman', 'samia.rahman@student.edu', '12345', '01810000056', 'Chattogram', '2002-06-08', 28, '2026-07-30 00:54:47'),
(57, 'Rasel Karim', 'rasel.karim@student.edu', '12345', '01810000057', 'Dhaka', '2003-02-02', 29, '2026-07-30 00:54:47'),
(58, 'Nafisa Islam', 'nafisa.islam@student.edu', '12345', '01810000058', 'Dhaka', '2004-08-12', 29, '2026-07-30 00:54:47');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `subject` varchar(100) DEFAULT NULL,
  `qualification` varchar(150) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `full_name`, `email`, `password`, `phone`, `department`, `subject`, `qualification`, `created_at`) VALUES
(1, 'Mohammad Mobarak Hossain', 'mobarak.hossain@smuct.edu', '12345', '01710000001', 'Computer Science & Engineering', 'Dean & Professor', 'Dean & Professor', '2026-07-30 00:54:35'),
(2, 'Faisal Imran', 'faisal.imran@smuct.edu', '12345', '01710000002', 'Computer Science & Engineering', 'Head & Associate Professor', 'Associate Professor', '2026-07-30 00:54:35'),
(3, 'Md. Fazle Hasan Mihad', 'fazle.mihad@smuct.edu', '12345', '01710000003', 'Computer Science & Engineering', 'Lecturer & Coordinator', 'Lecturer & Coordinator', '2026-07-30 00:54:35'),
(4, 'Dr. Md. Abdullah Bin Masud', 'abdullah.masud@smuct.edu', '12345', '01710000004', 'Computer Science & Engineering', 'Assistant Professor', 'Assistant Professor', '2026-07-30 00:54:35'),
(5, 'Sazzad Hossain Bhuiyan', 'sazzad.bhuiyan@smuct.edu', '12345', '01710000005', 'Computer Science & Engineering', 'Lecturer & Head of IT (In-Charge)', 'Lecturer', '2026-07-30 00:54:35'),
(6, 'Ahamad Nokib Mozumder', 'nokib.mozumder@smuct.edu', '12345', '01710000006', 'Computer Science & Engineering', 'Lecturer', 'Lecturer', '2026-07-30 00:54:35'),
(7, 'Tousif Hasan Lavlu', 'tousif.lavlu@smuct.edu', '12345', '01710000007', 'Computer Science & Engineering', 'Lecturer', 'Lecturer', '2026-07-30 00:54:35'),
(8, 'Sakhor Das Opi', 'sakhor.opi@smuct.edu', '12345', '01710000008', 'Computer Science & Engineering', 'Lecturer', 'Lecturer', '2026-07-30 00:54:35'),
(9, 'Md. Naim', 'naim@smuct.edu', '12345', '01710000009', 'Computer Science & Engineering', 'Lecturer', 'Lecturer', '2026-07-30 00:54:35'),
(10, 'Abdur Rab Dhruba', 'dhruba@smuct.edu', '12345', '01710000010', 'Computer Science & Engineering', 'Lecturer', 'Lecturer', '2026-07-30 00:54:35'),
(11, 'Md. Abdullah Ibn Noor', 'abdullah.noor@smuct.edu', '12345', '01710000011', 'Computer Science & Engineering', 'Lecturer', 'Lecturer', '2026-07-30 00:54:35'),
(12, 'Ekhfa Hossain', 'ekhfa.hossain@smuct.edu', '12345', '01710000012', 'Computer Science & Engineering', 'Lecturer', 'Lecturer', '2026-07-30 00:54:35'),
(13, 'Shafayatun Nur', 'shafayatun.nur@smuct.edu', '12345', '01710000013', 'Computer Science & Engineering', 'Lecturer (On Leave)', 'Lecturer', '2026-07-30 00:54:35'),
(14, 'Saeema Rahim', 'saeema.rahim@smuct.edu', '12345', '01710000014', 'Computer Science & Engineering', 'Lecturer', 'Lecturer', '2026-07-30 00:54:35'),
(15, 'Tauhid', 'tauhid@smuct.edu', '12345', '01710000015', 'Computer Science & Engineering', 'Lecturer', 'Lecturer', '2026-07-30 00:54:35'),
(16, 'Shad Al Kaiser', 'shad.kaiser@smuct.edu', '12345', '01710000016', 'Computer Science & Engineering', 'Lecturer', 'Lecturer', '2026-07-30 00:54:35'),
(17, 'Tahsin Alam', 'tahsin.alam@smuct.edu', '12345', '01710000017', 'Computer Science & Engineering', 'Lecturer', 'Lecturer', '2026-07-30 00:54:35'),
(18, 'Md. Akram Hossain', 'akram.hossain@smuct.edu', '12345', '01710000018', 'Computer Science & Engineering', 'Lecturer (Fixed Part Time)', 'Lecturer', '2026-07-30 00:54:35'),
(19, 'Ms Jannatul Ferdos', 'jannatul.ferdos@smuct.edu', '12345', '01710000019', 'Computer Science & Engineering', 'Lecturer', 'Lecturer', '2026-07-30 00:54:35'),
(20, 'Faria Afrin Niha', 'faria.niha@smuct.edu', '12345', '01710000020', 'Computer Science & Engineering', 'Lecturer', 'Lecturer', '2026-07-30 00:54:35'),
(21, 'Eashrat Jahan', 'eashrat.jahan@smuct.edu', '12345', '01710000021', 'Computer Science & Engineering', 'Lecturer', 'Lecturer', '2026-07-30 00:54:35'),
(22, 'Md. Mehedi Hasan', 'mehedi.hasan@smuct.edu', '12345', '01710000022', 'Computer Science & Engineering', 'Lecturer', 'Lecturer', '2026-07-30 00:54:35'),
(23, 'Md. Delwar Shahadat Deepu', 'delwar.deepu@smuct.edu', '12345', '01710000023', 'Computer Science & Engineering', 'Lecturer', 'Lecturer', '2026-07-30 00:54:35'),
(24, 'Samirah Dilshad Salsabil', 'samirah.salsabil@smuct.edu', '12345', '01710000024', 'Computer Science & Engineering', 'Lecturer', 'Lecturer', '2026-07-30 00:54:35'),
(25, 'Prof. Dr. Md. Ayub Ali', 'ayub.ali@smuct.edu', '12345', '01710000025', 'Computer Science & Engineering', 'Professor (Part Time)', 'Professor', '2026-07-30 00:54:35'),
(26, 'Prof. Dr. Mohammad Mostafizur Rahman', 'mostafizur.rahman@smuct.edu', '12345', '01710000026', 'Computer Science & Engineering', 'Professor (Part Time)', 'Professor', '2026-07-30 00:54:35'),
(27, 'Ms. Sharmina Rahman', 'sharmina.rahman@smuct.edu', '12345', '01710000027', 'Computer Science & Engineering', 'Lecturer (On Study Leave)', 'Lecturer', '2026-07-30 00:54:35'),
(28, 'Abir Zaman', 'abir.zaman@smuct.edu', '12345', '01710000028', 'Computer Science &Engineering', 'Lecturer (On Study Leave)', 'Lecturer', '2026-07-30 00:54:35'),
(29, 'MD. TAHFIMUZZAMAN', 'tahfimuzzaman@smuct.edu', '12345', '01710000029', 'Computer Science & Engineering', 'Lecturer (On Study Leave)', 'Lecturer', '2026-07-30 00:54:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
