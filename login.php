<?php
// Login page.
require_once 'includes/functions.php';

// A user who is already logged in goes to the dashboard
if (!empty($_SESSION['user_id'])) {
    redirect('dashboard/index.php');
}

$errors = [];
$remembered = $_COOKIE[REMEMBER_COOKIE] ?? '';
$username   = is_string($remembered) ? $remembered : '';

if (form_submitted()) {
    $username = post('username');
    $password = $_POST['password'] ?? '';
    $password = is_string($password) ? $password : '';

    if ($username === '' || $password === '') {
        $errors[] = 'Enter your username and password.';
    } else {
        $user = db_one('SELECT * FROM users WHERE username = ?', [$username]);

        if (!$user || !password_verify($password, $user['password'])) {
            $errors[] = 'The username or password is wrong.';
        } elseif ($user['status'] !== 'Active') {
            $errors[] = 'Your account is not active yet. Ask an admin to activate it.';
        } else {
            // Save the user in the session, with a new session ID
            session_regenerate_id(true);
            $_SESSION['user_id']       = $user['id'];
            $_SESSION['last_activity'] = time();

            // "Remember me" keeps the username in a cookie for 7 days (never the password)
            if (isset($_POST['remember'])) {
                setcookie(REMEMBER_COOKIE, $user['username'], [
                    'expires' => time() + REMEMBER_TIME, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax',
                ]);
            } else {
                setcookie(REMEMBER_COOKIE, '', time() - 3600, '/');
            }
            redirect('dashboard/index.php');
        }
    }
}

$page_title = 'Login';
include 'includes/header.php';
?>
<h1>Log in</h1>
<?php if (isset($_GET['logout'])): ?>
    <p class="message success">You are logged out.</p>
<?php endif; ?>
<?php show_errors($errors); ?>
<form class="form narrow" method="post" action="login.php">
    <?php form_token(); ?>
    <label>Username
        <input type="text" name="username" value="<?= e($username) ?>" maxlength="30" autocomplete="username" required>
    </label>
    <label>Password
        <input type="password" name="password" maxlength="72" autocomplete="current-password" required>
    </label>
    <label class="check">
        <input type="checkbox" name="remember" <?= $username !== '' ? 'checked' : '' ?>> Remember me
    </label>
    <div class="buttons">
        <button type="submit">Log in</button>
    </div>
</form>
<p class="form-links"><a href="forgot_password.php">Forgot password?</a> <a href="register.php">Sign up</a></p>
<?php include 'includes/footer.php'; ?>
