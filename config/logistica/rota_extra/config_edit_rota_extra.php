<?php
include_once('../../conexao.php');

if (isset($_POST['id_rota_extra'])) {
    $id = intval($_POST['id_rota_extra']);
    $id_cliente = intval($_POST['id_cliente']);
    $hora_rota = $conexao->real_escape_string($_POST['hora_rota']);
    $material = $conexao->real_escape_string($_POST['material']);

    // Atualiza os dados da rota extra
    $sqlUpdate = "
        UPDATE rotas_extras
        SET 
            id_cliente = $id_cliente, 
            hora_rota = '$hora_rota',
            material = '$material'
        WHERE id_rota_extra = $id
    ";

    if ($conexao->query($sqlUpdate)) {
        header("Location: ../../../pages/logistica/rota_extra/rota_extra.php");
        exit();
    } else {
        die('Erro ao atualizar rota extra: ' . $conexao->error);
    }

} else {
    header("Location: ../../../pages/logistica/rota_extra/rota_extra.php");
    exit();
}
?>
