<?php
header('Content-Type: application/json');
include_once(__DIR__ . '/../../config/conexao.php');

// Gerar lista dos últimos 7 dias (incluindo hoje)
$dias = [];
for ($i = 6; $i >= 0; $i--) {
    $dias[] = date('Y-m-d', strtotime("-$i days"));
}

// Query para somar peso por dia (últimos 7 dias)
$sql = "
    SELECT 
        DATE(data_inicio) AS data,
        SUM(peso) AS total_peso
    FROM pesagem
    WHERE data_inicio >= CURDATE() - INTERVAL 6 DAY
      AND data_inicio < CURDATE() + INTERVAL 1 DAY
    GROUP BY DATE(data_inicio)
    ORDER BY data ASC;
";

$result = $conexao->query($sql);

$dados = [];

// Inicializa todos os dias com 0 kg
foreach ($dias as $dia) {
    $dados[$dia] = 0;
}

// Preenche os dias que têm dados
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data = $row['data'];
        $dados[$data] = (float)$row['total_peso'];
    }
}

echo json_encode($dados, JSON_PRETTY_PRINT);
$conexao->close();
?>
