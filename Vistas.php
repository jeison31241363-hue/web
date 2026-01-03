<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: Pantalla de ingreso.html");
    exit;
}

$hoy = date('Y-m-d'); // Día actual

try {
    $conexion = new PDO("sqlite:sistema.db");
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Consulta original
    $sql = "SELECT f.id, f.metodo, f.presion_entrada, f.presion_salida, f.diferencia, f.hora, u.usuario
            FROM filtrados f
            LEFT JOIN usuarios u ON f.usuario_id = u.id
            ORDER BY f.id ASC";
    $filtrados = $conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);

    // SEPARACIÓN DE DATOS POR MÉTODO
    // Usamos los nombres exactos que insertas en tu archivo 'guardar_todo.php'
    $multimedia = array_filter($filtrados, function($f) { return $f['metodo'] === 'Filtrado multimedia'; });
    $mangas     = array_filter($filtrados, function($f) { return $f['metodo'] === 'Filtrado de mangas'; });
    $cartucho   = array_filter($filtrados, function($f) { return $f['metodo'] === 'Filtrado de cartucho'; });

} catch (PDOException $e) {
    die("❌ Error: " . $e->getMessage());
}
// Consultar el reporte del día
$sqlReporte = "SELECT contenido, hora, u.usuario 
            FROM reportes r
            LEFT JOIN usuarios u ON r.usuario_id = u.id
            WHERE DATE(r.hora) = :hoy
            ORDER BY r.hora DESC LIMIT 1";
$stmt = $conexion->prepare($sqlReporte);
$stmt->bindParam(':hoy', $hoy);
$stmt->execute();
$reporte = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Vista de Filtrados por Procesos</title>
    <link rel="stylesheet" type="text/css" href="Diseño.css">
    <style>
        table { width: 100%; margin-bottom: 40px; border-collapse: collapse; }
        h3 { color: #1f13a1; border-bottom: 2px solid #ccc; padding-bottom: 5px; margin-top: 30px; }
    </style>
</head>
<body>
    <header>
        <nav class="menu">
            <div class="menu-centro">
                <a href="Reportes.php" class="btn">Reporte</a>
                <a href="Vistas.php" class="btn">Vista</a>
                <a href="imprimir.php" class="btn">Imprimir</a>
            </div>
            <div class="menu-derecha">
                <a href="logout.php" class="btn salir">Salir</a>
            </div>
        </nav>
    </header>

<main>
    <h1>Vista de Registros Totales</h1>
    <h2>Fecha actual: <?= htmlspecialchars($hoy) ?></h2>

    <h3>Filtrado Multimedia</h3>
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>ID</th>
                <th>Entrada</th>
                <th>Salida</th>
                <th>Diferencia</th>
                <th>Hora</th>
                <th>Usuario</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($multimedia as $f): ?>
            <tr>
                <td><?= $f['id'] ?></td>
                <td><?= $f['presion_entrada'] ?></td>
                <td><?= $f['presion_salida'] ?></td>
                <td><?= $f['diferencia'] ?></td>
                <td><?= date('H:i', strtotime($f['hora'])) ?></td>
                <td><?= $f['usuario'] ?? 'Sin usuario' ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h3>Filtrado de Mangas</h3>
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>ID</th>
                <th>Entrada</th>
                <th>Salida</th>
                <th>Diferencia</th>
                <th>Hora</th>
                <th>Usuario</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($mangas as $f): ?>
            <tr>
                <td><?= $f['id'] ?></td>
                <td><?= $f['presion_entrada'] ?></td>
                <td><?= $f['presion_salida'] ?></td>
                <td><?= $f['diferencia'] ?></td>
                <td><?= date('H:i', strtotime($f['hora'])) ?></td>
                <td><?= $f['usuario'] ?? 'Sin usuario' ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h3>Filtrado de Cartucho</h3>
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>ID</th>
                <th>Entrada</th>
                <th>Salida</th>
                <th>Diferencia</th>
                <th>Hora</th>
                <th>Usuario</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($cartucho as $f): ?>
            <tr>
                <td><?= $f['id'] ?></td>
                <td><?= $f['presion_entrada'] ?></td>
                <td><?= $f['presion_salida'] ?></td>
                <td><?= $f['diferencia'] ?></td>
                <td><?= date('H:i', strtotime($f['hora'])) ?></td>
                <td><?= $f['usuario'] ?? 'Sin usuario' ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
        <h3>Reporte del operador</h3>
        <?php if ($reporte): ?>
            <div style="background:#001B48; color:#B0E0E6; padding:15px; border-radius:8px; margin-top:20px;">
                <p><strong>Usuario:</strong> <?= htmlspecialchars($reporte['usuario'] ?? 'Sin usuario') ?></p>
                <p><strong>Hora:</strong> <?= date('d/m/Y H:i', strtotime($reporte['hora'])) ?></p>
                <p><strong>Contenido:</strong></p>
                <p><?= nl2br(htmlspecialchars($reporte['contenido'])) ?></p>
            </div>
        <?php else: ?>
            <p style="color:gray;">No hay reporte registrado para hoy.</p>
        <?php endif; ?>


    <?php
        // Agrupar por hora
        $horas = [];
        foreach ($filtrados as $f) {
            $horaClave = date('Y-m-d H:i', strtotime($f['hora'])); // minuto exacto
            $horas[$horaClave] = true;
        }
    ?>

    <!-- Botón para abrir el panel de eliminación -->
    <div id="abrir-eliminar">🗑️ Eliminar por hora</div>
    <!-- Panel lateral oculto para eliminar -->
    <div id="panel-eliminar">
        <h3>Eliminar registros por hora</h3>
        <ul>
            <?php foreach (array_keys($horas) as $hora): ?>
                <li>
                    <?= htmlspecialchars($hora) ?>
                    <button type="button" class="btn salir" onclick="eliminarHora('<?= $hora ?>')">Eliminar</button>
                </li>
            <?php endforeach; ?>
        </ul>
        <div id="mensaje-eliminar"></div>
    </div>


</main>

<footer>
    <p>&copy; 2026 Planta desalinizadora Bicentenario. Todos los derechos reservados.</p>
</footer>
    <script>
        // Abrir y cerrar el panel lateral de eliminación
        document.getElementById("abrir-eliminar").onclick = function() {
            const panel = document.getElementById("panel-eliminar");
            panel.classList.toggle("abierto");
        };

        // Función para eliminar por hora con fetch
        function eliminarHora(hora) {
            if (!confirm("¿Seguro que quieres eliminar los registros de la hora " + hora + "?")) return;

            fetch("eliminar_por_hora.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "hora=" + encodeURIComponent(hora)
            })
            .then(respuesta => respuesta.text())
            .then(texto => { 
                document.getElementById("mensaje-eliminar").innerText = texto;
                location.reload(); // recarga la vista para actualizar las tablas
            })
            .catch(error => {
                document.getElementById("mensaje-eliminar").innerText = "❌ Error al eliminar";
                console.error(error); 
            });
        }
        document.addEventListener("click", function(event) {
            const panel = document.getElementById("panel-eliminar");
            const boton = document.getElementById("abrir-eliminar");
            if (panel.classList.contains("abierto") && !panel.contains(event.target) && event.target !== boton) {
                panel.classList.remove("abierto");
            }
        });

    </script>


</body>
</html>