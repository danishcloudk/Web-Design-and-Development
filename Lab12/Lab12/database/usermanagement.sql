-- ============================================
-- User Management System - Database Setup
-- Lab 12: CodeIgniter 4 CRUD
-- Student: Danish (Reg: 23MDBCS448)
-- UET Mardan
-- ============================================

CREATE DATABASE IF NOT EXISTS usermanagement;
USE usermanagement;

CREATE TABLE IF NOT EXISTS users (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(11)  NOT NULL
);

INSERT INTO users (name, email, phone) VALUES
('Danish Ahmad',   'danish@example.com',  '03001234567'),
('Ali Hassan',     'ali@example.com',     '03111234567'),
('Sara Khan',      'sara@example.com',    '03211234567'),
('Usman Tariq',    'usman@example.com',   '03331234567');
