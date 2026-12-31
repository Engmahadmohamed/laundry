<?php
// Add a new service, or edit a service when the link has an id (admin only).
require_once '../includes/auth.php';
admin_only();

$id = (int) ($_GET['id'] ?? 0);
$errors = [];
$units = ['kg', 'piece'];
$service = ['name' => '', 'description' => '', 'price' => '', 'unit' => 'kg'];

if ($id) {
    $service = db_one('SELECT * FROM services WHERE id = ?', [$id]);
    if (!$service) {
        set_message('That service does not exist.', 'error');
        redirect('services.php');
    }
}

if (form_submitted()) {
    foreach (['name', 'description', 'price', 'unit'] as $field) {
        $service[$field] = post($field);
    }
    $errors = [
        check_text($service['name'], 'Name', 60),
        check_text($service['description'], 'Description', 200, false),
        check_option($service['unit'], $units, 'unit'),
    ];
    if (!is_numeric($service['price']) || $service['price'] < 0.01 || $service['price'] > 10000) {
        $errors[] = 'Price must be a number from 0.01 to 10000.';
    }
    $errors = array_filter($errors);

    if (!$errors) {
        $values = [$service['name'], $service['description'], $service['price'], $service['unit']];
        if ($id) {
            $values[] = $id;
            db_query('UPDATE services SET name = ?, description = ?, price = ?, unit = ? WHERE id = ?', $values);
        } else {
            db_query('INSERT INTO services (name, description, price, unit) VALUES (?, ?, ?, ?)', $values);
        }
        set_message('Service saved.');
        redirect('services.php');
    }
}

$page_title = $id ? 'Edit service' : 'Add service';
$section = 'services';
include '../includes/dash_header.php';
?>
<section class="panel">
    <?php show_errors($errors); ?>
    <form class="form" method="post">
        <?php form_token(); ?>
        <label>Name
            <input type="text" name="name" value="<?= e($service['name']) ?>" maxlength="60" required>
        </label>
        <label>Description (optional)
            <input type="text" name="description" value="<?= e($service['description']) ?>" maxlength="200">
        </label>
        <label>Price ($)
            <input type="number" name="price" value="<?= e($service['price']) ?>" min="0.01" max="10000" step="0.01" required>
        </label>
        <label>Price is per
            <select name="unit"><?php show_options($units, $service['unit']); ?></select>
        </label>
        <div class="buttons">
            <button type="submit">Save service</button>
            <a class="button light" href="services.php">Cancel</a>
        </div>
    </form>
</section>
<?php include '../includes/dash_footer.php'; ?>
