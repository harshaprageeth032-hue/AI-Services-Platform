<?php
require 'includes/lib.php';
require_role('Admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    try {
        switch ($_POST['action'] ?? '') {
            case 'category': run("INSERT INTO skill_category (category_name, description) VALUES (?,?)", [trim($_POST['name']), trim($_POST['description']) ?: null]); break;
            case 'skill': run("INSERT INTO ai_skill (category_id, skill_name, description) VALUES (?,?,?)", [(int)$_POST['category_id'], trim($_POST['name']), trim($_POST['description']) ?: null]); break;
            case 'service': run("INSERT INTO ai_service (category_id, service_name, description, base_price, delivery_days) VALUES (?,?,?,?,?)",
                [(int)$_POST['category_id'], trim($_POST['name']), trim($_POST['description']) ?: null, (float)$_POST['price'], (int)$_POST['days']]); break;
            case 'del_skill': run("DELETE FROM ai_skill WHERE skill_id=?", [(int)$_POST['id']]); break;
            case 'del_service': run("DELETE FROM ai_service WHERE service_id=?", [(int)$_POST['id']]); break;
        }
        flash('Catalogue updated.');
    } catch (PDOException $e) { flash(in_array($e->errorInfo[1] ?? 0, [1451, 1452]) ? 'That item is in use and cannot be removed.' : db_error($e), 'err'); }
    redirect('admin_catalog.php');
}
page_header('AI Catalogue');
$cats = q("SELECT * FROM skill_category ORDER BY category_name");
$opts = ''; foreach ($cats as $c) $opts .= '<option value="' . $c['category_id'] . '">' . h($c['category_name']) . '</option>';
$del = fn($action) => fn($v) => '<form method="post" onsubmit="return confirm(\'Delete?\')">' . csrf_field() . '<input type="hidden" name="action" value="' . $action . '"><input type="hidden" name="id" value="' . $v . '"><button class="danger sm">Delete</button></form>';
?>
<div class="two"><div><h2>AI areas</h2><?php table(['category_name' => 'Area', 'description' => 'Description'], $cats); ?>
<form class="card" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="category"><h3>Add AI area</h3><label>Name</label><input name="name" required><label>Description</label><input name="description"><button>Add</button></form></div>
<div><h2>Skills</h2><?php table(['skill_name' => 'Skill', 'category_name' => 'Area', 'skill_id' => ''], q("SELECT s.skill_id, s.skill_name, c.category_name FROM ai_skill s JOIN skill_category c USING(category_id) ORDER BY c.category_name, s.skill_name"), ['skill_id' => $del('del_skill')]); ?>
<form class="card" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="skill"><h3>Add skill</h3><label>Area</label><select name="category_id"><?= $opts ?></select><label>Name</label><input name="name" required><label>Description</label><input name="description"><button>Add</button></form></div></div>
<h2>Services</h2><?php table(['service_name' => 'Service', 'category_name' => 'Area', 'base_price' => 'Base price', 'delivery_days' => 'Days', 'service_id' => ''], q("SELECT s.service_id, s.service_name, c.category_name, s.base_price, s.delivery_days FROM ai_service s JOIN skill_category c USING(category_id) ORDER BY c.category_name, s.service_name"), ['base_price' => fn($v) => money($v), 'service_id' => $del('del_service')]); ?>
<form class="card" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="service"><h3>Add service</h3><div class="row"><div><label>Area</label><select name="category_id"><?= $opts ?></select></div><div><label>Name</label><input name="name" required></div><div><label>Base price</label><input type="number" step="0.01" min="1" name="price" required></div><div><label>Delivery days</label><input type="number" min="1" name="days" value="14" required></div></div><label>Description</label><input name="description"><button>Add</button></form>
<?php page_footer();
