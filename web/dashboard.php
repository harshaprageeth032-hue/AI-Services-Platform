<?php
require 'includes/lib.php';
$u = require_role();
page_header('Dashboard');
function kpis(array $items): void { echo '<div class="grid">'; foreach ($items as [$v, $l]) echo '<div class="kpi"><b>' . h($v) . '</b><span>' . h($l) . '</span></div>'; echo '</div>'; }

if ($u['role'] === 'Freelancer') {
    $s = q1("SELECT * FROM vw_freelancer_project_summary WHERE freelancer_id = ?", [$u['id']]);
    $f = q1("SELECT account_status, avg_rating FROM freelancer WHERE freelancer_id = ?", [$u['id']]);
    $pend = q1("SELECT COUNT(*) c FROM proposal WHERE freelancer_id = ? AND status='Pending'", [$u['id']])['c'];
    if ($f['account_status'] !== 'Active') echo '<div class="flash err">Your account is ' . h($f['account_status']) . '. You cannot submit proposals until an administrator activates it.</div>';
    kpis([[$s['active_projects'], 'Active projects'], [$s['completed_projects'], 'Completed projects'], [$pend, 'Pending proposals'],
          [money($s['net_earnings']), 'Net earnings (after fees)'], [$f['avg_rating'] ?? 'n/a', 'Average client rating']]);
    echo '<h2>Recommended open projects</h2>';
    $rows = q("SELECT p.project_id, p.title, c.organization_name, p.budget, p.deadline, fn_skill_match_score(?, p.project_id) AS match_pct
               FROM project p JOIN client c ON c.client_id = p.client_id WHERE p.status='Open'
               ORDER BY match_pct DESC, p.deadline LIMIT 6", [$u['id']]);
    table(['title' => 'Project', 'organization_name' => 'Client', 'budget' => 'Budget', 'deadline' => 'Deadline', 'match_pct' => 'Skill match'], $rows, [
        'title' => fn($v, $r) => '<a href="project.php?id=' . $r['project_id'] . '">' . h($v) . '</a>',
        'budget' => fn($v) => money($v), 'match_pct' => fn($v) => '<div class="bar"><i style="width:' . (int)$v . '%"></i></div>' . (int)$v . '%']);
} elseif ($u['role'] === 'Client') {
    $s = q1("SELECT * FROM vw_client_project_summary WHERE client_id = ?", [$u['id']]);
    kpis([[$s['projects_posted'], 'Projects posted'], [$s['open_projects'], 'Open'], [$s['in_progress_projects'], 'In progress'],
          [$s['completed_projects'], 'Completed'], [money($s['total_paid']), 'Total paid']]);
    echo '<h2>Proposals waiting for your decision</h2>';
    $rows = q("SELECT p.project_id, p.title, COUNT(pr.proposal_id) AS n FROM project p JOIN proposal pr ON pr.project_id=p.project_id AND pr.status='Pending'
               WHERE p.client_id=? AND p.status='Open' GROUP BY p.project_id, p.title", [$u['id']]);
    table(['title' => 'Project', 'n' => 'Pending proposals'], $rows, ['title' => fn($v, $r) => '<a href="project.php?id=' . $r['project_id'] . '">' . h($v) . '</a>']);
} else {
    $k = q1("SELECT (SELECT COUNT(*) FROM freelancer) f, (SELECT COUNT(*) FROM client) c,
                    (SELECT COUNT(*) FROM project WHERE status='Open') op, (SELECT COUNT(*) FROM project WHERE status='In Progress') ip,
                    (SELECT COALESCE(SUM(platform_fee),0) FROM payment WHERE status='Completed') rev,
                    (SELECT COUNT(*) FROM dispute WHERE status IN ('Open','Under Review')) dsp,
                    (SELECT COUNT(*) FROM freelancer WHERE account_status='Pending') pf,
                    (SELECT COUNT(*) FROM client WHERE account_status='Pending') pc");
    kpis([[$k['f'], 'Freelancers'], [$k['c'], 'Clients'], [$k['op'], 'Open projects'], [$k['ip'], 'Projects in progress'],
          [money($k['rev']), 'Platform revenue'], [$k['dsp'], 'Unresolved disputes'], [$k['pf'] + $k['pc'], 'Accounts awaiting approval']]);
    echo '<h2>Recent project status changes</h2>';
    table(['changed_at' => 'When', 'title' => 'Project', 'old_status' => 'From', 'new_status' => 'To'],
        q("SELECT l.changed_at, p.title, l.old_status, l.new_status FROM project_status_log l JOIN project p ON p.project_id=l.project_id ORDER BY l.log_id DESC LIMIT 8"),
        ['old_status' => fn($v) => badge($v), 'new_status' => fn($v) => badge($v)]);
}
page_footer();
