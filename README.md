# AI Freelance Hub

A freelancing platform for AI projects and services, built for **PUSL2019 Information Management & Retrieval (Coursework C1)**.

Clients post AI projects, freelancers bid on them, and the client picks one freelancer. Payments, reviews and disputes follow. The main business rules are enforced inside the MySQL database (triggers, functions and stored procedures), and a thin PHP layer serves four user roles.

## Features

| Role | What they can do |
| --- | --- |
| **Freelancer** | Browse open projects ranked by skill match, submit and withdraw proposals, update progress, see payments after platform fees, manage skills and services, review clients, raise disputes |
| **Client** | Post projects with skill requirements, search freelancers by skill, accept a proposal, record payments, complete or terminate work, review freelancers, raise disputes |
| **Admin** | Approve, activate or suspend accounts, manage the catalogue of AI areas, skills and services, resolve disputes, view reports |
| **Manager** | Read-only reports, analytics and platform monitor |

## Tech stack

- **Database:** MySQL 8.0+ (InnoDB, utf8mb4). MariaDB 10.5+ should also work.
- **Backend:** PHP 8.1+ with PDO (no framework, no Composer dependencies)
- **Frontend:** server-rendered HTML with one CSS file (`web/assets/style.css`)

## Project structure

```
project/
├── database/
│   ├── freelancing_platform.sql   # whole database in one script
│   ├── test_queries.sql           # demo queries and trigger checks
│   └── parts/                     # the same work split by section
│       ├── 01_schema.sql          # 16 tables, constraints, indexes
│       ├── 02_functions.sql       # 4 functions
│       ├── 03_triggers.sql        # 12 triggers
│       ├── 04_procedures.sql      # 7 stored procedures
│       ├── 05_views.sql           # 7 views
│       ├── 06_seed.sql            # sample data
│       ├── 07_tests.sql           # demonstration calls
│       └── 08_app_user.sql        # least-privilege web user
└── web/
    ├── includes/
    │   ├── config.php             # database settings (environment variables)
    │   └── lib.php                # PDO, sessions, CSRF, auth, layout helpers
    ├── assets/style.css
    └── *.php                      # one file per page
```

## Getting started

### 1. Create the database

Run the single script (it drops and recreates `ai_freelance_platform`, loads the sample data and creates the `freelance_app` user):

```bash
mysql -u root -p < database/freelancing_platform.sql
```

Or run the files in `database/parts/` in numeric order, `01` to `08`.

### 2. Configure the connection

`web/includes/config.php` reads these environment variables and falls back to local defaults:

| Variable | Default |
| --- | --- |
| `DB_HOST` | `127.0.0.1` |
| `DB_PORT` | `3306` |
| `DB_NAME` | `ai_freelance_platform` |
| `DB_USER` | `freelance_app` |
| `DB_PASS` | the demo password set in `08_app_user.sql` |

Change the password in `08_app_user.sql` and set `DB_PASS` before using this outside a coursework demo.

### 3. Run the web application

**Option A: XAMPP or WAMP (Apache + MySQL)**

1. Install XAMPP with PHP 8.1 or newer, and start **Apache** and **MySQL** from the control panel.
2. Copy the whole `project` folder into the web root, for example `C:\xampp\htdocs\project`, so that the path is `C:\xampp\htdocs\project\web\index.php`.
3. Create the database (step 1). Either use the command line:

   ```bash
   C:\xampp\mysql\bin\mysql -u root -p < C:\xampp\htdocs\project\database\freelancing_platform.sql
   ```

   (press Enter at the password prompt if root has no password), or open phpMyAdmin, choose **Import**, and select `database/freelancing_platform.sql`. If the import fails because of the upload size limit, use the command line.
4. Open <http://localhost/project/web/index.php>.

If the page shows a database error, check that MySQL is running, that the script ran without errors, and that the `freelance_app` user exists (see step 2).

**Option B: PHP built-in server**

```bash
php -S localhost:8000 -t web
```

Open <http://localhost:8000>.

## Demo accounts

All sample accounts use the password `Password@123`. Choose the matching role on the login page.

| Role | E-mail |
| --- | --- |
| Freelancer | `kasun.perera@mail.example` |
| Client | `hello@lankaretail.example` |
| Admin | `ishara.g@aifreelance.example` |
| Manager | `dilini.r@aifreelance.example` |

The sample data contains 12 freelancers, 10 clients, 10 staff accounts, 18 projects, 34 proposals, 12 assignments, 22 payments, 14 reviews and 10 disputes.

## Database design

**Tables (16):** `skill_category`, `ai_skill`, `ai_service`, `freelancer`, `client`, `admin_user`, `freelancer_skill`, `freelancer_service`, `project`, `project_requirement`, `proposal`, `assignment`, `payment`, `review`, `dispute`, `project_status_log`.

**Functions**

- `fn_platform_fee(amount)`: 10% up to 1,000, 8% up to 5,000, 5% above
- `fn_freelancer_rating(id)`: average client rating
- `fn_outstanding_amount(id)`: agreed amount minus completed payments
- `fn_skill_match_score(freelancer, project)`: percentage of mandatory requirements met

**Stored procedures:** `sp_register_project`, `sp_submit_proposal`, `sp_assign_freelancer`, `sp_record_payment`, `sp_find_freelancers_for_project`, `sp_revenue_report`, `sp_freelancer_report`.

**Views:** `vw_assignment_detail`, `vw_freelancer_project_summary`, `vw_client_project_summary`, `vw_project_payment_summary`, `vw_ai_service_report`, `vw_open_project_proposals`, `vw_monthly_revenue`.

**Business rules enforced by triggers**

- Only Active freelancers can bid, and only on Open projects.
- Assigning a freelancer moves the project to In Progress, accepts that proposal and rejects the others.
- Completing an assignment sets progress to 100% and completes the project. Terminating it cancels the project.
- A payment cannot exceed the agreed amount. The platform fee is added automatically, and paid and outstanding amounts stay in sync.
- Only Completed assignments can be reviewed, and average ratings update automatically.
- Every project status change is written to `project_status_log`.

## Testing

Load the sample data, then run:

```bash
mysql -u root -p < database/test_queries.sql
```

It exercises the functions, views and procedures and runs the full workflow: register a project, submit proposals, assign, and pay. The last statements are commented-out inserts that are expected to fail with trigger messages. Uncomment them one at a time to see the rules working.

## Security

- Prepared statements for every query (PDO with emulation off)
- Output escaping with `htmlspecialchars`
- CSRF token on every POST form
- bcrypt password hashes, and session ID regeneration on login
- Role checks on every protected page
- A web database user with data-and-execute privileges only (no DDL)

### Known issues

- In `web/project.php`, the `accept` action does not check that the submitted `proposal_id` belongs to the current project. Look the proposal up with both `proposal_id` and `project_id` before calling `sp_assign_freelancer`.
- The default database password is in the repository. Use environment variables in any real deployment.
- Logout uses a GET request, and login has no rate limiting.

## Licence and context

This is a university coursework project, provided for learning purposes.

---
**Report Link:** [AI Freelance Hub Report](https://drive.google.com/file/d/1JB1O3afBN9C4eSxQXtNbjLuwgJtP2KNx/view?usp=sharing)  
**Added by:** Shiran Wickramasinghe (27109114)
