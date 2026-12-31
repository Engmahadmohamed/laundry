<?php
// Add a new customer, or edit a customer when the link has an id.
require_once '../includes/auth.php';

$id = (int) ($_GET['id'] ?? 0);
$errors = [];
$customer = ['name' => '', 'phone' => '', 'address' => ''];

if ($id) {
    $customer = db_one('SELECT * FROM customers WHERE id = ?', [$id]);
    if (!$customer) {
        set_message('That customer does not exist.', 'error');
        redirect('customers.php');
    }
}

if (form_submitted()) {
    $customer = ['name' => post('name'), 'phone' => post('phone'), 'address' => post('address')];
    $errors = array_filter([
        check_text($customer['name'], 'Name', 100),
        check_phone($customer['phone']),
        check_text($customer['address'], 'Address', 150, false),
    ]);

    if (!$errors) {
        $values = [$customer['name'], $customer['phone'], $customer['address']];
        if ($id) {
            $values[] = $id;
            db_query('UPDATE customers SET name = ?, phone = ?, address = ? WHERE id = ?', $values);
        } else {
            db_query('INSERT INTO customers (name, phone, address) VALUES (?, ?, ?)', $values);
        }
        set_message('Customer saved.');
        redirect('customers.php');
    }
}

$page_title = $id ? 'Edit customer' : 'Add customer';
$section = 'customers';
include '../includes/dash_header.php';
?>
<section class="panel">
    <?php show_errors($errors); ?>
    <form class="form" method="post">
        <?php form_token(); ?>
        <label>Name
            <input type="text" name="name" value="<?= e($customer['name']) ?>" maxlength="100" required>
        </label>
        <label>Phone
            <input type="tel" name="phone" value="<?= e($customer['phone']) ?>" maxlength="16" required>
        </label>
        <label>Address (optional)
            <input type="text" name="address" value="<?= e($customer['address']) ?>" maxlength="150">
        </label>
        <div class="buttons">
            <button type="submit">Save customer</button>
            <a class="button light" href="customers.php">Cancel</a>
        </div>
    </form>
</section>
<?php include '../includes/dash_footer.php'; ?>
