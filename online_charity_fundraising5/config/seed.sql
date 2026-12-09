
-- =====================================================
-- HopeFund Online Charity Fundraising System
-- File: seed.sql
-- Database: online_charity_fundraising
-- Purpose: Insert sample data into existing tables
--
-- IMPORTANT:
-- 1. Import schema.sql first.
-- 2. Use a NEW, EMPTY database.
-- 3. Import this file only once.
-- 4. Do not import into your existing populated database.
-- =====================================================

USE online_charity_fundraising;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

START TRANSACTION;

-- -----------------------------------------------------
-- 1. USERS
-- -----------------------------------------------------

INSERT INTO users
(user_id, username, email, password_hash, role, status, created_at)
VALUES
(14, 'justine', 'mariejustine@gmail.com',
 '$2y$10$bovAE2wtadWxQVjqLdPJLu/hyq06VC7t.JKxrYgoxoWzZcefMHaZW',
 'donor', 'active', '2026-11-24 14:23:27'),

(15, 'admin', 'admin@hopefund.com',
 '$2y$10$5HUr.CEkAI1lxzgG9NnOZutiBN/2QJAJqUsG33Qkq0KabJsTmJW3a',
 'admin', 'active', '2026-11-24 17:56:24'),

(16, 'umutoniwase', 'umutoniwase@gmail.com',
 '$2y$10$IMBlxQYGT4aLzNVVHO.NUeeTaQ5ksT8Ox.xN4Cn3v9U4g2pzeG0rq',
 'charity', 'active', '2026-11-24 18:46:11');

-- -----------------------------------------------------
-- 2. CHARITIES
-- -----------------------------------------------------

INSERT INTO charities
(charity_id, name, registration_no, contact_email, user_id, is_verified)
VALUES
(1, 'Hope Charity', 'HC-2026-001',
 'charity@hopefund.com', 16, 1),

(2, 'Education Charity', 'EC-2026-002',
 'education@hopefund.com', 16, 1);

-- -----------------------------------------------------
-- 3. CAMPAIGNS
-- -----------------------------------------------------

INSERT INTO campaigns
(campaign_id, charity_id, title, target_amount,
 raised_amount, end_date, status, image_path)
VALUES
(1, 1, 'Support Children\'s Education',
 2000000.00, 600.00, '2027-12-31', 'approved', NULL),

(2, 1, 'Medical Support for Families',
 3000000.00, 5000.00, '2027-12-31', 'approved', NULL),

(4, 2, 'Support Children\'s Education',
 2000000.00, 0.00, '2027-12-31', 'rejected', NULL),

(7, 2, 'Support Rural School Children',
 500000.00, 250000.00, '2026-11-30', 'approved', NULL),

(8, 1, 'Support Remote School Children',
 2000000.00, 1000000.00, '2027-12-31', 'approved',
 'images/campaigns/aea95ac12e22fe0e354c9e1c92a237ea.jpg'),

(9, 1, 'Food for Vulnerable Families',
 1500000.00, 0.00, '2027-12-31', 'approved',
 'images/campaigns/6735596df1993c2420fca6ea015bb288.jpg');

-- -----------------------------------------------------
-- 4. CAMPAIGN UPDATES
-- -----------------------------------------------------

-- Fictional demonstration updates for existing campaigns.

INSERT INTO campaign_updates
(update_id, campaign_id, title, update_content, created_at)
VALUES
(1, 1, 'Project Started',
 'We have started our campaign to support children with education materials.',
 '2026-11-25 09:00:00'),

(2, 1, 'Education Progress',
 'We are making progress in supporting children with school materials.',
 '2026-11-26 10:30:00'),

(3, 2, 'Medical Support Progress',
 'We have started supporting families who need medical assistance.',
 '2026-11-27 11:00:00');

-- -----------------------------------------------------
-- 5. DONATIONS
-- -----------------------------------------------------

INSERT INTO donations
(donation_id, user_id, campaign_id, donor_name, amount, donated_at)
VALUES
(1, 14, 1, 'MARIE JUSTINE', 100.00,
 '2026-11-24 15:51:33'),

(2, 14, 1, 'MARIE JUSTINE', 100.00,
 '2026-11-24 15:53:03'),

(3, 14, 1, 'MARIE JUSTINE', 100.00,
 '2026-11-24 15:54:22'),

(4, 14, 1, 'MARIE JUSTINE', 100.00,
 '2026-11-24 15:55:56'),

(5, 14, 1, 'MARIE JUSTINE', 100.00,
 '2026-11-24 15:56:34'),

(6, 14, 2, 'MARIE JUSTINE', 5000.00,
 '2026-11-24 16:09:01'),

(7, 14, 7, 'justine', 250000.00,
 '2026-11-25 15:24:40'),

(8, 14, 8, 'justine', 1000000.00,
 '2026-11-25 16:37:13'),

(9, 14, 1, 'justine', 100.00,
 '2026-11-25 16:50:57');

-- -----------------------------------------------------
-- 6. CONTACT MESSAGES
-- -----------------------------------------------------

INSERT INTO contact_messages
(message_id, name, email, subject, message, sent_at)
VALUES
(1, 'Marie Justine', 'mariejustine@gmail.com',
 'Support Request',
 'Hello HopeFund team. I would like to know more about your charity fundraising campaigns. Thank you',
 '2026-11-24 17:39:58'),

(2, 'Marie Justine', 'mariejustine@gmail.com',
 'Support Request',
 'Hello HopeFund team. I would like to know more about your charity fundraising campaigns. Thank you',
 '2026-11-24 17:45:10');

-- -----------------------------------------------------
-- 7. AUTO_INCREMENT VALUES
-- -----------------------------------------------------

ALTER TABLE users AUTO_INCREMENT = 18;
ALTER TABLE charities AUTO_INCREMENT = 3;
ALTER TABLE campaigns AUTO_INCREMENT = 10;
ALTER TABLE campaign_updates AUTO_INCREMENT = 7;
ALTER TABLE donations AUTO_INCREMENT = 10;
ALTER TABLE contact_messages AUTO_INCREMENT = 3;

COMMIT;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================
-- END OF SEED FILE
-- =====================================================
