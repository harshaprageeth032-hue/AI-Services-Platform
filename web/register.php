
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

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>

/* REGISTER LAYOUT */

.auth-register-panel {
    width: 100%;
    max-width: 680px;
    margin: auto;
}

.auth-register-panel .auth-heading {
    margin-bottom: 25px;
}

.auth-register-panel .auth-heading h2 {
    font-size: 32px;
    margin: 10px 0;
}

/* ACCOUNT TYPE SELECTOR */

.account-selector {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 25px;
}

.account-tab {
    padding: 17px 15px;
    background: #ffffff;
    border: 1.5px solid #e4e8f1;
    border-radius: 12px;
    cursor: pointer;
    text-align: left;
    transition: .25s;
    color: #293957;
    font-family: inherit;
}

.account-tab:hover {
    border-color: #7772e9;
    background: #f9f9ff;
}

.account-tab.active {
    border-color: #655ce8;
    background: #f1f0ff;
    box-shadow: 0 0 0 3px rgba(101,92,232,.08);
}

.account-tab strong {
    display: block;
    font-size: 15px;
    margin-bottom: 5px;
}

.account-tab small {
    display: block;
    font-size: 12px;
    line-height: 1.5;
    color: #8490a5;
}

.tab-icon {
    display: block;
    font-size: 23px;
    margin-bottom: 8px;
}

/* REGISTER FORM */

.register-card {
    background: #ffffff;
    border: 1px solid #e8ebf2;
    border-radius: 16px;
    padding: 28px;
    box-shadow: 0 10px 35px rgba(30,50,100,.05);
}

.register-card h3 {
    font-size: 20px;
    color: #1e2c48;
    margin-bottom: 7px;
}

.register-card .form-description {
    font-size: 13px;
    color: #8490a5;
    margin-bottom: 25px;
    line-height: 1.6;
}

/* INPUT GRID */

.register-fields {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0 18px;
}

.register-field {
    min-width: 0;
}

.register-field.full {
    grid-column: 1 / -1;
}

.register-card label {
    display: block;
    color: #34425f;
    font-size: 13px;
    font-weight: 700;
    margin-bottom: 8px;
}

.register-card input,
.register-card textarea {
    width: 100%;
    min-height: 48px;
    padding: 12px 14px;
    border: 1px solid #dfe4ee;
    border-radius: 9px;
    background: #fff;
    font-family: inherit;
    font-size: 14px;
    color: #253653;
    outline: none;
    margin-bottom: 19px;
    transition: .2s;
}

.register-card textarea {
    min-height: 95px;
    resize: vertical;
}

.register-card input:focus,
.register-card textarea:focus {
    border-color: #6c62e9;
    box-shadow: 0 0 0 3px rgba(108,98,233,.09);
}

.register-card input::placeholder,
.register-card textarea::placeholder {
    color: #adb6c6;
}

/* SUBMIT BUTTON */

.register-submit {
    width: 100%;
    min-height: 51px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(120deg,#4969e9,#8056e7);
    color: white;
    font-family: inherit;
    font-size: 15px;
    font-weight: 800;
    cursor: pointer;
    transition: .25s;
    margin-top: 5px;
}

.register-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 9px 22px rgba(90,83,220,.22);
}

/* FIELDSET */

.register-fields-group {
    border: 0;
    padding: 0;
    margin: 0;
    min-width: 0;
}

.register-fields-group[hidden] {
    display: none !important;
}

/* FOOTER */

.register-login {
    text-align: center;
    margin-top: 25px;
    color: #8490a5;
    font-size: 14px;
}

.register-login a {
    color: #5368df;
    font-weight: 800;
    text-decoration: none;
}

.register-login a:hover {
    text-decoration: underline;
}

.register-security {
    text-align: center;
    color: #a0a9b9;
    font-size: 12px;
    margin-top: 22px;
}

/* MOBILE */

@media(max-width:650px) {

    .auth-register-panel .auth-heading h2 {
        font-size: 27px;
    }

    .register-card {
        padding: 20px;
    }

    .register-fields {
        grid-template-columns: 1fr;
    }

    .register-field.full {
        grid-column: auto;
    }

    .account-selector {
        gap: 8px;
    }

    .account-tab {
        padding: 13px 10px;
    }

}

