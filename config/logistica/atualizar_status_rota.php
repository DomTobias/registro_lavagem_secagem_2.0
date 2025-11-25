<?php
include_once('../../config/conexao.php');

if (isset($_POST['id_rota_definida']) && isset($_POST['acao'])) {
    $id = intval($_POST['id_rota_definida']);
    $acao = $_POST['acao'];

    if ($acao === 'abrir') {
        $novo_status = 'andamento';
    } elseif ($acao === 'fechar') {
        $novo_status = 'concluida';
    } else {
        exit('acao_invalida');
    }

    $sql = "UPDATE rotas_definidas SET status = '$novo_status' WHERE id_rota_definida = $id";
    echo mysqli_query($conexao, $sql) ? 'ok' : 'erro';
}
?>
