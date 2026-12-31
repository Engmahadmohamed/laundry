<?php
// Top part of all dashboard pages. Set $page_title and $section before including it.
$links = [
    'index'     => 'Dashboard',
    'orders'    => 'Orders',
    'collected' => 'Collected clothes',
    'customers' => 'Customers',
];
if (is_admin()) {
    $links += [
        'services' => 'Services',
        'users'    => 'Users',
        'settings' => 'Settings',
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title) ?> | Dashboard</title>
    <link rel="stylesheet" href="../css/style.css?v=7">
</head>
<body class="dash">
<aside class="dash-menu">
    <a class="dash-brand" href="index.php"><?php icon('logo'); ?> Laundry</a>
    <nav>
        <?php foreach ($links as $name => $label): ?>
            <a href="<?= $name ?>.php" <?= $name === $section ? 'class="active"' : '' ?>><?php icon($name); ?> <?= $label ?></a>
        <?php endforeach; ?>
        <a class="menu-end" href="../logout.php"><?php icon('logout'); ?> Log out</a>
    </nav>
</aside>

<div class="dash-main">
    <header class="dash-top">
        <h1><?= e($page_title) ?></h1>
        <div class="who">
            <?php show_picture($current_user, '../uploads/'); ?>
            <span><b><?= e($current_user['first_name'] . ' ' . $current_user['last_name']) ?></b><br><?= e($current_user['user_type']) ?></span>
        </div>
    </header>
    <main>
        <?php show_message(); ?>
