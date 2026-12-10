<?php
/**
 * CampusConnect – Single source of truth for events, form options,
 * session bootstrap, and shared escaping/lookup helpers.
 * Compatible with PHP 7.4+ and InfinityFree shared hosting.
 */

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443)
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
    );

    if (PHP_VERSION_ID >= 70300) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'domain'   => '',
            'secure'   => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
    session_start();
}

/**
 * HTML-escape output safely for UTF-8 context.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Multi-byte safe string length with fallback if mbstring is disabled.
 */
function cc_strlen(string $value): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }
    return strlen($value);
}

/**
 * Master list of campus events.
 *
 * @return array<int, array<string, mixed>>
 */
function get_events(): array
{
    return [
        [
            'slug'          => 'codesprint',
            'name'          => 'CodeSprint',
            'type'          => 'Coding Competition',
            'category'      => 'Technical',
            'description'   => 'Solve algorithmic challenges under time pressure in an intense multi-round competitive programming sprint.',
            'date'          => 'February 14, 2027',
            'time'          => '09:30 AM – 04:00 PM',
            'venue'         => 'Main Auditorium, Block A',
            'participation' => 'Both',
            'featured'      => true,
        ],
        [
            'slug'          => 'techquest',
            'name'          => 'TechQuest',
            'type'          => 'Technical Fest',
            'category'      => 'Technical',
            'description'   => 'Present working prototypes, systems builds, and engineering solutions across flagship technical showcase tracks.',
            'date'          => 'February 20, 2027',
            'time'          => '10:00 AM – 06:00 PM',
            'venue'         => 'Innovation Atrium & Labs',
            'participation' => 'Both',
            'featured'      => true,
        ],
        [
            'slug'          => 'rhythm-fest',
            'name'          => 'Rhythm Fest',
            'type'          => 'Cultural Event',
            'category'      => 'Cultural',
            'description'   => 'An evening of live bands, contemporary choreography, and spotlight stage performances under cinematic lights.',
            'date'          => 'February 27, 2027',
            'time'          => '05:30 PM – 09:30 PM',
            'venue'         => 'Open Air Amphitheatre',
            'participation' => 'Both',
            'featured'      => true,
        ],
        [
            'slug'          => 'campus-cup',
            'name'          => 'Campus Cup',
            'type'          => 'Sports Competition',
            'category'      => 'Sports',
            'description'   => 'Inter-departmental knockout tournaments in futsal, basketball, and relay athletics for the annual championship.',
            'date'          => 'March 6, 2027',
            'time'          => '07:30 AM – 05:30 PM',
            'venue'         => 'University Sports Complex',
            'participation' => 'Team',
            'featured'      => false,
        ],
        [
            'slug'          => 'ai-workshop',
            'name'          => 'AI Workshop',
            'type'          => 'Technical Workshop',
            'category'      => 'Workshops',
            'description'   => 'Guided hands-on lab covering applied machine learning workflows, structured evaluation, and deployment basics.',
            'date'          => 'March 13, 2027',
            'time'          => '10:00 AM – 03:30 PM',
            'venue'         => 'Seminar Hall 2, Research Wing',
            'participation' => 'Individual',
            'featured'      => false,
        ],
    ];
}

/**
 * Return up to $limit featured events.
 *
 * @return array<int, array<string, mixed>>
 */
function get_featured_events(int $limit = 3): array
{
    $featured = array_values(array_filter(get_events(), function (array $event): bool {
        return !empty($event['featured']);
    }));

    return array_slice($featured, 0, $limit);
}

/**
 * Whitelist lookup of an event by slug.
 *
 * @return array<string, mixed>|null
 */
function get_event_by_slug(string $slug): ?array
{
    foreach (get_events() as $event) {
        if ($event['slug'] === $slug) {
            return $event;
        }
    }
    return null;
}

/**
 * Supported event filter categories.
 *
 * @return array<int, string>
 */
function get_categories(): array
{
    return ['Technical', 'Cultural', 'Sports', 'Workshops'];
}

