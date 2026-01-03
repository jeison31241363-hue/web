<?php
session_start();
date_default_timezone_set('America/Caracas');

if (!isset($_SESSION['usuario_id'])) {
    exit("❌ Sesión no iniciada");
}

try {
    $conexion = new PDO("sqlite:sistema.db");
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $usuario_id = $_SESSION['usuario_id'];
    $ahora = date('Y-m-d H:i:s');
    $hoy = date('Y-m-d');

    if (isset($_POST['contenido'])) {
        $contenido = $_POST['contenido'];

        // Verificar si ya existe un reporte para hoy y este usuario
        $sql = "SELECT id FROM reportes WHERE DATE(hora) = :hoy AND usuario_id = :usuario_id";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            ':hoy' => $hoy,
            ':usuario_id' => $usuario_id
        ]);

        if ($stmt->fetch()) {
            // Actualizar
            $sql = "UPDATE reportes SET contenido = :contenido, hora = :hora 
                    WHERE DATE(hora) = :hoy AND usuario_id = :usuario_id";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([
                ':contenido' => $contenido,
                ':hora' => $ahora,
                ':hoy' => $hoy,
                ':usuario_id' => $usuario_id
            ]);
        } else {
            // Insertar
            $sql = "INSERT INTO reportes (contenido, hora, usuario_id) VALUES (:contenido, :hora, :usuario_id)";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([
                ':contenido' => $contenido,
                ':hora' => $ahora,
                ':usuario_id' => $usuario_id
            ]);
        }
    }

    echo "✅ Reporte guardado correctamente.";
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
