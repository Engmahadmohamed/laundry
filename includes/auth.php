<?php
// Protects the dashboard. Every dashboard page includes this file first.

require_once __DIR__ . '/functions.php';

// 1. The user must be logged in
if (empty($_SESSION['user_id'])) {
    redirect('../login.php');
}

// 2. The session expires after 5 minutes without activity
if (time() - $_SESSION['last_activity'] > SESSION_LIMIT) {
    redirect('../session_expired.php');
}

// 3. The user must still exist and be active
$current_user = db_one("SELECT * FROM users WHERE id = ? AND status = 'Active'", [$_SESSION['user_id']]);
if (!$current_user) {
    end_session(true);
    redirect('../login.php');
}

// 4. Save the time of this visit, and open the "expired" page by itself after 5 minutes
$_SESSION['last_activity'] = time();
header('Refresh: ' . (SESSION_LIMIT + 1) . '; url=../session_expired.php');

function is_admin()
{
    global $current_user;
    return $current_user['user_type'] === 'Admin';
}

// Stop staff from opening admin pages
function admin_only()
{
    if (!is_admin()) {
        set_message('Only an admin can open that page.', 'error');
        redirect('index.php');
    }
}
