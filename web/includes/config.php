<?php
// Database connection settings - edit these to match your MySQL server.
return [
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'port' => getenv('DB_PORT') ?: '3306',
    'name' => getenv('DB_NAME') ?: 'ai_freelance_platform',
    'user' => getenv('DB_USER') ?: 'freelance_app',
    'pass' => getenv('DB_PASS') ?: 'App@Freelance2026',
];
