<?php
if (!isset($_GET['id_pesagem'])) {
    die("ID da pesagem não informado!");
}

$id_pesagem = intval($_GET['id_pesagem']);
$local = '127.0.0.1';
$username = 'root';
$password = '';
$banco = 'registro_lavagem_secagem';
$impressora = "POS-80"; // Nome da impressora

$conexao = new mysqli($local, $username, $password, $banco, 3306);
if ($conexao->connect_error) {
    die("Erro na conexão: " . $conexao->connect_error);
}


$sql = "
    SELECT l.id_pesagem, l.data_inicio, l.hora_inicio, l.peso,
           COALESCE(c.nome_cliente, '-') AS nome_cliente
    FROM pesagem l
    LEFT JOIN clientes c ON l.id_cliente = c.id_cliente
    WHERE l.id_pesagem = $id_pesagem
    LIMIT 1
";
$result = $conexao->query($sql);

if ($result->num_rows == 0) {
    die("Pesagem não encontrada!");
}

$row = $result->fetch_assoc();
$conexao->close();

// === CONTEÚDO SIMPLES E CURTO ===
$conteudo  = "PESAGEM: " . $row['id_pesagem'] . "\n";
$conteudo .= "DATA: " . date('d/m/Y', strtotime($row['data_inicio'])) . "\n";
$conteudo .= "HORA: " . $row['hora_inicio'] . "\n";
$conteudo .= "CLIENTE: " . $row['nome_cliente'] . "\n";
$conteudo .= "PESO: " . number_format($row['peso'], 2, ',', '.') . " Kg\n\n";

$arquivo = tempnam(sys_get_temp_dir(), 'pesagem_') . ".txt";
file_put_contents($arquivo, $conteudo);

shell_exec("notepad /p \"$arquivo\"");

unlink($arquivo);

header('Location: ../../pages/pesagem/pesagem.php');
exit; 
?>