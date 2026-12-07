<?php
require 'includes/lib.php';

$u   = require_role();
$pid = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

/* ======================================================================
   LOAD DATA + ACCESS CHECKS
   ====================================================================== */

$p = q1(
    "SELECT p.*, c.organization_name, c.avg_rating AS client_rating, sc.category_name
     FROM project p
     JOIN client c ON c.client_id = p.client_id
     JOIN skill_category sc ON sc.category_id = p.category_id
     WHERE p.project_id = ?",
    [$pid]
);

if (!$p) {
    http_response_code(404);
    exit('Project not found.');
}

$isOwner = $u['role'] === 'Client' && (int)$p['client_id'] === $u['id'];

if ($u['role'] === 'Client' && !$isOwner) {
    http_response_code(403);
    exit('This project belongs to another client.');
}

$asg = q1(
    "SELECT d.*, pr.proposal_id, pr.cover_letter
     FROM vw_assignment_detail d
     JOIN assignment a ON a.assignment_id = d.assignment_id
     JOIN proposal pr ON pr.proposal_id = a.proposal_id
     WHERE d.project_id = ?",
    [$pid]
);

$isWorker = $asg
    && $u['role'] === 'Freelancer'
    && (int)$asg['freelancer_id'] === $u['id'];

$myProposal = $u['role'] === 'Freelancer'
    ? q1("SELECT * FROM proposal WHERE project_id = ? AND freelancer_id = ?", [$pid, $u['id']])
    : null;

if ($u['role'] === 'Freelancer' && $p['status'] !== 'Open' && !$myProposal) {
    http_response_code(403);
    exit('This project is no longer open.');
}

