<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.html");
    exit;
}

try {
    $conexion = new PDO("sqlite:sistema.db");
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $usuario_id = $_SESSION['usuario_id'];
    $hoy = date("Y-m-d");
    $contenido = "";
    $ultimaHora = "";

    $sql = "SELECT contenido, hora FROM reportes 
            WHERE DATE(hora) = :hoy AND usuario_id = :usuario_id 
            ORDER BY hora DESC LIMIT 1";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':hoy', $hoy);
    $stmt->bindParam(':usuario_id', $usuario_id);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $contenido = $row['contenido'];
        $ultimaHora = $row['hora'];
    }
} catch (PDOException $e) {
    die("❌ Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema Integral de Gestión del Agua</title>
    <link rel="stylesheet" type="text/css" href="Diseño.css">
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
    <!-- Formulario principal para presiones -->
    <form class="entrada_de_datos">
        <article>
            <h3>Filtrado multimedia</h3>
            <div class="fila">
                <div class="campo">
                    <label for="entrada_multimedia" class="Formato">Entrada</label>
                    <select id="entrada_multimedia" name="entrada_multimedia"></select>
                </div>
                <div class="campo">
                    <label for="salida_multimedia" class="Formato">Salida</label>
                    <select id="salida_multimedia" name="salida_multimedia"></select>
                </div>
            </div>
            <div id="resultado_multimedia"></div>
        </article>

        <article>
            <h3>Filtrado de mangas</h3>
            <div class="fila">
                <div class="campo">
                    <label for="entrada_mangas" class="Formato">Entrada</label>
                    <select id="entrada_mangas" name="entrada_mangas"></select>
                </div>
                <div class="campo">
                    <label for="salida_mangas" class="Formato">Salida</label>
                    <select id="salida_mangas" name="salida_mangas"></select>
                </div>
            </div>
            <div id="resultado_mangas"></div>
        </article>

        <article>
            <h3>Filtrado de cartucho</h3>
            <div class="fila">
                <div class="campo">
                    <label for="entrada_cartucho" class="Formato">Entrada</label>
                    <select id="entrada_cartucho" name="entrada_cartucho"></select>
                </div>
                <div class="campo">
                    <label for="salida_cartucho" class="Formato">Salida</label>
                    <select id="salida_cartucho" name="salida_cartucho"></select>
                </div>
            </div>
            <div id="resultado_cartucho"></div>
        </article>

        <!-- Botón para guardar presiones -->
        <button type="button" class="botones" onclick="guardarPresiones()">Guardar</button>
        <div id="mensaje"></div>
    </form>

    <!-- Botón para abrir el panel -->
    <div id="abrir-reporte">📝 Reporte</div>

    <!-- Panel lateral oculto -->
    <div id="panel-reporte">
        <h3>Reporte del operador</h3>
        <textarea id="contenido" name="contenido" rows="10" cols="40" required><?php echo htmlspecialchars($contenido); ?></textarea>
        <?php if ($ultimaHora): ?>
            <p style="color:#B0E0E6; font-size:14px;">Última edición: <?php echo date('d/m/Y H:i', strtotime($ultimaHora)); ?></p>
        <?php endif; ?>
        <!-- Botón para guardar reporte -->
        <button type="button" class="botones" onclick="guardarReporte()">Guardar</button>
        <div id="mensaje-panel"></div>
    </div>
</main>

<footer>
    <p>&copy; 2026 Planta desalinizadora Bicentenario. Todos los derechos reservados.</p>
</footer>

    <script>
        // Llenar selects con valores de presión
        function llenarPresiones(idSelect) {
            const select = document.getElementById(idSelect);
            for (let i = 0; i <= 60; i++) {
                let option = document.createElement("option");
                option.value = i;
                option.text = i;
                select.appendChild(option);
            }
        }

        function calcularDiferencia(idEntrada, idSalida, idResultado){
            const entrada = parseInt(document.getElementById(idEntrada).value);
            const salida = parseInt(document.getElementById(idSalida).value);
            if (!isNaN(entrada) && !isNaN(salida)) {
                const diferencia = entrada - salida;
                document.getElementById(idResultado).innerText = "Diferencia de presión: " + diferencia + " unidades";
            }
        }

        // Inicializar selects
        llenarPresiones("entrada_multimedia");
        llenarPresiones("salida_multimedia");
        llenarPresiones("entrada_mangas");
        llenarPresiones("salida_mangas");
        llenarPresiones("entrada_cartucho");
        llenarPresiones("salida_cartucho");

        // Detectar cambios y calcular diferencias
        document.getElementById("entrada_multimedia").onchange = () => calcularDiferencia("entrada_multimedia","salida_multimedia","resultado_multimedia");
        document.getElementById("salida_multimedia").onchange = () => calcularDiferencia("entrada_multimedia","salida_multimedia","resultado_multimedia");

        document.getElementById("entrada_mangas").onchange = () => calcularDiferencia("entrada_mangas","salida_mangas","resultado_mangas");
        document.getElementById("salida_mangas").onchange = () => calcularDiferencia("entrada_mangas","salida_mangas","resultado_mangas");

        document.getElementById("entrada_cartucho").onchange = () => calcularDiferencia("entrada_cartucho","salida_cartucho","resultado_cartucho");
        document.getElementById("salida_cartucho").onchange = () => calcularDiferencia("entrada_cartucho","salida_cartucho","resultado_cartucho");

        // Abrir/cerrar panel de reporte
        document.getElementById("abrir-reporte").onclick = function() {
            const panel = document.getElementById("panel-reporte");
            panel.classList.toggle("abierto");
        };

        // Guardar presiones
        function guardarPresiones() {
            const form = document.querySelector("form");
            const datos = new FormData(form);

            fetch("guardar_presiones.php", { method: "POST", body: datos })
                .then(respuesta => respuesta.text())
                .then(texto => { 
                    document.getElementById("mensaje").innerText = texto; 
                })
                .catch(error => {
                    document.getElementById("mensaje").innerText = "❌ Error al guardar presiones";
                    console.error(error); 
                });
        }

        // Guardar reporte
        function guardarReporte() {
            const datos = new FormData();
            datos.append("contenido", document.getElementById("contenido").value);

            fetch("guardar_reporte.php", { method: "POST", body: datos })
                .then(respuesta => respuesta.text())
                .then(texto => { 
                    document.getElementById("mensaje-panel").innerText = texto; 
                    document.getElementById("panel-reporte").classList.remove("abierto");
                })
                .catch(error => {
                    document.getElementById("mensaje-panel").innerText = "❌ Error al guardar reporte";
                    console.error(error); 
                });
        }

        // Cerrar panel al hacer clic fuera
        document.addEventListener("click", function(event) {
            const panel = document.getElementById("panel-reporte");
            const boton = document.getElementById("abrir-reporte");
            if (panel.classList.contains("abierto") && !panel.contains(event.target) && event.target !== boton) {
                panel.classList.remove("abierto");
            }
        });
    </script>
</body>
</html>
``