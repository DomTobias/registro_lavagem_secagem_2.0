<?php

if (isset($_POST['submit'])) {

    include_once ('../conexao.php');

    $nome_cliente  = $_POST['nome_cliente']; 

    $sql = "INSERT INTO clientes (nome_cliente) 
            VALUES ('$nome_cliente')";

    $result = mysqli_query($conexao, $sql);

    if ($result) {
        header('Location: ../../pages/pesagem/clientes.php');
        exit();
    } else {
        echo "Erro ao inserir: " . $conexao->error;
    }
}
?>
