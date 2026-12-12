-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 04, 2026 at 10:01 AM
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
-- Database: `pet_search`
--

-- --------------------------------------------------------

--
-- Table structure for table `adoption_requests`
--

CREATE TABLE `adoption_requests` (
  `id` int(11) NOT NULL,
  `pet_id` int(11) NOT NULL,
  `requester_id` int(11) NOT NULL,
  `message` text DEFAULT NULL,
  `status` enum('pending','accepted','rejected') DEFAULT 'pending',
  `request_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adoption_requests`
--

INSERT INTO `adoption_requests` (`id`, `pet_id`, `requester_id`, `message`, `status`, `request_date`) VALUES
(1, 6, 3, NULL, 'accepted', '2026-01-29 10:34:22'),
(2, 7, 3, NULL, 'pending', '2026-02-02 06:32:13'),
(3, 8, 3, NULL, 'pending', '2026-02-04 06:34:29'),
(4, 7, 25, NULL, 'pending', '2026-02-04 08:58:25');

-- --------------------------------------------------------

--
-- Table structure for table `ambulance_requests`
--

CREATE TABLE `ambulance_requests` (
  `id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `request_date` datetime NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `owner_id` int(11) DEFAULT NULL,
  `doctor_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `owner_id`, `doctor_name`, `phone`, `status`, `created_at`) VALUES
(1, 2, 'Reema', '9632587410', 'Pending', '2026-01-31 09:41:14');

-- --------------------------------------------------------

--
-- Table structure for table `consultations`
--

CREATE TABLE `consultations` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `doctor_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `latitude` varchar(50) DEFAULT NULL,
  `longitude` varchar(50) DEFAULT NULL,
  `available_time` varchar(100) DEFAULT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `experience` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `consultations`
--

INSERT INTO `consultations` (`id`, `doctor_id`, `doctor_name`, `phone`, `address`, `latitude`, `longitude`, `available_time`, `specialization`, `experience`, `created_at`) VALUES
(1, 5, 'Reema', '9632587410', 'Mandya, Karnataka, India', '12.5218157', '76.89514880000002', '8AM - 9PM', 'Surgeons', '2', '2026-01-31 09:27:28');

-- --------------------------------------------------------

--
-- Table structure for table `consultation_requests`
--

CREATE TABLE `consultation_requests` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `pet_name` varchar(100) DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `doctor_profiles`
--

CREATE TABLE `doctor_profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `qualification` varchar(100) NOT NULL,
  `specialization` varchar(100) NOT NULL,
  `clinic_name` varchar(150) DEFAULT NULL,
  `consultation_mode` enum('online','offline','both') DEFAULT 'offline',
  `timings` varchar(100) DEFAULT NULL,
  `verified` enum('yes','no') DEFAULT 'no',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_profiles`
--

INSERT INTO `doctor_profiles` (`id`, `user_id`, `qualification`, `specialization`, `clinic_name`, `consultation_mode`, `timings`, `verified`, `created_at`) VALUES
(1, 12, 'MBBS', 'Surgeons', 'Letpets', 'both', '9AM to 9PM', 'no', '2026-02-04 07:09:14');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedback_id`, `user_id`, `message`, `created_at`) VALUES
(2, 2, 'Hi', '2026-01-29 10:30:39'),
(3, 2, 'Hello', '2026-02-02 11:26:56');

-- --------------------------------------------------------

--
-- Table structure for table `pets`
--

CREATE TABLE `pets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `pet_name` varchar(100) DEFAULT NULL,
  `species` varchar(50) DEFAULT NULL,
  `breed` varchar(100) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `weight` varchar(20) DEFAULT NULL,
  `height` varchar(20) DEFAULT NULL,
  `diet_plan_food_type` varchar(100) DEFAULT NULL,
  `diet_plan_frequency` varchar(50) DEFAULT NULL,
  `emergency_note` text DEFAULT NULL,
  `pet_image` varchar(255) DEFAULT NULL,
  `adoption_status` enum('available','not_available') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pets`
