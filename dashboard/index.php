<?php
// Dashboard home: totals and latest orders.
require_once '../includes/auth.php';

$totals = db_one(
    "SELECT COUNT(*) AS orders,
            COALESCE(SUM(status IN ('Received', 'Washing')), 0) AS in_progress,
            COALESCE(SUM(status = 'Ready'), 0) AS ready,
            COALESCE(SUM(IF(payment = 'Paid', total, 0)), 0) AS income
     FROM orders"
);
$latest = db_all(
    'SELECT orders.*, customers.name AS customer, services.name AS service
     FROM orders
     JOIN customers ON customers.id = orders.customer_id
     JOIN services  ON services.id  = orders.service_id
     ORDER BY orders.id DESC LIMIT 5'
);
$waiting = db_all("SELECT * FROM users WHERE status = 'Not Active' OR reset_requested = 1 ORDER BY id");

$page_title = 'Dashboard';
$section = 'index';
include '../includes/dash_header.php';
?>
<div class="totals">
    <div><?php icon('orders'); ?><b><?= e($totals['orders']) ?></b> All orders</div>
    <div><?php icon('services'); ?><b><?= e($totals['in_progress']) ?></b> In progress</div>
    <div><?php icon('ready'); ?><b><?= e($totals['ready']) ?></b> Ready for pickup</div>
    <div><?php icon('money'); ?><b>$<?= number_format($totals['income'], 2) ?></b> Money received</div>
</div>

<?php if (is_admin() && $waiting): ?>
    <section class="panel">
        <h2>Users who need you</h2>
        <ul class="plain-list">
            <?php foreach ($waiting as $user): ?>
                <li>
                    <a href="user_form.php?id=<?= $user['id'] ?>"><?= e($user['first_name'] . ' ' . $user['last_name']) ?></a>
                    <?= $user['reset_requested'] ? 'forgot the password' : 'is not active' ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>

<section class="panel">
    <div class="panel-head">
        <h2>Latest orders</h2>
        <a class="button" href="order_form.php"><?php icon('add'); ?> New order</a>
    </div>
    <div class="table-box">
        <table>
            <tr><th>No.</th><th>Customer</th><th>Service</th><th class="num">Total</th><th>Pickup</th><th>Status</th></tr>
            <?php foreach ($latest as $order): ?>
                <tr>
                    <td><a href="order_form.php?id=<?= $order['id'] ?>"><?= $order['id'] ?></a></td>
                    <td><?= e($order['customer']) ?></td>
                    <td><?= e($order['service']) ?></td>
                    <td class="num">$<?= e($order['total']) ?></td>
                    <td><?= e($order['pickup_date']) ?></td>
                    <td><?php show_badge($order['status']); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <?= $latest ? '' : '<p>There are no orders yet.</p>' ?>
</section>
<?php include '../includes/dash_footer.php'; ?>
