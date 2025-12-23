<?php
$conn = mysqli_connect('localhost', 'root', '', 'libarary_db');

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>