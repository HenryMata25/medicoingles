<?php
session_start();
include '../config/db.php';

if(isset($_GET['id']) && isset($_SESSION['uid'])){
    $appt_id = $_GET['id'];
    $uid = $_SESSION['uid'];
    
    // Solo permitimos cancelar si la cita pertenece al usuario logueado
    $sql = "UPDATE appointments SET status = 'Cancelled' WHERE id = ? AND patient_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $appt_id, $uid);
    
    if($stmt->execute()){
        // Crear notificación automática
        $conn->query("INSERT INTO notifications (patient_id, message) VALUES ($uid, 'Appointment #$appt_id was cancelled successfully.')");
        header("Location: ../views/dashboard.php?page=appointments&msg=cancelled");
    } else {
        header("Location: ../views/dashboard.php?page=appointments&error=fail");
    }
}
?>