/* ======================================================================
   HANDLE FORM SUBMISSIONS (POST)
   ====================================================================== */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $a = $_POST['action'] ?? '';

    try {
        // Freelancer submits a proposal
        if ($a === 'proposal' && $u['role'] === 'Freelancer') {
            $s = db()->prepare("CALL sp_submit_proposal(?,?,?,?,?,@prop)");
            $s->execute([
                $pid,
                $u['id'],
                (float)$_POST['amount'],
                (int)$_POST['days'],
                trim($_POST['cover_letter']),
            ]);
            $s->closeCursor();
            flash('Proposal submitted.');

        // Freelancer withdraws own proposal
        } elseif ($a === 'withdraw' && $myProposal) {
            run(
                "UPDATE proposal SET status='Withdrawn'
                 WHERE proposal_id=? AND freelancer_id=? AND status='Pending'",
                [$myProposal['proposal_id'], $u['id']]
            );
            flash('Proposal withdrawn.');

        // Client adds / updates a skill requirement
        } elseif ($isOwner && $a === 'add_req') {
            run(
                "INSERT INTO project_requirement (project_id, skill_id, min_proficiency, is_mandatory, notes)
                 VALUES (?,?,?,?,?)
                 ON DUPLICATE KEY UPDATE
                    min_proficiency = VALUES(min_proficiency),
                    is_mandatory    = VALUES(is_mandatory)",
                [
                    $pid,
                    (int)$_POST['skill_id'],
                    (int)$_POST['min_level'],
                    isset($_POST['mandatory']) ? 1 : 0,
                    trim($_POST['notes'] ?? '') ?: null,
                ]
            );
            flash('Requirement saved.');

        // Client selects a freelancer
        } elseif ($isOwner && $a === 'accept') {
            $s = db()->prepare("CALL sp_assign_freelancer(?, CURDATE(), @aid)");
            $s->execute([(int)$_POST['proposal_id']]);
            $s->closeCursor();
            flash('Freelancer selected. The project is now In Progress and other proposals were rejected.');

        // Client cancels an open project
        } elseif ($isOwner && $a === 'cancel' && $p['status'] === 'Open') {
            run("UPDATE proposal SET status='Rejected' WHERE project_id=? AND status='Pending'", [$pid]);
            run("UPDATE project SET status='Cancelled' WHERE project_id=?", [$pid]);
            flash('Project cancelled.');

        // Client records a payment
        } elseif ($isOwner && $asg && $a === 'pay') {
            $s = db()->prepare("CALL sp_record_payment(?,?,?,'Completed',@ref)");
            $s->execute([
                $asg['assignment_id'],
                (float)$_POST['amount'],
                $_POST['method'],
            ]);
            $s->closeCursor();
            flash('Payment recorded. Reference ' . db()->query("SELECT @ref r")->fetch()['r']);

        // Client marks the assignment completed
        } elseif ($isOwner && $asg && $a === 'complete' && $asg['assignment_status'] === 'Active') {
            run("UPDATE assignment SET status='Completed' WHERE assignment_id=?", [$asg['assignment_id']]);
            flash('Project marked as Completed.');

        // Client terminates the assignment
        } elseif ($isOwner && $asg && $a === 'terminate' && $asg['assignment_status'] === 'Active') {
            run("UPDATE assignment SET status='Terminated' WHERE assignment_id=?", [$asg['assignment_id']]);
            flash('Assignment terminated and project cancelled.');

        // Freelancer updates progress
        } elseif ($isWorker && $a === 'progress' && $asg['assignment_status'] === 'Active') {
            run(
                "UPDATE assignment SET progress_pct=? WHERE assignment_id=?",
                [max(0, min(99, (int)$_POST['progress'])), $asg['assignment_id']]
            );
            flash('Progress updated.');

        // Either party leaves a review
        } elseif ($asg && $a === 'review' && ($isOwner || $isWorker)) {
            run(
                "INSERT INTO review (assignment_id, reviewer_type, rating, comment) VALUES (?,?,?,?)",
                [
                    $asg['assignment_id'],
                    $isOwner ? 'Client' : 'Freelancer',
                    (int)$_POST['rating'],
                    trim($_POST['comment']) ?: null,
                ]
            );
            flash('Review saved. Thank you.');

        // Either party raises a dispute
        } elseif ($asg && $a === 'dispute' && ($isOwner || $isWorker)) {
            run(
                "INSERT INTO dispute (assignment_id, raised_by, subject, description) VALUES (?,?,?,?)",
                [
                    $asg['assignment_id'],
                    $isOwner ? 'Client' : 'Freelancer',
                    trim($_POST['subject']),
                    trim($_POST['description']),
                ]
            );
            flash('Dispute submitted to the administrators.');
        }
    } catch (PDOException $e) {
        flash(db_error($e), 'err');
    }

    redirect('project.php?id=' . $pid);
}

/* ======================================================================
   PAGE OUTPUT
   ====================================================================== */

page_header($p['title']);
$levels = [1 => 'Beginner', 2 => 'Intermediate', 3 => 'Advanced', 4 => 'Expert'];
?>

