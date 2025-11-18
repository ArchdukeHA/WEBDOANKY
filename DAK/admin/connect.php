<?php
$hostname = 'localhost';
$username = 'root';
$password = '';
$database = 'webphp';

$conn = mysqli_connect($hostname, $username, $password, $database);

mysqli_query($conn, 'set names "utf8"');
?>
