<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['correo'];
    $nueva_clave = $_POST['nueva_clave'];

    
    $check = $conn->prepare("SELECT * FROM login WHERE Correo = ?");
    $check->bind_param("s", $correo);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        
        $sql = "UPDATE login SET Clave = ? WHERE Correo = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $nueva_clave, $correo);

        if ($stmt->execute()) {
            echo "<script>alert('✅ Contraseña actualizada con éxito'); window.location='index.php';</script>";
        } else {
            echo "<script>alert('❌ Error al actualizar la contraseña'); window.location='forgot_password.php';</script>";
        }
    } else {
        echo "<script>alert('⚠️ El correo no está registrado'); window.location='forgot_password.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperar contraseña</title>
<link rel="stylesheet" href="css/style.css">

</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow p-4">
                <h3 class="text-center mb-3">Recuperar Contraseña</h3>
                <form action="forgot_password.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Correo</label>
                        <input type="email" class="form-control" name="correo" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nueva Contraseña</label>
                        <input type="password" class="form-control" name="nueva_clave" required>
                    </div>
                    <button type="submit" class="btn btn-warning w-100">Actualizar Contraseña</button>
                </form>
                <div class="text-center mt-3">
                    <a href="index.php">Volver al login</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
