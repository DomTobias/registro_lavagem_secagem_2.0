<?php
include_once('../../config/conexao.php');

$sql = "
SELECT
    l.id_pesagem,
    l.data_inicio,
    l.hora_inicio,
    l.id_cliente,
    l.peso,
    COALESCE(p.nome_cliente, '-') AS nome_cliente
FROM pesagem l
LEFT JOIN clientes p ON l.id_cliente = p.id_cliente
WHERE DATE(l.data_inicio) = CURDATE()
ORDER BY l.id_pesagem DESC;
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
    <title>Registro de Pesagem</title>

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
                onclick="window.location.href='../index.php'">
            <i class="fa fa-arrow-left" aria-hidden="true"></i>
        </button>

        <h1 class="text-center mb-0">Registro de Pesagem</h1>
    </div>

    <div class="mb-4">
        <a href="adicionar_pesagem.php">
            <button type="button" class="btn btn-success mx-1">Adicionar Pesagem</button>
        </a>
        <a href="clientes.php">
            <button type="button" class="btn btn-primary mx-1" style="background-color:  #11b7d5ff; border: none; outline: none;">Clientes</button>
        </a>
        <a href="historico_pesagem.php">
            <button type="button" class="btn btn-secondary mx-1" style="background-color: #3d075fff; border: none; outline: none;">Historico</button>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered text-center">
            <thead style="background-color: #00A4A7; color: white;">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Data</th>
                    <th scope="col">Hora</th>
                    <th scope="col">Cliente</th>
                    <th scope="col">Kg</th>
                    <th scope="col">Operação</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr data-row-id="<?= $row['id_pesagem'] ?>">
                        <td><?= $row['id_pesagem'] ?></td>
                        <td><?= date('d/m/Y', strtotime($row['data_inicio'])) ?></td>
                        <td><?= $row['hora_inicio'] ?></td>
                        <td><?= $row['nome_cliente'] ?></td>
                        <td><?= $row['peso'] ?></td>
                        <td>
                            <!-- Editar -->
                            <a href="edit_pesagem.php?id_pesagem=<?= $row['id_pesagem'] ?>">
                                <button type="button" class="btn btn-primary">
                                    <i class="fa fa-pencil-alt"></i>
                                </button>
                            </a>

                            <!-- Deletar (abre modal) -->
                            <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#modalExcluir<?= $row['id_pesagem'] ?>">
                                <i class="fa-solid fa-trash" title="Cancelar"></i>
                            </button>

                            <!-- Imprimir -->
                            <a href="print.php?id_pesagem=<?= $row['id_pesagem'] ?>">
                                <button type="button" class="btn btn-success">
                                    <i class="fa-solid fa-print" title="Imprimir"></i>
                                </button>
                            </a>
                        </td>
                    </tr>

                    <!-- Modal de exclusão -->
                    <div class="modal fade" id="modalExcluir<?= $row['id_pesagem'] ?>" tabindex="-1" role="dialog" aria-labelledby="TituloModalCentralizado<?= $row['id_pesagem'] ?>" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title" id="TituloModalCentralizado<?= $row['id_pesagem'] ?>">Confirmação</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>

                                <div class="modal-body">
                                    Tem certeza que deseja Excluir?
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                                    <a href="../../config/pesagem/config_delete_pesagem.php?id_pesagem=<?= $row['id_pesagem'] ?>">
                                        <button type="button" class="btn btn-danger">Sim</button>
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>
                <?php } ?>    
            </tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="../script/volta.js"></script>
</body>
</html>
