-- AM99 Windows & Doors — database schema (MySQL 5.7+ / MariaDB 10.3+)
-- Import via phpMyAdmin or: mysql -u USER -p am99_site < database/schema.sql

CREATE DATABASE IF NOT EXISTS am99_site CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE am99_site;

CREATE TABLE IF NOT EXISTS enquiries (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name        VARCHAR(120)  NOT NULL,
  phone       VARCHAR(30)   NOT NULL,
  email       VARCHAR(160)  NULL,
  service     VARCHAR(120)  NULL,
  message     TEXT          NULL,
  source      VARCHAR(40)   NOT NULL DEFAULT 'website',
  status      ENUM('new','contacted','quoted','won','lost') NOT NULL DEFAULT 'new',
  ip          VARCHAR(45)   NULL,
  user_agent  VARCHAR(255)  NULL,
  created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_created (created_at),
  KEY idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
