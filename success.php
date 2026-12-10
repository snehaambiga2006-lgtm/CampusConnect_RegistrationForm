<?php
require_once __DIR__ . '/includes/data.php';

// Guard: only accessible after a valid registration POST stored in session
if (
    empty($_SESSION['registration'])
    || !is_array($_SESSION['registration'])
    || empty($_SESSION['registration']['registration_id'])
) {
    header('Location: register.php');
    exit;
}

$reg = $_SESSION['registration'];

$pageTitle       = "You're Registered! – CampusConnect";
$pageDescription = 'Your CampusConnect event registration confirmation summary.';
$activePage      = 'success';

require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container success-wrap">
        <div class="success-header fade-up">
            <div class="success-icon-ring" aria-hidden="true">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            </div>
            <h1 class="page-title">You're <span class="text-gradient">Registered!</span></h1>
            <p class="page-subtitle" style="margin-inline: auto;">
                Your campus event registration has been successfully submitted.
            </p>
        </div>

        <article class="confirmation-card fade-up delay-1" aria-label="Registration Confirmation">
            <div class="confirmation-top">
                <div>
                    <p class="reg-id-label">Registration ID</p>
                    <p class="reg-id-value"><?= e((string) $reg['registration_id']) ?></p>
                </div>
                <span class="status-pill">Confirmed</span>
            </div>

            <div class="details-grid">
                <div class="detail-item">
                    <span class="detail-label">Participant Name</span>
                    <span class="detail-value"><?= e((string) $reg['full_name']) ?></span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Email Address</span>
                    <span class="detail-value"><?= e((string) $reg['email']) ?></span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Phone Number</span>
                    <span class="detail-value"><?= e((string) $reg['phone']) ?></span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">USN / Student ID</span>
                    <span class="detail-value"><?= e((string) $reg['usn']) ?></span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Department</span>
                    <span class="detail-value"><?= e((string) $reg['department']) ?></span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Event</span>
                    <span class="detail-value"><?= e((string) $reg['event_name']) ?> (<?= e((string) $reg['category']) ?>)</span>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Participation</span>
                    <span class="detail-value"><?= e((string) $reg['participation']) ?></span>
                </div>

                <?php if (($reg['participation'] ?? '') === 'Team'): ?>
                    <div class="detail-item">
                        <span class="detail-label">Team Name</span>
                        <span class="detail-value">
                            <?= e((string) ($reg['team_name'] ?? '')) ?>
                            (<?= e((string) ($reg['team_size'] ?? '')) ?> members)
                        </span>
                    </div>
                <?php endif; ?>
            </div>
        </article>

        <p class="session-notice fade-up delay-2">
            Note: Your registration summary is displayed for this browser session only and is not stored in a permanent database. Use the print button below to save a copy for your records.
        </p>

        <div class="success-actions fade-up delay-3 print-hide">
            <button type="button" class="btn btn-primary" id="print-registration-btn">
                Print Registration
            </button>
            <a href="index.php" class="btn btn-secondary">Back to Home</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
