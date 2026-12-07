<?php
require 'includes/lib.php';
$u = require_role('Freelancer', 'Client');
$levels = [1 => 'Beginner', 2 => 'Intermediate', 3 => 'Advanced', 4 => 'Expert'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    try {
        $a = $_POST['action'] ?? '';
        if ($u['role'] === 'Freelancer') {
            if ($a === 'details') {
                run("UPDATE freelancer SET phone=?, country=?, hourly_rate=?, experience_years=?, bio=? WHERE freelancer_id=?",
                    [trim($_POST['phone']) ?: null, trim($_POST['country']), (float)$_POST['hourly_rate'], (int)$_POST['experience_years'], trim($_POST['bio']) ?: null, $u['id']]);
                flash('Profile updated.');
            } elseif ($a === 'add_skill') {
                run("INSERT INTO freelancer_skill (freelancer_id, skill_id, proficiency_level, years_experience) VALUES (?,?,?,?)
                     ON DUPLICATE KEY UPDATE proficiency_level=VALUES(proficiency_level), years_experience=VALUES(years_experience)",
                    [$u['id'], (int)$_POST['skill_id'], (int)$_POST['level'], (int)$_POST['years']]);
                flash('Skill saved.');
            } elseif ($a === 'del_skill') {
                run("DELETE FROM freelancer_skill WHERE freelancer_id=? AND skill_id=?", [$u['id'], (int)$_POST['skill_id']]); flash('Skill removed.');
            } elseif ($a === 'add_service') {
                run("INSERT INTO freelancer_service (freelancer_id, service_id, custom_price, delivery_days) VALUES (?,?,?,?)
                     ON DUPLICATE KEY UPDATE custom_price=VALUES(custom_price), delivery_days=VALUES(delivery_days)",
                    [$u['id'], (int)$_POST['service_id'], (float)$_POST['price'], (int)$_POST['days']]);
                flash('Service saved.');
            } elseif ($a === 'del_service') {
                run("DELETE FROM freelancer_service WHERE freelancer_id=? AND service_id=?", [$u['id'], (int)$_POST['service_id']]); flash('Service removed.');
            }
        } elseif ($a === 'details') {
            run("UPDATE client SET contact_person=?, phone=?, country=?, industry=? WHERE client_id=?",
                [trim($_POST['contact_person']), trim($_POST['phone']) ?: null, trim($_POST['country']), trim($_POST['industry']) ?: null, $u['id']]);
            flash('Profile updated.');
        }
    } catch (PDOException $e) { flash(db_error($e), 'err'); }
    redirect('profile.php');
}
page_header('My Profile');
if ($u['role'] === 'Freelancer') {
    $f = q1("SELECT * FROM freelancer WHERE freelancer_id=?", [$u['id']]); ?>
<div class="card"><p>Status: <?= badge($f['account_status']) ?> &nbsp; Rating: <?= stars($f['avg_rating']) ?> (<?= (int)$f['total_reviews'] ?> reviews) &nbsp; E-mail: <?= h($f['email']) ?></p>
<form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="details">
<div class="row"><div><label>Country</label><input name="country" value="<?= h($f['country']) ?>" required></div><div><label>Phone</label><input name="phone" value="<?= h($f['phone']) ?>"></div>
<div><label>Hourly rate (USD)</label><input type="number" step="0.01" min="1" name="hourly_rate" value="<?= h($f['hourly_rate']) ?>" required></div>
<div><label>Experience (years)</label><input type="number" min="0" max="50" name="experience_years" value="<?= h($f['experience_years']) ?>" required></div></div>
<label>Bio</label><textarea name="bio"><?= h($f['bio']) ?></textarea><button>Save profile</button></form></div>

<div class="two"><div><h2>My AI skills</h2>
<?php table(['skill_name' => 'Skill', 'category_name' => 'Area', 'proficiency_level' => 'Level', 'years_experience' => 'Years', 'skill_id' => ''],
    q("SELECT s.skill_id, s.skill_name, c.category_name, fs.proficiency_level, fs.years_experience FROM freelancer_skill fs JOIN ai_skill s ON s.skill_id=fs.skill_id JOIN skill_category c ON c.category_id=s.category_id WHERE fs.freelancer_id=? ORDER BY c.category_name, s.skill_name", [$u['id']]),
    ['proficiency_level' => fn($v) => h($levels[$v]), 'skill_id' => fn($v) => '<form method="post">' . csrf_field() . '<input type="hidden" name="action" value="del_skill"><input type="hidden" name="skill_id" value="' . $v . '"><button class="danger sm">Remove</button></form>']); ?>
<form class="card" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="add_skill"><h3>Add or update a skill</h3>
<label>Skill</label><select name="skill_id"><?php foreach (q("SELECT s.skill_id, s.skill_name, c.category_name FROM ai_skill s JOIN skill_category c USING(category_id) ORDER BY c.category_name, s.skill_name") as $s) echo '<option value="' . $s['skill_id'] . '">' . h($s['category_name'] . ' - ' . $s['skill_name']) . '</option>'; ?></select>
<div class="row"><div><label>Level</label><select name="level"><?php foreach ($levels as $k => $v) echo "<option value=\"$k\">" . h($v) . '</option>'; ?></select></div>
<div><label>Years</label><input type="number" name="years" min="0" max="50" value="1"></div></div><button>Save skill</button></form></div>

<div><h2>My AI services</h2>
<?php table(['service_name' => 'Service', 'custom_price' => 'My price', 'delivery_days' => 'Days', 'service_id' => ''],
    q("SELECT s.service_id, s.service_name, fs.custom_price, fs.delivery_days FROM freelancer_service fs JOIN ai_service s ON s.service_id=fs.service_id WHERE fs.freelancer_id=? ORDER BY s.service_name", [$u['id']]),
    ['custom_price' => fn($v) => money($v), 'service_id' => fn($v) => '<form method="post">' . csrf_field() . '<input type="hidden" name="action" value="del_service"><input type="hidden" name="service_id" value="' . $v . '"><button class="danger sm">Remove</button></form>']); ?>
<form class="card" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="add_service"><h3>Offer a service</h3>
<label>Service</label><select name="service_id"><?php foreach (q("SELECT service_id, service_name, base_price FROM ai_service ORDER BY service_name") as $s) echo '<option value="' . $s['service_id'] . '">' . h($s['service_name'] . ' (base ' . money($s['base_price']) . ')') . '</option>'; ?></select>
<div class="row"><div><label>Your price (USD)</label><input type="number" name="price" step="0.01" min="1" required></div><div><label>Delivery days</label><input type="number" name="days" min="1" required></div></div><button>Save service</button></form></div></div>
<?php } else { $c = q1("SELECT * FROM client WHERE client_id=?", [$u['id']]); ?>
<div class="card"><p>Status: <?= badge($c['account_status']) ?> &nbsp; Rating: <?= stars($c['avg_rating']) ?> (<?= (int)$c['total_reviews'] ?> reviews) &nbsp; E-mail: <?= h($c['email']) ?></p>
<form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="details"><div class="row">
<div><label>Contact person</label><input name="contact_person" value="<?= h($c['contact_person']) ?>" required></div><div><label>Phone</label><input name="phone" value="<?= h($c['phone']) ?>"></div>
<div><label>Country</label><input name="country" value="<?= h($c['country']) ?>" required></div><div><label>Industry</label><input name="industry" value="<?= h($c['industry']) ?>"></div></div><button>Save profile</button></form></div>
<?php }
page_footer();
