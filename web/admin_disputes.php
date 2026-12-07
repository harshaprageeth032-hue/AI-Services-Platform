<?php
require 'includes/lib.php';
$u = require_role('Admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $st = in_array($_POST['status'], ['Open', 'Under Review', 'Resolved', 'Rejected'], true) ? $_POST['status'] : 'Open';
    try {
        run("UPDATE dispute SET status=?, resolution_notes=?, handled_by=? WHERE dispute_id=?", [$st, trim($_POST['notes']) ?: null, $u['id'], (int)$_POST['id']]);
        flash('Dispute updated.');
    } catch (PDOException $e) { flash(db_error($e), 'err'); }
    redirect('admin_disputes.php');
}
page_header('Complaints & Disputes');
$rows = q("SELECT d.*, a.project_title, a.organization_name, a.freelancer_name, ad.full_name AS handler FROM dispute d JOIN vw_assignment_detail a ON a.assignment_id=d.assignment_id LEFT JOIN admin_user ad ON ad.admin_id=d.handled_by ORDER BY d.status IN ('Resolved','Rejected'), d.raised_date DESC");
table(['project_title' => 'Project', 'parties' => 'Client / Freelancer', 'raised_by' => 'Raised by', 'subject' => 'Subject', 'status' => 'Status', 'handler' => 'Handled by', 'dispute_id' => 'Update'], array_map(fn($r) => $r + ['parties' => $r['organization_name'] . ' / ' . $r['freelancer_name']], $rows), [
    'subject' => fn($v, $r) => '<b>' . h($v) . '</b><br><span class="muted">' . h($r['description']) . '</span>', 'status' => fn($v) => badge($v),
    'dispute_id' => function ($v, $r) { $o = '<form method="post">' . csrf_field() . '<input type="hidden" name="id" value="' . $v . '"><select name="status">';
        foreach (['Open', 'Under Review', 'Resolved', 'Rejected'] as $s) $o .= '<option' . ($s === $r['status'] ? ' selected' : '') . '>' . $s . '</option>';
        return $o . '</select><input name="notes" placeholder="Resolution notes" value="' . h($r['resolution_notes']) . '"><button class="sm" style="margin-top:6px">Save</button></form>'; }]);
page_footer();
