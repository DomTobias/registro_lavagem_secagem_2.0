<?php
include_once('../../../config/conexao.php');

$sql = "SELECT id_cliente, nome_cliente FROM clientes";
$result = $conexao->query($sql);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Pesagem</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" rel="stylesheet" />
</head>
<body class="d-flex flex-column align-items-center py-5">

<h1 class="mb-4">Adicionar Pesagem</h1>

<form action="../../../config/logistica/rota_extra/config_rota_extra.php" method="post" class="w-100 d-flex flex-column align-items-center">

    <!-- Cliente -->
    <div class="form-group w-25">
        <label for="cliente">Cliente</label>
        <select class="form-control select2-single" id="id_cliente" name="id_cliente" required>
            <option value="" selected disabled>Selecione o Cliente</option>
            <?php while ($row = $result->fetch_assoc()): ?>
                <option value="<?= $row['id_cliente']; ?>"><?= $row['nome_cliente']; ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <!-- Material -->
    <div class="form-group w-25" id="campo-material">
        <label for="material">Material</label>
        <input type="text" id="material" class="form-control" name = "material" placeholder = "Digite o Material" required>
    </div>


    <div id="materiais-selecionados" class="mt-3 w-25"></div>

    <!-- Hora -->
    <div class="form-group w-25">
        <label for="hora_rota">Selecione a Hora</label>
        <input type="time" class="form-control" id="hora_rota" name="hora_rota" required>
    </div>

    <!-- Botões -->
    <div class="d-flex mt-3">
        <button type="submit" name="submit" class="btn btn-success mr-2">
            <i class="fa-solid fa-paper-plane"></i> Salvar
        </button>

        <button type="button" class="btn btn-danger mr-2" data-toggle="modal" data-target="#ExemploModalCentralizado">
            <i class="fa fa-times" aria-hidden="true"></i> Cancelar
        </button>
    </div>
</form>

<!-- Modal de Confirmação -->
<div class="modal fade" id="ExemploModalCentralizado" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Confirmação</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                Tem certeza que deseja cancelar o cadastro?
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                <a href="rota_extra.php" class="btn btn-danger">Sim</a>
            </div>

        </div>
    </div>
</div>

<!-- jQuery, Popper.js, Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function () {
    // Inicializa Select2 para clientes
    $('.select2-single').select2({
        placeholder: "Digite o nome do cliente",
        allowClear: true,
        width: '100%',
        theme: 'bootstrap4'
    });

    // Inicializa Select2 para materiais
    $('#id_material').select2({
        placeholder: "Selecione o material",
        allowClear: true,
        width: '100%',
        theme: 'bootstrap4'
    });

    // Quando um material for selecionado
    $('#id_material').on('select2:select', function (e) {
        var id = e.params.data.id;
        var text = e.params.data.text;

        // Adiciona ao container de materiais selecionados
        $('#materiais-selecionados').append(
            '<div class="alert alert-primary d-flex justify-content-between align-items-center" data-id="'+id+'">'
            + text + 
            '<button type="button" class="close" onclick="$(this).parent().remove()">&times;</button>'
            + '<input type="hidden" name="materiais[]" value="'+id+'">'
            + '</div>'
        );

        // Remove o material selecionado do select
        var option = $(this).find('option[value="'+id+'"]');
        option.prop('disabled', true);
        $(this).val(null).trigger('change');
    });
});
</script>

</body>
</html>
