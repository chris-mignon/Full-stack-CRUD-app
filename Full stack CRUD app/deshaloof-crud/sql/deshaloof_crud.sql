-- DeshAloof Inquiry Desk — database export
-- Import into an existing database (XAMPP: create `deshaloof_crud` first; Aiven: use `defaultdb`).
SET NAMES utf8mb4;

DROP TABLE IF EXISTS `inquiries`;
CREATE TABLE `inquiries` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `client_name` VARCHAR(100) NOT NULL,
  `email`       VARCHAR(150) NOT NULL,
  `phone`       VARCHAR(30)  DEFAULT NULL,
  `service`     VARCHAR(40)  NOT NULL,
  `event_date`  DATE         DEFAULT NULL,
  `location`    VARCHAR(120) DEFAULT NULL,
  `budget_usd`  DECIMAL(10,2) DEFAULT NULL,
  `message`     TEXT         NOT NULL,
  `status`      ENUM('new','contacted','booked','completed','declined') NOT NULL DEFAULT 'new',
  `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `inquiries` (`client_name`,`email`,`phone`,`service`,`event_date`,`location`,`budget_usd`,`message`,`status`) VALUES
('Kimberly Joseph','kim.joseph@example.com','+1 473 555 0142','Event coverage','2027-02-07','Grand Anse, Grenada',1200.00,'Full-day coverage of our Carnival fete including highlights reel and 30 edited photos.','contacted'),
('Marcus Alexis','marcus@example.com','+1 473 555 0188','Videography / film','2027-03-14','St. George''s, Grenada',2500.00,'Music video for my new single. Two locations, one day shoot, delivery in 3 weeks.','booked'),
('Tanisha Phillip','tanisha.p@example.com',NULL,'Photography',NULL,'Carriacou',450.00,'Brand portraits for my new boutique launching in the spring.','new'),
('Island Roots Cafe','hello@islandroots.example.com','+1 473 555 0107','Content creation','2027-01-20','Grand Anse, Grenada',800.00,'Monthly short-form video content for Instagram and TikTok. Looking for a 3-month package.','new'),
('Jerome Baptiste','jerome.b@example.com',NULL,'Drone footage','2026-12-05','Levera Beach, Grenada',600.00,'Aerial footage for a tourism promo about Levera National Park.','completed'),
('Aaliyah Charles','aaliyah.c@example.com','+1 473 555 0163','Other / collaboration',NULL,NULL,NULL,'Interested in collaborating on a short documentary about Grenadian craft makers.','declined');