</style>

</head>

<body>

<div class="auth-page">

    <!-- LEFT SIDE -->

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


    <!-- RIGHT SIDE -->

    <section class="auth-form-panel">

        <div class="auth-form-wrap auth-register-panel">

            <div class="auth-mobile-brand">

                <span class="auth-brand-mark">✦</span>

                AI Freelance Hub

            </div>

            <?= flash_html() ?>


            <div class="auth-heading">

                <span class="eyebrow">
                    JOIN OUR PLATFORM
                </span>

                <h2>Create your account</h2>

                <p>
                    Choose your account type and enter your details.
                </p>

            </div>


            <!-- ACCOUNT TYPE TABS -->

            <div class="account-selector">

                <button
                    type="button"
                    class="account-tab active"
                    id="freelancerTab"
                    onclick="switchAccount('Freelancer')"
                    aria-pressed="true"
                >

                    <span class="tab-icon">♙</span>

                    <strong>Freelancer</strong>

                    <small>
                        Create your professional freelancer account.
                    </small>

                </button>


                <button
                    type="button"
                    class="account-tab"
                    id="clientTab"
                    onclick="switchAccount('Client')"
                    aria-pressed="false"
                >

                    <span class="tab-icon">▣</span>

                    <strong>Client / Organisation</strong>

                    <small>
                        Find talented freelancers for your projects.
                    </small>

                </button>

            </div>


            <!-- SINGLE REGISTRATION FORM -->

            <form
                method="post"
                class="register-card"
                id="registerForm"
            >

                <?= csrf_field() ?>

                <input
                    type="hidden"
                    name="type"
                    id="accountType"
                    value="Freelancer"
                >


                <!-- FREELANCER FIELDS -->

                <fieldset
                    class="register-fields-group"
                    id="freelancerFields"
                >

                    <h3>Freelancer Registration</h3>

                    <p class="form-description">
                        Tell us about yourself and your professional skills.
                    </p>


                    <div class="register-fields">

                        <div class="register-field">

                            <label for="first_name">First name *</label>

                            <input
                                type="text"
                                id="first_name"
                                name="first_name"
                                placeholder="Enter first name"
                                required
                            >

                        </div>


                        <div class="register-field">

                            <label for="last_name">Last name *</label>

                            <input
                                type="text"
                                id="last_name"
                                name="last_name"
                                placeholder="Enter last name"
                                required
                            >

                        </div>


                        <div class="register-field full">

                            <label for="freelancer_email">
                                Email address *
                            </label>

                            <input
                                type="email"
                                id="freelancer_email"
                                name="email"
                                placeholder="you@example.com"
                                required
                            >

                        </div>


                        <div class="register-field full">

                            <label for="freelancer_password">
                                Password (minimum 8 characters) *
                            </label>

                            <input
                                type="password"
                                id="freelancer_password"
                                name="password"
                                placeholder="Create a password"
                                minlength="8"
                                required
                            >

                        </div>


                        <div class="register-field">

                            <label for="freelancer_country">
                                Country *
                            </label>

                            <input
                                type="text"
                                id="freelancer_country"
                                name="country"
                                placeholder="Your country"
                                required
                            >

                        </div>


                        <div class="register-field">

                            <label for="freelancer_phone">
                                Phone
                            </label>

                            <input
                                type="tel"
                                id="freelancer_phone"
                                name="phone"
                                placeholder="+94 7X XXX XXXX"
                            >

                        </div>


                        <div class="register-field">

                            <label for="hourly_rate">
                                Hourly rate (USD) *
                            </label>

                            <input
                                type="number"
                                step="0.01"
                                min="1"
                                id="hourly_rate"
                                name="hourly_rate"
                                placeholder="e.g. 15"
                                required
                            >

                        </div>


                        <div class="register-field">

                            <label for="experience_years">
                                Years of experience *
                            </label>

                            <input
                                type="number"
                                min="0"
                                max="50"
                                id="experience_years"
                                name="experience_years"
                                value="0"
                                required
                            >

                        </div>


                        <div class="register-field full">

                            <label for="bio">
                                Short bio
                            </label>

                            <textarea
                                id="bio"
                                name="bio"
                                placeholder="Tell us a little about yourself and your skills..."
                            ></textarea>

                        </div>

                    </div>


                    <button
                        type="submit"
                        class="register-submit"
                    >
                        Register as Freelancer →
                    </button>

                </fieldset>


                <!-- CLIENT FIELDS -->

                <fieldset
                    class="register-fields-group"
                    id="clientFields"
                    hidden
                    disabled
                >

                    <h3>Client Registration</h3>

                    <p class="form-description">
                        Create your organisation account and start finding talent.
                    </p>


                    <div class="register-fields">

                        <div class="register-field full">

                            <label for="organization_name">
                                Organisation name *
                            </label>

                            <input
                                type="text"
                                id="organization_name"
                                name="organization_name"
                                placeholder="Enter organisation name"
                                required
                            >

                        </div>


                        <div class="register-field full">

                            <label for="contact_person">
                                Contact person *
                            </label>

                            <input
                                type="text"
                                id="contact_person"
                                name="contact_person"
                                placeholder="Enter contact person's name"
                                required
                            >

                        </div>


                        <div class="register-field full">

                            <label for="client_email">
                                Email address *
                            </label>

                            <input
                                type="email"
                                id="client_email"
                                name="email"
                                placeholder="company@example.com"
                                required
                            >

                        </div>


                        <div class="register-field full">

                            <label for="client_password">
                                Password (minimum 8 characters) *
                            </label>

                            <input
                                type="password"
                                id="client_password"
                                name="password"
                                placeholder="Create a password"
                                minlength="8"
                                required
                            >

                        </div>


                        <div class="register-field">

                            <label for="client_country">
                                Country *
                            </label>

                            <input
                                type="text"
                                id="client_country"
                                name="country"
                                placeholder="Your country"
                                required
                            >

                        </div>


                        <div class="register-field">

                            <label for="client_phone">
                                Phone
                            </label>

                            <input
                                type="tel"
                                id="client_phone"
                                name="phone"
                                placeholder="+94 7X XXX XXXX"
                            >

                        </div>


                        <div class="register-field full">

                            <label for="industry">
                                Industry
                            </label>

                            <input
                                type="text"
                                id="industry"
                                name="industry"
                                placeholder="e.g. Technology, Education, Retail"
                            >

                        </div>

                    </div>


                    <button
                        type="submit"
                        class="register-submit"
                    >
                        Register as Client →
                    </button>

                </fieldset>

            </form>


            <!-- LOGIN LINK -->

            <p class="register-login">
                Already have an account?
                <a href="login.php">Sign in</a>
            </p>


            <div class="register-security">
                Your information is handled securely.
            </div>

        </div>

    </section>

</div>


<!-- ACCOUNT SWITCHING SCRIPT -->

<script>

function switchAccount(type) {

    const freelancerTab = document.getElementById('freelancerTab');
    const clientTab = document.getElementById('clientTab');

    const freelancerFields = document.getElementById('freelancerFields');
    const clientFields = document.getElementById('clientFields');

    const accountType = document.getElementById('accountType');


    if (type === 'Freelancer') {

        freelancerTab.classList.add('active');
        clientTab.classList.remove('active');

        freelancerTab.setAttribute('aria-pressed', 'true');
        clientTab.setAttribute('aria-pressed', 'false');

        freelancerFields.hidden = false;
        freelancerFields.disabled = false;

        clientFields.hidden = true;
        clientFields.disabled = true;

        accountType.value = 'Freelancer';

    } else {

        clientTab.classList.add('active');
        freelancerTab.classList.remove('active');

        clientTab.setAttribute('aria-pressed', 'true');
        freelancerTab.setAttribute('aria-pressed', 'false');

        clientFields.hidden = false;
        clientFields.disabled = false;

        freelancerFields.hidden = true;
        freelancerFields.disabled = true;

        accountType.value = 'Client';

    }

}

</script>

</body>
</html>
