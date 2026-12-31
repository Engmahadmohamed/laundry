<?php
// Delete one record of any table. It first asks the user to confirm.
require_once '../includes/auth.php';
require_once '../includes/user_functions.php';

// The only tables that can be used here, and the column that shows the record's name
$tables = [
    'orders'    => 'id',
    'customers' => 'name',
    'services'  => 'name',
    'users'     => 'username',
];

$table = is_string($_GET['table'] ?? null) ? $_GET['table'] : '';
$id = (int) ($_GET['id'] ?? 0);

if (!isset($tables[$table])) {
    redirect('index.php');
}
if (!in_array($table, ['orders', 'customers'], true)) {
    admin_only();
}

$record = db_one("SELECT * FROM $table WHERE id = ?", [$id]);
if (!$record) {
    set_message('That record does not exist.', 'error');
    redirect("$table.php");
}
if ($table === 'users' && $id == $current_user['id']) {
    set_message('You cannot delete your own account.', 'error');
    redirect('users.php');
}

if (form_submitted()) {
    try {
        db_query("DELETE FROM $table WHERE id = ?", [$id]);
        if ($table === 'users') {
            delete_picture($record['picture']);
        }
        set_message('Deleted.');
    } catch (mysqli_sql_exception $error) {
        // The foreign key stops us from deleting a customer or service that has orders
        set_message('You cannot delete this because it has orders. Delete the orders first.', 'error');
    }
    redirect("$table.php");
}

$type = rtrim($table, 's');     // orders -> order
$name = $record[$tables[$table]];

$page_title = "Delete $type";
$section = $table;
include '../includes/dash_header.php';
?>
<section class="panel">
    <p>Do you want to delete <?= $type ?> <b><?= e($name) ?></b>? You cannot undo this.</p>
    <form method="post">
        <?php form_token(); ?>
        <div class="buttons">
            <button type="submit" class="danger">Delete <?= $type ?></button>
            <a class="button light" href="<?= $table ?>.php">Cancel</a>
        </div>
    </form>
</section>
<?php include '../includes/dash_footer.php'; ?>
