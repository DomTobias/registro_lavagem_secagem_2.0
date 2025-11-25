<?php
include_once('../../config/conexao.php');

$result = null; 

if (isset($_GET['data']) && !empty($_GET['data'])) {
    $data = $_GET['data'];
    $sql = "
        SELECT h.id_secagem, h.data_inicio, h.hora_inicio, h.secadora, 
               p.nome AS nome_processo, h.peso, o.nome AS nome_operador
        FROM secagem h
        LEFT JOIN processos p ON h.id_processo = p.id_processo
        LEFT JOIN operadores o ON h.id_operador = o.id_operador
        WHERE DATE(h.data_inicio) = '$data'
    ";

    $result = mysqli_query($conexao, $sql);

    if (!$result) {
        die("Erro na consulta: " . mysqli_error($conexao));
    }
}
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histórico de Secagem</title>
    <link rel="stylesheet" 
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" 
          integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" 
          crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body class="container py-4">
    
    <div class="d-flex align-items-center justify-content-center position-relative mb-4" style="margin-top: 50px">

        <button type="button" class="btn btn-secondary position-absolute" style="left: 0;" onclick="window.location.href='secagem.php'">
            <i class="fa fa-arrow-left" aria-hidden="true"></i>
        </button>

        <h1 class="text-center mb-0">Histórico de Secagem</h1>
    </div>

    <form method="GET" class="form-group w-25 mb-3">
        <label for="data">Selecione a Data</label>
        <input type="date" class="form-control" id="data" name="data" required>
        <button type="submit" class="btn btn-primary mt-2">Filtrar</button>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-bordered text-center">
            <thead style="background-color: #3d075fff; color: white;">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Data</th>
                    <th scope="col">Hora Início</th>
                    <th scope="col">Secadora</th>
                    <th scope="col">Processo</th>
                    <th scope="col">Peso</th>
                    <th scope="col">Operador</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0) { ?>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?= $row['id_secagem'] ?></td>
                            <td><?= date('d/m/Y', strtotime($row['data_inicio'])) ?></td>
                            <td><?= $row['hora_inicio'] ?></td>
                            <td><?= $row['secadora'] ?></td>
                            <td><?= $row['nome_processo'] ?></td>
                            <td><?= $row['peso'] ?></td>
                            <td><?= $row['nome_operador'] ?></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="8">Nenhum registro encontrado</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
