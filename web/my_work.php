<?php
require 'includes/lib.php';
$u = require_role('Freelancer');
page_header('My Work');
echo '<h2>Assignments</h2>';
$rows = q("SELECT d.project_id, d.project_title, d.organization_name, d.assignment_status, d.progress_pct, d.agreed_amount, d.amount_paid, d.outstanding_amount, d.start_date, d.end_date
           FROM vw_assignment_detail d WHERE d.freelancer_id=? ORDER BY d.start_date DESC", [$u['id']]);
table(['project_title' => 'Project', 'organization_name' => 'Client', 'assignment_status' => 'Status', 'progress_pct' => 'Progress', 'agreed_amount' => 'Contract', 'amount_paid' => 'Received (gross)', 'outstanding_amount' => 'Outstanding'], $rows, [
    'project_title' => fn($v, $r) => '<a href="project.php?id=' . $r['project_id'] . '">' . h($v) . '</a>', 'assignment_status' => fn($v) => badge($v), 'progress_pct' => fn($v) => (int)$v . '%',
    'agreed_amount' => fn($v) => money($v), 'amount_paid' => fn($v) => money($v), 'outstanding_amount' => fn($v) => money($v)]);
echo '<h2>My proposals</h2>';
$props = q("SELECT pr.project_id, p.title, pr.proposed_amount, pr.estimated_days, pr.status, pr.submitted_date FROM proposal pr JOIN project p ON p.project_id=pr.project_id WHERE pr.freelancer_id=? ORDER BY pr.submitted_date DESC", [$u['id']]);
table(['title' => 'Project', 'proposed_amount' => 'Quote', 'estimated_days' => 'Days', 'status' => 'Status', 'submitted_date' => 'Submitted'], $props, [
    'title' => fn($v, $r) => '<a href="project.php?id=' . $r['project_id'] . '">' . h($v) . '</a>', 'proposed_amount' => fn($v) => money($v), 'status' => fn($v) => badge($v)]);
echo '<h2>Payment history</h2>';
table(['payment_date' => 'Date', 'project_title' => 'Project', 'amount' => 'Amount', 'platform_fee' => 'Platform fee', 'net' => 'You receive', 'status' => 'Status'],
    q("SELECT py.payment_date, d.project_title, py.amount, py.platform_fee, py.amount-py.platform_fee AS net, py.status FROM payment py JOIN vw_assignment_detail d ON d.assignment_id=py.assignment_id WHERE d.freelancer_id=? ORDER BY py.payment_date DESC", [$u['id']]),
    ['amount' => fn($v) => money($v), 'platform_fee' => fn($v) => money($v), 'net' => fn($v) => money($v), 'status' => fn($v) => badge($v)]);
page_footer();
