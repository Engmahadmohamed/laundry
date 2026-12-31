<?php
// Connection page: connects the project to the MySQL database.

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';            // XAMPP has no password by default
$db_name = 'laundry_db';
$db_port = 3306;

// Report every database error as an exception
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name, $db_port);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $error) {
    exit('Could not connect to the database. Start MySQL and import database/laundry_db.sql.');
}
