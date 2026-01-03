<?php
session_start();
date_default_timezone_set('America/Caracas');

if (!isset($_SESSION['usuario_id'])) {
    exit("❌ Sesión no iniciada");
}

try {
    $conexion = new PDO("sqlite:sistema.db");
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $ahora = date('Y-m-d H:i:s');
    $usuario_id = $_SESSION['usuario_id'];

    // Filtrado multimedia
    if (isset($_POST['entrada_multimedia']) && isset($_POST['salida_multimedia'])) {
        $entrada = (int)$_POST['entrada_multimedia'];
        $salida  = (int)$_POST['salida_multimedia'];
        $diferencia = $entrada - $salida;

        $sql = "INSERT INTO filtrados (metodo, presion_entrada, presion_salida, diferencia, usuario_id, hora)
                VALUES ('Filtrado multimedia', :entrada, :salida, :diferencia, :usuario_id, :hora)";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            ':entrada' => $entrada,
            ':salida' => $salida,
            ':diferencia' => $diferencia,
            ':usuario_id' => $usuario_id,
            ':hora' => $ahora
        ]);
    }

    // Filtrado de mangas
    if (isset($_POST['entrada_mangas']) && isset($_POST['salida_mangas'])) {
        $entrada = (int)$_POST['entrada_mangas'];
        $salida  = (int)$_POST['salida_mangas'];
        $diferencia = $entrada - $salida;

        $sql = "INSERT INTO filtrados (metodo, presion_entrada, presion_salida, diferencia, usuario_id, hora)
                VALUES ('Filtrado de mangas', :entrada, :salida, :diferencia, :usuario_id, :hora)";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            ':entrada' => $entrada,
            ':salida' => $salida,
            ':diferencia' => $diferencia,
            ':usuario_id' => $usuario_id,
            ':hora' => $ahora
        ]);
    }

    // Filtrado de cartucho
    if (isset($_POST['entrada_cartucho']) && isset($_POST['salida_cartucho'])) {
        $entrada = (int)$_POST['entrada_cartucho'];
        $salida  = (int)$_POST['salida_cartucho'];
        $diferencia = $entrada - $salida;

        $sql = "INSERT INTO filtrados (metodo, presion_entrada, presion_salida, diferencia, usuario_id, hora)
                VALUES ('Filtrado de cartucho', :entrada, :salida, :diferencia, :usuario_id, :hora)";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            ':entrada' => $entrada,
            ':salida' => $salida,
            ':diferencia' => $diferencia,
            ':usuario_id' => $usuario_id,
            ':hora' => $ahora
        ]);
    }

    echo "✅ Presiones guardadas correctamente.";
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
