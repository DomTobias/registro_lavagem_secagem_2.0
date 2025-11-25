<?php
include_once('../../config/conexao.php');
date_default_timezone_set('America/Sao_Paulo');

$dia_semana = (int) date('N'); 
$hora_atual = date('H:i:s');

$sql_reset_status = "
    UPDATE rotas_definidas
    SET status = 'agendada'
    WHERE dia_semana = $dia_semana
      AND status = 'concluida'
";

if (!mysqli_query($conexao, $sql_reset_status)) {
    die('Erro ao resetar status: ' . mysqli_error($conexao));
}

$sql_rota_definida = "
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
WHERE a.dia_semana = $dia_semana
ORDER BY a.horario_definido ASC
";

$result_rota_definida = mysqli_query($conexao, $sql_rota_definida);
if (!$result_rota_definida) {
    die('Erro na consulta de rotas definidas: ' . mysqli_error($conexao));
}

$dias = [
    1 => 'Segunda Feira',
    2 => 'Terca Feira',
    3 => 'Quarta Feira',
    4 => 'Quinta Feira',
    5 => 'Sexta Feira',
    6 => 'Sabado',
    7 => 'Domingo'
];
$nome_dia = $dias[$dia_semana] ?? 'Dia desconhecido';
$agora = new DateTime();

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rotas Clientes</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="container py-4">

    <div class="d-flex align-items-center justify-content-center position-relative mb-4" style="margin-top: 50px">
        <button type="button" class="btn btn-secondary position-absolute" style="left: 0;"
            onclick="window.location.href='../index.php'">
            <i class="fa fa-arrow-left"></i>
        </button>
        <h1 class="text-center mb-0">Rotas Clientes</h1>
    </div>

    <div class="mb-4">
        <a href="adicionar_pesagem.php">
            <button type="button" class="btn btn-success mx-1">Adicionar Rota</button>
        </a>

        <a href="rota_extra/rota_extra.php">
            <button type="button" class="btn btn-primary mx-1" style="background-color:  #11b7d5ff; border: none; outline: none;">Rota Extra</button>
        </a>

        <a href="historico_pesagem.php">
            <button type="button" class="btn btn-secondary mx-1" style="background-color: #3d075fff; border: none; outline: none;">Histórico</button>
        </a>
    </div>

    <div class="table-responsive">
        <h5>Rotas definidas <?= htmlspecialchars($nome_dia) ?></h5> <br>

        <table class="table table-striped table-bordered text-center">
            <thead style="background-color: #0e54ce; color: white;">
                <tr>
                    <th>Cliente</th>
                    <th>Horario</th>
                    <th>Rota</th>
                    <th>Status</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($result_rota_definida)) {
                $status = strtolower($row['status'] ?? 'agendada'); 
            ?>
                <tr id="rota<?= $row['id_rota_definida'] ?>">
                    <td><?= htmlspecialchars($row['nome_cliente']) ?></td>
                    <td><?= htmlspecialchars($row['horario_definido']) ?></td>
                    <td><?= htmlspecialchars($row['nome_rota']) ?></td>

                    <?php
                    $bgColor = '';
                    $textColor = '#000';
                    if ($status === 'agendada') {
                        $textColor = '#174d99ff';
                    } elseif ($status === 'andamento') {
                        $textColor = '#23b02dff';
                    }
                    ?>
                    <td id="status<?= $row['id_rota_definida'] ?>" 
                        style="font-weight: bold; text-align: center; background-color: <?= $bgColor ?>; color: <?= $textColor ?>;">
                        <?= ucfirst($status) ?>
                    </td>

                    <td id="acoes<?= $row['id_rota_definida'] ?>">
                        <?php if ($status === 'agendada') { ?>
                            <button class="btn btn-success" onclick="abrirRota(<?= $row['id_rota_definida'] ?>)">
                                <i class="fa-solid fa-floppy-disk"></i>
                            </button>
                        <?php } elseif ($status === 'andamento') { ?>
                            <button class="btn btn-danger" onclick="fecharRota(<?= $row['id_rota_definida'] ?>)">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

<script>
function abrirRota(id) {
    fetch('../../config/logistica/atualizar_status_rota.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'id_rota_definida=' + id + '&acao=abrir'
    })
    .then(r => r.text())
    .then(resp => {
        if (resp.trim() === 'ok') {
            document.getElementById('status' + id).textContent = 'Andamento';
            document.getElementById('status' + id).style.color = '#23b02dff';
            document.getElementById('acoes' + id).innerHTML = `
                <button class="btn btn-danger" onclick="fecharRota(${id})">
                    <i class="fa-solid fa-xmark"></i>
                </button>`;
        } else {
            alert('Erro ao abrir rota: ' + resp);
        }
    });
}

function fecharRota(id) {
    fetch('../../config/logistica/atualizar_status_rota.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'id_rota_definida=' + id + '&acao=fechar'
    })
    .then(r => r.text())
    .then(resp => {
        if (resp.trim() === 'ok') {
            const linha = document.getElementById('rota' + id);
            linha.style.transition = 'opacity 0.5s';
            linha.style.opacity = '0';
            setTimeout(() => linha.remove(), 500);
        } else {
            alert('Erro ao fechar rota: ' + resp);
        }
    });
}
</script>

</body>
</html>
