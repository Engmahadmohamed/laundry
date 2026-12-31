<?php
// List of customers who collected their clothes (orders with the status "Delivered").
require_once '../includes/auth.php';

$orders = db_all(
    "SELECT orders.*, customers.name AS customer, customers.phone, services.name AS service, services.unit
     FROM orders
     JOIN customers ON customers.id = orders.customer_id
     JOIN services  ON services.id  = orders.service_id
     WHERE orders.status = 'Delivered'
     ORDER BY orders.collected_date DESC, orders.id DESC"
);

$page_title = 'Collected clothes';
$section = 'collected';
include '../includes/dash_header.php';
?>
<section class="panel">
    <div class="panel-head">
        <h2>Customers who collected their clothes</h2>
    </div>
    <div class="table-box">
        <table>
            <tr>
                <th>Order</th><th>Customer</th><th>Phone</th><th>Service</th>
                <th class="num">Quantity</th><th class="num">Total</th><th>Payment</th><th>Collected on</th>
            </tr>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><a href="order_form.php?id=<?= $order['id'] ?>"><?= $order['id'] ?></a></td>
                    <td><?= e($order['customer']) ?></td>
                    <td><?= e($order['phone']) ?></td>
                    <td><?= e($order['service']) ?></td>
                    <td class="num"><?= (float) $order['quantity'] . ' ' . e($order['unit']) ?></td>
                    <td class="num">$<?= e($order['total']) ?></td>
                    <td><?php show_badge($order['payment']); ?></td>
                    <td><?= e($order['collected_date'] ?? 'Not recorded') ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <?= $orders ? '' : '<p>Nobody has collected clothes yet.</p>' ?>
    <p>To add an order here, edit the order and change its status to Delivered.</p>
</section>
<?php include '../includes/dash_footer.php'; ?>
