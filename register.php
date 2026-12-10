<?php
require_once __DIR__ . '/includes/data.php';

$pageTitle       = 'Event Registration – CampusConnect';
$pageDescription = 'Register for CampusConnect events in a quick four-step form.';
$activePage      = 'register';

$events      = get_events();
$departments = get_departments();
$genders     = get_genders();
$csrfToken   = get_csrf_token();

// Build compact event metadata map for client-side syncing
$eventsMap = [];
foreach ($events as $ev) {
    $eventsMap[$ev['slug']] = [
        'name'          => $ev['name'],
        'category'      => $ev['category'],
        'participation' => $ev['participation'],
    ];
}

// Pre-fill sticky state
$values = [
    'full_name'     => '',
    'email'         => '',
    'phone'         => '',
    'gender'        => '',
    'usn'           => '',
    'college'       => '',
    'department'    => '',
    'semester'      => '',
    'event'         => '',
    'category'      => '',
    'participation' => '',
    'team_name'     => '',
    'team_size'     => '',
    'terms'         => '',
];
$errors = [];

// Preselect event from query string after strict whitelist check
if ($_SERVER['REQUEST_METHOD'] !== 'POST' && isset($_GET['event'])) {
    $requestedSlug = trim((string) $_GET['event']);
    $preselected   = get_event_by_slug($requestedSlug);
    if ($preselected !== null) {
        $values['event']    = (string) $preselected['slug'];
        $values['category'] = (string) $preselected['category'];
        $allowed            = get_allowed_participations((string) $preselected['participation']);
        if (count($allowed) === 1) {
            $values['participation'] = $allowed[0];
        }
    }
}

