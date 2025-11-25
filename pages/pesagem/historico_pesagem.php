<?php
include_once('../../config/conexao.php');

$result = null; 

if (isset($_GET['data']) && !empty($_GET['data'])) {
    $data = $_GET['data'];
    $sql = "
        SELECT p.id_pesagem, p.data_inicio, p.hora_inicio, p.id_cliente, p.peso, 
               c.nome_cliente
        FROM pesagem p
        LEFT JOIN clientes c ON p.id_cliente = c.id_cliente
        WHERE DATE(p.data_inicio) = '$data'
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
    <title>Histórico de Pesagem</title>
    <link rel="stylesheet" 
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" 
          integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" 
          crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body class="container py-4">
    
    <div class="d-flex align-items-center justify-content-center position-relative mb-4" style="margin-top: 50px">

        <button type="button" class="btn btn-secondary position-absolute" style="left: 0;" onclick="window.location.href='pesagem.php'">
            <i class="fa fa-arrow-left" aria-hidden="true"></i>
        </button>

        <h1 class="text-center mb-0">Histórico de Pesagem</h1>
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
                    <th scope="col">Cliente</th>
                    <th scope="col">Peso</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && mysqli_num_rows($result) > 0) { ?>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?= $row['id_pesagem'] ?></td>
                            <td><?= date('d/m/Y', strtotime($row['data_inicio'])) ?></td>
                            <td><?= $row['hora_inicio'] ?></td>
                            <td><?= $row['nome_cliente'] ?></td>
                            <td><?= $row['peso'] ?></td>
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
