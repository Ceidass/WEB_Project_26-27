-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jun 13, 2026 at 10:39 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project`
--

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `actor_username` varchar(50) DEFAULT NULL,
  `type` enum('transaction_open','transaction_accepted','transaction_canceled','transaction_done','transaction_rated','rating_reminder','general') NOT NULL DEFAULT 'general',
  `message` text NOT NULL,
  `status` enum('unread','read') NOT NULL DEFAULT 'unread',
  `related_transaction_id` int(11) DEFAULT NULL,
  `related_offer_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`notification_id`, `username`, `actor_username`, `type`, `message`, `status`, `related_transaction_id`, `related_offer_id`, `created_at`) VALUES
(1, 'pyrgas', 'user1', 'transaction_open', 'Νέο αίτημα για την προσφορά \"Μακαρόνια με κιμά\" από τον χρήστη @user1.', 'read', NULL, NULL, '2026-06-11 22:59:17'),
(2, 'pyrgas', 'user1', 'transaction_canceled', 'Ο χρήστης @user1 ακύρωσε το αίτημα για την προσφορά \"Μακαρόνια με κιμά\".', 'read', NULL, NULL, '2026-06-11 22:59:54'),
(3, 'pyrgas', 'user1', 'transaction_open', 'Νέο αίτημα για την προσφορά \"Μακαρόνια με κιμά\" από τον χρήστη @user1.', 'read', NULL, NULL, '2026-06-11 23:00:56'),
(4, 'user1', 'pyrgas', 'transaction_accepted', 'Ο χρήστης @pyrgas αποδέχθηκε την πρότασή σας για \"Μακαρόνια με κιμά\". Παραλαβή στις 2026-06-11 10:00:00 στο σημείο Δυτική Προβλήτα, Ριου Πατρών.', 'read', NULL, NULL, '2026-06-11 23:01:29'),
(5, 'pyrgas', 'user1', 'general', 'Αποδεχθήκατε το αίτημα για \"Μακαρόνια με κιμά\". Ο κωδικός επιβεβαίωσης είναι: 3824.', 'read', NULL, NULL, '2026-06-11 23:01:29'),
(6, 'pyrgas', 'user1', 'general', 'Η παράδοση του φαγητού \"Μακαρόνια με κιμά\" έγινε επιτυχώς στον χρήστη @user1. Σας προστέθηκε ένας πόντος.', 'read', NULL, NULL, '2026-06-11 23:01:54'),
(7, 'user1', 'pyrgas', 'transaction_done', 'Η παραλαβή του φαγητού \"Μακαρόνια με κιμά\" από τον χρήστη @pyrgas ολοκληρώθηκε. Αφαιρέθηκε ένας πόντος.', 'read', NULL, NULL, '2026-06-11 23:01:54'),
(8, 'pyrgas', 'user2', 'transaction_open', 'Νέο αίτημα για την προσφορά \"Μακαρόνια με κιμά\" από τον χρήστη @user2.', 'read', NULL, NULL, '2026-06-11 23:08:07'),
(9, 'pyrgas', 'user2', 'transaction_canceled', 'Ο χρήστης @user2 ακύρωσε το αίτημα για την προσφορά \"Μακαρόνια με κιμά\".', 'read', NULL, NULL, '2026-06-11 23:08:35'),
(10, 'pyrgas', 'user2', 'transaction_open', 'Νέο αίτημα για την προσφορά \"Μακαρόνια με κιμά\" από τον χρήστη @user2.', 'read', NULL, NULL, '2026-06-11 23:09:13'),
(11, 'pyrgas', 'user2', 'transaction_canceled', 'Ο χρήστης @user2 ακύρωσε το αίτημα για την προσφορά \"Μακαρόνια με κιμά\".', 'read', NULL, NULL, '2026-06-11 23:09:14'),
(12, 'pyrgas', 'user2', 'transaction_open', 'Νέο αίτημα για την προσφορά \"Μακαρόνια με κιμά\" από τον χρήστη @user2.', 'read', NULL, NULL, '2026-06-11 23:28:15'),
(13, 'user1', 'user2', 'transaction_open', 'Νέο αίτημα για την προσφορά \"Μακαρόνια με κιμά\" από τον χρήστη @user2.', 'read', 9, 2, '2026-06-12 02:13:32'),
(14, 'user1', 'user2', 'transaction_canceled', 'Ο χρήστης @user2 ακύρωσε το αίτημα για την προσφορά \"Μακαρόνια με κιμά\".', 'read', 9, 2, '2026-06-12 02:13:43'),
(15, 'user1', 'user2', 'transaction_open', 'Νέο αίτημα για την προσφορά \"Μακαρόνια με κιμά\" από τον χρήστη @user2.', 'read', 9, 2, '2026-06-12 02:13:48'),
(16, 'user2', 'user1', 'transaction_accepted', 'Ο χρήστης @user1 αποδέχθηκε την πρότασή σας για \"Μακαρόνια με κιμά\". Παραλαβή στις 2026-06-12 10:00:00 στο σημείο Πλατεία Γεωργίου, Πάτρα.', 'read', 9, 2, '2026-06-12 02:16:09'),
(17, 'user1', 'user2', 'general', 'Αποδεχθήκατε το αίτημα για \"Μακαρόνια με κιμά\". Ο κωδικός επιβεβαίωσης είναι: 6292.', 'read', 9, 2, '2026-06-12 02:16:09'),
(18, 'user1', 'user2', 'general', 'Η παράδοση του φαγητού \"Μακαρόνια με κιμά\" έγινε επιτυχώς στον χρήστη @user2. Σας προστέθηκε ένας πόντος.', 'read', 9, 2, '2026-06-12 02:17:06'),
(19, 'user2', 'user1', 'transaction_done', 'Η παραλαβή του φαγητού \"Μακαρόνια με κιμά\" από τον χρήστη @user1 ολοκληρώθηκε. Αφαιρέθηκε ένας πόντος.', 'read', 9, 2, '2026-06-12 02:17:06'),
(20, 'user1', 'user2', 'transaction_open', 'Νέο αίτημα για την προσφορά \"Γεμιστά\" από τον χρήστη @user2.', 'read', 10, 3, '2026-06-12 02:19:39'),
(21, 'user1', 'user2', 'transaction_canceled', 'Ο χρήστης @user2 ακύρωσε το αίτημα για την προσφορά \"Γεμιστά\".', 'read', 10, 3, '2026-06-12 03:46:41'),
(22, 'user1', 'pyrgas', 'transaction_open', 'Νέο αίτημα για την προσφορά \"Γεμιστά\" από τον χρήστη @pyrgas.', 'read', 11, 3, '2026-06-12 03:47:12'),
(23, 'user1', 'pyrgas', 'transaction_canceled', 'Ο χρήστης @pyrgas ακύρωσε το αίτημα για την προσφορά \"Γεμιστά\".', 'read', 11, 3, '2026-06-12 03:47:30'),
(24, 'user1', 'pyrgas', 'transaction_open', 'Νέο αίτημα για την προσφορά \"Γεμιστά\" από τον χρήστη @pyrgas.', 'read', 11, 3, '2026-06-12 04:21:01'),
(25, 'user1', 'pyrgas', 'transaction_canceled', 'Ο χρήστης @pyrgas ακύρωσε το αίτημα για την προσφορά \"Γεμιστά\".', 'read', 11, 3, '2026-06-12 04:30:14'),
(26, 'user1', 'pyrgas', 'transaction_open', 'Νέο αίτημα για την προσφορά \"Γεμιστά\" από τον χρήστη @pyrgas.', 'read', 11, 3, '2026-06-12 04:30:27'),
(27, 'user1', 'pyrgas', 'transaction_canceled', 'Ο χρήστης @pyrgas ακύρωσε το αίτημα για την προσφορά \"Γεμιστά\".', 'read', 11, 3, '2026-06-12 04:30:46'),
(29, 'user2', 'user1', 'transaction_done', 'Παρακαλώ βαθμολογήστε το \"Μακαρόνια με κιμά\" που λάβατε από τον χρήστη @user1 μέχρι 14/06/2026 02:17.', 'read', 9, 2, '2026-06-13 04:57:18'),
(30, 'user1', 'user', 'transaction_open', 'Νέο αίτημα για την προσφορά \"Γεμιστά\" από τον χρήστη @user.', 'read', 12, 3, '2026-06-13 22:07:11'),
(31, 'user1', 'user', 'transaction_canceled', 'Ο χρήστης @user ακύρωσε το αίτημα για την προσφορά \"Γεμιστά\".', 'read', 12, 3, '2026-06-13 22:07:13'),
(32, 'user1', 'user', 'transaction_open', 'Νέο αίτημα για την προσφορά \"Γεμιστά\" από τον χρήστη @user.', 'read', 12, 3, '2026-06-13 22:20:21'),
(33, 'user', 'user1', 'transaction_accepted', 'Ο χρήστης @user1 αποδέχθηκε την πρότασή σας για \"Γεμιστά\". Παραλαβή στις 2026-06-12 10:10:00 στο σημείο Δυτική Προβλήτα, Ριου Πατρών.', 'read', 12, 3, '2026-06-13 22:28:47'),
(34, 'user1', 'user', 'general', 'Αποδεχθήκατε το αίτημα για \"Γεμιστά\". Ο κωδικός επιβεβαίωσης είναι: 2842.', 'read', 12, 3, '2026-06-13 22:28:47'),
(35, 'user1', 'user', 'general', 'Η παράδοση του φαγητού \"Γεμιστά\" έγινε επιτυχώς στον χρήστη @user. Σας προστέθηκε ένας πόντος.', 'read', 12, 3, '2026-06-13 22:58:27'),
(36, 'user', 'user1', 'transaction_done', 'Η παραλαβή του φαγητού \"Γεμιστά\" από τον χρήστη @user1 ολοκληρώθηκε. Αφαιρέθηκε ένας πόντος.', 'read', 12, 3, '2026-06-13 22:58:27'),
(37, 'user1', 'user', 'transaction_rated', 'Ο χρήστης @user βαθμολόγησε το Γεμιστά με 4 αστέρια. Σας πιστώθηκαν 1 πόντοι.', 'read', 12, 3, '2026-06-13 23:08:15');