// Authoritative server-side POST processing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = isset($_POST['csrf_token']) ? (string) $_POST['csrf_token'] : '';
    if (!hash_equals($csrfToken, $submittedToken)) {
        $errors['csrf'] = 'Your form session expired or is invalid. Please review and submit again.';
    }

    // Honeypot bot check
    $honeypot = isset($_POST['website']) ? trim((string) $_POST['website']) : '';
    if ($honeypot !== '') {
        $errors['form'] = 'Unable to process submission.';
    }

    // Trim all submitted fields
    foreach ($values as $key => $_) {
        if ($key === 'category') {
            continue;
        }
        $values[$key] = isset($_POST[$key]) ? trim((string) $_POST[$key]) : '';
    }

    // 1. Personal Details validation
    $nameLen = cc_strlen($values['full_name']);
    if ($values['full_name'] === '') {
        $errors['full_name'] = 'Full name is required.';
    } elseif ($nameLen < 2 || $nameLen > 80) {
        $errors['full_name'] = 'Full name must be between 2 and 80 characters.';
    }

    if ($values['email'] === '') {
        $errors['email'] = 'Email address is required.';
    } elseif (cc_strlen($values['email']) > 120 || filter_var($values['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Enter a valid email address.';
    }

    if ($values['phone'] === '') {
        $errors['phone'] = 'Phone number is required.';
    } elseif (!preg_match('/^(?:\+91[\s-]?)?\d{10}$/', $values['phone'])) {
        $errors['phone'] = 'Enter a 10-digit phone number (optional +91 prefix).';
    }

    if ($values['gender'] === '' || !in_array($values['gender'], $genders, true)) {
        $errors['gender'] = 'Please select a valid gender option.';
    }

    // 2. Academic Details validation
    if ($values['usn'] === '') {
        $errors['usn'] = 'USN / Student ID is required.';
    } elseif (!preg_match('/^[A-Za-z0-9]{6,20}$/', $values['usn'])) {
        $errors['usn'] = 'Use 6 to 20 alphanumeric characters (e.g., 1MS23CS045).';
    } else {
        $values['usn'] = strtoupper($values['usn']);
    }

    $collegeLen = cc_strlen($values['college']);
    if ($values['college'] === '') {
        $errors['college'] = 'College name is required.';
    } elseif ($collegeLen < 2 || $collegeLen > 120) {
        $errors['college'] = 'College name must be between 2 and 120 characters.';
    }

    if ($values['department'] === '' || !in_array($values['department'], $departments, true)) {
        $errors['department'] = 'Please select a valid department.';
    }

    $semFiltered = filter_var($values['semester'], FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 8],
    ]);
    if ($values['semester'] === '' || $semFiltered === false) {
        $errors['semester'] = 'Select a valid semester between 1 and 8.';
    }

    // 3. Event Details validation (whitelist & server-derived category)
    $selectedEvent = get_event_by_slug($values['event']);
    if ($selectedEvent === null) {
        $errors['event']    = 'Please choose a valid campus event.';
        $values['category'] = '';
    } else {
        $values['category'] = (string) $selectedEvent['category'];
        $allowedModes       = get_allowed_participations((string) $selectedEvent['participation']);

        if ($values['participation'] === '' || !in_array($values['participation'], ['Individual', 'Team'], true)) {
            $errors['participation'] = 'Please select a participation type.';
        } elseif (!in_array($values['participation'], $allowedModes, true)) {
            $errors['participation'] = $selectedEvent['name'] . ' only allows ' . $allowedModes[0] . ' participation.';
        }
    }

    // Team rules (only enforced for Team participation)
    if ($values['participation'] === 'Team') {
        $teamLen = cc_strlen($values['team_name']);
        if ($values['team_name'] === '') {
            $errors['team_name'] = 'Team name is required for team registrations.';
        } elseif ($teamLen < 2 || $teamLen > 60) {
            $errors['team_name'] = 'Team name must be between 2 and 60 characters.';
        }

        $sizeFiltered = filter_var($values['team_size'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 2, 'max_range' => 6],
        ]);
        if ($values['team_size'] === '' || $sizeFiltered === false) {
            $errors['team_size'] = 'Team size must be a whole number from 2 to 6.';
        }
    } else {
        $values['team_name'] = '';
        $values['team_size'] = '';
    }

    // 4. Confirmation validation
    if ($values['terms'] !== '1') {
        $errors['terms'] = 'You must accept the registration terms to proceed.';
    }

    // Post/Redirect/Get on clean validation
    if (empty($errors) && $selectedEvent !== null) {
        $registrationId = 'CC-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

        $_SESSION['registration'] = [
            'registration_id' => $registrationId,
            'submitted_at'    => date('M j, Y, g:i A'),
            'full_name'       => $values['full_name'],
            'email'           => $values['email'],
            'phone'           => $values['phone'],
            'gender'          => $values['gender'],
            'usn'             => $values['usn'],
            'college'         => $values['college'],
            'department'      => $values['department'],
            'semester'        => (string) $semFiltered,
            'event_slug'      => (string) $selectedEvent['slug'],
            'event_name'      => (string) $selectedEvent['name'],
            'event_date'      => (string) $selectedEvent['date'],
            'event_venue'     => (string) $selectedEvent['venue'],
            'category'        => (string) $selectedEvent['category'],
            'participation'   => $values['participation'],
            'team_name'       => $values['participation'] === 'Team' ? $values['team_name'] : '',
            'team_size'       => $values['participation'] === 'Team' ? (string) $sizeFiltered : '1',
        ];

        // Rotate CSRF token and regenerate session ID to prevent session fixation
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        session_regenerate_id(true);

        header('Location: success.php');
        exit;
    }
}

