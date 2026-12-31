<?php
// List of orders.
require_once '../includes/auth.php';

$orders = db_all(
    'SELECT orders.*, customers.name AS customer, services.name AS service, services.unit
     FROM orders
     JOIN customers ON customers.id = orders.customer_id
     JOIN services  ON services.id  = orders.service_id
     ORDER BY orders.id DESC'
);

$page_title = 'Orders';
$section = 'orders';
include '../includes/dash_header.php';
?>
<section class="panel">
    <div class="panel-head">
        <h2>All orders</h2>
        <a class="button" href="order_form.php"><?php icon('add'); ?> New order</a>
    </div>
    <div class="table-box">
        <table>
            <tr>
                <th>No.</th><th>Customer</th><th>Service</th><th class="num">Quantity</th><th class="num">Total</th>
                <th>Pickup</th><th>Status</th><th>Payment</th><th></th>
            </tr>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?= $order['id'] ?></td>
                    <td><?= e($order['customer']) ?></td>
                    <td><?= e($order['service']) ?></td>
                    <td class="num"><?= (float) $order['quantity'] . ' ' . e($order['unit']) ?></td>
                    <td class="num">$<?= e($order['total']) ?></td>
                    <td><?= e($order['pickup_date']) ?></td>
                    <td><?php show_badge($order['status']); ?></td>
                    <td><?php show_badge($order['payment']); ?></td>
                    <td class="actions">
                        <a href="order_form.php?id=<?= $order['id'] ?>">Edit</a>
                        <a class="danger" href="delete.php?table=orders&amp;id=<?= $order['id'] ?>">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <?= $orders ? '' : '<p>There are no orders yet.</p>' ?>
</section>
<?php include '../includes/dash_footer.php'; ?>
