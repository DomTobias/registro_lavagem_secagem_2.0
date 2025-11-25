<?php
include_once('../../config/conexao.php');
 
// Busca clientes e taras
$sql = "SELECT id_cliente, nome_cliente FROM clientes";
$result = $conexao->query($sql);

$sql_tara = "SELECT * FROM tara";
$result_tara = $conexao->query($sql_tara);
?>
 
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Pesagem</title>
 
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css"
          integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO"
          crossorigin="anonymous">
 
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
 
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" rel="stylesheet" />
</head>
<body class="d-flex flex-column align-items-center py-5">
 
<h1 class="mb-4">Adicionar Pesagem</h1>
 
<form action="../../config/pesagem/config_pesagem.php" method="post"
      class="w-100 d-flex flex-column align-items-center">
 
    <!-- Peso Bruto -->
    <div class="form-group w-25">
        <label for="peso_bruto">Peso Bruto</label>
        <input
            type="text"
            class="form-control"
            id="peso_bruto"
            name="peso_bruto"
            placeholder="Digite o Peso"
            required
            oninput="this.value = this.value.replace(/[^0-9.,]/g,'').replace(/,/g,'.')"
        >
    </div>
 
    <!-- Tara -->
    <div class="form-group w-25">
        <label for="tara">Tara</label>
        <select class="form-control" name="tara" id="tara" required>
            <option selected disabled>Selecione o Tara</option>
            <?php while($row = $result_tara->fetch_assoc()): ?>
                <option value="<?= $row['id_tara']; ?>" data-valor="<?= $row['valor_tara']; ?>">
                    <?= $row['valor_tara']; ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>
 
    <!-- Peso Líquido -->
    <div class="form-group w-25">
        <label for="peso">Peso Líquido</label>
        <input type="text" class="form-control" id="peso" name="peso" readonly required>
    </div>
 
    <!-- Cliente -->
    <div class="form-group w-25">
        <label for="cliente">Cliente</label>
        <select class="form-control select2-single" id="cliente" name="cliente" required>
            <option value="" selected disabled>Selecione o Cliente</option>
            <?php while ($row = $result->fetch_assoc()): ?>
                <option value="<?= $row['id_cliente']; ?>"><?= $row['nome_cliente']; ?></option>
            <?php endwhile; ?>
        </select>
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
<div class="modal fade" id="ExemploModalCentralizado" tabindex="-1" role="dialog"
     aria-labelledby="TituloModalCentralizado" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
 
            <div class="modal-header">
                <h5 class="modal-title" id="TituloModalCentralizado">Confirmação</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
 
            <div class="modal-body">
                Tem certeza que deseja cancelar o cadastro?
            </div>
 
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                <a href="pesagem.php" class="btn btn-danger">Sim</a>
            </div>
 
        </div>
    </div>
</div>
 
<!-- jQuery, Popper.js, Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.3.1.min.js" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" crossorigin="anonymous"></script>
 
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
 
<script>
document.addEventListener("DOMContentLoaded", () => {
    const inputBruto = document.getElementById("peso_bruto");
    const selectTara = document.getElementById("tara");
    const inputPeso  = document.getElementById("peso");

    function calcularPeso() {
        const pesoBruto = parseFloat(inputBruto.value) || 0;
        const option = selectTara.options[selectTara.selectedIndex];
        const taraValor = parseFloat(option?.dataset?.valor) || 0;
        const resultado = pesoBruto - taraValor;

        inputPeso.value = resultado > 0 ? resultado.toFixed(2) : 0;
    }

    inputBruto.addEventListener("input", calcularPeso);
    selectTara.addEventListener("change", calcularPeso);
});
 
// Inicializa Select2 para clientes
$(document).ready(function () {
    $('.select2-single').select2({
        placeholder: "Digite o nome do cliente",
        allowClear: true,
        width: '100%',
        theme: 'bootstrap4'
    });
});
</script>
 
</body>
</html>
