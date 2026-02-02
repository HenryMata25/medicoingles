<?php
session_start();
include '../config/db.php'; // Conexión a BD

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fn = $_POST['fname']; 
    $ln = $_POST['lname']; 
    $em = $_POST['email']; 
    $pw = $_POST['pass'];
    
    // --- SEGURIDAD 1: VALIDAR LONGITUD DE CONTRASEÑA ---
    // Si la contraseña tiene menos de 6 caracteres, devolvemos error.
    if (strlen($pw) < 6) {
        header("Location: ../views/register.php?error=Password must be at least 6 characters!");
        exit(); // Detiene el código aquí, no guarda nada.
    }

    // --- SEGURIDAD 2: VALIDAR DUPLICADOS ---
    $check = $conn->query("SELECT id FROM patients WHERE email='$em'");
    
    if($check->num_rows > 0){
        header("Location: ../views/register.php?error=Email already registered");
        exit();
    } 

    // Si pasó las validaciones, encriptamos y guardamos
    $hash = password_hash($pw, PASSWORD_DEFAULT);
    $sql = "INSERT INTO patients (first_name, last_name, email, password) VALUES ('$fn', '$ln', '$em', '$hash')";
    
    if($conn->query($sql)){ 
        header("Location: ../views/login.php?success=Account created! Please login"); 
    } else {
        header("Location: ../views/register.php?error=Database error");
    }
}
?>