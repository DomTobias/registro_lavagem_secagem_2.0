<?php
include_once('../../config/conexao.php');

if (isset($_POST['submit'])) {
    // Sanitização básica
    $id = intval($_POST['id_pesagem']);
    $peso = floatval($_POST['peso']);
    $peso_bruto = floatval($_POST['peso_bruto']);
    $id_tara = intval($_POST['id_tara']); // agora corretamente com o nome do campo
    $id_cliente = intval($_POST['id_cliente']);

    // Atualiza a pesagem com segurança
    $sqlUpdate = "
        UPDATE pesagem 
        SET 
            id_cliente = ?, 
            peso = ?, 
            peso_bruto = ?, 
            id_tara = ?
        WHERE id_pesagem = ?
    ";

    $stmt = $conexao->prepare($sqlUpdate);
    if ($stmt) {
        $stmt->bind_param("iddii", $id_cliente, $peso, $peso_bruto, $id_tara, $id);

        if ($stmt->execute()) {
            header("Location: ../../pages/pesagem/pesagem.php");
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
