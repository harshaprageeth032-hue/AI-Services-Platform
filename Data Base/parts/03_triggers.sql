-- =====================================================================
-- Section 3: Triggers (business rules and data integrity)
-- =====================================================================
DELIMITER $$

-- T1: only Active freelancers may bid, and only on Open projects
CREATE TRIGGER trg_proposal_before_insert
BEFORE INSERT ON proposal
FOR EACH ROW
BEGIN
    DECLARE v_project_status VARCHAR(20);
    DECLARE v_freelancer_status VARCHAR(20);
    SELECT status INTO v_project_status FROM project WHERE project_id = NEW.project_id;
    SELECT account_status INTO v_freelancer_status FROM freelancer WHERE freelancer_id = NEW.freelancer_id;
    IF v_project_status IS NULL OR v_project_status <> 'Open' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Proposals can only be submitted to Open projects';
    END IF;
    IF v_freelancer_status IS NULL OR v_freelancer_status <> 'Active' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Only Active freelancers can submit proposals';
    END IF;
END$$

-- T2: validate a new assignment and initialise the money columns
CREATE TRIGGER trg_assignment_before_insert
BEFORE INSERT ON assignment
FOR EACH ROW
BEGIN
    DECLARE v_proposal_status VARCHAR(20);
    DECLARE v_project_status  VARCHAR(20);
    SELECT pr.status, p.status INTO v_proposal_status, v_project_status
    FROM proposal pr JOIN project p ON p.project_id = pr.project_id
    WHERE pr.proposal_id = NEW.proposal_id;
    IF v_proposal_status IS NULL OR v_proposal_status <> 'Pending' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Only a Pending proposal can be assigned';
    END IF;
    IF v_project_status <> 'Open' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Project is not Open for assignment';
    END IF;
    SET NEW.amount_paid = 0;
    SET NEW.outstanding_amount = NEW.agreed_amount;
END$$

-- T3: assigning a freelancer moves the project to 'In Progress',
--     accepts the chosen proposal and rejects every competing one
CREATE TRIGGER trg_assignment_after_insert
AFTER INSERT ON assignment
FOR EACH ROW
BEGIN
    DECLARE v_project_id INT UNSIGNED;
    SELECT project_id INTO v_project_id FROM proposal WHERE proposal_id = NEW.proposal_id;
    UPDATE project  SET status = 'In Progress' WHERE project_id = v_project_id;
    UPDATE proposal SET status = 'Accepted'    WHERE proposal_id = NEW.proposal_id;
    UPDATE proposal SET status = 'Rejected'
     WHERE project_id = v_project_id AND proposal_id <> NEW.proposal_id AND status = 'Pending';
END$$

-- T4: completing an assignment forces 100% progress and an end date
CREATE TRIGGER trg_assignment_before_update
BEFORE UPDATE ON assignment
FOR EACH ROW
BEGIN
    IF NEW.status = 'Completed' AND OLD.status <> 'Completed' THEN
        SET NEW.progress_pct = 100;
        IF NEW.end_date IS NULL THEN SET NEW.end_date = CURDATE(); END IF;
    END IF;
    IF NEW.status = 'Terminated' AND OLD.status = 'Active' AND NEW.end_date IS NULL THEN
        SET NEW.end_date = CURDATE();
    END IF;
END$$

-- T5: assignment status drives project status
CREATE TRIGGER trg_assignment_after_update
AFTER UPDATE ON assignment
FOR EACH ROW
BEGIN
    DECLARE v_project_id INT UNSIGNED;
    IF NEW.status <> OLD.status THEN
        SELECT project_id INTO v_project_id FROM proposal WHERE proposal_id = NEW.proposal_id;
        IF NEW.status = 'Completed' THEN
            UPDATE project SET status = 'Completed' WHERE project_id = v_project_id;
        ELSEIF NEW.status = 'Terminated' THEN
            UPDATE project SET status = 'Cancelled' WHERE project_id = v_project_id;
        END IF;
    END IF;
END$$

