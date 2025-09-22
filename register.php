<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo   = $_POST['correo'];
    $nombre   = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $clave    = $_POST['clave'];

    
    $check = $conn->prepare("SELECT * FROM login WHERE Correo = ?");
    $check->bind_param("s", $correo);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('⚠️ El correo ya está registrado. Usa otro.'); window.location='register.php';</script>";
        exit();
    }

    $sql = "INSERT INTO login (Correo, Nombre, Apellido, Clave) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $correo, $nombre, $apellido, $clave);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Usuario registrado con éxito'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('❌ Error al registrar el usuario'); window.location='register.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
<link rel="stylesheet" href="css/style.css">

</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow p-4">
                <h3 class="text-center mb-3">Crear Cuenta</h3>
                <form action="register.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Correo</label>
                        <input type="email" class="form-control" name="correo" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" class="form-control" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Apellido</label>
                        <input type="text" class="form-control" name="apellido" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Clave</label>
                        <input type="password" class="form-control" name="clave" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Registrar</button>
                </form>
                <div class="text-center mt-3">
                    <a href="index.php">¿Ya tienes cuenta? Inicia sesión</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
