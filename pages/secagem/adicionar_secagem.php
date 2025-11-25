<?php
include_once('../../config/conexao.php');

$sql = "SELECT id_processo, nome FROM processos";
$result = $conexao->query($sql);

$sql_operador = "SELECT id_operador, nome FROM operadores";
$result_operador = $conexao->query($sql_operador);

$sql_tara = "SELECT * FROM tara";
$result_tara = $conexao->query($sql_tara);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Secagem</title>

    <link rel="stylesheet"
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css"
          integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO"
          crossorigin="anonymous">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="d-flex flex-column align-items-center py-5">

<h1 class="mb-4">Adicionar Roupa de Secagem</h1>

<form action="../../config/secagem/config_secagem.php" method="post" class="w-100 d-flex flex-column align-items-center">

    <div class="form-group w-25">
        <label for="secadora">Secadora</label>
        <input type="number" class="form-control" id="secadora" name="secadora" placeholder="Nº da Secadora" required>
    </div>

    <div class="form-group w-25">
        <label for="processo">Processo</label>
        <select class="form-control" id="processo" name="processo" required>
            <option selected disabled>Selecione o Processo</option>
            <?php while($row = $result->fetch_assoc()): ?>
                <option value="<?= $row['id_processo']; ?>"><?= $row['nome']; ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="form-group w-25">
        <label for="operador">Operador</label>
        <select class="form-control" name="operador" id="operador" required>
            <option selected disabled>Selecione o operador</option>
            <?php while($row = $result_operador->fetch_assoc()): ?>
                <option value="<?= $row['id_operador']; ?>"><?= $row['nome']; ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="form-group w-25">
        <label for="peso_molhado">Kg Molhado</label>
        <input type="number" step="any" class="form-control" id="peso_molhado" name="peso_molhado" placeholder="Digite o Peso Molhado" required>
    </div>

    <div class="form-group w-25">
        <label for="tara">Tara Carrinho</label>
        <select class="form-control" name="tara" id="tara" required>
            <option selected disabled>Selecione o Tara</option>
            <?php while($row = $result_tara->fetch_assoc()): ?>
                <option value="<?= $row['id_tara']; ?>" data-valor="<?= $row['valor_tara']; ?>">
                    <?= $row['valor_tara']; ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="form-group w-25">
        <label for="peso">Kg (Resultado)</label>
        <input type="number" step="any" class="form-control" id="peso" name="peso" readonly required>
    </div>

    <div class="d-flex mt-3">
        <button type="submit" name="submit" class="btn btn-success mr-2">
            <i class="fa-solid fa-paper-plane"></i> Salvar
        </button>

        <button type="button" class="btn btn-danger mr-2" data-toggle="modal" data-target="#ExemploModalCentralizado">
            <i class="fa fa-times" aria-hidden="true"></i> Cancelar
        </button>
    </div>
</form>

<!-- Modal de confirmação -->
<div class="modal fade" id="ExemploModalCentralizado" tabindex="-1" role="dialog" aria-labelledby="TituloModalCentralizado" aria-hidden="true">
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
                <a href="secagem.php">
                    <button type="button" class="btn btn-danger">Sim</button>
                </a>
            </div>

        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" crossorigin="anonymous"></script>

<script>
document.addEventListener("DOMContentLoaded", () => {
    const inputMolhado = document.getElementById("peso_molhado");
    const selectTara = document.getElementById("tara");
    const inputPeso = document.getElementById("peso");

    function calcularPeso() {
        const pesoMolhado = parseFloat(inputMolhado.value) || 0;
        const option = selectTara.options[selectTara.selectedIndex];
        const taraValor = parseFloat(option?.dataset?.valor) || 0;
        const resultado = pesoMolhado - taraValor;

        inputPeso.value = resultado > 0 ? resultado.toFixed(2) : 0;
    }

    inputMolhado.addEventListener("input", calcularPeso);
    selectTara.addEventListener("change", calcularPeso);
});
</script>

</body>
</html>
