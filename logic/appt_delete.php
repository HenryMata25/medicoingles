<?php
session_start();
include '../config/db.php';

if(isset($_GET['id']) && isset($_SESSION['uid'])){
    $id = $_GET['id']; 
    $uid = $_SESSION['uid'];

    // SEGURIDAD: Solo borramos si pertenece al usuario Y está cancelada
    // Esto evita que borren citas activas por error.
    $sql = "DELETE FROM appointments WHERE id = ? AND patient_id = ? AND status = 'Cancelled'";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $id, $uid);

    if($stmt->execute()){
        header("Location: ../views/dashboard.php?page=appointments&msg=deleted");
    } else {
        header("Location: ../views/dashboard.php?page=appointments&error=fail");
    }
}
?>