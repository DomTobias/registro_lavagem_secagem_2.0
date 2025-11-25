<?php
include_once('../../config/conexao.php'); 

if (isset($_GET['id_pesagem'])) {
    $id = $_GET['id_pesagem'];

    $sqlDelete = "DELETE FROM pesagem WHERE id_pesagem = $id";
    $resultDelete = $conexao->query($sqlDelete);

    if ($resultDelete) {
        header('Location: ../../pages/pesagem/pesagem.php');
        exit();
    } else {
        echo "Erro ao excluir: " . $conexao->error;
    }
} else {
    header('Location: ../../pages/pesagem/pesagem.php');
    exit();
}
?>
