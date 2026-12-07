-- =====================================================================
-- PUSL2019 Information Management & Retrieval - Coursework C1
-- AI Projects and Services Freelancing Platform
-- Target DBMS : MySQL 8.0+ (also runs on MariaDB 10.5+)
-- Section     : 1. Database and table definitions (DDL)
-- =====================================================================
DROP DATABASE IF EXISTS ai_freelance_platform;
CREATE DATABASE ai_freelance_platform
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ai_freelance_platform;

-- ---------------------------------------------------------------------
-- Reference tables: AI areas, skills and services
-- ---------------------------------------------------------------------
CREATE TABLE skill_category (
    category_id    INT UNSIGNED AUTO_INCREMENT COMMENT 'Surrogate primary key of the AI area',
    category_name  VARCHAR(60)  NOT NULL COMMENT 'AI area name, e.g. Computer Vision',
    description    VARCHAR(255) NULL     COMMENT 'Short description of the AI area',
    CONSTRAINT pk_skill_category PRIMARY KEY (category_id),
    CONSTRAINT uq_skill_category_name UNIQUE (category_name)
) ENGINE=InnoDB COMMENT='AI areas used to group skills, services and projects';

CREATE TABLE ai_skill (
    skill_id     INT UNSIGNED AUTO_INCREMENT COMMENT 'Surrogate primary key of the skill',
    category_id  INT UNSIGNED NOT NULL COMMENT 'FK to skill_category: AI area the skill belongs to',
    skill_name   VARCHAR(80)  NOT NULL COMMENT 'Skill name, e.g. PyTorch',
    description  VARCHAR(255) NULL     COMMENT 'What the skill covers',
    CONSTRAINT pk_ai_skill PRIMARY KEY (skill_id),
    CONSTRAINT uq_ai_skill_name UNIQUE (skill_name),
    CONSTRAINT fk_ai_skill_category FOREIGN KEY (category_id)
        REFERENCES skill_category (category_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB COMMENT='Catalogue of AI skills a freelancer can hold or a project can require';

CREATE TABLE ai_service (
    service_id     INT UNSIGNED AUTO_INCREMENT COMMENT 'Surrogate primary key of the service',
    category_id    INT UNSIGNED NOT NULL COMMENT 'FK to skill_category: AI area of the service',
    service_name   VARCHAR(100) NOT NULL COMMENT 'Service name, e.g. Customer Support Chatbot',
    description    VARCHAR(255) NULL     COMMENT 'What the service delivers',
    base_price     DECIMAL(10,2) NOT NULL COMMENT 'Indicative platform price in USD',
    delivery_days  SMALLINT UNSIGNED NOT NULL DEFAULT 14 COMMENT 'Typical delivery time in days',
    CONSTRAINT pk_ai_service PRIMARY KEY (service_id),
    CONSTRAINT uq_ai_service_name UNIQUE (service_name),
    CONSTRAINT ck_ai_service_price CHECK (base_price > 0),
    CONSTRAINT ck_ai_service_days CHECK (delivery_days > 0),
    CONSTRAINT fk_ai_service_category FOREIGN KEY (category_id)
        REFERENCES skill_category (category_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB COMMENT='Catalogue of AI services that freelancers can offer';

-- ---------------------------------------------------------------------
-- Users: freelancers, clients, administrative staff / managers
-- ---------------------------------------------------------------------
CREATE TABLE freelancer (
    freelancer_id    INT UNSIGNED AUTO_INCREMENT COMMENT 'Surrogate primary key of the freelancer',
    first_name       VARCHAR(50)  NOT NULL COMMENT 'Given name',
    last_name        VARCHAR(50)  NOT NULL COMMENT 'Family name',
    email            VARCHAR(120) NOT NULL COMMENT 'Login e-mail, unique',
    password_hash    VARCHAR(255) NOT NULL COMMENT 'bcrypt hash of the password',
    phone            VARCHAR(25)  NULL     COMMENT 'Contact number',
    country          VARCHAR(60)  NOT NULL COMMENT 'Country of residence',
    hourly_rate      DECIMAL(8,2) NOT NULL COMMENT 'Standard hourly rate in USD',
    experience_years TINYINT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Total years of AI experience',
    bio              TEXT         NULL     COMMENT 'Profile summary',
    avg_rating       DECIMAL(3,2) NULL     COMMENT 'Average client rating, maintained by trigger',
    total_reviews    INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Number of client reviews, maintained by trigger',
    account_status   ENUM('Active','Suspended','Pending') NOT NULL DEFAULT 'Active' COMMENT 'Account state controlled by admin',
    registered_date  DATE         NOT NULL DEFAULT (CURDATE()) COMMENT 'Registration date',
    CONSTRAINT pk_freelancer PRIMARY KEY (freelancer_id),
    CONSTRAINT uq_freelancer_email UNIQUE (email),
    CONSTRAINT ck_freelancer_rate CHECK (hourly_rate > 0),
    CONSTRAINT ck_freelancer_exp CHECK (experience_years <= 50),
    CONSTRAINT ck_freelancer_rating CHECK (avg_rating IS NULL OR avg_rating BETWEEN 1 AND 5)
) ENGINE=InnoDB COMMENT='Freelancers who offer AI projects and services';

CREATE TABLE client (
    client_id         INT UNSIGNED AUTO_INCREMENT COMMENT 'Surrogate primary key of the client',
    organization_name VARCHAR(120) NOT NULL COMMENT 'Client organisation name',
    contact_person    VARCHAR(100) NOT NULL COMMENT 'Main contact at the organisation',
    email             VARCHAR(120) NOT NULL COMMENT 'Login e-mail, unique',
    password_hash     VARCHAR(255) NOT NULL COMMENT 'bcrypt hash of the password',
    phone             VARCHAR(25)  NULL     COMMENT 'Contact number',
    country           VARCHAR(60)  NOT NULL COMMENT 'Country of the organisation',
    industry          VARCHAR(60)  NULL     COMMENT 'Industry sector',
    avg_rating        DECIMAL(3,2) NULL     COMMENT 'Average freelancer rating, maintained by trigger',
    total_reviews     INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Number of freelancer reviews, maintained by trigger',
    account_status    ENUM('Active','Suspended','Pending') NOT NULL DEFAULT 'Active' COMMENT 'Account state controlled by admin',
    registered_date   DATE         NOT NULL DEFAULT (CURDATE()) COMMENT 'Registration date',
    CONSTRAINT pk_client PRIMARY KEY (client_id),
    CONSTRAINT uq_client_email UNIQUE (email),
    CONSTRAINT ck_client_rating CHECK (avg_rating IS NULL OR avg_rating BETWEEN 1 AND 5)
) ENGINE=InnoDB COMMENT='Clients / organisations that post AI projects';

CREATE TABLE admin_user (
    admin_id       INT UNSIGNED AUTO_INCREMENT COMMENT 'Surrogate primary key of the staff member',
    full_name      VARCHAR(100) NOT NULL COMMENT 'Full name',
    email          VARCHAR(120) NOT NULL COMMENT 'Login e-mail, unique',
    password_hash  VARCHAR(255) NOT NULL COMMENT 'bcrypt hash of the password',
    role           ENUM('Admin','Manager') NOT NULL COMMENT 'Admin = administrative staff, Manager = decision maker',
    created_date   DATE NOT NULL DEFAULT (CURDATE()) COMMENT 'Date the staff account was created',
    CONSTRAINT pk_admin_user PRIMARY KEY (admin_id),
    CONSTRAINT uq_admin_email UNIQUE (email)
) ENGINE=InnoDB COMMENT='Administrative staff and managers';

-- ---------------------------------------------------------------------
-- Associative tables for freelancer skills and services (M:N)
-- ---------------------------------------------------------------------
CREATE TABLE freelancer_skill (
    freelancer_id     INT UNSIGNED NOT NULL COMMENT 'FK to freelancer',
    skill_id          INT UNSIGNED NOT NULL COMMENT 'FK to ai_skill',
    proficiency_level TINYINT UNSIGNED NOT NULL COMMENT '1=Beginner, 2=Intermediate, 3=Advanced, 4=Expert',
    years_experience  TINYINT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Years of experience with this skill',
    CONSTRAINT pk_freelancer_skill PRIMARY KEY (freelancer_id, skill_id),
    CONSTRAINT ck_fs_level CHECK (proficiency_level BETWEEN 1 AND 4),
    CONSTRAINT fk_fs_freelancer FOREIGN KEY (freelancer_id)
        REFERENCES freelancer (freelancer_id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_fs_skill FOREIGN KEY (skill_id)
        REFERENCES ai_skill (skill_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB COMMENT='Skills held by each freelancer (M:N resolution)';

CREATE TABLE freelancer_service (
    freelancer_id  INT UNSIGNED NOT NULL COMMENT 'FK to freelancer',
    service_id     INT UNSIGNED NOT NULL COMMENT 'FK to ai_service',
    custom_price   DECIMAL(10,2) NOT NULL COMMENT 'Price the freelancer charges for this service in USD',
    delivery_days  SMALLINT UNSIGNED NOT NULL COMMENT 'Delivery time promised by the freelancer',
    CONSTRAINT pk_freelancer_service PRIMARY KEY (freelancer_id, service_id),
    CONSTRAINT ck_fsv_price CHECK (custom_price > 0),
    CONSTRAINT ck_fsv_days CHECK (delivery_days > 0),
    CONSTRAINT fk_fsv_freelancer FOREIGN KEY (freelancer_id)
        REFERENCES freelancer (freelancer_id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_fsv_service FOREIGN KEY (service_id)
        REFERENCES ai_service (service_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB COMMENT='Services offered by each freelancer (M:N resolution)';

-- ---------------------------------------------------------------------
-- Projects, requirements, proposals, assignments
-- ---------------------------------------------------------------------
CREATE TABLE project (
    project_id   INT UNSIGNED AUTO_INCREMENT COMMENT 'Surrogate primary key of the project',
    client_id    INT UNSIGNED NOT NULL COMMENT 'FK to client: owner of the project',
    category_id  INT UNSIGNED NOT NULL COMMENT 'FK to skill_category: main AI area',
    title        VARCHAR(150) NOT NULL COMMENT 'Project title',
    description  TEXT         NOT NULL COMMENT 'Detailed project description',
    budget       DECIMAL(10,2) NOT NULL COMMENT 'Client budget in USD',
    posted_date  DATE         NOT NULL DEFAULT (CURDATE()) COMMENT 'Date the project was posted',
    deadline     DATE         NOT NULL COMMENT 'Final delivery deadline',
    status       ENUM('Open','In Progress','Completed','Cancelled') NOT NULL DEFAULT 'Open' COMMENT 'Lifecycle state, maintained by triggers',
    CONSTRAINT pk_project PRIMARY KEY (project_id),
    CONSTRAINT ck_project_budget CHECK (budget > 0),
    CONSTRAINT ck_project_dates CHECK (deadline >= posted_date),
    CONSTRAINT fk_project_client FOREIGN KEY (client_id)
        REFERENCES client (client_id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_project_category FOREIGN KEY (category_id)
        REFERENCES skill_category (category_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB COMMENT='AI projects posted by clients';

CREATE TABLE project_requirement (
    requirement_id  INT UNSIGNED AUTO_INCREMENT COMMENT 'Surrogate primary key of the requirement',
    project_id      INT UNSIGNED NOT NULL COMMENT 'FK to project',
    skill_id        INT UNSIGNED NOT NULL COMMENT 'FK to ai_skill: skill required',
    min_proficiency TINYINT UNSIGNED NOT NULL DEFAULT 2 COMMENT 'Minimum level 1-4 required',
    is_mandatory    BOOLEAN NOT NULL DEFAULT TRUE COMMENT 'TRUE = must-have, FALSE = nice-to-have',
    notes           VARCHAR(255) NULL COMMENT 'Extra detail on the requirement',
    CONSTRAINT pk_project_requirement PRIMARY KEY (requirement_id),
    CONSTRAINT uq_requirement UNIQUE (project_id, skill_id),
    CONSTRAINT ck_req_level CHECK (min_proficiency BETWEEN 1 AND 4),
    CONSTRAINT fk_req_project FOREIGN KEY (project_id)
        REFERENCES project (project_id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_req_skill FOREIGN KEY (skill_id)
        REFERENCES ai_skill (skill_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB COMMENT='Skills and proficiency levels required by a project';

CREATE TABLE proposal (
    proposal_id      INT UNSIGNED AUTO_INCREMENT COMMENT 'Surrogate primary key of the proposal',
    project_id       INT UNSIGNED NOT NULL COMMENT 'FK to project',
    freelancer_id    INT UNSIGNED NOT NULL COMMENT 'FK to freelancer who submitted the proposal',
    proposed_amount  DECIMAL(10,2) NOT NULL COMMENT 'Price quoted in USD',
    estimated_days   SMALLINT UNSIGNED NOT NULL COMMENT 'Estimated delivery time in days',
    cover_letter     TEXT NULL COMMENT 'Freelancer pitch to the client',
    submitted_date   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'When the proposal was submitted',
    status           ENUM('Pending','Accepted','Rejected','Withdrawn') NOT NULL DEFAULT 'Pending' COMMENT 'Proposal state, maintained by triggers',
    CONSTRAINT pk_proposal PRIMARY KEY (proposal_id),
    CONSTRAINT uq_proposal_once UNIQUE (project_id, freelancer_id),
    CONSTRAINT ck_proposal_amount CHECK (proposed_amount > 0),
    CONSTRAINT ck_proposal_days CHECK (estimated_days > 0),
    CONSTRAINT fk_proposal_project FOREIGN KEY (project_id)
        REFERENCES project (project_id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_proposal_freelancer FOREIGN KEY (freelancer_id)
        REFERENCES freelancer (freelancer_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB COMMENT='Proposals submitted by freelancers for projects';

CREATE TABLE assignment (
    assignment_id      INT UNSIGNED AUTO_INCREMENT COMMENT 'Surrogate primary key of the assignment',
    proposal_id        INT UNSIGNED NOT NULL COMMENT 'FK to the accepted proposal (gives project and freelancer)',
    agreed_amount      DECIMAL(10,2) NOT NULL COMMENT 'Contract value in USD',
    amount_paid        DECIMAL(10,2) NOT NULL DEFAULT 0 COMMENT 'Sum of completed payments, maintained by trigger',
    outstanding_amount DECIMAL(10,2) NOT NULL DEFAULT 0 COMMENT 'agreed_amount - amount_paid, maintained by trigger',
    start_date         DATE NOT NULL COMMENT 'Work start date',
    end_date           DATE NULL COMMENT 'Actual completion/termination date',
    progress_pct       TINYINT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Completion percentage 0-100',
    status             ENUM('Active','Completed','Terminated') NOT NULL DEFAULT 'Active' COMMENT 'Assignment state',
    CONSTRAINT pk_assignment PRIMARY KEY (assignment_id),
    CONSTRAINT uq_assignment_proposal UNIQUE (proposal_id),
    CONSTRAINT ck_assign_amount CHECK (agreed_amount > 0),
    CONSTRAINT ck_assign_paid CHECK (amount_paid >= 0),
    CONSTRAINT ck_assign_progress CHECK (progress_pct BETWEEN 0 AND 100),
    CONSTRAINT ck_assign_dates CHECK (end_date IS NULL OR end_date >= start_date),
    CONSTRAINT fk_assign_proposal FOREIGN KEY (proposal_id)
        REFERENCES proposal (proposal_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB COMMENT='Freelancer selected for a project (one per project)';

-- ---------------------------------------------------------------------
-- Payments, reviews, disputes, audit log
-- ---------------------------------------------------------------------
CREATE TABLE payment (
    payment_id      INT UNSIGNED AUTO_INCREMENT COMMENT 'Surrogate primary key of the payment',
    assignment_id   INT UNSIGNED NOT NULL COMMENT 'FK to assignment being paid',
    amount          DECIMAL(10,2) NOT NULL COMMENT 'Amount paid by the client in USD',
    platform_fee    DECIMAL(10,2) NOT NULL DEFAULT 0 COMMENT 'Platform commission, set by trigger via fn_platform_fee',
    payment_date    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Date and time of the payment',
    method          ENUM('Card','Bank Transfer','PayPal','Wallet') NOT NULL COMMENT 'Payment channel',
    status          ENUM('Pending','Completed','Failed','Refunded') NOT NULL DEFAULT 'Pending' COMMENT 'Payment state',
    transaction_ref VARCHAR(30) NOT NULL COMMENT 'Unique transaction reference',
    CONSTRAINT pk_payment PRIMARY KEY (payment_id),
    CONSTRAINT uq_payment_ref UNIQUE (transaction_ref),
    CONSTRAINT ck_payment_amount CHECK (amount > 0),
    CONSTRAINT ck_payment_fee CHECK (platform_fee >= 0),
    CONSTRAINT fk_payment_assignment FOREIGN KEY (assignment_id)
        REFERENCES assignment (assignment_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB COMMENT='Payments made by clients for assignments';

CREATE TABLE review (
    review_id      INT UNSIGNED AUTO_INCREMENT COMMENT 'Surrogate primary key of the review',
    assignment_id  INT UNSIGNED NOT NULL COMMENT 'FK to the completed assignment being reviewed',
    reviewer_type  ENUM('Client','Freelancer') NOT NULL COMMENT 'Who wrote the review (Client reviews the freelancer and vice versa)',
    rating         TINYINT UNSIGNED NOT NULL COMMENT 'Rating from 1 to 5',
    comment        VARCHAR(500) NULL COMMENT 'Written feedback',
    review_date    DATE NOT NULL DEFAULT (CURDATE()) COMMENT 'Date the review was written',
    CONSTRAINT pk_review PRIMARY KEY (review_id),
    CONSTRAINT uq_review_once UNIQUE (assignment_id, reviewer_type),
    CONSTRAINT ck_review_rating CHECK (rating BETWEEN 1 AND 5),
    CONSTRAINT fk_review_assignment FOREIGN KEY (assignment_id)
        REFERENCES assignment (assignment_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB COMMENT='Ratings and reviews written after an assignment is completed';

CREATE TABLE dispute (
    dispute_id       INT UNSIGNED AUTO_INCREMENT COMMENT 'Surrogate primary key of the dispute',
    assignment_id    INT UNSIGNED NOT NULL COMMENT 'FK to assignment in dispute',
    handled_by       INT UNSIGNED NULL COMMENT 'FK to admin_user handling the case',
    raised_by        ENUM('Client','Freelancer') NOT NULL COMMENT 'Which party raised the dispute',
    subject          VARCHAR(120) NOT NULL COMMENT 'Short subject line',
    description      TEXT NOT NULL COMMENT 'Details of the complaint',
    status           ENUM('Open','Under Review','Resolved','Rejected') NOT NULL DEFAULT 'Open' COMMENT 'Case state',
    raised_date      DATE NOT NULL DEFAULT (CURDATE()) COMMENT 'Date raised',
    resolved_date    DATE NULL COMMENT 'Date closed',
    resolution_notes VARCHAR(255) NULL COMMENT 'Outcome recorded by admin',
    CONSTRAINT pk_dispute PRIMARY KEY (dispute_id),
    CONSTRAINT ck_dispute_dates CHECK (resolved_date IS NULL OR resolved_date >= raised_date),
    CONSTRAINT fk_dispute_assignment FOREIGN KEY (assignment_id)
        REFERENCES assignment (assignment_id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_dispute_admin FOREIGN KEY (handled_by)
        REFERENCES admin_user (admin_id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB COMMENT='Complaints and disputes handled by administrative staff';

CREATE TABLE project_status_log (
    log_id      INT UNSIGNED AUTO_INCREMENT COMMENT 'Surrogate primary key of the log row',
    project_id  INT UNSIGNED NOT NULL COMMENT 'FK to project whose status changed',
    old_status  VARCHAR(20) NOT NULL COMMENT 'Status before the change',
    new_status  VARCHAR(20) NOT NULL COMMENT 'Status after the change',
    changed_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Time of the change',
    CONSTRAINT pk_project_status_log PRIMARY KEY (log_id),
    CONSTRAINT fk_log_project FOREIGN KEY (project_id)
        REFERENCES project (project_id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB COMMENT='Audit trail of project status changes written by trigger';

-- Indexes supporting the most common look-ups and reports
CREATE INDEX idx_project_status    ON project (status);
CREATE INDEX idx_project_client    ON project (client_id);
CREATE INDEX idx_proposal_freelancer ON proposal (freelancer_id);
CREATE INDEX idx_payment_assignment ON payment (assignment_id, status);
CREATE INDEX idx_fs_skill          ON freelancer_skill (skill_id);
