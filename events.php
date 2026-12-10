<?php
require_once __DIR__ . '/includes/data.php';

$pageTitle       = 'Explore Campus Events – CampusConnect';
$pageDescription = 'Browse and filter upcoming technical, cultural, sports, and workshop events on campus.';
$activePage      = 'events';

$events     = get_events();
$categories = get_categories();

$requestedCat = isset($_GET['cat']) ? trim((string) $_GET['cat']) : '';
$activeFilter = $requestedCat === '' ? 'all' : $requestedCat;

$visibleCount = 0;
foreach ($events as $ev) {
    if ($activeFilter === 'all' || $ev['category'] === $activeFilter) {
        $visibleCount++;
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="hero-glow" aria-hidden="true"></div>
    <div class="container page-hero-content">
        <span class="section-eyebrow fade-up">Event Directory</span>
        <h1 class="page-title fade-up delay-1">Explore <span class="text-gradient">Campus Events.</span></h1>
        <p class="page-subtitle fade-up delay-2">
            Find your interests. Choose your event. Be part of the experience.
        </p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="filter-bar fade-up" role="group" aria-label="Filter events by category">
            <button
                type="button"
                class="filter-pill<?= $activeFilter === 'all' ? ' is-active' : '' ?>"
                data-filter="all"
                aria-pressed="<?= $activeFilter === 'all' ? 'true' : 'false' ?>"
            >All Events</button>

            <?php foreach ($categories as $cat): ?>
                <?php $isSelected = ($activeFilter === $cat); ?>
                <button
                    type="button"
                    class="filter-pill<?= $isSelected ? ' is-active' : '' ?>"
                    data-filter="<?= e($cat) ?>"
                    aria-pressed="<?= $isSelected ? 'true' : 'false' ?>"
                ><?= e($cat) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="events-grid" id="events-grid">
            <?php foreach ($events as $idx => $event): ?>
                <?php
                $matchesFilter = ($activeFilter === 'all' || $event['category'] === $activeFilter);
                $participationLabel = $event['participation'] === 'Both'
                    ? 'Individual / Team'
                    : (string) $event['participation'];
                ?>
                <article
                    class="event-card fade-up delay-<?= min($idx + 1, 4) ?><?= $matchesFilter ? '' : ' is-hidden' ?>"
                    data-category="<?= e((string) $event['category']) ?>"
                >
                    <div class="event-card-media">
                        <?= render_event_art((string) $event['category'], (string) $event['slug']) ?>
                        <div class="event-card-badges">
                            <span class="badge badge-category" data-cat="<?= e((string) $event['category']) ?>">
                                <?= e((string) $event['category']) ?>
                            </span>
                            <span class="badge badge-type"><?= e($participationLabel) ?></span>
                        </div>
                    </div>

                    <div class="event-card-body">
                        <p class="event-card-subtitle"><?= e((string) $event['type']) ?></p>
                        <h2 class="event-card-title"><?= e((string) $event['name']) ?></h2>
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
                            <div class="event-meta-row">
                                <span class="event-meta-icon" aria-hidden="true">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                </span>
                                <span>Participation: <?= e($participationLabel) ?></span>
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

        <div
            class="empty-state"
            id="events-empty"
            role="status"
            aria-live="polite"
            <?= $visibleCount === 0 ? '' : 'hidden' ?>
        >
            <h2>No matching events found</h2>
            <p>There are no events under this filter right now. Reset the filter to browse all campus events.</p>
            <button type="button" class="btn btn-secondary" id="reset-events-filter">Show All Events</button>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
