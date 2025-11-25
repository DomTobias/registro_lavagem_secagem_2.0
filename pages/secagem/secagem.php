<?php
include_once('../../config/conexao.php');

// Filtra apenas os registros do dia atual (00:00 até 23:59:59)
$sql = "
    SELECT
        l.id_secagem,
        l.data_inicio,
        l.hora_inicio,
        l.secadora,
        l.peso,
        COALESCE(p.nome, '-') AS nome_processo,
        COALESCE(o.nome, '-') AS nome_operador
    FROM secagem l
    LEFT JOIN processos p ON l.id_processo = p.id_processo
    LEFT JOIN operadores o ON l.id_operador = o.id_operador
    WHERE l.data_inicio >= CURDATE()
      AND l.data_inicio < CURDATE() + INTERVAL 1 DAY
    ORDER BY l.id_secagem DESC
";

$result = mysqli_query($conexao, $sql);

if (!$result) {
    die('Erro na consulta: ' . mysqli_error($conexao));
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Secagem</title>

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

        <h1 class="text-center mb-0">Registro de Tempo de Secagem</h1>
    </div>

    <div class="form-group w-25 mb-4">
        <a href="adicionar_secagem.php">
            <button type="button" class="btn btn-success">Adicionar Secagem</button>
        </a>

        <a href="historico_secagem.php">
            <button type="button" class="btn btn-secondary mx-1" style="background-color: #3d075fff; border: none; outline: none;">
                Histórico
            </button>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered text-center">
            <thead style="background-color: #4a4a1dff; color: white;">
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Data</th>
                    <th scope="col">Hora Início</th>
                    <th scope="col">Secadora</th>
                    <th scope="col">Kg</th>
                    <th scope="col">Processo</th>
                    <th scope="col">Operador</th>
                    <th scope="col">Operação</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr data-row-id="<?= $row['id_secagem'] ?>">
                        <td><?= $row['id_secagem'] ?></td>
                        <td><?= date('d/m/Y', strtotime($row['data_inicio'])) ?></td>
                        <td><?= $row['hora_inicio'] ?></td>
                        <td><?= $row['secadora'] ?></td>
                        <td><?= $row['peso'] ?></td>
                        <td><?= $row['nome_processo'] ?></td>
                        <td><?= $row['nome_operador'] ?></td>
                        <td>
                            <!-- Editar -->
                            <a href="edit_secagem.php?id_secagem=<?= $row['id_secagem'] ?>">
                                <button type="button" class="btn btn-primary">
                                    <i class="fa fa-pencil-alt"></i>
                                </button>
                            </a>

                            <!-- Deletar (abre modal) -->
                            <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#modalExcluir<?= $row['id_secagem'] ?>">
                                <i class="fa-solid fa-trash" title="Excluir"></i>
                            </button>
                        </td>
                    </tr>

                    <!-- Modal de exclusão -->
                    <div class="modal fade" id="modalExcluir<?= $row['id_secagem'] ?>" tabindex="-1" role="dialog" aria-labelledby="TituloModalCentralizado<?= $row['id_secagem'] ?>" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title" id="TituloModalCentralizado<?= $row['id_secagem'] ?>">Confirmação</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>

                                <div class="modal-body">
                                    Tem certeza que deseja excluir esta secagem?
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                                    <a href="../../config/secagem/config_delete_secagem.php?id_secagem=<?= $row['id_secagem'] ?>" data-delete-row>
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

    <!-- JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="../script/volta.js"></script>

</body>
</html>
