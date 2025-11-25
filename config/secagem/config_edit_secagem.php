<?php
include_once('../../config/conexao.php');

if (isset($_POST['submit'])) {
    $id = intval($_POST['id_secagem']);
    $secadora = intval($_POST['secadora']);
    $peso = floatval($_POST['peso']);
    $peso_molhado = floatval($_POST['peso_molhado']);
    $id_tara = intval($_POST['id_tara']); 
    $id_operador = intval($_POST['id_operador']);
    $id_processo = intval($_POST['id_processo']);

    $sqlUpdate = "
        UPDATE secagem
        SET 
            secadora = ?, 
            peso = ?, 
            peso_molhado = ?, 
            id_tara = ?,
            id_operador = ?,
            id_processo = ?
        WHERE id_secagem = ?
    ";

    $stmt = $conexao->prepare($sqlUpdate);
    if ($stmt) {
        // Tipos: i = integer, d = double
        $stmt->bind_param(
            "idddiii", 
            $secadora, 
            $peso, 
            $peso_molhado, 
            $id_tara, 
            $id_operador, 
            $id_processo, 
            $id
        );

        if ($stmt->execute()) {
            header("Location: ../../pages/secagem/secagem.php");
            exit();
        } else {
            echo "Erro ao atualizar: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Erro na preparação da query: " . $conexao->error;
    }
}
?>
