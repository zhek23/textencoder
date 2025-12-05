<?php
// Конфигурация подключения к MySQL (XAMPP)
$DB_HOST = '127.0.0.1';
$DB_PORT = 3308;
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'user_form_db_eugene';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);
$mysqli->set_charset('utf8mb4');
?>
