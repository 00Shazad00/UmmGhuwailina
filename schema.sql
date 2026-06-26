-- Umm_Ghuwailina CMS (full version) — database schema
-- For the version with admin login, public site and language prefs.
-- Creates subjects, pages AND admins (the login table this version needs).

CREATE DATABASE IF NOT EXISTS umm_ghuwailina02
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE umm_ghuwailina02;

CREATE TABLE IF NOT EXISTS subjects (
  id        INT(11)      NOT NULL AUTO_INCREMENT,
  menu_name VARCHAR(255) NOT NULL,
  position  INT(3)       NOT NULL,
  visible   TINYINT(1)   NOT NULL DEFAULT 0,
  PRIMARY KEY (id)
);

CREATE TABLE IF NOT EXISTS pages (
  id         INT(11)      NOT NULL AUTO_INCREMENT,
  subject_id INT(11)      NOT NULL,
  menu_name  VARCHAR(255) NOT NULL,
  position   INT(3)       NOT NULL,
  visible    TINYINT(1)   NOT NULL DEFAULT 0,
  content    TEXT         NOT NULL,
  PRIMARY KEY (id),
  KEY idx_pages_subject_id (subject_id)
);

CREATE TABLE IF NOT EXISTS admins (
  id              INT(11)      NOT NULL AUTO_INCREMENT,
  first_name      VARCHAR(255) NOT NULL,
  last_name       VARCHAR(255) NOT NULL,
  email           VARCHAR(255) NOT NULL,
  username        VARCHAR(255) NOT NULL,
  hashed_password VARCHAR(255) NOT NULL,
  PRIMARY KEY (id)
);

-- Sample content
INSERT INTO subjects (menu_name, position, visible) VALUES
  ('About Us', 1, 1),
  ('Accounts', 2, 1),
  ('Loans',    3, 0);

INSERT INTO pages (subject_id, menu_name, position, visible, content) VALUES
  (1, 'Our History', 1, 1, '<p>Umm Ghuwailina Repair Shop — a PHP/MySQL CMS.</p>'),
  (2, 'Current Accounts', 1, 1, '<p>Details about current accounts.</p>');

-- Admin login  ->  username: admin   password: Password1!
INSERT INTO admins (first_name, last_name, email, username, hashed_password) VALUES
  ('Site', 'Admin', 'admin@example.com', 'admin', '$2b$12$HHLPSVu6u9URYqXhyvIqZ.8PWP/8tvRK5KtyfC4dvZMWJW4LbGRxi');