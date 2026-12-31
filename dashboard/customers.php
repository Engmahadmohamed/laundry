<?php
// List of customers.
require_once '../includes/auth.php';

$customers = db_all(
    'SELECT customers.*, COUNT(orders.id) AS orders
     FROM customers LEFT JOIN orders ON orders.customer_id = customers.id
     GROUP BY customers.id ORDER BY customers.name'
);

$page_title = 'Customers';
$section = 'customers';
include '../includes/dash_header.php';
?>
<section class="panel">
    <div class="panel-head">
        <h2>All customers</h2>
        <a class="button" href="customer_form.php"><?php icon('add'); ?> Add customer</a>
    </div>
    <div class="table-box">
        <table>
            <tr><th>Name</th><th>Phone</th><th>Address</th><th class="num">Orders</th><th></th></tr>
            <?php foreach ($customers as $customer): ?>
                <tr>
                    <td><?= e($customer['name']) ?></td>
                    <td><?= e($customer['phone']) ?></td>
                    <td><?= e($customer['address']) ?></td>
                    <td class="num"><?= $customer['orders'] ?></td>
                    <td class="actions">
                        <a href="customer_form.php?id=<?= $customer['id'] ?>">Edit</a>
                        <a class="danger" href="delete.php?table=customers&amp;id=<?= $customer['id'] ?>">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <?= $customers ? '' : '<p>There are no customers yet.</p>' ?>
</section>
<?php include '../includes/dash_footer.php'; ?>
