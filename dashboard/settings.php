<?php
// System information: the text of the home page (admin only).
require_once '../includes/auth.php';
admin_only();

$errors = [];
$settings = db_one('SELECT * FROM settings WHERE id = 1');

// field name => [label, maximum length]
$fields = [
    'site_name' => ['System name', 60],
    'tagline'   => ['Tagline', 150],
    'welcome'   => ['Home page text', 500],
    'footer'    => ['Footer text', 150],
];

if (form_submitted()) {
    foreach ($fields as $name => [$label, $max]) {
        $settings[$name] = post($name);
        $errors[] = check_text($settings[$name], $label, $max);
    }
    $errors = array_filter($errors);

    if (!$errors) {
        db_query(
            'UPDATE settings SET site_name = ?, tagline = ?, welcome = ?, footer = ? WHERE id = 1',
            [$settings['site_name'], $settings['tagline'], $settings['welcome'], $settings['footer']]
        );
        set_message('Settings saved.');
        redirect('settings.php');
    }
}

$page_title = 'Settings';
$section = 'settings';
include '../includes/dash_header.php';
?>
<section class="panel">
    <?php show_errors($errors); ?>
    <form class="form" method="post">
        <?php form_token(); ?>
        <?php foreach ($fields as $name => [$label, $max]): ?>
            <label><?= $label ?>
                <input type="text" name="<?= $name ?>" value="<?= e($settings[$name]) ?>" maxlength="<?= $max ?>" required>
            </label>
        <?php endforeach; ?>
        <div class="buttons">
            <button type="submit">Save settings</button>
        </div>
    </form>
</section>
<?php include '../includes/dash_footer.php'; ?>
