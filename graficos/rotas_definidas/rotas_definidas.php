<?php
include_once('../../config/conexao.php');
date_default_timezone_set('America/Sao_Paulo');

// Consulta apenas rotas definidas em andamento
$sql = "
SELECT 
    a.id_rota_definida,
    b.nome_cliente,
    a.dia_semana,
    c.nome_rota,
    a.horario_definido,
    a.status
FROM rotas_definidas a
INNER JOIN clientes b ON a.id_cliente = b.id_cliente
INNER JOIN nome_rota c ON a.id_nome_rota = c.id_nome_rota
WHERE a.status = 'andamento'
ORDER BY a.horario_definido ASC
";


$result = mysqli_query($conexao, $sql);
if (!$result) {
    die('Erro na consulta: ' . mysqli_error($conexao));
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Painel de Rotas em Andamento</title>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<link href="style.css" rel="stylesheet">
</head>
<body>

<header>
    <h1>Painel de Rotas em Andamento</h1>
</header>

<main>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Rota</th>
                <th>Horário Definido</th>
            </tr>
        </thead>
        <tbody id="rotas-body">
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= $row['id_rota_definida'] ?></td>
                        <td><?= htmlspecialchars($row['nome_cliente']) ?></td>
                        <td><?= htmlspecialchars($row['nome_rota']) ?></td>
                        <td><?= htmlspecialchars($row['horario_definido']) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="color: #ff5050; font-weight: bold;">Nenhuma rota em andamento no momento</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>

<script>
// Atualiza o conteúdo sem recarregar a página inteira
setInterval(() => {
    fetch('painel_rotas.php?ajax=1')
        .then(resp => resp.text())
        .then(html => {
            const parser = new DOMParser();
            const newDoc = parser.parseFromString(html, 'text/html');
            const newBody = newDoc.getElementById('rotas-body').innerHTML;
            document.getElementById('rotas-body').innerHTML = newBody;
        });
}, 5000);
</script>

</body>
</html>
