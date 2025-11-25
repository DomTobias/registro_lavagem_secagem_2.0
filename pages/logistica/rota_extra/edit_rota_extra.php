<?php
include_once('../../../config/conexao.php');

if (!isset($_GET['id_rota_extra'])) {
    header('Location: ../../pages/logistica/index.php');
    exit();
}

$id = intval($_GET['id_rota_extra']);

// Busca dados da rota extra
$sql = "
    SELECT re.*, c.nome_cliente, material
    FROM rotas_extras re
    INNER JOIN clientes c ON c.id_cliente = re.id_cliente
    WHERE re.id_rota_extra = $id
";
$result = $conexao->query($sql);
$rota = $result->fetch_assoc();

if (!$rota) {
    echo "Rota não encontrada.";
    exit();
}

// Busca todos os clientes
$sql_clientes = "SELECT id_cliente, nome_cliente FROM clientes";
$result_clientes = $conexao->query($sql_clientes);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Rota Extra</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" rel="stylesheet" />
</head>
<body class="d-flex flex-column align-items-center py-5">

<h1 class="mb-4">Editar Rota Extra</h1>

<form action="../../../config/logistica/rota_extra/config_edit_rota_extra.php" method="post" class="w-100 d-flex flex-column align-items-center">
    <input type="hidden" name="id_rota_extra" value="<?= $id ?>">

    <!-- Cliente -->
    <div class="form-group w-25">
        <label for="cliente">Cliente</label>
        <select class="form-control select2-single" id="id_cliente" name="id_cliente" required>
            <option value="" disabled>Selecione o Cliente</option>
            <?php while ($row = $result_clientes->fetch_assoc()): ?>
                <option value="<?= $row['id_cliente']; ?>" <?= ($row['id_cliente'] == $rota['id_cliente']) ? 'selected' : ''; ?>>
                    <?= $row['nome_cliente']; ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <!-- Material -->
    <div class="form-group w-25" id="campo-material">
        <label for="material">Material</label>
        <input type="text" id="material" class="form-control" name="material" placeholder="Digite o Material"
            value="<?= htmlspecialchars($rota['material'] ?? ''); ?>" 
            required
        >
    </div>


    <!-- Hora -->
    <div class="form-group w-25">
        <label for="hora_rota">Hora da Rota</label>
        <input type="time" class="form-control" id="hora_rota" name="hora_rota" value="<?= htmlspecialchars($rota['hora_rota']); ?>" required>
    </div>

    <!-- Botões -->
    <div class="d-flex mt-3">
        <button type="submit" name="submit" class="btn btn-success mr-2">
            <i class="fa-solid fa-floppy-disk"></i> Salvar
        </button>

        <a href="index.php" class="btn btn-danger">
            <i class="fa fa-times" aria-hidden="true"></i> Cancelar
        </a>
    </div>
</form>

<!-- jQuery, Popper.js, Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function () {
    // Inicializa Select2
    $('.select2-single, #id_material').select2({
        placeholder: "Selecione",
        allowClear: true,
        width: '100%',
        theme: 'bootstrap4'
    });

    // Adicionar material dinamicamente
    $('#id_material').on('select2:select', function (e) {
        var id = e.params.data.id;
        var text = e.params.data.text;

        // Adiciona material na lista
        $('#materiais-selecionados').append(
            '<div class="alert alert-primary d-flex justify-content-between align-items-center" data-id="'+id+'">'
            + text +
            '<button type="button" class="close" onclick="$(this).parent().remove()">&times;</button>'
            + '<input type="hidden" name="materiais[]" value="'+id+'">'
            + '</div>'
        );

        // Desabilita material já selecionado
        var option = $(this).find('option[value="'+id+'"]');
        option.prop('disabled', true);
        $(this).val(null).trigger('change');
    });
});
</script>

</body>
</html>