$eventsJson = json_encode($eventsMap, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
$isTeamMode = ($values['participation'] === 'Team');

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="hero-glow" aria-hidden="true"></div>
    <div class="container page-hero-content">
        <span class="section-eyebrow fade-up">Participant Portal</span>
        <h1 class="page-title fade-up delay-1">Your Event Journey <span class="text-gradient">Starts Here.</span></h1>
        <p class="page-subtitle fade-up delay-2">
            Complete the form below to register for your preferred campus event.
        </p>
    </div>
</section>

<section class="section">
    <div class="container form-layout">
        <?php if (!empty($errors)): ?>
            <div class="alert-banner alert-error" role="alert">
                <p class="alert-error-title">Please fix the following before submitting:</p>
                <ul>
                    <?php foreach ($errors as $msg): ?>
                        <li><?= e($msg) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form
            id="registration-form"
            class="registration-form"
            action="register.php"
            method="post"
            data-events="<?= e((string) $eventsJson) ?>"
            novalidate
        >
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

            <div class="hp-field" aria-hidden="true">
                <label for="website">Website</label>
                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off" value="">
            </div>

            <!-- Section 1: Personal Details -->
            <section class="form-section fade-up" role="group" aria-labelledby="sec-personal-title">
                <div class="form-section-header">
                    <span class="form-step-badge" aria-hidden="true">1</span>
                    <h2 class="form-section-title" id="sec-personal-title">Personal Details</h2>
                </div>

                <div class="form-grid">
                    <div class="form-field">
                        <label class="form-label" for="full_name">
                            Full Name <span class="required-star" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="text"
                            id="full_name"
                            name="full_name"
                            class="form-control<?= isset($errors['full_name']) ? ' is-invalid' : '' ?>"
                            placeholder="e.g., Aarav Sharma"
                            maxlength="80"
                            autocomplete="name"
                            required
                            aria-describedby="full_name-error"
                            value="<?= e($values['full_name']) ?>"
                        >
                        <span class="field-error" id="full_name-error" role="alert"><?= isset($errors['full_name']) ? e($errors['full_name']) : '' ?></span>
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="email">
                            Email Address <span class="required-star" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control<?= isset($errors['email']) ? ' is-invalid' : '' ?>"
                            placeholder="e.g., aarav@college.edu"
                            maxlength="120"
                            autocomplete="email"
                            required
                            aria-describedby="email-error"
                            value="<?= e($values['email']) ?>"
                        >
                        <span class="field-error" id="email-error" role="alert"><?= isset($errors['email']) ? e($errors['email']) : '' ?></span>
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="phone">
                            Phone Number <span class="required-star" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            class="form-control<?= isset($errors['phone']) ? ' is-invalid' : '' ?>"
                            placeholder="e.g., +91 9876543210"
                            maxlength="15"
                            autocomplete="tel"
                            required
                            aria-describedby="phone-hint phone-error"
                            value="<?= e($values['phone']) ?>"
                        >
                        <span class="field-hint" id="phone-hint">10 digits, optional +91 prefix.</span>
                        <span class="field-error" id="phone-error" role="alert"><?= isset($errors['phone']) ? e($errors['phone']) : '' ?></span>
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="gender">
                            Gender <span class="required-star" aria-hidden="true">*</span>
                        </label>
                        <select
                            id="gender"
                            name="gender"
                            class="form-control<?= isset($errors['gender']) ? ' is-invalid' : '' ?>"
                            required
                            aria-describedby="gender-error"
                        >
                            <option value="">Select gender</option>
                            <?php foreach ($genders as $g): ?>
                                <option value="<?= e($g) ?>"<?= $values['gender'] === $g ? ' selected' : '' ?>>
                                    <?= e($g) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <span class="field-error" id="gender-error" role="alert"><?= isset($errors['gender']) ? e($errors['gender']) : '' ?></span>
                    </div>
                </div>
            </section>

            <!-- Section 2: Academic Details -->
            <section class="form-section fade-up delay-1" role="group" aria-labelledby="sec-academic-title">
                <div class="form-section-header">
                    <span class="form-step-badge" aria-hidden="true">2</span>
                    <h2 class="form-section-title" id="sec-academic-title">Academic Details</h2>
                </div>

                <div class="form-grid">
                    <div class="form-field">
                        <label class="form-label" for="usn">
                            USN / Student ID <span class="required-star" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="text"
                            id="usn"
                            name="usn"
                            class="form-control<?= isset($errors['usn']) ? ' is-invalid' : '' ?>"
                            placeholder="e.g., 1MS23CS045"
                            maxlength="20"
                            required
                            aria-describedby="usn-hint usn-error"
                            value="<?= e($values['usn']) ?>"
                        >
                        <span class="field-hint" id="usn-hint">6–20 alphanumeric characters.</span>
                        <span class="field-error" id="usn-error" role="alert"><?= isset($errors['usn']) ? e($errors['usn']) : '' ?></span>
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="college">
                            College Name <span class="required-star" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="text"
                            id="college"
                            name="college"
                            class="form-control<?= isset($errors['college']) ? ' is-invalid' : '' ?>"
                            placeholder="e.g., Ramaiah Institute of Technology"
                            maxlength="120"
                            autocomplete="organization"
                            required
                            aria-describedby="college-error"
                            value="<?= e($values['college']) ?>"
                        >
                        <span class="field-error" id="college-error" role="alert"><?= isset($errors['college']) ? e($errors['college']) : '' ?></span>
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="department">
                            Department <span class="required-star" aria-hidden="true">*</span>
                        </label>
                        <select
                            id="department"
                            name="department"
                            class="form-control<?= isset($errors['department']) ? ' is-invalid' : '' ?>"
                            required
                            aria-describedby="department-error"
                        >
                            <option value="">Select department</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?= e($dept) ?>"<?= $values['department'] === $dept ? ' selected' : '' ?>>
                                    <?= e($dept) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <span class="field-error" id="department-error" role="alert"><?= isset($errors['department']) ? e($errors['department']) : '' ?></span>
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="semester">
                            Current Semester <span class="required-star" aria-hidden="true">*</span>
                        </label>
                        <select
                            id="semester"
                            name="semester"
                            class="form-control<?= isset($errors['semester']) ? ' is-invalid' : '' ?>"
                            required
                            aria-describedby="semester-error"
                        >
                            <option value="">Select semester</option>
                            <?php for ($sem = 1; $sem <= 8; $sem++): ?>
                                <option value="<?= $sem ?>"<?= $values['semester'] === (string) $sem ? ' selected' : '' ?>>
                                    Semester <?= $sem ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                        <span class="field-error" id="semester-error" role="alert"><?= isset($errors['semester']) ? e($errors['semester']) : '' ?></span>
                    </div>
                </div>
            </section>

            <!-- Section 3: Event Details -->
            <section class="form-section fade-up delay-2" role="group" aria-labelledby="sec-event-title">
                <div class="form-section-header">
                    <span class="form-step-badge" aria-hidden="true">3</span>
                    <h2 class="form-section-title" id="sec-event-title">Event Selection</h2>
                </div>

                <div class="form-grid">
                    <div class="form-field">
                        <label class="form-label" for="event">
                            Event <span class="required-star" aria-hidden="true">*</span>
                        </label>
                        <select
                            id="event"
                            name="event"
                            class="form-control<?= isset($errors['event']) ? ' is-invalid' : '' ?>"
                            required
                            aria-describedby="event-error"
                        >
                            <option value="">Choose an event</option>
                            <?php foreach ($events as $ev): ?>
                                <option
                                    value="<?= e((string) $ev['slug']) ?>"
                                    data-category="<?= e((string) $ev['category']) ?>"
                                    data-participation="<?= e((string) $ev['participation']) ?>"
                                    <?= $values['event'] === $ev['slug'] ? ' selected' : '' ?>
                                ><?= e((string) $ev['name']) ?> (<?= e((string) $ev['type']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                        <span class="field-error" id="event-error" role="alert"><?= isset($errors['event']) ? e($errors['event']) : '' ?></span>
                    </div>

                    <div class="form-field">
                        <label class="form-label" for="category">Category</label>
                        <input
                            type="text"
                            id="category"
                            name="category"
                            class="form-control"
                            readonly
                            placeholder="Auto-filled from selected event"
                            value="<?= e($values['category']) ?>"
                        >
                        <span class="field-hint">Automatically assigned based on your chosen event.</span>
                    </div>

                    <div class="form-field form-field-full">
                        <label class="form-label" for="participation">
                            Participation Type <span class="required-star" aria-hidden="true">*</span>
                        </label>
                        <select
                            id="participation"
                            name="participation"
                            class="form-control<?= isset($errors['participation']) ? ' is-invalid' : '' ?>"
                            required
                            aria-describedby="participation-error"
                        >
                            <option value="">Select participation type</option>
                            <option value="Individual"<?= $values['participation'] === 'Individual' ? ' selected' : '' ?>>Individual</option>
                            <option value="Team"<?= $values['participation'] === 'Team' ? ' selected' : '' ?>>Team</option>
                        </select>
                        <span class="field-error" id="participation-error" role="alert"><?= isset($errors['participation']) ? e($errors['participation']) : '' ?></span>
                    </div>

                    <div
                        class="team-fields-wrap"
                        id="team-fields"
                        <?= $isTeamMode ? '' : 'style="display: none;"' ?>
                    >
                        <div class="team-fields-inner">
                            <div class="form-field">
                                <label class="form-label" for="team_name">
                                    Team Name <span class="required-star" aria-hidden="true">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="team_name"
                                    name="team_name"
                                    class="form-control<?= isset($errors['team_name']) ? ' is-invalid' : '' ?>"
                                    placeholder="e.g., Binary Sparks"
                                    maxlength="60"
                                    <?= $isTeamMode ? 'required' : '' ?>
                                    aria-describedby="team_name-error"
                                    value="<?= e($values['team_name']) ?>"
                                >
                                <span class="field-error" id="team_name-error" role="alert"><?= isset($errors['team_name']) ? e($errors['team_name']) : '' ?></span>
                            </div>

                            <div class="form-field">
                                <label class="form-label" for="team_size">
                                    Team Size (2–6) <span class="required-star" aria-hidden="true">*</span>
                                </label>
                                <input
                                    type="number"
                                    id="team_size"
                                    name="team_size"
                                    class="form-control<?= isset($errors['team_size']) ? ' is-invalid' : '' ?>"
                                    min="2"
                                    max="6"
                                    step="1"
                                    placeholder="e.g., 4"
                                    <?= $isTeamMode ? 'required' : '' ?>
                                    aria-describedby="team_size-error"
                                    value="<?= e($values['team_size']) ?>"
                                >
                                <span class="field-error" id="team_size-error" role="alert"><?= isset($errors['team_size']) ? e($errors['team_size']) : '' ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Section 4: Confirmation -->
            <section class="form-section fade-up delay-3" role="group" aria-labelledby="sec-confirm-title">
                <div class="form-section-header">
                    <span class="form-step-badge" aria-hidden="true">4</span>
                    <h2 class="form-section-title" id="sec-confirm-title">Confirmation</h2>
                </div>

                <div class="form-field">
                    <label class="checkbox-row" for="terms">
                        <input
                            type="checkbox"
                            id="terms"
                            name="terms"
                            value="1"
                            class="checkbox-input<?= isset($errors['terms']) ? ' is-invalid' : '' ?>"
                            required
                            aria-describedby="terms-error"
                            <?= $values['terms'] === '1' ? 'checked' : '' ?>
                        >
                        <span class="checkbox-text">
                            I confirm that the personal and academic details provided above are accurate and I agree to abide by the CampusConnect event guidelines.
                        </span>
                    </label>
                    <span class="field-error" id="terms-error" role="alert"><?= isset($errors['terms']) ? e($errors['terms']) : '' ?></span>
                </div>

                <div class="form-submit-row">
                    <span class="form-submit-note">All fields marked <span class="text-orange">*</span> are required.</span>
                    <button type="submit" class="btn btn-primary">Submit Registration</button>
                </div>
            </section>
        </form>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
