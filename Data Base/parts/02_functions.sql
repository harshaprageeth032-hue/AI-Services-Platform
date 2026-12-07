-- =====================================================================
-- Section 2: User Defined Functions
-- =====================================================================
DELIMITER $$

-- UDF 1: tiered platform commission (10% up to 1000, 8% up to 5000, 5% above)
CREATE FUNCTION fn_platform_fee(p_amount DECIMAL(10,2))
RETURNS DECIMAL(10,2)
DETERMINISTIC
BEGIN
    DECLARE v_rate DECIMAL(4,3);
    IF p_amount <= 1000 THEN
        SET v_rate = 0.100;
    ELSEIF p_amount <= 5000 THEN
        SET v_rate = 0.080;
    ELSE
        SET v_rate = 0.050;
    END IF;
    RETURN ROUND(p_amount * v_rate, 2);
END$$

-- UDF 2: average rating a freelancer received from clients (NULL if none)
CREATE FUNCTION fn_freelancer_rating(p_freelancer_id INT UNSIGNED)
RETURNS DECIMAL(3,2)
READS SQL DATA
BEGIN
    DECLARE v_avg DECIMAL(3,2);
    SELECT ROUND(AVG(r.rating), 2) INTO v_avg
    FROM review r
    JOIN assignment a ON a.assignment_id = r.assignment_id
    JOIN proposal  p ON p.proposal_id   = a.proposal_id
    WHERE p.freelancer_id = p_freelancer_id
      AND r.reviewer_type = 'Client';
    RETURN v_avg;
END$$

-- UDF 3: money still owed on an assignment
CREATE FUNCTION fn_outstanding_amount(p_assignment_id INT UNSIGNED)
RETURNS DECIMAL(10,2)
READS SQL DATA
BEGIN
    DECLARE v_agreed DECIMAL(10,2);
    DECLARE v_paid   DECIMAL(10,2);
    SELECT agreed_amount INTO v_agreed FROM assignment WHERE assignment_id = p_assignment_id;
    SELECT COALESCE(SUM(amount), 0) INTO v_paid
    FROM payment
    WHERE assignment_id = p_assignment_id AND status = 'Completed';
    RETURN COALESCE(v_agreed, 0) - v_paid;
END$$

-- UDF 4: % of a project's mandatory requirements a freelancer satisfies
CREATE FUNCTION fn_skill_match_score(p_freelancer_id INT UNSIGNED, p_project_id INT UNSIGNED)
RETURNS DECIMAL(5,2)
READS SQL DATA
BEGIN
    DECLARE v_required INT DEFAULT 0;
    DECLARE v_met      INT DEFAULT 0;

    SELECT COUNT(*) INTO v_required
    FROM project_requirement
    WHERE project_id = p_project_id AND is_mandatory = TRUE;

    IF v_required = 0 THEN
        RETURN 100.00;
    END IF;

    SELECT COUNT(*) INTO v_met
    FROM project_requirement pr
    JOIN freelancer_skill fs
      ON fs.skill_id = pr.skill_id
     AND fs.freelancer_id = p_freelancer_id
     AND fs.proficiency_level >= pr.min_proficiency
    WHERE pr.project_id = p_project_id AND pr.is_mandatory = TRUE;

    RETURN ROUND(v_met * 100 / v_required, 2);
END$$

DELIMITER ;
