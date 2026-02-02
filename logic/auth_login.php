<?php
session_start();
include '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $em = $_POST['email']; 
    $pw = $_POST['pass'];

    $res = $conn->query("SELECT * FROM patients WHERE email='$em'");

    if($res->num_rows > 0){
        $row = $res->fetch_assoc();
      // Verify encrypted password
        if(password_verify($pw, $row['password'])){
            $_SESSION['uid'] = $row['id'];
            $_SESSION['name'] = $row['first_name']." ".$row['last_name'];
            header("Location: ../views/dashboard.php"); 
        } else {
            header("Location: ../views/login.php?error=Invalid password");
        }
    } else {
        header("Location: ../views/login.php?error=User not found");
    }
}
?>