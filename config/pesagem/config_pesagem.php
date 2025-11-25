<?php

if (isset($_POST['submit'])) {

    include_once ('../conexao.php');

    $cliente = $_POST['cliente']; 
    $peso_bruto = $_POST['peso_bruto'];
    $id_tara = $_POST['tara'];
    $peso = $_POST['peso'];

    $sql = "INSERT INTO pesagem (id_cliente, peso_bruto,id_tara, peso) VALUES ('$cliente', '$peso_bruto', '$id_tara', '$peso')";
    $result = mysqli_query($conexao, $sql);

    if ($result) {
        header('Location: ../../pages/pesagem/pesagem.php');
        exit();
    } else {
        echo "Erro ao inserir: " . $conexao->error;
    }
}

?>
