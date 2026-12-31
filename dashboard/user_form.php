<?php
// Add a new user, or edit a user when the link has an id (admin only).
require_once '../includes/auth.php';
require_once '../includes/user_functions.php';
admin_only();

$id = (int) ($_GET['id'] ?? 0);
$errors = [];
$can_choose = true;     // an admin can choose the type and the status
$old_user = null;

if ($id) {
    $user = $old_user = db_one('SELECT * FROM users WHERE id = ?', [$id]);
    if (!$user) {
        set_message('That user does not exist.', 'error');
        redirect('users.php');
    }
} else {
    $user = read_user_form();       // empty values
    $user['user_type'] = 'Staff';
    $user['status']    = 'Active';
}

if (form_submitted()) {
    $user = read_user_form();
    $password = $_POST['password'] ?? '';
    $password = is_string($password) ? $password : '';

    $errors = check_user($user, $password, $_POST['confirm'] ?? '', $id);
    if ($picture_error = check_picture()) {
        $errors[] = $picture_error;
    }
    // Admins must not lock themselves out
    if ($id == $current_user['id'] && ($user['user_type'] !== 'Admin' || $user['status'] !== 'Active')) {
        $errors[] = 'You cannot change your own user type or status.';
    }

    if (!$errors) {
        $picture = save_picture();
        if ($id) {
            db_query(
                'UPDATE users SET first_name = ?, last_name = ?, sex = ?, username = ?, phone = ?,
                        email = ?, user_type = ?, status = ? WHERE id = ?',
                [
                    $user['first_name'], $user['last_name'], $user['sex'], $user['username'], $user['phone'],
                    $user['email'], $user['user_type'], $user['status'], $id,
                ]
            );
            if ($password !== '') {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                db_query('UPDATE users SET password = ?, reset_requested = 0 WHERE id = ?', [$hash, $id]);
            }
            if ($picture !== '') {
                db_query('UPDATE users SET picture = ? WHERE id = ?', [$picture, $id]);
                delete_picture($old_user['picture']);
            }
        } else {
            add_user($user, $password, $picture);
        }
        set_message('User saved.');
        redirect('users.php');
    }
}

$page_title = $id ? 'Edit user' : 'Add user';
$section = 'users';
include '../includes/dash_header.php';
?>
<section class="panel">
    <?php if ($old_user && $old_user['reset_requested']): ?>
        <p class="message error">This user forgot the password. Type a new password below and give it to the user.</p>
    <?php endif; ?>
    <?php show_errors($errors); ?>
    <form class="form" method="post" enctype="multipart/form-data">
        <?php form_token(); ?>
        <?php include '../includes/user_fields.php'; ?>
        <div class="buttons">
            <button type="submit">Save user</button>
            <a class="button light" href="users.php">Cancel</a>
        </div>
    </form>
</section>
<?php include '../includes/dash_footer.php'; ?>