--

INSERT INTO `pets` (`id`, `user_id`, `pet_name`, `species`, `breed`, `age`, `gender`, `color`, `weight`, `height`, `diet_plan_food_type`, `diet_plan_frequency`, `emergency_note`, `pet_image`, `adoption_status`, `created_at`) VALUES
(6, 2, 'Lucky', 'Dog', 'Labrador Retriever', 5, 'Male', 'White', '30 Kg', '55 Cm', 'Dry dog food + home-cooked meals', 'Twice a day', 'Allergic to peanuts. In case of emergency, contact owner immediately. Vaccinated and friendly but gets anxious around loud noises.', '1769668089_LUCKY.jpeg', 'available', '2026-01-29 06:28:09'),
(7, 2, 'Luna', 'Cat', 'Persian', 2, 'Female', 'White', '4.2 Kg', '25 Cm', 'Wet food', '3 times per day', 'Sensitive stomach. Avoid milk products.', '1770009634_cat.jfif', 'available', '2026-02-02 05:20:34'),
(8, 7, 'Snowy', 'Rabbit', 'Holland Lop', 2, 'Female', 'White', '1.8 kg', '25 Cm', 'Hay, fresh vegetables (carrot, spinach), rabbit pellets', 'Twice a day', '• Allergic to dust\r\n• Sensitive to heat\r\n• Needs immediate care if not eating for 6+ hours', '1770186837_rabbit.jfif', 'available', '2026-02-04 06:33:57');

-- --------------------------------------------------------

--
-- Table structure for table `pet_vaccinations`
--

