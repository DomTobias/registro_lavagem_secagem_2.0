<?php
include_once('../../../config/conexao.php');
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
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Rotas Extras</title>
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
        <h1 class="text-center mb-0">Rotas Extras</h1>
    </div>

    <div class="mb-4">
        <a href="adicionar_rota_extra.php">
            <button type="button" class="btn btn-success mx-1">Adicionar Rota Extra</button>
        </a>
    </div>

<div class="table-responsive" style="overflow-x:auto;">
  <table class="table table-striped table-bordered text-center align-middle" style="min-width: 800px; word-wrap: break-word;">
    <thead style="background-color: #0e54ce; color: white;">
      <tr>
        <th>ID</th>
        <th>Cliente</th>
        <th>Data</th>
        <th>Hora</th>
        <th>Item</th>
        <th>Status</th>
        <th>Operação</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($result_rota_extra)) { ?>
        <tr>
          <td><?= $row['id_rota_extra'] ?></td>
          <td class="text-break"><?= $row['nome_cliente'] ?></td>
          <td><?= date('d/m/Y', strtotime($row['data_rota'])) ?></td>
          <td><?= substr($row['hora_rota'], 0, 5) ?></td>
          <td class="text-break" style="max-width: 250px; white-space: normal;"><?= $row['material'] ?></td>
          <td><?= $row['status'] ?></td>
          <td>
            <a href="../../../config/logistica/rota_extra/config_save.php?id_rota_extra=<?= $row['id_rota_extra'] ?>" class="btn btn-success btn-sm">
              <i class="fa-solid fa-floppy-disk" title="Salvar"></i>
            </a>
            <a href="edit_rota_extra.php?id_rota_extra=<?= $row['id_rota_extra'] ?>" class="btn btn-primary btn-sm">
              <i class="fa fa-pencil-alt"></i>
            </a>
            <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#modalExcluir<?= $row['id_rota_extra'] ?>">
              <i class="fa-solid fa-trash" title="Excluir"></i>
            </button>
          </td>
        </tr>

        <!-- Modal Excluir -->
        <div class="modal fade" id="modalExcluir<?= $row['id_rota_extra'] ?>" tabindex="-1">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Confirmação</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
              </div>
              <div class="modal-body">Deseja excluir esta rota?</div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                <a href="../../../config/logistica/rota_extra/config_delete_rota_extra.php?id_rota_extra=<?= $row['id_rota_extra'] ?>" class="btn btn-danger">Sim</a>
              </div>
            </div>
          </div>
        </div>
      <?php } ?>
    </tbody>
  </table>
</div>


<!-- JS -->
<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>
<script src="../script/volta.js"></script>

</body>
</html>
