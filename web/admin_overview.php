<?php
require 'includes/lib.php';
require_role('Admin', 'Manager');
$st = $_GET['status'] ?? '';
page_header('Platform Monitor');
?>
<form class="card inline" method="get"><div><label>Project status</label><select name="status"><option value="">All</option><?php foreach (['Open', 'In Progress', 'Completed', 'Cancelled'] as $s) echo '<option' . ($st === $s ? ' selected' : '') . '>' . $s . '</option>'; ?></select></div><button>Filter</button></form>
<h2>Projects</h2>
<?php
$sql = "SELECT p.project_id, p.title, c.organization_name, p.status, p.budget, p.deadline, (SELECT COUNT(*) FROM proposal x WHERE x.project_id=p.project_id) AS proposals FROM project p JOIN client c USING(client_id)";
$par = []; if ($st !== '') { $sql .= " WHERE p.status=?"; $par[] = $st; }
table(['title' => 'Project', 'organization_name' => 'Client', 'status' => 'Status', 'budget' => 'Budget', 'deadline' => 'Deadline', 'proposals' => 'Proposals'], q($sql . " ORDER BY p.project_id DESC", $par),
    ['title' => fn($v, $r) => '<a href="project.php?id=' . $r['project_id'] . '">' . h($v) . '</a>', 'status' => fn($v) => badge($v), 'budget' => fn($v) => money($v)]);
echo '<h2>Payments by project</h2>';
table(['project_title' => 'Project', 'freelancer_name' => 'Freelancer', 'agreed_amount' => 'Agreed', 'amount_paid' => 'Paid', 'outstanding_amount' => 'Outstanding', 'platform_fees' => 'Platform fees', 'payment_state' => 'State'],
    q("SELECT * FROM vw_project_payment_summary ORDER BY project_id"),
    ['agreed_amount' => fn($v) => money($v), 'amount_paid' => fn($v) => money($v), 'outstanding_amount' => fn($v) => money($v), 'platform_fees' => fn($v) => money($v), 'payment_state' => fn($v) => badge($v)]);
echo '<h2>Project status audit log</h2>';
table(['changed_at' => 'When', 'title' => 'Project', 'old_status' => 'From', 'new_status' => 'To'],
    q("SELECT l.changed_at, p.title, l.old_status, l.new_status FROM project_status_log l JOIN project p USING(project_id) ORDER BY l.log_id DESC LIMIT 15"),
    ['old_status' => fn($v) => badge($v), 'new_status' => fn($v) => badge($v)]);
page_footer();
