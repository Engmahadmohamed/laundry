<?php
// Top part of the login, sign up, forgot password and session pages.
// Set $page_title before including this file.
$site = db_one('SELECT * FROM settings WHERE id = 1');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title) ?> | <?= e($site['site_name']) ?></title>
    <link rel="stylesheet" href="css/style.css?v=7">
</head>
<body class="form-body">
<header class="site-header">
    <a href="index.php" aria-label="Home page"><?php icon('logo'); ?></a>
    <b><?= e($site['site_name']) ?></b>
    <span><?= e($site['tagline']) ?></span>
</header>

<main class="form-card">
    <?php show_message(); ?>
