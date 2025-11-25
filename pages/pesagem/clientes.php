<?php
include_once('../../config/conexao.php');

$hoje = date('Y-m-d');

$sql = "
    SELECT id_cliente, nome_cliente FROM clientes
";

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
    <title>Registro de Clientes</title>

    <link rel="stylesheet" 
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" 
          integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" 
          crossorigin="anonymous">
    <link rel="stylesheet" 
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="container py-4">
    
    <div class="d-flex align-items-center justify-content-center position-relative mb-4" style="margin-top: 50px">
        <button type="button" 
                class="btn btn-secondary position-absolute" 
                style="left: 0;" 
                onclick="window.location.href='pesagem.php'">
            <i class="fa fa-arrow-left" aria-hidden="true"></i>
        </button>

        <h1 class="text-center mb-0">Registro de Clientes</h1>
    </div>

    <div class="mb-4">

        <a href="add_clientes.php">
            <button type="button" class="btn btn-success mx-1">Adicionar Cliente</button>
        </a>   

    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered text-center">
            <thead style="background-color: #000000ff; color: white;">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Nome</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?= $row['id_cliente'] ?></td>
                        <td><?= $row['nome_cliente'] ?></td>
                    </tr>
                <?php } ?>    
            </tbody>
        </table>
    </div>
</body>
</html>