-- T6: payment validation, automatic platform fee and over-payment guard
CREATE TRIGGER trg_payment_before_insert
BEFORE INSERT ON payment
FOR EACH ROW
BEGIN
    DECLARE v_status VARCHAR(20);
    DECLARE v_agreed DECIMAL(10,2);
    DECLARE v_paid   DECIMAL(10,2);
    SELECT status, agreed_amount INTO v_status, v_agreed
    FROM assignment WHERE assignment_id = NEW.assignment_id;
    IF v_status IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Assignment does not exist';
    END IF;
    IF v_status = 'Terminated' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Cannot pay a terminated assignment';
    END IF;
    IF NEW.status = 'Completed' THEN
        SELECT COALESCE(SUM(amount), 0) INTO v_paid
        FROM payment WHERE assignment_id = NEW.assignment_id AND status = 'Completed';
        IF v_paid + NEW.amount > v_agreed THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Payment exceeds the agreed contract amount';
        END IF;
    END IF;
    SET NEW.platform_fee = fn_platform_fee(NEW.amount);
END$$

-- T7/T8: keep amount_paid and outstanding_amount in step with payments
CREATE TRIGGER trg_payment_after_insert
AFTER INSERT ON payment
FOR EACH ROW
BEGIN
    UPDATE assignment
       SET amount_paid = (SELECT COALESCE(SUM(amount),0) FROM payment
                          WHERE assignment_id = NEW.assignment_id AND status = 'Completed'),
           outstanding_amount = agreed_amount - (SELECT COALESCE(SUM(amount),0) FROM payment
                          WHERE assignment_id = NEW.assignment_id AND status = 'Completed')
     WHERE assignment_id = NEW.assignment_id;
END$$

CREATE TRIGGER trg_payment_after_update
AFTER UPDATE ON payment
FOR EACH ROW
BEGIN
    UPDATE assignment
       SET amount_paid = (SELECT COALESCE(SUM(amount),0) FROM payment
                          WHERE assignment_id = NEW.assignment_id AND status = 'Completed'),
           outstanding_amount = agreed_amount - (SELECT COALESCE(SUM(amount),0) FROM payment
                          WHERE assignment_id = NEW.assignment_id AND status = 'Completed')
     WHERE assignment_id = NEW.assignment_id;
END$$

-- T9: reviews are only allowed on completed assignments
CREATE TRIGGER trg_review_before_insert
BEFORE INSERT ON review
FOR EACH ROW
BEGIN
    DECLARE v_status VARCHAR(20);
    SELECT status INTO v_status FROM assignment WHERE assignment_id = NEW.assignment_id;
    IF v_status IS NULL OR v_status <> 'Completed' THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Reviews are only allowed for Completed assignments';
    END IF;
END$$

-- T10: recompute the reviewed party's average rating after a review
CREATE TRIGGER trg_review_after_insert
AFTER INSERT ON review
FOR EACH ROW
BEGIN
    DECLARE v_freelancer_id INT UNSIGNED;
    DECLARE v_client_id     INT UNSIGNED;
    SELECT pr.freelancer_id, pj.client_id INTO v_freelancer_id, v_client_id
    FROM assignment a
    JOIN proposal pr ON pr.proposal_id = a.proposal_id
    JOIN project  pj ON pj.project_id  = pr.project_id
    WHERE a.assignment_id = NEW.assignment_id;

    IF NEW.reviewer_type = 'Client' THEN
        UPDATE freelancer
           SET avg_rating = fn_freelancer_rating(v_freelancer_id),
               total_reviews = total_reviews + 1
         WHERE freelancer_id = v_freelancer_id;
    ELSE
        UPDATE client
           SET avg_rating = (SELECT ROUND(AVG(r.rating),2)
                             FROM review r
                             JOIN assignment a2 ON a2.assignment_id = r.assignment_id
                             JOIN proposal  p2 ON p2.proposal_id = a2.proposal_id
                             JOIN project   j2 ON j2.project_id = p2.project_id
                             WHERE j2.client_id = v_client_id AND r.reviewer_type = 'Freelancer'),
               total_reviews = total_reviews + 1
         WHERE client_id = v_client_id;
    END IF;
END$$

-- T11: audit every project status change
CREATE TRIGGER trg_project_after_update
AFTER UPDATE ON project
FOR EACH ROW
BEGIN
    IF NEW.status <> OLD.status THEN
        INSERT INTO project_status_log (project_id, old_status, new_status)
        VALUES (NEW.project_id, OLD.status, NEW.status);
    END IF;
END$$

-- T12: stamp the resolution date when a dispute is closed
CREATE TRIGGER trg_dispute_before_update
BEFORE UPDATE ON dispute
FOR EACH ROW
BEGIN
    IF NEW.status IN ('Resolved','Rejected') AND NEW.resolved_date IS NULL THEN
        SET NEW.resolved_date = CURDATE();
    END IF;
END$$

DELIMITER ;
