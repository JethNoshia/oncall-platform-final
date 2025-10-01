-- OnCall Platform - Complete Database Schema
-- For Blue Collar, White Collar, and Client user types

-- Create database
CREATE DATABASE IF NOT EXISTS oncall_platform;
USE oncall_platform;

-- Set character set and collation
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

-- =============================================
-- CORE TABLES
-- =============================================

-- Users table (Main user accounts)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE,
    email VARCHAR(100) UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    user_type ENUM('blue_collar', 'white_collar', 'client', 'admin') NOT NULL,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    phone VARCHAR(20),
    location VARCHAR(100),
    profile_image VARCHAR(255),
    membership_status ENUM('free', 'premium') DEFAULT 'free',
    membership_expires DATE NULL,
    email_verified BOOLEAN DEFAULT FALSE,
    email_verification_token VARCHAR(100),
    password_reset_token VARCHAR(100),
    password_reset_expires DATETIME NULL,
    last_login DATETIME NULL,
    login_attempts INT DEFAULT 0,
    locked_until DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE,
    
    INDEX idx_email (email),
    INDEX idx_username (username),
    INDEX idx_phone (phone),
    INDEX idx_user_type (user_type),
    INDEX idx_location (location),
    INDEX idx_membership (membership_status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Worker profiles table (Blue Collar & White Collar)
CREATE TABLE worker_profiles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    worker_type ENUM('blue_collar', 'white_collar') NOT NULL,
    skills TEXT,
    experience_years INT DEFAULT 0,
    hourly_rate DECIMAL(10,2),
    availability TEXT,
    portfolio_url VARCHAR(255),
    rating DECIMAL(3,2) DEFAULT 0.00,
    total_jobs_completed INT DEFAULT 0,
    total_jobs_applied INT DEFAULT 0,
    total_earnings DECIMAL(12,2) DEFAULT 0.00,
    bio TEXT,
    certifications TEXT,
    languages VARCHAR(255),
    education TEXT,
    work_history TEXT,
    profile_completeness INT DEFAULT 0,
    is_verified BOOLEAN DEFAULT FALSE,
    verification_documents TEXT,
    availability_status ENUM('available', 'busy', 'unavailable') DEFAULT 'available',
    job_preferences TEXT,
    work_radius INT DEFAULT 50, -- km radius for job search
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_worker_type (worker_type),
    INDEX idx_skills (skills(100)),
    INDEX idx_rating (rating),
    INDEX idx_hourly_rate (hourly_rate),
    INDEX idx_location_user (user_id),
    INDEX idx_availability (availability_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Client profiles table (White Collar Employers & Clients)
CREATE TABLE client_profiles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    company_name VARCHAR(100),
    company_description TEXT,
    job_title VARCHAR(100),
    industry VARCHAR(100),
    company_size ENUM('1-10', '11-50', '51-200', '201-500', '500+'),
    work_type ENUM('full_time', 'part_time', 'contract', 'temporary', 'internship', 'freelance'),
    pay_type ENUM('hourly', 'daily', 'weekly', 'monthly', 'project', 'annual'),
    pay_range_min DECIMAL(10,2),
    pay_range_max DECIMAL(10,2),
    website VARCHAR(255),
    total_jobs_posted INT DEFAULT 0,
    total_workers_hired INT DEFAULT 0,
    total_spent DECIMAL(12,2) DEFAULT 0.00,
    average_rating DECIMAL(3,2) DEFAULT 0.00,
    hiring_preferences TEXT,
    company_benefits TEXT,
    is_company_verified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_company_name (company_name),
    INDEX idx_industry (industry),
    INDEX idx_company_size (company_size),
    INDEX idx_pay_range (pay_range_min, pay_range_max),
    INDEX idx_work_type (work_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- JOB MANAGEMENT TABLES
-- =============================================

-- Job categories
CREATE TABLE job_categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    category_type ENUM('blue_collar', 'white_collar', 'both') DEFAULT 'both',
    icon VARCHAR(100),
    is_active BOOLEAN DEFAULT TRUE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_category_type (category_type),
    INDEX idx_is_active (is_active),
    INDEX idx_sort_order (sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Jobs table
CREATE TABLE jobs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    client_id INT NOT NULL,
    category_id INT,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    job_type ENUM('blue_collar', 'white_collar') NOT NULL,
    employment_type ENUM('full_time', 'part_time', 'contract', 'temporary', 'internship', 'freelance') NOT NULL,
    required_skills TEXT,
    experience_required ENUM('entry', 'mid', 'senior', 'executive') DEFAULT 'entry',
    budget_min DECIMAL(10,2),
    budget_max DECIMAL(10,2),
    budget_type ENUM('hourly', 'daily', 'weekly', 'monthly', 'project', 'annual') NOT NULL,
    location VARCHAR(100),
    is_remote BOOLEAN DEFAULT FALSE,
    deadline DATE,
    start_date DATE,
    duration VARCHAR(50), -- e.g., "3 months", "1 year", "ongoing"
    status ENUM('draft', 'open', 'in_progress', 'completed', 'cancelled', 'closed', 'paused') DEFAULT 'open',
    priority_level ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    applications_count INT DEFAULT 0,
    views_count INT DEFAULT 0,
    featured BOOLEAN DEFAULT FALSE,
    featured_expires DATETIME NULL,
    benefits TEXT,
    requirements TEXT,
    responsibilities TEXT,
    company_culture TEXT,
    contact_email VARCHAR(100),
    contact_phone VARCHAR(20),
    application_deadline DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES job_categories(id) ON DELETE SET NULL,
    INDEX idx_job_type (job_type),
    INDEX idx_employment_type (employment_type),
    INDEX idx_status (status),
    INDEX idx_location (location),
    INDEX idx_budget_range (budget_min, budget_max),
    INDEX idx_deadline (deadline),
    INDEX idx_created_at (created_at),
    INDEX idx_featured (featured),
    INDEX idx_client_id (client_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Job applications
CREATE TABLE job_applications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    job_id INT NOT NULL,
    worker_id INT NOT NULL,
    proposal TEXT NOT NULL,
    proposed_rate DECIMAL(10,2),
    proposed_rate_type ENUM('hourly', 'daily', 'weekly', 'monthly', 'project', 'annual'),
    estimated_duration VARCHAR(50),
    cover_letter TEXT,
    portfolio_links TEXT,
    availability_start DATE,
    status ENUM('pending', 'accepted', 'rejected', 'withdrawn', 'shortlisted') DEFAULT 'pending',
    client_viewed BOOLEAN DEFAULT FALSE,
    client_notes TEXT,
    rejection_reason TEXT,
    worker_rating INT NULL CHECK (worker_rating >= 1 AND worker_rating <= 5),
    client_rating INT NULL CHECK (client_rating >= 1 AND client_rating <= 5),
    worker_feedback TEXT,
    client_feedback TEXT,
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    responded_at DATETIME NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
    FOREIGN KEY (worker_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_application (job_id, worker_id),
    INDEX idx_status (status),
    INDEX idx_worker_id (worker_id),
    INDEX idx_applied_at (applied_at),
    INDEX idx_client_viewed (client_viewed)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- CONTRACT & WORK MANAGEMENT
-- =============================================

-- Contracts
CREATE TABLE contracts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    job_id INT NOT NULL,
    worker_id INT NOT NULL,
    client_id INT NOT NULL,
    application_id INT NOT NULL,
    contract_number VARCHAR(50) UNIQUE,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    agreed_rate DECIMAL(10,2) NOT NULL,
    rate_type ENUM('hourly', 'daily', 'weekly', 'monthly', 'project', 'annual') NOT NULL,
    start_date DATE,
    end_date DATE,
    actual_start_date DATE,
    actual_end_date DATE,
    status ENUM('pending', 'active', 'completed', 'cancelled', 'paused', 'terminated') DEFAULT 'pending',
    total_amount DECIMAL(12,2) DEFAULT 0.00,
    paid_amount DECIMAL(12,2) DEFAULT 0.00,
    hours_worked DECIMAL(8,2) DEFAULT 0.00,
    milestones TEXT,
    terms_conditions TEXT,
    cancellation_reason TEXT,
    completion_notes TEXT,
    client_satisfaction INT NULL CHECK (client_satisfaction >= 1 AND client_satisfaction <= 5),
    worker_satisfaction INT NULL CHECK (worker_satisfaction >= 1 AND worker_satisfaction <= 5),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
    FOREIGN KEY (worker_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (application_id) REFERENCES job_applications(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_worker_id (worker_id),
    INDEX idx_client_id (client_id),
    INDEX idx_contract_number (contract_number),
    INDEX idx_start_date (start_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Time tracking (for hourly contracts)
CREATE TABLE time_entries (
    id INT PRIMARY KEY AUTO_INCREMENT,
    contract_id INT NOT NULL,
    worker_id INT NOT NULL,
    work_date DATE NOT NULL,
    start_time TIME,
    end_time TIME,
    hours_worked DECIMAL(4,2) NOT NULL,
    description TEXT,
    status ENUM('draft', 'submitted', 'approved', 'rejected') DEFAULT 'draft',
    approved_by INT NULL,
    approved_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (contract_id) REFERENCES contracts(id) ON DELETE CASCADE,
    FOREIGN KEY (worker_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_contract_id (contract_id),
    INDEX idx_work_date (work_date),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- PAYMENT & FINANCIAL TABLES
-- =============================================

-- Payments
CREATE TABLE payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    contract_id INT NULL,
    payment_type ENUM('membership', 'job_payment', 'withdrawal', 'refund', 'fee', 'bonus') NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    fee DECIMAL(10,2) DEFAULT 0.00,
    tax DECIMAL(10,2) DEFAULT 0.00,
    net_amount DECIMAL(10,2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'PHP',
    payment_method ENUM('credit_card', 'debit_card', 'gcash', 'paymaya', 'bank_transfer', 'cash') NOT NULL,
    transaction_id VARCHAR(100),
    reference_number VARCHAR(100),
    gateway_response TEXT,
    status ENUM('pending', 'processing', 'completed', 'failed', 'refunded', 'cancelled') DEFAULT 'pending',
    payment_date DATETIME,
    processed_at DATETIME NULL,
    description TEXT,
    invoice_number VARCHAR(50),
    receipt_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (contract_id) REFERENCES contracts(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_payment_type (payment_type),
    INDEX idx_transaction_id (transaction_id),
    INDEX idx_payment_date (payment_date),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Invoices
CREATE TABLE invoices (
    id INT PRIMARY KEY AUTO_INCREMENT,
    contract_id INT NOT NULL,
    client_id INT NOT NULL,
    worker_id INT NOT NULL,
    invoice_number VARCHAR(50) UNIQUE NOT NULL,
    invoice_date DATE NOT NULL,
    due_date DATE NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    tax_amount DECIMAL(10,2) DEFAULT 0.00,
    fee_amount DECIMAL(10,2) DEFAULT 0.00,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('draft', 'sent', 'paid', 'overdue', 'cancelled') DEFAULT 'draft',
    payment_terms VARCHAR(100) DEFAULT '30 days',
    notes TEXT,
    paid_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (contract_id) REFERENCES contracts(id) ON DELETE CASCADE,
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (worker_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_invoice_number (invoice_number),
    INDEX idx_status (status),
    INDEX idx_due_date (due_date),
    INDEX idx_client_id (client_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- COMMUNICATION TABLES
-- =============================================

-- Messages
CREATE TABLE messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    sender_id INT NOT NULL,
    recipient_id INT NOT NULL,
    job_id INT NULL,
    contract_id INT NULL,
    parent_message_id INT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    attachments TEXT,
    is_read BOOLEAN DEFAULT FALSE,
    message_type ENUM('direct', 'job_inquiry', 'contract', 'system', 'notification') DEFAULT 'direct',
    priority ENUM('low', 'normal', 'high', 'urgent') DEFAULT 'normal',
    read_at DATETIME NULL,
    deleted_by_sender BOOLEAN DEFAULT FALSE,
    deleted_by_recipient BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (recipient_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE SET NULL,
    FOREIGN KEY (contract_id) REFERENCES contracts(id) ON DELETE SET NULL,
    FOREIGN KEY (parent_message_id) REFERENCES messages(id) ON DELETE SET NULL,
    INDEX idx_recipient_id (recipient_id),
    INDEX idx_sender_id (sender_id),
    INDEX idx_is_read (is_read),
    INDEX idx_created_at (created_at),
    INDEX idx_message_type (message_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Notifications
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('job_match', 'application', 'message', 'payment', 'system', 'contract', 'review') NOT NULL,
    related_id INT NULL,
    related_type ENUM('job', 'application', 'contract', 'payment', 'message', 'user') NULL,
    is_read BOOLEAN DEFAULT FALSE,
    action_url VARCHAR(255),
    expires_at DATETIME NULL,
    read_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_is_read (is_read),
    INDEX idx_type (type),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- REVIEW & RATING TABLES
-- =============================================

-- Reviews
CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    contract_id INT NOT NULL,
    reviewer_id INT NOT NULL,
    reviewee_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    review_title VARCHAR(200),
    review_text TEXT,
    work_quality_rating INT NULL CHECK (work_quality_rating >= 1 AND work_quality_rating <= 5),
    communication_rating INT NULL CHECK (communication_rating >= 1 AND communication_rating <= 5),
    timeliness_rating INT NULL CHECK (timeliness_rating >= 1 AND timeliness_rating <= 5),
    professionalism_rating INT NULL CHECK (professionalism_rating >= 1 AND professionalism_rating <= 5),
    is_public BOOLEAN DEFAULT TRUE,
    is_featured BOOLEAN DEFAULT FALSE,
    helpful_votes INT DEFAULT 0,
    response_text TEXT,
    response_date DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (contract_id) REFERENCES contracts(id) ON DELETE CASCADE,
    FOREIGN KEY (reviewer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (reviewee_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_reviewee_id (reviewee_id),
    INDEX idx_rating (rating),
    INDEX idx_created_at (created_at),
    INDEX idx_is_public (is_public)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- SYSTEM & ADMIN TABLES
-- =============================================

-- System settings
CREATE TABLE system_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type ENUM('string', 'number', 'boolean', 'json') DEFAULT 'string',
    description TEXT,
    is_public BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_setting_key (setting_key),
    INDEX idx_is_public (is_public)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Activity logs
CREATE TABLE activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NULL,
    activity_type VARCHAR(50) NOT NULL,
    activity_description TEXT NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    related_table VARCHAR(50) NULL,
    related_id INT NULL,
    metadata JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_activity_type (activity_type),
    INDEX idx_created_at (created_at),
    INDEX idx_related (related_table, related_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- File uploads
CREATE TABLE file_uploads (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    original_filename VARCHAR(255) NOT NULL,
    stored_filename VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size INT NOT NULL,
    mime_type VARCHAR(100) NOT NULL,
    file_type ENUM('profile_image', 'portfolio', 'document', 'certificate', 'contract', 'other') NOT NULL,
    related_table VARCHAR(50) NULL,
    related_id INT NULL,
    is_public BOOLEAN DEFAULT FALSE,
    download_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_file_type (file_type),
    INDEX idx_related (related_table, related_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- INSERT DEFAULT DATA
-- =============================================

-- Default job categories
INSERT INTO job_categories (name, description, category_type, icon, sort_order) VALUES
-- Blue Collar Categories
('Construction & Building', 'Construction, renovation, carpentry, masonry', 'blue_collar', '🏗️', 1),
('Electrical & Electronics', 'Electrical installation, repair, electronics', 'blue_collar', '⚡', 2),
('Plumbing & Water Systems', 'Plumbing installation, repair, water systems', 'blue_collar', '🔧', 3),
('Automotive & Mechanical', 'Auto repair, mechanical work, machinery', 'blue_collar', '🚗', 4),
('Welding & Metalwork', 'Welding, metal fabrication, ironwork', 'blue_collar', '🔥', 5),
('Maintenance & Repair', 'General maintenance, equipment repair', 'blue_collar', '🛠️', 6),
('Landscaping & Gardening', 'Landscaping, gardening, outdoor maintenance', 'blue_collar', '🌱', 7),
('Security & Safety', 'Security guard, safety inspector', 'blue_collar', '🛡️', 8),
('Transportation & Logistics', 'Driving, delivery, logistics', 'blue_collar', '🚛', 9),
('Food Service & Kitchen', 'Cooking, food preparation, kitchen work', 'blue_collar', '👨‍🍳', 10),

-- White Collar Categories
('Information Technology', 'Software development, IT support, programming', 'white_collar', '💻', 11),
('Marketing & Advertising', 'Digital marketing, advertising, social media', 'white_collar', '📈', 12),
('Finance & Accounting', 'Accounting, bookkeeping, financial analysis', 'white_collar', '💰', 13),
('Human Resources', 'HR management, recruitment, training', 'white_collar', '👥', 14),
('Administrative & Clerical', 'Office administration, data entry, clerical work', 'white_collar', '📋', 15),
('Sales & Customer Service', 'Sales, customer support, account management', 'white_collar', '🤝', 16),
('Healthcare & Medical', 'Nursing, medical assistance, healthcare', 'white_collar', '🏥', 17),
('Education & Training', 'Teaching, tutoring, training, education', 'white_collar', '🎓', 18),
('Legal & Compliance', 'Legal services, compliance, paralegal work', 'white_collar', '⚖️', 19),
('Design & Creative', 'Graphic design, web design, creative work', 'white_collar', '🎨', 20),
('Engineering & Technical', 'Engineering, technical consulting, project management', 'white_collar', '🔬', 21),
('Management & Leadership', 'Management, executive roles, leadership', 'white_collar', '👔', 22);

-- Default system settings
INSERT INTO system_settings (setting_key, setting_value, setting_type, description, is_public) VALUES
('site_name', 'OnCall', 'string', 'Website name', true),
('site_description', 'Connect skilled workers and clients in Sorsogon City', 'string', 'Website description', true),
('platform_fee_percentage', '5.0', 'number', 'Platform fee percentage', false),
('premium_monthly_price', '299.00', 'number', 'Premium membership monthly price in PHP', true),
('premium_yearly_price', '2990.00', 'number', 'Premium membership yearly price in PHP', true),
('max_file_upload_size', '10485760', 'number', 'Maximum file upload size in bytes (10MB)', false),
('job_expiry_days', '30', 'number', 'Default job posting expiry in days', false),
('email_verification_required', 'true', 'boolean', 'Require email verification for new accounts', false),
('maintenance_mode', 'false', 'boolean', 'Enable maintenance mode', false);

-- Create default admin user (password: admin123)
INSERT INTO users (username, email, password_hash, user_type, first_name, last_name, location, is_active, email_verified) VALUES
('admin', 'admin@oncall.ph', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'System', 'Administrator', 'Sorsogon City', TRUE, TRUE);

-- =============================================
-- TRIGGERS & STORED PROCEDURES
-- =============================================

-- Trigger to update job application count when new application is submitted
DELIMITER //
CREATE TRIGGER update_job_application_count 
AFTER INSERT ON job_applications 
FOR EACH ROW
BEGIN
    UPDATE jobs SET applications_count = applications_count + 1 WHERE id = NEW.job_id;
END//

-- Trigger to update worker total jobs when contract is completed
CREATE TRIGGER update_worker_completed_jobs 
AFTER UPDATE ON contracts 
FOR EACH ROW
BEGIN
    IF NEW.status = 'completed' AND OLD.status != 'completed' THEN
        UPDATE worker_profiles SET total_jobs_completed = total_jobs_completed + 1 WHERE user_id = NEW.worker_id;
    END IF;
END//

-- Trigger to update average rating when new review is added
CREATE TRIGGER update_user_rating 
AFTER INSERT ON reviews 
FOR EACH ROW
BEGIN
    UPDATE worker_profiles 
    SET rating = (SELECT AVG(rating) FROM reviews WHERE reviewee_id = NEW.reviewee_id) 
    WHERE user_id = NEW.reviewee_id;
END//

DELIMITER ;

-- =============================================
-- VIEWS FOR COMMON QUERIES
-- =============================================

-- View for active jobs with client information
CREATE VIEW active_jobs_view AS
SELECT 
    j.*,
    u.first_name as client_first_name,
    u.last_name as client_last_name,
    u.phone as client_phone,
    u.location as client_location,
    cp.company_name,
    jc.name as category_name
FROM jobs j
JOIN users u ON j.client_id = u.id
LEFT JOIN client_profiles cp ON u.id = cp.user_id
LEFT JOIN job_categories jc ON j.category_id = jc.id
WHERE j.status = 'open' AND u.is_active = TRUE;

-- View for worker profiles with user information
CREATE VIEW worker_profiles_view AS
SELECT 
    wp.*,
    u.username,
    u.email,
    u.first_name,
    u.last_name,
    u.phone,
    u.location,
    u.profile_image,
    u.membership_status,
    u.is_active,
    u.created_at as user_created_at
FROM worker_profiles wp
JOIN users u ON wp.user_id = u.id
WHERE u.is_active = TRUE;

-- =============================================
-- INDEXES FOR PERFORMANCE OPTIMIZATION
-- =============================================

-- Additional composite indexes for common queries
CREATE INDEX idx_jobs_location_type ON jobs(location, job_type, status);
CREATE INDEX idx_jobs_budget_location ON jobs(budget_min, budget_max, location);
CREATE INDEX idx_applications_worker_status ON job_applications(worker_id, status);
CREATE INDEX idx_contracts_worker_status ON contracts(worker_id, status);
CREATE INDEX idx_messages_recipient_read ON messages(recipient_id, is_read);
CREATE INDEX idx_notifications_user_read ON notifications(user_id, is_read);

-- Full-text search indexes for better search functionality
ALTER TABLE jobs ADD FULLTEXT(title, description, required_skills);
ALTER TABLE worker_profiles ADD FULLTEXT(skills, bio);
ALTER TABLE client_profiles ADD FULLTEXT(company_description, hiring_preferences);

-- =============================================
-- STORED PROCEDURES FOR COMMON OPERATIONS
-- =============================================

DELIMITER //

-- Procedure to get recommended jobs for a worker
CREATE PROCEDURE GetRecommendedJobs(
    IN worker_user_id INT,
    IN job_limit INT DEFAULT 10
)
BEGIN
    DECLARE worker_location VARCHAR(100);
    DECLARE worker_skills TEXT;
    DECLARE worker_type ENUM('blue_collar', 'white_collar');
    
    -- Get worker information
    SELECT u.location, wp.skills, wp.worker_type 
    INTO worker_location, worker_skills, worker_type
    FROM users u 
    JOIN worker_profiles wp ON u.id = wp.user_id 
    WHERE u.id = worker_user_id;
    
    -- Return recommended jobs based on location, skills, and worker type
    SELECT j.*, 
           u.first_name as client_name,
           cp.company_name,
           (
               CASE 
                   WHEN j.location = worker_location THEN 40
                   WHEN j.location LIKE CONCAT('%', SUBSTRING_INDEX(worker_location, ',', 1), '%') THEN 25
                   ELSE 10
               END +
               CASE 
                   WHEN MATCH(j.required_skills) AGAINST(worker_skills IN NATURAL LANGUAGE MODE) THEN 35
                   ELSE 5
               END +
               CASE 
                   WHEN j.job_type = worker_type THEN 25
                   ELSE 5
               END
           ) as match_score
    FROM jobs j
    JOIN users u ON j.client_id = u.id
    LEFT JOIN client_profiles cp ON u.id = cp.user_id
    WHERE j.status = 'open' 
      AND j.job_type = worker_type
      AND u.is_active = TRUE
      AND j.id NOT IN (
          SELECT job_id FROM job_applications WHERE worker_id = worker_user_id
      )
    ORDER BY match_score DESC, j.created_at DESC
    LIMIT job_limit;
END//

-- Procedure to get worker statistics
CREATE PROCEDURE GetWorkerStats(IN worker_user_id INT)
BEGIN
    SELECT 
        (SELECT COUNT(*) FROM job_applications WHERE worker_id = worker_user_id) as total_applications,
        (SELECT COUNT(*) FROM job_applications WHERE worker_id = worker_user_id AND status = 'accepted') as accepted_applications,
        (SELECT COUNT(*) FROM contracts WHERE worker_id = worker_user_id AND status = 'completed') as completed_jobs,
        (SELECT COUNT(*) FROM contracts WHERE worker_id = worker_user_id AND status = 'active') as active_contracts,
        (SELECT COALESCE(SUM(total_amount), 0) FROM contracts WHERE worker_id = worker_user_id AND status = 'completed') as total_earnings,
        (SELECT COALESCE(AVG(rating), 0) FROM reviews WHERE reviewee_id = worker_user_id) as average_rating,
        (SELECT COUNT(*) FROM reviews WHERE reviewee_id = worker_user_id) as total_reviews;
END//

-- Procedure to get client statistics
CREATE PROCEDURE GetClientStats(IN client_user_id INT)
BEGIN
    SELECT 
        (SELECT COUNT(*) FROM jobs WHERE client_id = client_user_id) as total_jobs_posted,
        (SELECT COUNT(*) FROM jobs WHERE client_id = client_user_id AND status = 'open') as open_jobs,
        (SELECT COUNT(*) FROM contracts WHERE client_id = client_user_id AND status = 'completed') as completed_projects,
        (SELECT COUNT(*) FROM contracts WHERE client_id = client_user_id AND status = 'active') as active_contracts,
        (SELECT COALESCE(SUM(total_amount), 0) FROM contracts WHERE client_id = client_user_id AND status = 'completed') as total_spent,
        (SELECT COALESCE(AVG(client_satisfaction), 0) FROM contracts WHERE client_id = client_user_id AND client_satisfaction IS NOT NULL) as average_satisfaction,
        (SELECT COUNT(DISTINCT worker_id) FROM contracts WHERE client_id = client_user_id) as unique_workers_hired;
END//

-- Procedure to update user profile completeness
CREATE PROCEDURE UpdateProfileCompleteness(IN user_id INT)
BEGIN
    DECLARE user_type_val VARCHAR(20);
    DECLARE completeness_score INT DEFAULT 0;
    
    SELECT user_type INTO user_type_val FROM users WHERE id = user_id;
    
    IF user_type_val IN ('blue_collar', 'white_collar') THEN
        -- Calculate worker profile completeness
        SELECT 
            (CASE WHEN u.first_name IS NOT NULL AND u.first_name != '' THEN 10 ELSE 0 END) +
            (CASE WHEN u.last_name IS NOT NULL AND u.last_name != '' THEN 10 ELSE 0 END) +
            (CASE WHEN u.email IS NOT NULL AND u.email != '' THEN 10 ELSE 0 END) +
            (CASE WHEN u.phone IS NOT NULL AND u.phone != '' THEN 10 ELSE 0 END) +
            (CASE WHEN u.location IS NOT NULL AND u.location != '' THEN 10 ELSE 0 END) +
            (CASE WHEN wp.skills IS NOT NULL AND wp.skills != '' THEN 15 ELSE 0 END) +
            (CASE WHEN wp.bio IS NOT NULL AND wp.bio != '' THEN 10 ELSE 0 END) +
            (CASE WHEN wp.hourly_rate IS NOT NULL AND wp.hourly_rate > 0 THEN 10 ELSE 0 END) +
            (CASE WHEN u.profile_image IS NOT NULL AND u.profile_image != '' THEN 15 ELSE 0 END)
        INTO completeness_score
        FROM users u 
        LEFT JOIN worker_profiles wp ON u.id = wp.user_id 
        WHERE u.id = user_id;
        
        UPDATE worker_profiles SET profile_completeness = completeness_score WHERE user_id = user_id;
    END IF;
END//

DELIMITER ;

-- =============================================
-- SAMPLE DATA FOR TESTING
-- =============================================

-- Sample Blue Collar Worker
INSERT INTO users (username, email, password_hash, user_type, first_name, last_name, phone, location, is_active, email_verified) VALUES
('juan_electrician', 'juan@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'blue_collar', 'Juan', 'Cruz', '+639123456789', 'Sorsogon City', TRUE, TRUE);

INSERT INTO worker_profiles (user_id, worker_type, skills, experience_years, hourly_rate, bio, availability_status) VALUES
(LAST_INSERT_ID(), 'blue_collar', 'Electrical Installation, Wiring, Circuit Repair, Panel Installation', 5, 250.00, 'Experienced electrician specializing in residential and commercial electrical work.', 'available');

-- Sample White Collar Professional
INSERT INTO users (username, email, password_hash, user_type, first_name, last_name, phone, location, is_active, email_verified) VALUES
('maria_developer', 'maria@email.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'white_collar', 'Maria', 'Santos', '+639987654321', 'Sorsogon City', TRUE, TRUE);

INSERT INTO worker_profiles (user_id, worker_type, skills, experience_years, hourly_rate, bio, availability_status) VALUES
(LAST_INSERT_ID(), 'white_collar', 'Web Development, PHP, JavaScript, MySQL, Project Management', 7, 500.00, 'Full-stack developer with expertise in web applications and database design.', 'available');

-- Sample Client
INSERT INTO users (username, password_hash, user_type, first_name, phone, is_active, email_verified) VALUES
('client_abc', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client', 'ABC Company', '+639111222333', TRUE, TRUE);

INSERT INTO client_profiles (user_id, company_name, industry, company_size) VALUES
(LAST_INSERT_ID(), 'ABC Construction', 'construction', '11-50');

-- Sample Jobs
SET @client_id = (SELECT id FROM users WHERE username = 'client_abc');

INSERT INTO jobs (client_id, category_id, title, description, job_type, employment_type, required_skills, budget_min, budget_max, budget_type, location, status) VALUES
(@client_id, 1, 'House Electrical Wiring', 'Need experienced electrician for complete house wiring project', 'blue_collar', 'contract', 'Electrical Installation, House Wiring, Safety Protocols', 15000.00, 25000.00, 'project', 'Sorsogon City', 'open'),
(@client_id, 11, 'Company Website Development', 'Looking for web developer to create company website with admin panel', 'white_collar', 'freelance', 'PHP, MySQL, JavaScript, Web Development', 50000.00, 80000.00, 'project', 'Sorsogon City', 'open');

-- =============================================
-- MAINTENANCE PROCEDURES
-- =============================================

DELIMITER //

-- Procedure to clean up old data
CREATE PROCEDURE CleanupOldData()
BEGIN
    -- Delete old activity logs (older than 1 year)
    DELETE FROM activity_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL 1 YEAR);
    
    -- Delete old notifications (older than 3 months and read)
    DELETE FROM notifications WHERE created_at < DATE_SUB(NOW(), INTERVAL 3 MONTH) AND is_read = TRUE;
    
    -- Update expired job postings
    UPDATE jobs SET status = 'closed' WHERE deadline < CURDATE() AND status = 'open';
    
    -- Update expired premium memberships
    UPDATE users SET membership_status = 'free' WHERE membership_expires < CURDATE() AND membership_status = 'premium';
    
    SELECT 'Cleanup completed successfully' as message;
END//

-- Procedure to generate platform statistics
CREATE PROCEDURE GetPlatformStats()
BEGIN
    SELECT 
        (SELECT COUNT(*) FROM users WHERE user_type = 'blue_collar' AND is_active = TRUE) as total_blue_collar,
        (SELECT COUNT(*) FROM users WHERE user_type = 'white_collar' AND is_active = TRUE) as total_white_collar,
        (SELECT COUNT(*) FROM users WHERE user_type = 'client' AND is_active = TRUE) as total_clients,
        (SELECT COUNT(*) FROM jobs WHERE status = 'open') as open_jobs,
        (SELECT COUNT(*) FROM jobs WHERE status = 'completed') as completed_jobs,
        (SELECT COUNT(*) FROM contracts WHERE status = 'active') as active_contracts,
        (SELECT COALESCE(SUM(total_amount), 0) FROM contracts WHERE status = 'completed') as total_platform_volume,
        (SELECT COUNT(*) FROM users WHERE membership_status = 'premium') as premium_users,
        (SELECT COUNT(*) FROM job_applications WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)) as applications_last_30_days,
        (SELECT COUNT(*) FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)) as new_users_last_30_days;
END//

DELIMITER ;

-- =============================================
-- SECURITY CONFIGURATIONS
-- =============================================

-- Create specific user roles for application
CREATE USER IF NOT EXISTS 'oncall_app'@'localhost' IDENTIFIED BY 'secure_password_here';
GRANT SELECT, INSERT, UPDATE, DELETE ON oncall_platform.* TO 'oncall_app'@'localhost';
GRANT EXECUTE ON oncall_platform.* TO 'oncall_app'@'localhost';

-- Create read-only user for reporting
CREATE USER IF NOT EXISTS 'oncall_readonly'@'localhost' IDENTIFIED BY 'readonly_password_here';
GRANT SELECT ON oncall_platform.* TO 'oncall_readonly'@'localhost';

-- Apply changes
FLUSH PRIVILEGES;

-- =============================================
-- FINAL NOTES
-- =============================================

/*
INSTALLATION INSTRUCTIONS:

1. Save this file as 'oncall_database.sql'

2. Run in MySQL/MariaDB:
   mysql -u root -p < oncall_database.sql

3. Update your config/database.php with:
   - Database name: oncall_platform
   - Username: oncall_app
   - Password: (set secure password above)

4. Test the installation:
   - Default admin login: admin@oncall.ph / admin123
   - Database includes sample data for testing

FEATURES INCLUDED:
✅ Complete user management (Blue Collar, White Collar, Client)
✅ Job posting and application system
✅ Contract and payment management
✅ Review and rating system
✅ Messaging and notifications
✅ File upload handling
✅ Activity logging and audit trails
✅ Performance optimized with indexes
✅ Stored procedures for common operations
✅ Sample data for testing
✅ Security configurations
✅ Maintenance procedures

NEXT STEPS:
1. Update passwords in security section
2. Configure file upload directories
3. Set up email service for notifications
4. Configure payment gateway integration
5. Set up backup procedures
*/

-- End of OnCall Platform Database Schema