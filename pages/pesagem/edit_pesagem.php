<?php
include_once('../../config/conexao.php');

if (!isset($_GET['id_pesagem']) || empty($_GET['id_pesagem'])) {
    die("ID da pesagem não informado.");
}

$id = intval($_GET['id_pesagem']);

// Buscar pesagem incluindo peso_bruto e tara (usando id_tara)
$sqlPesagem = "
    SELECT p.id_pesagem, p.id_cliente, p.peso, p.peso_bruto, p.id_tara, c.nome_cliente, t.valor_tara
    FROM pesagem p
    LEFT JOIN clientes c ON p.id_cliente = c.id_cliente
    LEFT JOIN tara t ON p.id_tara = t.id_tara
    WHERE p.id_pesagem = $id
";
$resultPesagem = mysqli_query($conexao, $sqlPesagem);

if (!$resultPesagem || mysqli_num_rows($resultPesagem) === 0) {
    die("Pesagem não encontrada.");
}

$dadosPesagem = mysqli_fetch_assoc($resultPesagem);
$id_cliente = $dadosPesagem['id_cliente'];
$peso = $dadosPesagem['peso'];
$peso_bruto = $dadosPesagem['peso_bruto'];
$id_tara = $dadosPesagem['id_tara'];

// Buscar lista de clientes
$sqlClientes = "SELECT id_cliente, nome_cliente FROM clientes ORDER BY nome_cliente ASC";
$resultClientes = mysqli_query($conexao, $sqlClientes);
if (!$resultClientes) {
    die("Erro ao buscar clientes: " . mysqli_error($conexao));
}

// Buscar lista de taras
$sqlTara = "SELECT id_tara, valor_tara FROM tara ORDER BY valor_tara ASC";
$resultTara = mysqli_query($conexao, $sqlTara);
if (!$resultTara) {
    die("Erro ao buscar taras: " . mysqli_error($conexao));
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Pesagem</title>

    <link rel="stylesheet" 
          href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
    <link rel="stylesheet" 
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="d-flex flex-column align-items-center py-5">

    <h1 class="mb-4">Editar Pesagem</h1>

    <form class="w-100 d-flex flex-column align-items-center" 
          method="post" 
          action="../../config/pesagem/config_edit_pesagem.php">

        <input type="hidden" name="id_pesagem" value="<?= $id ?>">

        <!-- Cliente -->
        <div class="form-group w-25">
            <label for="cliente">Cliente</label>
            <select class="form-control" id="cliente" name="id_cliente" required>
                <option value="" disabled>Selecione o cliente</option>
                <?php while ($row = mysqli_fetch_assoc($resultClientes)) { ?>
                    <option value="<?= $row['id_cliente'] ?>" 
                        <?= ($row['id_cliente'] == $id_cliente) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($row['nome_cliente']) ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <!-- Peso Bruto -->
        <div class="form-group w-25">
            <label for="peso_bruto">Peso Bruto</label>
            <input
                type="text"
                class="form-control"
                id="peso_bruto"
                name="peso_bruto"
                placeholder="Digite o Peso Bruto"
                value="<?= htmlspecialchars($peso_bruto) ?>"
                required
                oninput="this.value = this.value.replace(/[^0-9.,]/g,'').replace(/,/g,'.')"
            >
        </div>

        <!-- Tara -->
        <div class="form-group w-25">
            <label for="tara">Tara</label>
            <select class="form-control" id="tara" name="id_tara" required>
                <option value="" disabled>Selecione a Tara</option>
                <?php while ($t = mysqli_fetch_assoc($resultTara)) { ?>
                    <option value="<?= $t['id_tara'] ?>" 
                        data-valor="<?= $t['valor_tara'] ?>"
                        <?= ($t['id_tara'] == $id_tara) ? 'selected' : '' ?>>
                        <?= $t['valor_tara'] ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <!-- Peso Líquido -->
        <div class="form-group w-25">
            <label for="peso">Peso Líquido</label>
            <input 
                type="text" 
                class="form-control" 
                id="peso" 
                name="peso" 
                value="<?= htmlspecialchars($peso) ?>"
                readonly 
                required>
        </div>        

        <div class="d-flex mt-3">
            <button type="submit" name="submit" class="btn btn-success mr-2">
                <i class="fa-solid fa-paper-plane"></i> Salvar
            </button>
            
            <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#cancelarModal">
                <i class="fa fa-times"></i> Cancelar
            </button>
        </div>
    </form>

    <!-- Modal de Cancelar -->
    <div class="modal fade" id="cancelarModal" tabindex="-1" role="dialog" aria-labelledby="TituloModal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmação</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">Tem certeza que deseja cancelar a edição?</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Não</button>
                    <a href="../pesagem/pesagem.php" class="btn btn-danger">Sim</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js"></script>

    <script>
        const pesoBruto = document.getElementById('peso_bruto');
        const tara = document.getElementById('tara');
        const pesoLiquido = document.getElementById('peso');

        function atualizarPesoLiquido() {
            const bruto = parseFloat(pesoBruto.value.replace(',', '.')) || 0;
            const option = tara.options[tara.selectedIndex];
            const taraValor = parseFloat(option?.dataset?.valor) || 0;
            const liquido = bruto - taraValor;
            pesoLiquido.value = liquido >= 0 ? liquido.toFixed(2) : 0;
        }

        pesoBruto.addEventListener('input', atualizarPesoLiquido);
        tara.addEventListener('change', atualizarPesoLiquido);

        atualizarPesoLiquido();
    </script>
</body>
</html>
