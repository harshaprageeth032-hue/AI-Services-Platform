<?php
require 'includes/lib.php';
require_role('Admin', 'Manager');
$from = $_GET['from'] ?? '2026-01-01'; $to = $_GET['to'] ?? date('Y-12-31');
page_header('Reports & Analytics');
$tot = q1("SELECT COUNT(*) AS payments, COALESCE(SUM(amount),0) AS gross, COALESCE(SUM(platform_fee),0) AS fees FROM payment WHERE status='Completed'");
echo '<div class="grid"><div class="kpi"><b>' . money($tot['gross']) . '</b><span>Gross payment volume</span></div><div class="kpi"><b>' . money($tot['fees']) . '</b><span>Platform revenue</span></div><div class="kpi"><b>' . (int)$tot['payments'] . '</b><span>Completed payments</span></div></div>';

echo '<h2>Monthly platform revenue</h2>';
$m = q("SELECT * FROM vw_monthly_revenue ORDER BY revenue_month"); $max = max(array_map(fn($r) => (float)$r['platform_revenue'], $m) ?: [1]);
table(['revenue_month' => 'Month', 'payments' => 'Payments', 'gross_volume' => 'Gross volume', 'platform_revenue' => 'Platform revenue', 'bar' => 'Trend'],
    array_map(fn($r) => $r + ['bar' => (float)$r['platform_revenue'] / $max * 100], $m),
    ['gross_volume' => fn($v) => money($v), 'platform_revenue' => fn($v) => money($v), 'bar' => fn($v) => '<div class="bar" style="min-width:140px"><i style="width:' . round($v) . '%"></i></div>']);

echo '<h2>Revenue by AI area</h2><form class="card inline" method="get"><div><label>From</label><input type="date" name="from" value="' . h($from) . '"></div><div><label>To</label><input type="date" name="to" value="' . h($to) . '"></div><button>Run report</button></form>';
table(['category_name' => 'AI area', 'projects_paid' => 'Projects paid', 'gross_volume' => 'Gross volume', 'platform_revenue' => 'Platform revenue', 'effective_fee_pct' => 'Effective fee %'],
    call_rows("CALL sp_revenue_report(?, ?)", [$from, $to]), ['gross_volume' => fn($v) => money($v), 'platform_revenue' => fn($v) => money($v)]);

echo '<h2>Freelancer performance</h2>';
table(['freelancer_name' => 'Freelancer', 'country' => 'Country', 'avg_rating' => 'Rating', 'active_projects' => 'Active', 'completed_projects' => 'Completed', 'gross_paid' => 'Gross paid', 'net_earnings' => 'Net earnings'],
    q("SELECT * FROM vw_freelancer_project_summary ORDER BY net_earnings DESC"), ['avg_rating' => fn($v) => stars($v), 'gross_paid' => fn($v) => money($v), 'net_earnings' => fn($v) => money($v)]);
echo '<h2>Client activity</h2>';
table(['organization_name' => 'Client', 'industry' => 'Industry', 'projects_posted' => 'Posted', 'open_projects' => 'Open', 'in_progress_projects' => 'In progress', 'completed_projects' => 'Completed', 'total_budget' => 'Total budget', 'total_paid' => 'Total paid'],
    q("SELECT * FROM vw_client_project_summary ORDER BY total_paid DESC"), ['total_budget' => fn($v) => money($v), 'total_paid' => fn($v) => money($v)]);
echo '<h2>AI services</h2>';
table(['service_name' => 'Service', 'category_name' => 'Area', 'base_price' => 'Base price', 'freelancers_offering' => 'Freelancers', 'avg_custom_price' => 'Avg price', 'min_price' => 'Min', 'max_price' => 'Max'],
    q("SELECT * FROM vw_ai_service_report ORDER BY freelancers_offering DESC, service_name"), ['base_price' => fn($v) => money($v), 'avg_custom_price' => fn($v) => $v === null ? '-' : money($v), 'min_price' => fn($v) => $v === null ? '-' : money($v), 'max_price' => fn($v) => $v === null ? '-' : money($v)]);
echo '<h2>Open projects and competition</h2>';
table(['title' => 'Project', 'organization_name' => 'Client', 'category_name' => 'Area', 'budget' => 'Budget', 'proposal_count' => 'Proposals', 'avg_bid' => 'Avg bid'],
    q("SELECT * FROM vw_open_project_proposals ORDER BY project_id"), ['budget' => fn($v) => money($v), 'avg_bid' => fn($v) => $v === null ? '-' : money($v)]);
page_footer();
