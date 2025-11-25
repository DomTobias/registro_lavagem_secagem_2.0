<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); 

include_once(__DIR__ . '/../../config/conexao.php');

$sql = "
SELECT
    HOUR(hora_inicio) AS hora,
    SUM(peso) AS total_peso
FROM pesagem
WHERE DATE(data_inicio) = CURDATE()
  AND TIME(hora_inicio) BETWEEN '06:00:00' AND '14:20:00'
GROUP BY HOUR(hora_inicio)
ORDER BY hora;
";

$result = $conexao->query($sql);

$dados = [];

for ($h = 6; $h <= 14; $h++) {
    $dados[$h] = 0;
}

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $dados[(int)$row['hora']] = (float)$row['total_peso'];
    }
}

echo json_encode($dados);

$conexao->close();
