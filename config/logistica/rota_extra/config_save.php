<?php
include_once('../../conexao.php');

if (isset($_GET['id_rota_extra'])) {
    $id = intval($_GET['id_rota_extra']);

    $sqlCheck = "SELECT * FROM rotas_extras WHERE id_rota_extra = $id";
    $resCheck = $conexao->query($sqlCheck);

    if ($resCheck && $resCheck->num_rows > 0) {

        $sqlInsert = "
            INSERT INTO historico_rotas 
                (tipo, id_rota_origem, id_cliente, material, data_inicio, hora_inicio, data_fechamento)
            SELECT 
                'extra' AS tipo,
                r.id_rota_extra AS id_rota_origem,
                r.id_cliente,
                r.material,
                DATE(r.data_rota) AS data_inicio,
                TIME(r.hora_rota) AS hora_inicio,
                NOW() AS data_fechamento
            FROM rotas_extras r
            WHERE r.id_rota_extra = $id
        ";

        if ($conexao->query($sqlInsert) === TRUE) {

            $sqlDeleteRota = "DELETE FROM rotas_extras WHERE id_rota_extra = $id";
            $conexao->query($sqlDeleteRota);

            header("Location: ../../../pages/logistica/rota_extra/rota_extra.php");
            exit;

        } else {
            echo "❌ Erro ao salvar no histórico: " . $conexao->error;
        }

    } else {
        echo "⚠️ Rota extra não encontrada.";
    }

} else {
    header("Location: ../../pages/logistica/index.php");
    exit();
}
?>
