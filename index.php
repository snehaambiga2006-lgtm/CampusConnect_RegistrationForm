<?php
require_once __DIR__ . '/includes/data.php';

$pageTitle       = 'CampusConnect – Discover, Connect, Celebrate';
$pageDescription = 'Explore exciting campus events, connect with fellow students, and register on CampusConnect.';
$activePage      = 'home';

$categories = [
    [
        'name' => 'Technical',
        'desc' => 'Coding sprints, system showcases, and engineering challenges.',
        'icon' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
    ],
    [
        'name' => 'Cultural',
        'desc' => 'Live performances, music, dance, and spotlight stages.',
        'icon' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>',
    ],
    [
        'name' => 'Sports',
        'desc' => 'Inter-departmental tournaments and high-energy athletics.',
        'icon' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/></svg>',
    ],
    [
        'name' => 'Workshops',
        'desc' => 'Hands-on labs guided by practitioners and mentors.',
        'icon' => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2v4"/><path d="M12 18v4"/><path d="m4.93 4.93 2.83 2.83"/><path d="m16.24 16.24 2.83 2.83"/><path d="M2 12h4"/><path d="M18 12h4"/><path d="m4.93 19.07 2.83-2.83"/><path d="m16.24 7.76 2.83-2.83"/></svg>',
    ],
];

$featuredEvents = get_featured_events(3);

require_once __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <div class="hero-glow" aria-hidden="true"></div>
    <div class="container hero-content">
        <h1 class="hero-title fade-up">
            <span class="hero-line hero-line-warm">Discover.</span>
            <span class="hero-line hero-line-orange">Connect.</span>
            <span class="hero-line hero-line-rose">Celebrate.</span>
        </h1>
        <p class="hero-subtitle fade-up delay-1">
            Explore exciting campus events, connect with fellow students and be part of unforgettable experiences.
        </p>
        <div class="hero-actions fade-up delay-2">
            <a href="register.php" class="btn btn-primary">Register Now</a>
            <a href="events.php" class="btn btn-secondary">Browse Events</a>
        </div>
    </div>
</section>

<section class="section-tight intro-band">
    <div class="container intro-grid fade-up">
        <div>
            <span class="section-eyebrow">Campus Season 2027</span>
            <h2 class="section-title">One portal for every <span class="text-gradient">flagship moment.</span></h2>
        </div>
        <p class="intro-copy">
            From late-night coding sprints and technical showcases to open-air music nights and championship finals, CampusConnect lets you discover upcoming events and lock in your spot in under a minute.
        </p>
    </div>
</section>

<section class="section" aria-labelledby="categories-heading">
    <div class="container">
        <div class="section-header fade-up">
            <div>
                <span class="section-eyebrow">Categories</span>
                <h2 class="section-title" id="categories-heading">Browse by <span class="text-gradient">Interest</span></h2>
            </div>
            <a href="events.php" class="btn btn-outline">View All Events</a>
        </div>

        <div class="category-grid">
            <?php foreach ($categories as $idx => $cat): ?>
                <a
                    href="events.php?cat=<?= e(rawurlencode($cat['name'])) ?>"
                    class="category-tile fade-up delay-<?= min($idx + 1, 4) ?>"
                    data-cat="<?= e($cat['name']) ?>"
                >
                    <div class="category-tile-top">
                        <span class="category-icon"><?= $cat['icon'] ?></span>
                        <span class="category-arrow" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </span>
                    </div>
                    <div>
                        <h3 class="category-name"><?= e($cat['name']) ?></h3>
                        <p class="category-desc"><?= e($cat['desc']) ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="featured-heading">
    <div class="container">
        <div class="section-header fade-up">
            <div>
                <span class="section-eyebrow">Spotlight</span>
                <h2 class="section-title" id="featured-heading">Featured <span class="text-gradient">Events</span></h2>
                <p class="section-subtitle">Handpicked upcoming experiences across technology, culture, and collaboration.</p>
            </div>
            <a href="events.php" class="btn btn-secondary">Explore Full Lineup</a>
        </div>

        <div class="events-grid">
            <?php foreach ($featuredEvents as $idx => $event): ?>
                <article class="event-card fade-up delay-<?= min($idx + 1, 3) ?>">
                    <div class="event-card-media">
                        <?= render_event_art((string) $event['category'], (string) $event['slug']) ?>
                        <div class="event-card-badges">
                            <span class="badge badge-category" data-cat="<?= e((string) $event['category']) ?>">
                                <?= e((string) $event['category']) ?>
                            </span>
                            <span class="badge badge-type">
                                <?= e((string) $event['participation']) === 'Both' ? 'Individual / Team' : e((string) $event['participation']) ?>
                            </span>
                        </div>
                    </div>
                    <div class="event-card-body">
                        <p class="event-card-subtitle"><?= e((string) $event['type']) ?></p>
                        <h3 class="event-card-title"><?= e((string) $event['name']) ?></h3>
                        <p class="event-card-desc"><?= e((string) $event['description']) ?></p>

                        <div class="event-meta">
                            <div class="event-meta-row">
                                <span class="event-meta-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                </span>
                                <span><?= e((string) $event['date']) ?> &middot; <span class="event-meta-label"><?= e((string) $event['time']) ?></span></span>
                            </div>
                            <div class="event-meta-row">
                                <span class="event-meta-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                </span>
                                <span><?= e((string) $event['venue']) ?></span>
                            </div>
                        </div>

                        <div class="event-card-footer">
                            <a href="register.php?event=<?= e(rawurlencode((string) $event['slug'])) ?>" class="btn btn-primary btn-block">
                                Register Now
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
