<?php
require 'includes/lib.php';
$u = require_role('Client', 'Admin', 'Manager');
$skill = (int)($_GET['skill'] ?? 0);
page_header('Find Freelancers');
?>
<form class="card inline" method="get"><div><label>Skill</label><select name="skill"><option value="0">Any skill</option>
<?php foreach (q("SELECT s.skill_id, s.skill_name, c.category_name FROM ai_skill s JOIN skill_category c USING(category_id) ORDER BY c.category_name, s.skill_name") as $s) echo '<option value="' . $s['skill_id'] . '"' . ($skill == $s['skill_id'] ? ' selected' : '') . '>' . h($s['category_name'] . ' - ' . $s['skill_name']) . '</option>'; ?></select></div><button>Search</button></form>
<?php
$sql = "SELECT f.freelancer_id, CONCAT(f.first_name,' ',f.last_name) AS name, f.country, f.hourly_rate, f.experience_years, f.avg_rating, f.total_reviews,
        (SELECT GROUP_CONCAT(s.skill_name ORDER BY fs.proficiency_level DESC SEPARATOR ', ') FROM freelancer_skill fs JOIN ai_skill s ON s.skill_id=fs.skill_id WHERE fs.freelancer_id=f.freelancer_id) AS skills
        FROM freelancer f WHERE f.account_status='Active'";
$par = [];
if ($skill) { $sql .= " AND EXISTS (SELECT 1 FROM freelancer_skill x WHERE x.freelancer_id=f.freelancer_id AND x.skill_id=?)"; $par[] = $skill; }
$sql .= " ORDER BY f.avg_rating DESC, f.hourly_rate";
table(['name' => 'Freelancer', 'country' => 'Country', 'hourly_rate' => 'Rate / hr', 'experience_years' => 'Experience', 'avg_rating' => 'Rating', 'skills' => 'Skills'], q($sql, $par),
    ['hourly_rate' => fn($v) => money($v), 'experience_years' => fn($v) => (int)$v . ' yrs', 'avg_rating' => fn($v, $r) => stars($v) . ' <span class="muted">(' . (int)$r['total_reviews'] . ')</span>']);
page_footer();
