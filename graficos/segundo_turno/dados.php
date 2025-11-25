<?php
header('Content-Type: application/json');

include_once(__DIR__ . '/../../config/conexao.php');

// Define o horário limite inicial (14:20:00 de hoje)
$hora_limite = date('Y-m-d') . ' 14:20:00';

$sql = "
SELECT
    HOUR(hora_inicio) AS hora,
    SUM(peso) AS total_peso
FROM pesagem
WHERE 
    DATE(data_inicio) = CURDATE()
    AND hora_inicio >= '$hora_limite'
GROUP BY HOUR(hora_inicio)
ORDER BY hora;
";

$result = $conexao->query($sql);

$dados = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $dados[(int)$row['hora']] = (float)$row['total_peso'];
    }
}

echo json_encode($dados);
$conexao->close();
?>
