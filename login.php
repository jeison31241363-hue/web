<?php
session_start(); // Iniciar sesión

$conexion = new PDO("sqlite:sistema.db");

$usuario = $_POST['usuario'];
$contrasena = $_POST['contrasena'];

$sql = "SELECT * FROM usuarios WHERE usuario = :usuario AND contrasena = :contrasena";
$stmt = $conexion->prepare($sql);
$stmt->bindParam(':usuario', $usuario);
$stmt->bindParam(':contrasena', $contrasena);
$stmt->execute();

$fila = $stmt->fetch(PDO::FETCH_ASSOC);

if ($fila) {
    // Guardar en sesión tanto el nombre como el ID
    $_SESSION['usuario'] = $fila['usuario'];
    $_SESSION['usuario_id'] = $fila['id'];

    if ($fila['rol'] == 'administrador') {
        header("Location: administrador.html");
        exit;
    } elseif ($fila['rol'] == 'operador') {
        header("Location: reportes.php");
        exit;
    }
} else {
    echo "Usuario o contraseña incorrectos";
}
?>
