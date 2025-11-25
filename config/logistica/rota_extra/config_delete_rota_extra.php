<?php
include_once('../../../config/conexao.php');

if (isset($_GET['id_rota_extra'])) {
    $id = intval($_GET['id_rota_extra']);

    // Inicia transação
    $conexao->begin_transaction();

    try {
        // 1) Apaga os registros filhos em rotas_extras_materiais
        $stmt1 = $conexao->prepare("DELETE FROM rotas_extras_materiais WHERE id_rota_extra = ?");
        $stmt1->bind_param("i", $id);
        if (!$stmt1->execute()) {
            throw new Exception("Erro ao excluir materiais: " . $stmt1->error);
        }
        $stmt1->close();

        // 2) Apaga o registro da tabela rotas_extras
        $stmt2 = $conexao->prepare("DELETE FROM rotas_extras WHERE id_rota_extra = ?");
        $stmt2->bind_param("i", $id);
        if (!$stmt2->execute()) {
            throw new Exception("Erro ao excluir rota: " . $stmt2->error);
        }
        $stmt2->close();

        // Confirma a transação
        $conexao->commit();

        header('Location: ../../../pages/logistica/rota_extra/rota_extra.php');
        exit();
    } catch (Exception $e) {
        // Reverte transação em caso de erro
        $conexao->rollback();
        echo "Erro ao excluir: " . $e->getMessage();
        exit();
    }
} else {
    header('Location: ../../../pages/logistica/rota_extra.php');
    exit();
}
?>
