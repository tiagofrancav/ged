<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header("Location: login.php"); exit; }
include 'conexao.php';

$busca = "";
$filtro_sql = "";
if (isset($_GET['busca']) && !empty($_GET['busca'])) {
    $busca = mysqli_real_escape_string($conexao, $_GET['busca']);
    $filtro_sql = " WHERE d.numero_processo LIKE '%$busca%' OR d.deputado_parte LIKE '%$busca%' ";
}

$sql = "SELECT d.id, c.nome AS cliente, t.nome_tipo AS tipo, d.numero_processo, d.deputado_parte, d.assunto, d.data_cadastro, d.caminho_arquivo 
        FROM documentos d
        JOIN clientes c ON d.cliente_id = c.id
        JOIN tipos_documento t ON d.tipo_id = t.id 
        $filtro_sql
        ORDER BY d.data_cadastro DESC";
$resultado = mysqli_query($conexao, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Painel - OKTO GED</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="header-logo">
            <img src="logo.png" alt="OKTO" onerror="this.style.display='none'">
            <h2>Sistema GED</h2>
        </div>
        <div class="header-user">
            <span><?= $_SESSION['usuario_nome'] ?> (<?= $_SESSION['nivel_acesso'] ?>)</span>
            <a href="logout.php">Sair</a>
        </div>
    </div>

    <div class="container">
        <div class="barra-ferramentas">
            <div>
                <a href="cadastrar.php" class="btn btn-novo">+ Novo Documento</a>
                <a href="exportar_excel.php" class="btn btn-excel">Gerar Excel</a>
                <?php if ($_SESSION['nivel_acesso'] == 'admin') { ?>
                    <a href="cadastrar_usuario.php" class="btn btn-admin">+ Novo Colaborador</a>
                    <a href="painel_config.php" class="btn btn-config">Configurações</a>
                <?php } ?>
            </div>
            
            <form method="GET" action="index.php" style="display: flex; gap: 10px;">
                <input type="text" name="busca" placeholder="Buscar Processo/Deputado..." value="<?= $busca ?>" style="width: 280px; margin: 0;">
                <button type="submit" style="margin: 0; width: auto; background-color: var(--cinza-escuro);">Buscar</button>
            </form>
        </div>

        <table>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Tipo</th>
                <th>Nº Processo</th>
                <th>Deputado/Parte</th>
                <th>Assunto/Ementa</th>
                <th>Data</th>
                <th>Ação</th>
            </tr>
            <?php 
            if (mysqli_num_rows($resultado) > 0) {
                while($linha = mysqli_fetch_assoc($resultado)) { 
            ?>
            <tr>
                <td><?= $linha['id'] ?></td>
                <td><strong><?= $linha['cliente'] ?></strong></td>
                <td><?= $linha['tipo'] ?></td>
                <td><?= $linha['numero_processo'] ?></td>
                <td><?= $linha['deputado_parte'] ?></td>
                <td><?= substr($linha['assunto'], 0, 50) ?>...</td>
                <td><?= date("d/m/Y", strtotime($linha['data_cadastro'])) ?></td>
                <td><a href="<?= $linha['caminho_arquivo'] ?>" target="_blank" class="btn btn-abrir">Ver PDF</a></td>
            </tr>
            <?php } } else { echo "<tr><td colspan='8' style='text-align:center;'>Nenhum documento encontrado.</td></tr>"; } ?>
        </table>
    </div>
</body>
</html>