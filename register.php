<?php
// User registration page.
require_once 'includes/functions.php';
require_once 'includes/user_functions.php';

$errors = [];
$id = 0;
$can_choose = false;     // only an admin can choose the type and the status
$user = read_user_form();
$user['user_type'] = 'Staff';
$user['status']    = 'Not Active';

if (form_submitted()) {
    $password = $_POST['password'] ?? '';
    $password = is_string($password) ? $password : '';
    $errors = check_user($user, $password, $_POST['confirm'] ?? '');
    if ($picture_error = check_picture()) {
        $errors[] = $picture_error;
    }

    if (!$errors) {
        add_user($user, $password, save_picture());
        set_message('Your account was created. You can log in after an admin activates it.');
        redirect('login.php');
    }
}

$page_title = 'Sign up';
include 'includes/header.php';
?>
<h1>Create an account</h1>
<p>New accounts are staff accounts. An admin must activate your account before you log in.</p>
<?php show_errors($errors); ?>
<form class="form" method="post" enctype="multipart/form-data">
    <?php form_token(); ?>
    <?php include 'includes/user_fields.php'; ?>
    <div class="buttons">
        <button type="submit">Create account</button>
        <button type="reset" class="light">Reset</button>
    </div>
</form>
<p>Already have an account? <a href="login.php">Log in</a></p>
<?php include 'includes/footer.php'; ?>
