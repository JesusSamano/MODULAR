<?php
header('Content-Type: application/json');

// Configuración de la base de datos
$dbhost = 'localhost';
$dbuser = 'jesussa4_Samano1';
$dbpass = 'Proyectodel1al9';
$dbname = 'jesussa4_system_count';

// Conectar a la base de datos
$conn = new mysqli($dbhost, $dbuser, $dbpass, $dbname);
if ($conn->connect_error) {
    die(json_encode(['error' => "Error de conexión: " . $conn->connect_error]));
}

// Obtener parámetros
$naveId = isset($_GET['nave']) ? intval($_GET['nave']) : null;
$waveId = isset($_GET['wave']) ? intval($_GET['wave']) : null;

if (!$naveId || !$waveId) {
    echo json_encode(['error' => 'Parámetros inválidos']);
    exit;
}

// Consulta SQL para obtener los conteos
$sql = "SELECT c.id, c.conteo, c.dia, c.mes, c.anio, c.hora, c.fecha_registro, n.nom_nave, m.nom_maq
        FROM conteo_tarjetas c
        JOIN CAT_NAVES n ON c.id_nave = n.id_nave
        JOIN CAT_MAQ m ON c.id_maq = m.id_maq
        WHERE c.id_nave = ? AND m.id_maq = ?
        ORDER BY c.fecha_registro DESC
        LIMIT 100"; // Limitar resultados para mejor rendimiento

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $naveId, $waveId);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

$conn->close();
?>