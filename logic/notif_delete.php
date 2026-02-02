<?php
session_start();
include '../config/db.php';

// Verificar sesión
if(!isset($_SESSION['uid'])){ header("Location: ../views/login.php"); exit(); }
$uid = $_SESSION['uid'];

// OPCIÓN 1: Borrar TODAS las notificaciones (Limpieza total)
if(isset($_GET['clear_all'])){
    $stmt = $conn->prepare("DELETE FROM notifications WHERE patient_id = ?");
    $stmt->bind_param("i", $uid);
    
    if($stmt->execute()){
        header("Location: ../views/dashboard.php?page=notifications&msg=cleared");
    }
    exit();
}


if(isset($_GET['id'])){
    $id = $_GET['id'];
    
    $stmt = $conn->prepare("DELETE FROM notifications WHERE id = ? AND patient_id = ?");
    $stmt->bind_param("ii", $id, $uid);
    
    if($stmt->execute()){
        header("Location: ../views/dashboard.php?page=notifications&msg=deleted");
    }
    exit();
}
?>