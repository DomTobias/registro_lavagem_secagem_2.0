<?php
include_once('../../config/conexao.php');
date_default_timezone_set('America/Cuiaba');

$sql_rota_extra = "
SELECT 
    a.id_rota_extra,
    b.nome_cliente,
    a.hora_rota,
    a.data_rota,
    a.material,
    a.status
FROM rotas_extras a
INNER JOIN clientes b ON a.id_cliente = b.id_cliente";


$result_rota_extra = mysqli_query($conexao, $sql_rota_extra);
if (!$result_rota_extra) {
    die('Erro na consulta de rotas extras: ' . mysqli_error($conexao));
}

date_default_timezone_set('America/Sao_Paulo');
$dia_semana = date('N'); 
$hora_atual = date('H:i:s');

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Partidas</title>
    <link rel="stylesheet" href="style.css">
        <h1>Rotas Extras</h1>
    </header>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Hora Rota</th>
                <th>Item</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result_rota_extra)): ?>
                <tr>
                    <td><?= $row['id_rota_extra'] ?></td>
                    <td><?= htmlspecialchars($row['nome_cliente']) ?></td>
                    <td><?= substr($row['hora_rota'], 0, 5) ?></td>
                    <td><?= htmlspecialchars($row['material']) ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <script>
    setTimeout(function() {
        location.reload();
    }, 5000);
</script>
</body>
</html>