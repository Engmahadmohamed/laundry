<?php
// Home page for public visitors: header, navigation, left sidebar, content and footer.
// All the text is read from the database (tables "settings" and "services").
require_once 'includes/functions.php';

$site      = db_one('SELECT * FROM settings WHERE id = 1');
$services  = db_all('SELECT * FROM services ORDER BY name');
$logged_in = !empty($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($site['site_name']) ?></title>
    <link rel="stylesheet" href="css/style.css?v=7">
</head>
<body class="home">
<header class="home-header">
    <a class="home-brand" href="index.php"><?php icon('logo'); ?> <?= e($site['site_name']) ?></a>
    <nav class="home-nav">
        <a class="active" href="index.php">Home</a>
        <?php if ($logged_in): ?>
            <a href="dashboard/index.php">Dashboard</a>
            <a href="logout.php">Log out</a>
        <?php else: ?>
            <a href="login.php">Log in</a>
            <a href="register.php">Sign up</a>
        <?php endif; ?>
    </nav>
</header>

<section class="hero">
    <div>
        <h1><?= e($site['tagline']) ?></h1>
        <p><?= nl2br(e($site['welcome'])) ?></p>
        <a class="button" href="#services">See services and prices</a>
    </div>
    <!-- Drawing: a washing machine. The clothes turn slowly (see .drum in style.css) -->
    <svg viewBox="0 0 340 364" aria-hidden="true">
        <defs><clipPath id="door"><circle cx="170" cy="218" r="92"/></clipPath></defs>
        <path d="M52 346h34v18H52zM254 346h34v18h-34z" fill="#14293d"/>
        <rect x="20" y="8" width="300" height="342" rx="20" fill="#fff"/>
        <path d="M20 82h300" stroke="#dce5ec" stroke-width="3"/>
        <rect x="44" y="32" width="84" height="26" rx="6" fill="#eaf4fa"/>
        <circle cx="228" cy="45" r="9" fill="#dce5ec"/>
        <circle cx="280" cy="45" r="18" fill="#f2b632"/>
        <path d="M280 45V31" stroke="#14293d" stroke-width="4" stroke-linecap="round"/>
        <circle cx="170" cy="218" r="114" fill="#dce5ec"/>
        <circle cx="170" cy="218" r="92" fill="#14293d"/>
        <g clip-path="url(#door)">
            <path d="M70 214q25-16 50 0t50 0 50 0 50 0v110H70z" fill="#1769aa"/>
            <g class="drum">
                <path d="m118 190 24-16c8 10 22 10 30 0l24 16-12 20-10-5v45h-34v-45l-10 5z" fill="#fff"/>
                <path d="m186 236 40-14 12 34-40 14z" fill="#f2b632"/>
                <path d="M104 244h22v26l20 10-6 14-36-14z" fill="#8cc4e6"/>
            </g>
            <path d="M70 252q25-14 50 0t50 0 50 0 50 0v80H70z" fill="#8cc4e6" opacity=".55"/>
        </g>
        <path d="M104 182a76 76 0 0 1 36-32" fill="none" stroke="#fff" stroke-width="7" stroke-linecap="round" opacity=".6"/>
    </svg>
</section>

<div class="home-body">
    <aside class="home-side">
        <h2>Services</h2>
        <ul>
            <?php foreach ($services as $service): ?>
                <li><a href="#service-<?= e($service['id']) ?>"><?= e($service['name']) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </aside>

    <main id="services">
        <h2>Services and prices</h2>
        <?php foreach ($services as $service): ?>
            <article class="service" id="service-<?= e($service['id']) ?>">
                <div>
                    <h3><?= e($service['name']) ?></h3>
                    <p><?= e($service['description']) ?></p>
                </div>
                <p class="price"><b>$<?= e($service['price']) ?></b> per <?= e($service['unit']) ?></p>
            </article>
        <?php endforeach; ?>
    </main>
</div>

<footer class="home-footer"><?= e($site['footer']) ?></footer>
</body>
</html>
