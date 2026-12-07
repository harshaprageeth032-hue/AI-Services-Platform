<?php
require 'includes/lib.php';
$u = require_role('Client');
page_header('My Projects');
$rows = q("SELECT p.project_id, p.title, p.status, p.budget, p.deadline,
           (SELECT COUNT(*) FROM proposal x WHERE x.project_id=p.project_id AND x.status IN ('Pending','Accepted')) AS bids,
           d.freelancer_name, d.amount_paid, d.outstanding_amount
           FROM project p LEFT JOIN vw_assignment_detail d ON d.project_id=p.project_id
           WHERE p.client_id=? ORDER BY p.posted_date DESC", [$u['id']]);
table(['title' => 'Project', 'status' => 'Status', 'budget' => 'Budget', 'deadline' => 'Deadline', 'bids' => 'Proposals', 'freelancer_name' => 'Freelancer', 'amount_paid' => 'Paid', 'outstanding_amount' => 'Outstanding'], $rows, [
    'title' => fn($v, $r) => '<a href="project.php?id=' . $r['project_id'] . '">' . h($v) . '</a>', 'status' => fn($v) => badge($v),
    'budget' => fn($v) => money($v), 'amount_paid' => fn($v) => $v === null ? '-' : money($v), 'outstanding_amount' => fn($v) => $v === null ? '-' : money($v)]);
page_footer();
