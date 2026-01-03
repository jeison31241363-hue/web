<?php
session_start();
require 'vendor/autoload.php'; // carga Dompdf

use Dompdf\Dompdf;

$hoy = date('Y-m-d');

try {
    $conexion = new PDO("sqlite:sistema.db");
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Consulta de filtrados
    $sql = "SELECT f.id, f.metodo, f.presion_entrada, f.presion_salida, f.diferencia, f.hora, u.usuario
            FROM filtrados f
            LEFT JOIN usuarios u ON f.usuario_id = u.id
            ORDER BY f.id ASC";
    $filtrados = $conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);

    // Consulta del último reporte del día
    $sqlReporte = "SELECT contenido, hora, u.usuario 
                   FROM reportes r
                   LEFT JOIN usuarios u ON r.usuario_id = u.id
                   WHERE DATE(r.hora) = :hoy
                   ORDER BY r.hora DESC LIMIT 1";
    $stmt = $conexion->prepare($sqlReporte);
    $stmt->bindParam(':hoy', $hoy);
    $stmt->execute();
    $reporte = $stmt->fetch(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("❌ Error: " . $e->getMessage());
}

// --- Generar HTML para el PDF ---
$html = "
<style>
    body { font-family: DejaVu Sans, sans-serif; }
    h1 { color: #1f13a1; text-align:center; }
    h2 { color: #333; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
    th, td { border: 1px solid #000; padding: 6px; font-size: 12px; }
    th { background: #eee; }
    .reporte { background:#001B48; color:#B0E0E6; padding:10px; border-radius:6px; margin-top:15px; }
</style>
<h1>Planta Desalinizadora Bicentenario</h1>
<h2>Vista de Registros Totales</h2>
<p>Fecha actual: $hoy</p>
";

$html .= "<h3>Filtrados</h3>
<table>
<tr><th>ID</th><th>Método</th><th>Entrada</th><th>Salida</th><th>Diferencia</th><th>Hora</th><th>Usuario</th></tr>";
foreach ($filtrados as $f) {
    $html .= "<tr>
        <td>{$f['id']}</td>
        <td>{$f['metodo']}</td>
        <td>{$f['presion_entrada']}</td>
        <td>{$f['presion_salida']}</td>
        <td>{$f['diferencia']}</td>
        <td>".date('H:i', strtotime($f['hora']))."</td>
        <td>".($f['usuario'] ?? 'Sin usuario')."</td>
    </tr>";
}
$html .= "</table>";

$html .= "<h3>Último reporte del operador</h3>";
if ($reporte) {
    $html .= "<div class='reporte'>
        <p><strong>Usuario:</strong> ".htmlspecialchars($reporte['usuario'] ?? 'Sin usuario')."</p>
        <p><strong>Hora:</strong> ".date('d/m/Y H:i', strtotime($reporte['hora']))."</p>
        <p><strong>Contenido:</strong><br>".nl2br(htmlspecialchars($reporte['contenido']))."</p>
    </div>";
} else {
    $html .= "<p>No hay reporte registrado para hoy.</p>";
}

// --- Crear PDF ---
$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait'); // tamaño carta vertical
$dompdf->render();
$dompdf->stream("vista_$hoy.pdf", ["Attachment" => true]); // descarga automática
