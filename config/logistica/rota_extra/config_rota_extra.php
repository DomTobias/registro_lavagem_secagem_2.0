<?php

if (isset($_POST['submit'])) {

    include_once ('../../conexao.php');

    $id_cliente = $_POST['id_cliente']; 
    $material = $_POST['material'];
    $hora_rota = $_POST['hora_rota'];

    $sql = "INSERT INTO rotas_extras (id_cliente, material, hora_rota) VALUES ('$id_cliente', '$material', '$hora_rota')";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        header('Location: ../../../pages/logistica/rota_extra/rota_extra.php');
        exit();
    } else {
        echo "Erro ao inserir: " . $conexao->error;
    }
}

?>
