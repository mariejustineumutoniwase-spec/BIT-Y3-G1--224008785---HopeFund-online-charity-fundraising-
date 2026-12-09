CREATE DATABASE IF NOT EXISTS online_charity_fundraising
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE online_charity_fundraising;

-- 1. USERS
CREATE TABLE IF NOT EXISTS users (
    user_id INT(11) NOT NULL AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','charity','donor') NOT NULL DEFAULT 'donor',
    status ENUM('active','suspended') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (user_id),
    UNIQUE KEY email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- 2. CHARITIES
CREATE TABLE IF NOT EXISTS charities (
    charity_id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    registration_no VARCHAR(100) NOT NULL,
    contact_email VARCHAR(150) NOT NULL,
    user_id INT(11) DEFAULT NULL,
    is_verified TINYINT(1) NOT NULL DEFAULT 0,

    PRIMARY KEY (charity_id),
    UNIQUE KEY registration_no (registration_no),
    KEY idx_charity_user (user_id),

    CONSTRAINT fk_charity_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- 3. CAMPAIGNS
CREATE TABLE IF NOT EXISTS campaigns (
    campaign_id INT(11) NOT NULL AUTO_INCREMENT,
    charity_id INT(11) NOT NULL,
    title VARCHAR(200) NOT NULL,
    target_amount DECIMAL(12,2) NOT NULL,
    raised_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    end_date DATE NOT NULL,
    status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'approved',
    image_path VARCHAR(255) DEFAULT NULL,

    PRIMARY KEY (campaign_id),
    KEY charity_id (charity_id),

    CONSTRAINT campaigns_ibfk_1
        FOREIGN KEY (charity_id)
        REFERENCES charities(charity_id)
        ON DELETE CASCADE
        ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- 4. CAMPAIGN UPDATES
CREATE TABLE IF NOT EXISTS campaign_updates (
    update_id INT(11) NOT NULL AUTO_INCREMENT,
    campaign_id INT(11) NOT NULL,
    title VARCHAR(150) NOT NULL,
    update_content TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (update_id),
    KEY campaign_id (campaign_id),

    CONSTRAINT campaign_updates_ibfk_1
        FOREIGN KEY (campaign_id)
        REFERENCES campaigns(campaign_id)
        ON DELETE CASCADE
        ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- 5. DONATIONS
CREATE TABLE IF NOT EXISTS donations (
    donation_id INT(11) NOT NULL AUTO_INCREMENT,
    user_id INT(11) DEFAULT NULL,
    campaign_id INT(11) NOT NULL,
    donor_name VARCHAR(150) NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    donated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (donation_id),
    KEY idx_donation_user (user_id),
    KEY campaign_id (campaign_id),

    CONSTRAINT fk_donation_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE SET NULL
        ON UPDATE CASCADE,

    CONSTRAINT donations_ibfk_1
        FOREIGN KEY (campaign_id)
        REFERENCES campaigns(campaign_id)
        ON DELETE CASCADE
        ON UPDATE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- 6. CONTACT MESSAGES
CREATE TABLE IF NOT EXISTS contact_messages (
    message_id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    sent_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (message_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;