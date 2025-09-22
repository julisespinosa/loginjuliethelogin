<?php
session_start();
include("conexion.php");


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['correo'];
    $clave  = $_POST['clave'];

    $sql = "SELECT * FROM login WHERE Correo = ? AND Clave = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $correo, $clave);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        
        $usuario = $resultado->fetch_assoc();

       
        $_SESSION['correo'] = $usuario['Correo'];
        $_SESSION['nombre'] = $usuario['Nombre'];
        $_SESSION['apellido'] = $usuario['Apellido'];

        
        header("Location: home.php");
        exit();
    } else {
        echo "<script>alert('Correo o contraseña incorrectos'); window.location='index.php';</script>";
    }
}
?>
