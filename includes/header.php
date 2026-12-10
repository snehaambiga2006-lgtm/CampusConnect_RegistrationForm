<?php
/**
 * Shared HTML head and top navigation header.
 * Expects $pageTitle (string), $activePage ('home'|'events'|'register'|'success').
 */
if (!isset($pageTitle)) {
    $pageTitle = 'CampusConnect – Campus Event Registration Portal';
}
if (!isset($pageDescription)) {
    $pageDescription = 'Discover, connect, and register for upcoming campus events on CampusConnect.';
}
if (!isset($activePage)) {
    $activePage = '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($pageDescription) ?>">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <header class="site-header">
        <div class="container header-inner">
            <a href="index.php" class="brand-logo" aria-label="CampusConnect Home">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="ccLogoGrad" x1="0" y1="0" x2="28" y2="28" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#FF895B"/>
                                <stop offset="100%" stop-color="#E879A9"/>
                            </linearGradient>
                        </defs>
                        <rect x="1.5" y="1.5" width="25" height="25" rx="7.5" stroke="url(#ccLogoGrad)" stroke-width="2"/>
                        <path d="M17.8 9.8A5.2 5.2 0 1 0 17.8 18.2" stroke="#F5F0E9" stroke-width="2.1" stroke-linecap="round"/>
                        <circle cx="19.5" cy="14" r="2" fill="url(#ccLogoGrad)"/>
                    </svg>
                </span>
                <span class="brand-name">Campus<span class="text-gradient">Connect</span></span>
            </a>

            <button
                type="button"
                class="nav-toggle"
                id="nav-toggle"
                aria-controls="primary-nav"
                aria-expanded="false"
                aria-label="Toggle navigation menu"
            >
                <span class="hamburger-lines" aria-hidden="true">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </button>

            <nav class="primary-nav" id="primary-nav" aria-label="Primary Navigation">
                <ul class="nav-list">
                    <li>
                        <a
                            href="index.php"
                            class="nav-link<?= $activePage === 'home' ? ' is-active' : '' ?>"
                            <?= $activePage === 'home' ? 'aria-current="page"' : '' ?>
                        >Home</a>
                    </li>
                    <li>
                        <a
                            href="events.php"
                            class="nav-link<?= $activePage === 'events' ? ' is-active' : '' ?>"
                            <?= $activePage === 'events' ? 'aria-current="page"' : '' ?>
                        >Browse Events</a>
                    </li>
                    <li class="nav-cta-item">
                        <a
                            href="register.php"
                            class="btn btn-primary btn-nav<?= $activePage === 'register' ? ' is-active-cta' : '' ?>"
                            <?= $activePage === 'register' ? 'aria-current="page"' : '' ?>
                        >Register</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main id="main-content" class="site-main">
