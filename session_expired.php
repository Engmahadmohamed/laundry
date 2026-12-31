<?php
// The dashboard opens this page by itself after 5 minutes without activity.
require_once 'includes/functions.php';

$seconds_left = -1;
if (!empty($_SESSION['user_id'])) {
    $seconds_left = SESSION_LIMIT - (time() - $_SESSION['last_activity']);
}
$still_active = $seconds_left >= 0;

if ($still_active) {
    // The user is working in another tab: check again when the time is over
    header('Refresh: ' . ($seconds_left + 1));
} else {
    end_session(false);     // keep the "remember me" cookie, so the username is filled in
}

$page_title = 'Session';
include 'includes/header.php';
?>
<?php if ($still_active): ?>
    <h1>You are still logged in</h1>
    <p>You are using the dashboard in another tab.</p>
    <p><a class="button" href="dashboard/index.php">Go to the dashboard</a></p>
<?php else: ?>
    <h1>Your session expired</h1>
    <p>You were logged out because there was no activity for <?= SESSION_LIMIT / 60 ?> minutes.</p>
    <p><a class="button" href="login.php">Log in again</a></p>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
