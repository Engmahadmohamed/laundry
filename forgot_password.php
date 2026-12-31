<?php
// Forgot password: sends a request to the admin, who sets a new password in the dashboard.
require_once 'includes/functions.php';

$errors = [];

if (form_submitted()) {
    $username = post('username');
    $email    = post('email');
    $errors   = array_filter([check_text($username, 'Username', 30), check_email($email)]);

    if (!$errors) {
        db_query('UPDATE users SET reset_requested = 1 WHERE username = ? AND email = ?', [$username, $email]);
        // Same message every time, so nobody can find out which usernames exist
        set_message('If the username and email are correct, an admin will see your request and give you a new password.');
        redirect('login.php');
    }
}

$page_title = 'Forgot password';
include 'includes/header.php';
?>
<h1>Forgot password</h1>
<p>Enter your username and email. An admin will set a new password for you.</p>
<?php show_errors($errors); ?>
<form class="form narrow" method="post">
    <?php form_token(); ?>
    <label>Username
        <input type="text" name="username" value="<?= e(post('username')) ?>" maxlength="30" required>
    </label>
    <label>Email
        <input type="email" name="email" value="<?= e(post('email')) ?>" maxlength="100" required>
    </label>
    <div class="buttons">
        <button type="submit">Send request</button>
    </div>
</form>
<p><a href="login.php">Back to login</a></p>
<?php include 'includes/footer.php'; ?>
