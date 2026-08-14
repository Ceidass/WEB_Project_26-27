-- Create new database
CREATE DATABASE IF NOT EXISTS project;
USE project;

CREATE TABLE users (
    username VARCHAR(50) NOT NULL UNIQUE,

    fullname VARCHAR(100) NOT NULL DEFAULT '',
    tel VARCHAR(20) NOT NULL DEFAULT '',

    email VARCHAR(320) NOT NULL UNIQUE,

    pword VARCHAR(255) NOT NULL,

    isAdmin BOOLEAN NOT NULL DEFAULT FALSE,

    credits INT NOT NULL DEFAULT 5,
    accumulated_rating INT NOT NULL DEFAULT 0,
    number_of_ratings INT NOT NULL DEFAULT 0,

    photo VARCHAR(255) DEFAULT 'photos/profile/default.jpg',

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (username)
);


-- Offers table
CREATE TABLE offers (
    offer_id INT AUTO_INCREMENT PRIMARY KEY,

    username VARCHAR(50) NOT NULL,

    title VARCHAR(100) NOT NULL,
    portions INT NOT NULL,
    available_portions INT NOT NULL,
    reserved_portions INT NOT NULL DEFAULT 0,

    photo VARCHAR(255) DEFAULT 'photos/offer/default.jpg',

    notes TEXT,
    allergens TEXT,

    pickup_address VARCHAR(255) NOT NULL,
    pickup_lat DECIMAL(10, 7) DEFAULT NULL,
    pickup_lng DECIMAL(10, 7) DEFAULT NULL,

    pickup_time DATETIME NOT NULL,

    status ENUM('active', 'inactive', 'deleted') NOT NULL DEFAULT 'active',

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (username)
        REFERENCES users(username)
        ON DELETE CASCADE
);



-- Update offer status after 48 hours or when portions run out
SET GLOBAL event_scheduler = ON;

DELIMITER //

CREATE EVENT update_offer_status
ON SCHEDULE EVERY 1 HOUR
DO
BEGIN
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
END//

DELIMITER ;


-- Saving the transactions
CREATE TABLE transactions (
    transaction_id INT AUTO_INCREMENT PRIMARY KEY,

    offer_id INT NOT NULL,

    cook_username VARCHAR(50) NOT NULL,
    receiver_username VARCHAR(50) NOT NULL,

    status ENUM(
        'open',
        'pending',
        'canceled',
        'done',
        'expired',
        'rated'
    ) NOT NULL DEFAULT 'open',

    rating TINYINT UNSIGNED DEFAULT NULL,

    pickup_datetime DATETIME DEFAULT NULL,
    confirmation_code CHAR(4) NOT NULL,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    delivered_at DATETIME DEFAULT NULL,
    rated_at DATETIME DEFAULT NULL,
    expired_at DATETIME DEFAULT NULL,
    rating_notification_sent BOOLEAN NOT NULL DEFAULT FALSE,

    FOREIGN KEY (offer_id)
        REFERENCES offers(offer_id)
        ON DELETE CASCADE,

    FOREIGN KEY (cook_username)
        REFERENCES users(username)
        ON DELETE CASCADE,

    FOREIGN KEY (receiver_username)
        REFERENCES users(username)
        ON DELETE CASCADE,

    UNIQUE (offer_id, receiver_username),

    CHECK (
        rating IS NULL
        OR rating BETWEEN 0 AND 5
    )
);

-- Notifications

CREATE TABLE notifications (
    notification_id INT AUTO_INCREMENT PRIMARY KEY,

    username VARCHAR(50) NOT NULL,
    actor_username VARCHAR(50) DEFAULT NULL,

    type ENUM(
        'transaction_open',
        'transaction_accepted',
        'transaction_canceled',
        'transaction_done',
        'transaction_rated',
        'rating_reminder',
        'general'
    ) NOT NULL DEFAULT 'general',

    message TEXT NOT NULL,

    status ENUM(
        'unread',
        'read'
    ) NOT NULL DEFAULT 'unread',

    related_transaction_id INT DEFAULT NULL,
    related_offer_id INT DEFAULT NULL,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (username)
        REFERENCES users(username)
        ON DELETE CASCADE,

    FOREIGN KEY (related_transaction_id)
        REFERENCES transactions(transaction_id)
        ON DELETE SET NULL,

    FOREIGN KEY (related_offer_id)
        REFERENCES offers(offer_id)
        ON DELETE SET NULL,

    INDEX (username),
    INDEX (username, status),
    INDEX (username, created_at)
);


DELIMITER //
CREATE EVENT expire_pending_transactions
ON SCHEDULE EVERY 5 MINUTE
DO
BEGIN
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
END //


-- Rating reminder

DELIMITER //

CREATE EVENT rating_reminder_event
ON SCHEDULE EVERY 1 HOUR
DO
BEGIN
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
END//

DELIMITER ;