/**
 * Whitelisted departments for registration.
 *
 * @return array<int, string>
 */
function get_departments(): array
{
    return [
        'Computer Science',
        'Information Science',
        'Electronics and Communication',
        'Mechanical',
        'Civil',
        'Electrical and Electronics',
        'Other',
    ];
}

/**
 * Whitelisted gender options for registration.
 *
 * @return array<int, string>
 */
function get_genders(): array
{
    return [
        'Female',
        'Male',
        'Non-binary',
        'Prefer not to say',
    ];
}

/**
 * Return allowed participation modes for a given event rule.
 *
 * @return array<int, string>
 */
function get_allowed_participations(string $eventParticipation): array
{
    if ($eventParticipation === 'Individual') {
        return ['Individual'];
    }
    if ($eventParticipation === 'Team') {
        return ['Team'];
    }
    return ['Individual', 'Team'];
}

/**
 * Ensure a CSRF token exists in the current session and return it.
 */
function get_csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Render consistent geometric SVG art per category (zero external image failures).
 */
function render_event_art(string $category, string $slug): string
{
    $uid = preg_replace('/[^a-z0-9_-]/i', '', $slug);

    switch ($category) {
        case 'Technical':
            return '<svg class="event-art-svg" viewBox="0 0 600 320" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                <defs>
                    <linearGradient id="grad-' . $uid . '" x1="0" y1="0" x2="600" y2="320" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#1E1718"/>
                        <stop offset="55%" stop-color="#15131A"/>
                        <stop offset="100%" stop-color="#27181A"/>
                    </linearGradient>
                    <radialGradient id="glow-' . $uid . '" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(460 70) rotate(130) scale(230 190)">
                        <stop offset="0%" stop-color="#FF895B" stop-opacity="0.45"/>
                        <stop offset="100%" stop-color="#FF895B" stop-opacity="0"/>
                    </radialGradient>
                </defs>
                <rect width="600" height="320" fill="url(#grad-' . $uid . ')"/>
                <rect width="600" height="320" fill="url(#glow-' . $uid . ')"/>
                <g stroke="#302832" stroke-width="1">
                    <path d="M0 80H600M0 160H600M0 240H600M120 0V320M240 0V320M360 0V320M480 0V320"/>
                </g>
                <path d="M84 220L188 116H316L392 192H516" stroke="#FF895B" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" opacity="0.85"/>
                <path d="M140 255L232 163H348" stroke="#E879A9" stroke-width="2" stroke-linecap="round" opacity="0.65"/>
                <circle cx="188" cy="116" r="6" fill="#FF895B"/>
                <circle cx="316" cy="116" r="5" fill="#F5F0E9"/>
                <circle cx="392" cy="192" r="6" fill="#E879A9"/>
                <rect x="418" y="64" width="96" height="96" rx="18" stroke="#FF895B" stroke-opacity="0.4" stroke-width="1.5"/>
                <rect x="440" y="86" width="52" height="52" rx="10" fill="#FF895B" fill-opacity="0.16" stroke="#FF895B" stroke-width="1.5"/>
            </svg>';

        case 'Cultural':
            return '<svg class="event-art-svg" viewBox="0 0 600 320" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                <defs>
                    <linearGradient id="grad-' . $uid . '" x1="0" y1="0" x2="600" y2="320" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#21141B"/>
                        <stop offset="55%" stop-color="#15131A"/>
                        <stop offset="100%" stop-color="#221716"/>
                    </linearGradient>
                    <radialGradient id="glow-' . $uid . '" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(170 90) rotate(45) scale(250 180)">
                        <stop offset="0%" stop-color="#E879A9" stop-opacity="0.45"/>
                        <stop offset="100%" stop-color="#E879A9" stop-opacity="0"/>
                    </radialGradient>
                </defs>
                <rect width="600" height="320" fill="url(#grad-' . $uid . ')"/>
                <rect width="600" height="320" fill="url(#glow-' . $uid . ')"/>
                <path d="M0 210C95 140 175 270 285 185C385 108 480 230 600 145" stroke="#E879A9" stroke-width="2.5" opacity="0.85"/>
                <path d="M0 245C110 175 205 295 315 210C415 135 505 245 600 180" stroke="#FF895B" stroke-width="2" opacity="0.7"/>
                <circle cx="445" cy="110" r="64" stroke="#E879A9" stroke-opacity="0.4" stroke-width="1.5"/>
                <circle cx="445" cy="110" r="36" fill="#E879A9" fill-opacity="0.16" stroke="#FF895B" stroke-width="1.5"/>
                <circle cx="170" cy="96" r="8" fill="#F5F0E9" fill-opacity="0.8"/>
            </svg>';

        case 'Sports':
            return '<svg class="event-art-svg" viewBox="0 0 600 320" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                <defs>
                    <linearGradient id="grad-' . $uid . '" x1="0" y1="0" x2="600" y2="320" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#17161B"/>
                        <stop offset="60%" stop-color="#15131A"/>
                        <stop offset="100%" stop-color="#281A14"/>
                    </linearGradient>
                    <radialGradient id="glow-' . $uid . '" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(470 220) rotate(-145) scale(250 180)">
                        <stop offset="0%" stop-color="#FF895B" stop-opacity="0.42"/>
                        <stop offset="100%" stop-color="#FF895B" stop-opacity="0"/>
                    </radialGradient>
                </defs>
                <rect width="600" height="320" fill="url(#grad-' . $uid . ')"/>
                <rect width="600" height="320" fill="url(#glow-' . $uid . ')"/>
                <circle cx="300" cy="160" r="110" stroke="#302832" stroke-width="1.5"/>
                <circle cx="300" cy="160" r="72" stroke="#FF895B" stroke-opacity="0.55" stroke-width="2" stroke-dasharray="10 8"/>
                <path d="M70 260L250 80M140 270L340 70M230 270L430 70" stroke="#E879A9" stroke-opacity="0.35" stroke-width="2" stroke-linecap="round"/>
                <path d="M350 250L520 80" stroke="#FF895B" stroke-width="3" stroke-linecap="round"/>
                <circle cx="300" cy="160" r="22" fill="#FF895B" fill-opacity="0.2" stroke="#F5F0E9" stroke-width="1.5"/>
            </svg>';

        case 'Workshops':
        default:
            return '<svg class="event-art-svg" viewBox="0 0 600 320" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                <defs>
                    <linearGradient id="grad-' . $uid . '" x1="0" y1="0" x2="600" y2="320" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#1A1619"/>
                        <stop offset="50%" stop-color="#15131A"/>
                        <stop offset="100%" stop-color="#22191E"/>
                    </linearGradient>
                    <radialGradient id="glow-' . $uid . '" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(150 220) rotate(-35) scale(240 170)">
                        <stop offset="0%" stop-color="#FF895B" stop-opacity="0.34"/>
                        <stop offset="100%" stop-color="#E879A9" stop-opacity="0"/>
                    </radialGradient>
                </defs>
                <rect width="600" height="320" fill="url(#grad-' . $uid . ')"/>
                <rect width="600" height="320" fill="url(#glow-' . $uid . ')"/>
                <rect x="96" y="72" width="160" height="104" rx="14" stroke="#FF895B" stroke-opacity="0.6" stroke-width="1.5" fill="#FF895B" fill-opacity="0.07"/>
                <rect x="224" y="136" width="176" height="112" rx="14" stroke="#E879A9" stroke-opacity="0.7" stroke-width="1.5" fill="#15131A"/>
                <rect x="356" y="64" width="148" height="96" rx="14" stroke="#F5F0E9" stroke-opacity="0.25" stroke-width="1.5"/>
                <path d="M262 184H362M262 208H332" stroke="#F5F0E9" stroke-opacity="0.75" stroke-width="2" stroke-linecap="round"/>
                <circle cx="430" cy="112" r="14" fill="#E879A9" fill-opacity="0.25" stroke="#E879A9" stroke-width="1.5"/>
            </svg>';
    }
}
