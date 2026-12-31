<?php
// Functions shared by all pages. Every page includes this file first.

require_once __DIR__ . '/../config/connection.php';
require_once __DIR__ . '/icons.php';

date_default_timezone_set('Africa/Mogadishu');

const SESSION_LIMIT   = 300;                 // 5 minutes, in seconds
const REMEMBER_COOKIE = 'remember_username';
const REMEMBER_TIME   = 604800;              // 7 days, in seconds

// Start the session. "httponly" means JavaScript cannot read the cookie.
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax', 'use_strict_mode' => true]);

/* ---------- Database ---------- */

// Run any SQL statement safely (prepared statement).
// Example: db_query('SELECT * FROM users WHERE id = ?', [5]);
function db_query($sql, $values = [])
{
    global $conn;
    $statement = $conn->prepare($sql);
    if ($values) {
        $statement->bind_param(str_repeat('s', count($values)), ...$values);
    }
    $statement->execute();
    return $statement->get_result();     // false for INSERT, UPDATE, DELETE
}

// Get all rows of a SELECT
function db_all($sql, $values = [])
{
    return db_query($sql, $values)->fetch_all(MYSQLI_ASSOC);
}

// Get one row of a SELECT (null if nothing is found)
function db_one($sql, $values = [])
{
    return db_query($sql, $values)->fetch_assoc();
}

/* ---------- Output and navigation ---------- */

// Print text safely inside HTML
function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

function redirect($page)
{
    header("Location: $page");
    exit;
}

// Save a message to show on the next page
function set_message($text, $type = 'success')
{
    $_SESSION['message'] = ['text' => $text, 'type' => $type];
}

// Show the saved message once
function show_message()
{
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        unset($_SESSION['message']);
        echo '<p class="message ' . e($message['type']) . '">' . e($message['text']) . '</p>';
    }
}

// Show the list of form errors
function show_errors($errors)
{
    if ($errors) {
        echo '<ul class="message error">';
        foreach ($errors as $error) {
            echo '<li>' . e($error) . '</li>';
        }
        echo '</ul>';
    }
}

// Print the <option> tags of a select box
function show_options($options, $selected)
{
    foreach ($options as $option) {
        $mark = ($option === $selected) ? ' selected' : '';
        echo '<option' . $mark . '>' . e($option) . '</option>';
    }
}

// Print a coloured label, for example: Ready, Paid, Active
function show_badge($text)
{
    $class = strtolower(str_replace(' ', '-', $text));
    echo '<span class="badge ' . e($class) . '">' . e($text) . '</span>';
}

// Print the user's picture, or the first letters if there is no picture
function show_picture($user, $folder)
{
    if ($user['picture'] !== '') {
        echo '<img class="avatar" src="' . e($folder . $user['picture']) . '" alt="">';
    } else {
        $letters = mb_substr($user['first_name'], 0, 1) . mb_substr($user['last_name'], 0, 1);
        echo '<span class="avatar">' . e(mb_strtoupper($letters)) . '</span>';
    }
}

/* ---------- Forms ---------- */

// Read one text field from the submitted form
function post($name)
{
    return is_string($_POST[$name] ?? null) ? trim($_POST[$name]) : '';
}

// Hidden secret code. It proves that the form was sent from our own website.
function form_token()
{
    if (empty($_SESSION['token'])) {
        $_SESSION['token'] = bin2hex(random_bytes(32));
    }
    echo '<input type="hidden" name="token" value="' . $_SESSION['token'] . '">';
}

// True when a form was submitted with the correct secret code
function form_submitted()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return false;
    }
    if (empty($_SESSION['token']) || !hash_equals($_SESSION['token'], post('token'))) {
        set_message('The form expired or the file was too large. Please try again.', 'error');
        redirect($_SERVER['REQUEST_URI']);
    }
    return true;
}

/* ---------- Validation: each function returns '' when the value is correct ---------- */

function check_text($value, $label, $max, $required = true)
{
    if ($required && $value === '') {
        return "$label is required.";
    }
    if (mb_strlen($value) > $max) {
        return "$label must not be longer than $max characters.";
    }
    return '';
}

function check_phone($value)
{
    return preg_match('/^\+?[0-9]{7,15}$/', $value) ? '' : 'Phone must have 7 to 15 digits.';
}

function check_email($value)
{
    $correct = filter_var($value, FILTER_VALIDATE_EMAIL) && strlen($value) <= 100;
    return $correct ? '' : 'Email is not correct.';
}

function check_date($value, $label)
{
    $date = DateTime::createFromFormat('Y-m-d', $value);
    return ($date && $date->format('Y-m-d') === $value) ? '' : "$label is not correct.";
}

function check_option($value, $options, $label)
{
    return in_array($value, $options, true) ? '' : "Choose a correct $label.";
}

/* ---------- Session ---------- */

// Delete the session and its cookie. $forget = true also deletes the "remember me" cookie.
function end_session($forget)
{
    $_SESSION = [];
    $cookie = session_get_cookie_params();
    setcookie(session_name(), '', time() - 3600, $cookie['path'], $cookie['domain']);
    session_destroy();

    if ($forget) {
        setcookie(REMEMBER_COOKIE, '', time() - 3600, '/');
    }
}
