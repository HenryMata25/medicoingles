<?php
session_start();
include '../config/db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['uid'])){
    $uid = $_SESSION['uid'];
    $sys = $_POST['sys'];
    $dia = $_POST['dia'];
    $hr = $_POST['hr'];
    
    $stmt = $conn->prepare("INSERT INTO vital_signs (patient_id, systolic, diastolic, heart_rate) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiii", $uid, $sys, $dia, $hr);
    
    if($stmt->execute()){
        header("Location: ../views/dashboard.php?page=home&success=vital_added");
    } else {
        header("Location: ../views/dashboard.php?page=home&error=db_error");
    }
}
?>