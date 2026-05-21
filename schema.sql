-- ============================================================
-- Iqra365 Cloud Solutions - Database Schema
-- ============================================================

CREATE DATABASE IF NOT EXISTS iqra365_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE iqra365_db;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(30),
    company VARCHAR(150),
    country VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Contact messages table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(30),
    service VARCHAR(100),
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Blog posts table
CREATE TABLE IF NOT EXISTS blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    excerpt TEXT,
    content LONGTEXT NOT NULL,
    category VARCHAR(100) DEFAULT 'General',
    image_url VARCHAR(255),
    author VARCHAR(100) DEFAULT 'Iqra365 Team',
    is_published TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Admin table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Newsletter subscribers
CREATE TABLE IF NOT EXISTS newsletter_subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- Seed Data
-- ============================================================

-- Default admin (password: Admin@365)
INSERT INTO admins (username, email, password_hash) VALUES
('admin', 'admin@iqra365.com', '$2y$12$eImiTXuWVxfM37uY4JANjQ==');

-- Sample blog posts
INSERT INTO blog_posts (title, slug, excerpt, content, category, author) VALUES
(
  'Getting Started with Microsoft Azure: A Complete Guide',
  'getting-started-microsoft-azure',
  'Microsoft Azure is one of the most powerful cloud platforms available today. Learn how to set up your first Azure environment securely and efficiently.',
  '<p>Microsoft Azure offers over 200 products and cloud services designed to help you bring new solutions to life. Whether you''re building, running, or managing applications across multiple clouds, on-premises, or at the edge, Azure has the tools and infrastructure you need.</p><h2>Why Choose Azure?</h2><p>Azure provides unmatched hybrid capabilities, developer tools, and compliance coverage. With 60+ regions worldwide, Azure has more global regions than any other cloud provider.</p><h2>Setting Up Your First Azure Environment</h2><p>Start with a free Azure account and explore the portal. Begin with resource groups, then move to virtual machines, storage accounts, and networking.</p>',
  'Azure',
  'Iqra365 Team'
),
(
  'Microsoft 365 Migration: Best Practices for Businesses',
  'microsoft-365-migration-best-practices',
  'Migrating to Microsoft 365 can transform your business productivity. Here are the proven strategies we use to ensure a seamless, zero-downtime migration.',
  '<p>Microsoft 365 migration requires careful planning, especially for organizations with existing on-premises Exchange or older Office installations.</p><h2>Pre-Migration Assessment</h2><p>Before migrating, audit your current environment, identify dependencies, and create a detailed migration plan.</p><h2>Migration Approaches</h2><p>Cutover migration works best for smaller organizations, while staged or hybrid migrations suit larger enterprises.</p>',
  'Microsoft 365',
  'Iqra365 Team'
),
(
  'Zero Trust Security: Protecting Your Cloud Infrastructure',
  'zero-trust-security-cloud-infrastructure',
  'The Zero Trust security model has become the gold standard for cloud security. Learn how Microsoft Entra ID and Azure Defender can protect your organization.',
  '<p>Zero Trust is a security concept centered on the belief that organizations should not automatically trust anything inside or outside their perimeters.</p><h2>Core Principles of Zero Trust</h2><p>Verify explicitly, use least privilege access, and assume breach are the three pillars of Zero Trust architecture.</p><h2>Implementing Zero Trust with Microsoft</h2><p>Microsoft Entra ID provides identity-based access control, while Microsoft Defender for Cloud offers advanced threat protection.</p>',
  'Security',
  'Iqra365 Team'
);

-- ============================================================
-- IMPORTANT: After importing, update admin password:
-- Run this PHP snippet once to generate the correct hash:
-- echo password_hash('Admin@365', PASSWORD_BCRYPT, ['cost'=>12]);
-- Then UPDATE admins SET password_hash='<generated_hash>' WHERE username='admin';
-- ============================================================
