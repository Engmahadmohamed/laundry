<?php
// The user form controls. Used by register.php and dashboard/user_form.php.
// Needs: $user (values), $id (0 = new user), $can_choose (true only for an admin).
?>
<label>ID
    <input type="text" value="<?= $id ? $id : 'Automatic' ?>" disabled>
</label>
<label>Sex
    <select name="sex" required>
        <option value="">Choose</option>
        <?php show_options(['Male', 'Female'], $user['sex']); ?>
    </select>
</label>
<label>First name
    <input type="text" name="first_name" value="<?= e($user['first_name']) ?>" maxlength="50" required>
</label>
<label>Last name
    <input type="text" name="last_name" value="<?= e($user['last_name']) ?>" maxlength="50" required>
</label>
<label>Username
    <input type="text" name="username" value="<?= e($user['username']) ?>" maxlength="30" autocomplete="username" required>
</label>
<label>Phone
    <input type="tel" name="phone" value="<?= e($user['phone']) ?>" maxlength="16" required>
</label>
<label>Password <?= $id ? '(leave empty to keep the old one)' : '(8 characters or more)' ?>
    <input type="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" <?= $id ? '' : 'required' ?>>
</label>
<label>Confirm password
    <input type="password" name="confirm" maxlength="72" autocomplete="new-password" <?= $id ? '' : 'required' ?>>
</label>
<label>Email
    <input type="email" name="email" value="<?= e($user['email']) ?>" maxlength="100" required>
</label>
<label>Profile picture (JPG or PNG, up to 2 MB)
    <input type="file" name="picture" accept="image/jpeg,image/png">
</label>
<label>User type
    <select name="user_type" <?= $can_choose ? '' : 'disabled' ?>>
        <?php show_options(['Staff', 'Admin'], $user['user_type']); ?>
    </select>
</label>
<label>User status
    <select name="status" <?= $can_choose ? '' : 'disabled' ?>>
        <?php show_options(['Active', 'Not Active'], $user['status']); ?>
    </select>
</label>
