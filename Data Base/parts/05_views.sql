-- =====================================================================
-- Section 5: Views (reporting layer)
-- =====================================================================

-- Helper view: one row per assignment with project, client and freelancer
CREATE OR REPLACE VIEW vw_assignment_detail AS
SELECT a.assignment_id, a.status AS assignment_status, a.start_date, a.end_date, a.progress_pct,
       a.agreed_amount, a.amount_paid, a.outstanding_amount,
       pj.project_id, pj.title AS project_title, pj.status AS project_status,
       c.client_id, c.organization_name,
       f.freelancer_id, CONCAT(f.first_name, ' ', f.last_name) AS freelancer_name
FROM assignment a
JOIN proposal   pr ON pr.proposal_id   = a.proposal_id
JOIN project    pj ON pj.project_id    = pr.project_id
JOIN client     c  ON c.client_id      = pj.client_id
JOIN freelancer f  ON f.freelancer_id  = pr.freelancer_id;

-- V1: freelancer project summary
CREATE OR REPLACE VIEW vw_freelancer_project_summary AS
SELECT f.freelancer_id,
       CONCAT(f.first_name, ' ', f.last_name) AS freelancer_name,
       f.country, f.hourly_rate, f.avg_rating,
       COUNT(a.assignment_id)                                   AS total_assignments,
       COALESCE(SUM(a.status = 'Active'), 0)                    AS active_projects,
       COALESCE(SUM(a.status = 'Completed'), 0)                 AS completed_projects,
       COALESCE(SUM(a.amount_paid), 0)                          AS gross_paid,
       COALESCE(SUM(a.amount_paid - COALESCE(fees.fee, 0)), 0)     AS net_earnings
FROM freelancer f
LEFT JOIN proposal pr ON pr.freelancer_id = f.freelancer_id AND pr.status = 'Accepted'
LEFT JOIN assignment a ON a.proposal_id = pr.proposal_id
LEFT JOIN (SELECT assignment_id, SUM(platform_fee) AS fee
           FROM payment WHERE status = 'Completed' GROUP BY assignment_id) fees
       ON fees.assignment_id = a.assignment_id
GROUP BY f.freelancer_id, f.first_name, f.last_name, f.country, f.hourly_rate, f.avg_rating;

-- V2: client project summary
CREATE OR REPLACE VIEW vw_client_project_summary AS
SELECT c.client_id, c.organization_name, c.industry, c.avg_rating,
       COUNT(pj.project_id)                          AS projects_posted,
       COALESCE(SUM(pj.status = 'Open'), 0)          AS open_projects,
       COALESCE(SUM(pj.status = 'In Progress'), 0)   AS in_progress_projects,
       COALESCE(SUM(pj.status = 'Completed'), 0)     AS completed_projects,
       COALESCE(SUM(pj.status = 'Cancelled'), 0)     AS cancelled_projects,
       COALESCE(SUM(pj.budget), 0)                   AS total_budget,
       COALESCE(SUM(pay.paid), 0)                    AS total_paid
FROM client c
LEFT JOIN project pj ON pj.client_id = c.client_id
LEFT JOIN (SELECT pr.project_id, SUM(a.amount_paid) AS paid
           FROM assignment a JOIN proposal pr ON pr.proposal_id = a.proposal_id
           GROUP BY pr.project_id) pay ON pay.project_id = pj.project_id
GROUP BY c.client_id, c.organization_name, c.industry, c.avg_rating;

-- V3: project payment summary
CREATE OR REPLACE VIEW vw_project_payment_summary AS
SELECT d.project_id, d.project_title, d.project_status, d.organization_name, d.freelancer_name,
       d.agreed_amount, d.amount_paid, d.outstanding_amount,
       COALESCE(SUM(p.platform_fee), 0) AS platform_fees,
       COUNT(p.payment_id)              AS payment_count,
       CASE WHEN d.outstanding_amount = 0 THEN 'Fully Paid'
            WHEN d.amount_paid = 0 THEN 'Unpaid'
            ELSE 'Partially Paid' END   AS payment_state
FROM vw_assignment_detail d
LEFT JOIN payment p ON p.assignment_id = d.assignment_id AND p.status = 'Completed'
GROUP BY d.project_id, d.project_title, d.project_status, d.organization_name, d.freelancer_name,
         d.agreed_amount, d.amount_paid, d.outstanding_amount;

-- V4: AI service report
CREATE OR REPLACE VIEW vw_ai_service_report AS
SELECT s.service_id, s.service_name, sc.category_name, s.base_price,
       COUNT(fsv.freelancer_id)               AS freelancers_offering,
       ROUND(AVG(fsv.custom_price), 2)        AS avg_custom_price,
       MIN(fsv.custom_price)                  AS min_price,
       MAX(fsv.custom_price)                  AS max_price
FROM ai_service s
JOIN skill_category sc ON sc.category_id = s.category_id
LEFT JOIN freelancer_service fsv ON fsv.service_id = s.service_id
GROUP BY s.service_id, s.service_name, sc.category_name, s.base_price;

-- V5: open projects with competition level
CREATE OR REPLACE VIEW vw_open_project_proposals AS
SELECT pj.project_id, pj.title, c.organization_name, sc.category_name,
       pj.budget, pj.deadline,
       COUNT(DISTINCT pr.proposal_id)           AS proposal_count,
       ROUND(AVG(pr.proposed_amount), 2)        AS avg_bid,
       (SELECT COUNT(*) FROM project_requirement r WHERE r.project_id = pj.project_id) AS requirement_count
FROM project pj
JOIN client c            ON c.client_id = pj.client_id
JOIN skill_category sc   ON sc.category_id = pj.category_id
LEFT JOIN proposal pr    ON pr.project_id = pj.project_id AND pr.status <> 'Withdrawn'
WHERE pj.status = 'Open'
GROUP BY pj.project_id, pj.title, c.organization_name, sc.category_name, pj.budget, pj.deadline;

-- V6: monthly platform revenue
CREATE OR REPLACE VIEW vw_monthly_revenue AS
SELECT DATE_FORMAT(payment_date, '%Y-%m') AS revenue_month,
       COUNT(*)            AS payments,
       SUM(amount)         AS gross_volume,
       SUM(platform_fee)   AS platform_revenue
FROM payment
WHERE status = 'Completed'
GROUP BY DATE_FORMAT(payment_date, '%Y-%m');
