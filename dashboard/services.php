<?php
// List of services (admin only).
require_once '../includes/auth.php';
admin_only();

$services = db_all('SELECT * FROM services ORDER BY name');

$page_title = 'Services';
$section = 'services';
include '../includes/dash_header.php';
?>
<section class="panel">
    <div class="panel-head">
        <h2>All services</h2>
        <a class="button" href="service_form.php"><?php icon('add'); ?> Add service</a>
    </div>
    <div class="table-box">
        <table>
            <tr><th>Name</th><th>Description</th><th class="num">Price</th><th></th></tr>
            <?php foreach ($services as $service): ?>
                <tr>
                    <td><?= e($service['name']) ?></td>
                    <td><?= e($service['description']) ?></td>
                    <td class="num">$<?= e($service['price']) ?> per <?= e($service['unit']) ?></td>
                    <td class="actions">
                        <a href="service_form.php?id=<?= $service['id'] ?>">Edit</a>
                        <a class="danger" href="delete.php?table=services&amp;id=<?= $service['id'] ?>">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <?= $services ? '' : '<p>There are no services yet.</p>' ?>
</section>
<?php include '../includes/dash_footer.php'; ?>
