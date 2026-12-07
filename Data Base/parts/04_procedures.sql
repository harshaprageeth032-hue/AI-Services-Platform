-- =====================================================================
-- Section 4: Stored Procedures
-- =====================================================================
DELIMITER $$

-- SP1: register a new project together with its first skill requirement
CREATE PROCEDURE sp_register_project(
    IN  p_client_id    INT UNSIGNED,
    IN  p_category_id  INT UNSIGNED,
    IN  p_title        VARCHAR(150),
    IN  p_description  TEXT,
    IN  p_budget       DECIMAL(10,2),
    IN  p_deadline     DATE,
    IN  p_skill_id     INT UNSIGNED,
    IN  p_min_level    TINYINT UNSIGNED,
    OUT p_project_id   INT UNSIGNED)
BEGIN
    DECLARE v_status VARCHAR(20);
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    SELECT account_status INTO v_status FROM client WHERE client_id = p_client_id;
    IF v_status IS NULL OR v_status <> 'Active' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Client account is not Active';
    END IF;

    START TRANSACTION;
    INSERT INTO project (client_id, category_id, title, description, budget, posted_date, deadline)
    VALUES (p_client_id, p_category_id, p_title, p_description, p_budget, CURDATE(), p_deadline);
    SET p_project_id = LAST_INSERT_ID();

    IF p_skill_id IS NOT NULL THEN
        INSERT INTO project_requirement (project_id, skill_id, min_proficiency, is_mandatory)
        VALUES (p_project_id, p_skill_id, COALESCE(p_min_level, 2), TRUE);
    END IF;
    COMMIT;
END$$

-- SP2: retrieve freelancers ranked by how well they match a project's skills
CREATE PROCEDURE sp_find_freelancers_for_project(IN p_project_id INT UNSIGNED)
BEGIN
    SELECT f.freelancer_id,
           CONCAT(f.first_name, ' ', f.last_name) AS freelancer_name,
           f.country, f.hourly_rate, f.experience_years,
           f.avg_rating,
           fn_skill_match_score(f.freelancer_id, p_project_id) AS match_percent
    FROM freelancer f
    WHERE f.account_status = 'Active'
      AND fn_skill_match_score(f.freelancer_id, p_project_id) > 0
    ORDER BY match_percent DESC, f.avg_rating DESC, f.hourly_rate ASC;
END$$

-- SP3: submit a proposal (validation lives in trg_proposal_before_insert)
CREATE PROCEDURE sp_submit_proposal(
    IN  p_project_id    INT UNSIGNED,
    IN  p_freelancer_id INT UNSIGNED,
    IN  p_amount        DECIMAL(10,2),
    IN  p_days          SMALLINT UNSIGNED,
    IN  p_cover_letter  TEXT,
    OUT p_proposal_id   INT UNSIGNED)
BEGIN
    INSERT INTO proposal (project_id, freelancer_id, proposed_amount, estimated_days, cover_letter)
    VALUES (p_project_id, p_freelancer_id, p_amount, p_days, p_cover_letter);
    SET p_proposal_id = LAST_INSERT_ID();
END$$

-- SP4: client selects a freelancer: proposal -> assignment (triggers do the rest)
CREATE PROCEDURE sp_assign_freelancer(
    IN  p_proposal_id   INT UNSIGNED,
    IN  p_start_date    DATE,
    OUT p_assignment_id INT UNSIGNED)
BEGIN
    DECLARE v_amount DECIMAL(10,2);
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;
    SELECT proposed_amount INTO v_amount FROM proposal WHERE proposal_id = p_proposal_id;
    IF v_amount IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Proposal not found';
    END IF;
    START TRANSACTION;
    INSERT INTO assignment (proposal_id, agreed_amount, start_date)
    VALUES (p_proposal_id, v_amount, COALESCE(p_start_date, CURDATE()));
    SET p_assignment_id = LAST_INSERT_ID();
    COMMIT;
END$$

-- SP5: record a payment and return its generated transaction reference
CREATE PROCEDURE sp_record_payment(
    IN  p_assignment_id INT UNSIGNED,
    IN  p_amount        DECIMAL(10,2),
    IN  p_method        VARCHAR(20),
    IN  p_status        VARCHAR(20),
    OUT p_transaction_ref VARCHAR(30))
BEGIN
    SET p_transaction_ref = CONCAT('TXN-', DATE_FORMAT(NOW(), '%Y%m%d'), '-',
                                   UPPER(SUBSTRING(REPLACE(UUID(), '-', ''), 1, 8)));
    INSERT INTO payment (assignment_id, amount, method, status, transaction_ref)
    VALUES (p_assignment_id, p_amount, p_method, p_status, p_transaction_ref);
END$$

-- SP6: revenue report by AI area for a date range
CREATE PROCEDURE sp_revenue_report(IN p_from DATE, IN p_to DATE)
BEGIN
    SELECT sc.category_name,
           COUNT(DISTINCT pj.project_id) AS projects_paid,
           SUM(py.amount)                AS gross_volume,
           SUM(py.platform_fee)          AS platform_revenue,
           ROUND(SUM(py.platform_fee) * 100 / SUM(py.amount), 2) AS effective_fee_pct
    FROM payment py
    JOIN assignment a        ON a.assignment_id = py.assignment_id
    JOIN proposal pr         ON pr.proposal_id  = a.proposal_id
    JOIN project pj          ON pj.project_id   = pr.project_id
    JOIN skill_category sc   ON sc.category_id  = pj.category_id
    WHERE py.status = 'Completed'
      AND DATE(py.payment_date) BETWEEN p_from AND p_to
    GROUP BY sc.category_name
    ORDER BY platform_revenue DESC;
END$$

-- SP7: project history report for one freelancer
CREATE PROCEDURE sp_freelancer_report(IN p_freelancer_id INT UNSIGNED)
BEGIN
    SELECT d.project_title, d.organization_name, d.assignment_status,
           d.start_date, d.end_date, d.agreed_amount, d.amount_paid, d.outstanding_amount,
           r.rating AS client_rating
    FROM vw_assignment_detail d
    LEFT JOIN review r ON r.assignment_id = d.assignment_id AND r.reviewer_type = 'Client'
    WHERE d.freelancer_id = p_freelancer_id
    ORDER BY d.start_date DESC;
END$$

DELIMITER ;
