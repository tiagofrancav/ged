<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header("Location: login.php"); exit; }
include 'conexao.php';

header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=Acervo_GED_OKTO.xls");
header("Pragma: no-cache");
header("Expires: 0");
echo "<meta http-equiv='Content-Type' content='text/html; charset=utf-8'>";

$sql = "SELECT d.id, c.nome AS cliente, t.nome_tipo AS tipo, d.numero_processo, d.deputado_parte, d.assunto, d.data_cadastro 
        FROM documentos d JOIN clientes c ON d.cliente_id = c.id JOIN tipos_documento t ON d.tipo_id = t.id ORDER BY d.data_cadastro DESC";
$resultado = mysqli_query($conexao, $sql);
?>
<table border="1">
    <tr>
        <th style="background-color: #28a745; color: white;">ID</th>
        <th style="background-color: #28a745; color: white;">Empresa/Cliente</th>
        <th style="background-color: #28a745; color: white;">Tipo</th>
        <th style="background-color: #28a745; color: white;">Nº Processo</th>
        <th style="background-color: #28a745; color: white;">Deputado/Parte</th>
        <th style="background-color: #28a745; color: white;">Assunto/Ementa</th>
        <th style="background-color: #28a745; color: white;">Data de Cadastro</th>
    </tr>
    <?php while($linha = mysqli_fetch_assoc($resultado)) { ?>
    <tr>
        <td><?= $linha['id'] ?></td>
        <td><?= $linha['cliente'] ?></td>
        <td><?= $linha['tipo'] ?></td>
        <td><?= $linha['numero_processo'] ?></td>
        <td><?= $linha['deputado_parte'] ?></td>
        <td><?= $linha['assunto'] ?></td>
        <td><?= date("d/m/Y", strtotime($linha['data_cadastro'])) ?></td>
    </tr>
    <?php } ?>
</table>