-- --------------------------------------------------------

--
-- Table structure for table `offers`
--

CREATE TABLE `offers` (
  `offer_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `title` varchar(100) NOT NULL,
  `portions` int(11) NOT NULL,
  `available_portions` int(11) NOT NULL,
  `reserved_portions` int(11) NOT NULL DEFAULT 0,
  `photo` varchar(255) DEFAULT 'photos/offer/default.jpg',
  `notes` text DEFAULT NULL,
  `allergens` text DEFAULT NULL,
  `pickup_address` varchar(255) NOT NULL,
  `pickup_lat` decimal(10,7) DEFAULT NULL,
  `pickup_lng` decimal(10,7) DEFAULT NULL,
  `pickup_time` datetime NOT NULL,
  `status` enum('active','inactive','deleted') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `offers`
--

INSERT INTO `offers` (`offer_id`, `username`, `title`, `portions`, `available_portions`, `reserved_portions`, `photo`, `notes`, `allergens`, `pickup_address`, `pickup_lat`, `pickup_lng`, `pickup_time`, `status`, `created_at`, `updated_at`) VALUES
(2, 'user1', 'Μακαρόνια με κιμά', 1, 0, 0, 'photos/offers/user1_2.jpg', 'Καφτερή σάλτσα.', '', 'Πλατεία Γεωργίου, Πάτρα', '38.2464752', '21.7348301', '2026-06-12 10:00:00', 'inactive', '2026-06-12 02:12:16', '2026-06-12 02:16:09'),
(3, 'user1', 'Γεμιστά', 1, 0, 0, 'photos/offers/user1_3.jpg', 'Σε θερμοκρασία δωματίου.', 'mushrooms', 'Δυτική Προβλήτα, Ριου Πατρών', '38.3091478', '21.7787862', '2026-06-12 10:10:00', 'inactive', '2026-06-12 02:19:03', '2026-06-13 22:28:47'),
(4, 'user', 'Μακαρόνια με κιμά', 1, 1, 0, 'photos/offers/user_4.jpg', 'Περιέχει καφτερή σάλτσα.', 'gluten', 'Πλατεία Γεωργίου, Πάτρα', '38.2465356', '21.7346263', '2026-06-14 10:00:00', 'active', '2026-06-13 22:13:40', '2026-06-13 22:13:40');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `transaction_id` int(11) NOT NULL,
  `offer_id` int(11) NOT NULL,
  `cook_username` varchar(50) NOT NULL,
  `receiver_username` varchar(50) NOT NULL,
  `status` enum('open','pending','canceled','done','expired','rated') NOT NULL DEFAULT 'open',
  `rating` tinyint(3) UNSIGNED DEFAULT NULL,
  `pickup_datetime` datetime DEFAULT NULL,
  `confirmation_code` char(4) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  `delivered_at` datetime DEFAULT NULL,
  `rated_at` datetime DEFAULT NULL,
  `expired_at` datetime DEFAULT NULL,
  `rating_notification_sent` tinyint(1) NOT NULL DEFAULT 0
) ;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`transaction_id`, `offer_id`, `cook_username`, `receiver_username`, `status`, `rating`, `pickup_datetime`, `confirmation_code`, `created_at`, `updated_at`, `delivered_at`, `rated_at`, `expired_at`, `rating_notification_sent`) VALUES
(9, 2, 'user1', 'user2', 'done', NULL, '2026-06-12 10:00:00', '6292', '2026-06-12 02:13:48', '2026-06-13 04:57:18', '2026-06-12 02:17:06', NULL, NULL, 1),
(10, 3, 'user1', 'user2', 'canceled', NULL, NULL, '5333', '2026-06-12 02:19:39', '2026-06-12 03:46:41', NULL, NULL, NULL, 0),
(11, 3, 'user1', 'pyrgas', 'canceled', NULL, NULL, '6956', '2026-06-12 04:30:27', '2026-06-12 04:30:46', NULL, NULL, NULL, 0),
(12, 3, 'user1', 'user', 'rated', 4, '2026-06-12 10:10:00', '2842', '2026-06-13 22:20:21', '2026-06-13 23:08:15', '2026-06-13 22:58:27', '2026-06-13 23:08:15', NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `username` varchar(50) NOT NULL,
  `fullname` varchar(100) NOT NULL DEFAULT '',
  `tel` varchar(20) NOT NULL DEFAULT '',
  `email` varchar(320) NOT NULL,
  `pword` varchar(255) NOT NULL,
  `isAdmin` tinyint(1) NOT NULL DEFAULT 0,
  `credits` int(11) NOT NULL DEFAULT 5,
  `accumulated_rating` int(11) NOT NULL DEFAULT 0,
  `number_of_ratings` int(11) NOT NULL DEFAULT 0,
  `photo` varchar(255) DEFAULT 'photos/profile/default.jpg',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`username`, `fullname`, `tel`, `email`, `pword`, `isAdmin`, `credits`, `accumulated_rating`, `number_of_ratings`, `photo`, `created_at`) VALUES
('pyrgas', 'Athanasios Pyrgas', '6949405043', 'pyrgas@ceid.upatras.gr', 'Pyrgas1!', 0, 6, 0, 0, 'photos/profile/pyrgas.jpg', '2026-06-11 22:50:32'),
('user', 'User Username', '6910101010', 'user@mail.com', 'User123!', 0, 4, 0, 0, 'photos/profile/user.jpg', '2026-06-13 21:28:51'),
('user1', 'User1 Username', '6911111111', 'user1@mail.com', 'User123!', 0, 7, 0, 0, 'photos/profile/default.jpg', '2026-06-11 22:58:15'),
('user2', 'User2 Username', '6922222222', 'user2@mail.gr', 'User123!', 0, 4, 0, 0, 'photos/profile/default.jpg', '2026-06-11 23:07:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `related_transaction_id` (`related_transaction_id`),
  ADD KEY `related_offer_id` (`related_offer_id`),
  ADD KEY `username` (`username`),
  ADD KEY `username_2` (`username`,`status`),
  ADD KEY `username_3` (`username`,`created_at`);

--
-- Indexes for table `offers`
--
ALTER TABLE `offers`
  ADD PRIMARY KEY (`offer_id`),
  ADD KEY `username` (`username`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`transaction_id`),
  ADD UNIQUE KEY `offer_id` (`offer_id`,`receiver_username`),
  ADD KEY `cook_username` (`cook_username`),
  ADD KEY `receiver_username` (`receiver_username`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`username`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `offers`
--
ALTER TABLE `offers`
  MODIFY `offer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `transaction_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`username`) REFERENCES `users` (`username`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifications_ibfk_2` FOREIGN KEY (`related_transaction_id`) REFERENCES `transactions` (`transaction_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `notifications_ibfk_3` FOREIGN KEY (`related_offer_id`) REFERENCES `offers` (`offer_id`) ON DELETE SET NULL;

--
-- Constraints for table `offers`
--
ALTER TABLE `offers`
  ADD CONSTRAINT `offers_ibfk_1` FOREIGN KEY (`username`) REFERENCES `users` (`username`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`offer_id`) REFERENCES `offers` (`offer_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`cook_username`) REFERENCES `users` (`username`) ON DELETE CASCADE,
  ADD CONSTRAINT `transactions_ibfk_3` FOREIGN KEY (`receiver_username`) REFERENCES `users` (`username`) ON DELETE CASCADE;

DELIMITER $$
--
-- Events
--
CREATE DEFINER=`root`@`localhost` EVENT `expire_pending_transactions` ON SCHEDULE EVERY 5 MINUTE STARTS '2026-06-11 22:20:33' ON COMPLETION NOT PRESERVE ENABLE DO BEGIN
    INSERT INTO notifications (
        username,
        type,
        message,
        related_transaction_id,
        related_offer_id,
        created_at
    )
    SELECT
        t.receiver_username,
        'general',
        CONCAT(
            'Ο χρόνος παραλαβής της προσφοράς "',
            o.title,
            '" του χρήστη @',
            o.username,
            ' έληξε. Σας αφαιρέθηκε ένας πόντος.'
        ),
        t.transaction_id,
        t.offer_id,
        NOW()
    FROM transactions t
    JOIN offers o ON o.offer_id = t.offer_id
    WHERE t.status = 'pending'
    AND NOW() > o.created_at + INTERVAL 48 HOUR;

    UPDATE users u
    JOIN transactions t ON t.receiver_username = u.username
    JOIN offers o ON o.offer_id = t.offer_id
    SET
        u.credits = u.credits - 1,
        t.status = 'expired',
        t.expired_at = NOW()
    WHERE
        t.status = 'pending'
        AND NOW() > o.created_at + INTERVAL 48 HOUR;
END$$

CREATE DEFINER=`root`@`localhost` EVENT `rating_reminder_event` ON SCHEDULE EVERY 1 HOUR STARTS '2026-06-13 04:59:57' ON COMPLETION NOT PRESERVE ENABLE DO BEGIN
    INSERT INTO notifications (
        username,
        actor_username,
        type,
        message,
        related_transaction_id,
        related_offer_id
    )
    SELECT
        t.receiver_username,
        t.cook_username,
        'transaction_done',
        CONCAT(
            'Παρακαλώ βαθμολογήστε το "',
            o.title,
            '" που λάβατε από τον χρήστη @',
            t.cook_username,
            ' μέχρι ',
            DATE_FORMAT(t.delivered_at + INTERVAL 48 HOUR, '%d/%m/%Y %H:%i'),
            '.'
        ),
        t.transaction_id,
        t.offer_id
    FROM transactions t
    JOIN offers o ON o.offer_id = t.offer_id
    WHERE t.status = 'done'
      AND t.rating IS NULL
      AND t.delivered_at IS NOT NULL
      AND t.delivered_at <= NOW() - INTERVAL 24 HOUR
      AND t.delivered_at > NOW() - INTERVAL 48 HOUR
      AND t.rating_notification_sent = FALSE;

    UPDATE transactions t
    SET t.rating_notification_sent = TRUE
    WHERE t.status = 'done'
      AND t.rating IS NULL
      AND t.delivered_at IS NOT NULL
      AND t.delivered_at <= NOW() - INTERVAL 24 HOUR
      AND t.delivered_at > NOW() - INTERVAL 48 HOUR
      AND t.rating_notification_sent = FALSE;
END$$

CREATE DEFINER=`root`@`localhost` EVENT `update_offer_status` ON SCHEDULE EVERY 1 HOUR STARTS '2026-06-12 01:59:51' ON COMPLETION NOT PRESERVE ENABLE DO BEGIN
    UPDATE offers
    SET status = 'deleted'
    WHERE created_at < NOW() - INTERVAL 48 HOUR
      AND status != 'deleted';

    UPDATE offers
    SET status = 'inactive'
    WHERE created_at >= NOW() - INTERVAL 48 HOUR
      AND available_portions <= 0
      AND status != 'deleted';

    UPDATE offers
    SET status = 'active'
    WHERE created_at >= NOW() - INTERVAL 48 HOUR
      AND available_portions > 0
      AND status != 'deleted';
END$$

DELIMITER ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
