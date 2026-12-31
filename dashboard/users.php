<?php
// List of users (admin only).
require_once '../includes/auth.php';
admin_only();

$users = db_all('SELECT * FROM users ORDER BY id');

$page_title = 'Users';
$section = 'users';
include '../includes/dash_header.php';
?>
<section class="panel">
    <div class="panel-head">
        <h2>All users</h2>
        <a class="button" href="user_form.php"><?php icon('add'); ?> Add user</a>
    </div>
    <div class="table-box">
        <table>
            <tr>
                <th>Name</th><th>Username</th><th>Phone</th>
                <th>Email</th><th>Type</th><th>Status</th><th></th>
            </tr>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><div class="person"><?php show_picture($user, '../uploads/'); ?> <?= e($user['first_name'] . ' ' . $user['last_name']) ?></div></td>
                    <td><?= e($user['username']) ?></td>
                    <td><?= e($user['phone']) ?></td>
                    <td><?= e($user['email']) ?></td>
                    <td><?= e($user['user_type']) ?></td>
                    <td><?php show_badge($user['status']); ?></td>
                    <td class="actions">
                        <a href="user_form.php?id=<?= $user['id'] ?>">Edit</a>
                        <?php if ($user['id'] != $current_user['id']): ?>
                            <a class="danger" href="delete.php?table=users&amp;id=<?= $user['id'] ?>">Delete</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>
<?php include '../includes/dash_footer.php'; ?>
