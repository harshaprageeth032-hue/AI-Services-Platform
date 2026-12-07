-- =====================================================================
-- Section 7: Demonstration queries / test calls
-- =====================================================================
USE ai_freelance_platform;

-- UDFs
SELECT fn_platform_fee(800) AS fee_800, fn_platform_fee(3000) AS fee_3000, fn_platform_fee(7000) AS fee_7000;
SELECT fn_freelancer_rating(1) AS rating_kasun, fn_outstanding_amount(10) AS outstanding_assignment_10,
       fn_skill_match_score(3, 13) AS rohan_vs_ocr_project;

-- Views
SELECT * FROM vw_freelancer_project_summary ORDER BY net_earnings DESC;
SELECT * FROM vw_client_project_summary;
SELECT * FROM vw_ai_service_report;
SELECT * FROM vw_open_project_proposals;
SELECT * FROM vw_monthly_revenue;

-- Stored procedures
CALL sp_find_freelancers_for_project(14);
CALL sp_revenue_report('2026-01-01', '2026-12-31');
CALL sp_freelancer_report(1);

-- Procedure workflow: register -> propose -> assign -> pay
CALL sp_register_project(5, 1, 'Churn Prediction Model', 'Predict customer churn for retail banking.', 2500, '2027-02-28', 1, 3, @new_project);
CALL sp_submit_proposal(@new_project, 1, 2300, 20, 'Experienced with churn modelling.', @new_proposal);
CALL sp_submit_proposal(@new_project, 12, 2450, 18, 'Senior statistician available now.', @new_proposal2);
CALL sp_assign_freelancer(@new_proposal, CURDATE(), @new_assignment);
CALL sp_record_payment(@new_assignment, 1000, 'Card', 'Completed', @ref);
SELECT @new_project AS project_id, @new_assignment AS assignment_id, @ref AS transaction_ref;
SELECT project_id, status FROM project WHERE project_id = @new_project;
SELECT proposal_id, status FROM proposal WHERE project_id = @new_project;
SELECT assignment_id, agreed_amount, amount_paid, outstanding_amount FROM assignment WHERE assignment_id = @new_assignment;

-- Trigger rule checks (each statement below is expected to FAIL with the trigger message)
-- INSERT INTO payment (assignment_id, amount, method, status, transaction_ref) VALUES (@new_assignment, 99999, 'Card', 'Completed', 'TXN-TEST-1');
-- INSERT INTO review (assignment_id, reviewer_type, rating) VALUES (@new_assignment, 'Client', 5);
-- INSERT INTO proposal (project_id, freelancer_id, proposed_amount, estimated_days) VALUES (1, 1, 100, 5);
