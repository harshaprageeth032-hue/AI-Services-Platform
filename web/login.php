
<?php
require 'includes/lib.php';

if (user()) redirect('dashboard.php');

// Keep previous email and role after failed login
$oldEmail = '';
$oldRole = 'Freelancer';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $oldEmail = trim($_POST['email'] ?? '');
    $oldRole = $_POST['role'] ?? 'Freelancer';

    if (login(
        $oldRole,
        $oldEmail,
        $_POST['password'] ?? ''
    )) {
        redirect('dashboard.php');
    }

    flash('Invalid e-mail, password or role.', 'err');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sign In | AI Freelance Hub</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="auth-page">

    <section class="auth-showcase">

        <a class="auth-brand" href="index.php">
            <span class="auth-brand-mark">✦</span>
            AI Freelance Hub
        </a>

        <div class="auth-showcase-copy">

            <span class="eyebrow">
                YOUR NEXT OPPORTUNITY STARTS HERE
            </span>

            <h2>
                Turn your skills into
                <span>something extraordinary.</span>
            </h2>

            <p>
                Connect talented freelancers with ambitious
                businesses. Discover meaningful projects and
                bring great ideas to life.
            </p>

            <div class="auth-feature-list">

                <div>
                    <span class="feature-check">✓</span>
                    <span>
                        <b>Discover Opportunities</b>
                        <small>Find projects that match your skills.</small>
                    </span>
                </div>

                <div>
                    <span class="feature-check">✓</span>
                    <span>
                        <b>Manage Your Work</b>
                        <small>Keep your projects organized.</small>
                    </span>
                </div>

                <div>
                    <span class="feature-check">✓</span>
                    <span>
                        <b>Grow Your Career</b>
                        <small>Build valuable professional connections.</small>
                    </span>
                </div>

            </div>
        </div>

        <div class="auth-showcase-footer">
            A smarter way to bring great work together.
        </div>

    </section>

    <section class="auth-form-panel">

        <div class="auth-form-wrap">

            <div class="auth-mobile-brand">
                <span class="auth-brand-mark">✦</span>
                AI Freelance Hub
            </div>

            <?= flash_html() ?>

            <div class="auth-heading">

                <span class="eyebrow">
                    WELCOME BACK
                </span>

                <h2>Sign in to your account</h2>

                <p>Enter your details to access your workspace.</p>

            </div>

            <form method="post" class="auth-form">

                <?= csrf_field() ?>

                <label for="role">Account type</label>

                <div class="auth-input-wrap">
                    <span class="auth-input-icon">◈</span>

                    <select id="role" name="role" required>
                        <option value="Freelancer"
                            <?= $oldRole === 'Freelancer' ? 'selected' : '' ?>>
                            Freelancer
                        </option>

                        <option value="Client"
                            <?= $oldRole === 'Client' ? 'selected' : '' ?>>
                            Client
                        </option>

                        <option value="Admin"
                            <?= $oldRole === 'Admin' ? 'selected' : '' ?>>
                            Admin
                        </option>

                        <option value="Manager"
                            <?= $oldRole === 'Manager' ? 'selected' : '' ?>>
                            Manager
                        </option>
                    </select>
                </div>

                <label for="email">Email address</label>

                <div class="auth-input-wrap">
                    <span class="auth-input-icon">✉</span>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        placeholder="you@example.com"
                        value="<?= h($oldEmail) ?>"
                        autocomplete="username"
                        required
                    >
                </div>

                <label for="password">Password</label>

                <div class="auth-input-wrap">
                    <span class="auth-input-icon">⌑</span>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        class="password-toggle"
                        type="button"
                        onclick="
                        const p = document.getElementById('password');
                        p.type = p.type === 'password' ? 'text' : 'password';
                        this.textContent = p.type === 'password' ? 'Show' : 'Hide';
                        "
                    >
                        Show
                    </button>
                </div>

                <button class="auth-submit" type="submit">
                    Sign In →
                </button>

            </form>

            <p class="auth-register-prompt">
                Don't have an account?
                <a href="register.php">Create an account</a>
            </p>

            <details class="demo-accounts">
                <summary>View demo account details</summary>

                <div class="demo-accounts-content">

                    <b>Demo password:</b>
                    <code>Password@123</code>

                    <ul>
                        <li>Freelancer: kasun.perera@mail.example</li>
                        <li>Client: hello@lankaretail.example</li>
                        <li>Admin: ishara.g@aifreelance.example</li>
                        <li>Manager: dilini.r@aifreelance.example</li>
                    </ul>

                </div>
            </details>

            <div class="auth-security-note">
                Your account details are protected.
            </div>

        </div>

    </section>

</div>

</body>
</html>
