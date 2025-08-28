<?php
// Configuración de la base de datos
$dbhost = 'localhost';
$dbuser = 'jesussa4_Samano1';
$dbpass = 'Proyectodel1al9';
$dbname = 'jesussa4_system_count';

// Conectar a la base de datos
$conn = new mysqli($dbhost, $dbuser, $dbpass, $dbname);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Función para obtener el conteo de tarjetas
function getCardCount($conn, $wave_id) {
    $sql = "SELECT c.conteo, n.nom_nave, m.nom_maq 
            FROM conteo_tarjetas c
            JOIN CAT_NAVES n ON c.id_nave = n.id_nave
            JOIN CAT_MAQ m ON c.id_maq = m.id_maq
            WHERE c.id_maq = ?
            ORDER BY c.fecha_registro DESC
            LIMIT 1";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $wave_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    return $result->fetch_assoc();
}
?>




<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>BenchCards</title>
    <link rel="stylesheet" href="style.css">
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <div class="sidebar close">
        <div class="logo-details">
            <i class='bx bxl-c-plus-plus'></i>
            <span class="logo_name">+</span>
        </div>
        
        <ul class="nav-links">
            <li>
                <div class="iocn-link">
                    <a href="#">
                        <i class='bx bx-collection'></i>
                        <span class="link_name">Nave 1</span>
                    </a>
                    <i class='bx bxs-chevron-down arrow'></i>
                </div>
                <ul class="sub-menu">
                    <li><a class="link_name" >Nave1</a></li>
                    <li><a class="wave-link" data-wave="1">WS-12</a></li>
                    <li><a class="wave-link" data-wave="15">WS-15</a></li>
                    <li><a class="wave-link" data-wave="16">WS-16</a></li>  
                </ul>
            </li>
            
            <li>
                <div class="iocn-link">
                    <a href="#">
                        <i class='bx bx-book-alt'></i>
                        <span class="link_name">Nave2</span>
                    </a>
                    <i class='bx bxs-chevron-down arrow'></i>
                </div>
                <ul class="sub-menu">
                    <li><a class="link_name" href="#">Nave2</a></li>
                    <li><a class="wave-link" data-wave="14">WS-14</a></li>  
                </ul>
            </li>
            
            
            <li>
                <ul class="sub-menu">
                    <li><a class="link_name" href="http://systemcardsproyect.com/dashboard/dashboard.html">Graficas</a></li>
                  
                </ul>
            </li>
            
            
            
            
            
            
        </ul>
    </div>

    <section class="home-section">
        <div class="home-content">
            <i class='bx bx-menu'></i>
            <span class="text">Cards Counter</span>
        </div>
        
        
        
       
        <!-- Contenedor para mostrar los resultados -->
<div id="result-container" style="padding: 20px;">
    <?php
    // Mostrar datos si se ha seleccionado una wave
    if (isset($_GET['wave'])) {
        $wave_id = intval($_GET['wave']);
        $data = getCardCount($conn, $wave_id);
        
        if ($data) {
            // Obtener historial completo
            $historial_sql = "SELECT c.conteo, c.fecha_registro, 
                             DATE_FORMAT(c.fecha_registro, '%d/%m/%Y %H:%i:%s') as fecha_formateada
                             FROM conteo_tarjetas c
                             WHERE c.id_maq = ?
                             ORDER BY c.fecha_registro DESC";
            
            $stmt = $conn->prepare($historial_sql);
            $stmt->bind_param("i", $wave_id);
            $stmt->execute();
            $historial = $stmt->get_result();
            
            echo "<div class='card-count-result'>";
            echo "<h3>Conteo - " . htmlspecialchars($data['nom_maq']) . "</h3>";
            echo "<p><strong>Nave:</strong> " . htmlspecialchars($data['nom_nave']) . "</p>";
            echo "<p><strong>Maquina:</strong> " . htmlspecialchars($data['nom_maq']) . "</p>";
            echo "<p><strong>Último conteo:</strong> " . htmlspecialchars($data['conteo']) . "</p>";
            
            // Mostrar historial con scroll
            //echo "<div class='historial-container'>";
            //echo "<h4>Historial de Conteos:</h4>";
            echo "<div class='historial-scroll'>";
            echo "<table class='historial-table'>";
            echo "<thead><tr><th>Fecha</th><th>Conteo</th></tr></thead>";
            echo "<tbody>";
            
            while ($registro = $historial->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($registro['fecha_formateada']) . "</td>";
                echo "<td>" . htmlspecialchars($registro['conteo']) . "</td>";
                echo "</tr>";
            }
            
            echo "</tbody></table>";
            echo "</div>"; // cierre historial-scroll
            //echo "</div>"; // cierre historial-container
            echo "</div>"; // cierre card-count-result
        } else {
            echo "<p>No se encontraron datos para esta máquina.</p>";
        }
    } else {
        echo "<p>Seleccione una máquina para ver el conteo de tarjetas.</p>";
    }
    ?>
</div>
        
        
        
    </section>

    <script src="script.js"></script>
    <script>
        // Manejar clic en los enlaces de wave
        document.querySelectorAll('.wave-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const waveId = this.getAttribute('data-wave');
                
                // Redirigir con parámetro wave
                window.location.href = `menu.php?wave=${waveId}`;
            });
        });
    </script>
</body>
</html>
<?php $conn->close(); ?>