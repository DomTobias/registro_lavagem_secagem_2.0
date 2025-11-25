<?php

if (isset($_POST['submit'])) {

    include_once ('../../config/conexao.php');

    $secadora  = $_POST['secadora'];
    $processo  = $_POST['processo'];  
    $operador  = $_POST['operador'];  
    $peso      = $_POST['peso'];
    $peso_molhado = $_POST['peso_molhado'];
    $id_tara = $_POST['tara'];

    $sql = "INSERT INTO secagem (data_inicio, hora_inicio, secadora, id_processo, id_operador, peso, peso_molhado, id_tara) 
            VALUES (CURDATE(), CURTIME(), '$secadora', '$processo', '$operador', '$peso', '$peso_molhado', '$id_tara' )";

    $result = mysqli_query($conexao, $sql);

    if ($result) {
        header('Location: ../../pages/secagem/secagem.php');
        exit();
    } else {
        echo "Erro ao inserir: " . $conexao->error;
    }
}
?>
