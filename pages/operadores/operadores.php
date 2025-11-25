<?php
include_once('../../config/conexao.php');

$sql = "SELECT * FROM operadores";
$result = mysqli_query($conexao, $sql);

if (!$result) {
    die("Erro na consulta: " . mysqli_error($conexao));
}
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Processos</title>
    <link rel="stylesheet" 
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" 
          integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" 
          crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="container py-4" style="margin-top: 50px">
    
    <div class="d-flex align-items-center justify-content-center position-relative mb-4">

        <button type="button" class="btn btn-secondary position-absolute" style="left: 0;" onclick="window.location.href='../index.php'">
            <i class="fa fa-arrow-left" aria-hidden="true"></i>
        </button>
        <h1 class="text-center mb-0">Lista de Operadores</h1>
    </div>

    <div class="form-group w-25 mb-4">
        <a href="adicionar_operador.php">
            <button type="button" class="btn btn-success">Adicionar Operador</button>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered text-center">
            <thead style="background-color: #191f8dff; color: white;">
                <tr>
                    <th scope="col">id</th>
                    <th scope="col">Nome</th>
                    <th scope="col">Data Criação</th>
                    <th scope="col">Hora Criação</th>
                </tr>
            </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?= $row['id_operador'] ?></td>
                            <td><?= $row['nome'] ?></td>
                            <td><?= date('d/m/Y', strtotime($row['data_criacao'])) ?></td>
                            <td><?= $row['hora_criacao'] ?></td>
                        </tr>
                    <?php } ?>    
                </tbody>
        </table>
    </div>

    <script src="../script/volta.js"></script>
</body>
</html>
