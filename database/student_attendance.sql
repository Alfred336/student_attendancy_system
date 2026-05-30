-- phpMyAdmin SQL Dump
-- Database: `student_attendance`

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------

-- Table structure for table `roles`
CREATE TABLE `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `description` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table `roles`
INSERT INTO `roles` (`id`, `name`, `description`) VALUES
(1, 'Admin', 'Full system access'),
(2, 'Teacher', 'Manage attendance and view assigned students'),
(3, 'Student', 'View attendance records and profile');

-- --------------------------------------------------------

-- Table structure for table `users`
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table `users`
-- Password for all default accounts is 'password123'
INSERT INTO `users` (`id`, `username`, `password`, `email`, `role_id`, `created_at`) VALUES
(1, 'admin', '$2y$10$O03jY1.1/V23V46b7.uJ3O7f8P.7T3SgY7V.Gk4Y/zM8M.lO.c.h.', 'admin@system.com', 1, '2023-10-27 10:00:00'),
(2, 'teacher1', '$2y$10$O03jY1.1/V23V46b7.uJ3O7f8P.7T3SgY7V.Gk4Y/zM8M.lO.c.h.', 'teacher1@system.com', 2, '2023-10-27 10:00:00'),
(3, 'student1', '$2y$10$O03jY1.1/V23V46b7.uJ3O7f8P.7T3SgY7V.Gk4Y/zM8M.lO.c.h.', 'student1@system.com', 3, '2023-10-27 10:00:00');

-- --------------------------------------------------------

-- Table structure for table `permissions`
CREATE TABLE `permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `description` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table `permissions`
INSERT INTO `permissions` (`id`, `name`, `description`) VALUES
(1, 'create_student', 'Create a new student'),
(2, 'edit_student', 'Edit student details'),
(3, 'delete_student', 'Delete a student'),
(4, 'view_student', 'View student details'),
(5, 'take_attendance', 'Mark student attendance'),
(6, 'manage_roles', 'Manage user roles'),
(7, 'manage_permissions', 'Manage role permissions'),
(8, 'view_reports', 'View attendance reports');

-- --------------------------------------------------------

-- Table structure for table `role_permissions`
CREATE TABLE `role_permissions` (
  `role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  PRIMARY KEY (`role_id`,`permission_id`),
  KEY `permission_id` (`permission_id`),
  CONSTRAINT `role_permissions_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_permissions_ibfk_2` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table `role_permissions`
-- Admin permissions (all)
INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 5), (1, 6), (1, 7), (1, 8),
(2, 4), (2, 5), (2, 8), -- Teacher permissions
(3, 4); -- Student permissions (can view own details)

-- --------------------------------------------------------

-- Table structure for table `classes`
CREATE TABLE `classes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table `classes`
INSERT INTO `classes` (`id`, `name`, `description`) VALUES
(1, 'Computer Science Year 1', 'First year CS students'),
(2, 'Software Engineering Year 2', 'Second year SE students');

-- --------------------------------------------------------

-- Table structure for table `courses`
CREATE TABLE `courses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table `courses`
INSERT INTO `courses` (`id`, `code`, `name`, `description`) VALUES
(1, 'CS101', 'Introduction to Programming', 'Basic programming concepts using C'),
(2, 'CS102', 'Web Development', 'HTML, CSS, PHP, JS');

-- --------------------------------------------------------

-- Table structure for table `students`
CREATE TABLE `students` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `registration_number` varchar(50) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `dob` date NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` text,
  `course_id` int(11) DEFAULT NULL,
  `class_id` int(11) DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT 'default.png',
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `registration_number` (`registration_number`),
  KEY `user_id` (`user_id`),
  KEY `course_id` (`course_id`),
  KEY `class_id` (`class_id`),
  CONSTRAINT `students_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `students_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE SET NULL,
  CONSTRAINT `students_ibfk_3` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dumping data for table `students`
INSERT INTO `students` (`id`, `user_id`, `registration_number`, `full_name`, `gender`, `dob`, `phone`, `email`, `address`, `course_id`, `class_id`) VALUES
(1, 3, 'REG2023001', 'John Doe Student', 'Male', '2000-01-15', '1234567890', 'student1@system.com', '123 Student St', 2, 1);

-- --------------------------------------------------------

-- Table structure for table `attendance`
CREATE TABLE `attendance` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `course_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `lecturer_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `status` enum('Present','Absent','Late','Excused') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_attendance` (`date`,`student_id`,`course_id`),
  KEY `course_id` (`course_id`),
  KEY `class_id` (`class_id`),
  KEY `lecturer_id` (`lecturer_id`),
  KEY `student_id` (`student_id`),
  CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendance_ibfk_2` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendance_ibfk_3` FOREIGN KEY (`lecturer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendance_ibfk_4` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;
