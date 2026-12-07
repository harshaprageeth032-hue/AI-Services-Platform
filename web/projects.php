<?php
require 'includes/lib.php';
$u = require_role('Freelancer', 'Admin', 'Manager');
$cat = (int)($_GET['cat'] ?? 0); $term = trim($_GET['q'] ?? '');
$sql = "SELECT p.project_id, p.title, c.organization_name, sc.category_name, p.budget, p.deadline,
               (SELECT COUNT(*) FROM proposal x WHERE x.project_id=p.project_id AND x.status<>'Withdrawn') AS bids"
     . ($u['role'] === 'Freelancer' ? ", fn_skill_match_score(?, p.project_id) AS match_pct" : ", NULL AS match_pct")
     . " FROM project p JOIN client c ON c.client_id=p.client_id JOIN skill_category sc ON sc.category_id=p.category_id WHERE p.status='Open'";
$par = $u['role'] === 'Freelancer' ? [$u['id']] : [];
if ($cat) { $sql .= " AND p.category_id=?"; $par[] = $cat; }
if ($term !== '') { $sql .= " AND (p.title LIKE ? OR p.description LIKE ?)"; $par[] = "%$term%"; $par[] = "%$term%"; }
$sql .= " ORDER BY " . ($u['role'] === 'Freelancer' ? 'match_pct DESC, ' : '') . "p.posted_date DESC";
page_header('Open AI Projects');
?>
<form class="card inline" method="get"><div><label>Search</label><input name="q" value="<?= h($term) ?>" placeholder="Title or description"></div>
<div><label>AI area</label><select name="cat"><option value="0">All areas</option><?php foreach (q("SELECT * FROM skill_category ORDER BY category_name") as $c) echo '<option value="' . $c['category_id'] . '"' . ($cat == $c['category_id'] ? ' selected' : '') . '>' . h($c['category_name']) . '</option>'; ?></select></div><button>Filter</button></form>
<?php
table(['title' => 'Project', 'organization_name' => 'Client', 'category_name' => 'Area', 'budget' => 'Budget', 'deadline' => 'Deadline', 'bids' => 'Proposals', 'match_pct' => 'Your skill match'], q($sql, $par), [
    'title' => fn($v, $r) => '<a href="project.php?id=' . $r['project_id'] . '">' . h($v) . '</a>', 'budget' => fn($v) => money($v),
    'match_pct' => fn($v) => $v === null ? '-' : '<div class="bar"><i style="width:' . (int)$v . '%"></i></div>' . (int)$v . '%']);
page_footer();
