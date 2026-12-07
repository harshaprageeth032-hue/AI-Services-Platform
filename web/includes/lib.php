
<?php
// AI Freelance Hub - Shared Application Helpers
session_start();

// DATABASE CONNECTION
function db(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        $c = require __DIR__ . '/config.php';

        $dsn = "mysql:host={$c['host']};port={$c['port']};dbname={$c['name']};charset=utf8mb4";

        $pdo = new PDO($dsn, $c['user'], $c['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    return $pdo;
}

function q(string $sql, array $p = []): array {
    $s = db()->prepare($sql);
    $s->execute($p);
    $r = $s->fetchAll();
    $s->closeCursor();
    return $r;
}

function q1(string $sql, array $p = []): ?array {
    $r = q($sql, $p);
    return $r[0] ?? null;
}

function run(string $sql, array $p = []): int {
    $s = db()->prepare($sql);
    $s->execute($p);
    $n = $s->rowCount();
    $s->closeCursor();
    return $n;
}

function call_rows(string $sql, array $p = []): array {
    return q($sql, $p);
}

function h($v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function money($v): string {
    return '$' . number_format((float)$v, 2);
}

function db_error(Throwable $e): string {
    if ($e instanceof PDOException && ($e->errorInfo[0] ?? '') === '45000') {
        return $e->errorInfo[2];
    }

    if ($e instanceof PDOException && ($e->errorInfo[1] ?? 0) == 1062) {
        return 'That value already exists.';
    }

    if ($e instanceof PDOException && in_array($e->errorInfo[1] ?? 0, [3819, 4025])) {
        return 'A value violates a database rule (check amounts and dates).';
    }

    return 'Database error: ' . $e->getMessage();
}

// FLASH MESSAGES
function flash(string $msg, string $type = 'ok'): void {
    $_SESSION['flash'][] = [$type, $msg];
}

function flash_html(): string {
    $o = '';

    foreach ($_SESSION['flash'] ?? [] as [$t, $m]) {
        $o .= '<div class="flash ' . h($t) . '">' . h($m) . '</div>';
    }

    unset($_SESSION['flash']);

    return $o;
}

function redirect(string $to): never {
    header('Location: ' . $to);
    exit;
}

// CSRF PROTECTION
function csrf(): string {
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . csrf() . '">';
}

function csrf_check(): void {
    if (
        $_SERVER['REQUEST_METHOD'] === 'POST' &&
        !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')
    ) {
        http_response_code(400);
        exit('Invalid form token. Go back and try again.');
    }
}

// AUTHENTICATION
function user(): ?array {
    return $_SESSION['user'] ?? null;
}

function require_role(string ...$roles): array {
    $u = user();

    if (!$u) {
        redirect('login.php');
    }

    if ($roles && !in_array($u['role'], $roles, true)) {
        http_response_code(403);
        exit('Access denied for your role.');
    }

    return $u;
}

function login(string $role, string $email, string $password): bool {

    $map = [
        'Freelancer' => [
            'freelancer',
            'freelancer_id',
            "CONCAT(first_name,' ',last_name)",
            'account_status'
        ],
        'Client' => [
            'client',
            'client_id',
            'organization_name',
            'account_status'
        ],
        'Admin' => [
            'admin_user',
            'admin_id',
            'full_name',
            "'Active'"
        ],
        'Manager' => [
            'admin_user',
            'admin_id',
            'full_name',
            "'Active'"
        ],
    ];

    if (!isset($map[$role])) {
        return false;
    }

    [$t, $id, $name, $st] = $map[$role];

    $extra = in_array($role, ['Admin', 'Manager'])
        ? ' AND role = ?'
        : '';

    $params = in_array($role, ['Admin', 'Manager'])
        ? [$email, $role]
        : [$email];

    $row = q1(
        "SELECT $id AS id, $name AS name, $st AS st, password_hash
         FROM $t WHERE email = ?$extra",
        $params
    );

    if (!$row || !password_verify($password, $row['password_hash'])) {
        return false;
    }

    if ($row['st'] === 'Suspended') {
        flash('This account is suspended. Contact an administrator.', 'err');
        return false;
    }

    session_regenerate_id(true);

    $_SESSION['user'] = [
        'role' => $role,
        'id' => (int)$row['id'],
        'name' => $row['name']
    ];

    return true;
}

// ROLE NAVIGATION
function nav_items(?array $u): array {

    if (!$u) {
        return [
            ['login.php', 'Login'],
            ['register.php', 'Register']
        ];
    }

    $m = [
        ['dashboard.php', 'Dashboard']
    ];

    switch ($u['role']) {

        case 'Freelancer':
            $m = array_merge($m, [
                ['projects.php', 'Find Projects'],
                ['my_work.php', 'My Work'],
                ['profile.php', 'My Profile']
            ]);
            break;

        case 'Client':
            $m = array_merge($m, [
                ['post_project.php', 'Post Project'],
                ['my_projects.php', 'My Projects'],
                ['freelancers.php', 'Find Freelancers'],
                ['profile.php', 'My Profile']
            ]);
            break;

        case 'Admin':
            $m = array_merge($m, [
                ['admin_users.php', 'Accounts'],
                ['admin_catalog.php', 'Catalogue'],
                ['admin_overview.php', 'Monitor'],
                ['admin_disputes.php', 'Disputes'],
                ['reports.php', 'Reports']
            ]);
            break;

        case 'Manager':
            $m = array_merge($m, [
                ['reports.php', 'Reports'],
                ['admin_overview.php', 'Monitor']
            ]);
            break;
    }

    return $m;
}

// ICONS FOR SIDEBAR
function nav_icon(string $label): string {

    $icons = [
        'Dashboard' => '⌂',
        'Find Projects' => '⌕',
        'My Work' => '▤',
        'My Profile' => '◎',
        'Post Project' => '+',
        'My Projects' => '▦',
        'Find Freelancers' => '♙',
        'Accounts' => '♧',
        'Catalogue' => '◇',
        'Monitor' => '◫',
        'Disputes' => '⚑',
        'Reports' => '▥',
        'Login' => '↪',
        'Register' => '+'
    ];

    return $icons[$label] ?? '•';
}

// PAGE HEADER
function page_header(string $title): void {

    $u = user();
    $cur = basename($_SERVER['SCRIPT_NAME']);
    $items = nav_items($u);
    $role = $u['role'] ?? 'Guest';

    $initial = $u
        ? strtoupper(substr((string)$u['name'], 0, 1))
        : 'G';

    echo '<!doctype html>';
    echo '<html lang="en">';
    echo '<head>';

    echo '<meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';

    echo '<title>' . h($title) . ' | AI Freelance Hub</title>';

    echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';

    echo '<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">';

    echo '<link rel="stylesheet" href="assets/style.css">';

    echo '</head>';
    echo '<body class="app-body">';

    echo '<div class="app-shell">';

    // SIDEBAR
    echo '<aside class="app-sidebar">';

    echo '<a class="app-brand" href="index.php">';

    echo '<span class="app-brand-icon">✦</span>';

    echo '<span class="app-brand-text">';
    echo 'AI Freelance Hub';
    echo '<small>WORKSPACE</small>';
    echo '</span>';

    echo '</a>';

    echo '<div class="sidebar-caption">MAIN MENU</div>';

    echo '<nav class="sidebar-nav">';

    foreach ($items as [$href, $label]) {

        $active = ($cur === $href);

        echo '<a class="sidebar-link' .
            ($active ? ' active' : '') .
            '" href="' . h($href) . '">';

        echo '<span class="sidebar-icon">' .
            h(nav_icon($label)) .
            '</span>';

        echo '<span class="sidebar-label">' .
            h($label) .
            '</span>';

        if ($active) {
            echo '<span class="active-mark"></span>';
        }

        echo '</a>';
    }

    echo '</nav>';

    // SIDEBAR USER
    echo '<div class="sidebar-bottom">';

    if ($u) {

        echo '<div class="sidebar-user">';

        echo '<span class="avatar">' . h($initial) . '</span>';

        echo '<span class="sidebar-user-info">';

        echo '<b>' . h($u['name']) . '</b>';

        echo '<small>' . h($role) . '</small>';

        echo '</span>';

        echo '</div>';

        echo '<a class="sidebar-logout" href="logout.php">';
        echo '<span>↪</span> Sign out';
        echo '</a>';
    }

    echo '</div>';
    echo '</aside>';

    // MAIN CONTENT
    echo '<div class="app-main">';

    // TOPBAR
    echo '<header class="app-topbar">';

    echo '<div class="topbar-heading">';

    echo '<div class="topbar-kicker">';
    echo 'AI FREELANCE HUB / ' . h(strtoupper($role));
    echo '</div>';

    echo '<div class="topbar-title">' . h($title) . '</div>';

    echo '</div>';

    if ($u) {

        echo '<div class="topbar-profile">';

        echo '<span class="topbar-status"></span>';

        echo '<span class="topbar-name">' .
            h($u['name']) .
            '</span>';

        echo '<span class="topbar-role">' .
            h($role) .
            '</span>';

        echo '</div>';
    }

    echo '</header>';

    // PAGE AREA
    echo '<main class="app-content">';

    echo '<div class="page-intro">';

    echo '<div>';

    echo '<div class="page-eyebrow">YOUR WORKSPACE</div>';

    echo '<h1>' . h($title) . '</h1>';

    echo '</div>';

    if ($u) {
        echo '<div class="page-date">' .
            date('l, d F Y') .
            '</div>';
    }

    echo '</div>';

    echo flash_html();
}

// PAGE FOOTER
function page_footer(): void {

    echo '</main>';

    echo '<footer class="app-footer">';

    echo '<span>© ' . date('Y') . ' AI Freelance Hub</span>';

    echo '<span class="footer-divider">·</span>';

    echo '<span>PUSL2019 Information Management &amp; Retrieval</span>';

    echo '</footer>';

    echo '</div>';
    echo '</div>';

    echo '</body>';
    echo '</html>';
}

// STATUS BADGES
function badge(string $s): string {

    return '<span class="badge b-' .
        strtolower(str_replace(' ', '-', $s)) .
        '">' . h($s) . '</span>';
}

// RATINGS
function stars($r): string {

    return $r === null
        ? '<span class="muted">No ratings</span>'
        : '<span class="stars">' .
            number_format((float)$r, 1) .
            ' / 5</span>';
}

// TABLE BUILDER
function table(array $cols, array $rows, array $fmt = []): void {

    if (!$rows) {
        echo '<p class="muted">No records to show.</p>';
        return;
    }

    echo '<div class="tw">';
    echo '<table>';
    echo '<thead><tr>';

    foreach ($cols as $label) {
        echo '<th>' . h($label) . '</th>';
    }

    echo '</tr></thead><tbody>';

    foreach ($rows as $r) {

        echo '<tr>';

        foreach ($cols as $k => $_) {

            echo '<td>';

            echo isset($fmt[$k])
                ? $fmt[$k]($r[$k] ?? null, $r)
                : h($r[$k] ?? '');

            echo '</td>';
        }

        echo '</tr>';
    }

    echo '</tbody></table></div>';
}
