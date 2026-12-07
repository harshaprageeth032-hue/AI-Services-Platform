<?php
require 'includes/lib.php';
$u = require_role('Admin');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $t = $_POST['type'] === 'client' ? ['client', 'client_id'] : ['freelancer', 'freelancer_id'];
    $st = in_array($_POST['status'], ['Active', 'Suspended', 'Pending'], true) ? $_POST['status'] : 'Pending';
    run("UPDATE {$t[0]} SET account_status=? WHERE {$t[1]}=?", [$st, (int)$_POST['id']]);
    flash('Account status set to ' . $st . '.');
    redirect('admin_users.php');
}
function status_form(string $type, $id, string $cur): string {
    $o = '<form method="post" class="inline" style="flex-wrap:nowrap">' . csrf_field() . '<input type="hidden" name="type" value="' . $type . '"><input type="hidden" name="id" value="' . $id . '"><select name="status">';
    foreach (['Active', 'Pending', 'Suspended'] as $s) $o .= '<option' . ($s === $cur ? ' selected' : '') . '>' . $s . '</option>';
    return $o . '</select><button class="sm">Set</button></form>';
}
page_header('Manage Accounts');
echo '<h2>Freelancers</h2>';
table(['name' => 'Name', 'email' => 'E-mail', 'country' => 'Country', 'avg_rating' => 'Rating', 'account_status' => 'Status', 'freelancer_id' => 'Change status'],
    q("SELECT freelancer_id, CONCAT(first_name,' ',last_name) AS name, email, country, avg_rating, account_status FROM freelancer ORDER BY account_status='Active', freelancer_id"),
    ['avg_rating' => fn($v) => stars($v), 'account_status' => fn($v) => badge($v), 'freelancer_id' => fn($v, $r) => status_form('freelancer', $v, $r['account_status'])]);
echo '<h2>Clients</h2>';
table(['organization_name' => 'Organisation', 'email' => 'E-mail', 'country' => 'Country', 'avg_rating' => 'Rating', 'account_status' => 'Status', 'client_id' => 'Change status'],
    q("SELECT client_id, organization_name, email, country, avg_rating, account_status FROM client ORDER BY account_status='Active', client_id"),
    ['avg_rating' => fn($v) => stars($v), 'account_status' => fn($v) => badge($v), 'client_id' => fn($v, $r) => status_form('client', $v, $r['account_status'])]);
page_footer();
