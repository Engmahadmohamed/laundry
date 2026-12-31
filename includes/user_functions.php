<?php
// Functions used by the registration page and by the dashboard user form.

// Read the user fields from the submitted form
function read_user_form()
{
    $user = [];
    foreach (['first_name', 'last_name', 'sex', 'username', 'phone', 'email', 'user_type', 'status'] as $field) {
        $user[$field] = post($field);
    }
    return $user;
}

// Check all user fields. $id is 0 for a new user.
function check_user($user, $password, $confirm, $id = 0)
{
    $errors = [
        check_text($user['first_name'], 'First name', 50),
        check_text($user['last_name'], 'Last name', 50),
        check_option($user['sex'], ['Male', 'Female'], 'sex'),
        check_phone($user['phone']),
        check_email($user['email']),
        check_option($user['user_type'], ['Admin', 'Staff'], 'user type'),
        check_option($user['status'], ['Active', 'Not Active'], 'user status'),
    ];

    if (!preg_match('/^[A-Za-z0-9_]{4,30}$/', $user['username'])) {
        $errors[] = 'Username must have 4 to 30 letters, numbers or underscores.';
    } elseif (db_one('SELECT id FROM users WHERE username = ? AND id <> ?', [$user['username'], $id])) {
        $errors[] = 'This username is already used.';
    }

    if (db_one('SELECT id FROM users WHERE email = ? AND id <> ?', [$user['email'], $id])) {
        $errors[] = 'This email is already used.';
    }

    // When editing a user, an empty password means "keep the old one"
    if ($id === 0 || $password !== '') {
        if (strlen($password) < 8 || strlen($password) > 72) {
            $errors[] = 'Password must have 8 to 72 characters.';
        } elseif ($password !== $confirm) {
            $errors[] = 'The two passwords are not the same.';
        }
    }

    return array_filter($errors);     // remove the empty results
}

// Check the uploaded picture. Returns an error text, or '' if it is correct.
function check_picture()
{
    $file = $_FILES['picture'] ?? null;
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return '';                    // the picture is optional
    }
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) {
        return 'The picture must not be larger than 2 MB.';
    }
    $info = @getimagesize($file['tmp_name']);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)) {
        return 'The picture must be a JPG or PNG image.';
    }
    return '';
}

// Move the picture to /uploads with a new name. Returns the name, or '' if there is none.
function save_picture()
{
    if (($_FILES['picture']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return '';
    }
    $info = getimagesize($_FILES['picture']['tmp_name']);
    $name = bin2hex(random_bytes(12)) . ($info[2] === IMAGETYPE_PNG ? '.png' : '.jpg');
    $moved = move_uploaded_file($_FILES['picture']['tmp_name'], __DIR__ . '/../uploads/' . $name);
    return $moved ? $name : '';
}

// Delete an old picture from /uploads
function delete_picture($name)
{
    $path = __DIR__ . '/../uploads/' . $name;
    if ($name !== '' && is_file($path)) {
        unlink($path);
    }
}

// INSERT a new user
function add_user($user, $password, $picture)
{
    db_query(
        'INSERT INTO users (first_name, last_name, sex, username, password, phone, email, picture, user_type, status)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
        [
            $user['first_name'], $user['last_name'], $user['sex'], $user['username'],
            password_hash($password, PASSWORD_DEFAULT), $user['phone'], $user['email'],
            $picture, $user['user_type'], $user['status'],
        ]
    );
}
