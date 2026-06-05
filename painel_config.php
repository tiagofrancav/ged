<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['nivel_acesso'] != 'admin') { header("Location: index.php"); exit; }

$mensagem = "";

if (isset($_GET['excluir_cliente'])) {
    $id_excluir = (int)$_GET['excluir_cliente'];
    try {
        mysqli_query($conexao, "DELETE FROM clientes WHERE id = $id_excluir");
        $mensagem = "<div class='mensagem sucesso'>Empresa excluída com sucesso!</div>";
    } catch (mysqli_sql_exception $e) {
        $mensagem = "<div class='mensagem erro'>Ação bloqueada! Esta empresa possui documentos vinculados.</div>";
    }
}

if (isset($_GET['excluir_tipo'])) {
    $id_excluir = (int)$_GET['excluir_tipo'];
    try {
        mysqli_query($conexao, "DELETE FROM tipos_documento WHERE id = $id_excluir");
        $mensagem = "<div class='mensagem sucesso'>Tipo de documento excluído com sucesso!</div>";
    } catch (mysqli_sql_exception $e) {
        $mensagem = "<div class='mensagem erro'>Ação bloqueada! Este tipo já está sendo usado.</div>";
    }
}

if (isset($_POST['cadastrar_cliente'])) {
    $novo_cliente = mysqli_real_escape_string($conexao, $_POST['nome_cliente']);
    $checa = mysqli_query($conexao, "SELECT id FROM clientes WHERE nome = '$novo_cliente'");
    if(mysqli_num_rows($checa) == 0) {
        mysqli_query($conexao, "INSERT INTO clientes (nome) VALUES ('$novo_cliente')");
        $mensagem = "<div class='mensagem sucesso'>Nova empresa adicionada!</div>";
    } else {
        $mensagem = "<div class='mensagem erro'>Empresa já cadastrada.</div>";
    }
}

if (isset($_POST['cadastrar_tipo'])) {
    $novo_tipo = mysqli_real_escape_string($conexao, $_POST['nome_tipo']);
    $checa = mysqli_query($conexao, "SELECT id FROM tipos_documento WHERE nome_tipo = '$novo_tipo'");
    if(mysqli_num_rows($checa) == 0) {
        mysqli_query($conexao, "INSERT INTO tipos_documento (nome_tipo) VALUES ('$novo_tipo')");
        $mensagem = "<div class='mensagem sucesso'>Novo tipo adicionado!</div>";
    } else {
        $mensagem = "<div class='mensagem erro'>Tipo já existe.</div>";
    }
}

$clientes = mysqli_query($conexao, "SELECT * FROM clientes ORDER BY nome ASC");
$tipos = mysqli_query($conexao, "SELECT * FROM tipos_documento ORDER BY nome_tipo ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Configurações - OKTO GED</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="header-logo">
            <img src="logo.png" alt="OKTO" onerror="this.style.display='none'">
            <h2>Configurações da Plataforma</h2>
        </div>
        <div class="header-user">
            <a href="index.php">Voltar ao Painel</a>
        </div>
    </div>

    <div class="container">
        <?= $mensagem ?>

        <div class="grid-config">
            <div class="box">
                <h3>Empresas / Clientes OKTO</h3>
                <form method="POST" class="form-simples">
                    <input type="text" name="nome_cliente" required placeholder="Ex: DETRAN">
                    <button type="submit" name="cadastrar_cliente">Adicionar</button>
                </form>
                <ul class="lista-config">
                    <?php while($c = mysqli_fetch_assoc($clientes)) { ?>
                        <li>
                            <?= $c['nome'] ?>
                            <a href="?excluir_cliente=<?= $c['id'] ?>" class="btn-excluir" onclick="return confirm('Excluir esta empresa?')">❌</a>
                        </li>
                    <?php } ?>
                </ul>
            </div>

            <div class="box">
                <h3>Tipos de Documento</h3>
                <form method="POST" class="form-simples">
                    <input type="text" name="nome_tipo" required placeholder="Ex: Contrato">
                    <button type="submit" name="cadastrar_tipo">Adicionar</button>
                </form>
                <ul class="lista-config">
                    <?php while($t = mysqli_fetch_assoc($tipos)) { ?>
                        <li>
                            <?= $t['nome_tipo'] ?>
                            <a href="?excluir_tipo=<?= $t['id'] ?>" class="btn-excluir" onclick="return confirm('Excluir este tipo de documento?')">❌</a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>