<?php
session_start();
include '../config/db.php';

// Option A: Mark only one as read by clicking on it
if(isset($_GET['id']) && isset($_SESSION['uid'])){
    $id = $_GET['id'];
    $uid = $_SESSION['uid'];

    $conn->query("UPDATE notifications SET is_read = 1 WHERE id = $id AND patient_id = $uid");

    // Redirect back to the dashboard (or wherever you want)
    header("Location: ../views/dashboard.php");
}

// Option B: Mark ALL as read
if(isset($_GET['all']) && isset($_SESSION['uid'])){
    $uid = $_SESSION['uid'];
    $conn->query("UPDATE notifications SET is_read = 1 WHERE patient_id = $uid");
    header("Location: ../views/dashboard.php");
}
?>