CREATE TABLE `pet_vaccinations` (
  `id` int(11) NOT NULL,
  `pet_type` varchar(50) NOT NULL,
  `vaccination_name` varchar(255) NOT NULL,
  `schedule` varchar(500) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pet_vaccinations`
--

INSERT INTO `pet_vaccinations` (`id`, `pet_type`, `vaccination_name`, `schedule`, `created_at`) VALUES
(1, 'Dog', 'Rabies and DHPP', '6–8 weeks (1st), 10–12 weeks (2nd), 14–16 weeks (3rd)', '2026-02-02 08:44:32');

-- --------------------------------------------------------

--
-- Table structure for table `provider_profiles`
--

CREATE TABLE `provider_profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `shop_or_clinic_type` varchar(100) NOT NULL,
  `services_offered` text DEFAULT NULL,
  `opening_hours` varchar(100) DEFAULT NULL,
  `emergency_availability` enum('Yes','No') DEFAULT 'No',
  `verified` enum('yes','no') DEFAULT 'no',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `service_type` varchar(50) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `latitude` varchar(50) DEFAULT NULL,
  `longitude` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','inactive') DEFAULT 'active',
  `specialization` varchar(100) DEFAULT NULL,
  `vaccine_name` varchar(100) DEFAULT NULL,
  `vaccine_date` date DEFAULT NULL,
  `approval_status` enum('pending','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `user_id`, `service_type`, `name`, `phone`, `address`, `latitude`, `longitude`, `created_at`, `status`, `specialization`, `vaccine_name`, `vaccine_date`, `approval_status`) VALUES
(4, 6, 'Ambulance', 'Ashok', '108', 'Belagola, Srirangapatna, Karnataka, India', '12.3996883', '76.6048783', '2026-01-30 09:05:55', 'active', NULL, NULL, NULL, 'pending'),
(5, 6, 'Pet Shop', 'newpetshop', '9876543210', 'Surya Bakery, Vijay Nagar Main Rd, Manchegowdana koppalu, Vijay Nagar 2nd Stage, Hebbal 2nd Stage, Mysuru, Karnataka, India', '12.3446334', '76.6184133', '2026-01-30 09:07:58', 'active', NULL, NULL, NULL, 'pending'),
(6, 6, 'Helpline', 'Shree', '09632587410', 'Pandavapura Railway Station - PANP, Pandavapura, Kennalu, Karnataka, India', '12.337846701435698', '76.62125762234845', '2026-02-02 09:30:33', 'active', NULL, NULL, NULL, 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `service_requests`
--

CREATE TABLE `service_requests` (
  `id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `address` text NOT NULL,
  `status` enum('pending','accepted','rejected') DEFAULT 'pending',
  `request_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_requests`
--

INSERT INTO `service_requests` (`id`, `service_id`, `user_id`, `address`, `status`, `request_date`) VALUES
(1, 4, 2, 'Belagola, Srirangapatna, Karnataka, India', 'accepted', '2026-02-03 15:45:19'),
(5, 6, 2, 'Pandavapura Railway Station - PANP, Pandavapura, Kennalu, Karnataka, India', 'accepted', '2026-02-04 10:49:22'),
(7, 5, 2, 'Surya Bakery, Vijay Nagar Main Rd, Manchegowdana koppalu, Vijay Nagar 2nd Stage, Hebbal 2nd Stage, Mysuru, Karnataka, India', 'pending', '2026-02-04 10:56:53'),
(8, 4, 3, 'Belagola, Srirangapatna, Karnataka, India', 'pending', '2026-02-04 11:05:09'),
(9, 5, 3, 'Surya Bakery, Vijay Nagar Main Rd, Manchegowdana koppalu, Vijay Nagar 2nd Stage, Hebbal 2nd Stage, Mysuru, Karnataka, India', 'accepted', '2026-02-04 11:06:30');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `state` varchar(50) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `preferred_language` varchar(50) DEFAULT NULL,
  `role` enum('owner','adopter','doctor','provider','admin') DEFAULT NULL,
  `status` enum('pending','active','blocked') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `mobile`, `password`, `address`, `city`, `state`, `pincode`, `profile_photo`, `preferred_language`, `role`, `status`, `created_at`) VALUES
(1, 'Admin', 'admin@petsearch.com', '9999999999', '$2y$10$.olwML/rKJAu2RIWTSNQwOrwUKjuODhz/dtL3K9VMpIebBgClgeQe', NULL, NULL, NULL, NULL, NULL, NULL, 'admin', 'active', '2026-01-20 06:32:47'),
(2, 'pavana', 'pavana@gmail.com', '09632587410', '$2y$10$GkTqQBH7BWePl6sgHuz8fuKd7NdL5tyhpImi1/SldgEjDiX5myCPe', 'Vijayanagara 2nd stage Mysore', 'Mysore', 'Karnataka', '1234', NULL, NULL, 'owner', 'active', '2026-01-20 08:25:20'),
(3, 'akhila', 'a1@gmail.com', '9638521470', '$2y$10$iIQDI18slb1vr5XsID0Dh.pi5QOzvny0uaectKZg2cVzUm9SW8Uam', 'Hebbel Industrial Area,Metagahalli Mysore', 'Metagahalli', 'Karnataka', '9900', NULL, NULL, 'adopter', 'active', '2026-01-21 07:09:30'),
(5, 'Divya', 'd1@gmail.com', '9632587410', '$2y$10$NvANxMoc5mgD4TuO6xRTZ.5JMMo0S7GLtsvgHbe6c7TmD4Tmkw1Ea', 'Mandya', 'Mandya', 'Karnataka', '9988', NULL, NULL, 'doctor', 'active', '2026-01-21 07:11:41'),
(6, 'Spandana', 's1@gmail.com', '9988776655', '$2y$10$5qgmH41oJqIxKHAvDWdEOO/hoLz4LhfzgQa79siV413d8XiIih1Jm', 'Jayanagar 4th Stage ,Bangalore', 'Jayanagar', 'Karnataka', '0011', NULL, NULL, 'provider', 'active', '2026-01-21 07:14:51');

-- --------------------------------------------------------

--
-- Table structure for table `user_home_details`
--

CREATE TABLE `user_home_details` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `preferred_contact_method` varchar(50) DEFAULT NULL,
  `home_type` varchar(50) DEFAULT NULL,
  `pet_experience` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_home_details`
--

INSERT INTO `user_home_details` (`id`, `user_id`, `preferred_contact_method`, `home_type`, `pet_experience`) VALUES
(1, 2, 'Phone Call', 'Flat', 'I have 5+ years of experience'),
(2, 3, 'Phone Call', 'Flat', '2 years');

-- --------------------------------------------------------

--
-- Table structure for table `vet_appointments`
--

CREATE TABLE `vet_appointments` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `pet_owner_id` int(11) DEFAULT NULL,
  `adopter_id` int(11) DEFAULT NULL,
  `pet_name` varchar(100) DEFAULT NULL,
  `issue` text DEFAULT NULL,
  `appointment_date` date DEFAULT NULL,
  `status` enum('pending','accepted','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vet_appointments`
--

INSERT INTO `vet_appointments` (`id`, `doctor_id`, `pet_owner_id`, `adopter_id`, `pet_name`, `issue`, `appointment_date`, `status`, `created_at`) VALUES
(1, NULL, 5, NULL, NULL, NULL, NULL, 'pending', '2026-01-30 06:55:30'),
(2, NULL, 5, NULL, NULL, NULL, NULL, 'pending', '2026-01-30 06:55:35');

-- --------------------------------------------------------

--
-- Table structure for table `vet_requests`
--

CREATE TABLE `vet_requests` (
  `id` int(11) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `pet_id` int(11) NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `preferred_date` date DEFAULT NULL,
  `status` enum('pending','approved','rejected','completed') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `doctor_name` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vet_requests`
--

INSERT INTO `vet_requests` (`id`, `owner_id`, `doctor_id`, `pet_id`, `reason`, `preferred_date`, `status`, `created_at`, `doctor_name`, `phone`) VALUES
(1, 2, 5, 0, NULL, NULL, 'approved', '2026-01-31 09:48:47', NULL, NULL),
(2, 3, 5, 0, NULL, NULL, 'pending', '2026-02-02 10:09:04', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adoption_requests`
--
ALTER TABLE `adoption_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pet_id` (`pet_id`,`requester_id`);

--
-- Indexes for table `ambulance_requests`
--
ALTER TABLE `ambulance_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `consultations`
--
ALTER TABLE `consultations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `consultation_requests`
--
ALTER TABLE `consultation_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctor_profiles`
--
ALTER TABLE `doctor_profiles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `pets`
--
ALTER TABLE `pets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pet_vaccinations`
--
ALTER TABLE `pet_vaccinations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `provider_profiles`
--
ALTER TABLE `provider_profiles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `service_requests`
--
ALTER TABLE `service_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `mobile` (`mobile`);

--
-- Indexes for table `user_home_details`
--
ALTER TABLE `user_home_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `vet_appointments`
--
ALTER TABLE `vet_appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vet_requests`
--
ALTER TABLE `vet_requests`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adoption_requests`
--
ALTER TABLE `adoption_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ambulance_requests`
--
ALTER TABLE `ambulance_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `consultations`
--
ALTER TABLE `consultations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `consultation_requests`
--
ALTER TABLE `consultation_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `doctor_profiles`
--
ALTER TABLE `doctor_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pets`
--
ALTER TABLE `pets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `pet_vaccinations`
--
ALTER TABLE `pet_vaccinations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `provider_profiles`
--
ALTER TABLE `provider_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `service_requests`
--
ALTER TABLE `service_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `user_home_details`
--
ALTER TABLE `user_home_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `vet_appointments`
--
ALTER TABLE `vet_appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `vet_requests`
--
ALTER TABLE `vet_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `user_home_details`
--
ALTER TABLE `user_home_details`
  ADD CONSTRAINT `user_home_details_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- Add password_resets table
CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Table structure for table `pet_items`
--

CREATE TABLE `pet_items` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`);

ALTER TABLE `pet_items`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `settings`
  ADD PRIMARY KEY (`setting_key`);

ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `pet_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