<!-- ---------- Project details + required skills ---------- -->
<div class="two">

    <div class="card">
        <dl>
            <dt>Status</dt>
            <dd><?= badge($p['status']) ?></dd>

            <dt>Client</dt>
            <dd><?= h($p['organization_name']) ?> <?= stars($p['client_rating']) ?></dd>

            <dt>AI area</dt>
            <dd><?= h($p['category_name']) ?></dd>

            <dt>Budget</dt>
            <dd><?= money($p['budget']) ?></dd>

            <dt>Posted</dt>
            <dd><?= h($p['posted_date']) ?></dd>

            <dt>Deadline</dt>
            <dd><?= h($p['deadline']) ?></dd>
        </dl>

        <p style="margin-top:14px"><?= nl2br(h($p['description'])) ?></p>

        <?php if ($isOwner && $p['status'] === 'Open'): ?>
            <form method="post" onsubmit="return confirm('Cancel this project?')">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="cancel">
                <button class="danger">Cancel project</button>
            </form>
        <?php endif; ?>
    </div>

    <div>
        <h3>Required skills</h3>

        <?php
        $isFreelancer = $u['role'] === 'Freelancer';

        $reqs = q(
            "SELECT s.skill_name, r.min_proficiency, r.is_mandatory"
            . ($isFreelancer
                ? ", (SELECT proficiency_level FROM freelancer_skill
                      WHERE freelancer_id=? AND skill_id=r.skill_id) AS mine"
                : ", NULL AS mine")
            . " FROM project_requirement r
                JOIN ai_skill s ON s.skill_id = r.skill_id
                WHERE r.project_id = ?
                ORDER BY r.is_mandatory DESC, s.skill_name",
            $isFreelancer ? [$u['id'], $pid] : [$pid]
        );

        table(
            [
                'skill_name'      => 'Skill',
                'min_proficiency' => 'Minimum level',
                'is_mandatory'    => 'Type',
            ] + ($isFreelancer ? ['mine' => 'Your level'] : []),
            $reqs,
            [
                'min_proficiency' => fn($v) => h($levels[$v]),
                'is_mandatory'    => fn($v) => $v ? 'Must have' : 'Nice to have',
                'mine'            => fn($v, $r) => $v === null
                    ? '<span class="muted">none</span>'
                    : h($levels[$v]) . ($v >= $r['min_proficiency'] ? ' &#10003;' : ' &#10007;'),
            ]
        );
        ?>

        <?php if ($isOwner && in_array($p['status'], ['Open'])): ?>
            <form class="card" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="add_req">
                <h3>Add a requirement</h3>

                <div class="row">
                    <div>
                        <label>Skill</label>
                        <select name="skill_id">
                            <?php foreach (q("SELECT skill_id, skill_name FROM ai_skill ORDER BY skill_name") as $s): ?>
                                <option value="<?= $s['skill_id'] ?>"><?= h($s['skill_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label>Min level</label>
                        <select name="min_level">
                            <?php foreach ($levels as $k => $v): ?>
                                <option value="<?= $k ?>"><?= h($v) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <label>
                    <input type="checkbox" name="mandatory" value="1" checked style="width:auto"> Mandatory
                </label>
                <button class="sec">Add</button>
            </form>
        <?php endif; ?>
    </div>

</div>

<?php
/* ----------------------------------------------------------------------
   FREELANCER VIEW: submit a proposal / see own proposal
   ---------------------------------------------------------------------- */
if ($u['role'] === 'Freelancer' && !$asg) {

    if ($myProposal) {
        echo '<h2>Your proposal</h2>';
        echo '<div class="card">';
        echo '<p>' . badge($myProposal['status'])
            . ' &nbsp; <b>' . money($myProposal['proposed_amount']) . '</b> in '
            . (int)$myProposal['estimated_days'] . ' days</p>';
        echo '<p>' . nl2br(h($myProposal['cover_letter'])) . '</p>';

        if ($myProposal['status'] === 'Pending') {
            echo '<form method="post">' . csrf_field()
                . '<input type="hidden" name="action" value="withdraw">'
                . '<button class="danger">Withdraw proposal</button></form>';
        }
        echo '</div>';

    } elseif ($p['status'] === 'Open') {
        ?>
        <h2>Submit a proposal</h2>
        <form class="card" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="proposal">

            <div class="row">
                <div>
                    <label>Your price (USD)</label>
                    <input type="number" step="0.01" min="1" name="amount" required>
                </div>
                <div>
                    <label>Estimated days</label>
                    <input type="number" min="1" name="days" required>
                </div>
            </div>

            <label>Cover letter</label>
            <textarea name="cover_letter" required></textarea>

            <button>Send proposal</button>
        </form>
        <?php
    }
}

/* ----------------------------------------------------------------------
   CLIENT / ADMIN / MANAGER VIEW: list of proposals
   ---------------------------------------------------------------------- */
if ($isOwner || in_array($u['role'], ['Admin', 'Manager'])) {
    echo '<h2>Proposals</h2>';

    $props = q(
        "SELECT pr.proposal_id, pr.status, pr.proposed_amount, pr.estimated_days,
                pr.cover_letter, pr.submitted_date, f.freelancer_id,
                CONCAT(f.first_name,' ',f.last_name) AS name,
                f.avg_rating, f.hourly_rate,
                fn_skill_match_score(f.freelancer_id, pr.project_id) AS match_pct
         FROM proposal pr
         JOIN freelancer f ON f.freelancer_id = pr.freelancer_id
         WHERE pr.project_id = ?
         ORDER BY pr.status='Accepted' DESC, match_pct DESC, pr.proposed_amount",
        [$pid]
    );

    table(
        [
            'name'            => 'Freelancer',
            'avg_rating'      => 'Rating',
            'match_pct'       => 'Skill match',
            'proposed_amount' => 'Quote',
            'estimated_days'  => 'Days',
            'cover_letter'    => 'Cover letter',
            'status'          => 'Status',
            'proposal_id'     => '',
        ],
        $props,
        [
            'avg_rating'      => fn($v) => stars($v),
            'match_pct'       => fn($v) => (int)$v . '%',
            'proposed_amount' => fn($v) => money($v),
            'status'          => fn($v) => badge($v),
            'proposal_id'     => fn($v, $r) => ($isOwner && $p['status'] === 'Open' && $r['status'] === 'Pending')
                ? '<form method="post" onsubmit="return confirm(\'Select this freelancer?\')">'
                    . csrf_field()
                    . '<input type="hidden" name="action" value="accept">'
                    . '<input type="hidden" name="proposal_id" value="' . $v . '">'
                    . '<button class="sm">Select</button></form>'
                : '',
        ]
    );
}

/* ----------------------------------------------------------------------
   ASSIGNMENT SECTION
   ---------------------------------------------------------------------- */
if ($asg && ($isOwner || $isWorker || in_array($u['role'], ['Admin', 'Manager']))) {
    ?>
    <h2>Assignment</h2>
    <div class="two">

        <div class="card">
            <dl>
                <dt>Freelancer</dt>
                <dd><?= h($asg['freelancer_name']) ?></dd>

                <dt>Status</dt>
                <dd><?= badge($asg['assignment_status']) ?></dd>

                <dt>Start / end</dt>
                <dd><?= h($asg['start_date']) ?> &rarr; <?= h($asg['end_date'] ?? 'ongoing') ?></dd>

                <dt>Agreed amount</dt>
                <dd><?= money($asg['agreed_amount']) ?></dd>

                <dt>Paid</dt>
                <dd><?= money($asg['amount_paid']) ?></dd>

                <dt>Outstanding</dt>
                <dd><?= money($asg['outstanding_amount']) ?></dd>

                <dt>Progress</dt>
                <dd>
                    <div class="bar"><i style="width:<?= (int)$asg['progress_pct'] ?>%"></i></div>
                    <?= (int)$asg['progress_pct'] ?>%
                </dd>
            </dl>

            <?php if ($isWorker && $asg['assignment_status'] === 'Active'): ?>
                <form method="post" class="inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="progress">
                    <div>
                        <label>Update progress (%)</label>
                        <input type="number" name="progress" min="0" max="99" value="<?= (int)$asg['progress_pct'] ?>">
                    </div>
                    <button>Save</button>
                </form>
            <?php endif; ?>

            <?php if ($isOwner && $asg['assignment_status'] === 'Active'): ?>
                <div style="display:flex;gap:8px">
                    <form method="post" onsubmit="return confirm('Mark as completed?')">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="complete">
                        <button>Approve &amp; complete</button>
                    </form>

                    <form method="post" onsubmit="return confirm('Terminate and cancel the project?')">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="terminate">
                        <button class="danger">Terminate</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>

        <div>
            <h3>Payments</h3>

            <?php
            table(
                [
                    'payment_date'    => 'Date',
                    'amount'          => 'Amount',
                    'platform_fee'    => 'Platform fee',
                    'method'          => 'Method',
                    'status'          => 'Status',
                    'transaction_ref' => 'Reference',
                ],
                q("SELECT * FROM payment WHERE assignment_id=? ORDER BY payment_date", [$asg['assignment_id']]),
                [
                    'amount'       => fn($v) => money($v),
                    'platform_fee' => fn($v) => money($v),
                    'status'       => fn($v) => badge($v),
                ]
            );
            ?>

            <?php if ($isOwner && $asg['assignment_status'] === 'Active' && $asg['outstanding_amount'] > 0): ?>
                <form class="card" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="pay">
                    <h3>Make a payment</h3>

                    <div class="row">
                        <div>
                            <label>Amount (max <?= money($asg['outstanding_amount']) ?>)</label>
                            <input type="number" name="amount" step="0.01" min="1"
                                   max="<?= h($asg['outstanding_amount']) ?>" required>
                        </div>
                        <div>
                            <label>Method</label>
                            <select name="method">
                                <option>Card</option>
                                <option>Bank Transfer</option>
                                <option>PayPal</option>
                                <option>Wallet</option>
                            </select>
                        </div>
                    </div>

                    <button>Pay</button>
                </form>
            <?php endif; ?>
        </div>

    </div>

    <?php
    /* ---------- Reviews ---------- */
    $reviews = q(
        "SELECT reviewer_type, rating, comment, review_date FROM review WHERE assignment_id=?",
        [$asg['assignment_id']]
    );

    if ($reviews || $asg['assignment_status'] === 'Completed') {
        echo '<h2>Reviews</h2>';

        table(
            [
                'reviewer_type' => 'Written by',
                'rating'        => 'Rating',
                'comment'       => 'Comment',
                'review_date'   => 'Date',
            ],
            $reviews,
            [
                'rating' => fn($v) => str_repeat('&#9733;', (int)$v) . str_repeat('&#9734;', 5 - (int)$v),
            ]
        );

        $given = array_column($reviews, 'reviewer_type');
        $me    = $isOwner ? 'Client' : ($isWorker ? 'Freelancer' : null);

        if ($me && $asg['assignment_status'] === 'Completed' && !in_array($me, $given)) {
            ?>
            <form class="card" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="review">
                <h3>Review the <?= $isOwner ? 'freelancer' : 'client' ?></h3>

                <label>Rating</label>
                <select name="rating">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <option><?= $i ?></option>
                    <?php endfor; ?>
                </select>

                <label>Comment</label>
                <textarea name="comment" maxlength="500"></textarea>

                <button>Submit review</button>
            </form>
            <?php
        }
    }

    /* ---------- Disputes ---------- */
    $disp = q(
        "SELECT d.raised_by, d.subject, d.status, d.raised_date, d.resolution_notes
         FROM dispute d
         WHERE d.assignment_id=?
         ORDER BY d.raised_date",
        [$asg['assignment_id']]
    );

    if ($disp) {
        echo '<h2>Disputes</h2>';

        table(
            [
                'raised_by'        => 'Raised by',
                'subject'          => 'Subject',
                'status'           => 'Status',
                'raised_date'      => 'Date',
                'resolution_notes' => 'Resolution',
            ],
            $disp,
            ['status' => fn($v) => badge($v)]
        );
    }

    if ($isOwner || $isWorker) {
        ?>
        <details class="card">
            <summary><b>Raise a dispute</b></summary>
            <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="dispute">

                <label>Subject</label>
                <input name="subject" maxlength="120" required>

                <label>Details</label>
                <textarea name="description" required></textarea>

                <button class="danger">Submit dispute</button>
            </form>
        </details>
        <?php
    }
}

page_footer();
