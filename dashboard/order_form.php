<?php
// Add a new order, or edit an order when the link has an id.
require_once '../includes/auth.php';

$id = (int) ($_GET['id'] ?? 0);
$errors = [];
$statuses = ['Received', 'Washing', 'Ready', 'Delivered'];
$payments = ['Unpaid', 'Paid'];
$customers = db_all('SELECT id, name, phone FROM customers ORDER BY name');
$services  = db_all('SELECT * FROM services ORDER BY name');

if ($id) {
    $order = $old_order = db_one('SELECT * FROM orders WHERE id = ?', [$id]);
    if (!$order) {
        set_message('That order does not exist.', 'error');
        redirect('orders.php');
    }
} else {
    $old_order = null;
    $order = [
        'customer_id' => '', 'service_id' => '', 'quantity' => '', 'status' => 'Received', 'payment' => 'Unpaid',
        'order_date' => date('Y-m-d'), 'pickup_date' => date('Y-m-d', strtotime('+2 days')),
    ];
}

if (form_submitted()) {
    foreach (['customer_id', 'service_id', 'quantity', 'order_date', 'pickup_date', 'status', 'payment'] as $field) {
        $order[$field] = post($field);
    }

    $customer = db_one('SELECT id FROM customers WHERE id = ?', [$order['customer_id']]);
    $service  = db_one('SELECT * FROM services WHERE id = ?', [$order['service_id']]);
    $errors = [
        $customer ? '' : 'Choose a customer.',
        $service ? '' : 'Choose a service.',
        check_date($order['order_date'], 'Order date'),
        check_date($order['pickup_date'], 'Pickup date'),
        check_option($order['status'], $statuses, 'status'),
        check_option($order['payment'], $payments, 'payment'),
    ];
    if (!is_numeric($order['quantity']) || $order['quantity'] < 0.01 || $order['quantity'] > 1000) {
        $errors[] = 'Quantity must be a number from 0.01 to 1000.';
    }
    if ($order['pickup_date'] < $order['order_date']) {
        $errors[] = 'Pickup date must not be before the order date.';
    }
    $errors = array_filter($errors);

    if (!$errors) {
        // An old order keeps its old price, unless the service was changed
        $same_service = $old_order && $old_order['service_id'] == $service['id'];
        $unit_price   = $same_service ? $old_order['unit_price'] : $service['price'];
        $quantity     = round((float) $order['quantity'], 2);
        $total        = round($quantity * $unit_price, 2);

        // Save the day the customer collected the clothes (only for the status "Delivered")
        $collected_date = null;
        if ($order['status'] === 'Delivered') {
            $was_delivered  = $old_order && $old_order['status'] === 'Delivered';
            $collected_date = $was_delivered ? $old_order['collected_date'] : date('Y-m-d');
        }

        $values = [
            $customer['id'], $service['id'], $quantity, $unit_price, $total,
            $order['order_date'], $order['pickup_date'], $order['status'], $order['payment'],
            $collected_date,
        ];
        if ($id) {
            $values[] = $id;
            db_query(
                'UPDATE orders SET customer_id = ?, service_id = ?, quantity = ?, unit_price = ?, total = ?,
                        order_date = ?, pickup_date = ?, status = ?, payment = ?, collected_date = ? WHERE id = ?',
                $values
            );
        } else {
            db_query(
                'INSERT INTO orders (customer_id, service_id, quantity, unit_price, total,
                                     order_date, pickup_date, status, payment, collected_date)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                $values
            );
        }
        set_message('Order saved. Total: $' . number_format($total, 2));
        redirect('orders.php');
    }
}

$page_title = $id ? "Edit order $id" : 'New order';
$section = 'orders';
include '../includes/dash_header.php';
?>
<section class="panel">
    <?php show_errors($errors); ?>
    <form class="form" method="post">
        <?php form_token(); ?>
        <label>Customer
            <select name="customer_id" required>
                <option value="">Choose</option>
                <?php foreach ($customers as $row): ?>
                    <option value="<?= $row['id'] ?>" <?= $row['id'] == $order['customer_id'] ? 'selected' : '' ?>><?= e($row['name'] . ' - ' . $row['phone']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Service
            <select name="service_id" required>
                <option value="">Choose</option>
                <?php foreach ($services as $row): ?>
                    <option value="<?= $row['id'] ?>" <?= $row['id'] == $order['service_id'] ? 'selected' : '' ?>><?= e($row['name'] . ' - $' . $row['price'] . ' per ' . $row['unit']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Quantity (kg or pieces)
            <input type="number" name="quantity" value="<?= e($order['quantity']) ?>" min="0.01" max="1000" step="0.01" required>
        </label>
        <label>Payment
            <select name="payment"><?php show_options($payments, $order['payment']); ?></select>
        </label>
        <label>Order date
            <input type="date" name="order_date" value="<?= e($order['order_date']) ?>" required>
        </label>
        <label>Pickup date
            <input type="date" name="pickup_date" value="<?= e($order['pickup_date']) ?>" required>
        </label>
        <label>Status
            <select name="status"><?php show_options($statuses, $order['status']); ?></select>
        </label>
        <div class="buttons">
            <button type="submit">Save order</button>
            <a class="button light" href="orders.php">Cancel</a>
        </div>
    </form>
    <p>The total is calculated when you save. New customer? <a href="customer_form.php">Add the customer first</a>.</p>
</section>
<?php include '../includes/dash_footer.php'; ?>
