<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: Pantalla de ingreso.html");
    exit;
}

try {
    $conexion = new PDO("sqlite:sistema.db");
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_POST['hora'])) {
        $hora = $_POST['hora'];

        // Borrar todos los registros de esa hora exacta
        $sql = "DELETE FROM filtrados WHERE strftime('%Y-%m-%d %H:%M', hora) = :hora AND usuario_id = :usuario_id";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':hora', $hora);
        $stmt->bindParam(':usuario_id', $_SESSION['usuario_id']);
        $stmt->execute();

        echo "✅ Registros de la hora $hora eliminados correctamente.";
    } else {
        echo "❌ No se recibió la hora.";
    }
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
