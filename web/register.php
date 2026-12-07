
<?php
require 'includes/lib.php';

if (user()) redirect('dashboard.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $type = $_POST['type'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $pw = $_POST['password'] ?? '';

    try {
        if (strlen($pw) < 8) {
            throw new RuntimeException('Password must be at least 8 characters.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Enter a valid e-mail address.');
        }

        $hash = password_hash($pw, PASSWORD_BCRYPT);

        if ($type === 'Freelancer') {

            run(
                "INSERT INTO freelancer
                (first_name,last_name,email,password_hash,phone,country,
                hourly_rate,experience_years,bio,account_status)
                VALUES (?,?,?,?,?,?,?,?,?, 'Pending')",
                [
                    trim($_POST['first_name']),
                    trim($_POST['last_name']),
                    $email,
                    $hash,
                    trim($_POST['phone']) ?: null,
                    trim($_POST['country']),
                    (float)$_POST['hourly_rate'],
                    (int)$_POST['experience_years'],
                    trim($_POST['bio']) ?: null
                ]
            );

        } elseif ($type === 'Client') {

            run(
                "INSERT INTO client
                (organization_name,contact_person,email,password_hash,
                phone,country,industry,account_status)
                VALUES (?,?,?,?,?,?,?, 'Pending')",
                [
                    trim($_POST['organization_name']),
                    trim($_POST['contact_person']),
                    $email,
                    $hash,
                    trim($_POST['phone']) ?: null,
                    trim($_POST['country']),
                    trim($_POST['industry']) ?: null
                ]
            );

        } else {
            throw new RuntimeException('Choose an account type.');
        }

        flash(
            'Account created successfully. An administrator must activate your account. You can now log in.'
        );

        redirect('login.php');

    } catch (RuntimeException $e) {
        flash($e->getMessage(), 'err');

    } catch (PDOException $e) {
        flash(db_error($e), 'err');
    }

    redirect('register.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Create Account | AI Freelance Hub</title>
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
                START YOUR JOURNEY
            </span>

            <h2>
                Great things happen
                <span>when talent connects.</span>
            </h2>

            <p>
                Join our freelancing community and discover
                new opportunities to collaborate, create
                and grow professionally.
            </p>

            <div class="auth-feature-list">

                <div>
                    <span class="feature-check">✓</span>
                    <span>
                        <b>Join Our Community</b>
                        <small>Connect with professionals and businesses.</small>
                    </span>
                </div>

                <div>
                    <span class="feature-check">✓</span>
                    <span>
                        <b>Discover New Projects</b>
                        <small>Find opportunities to showcase your talent.</small>
                    </span>
                </div>

                <div>
                    <span class="feature-check">✓</span>
                    <span>
                        <b>Build Your Future</b>
                        <small>Take your professional journey forward.</small>
                    </span>
                </div>

            </div>
        </div>

        <div class="auth-showcase-footer">
            Your next chapter starts here.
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

                <span class="eyebrow">JOIN OUR PLATFORM</span>

                <h2>Create your account</h2>

                <p>Choose your account type and enter your details.</p>

            </div>

            <div class="auth-register-grid">

                <form class="card" method="post">

                    <?= csrf_field() ?>

                    <input type="hidden" name="type" value="Freelancer">

                    <h3>Freelancer</h3>

                    <p class="muted">
                        Create your professional freelancer account.
                    </p>

                    <div class="row">
                        <div>
                            <label>First name</label>
                            <input name="first_name" required>
                        </div>

                        <div>
                            <label>Last name</label>
                            <input name="last_name" required>
                        </div>
                    </div>

                    <label>Email address</label>
                    <input type="email" name="email" required>

                    <label>Password (minimum 8 characters)</label>
                    <input type="password" name="password" minlength="8" required>

                    <div class="row">
                        <div>
                            <label>Country</label>
                            <input name="country" required>
                        </div>

                        <div>
                            <label>Phone</label>
                            <input name="phone">
                        </div>
                    </div>

                    <div class="row">
                        <div>
                            <label>Hourly rate (USD)</label>
                            <input type="number" step="0.01" min="1"
                                   name="hourly_rate" required>
                        </div>

                        <div>
                            <label>Years of experience</label>
                            <input type="number" min="0" max="50"
                                   name="experience_years" value="0" required>
                        </div>
                    </div>

                    <label>Short bio</label>
                    <textarea name="bio"></textarea>

                    <button type="submit">Register as Freelancer →</button>

                </form>

                <form class="card" method="post">

                    <?= csrf_field() ?>

                    <input type="hidden" name="type" value="Client">

                    <h3>Client / Organisation</h3>

                    <p class="muted">
                        Create an account to find talented freelancers.
                    </p>

                    <label>Organisation name</label>
                    <input name="organization_name" required>

                    <label>Contact person</label>
                    <input name="contact_person" required>

                    <label>Email address</label>
                    <input type="email" name="email" required>

                    <label>Password (minimum 8 characters)</label>
                    <input type="password" name="password" minlength="8" required>

                    <div class="row">
                        <div>
                            <label>Country</label>
                            <input name="country" required>
                        </div>

                        <div>
                            <label>Phone</label>
                            <input name="phone">
                        </div>
                    </div>

                    <label>Industry</label>
                    <input name="industry">

                    <button type="submit">Register as Client →</button>

                </form>

            </div>

            <p class="auth-register-prompt">
                Already have an account?
                <a href="login.php">Sign in</a>
            </p>

            <div class="auth-security-note">
                Your information is handled securely.
            </div>

        </div>

    </section>

</div>

</body>
</html>
