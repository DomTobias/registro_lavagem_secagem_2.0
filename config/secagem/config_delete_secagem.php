<?php
include_once('../../config/conexao.php'); 

if (isset($_GET['id_secagem'])) {
    $id = $_GET['id_secagem'];

    $sqlDelete = "DELETE FROM secagem WHERE id_secagem = $id";
    $resultDelete = $conexao->query($sqlDelete);

    if ($resultDelete) {
        header('Location: ../../pages/secagem/secagem.php');
        exit();
    } else {
        echo "Erro ao excluir: " . $conexao->error;
    }
} else {
    header('Location: ../../pages/secagem/secagem.php');
    exit();
}
?>
