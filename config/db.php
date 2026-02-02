<?php
// config/db.php
$host = 'localhost';
$user = 'admin';//<----- If your username is different, for example root, change it. In my case, it's admin.
$pass = 'admin'; // <--- IMPORTANT: If your database has a password, put it here.
$name = 'medicare_db';

$conn = new mysqli($host, $user, $pass, $name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>