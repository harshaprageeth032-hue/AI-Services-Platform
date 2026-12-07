<?php
require 'includes/lib.php';

$u = require_role('Client');

/* ======================================================================
   HANDLE FORM SUBMISSION (POST)
   ====================================================================== */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    try {
        // Validation
        if ((float)$_POST['budget'] <= 0) {
            throw new RuntimeException('Budget must be greater than zero.');
        }
        if (strtotime($_POST['deadline']) < strtotime('today')) {
            throw new RuntimeException('Deadline cannot be in the past.');
        }

        $skill = (int)$_POST['skill_id'] ?: null;

        // Register the project via stored procedure
        $s = db()->prepare("CALL sp_register_project(?,?,?,?,?,?,?,?,@pid)");
        $s->execute([
            $u['id'],
            (int)$_POST['category_id'],
            trim($_POST['title']),
            trim($_POST['description']),
            (float)$_POST['budget'],
            $_POST['deadline'],
            $skill,
            (int)$_POST['min_level'],
        ]);
        $s->closeCursor();

        $pid = db()->query("SELECT @pid AS pid")->fetch()['pid'];

        flash('Project posted. Add more requirements below.');
        redirect('project.php?id=' . $pid);

    } catch (RuntimeException $e) {
        flash($e->getMessage(), 'err');
    } catch (PDOException $e) {
        flash(db_error($e), 'err');
    }

    redirect('post_project.php');
}



page_header('Post an AI Project');
?>

<form class="card" method="post">
    <?= csrf_field() ?>

    <label>Project title</label>
    <input name="title" maxlength="150" required>

    <label>Description</label>
    <textarea name="description" required></textarea>

    <div class="row">
        <div>
            <label>AI area</label>
            <select name="category_id">
                <?php foreach (q("SELECT * FROM skill_category ORDER BY category_name") as $c): ?>
                    <option value="<?= $c['category_id'] ?>"><?= h($c['category_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label>Budget (USD)</label>
            <input type="number" name="budget" step="0.01" min="1" required>
        </div>

        <div>
            <label>Deadline</label>
            <input type="date" name="deadline" min="<?= date('Y-m-d') ?>" required>
        </div>
    </div>

    <h3 style="margin-top:18px">First required skill (optional)</h3>

    <div class="row">
        <div>
            <label>Skill</label>
            <select name="skill_id">
                <option value="0">None</option>
                <?php foreach (q("SELECT s.skill_id, s.skill_name FROM ai_skill s ORDER BY s.skill_name") as $s): ?>
                    <option value="<?= $s['skill_id'] ?>"><?= h($s['skill_name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label>Minimum level</label>
            <select name="min_level">
                <option value="1">Beginner</option>
                <option value="2">Intermediate</option>
                <option value="3" selected>Advanced</option>
                <option value="4">Expert</option>
            </select>
        </div>
    </div>

    <button>Post project</button>
</form>

<?php page_footer();
