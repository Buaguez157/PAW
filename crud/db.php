<?php
$host = '127.0.0.1:3307';
$user = 'root';
$pass = '';
$dbname = 'db_crud_example';

$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die('Connection failed: ' . mysqli_connect_error());
}
?>