<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header("Location: login.php"); exit; }
include 'conexao.php';

$clientes = mysqli_query($conexao, "SELECT * FROM clientes ORDER BY nome ASC");
$tipos = mysqli_query($conexao, "SELECT * FROM tipos_documento ORDER BY nome_tipo ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Novo Documento - OKTO GED</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="header-logo">
            <img src="logo.png" alt="OKTO" onerror="this.style.display='none'">
            <h2>Sistema GED</h2>
        </div>
        <div class="header-user">
            <span><?= $_SESSION['usuario_nome'] ?></span>
            <a href="logout.php">Sair</a>
        </div>
    </div>

    <div class="form-box">
        <h2>Arquivar Documento</h2>
        <form action="salvar_documento.php" method="POST" enctype="multipart/form-data">
            <label>Empresa (Contêiner):</label>
            <select name="cliente_id" required>
                <option value="">Selecione...</option>
                <?php while($cli = mysqli_fetch_assoc($clientes)) { echo "<option value='{$cli['id']}'>{$cli['nome']}</option>"; } ?>
            </select>

            <label>Tipo de Documento:</label>
            <select name="tipo_id" required>
                <option value="">Selecione...</option>
                <?php while($tipo = mysqli_fetch_assoc($tipos)) { echo "<option value='{$tipo['id']}'>{$tipo['nome_tipo']}</option>"; } ?>
            </select>

            <label>Número do Processo:</label>
            <input type="text" name="numero_processo" required>

            <label>Deputado/Parte:</label>
            <input type="text" name="deputado_parte" required>

            <label>Assunto/Ementa:</label>
            <textarea name="assunto" rows="3" required></textarea>

            <label>Arquivo Digitalizado (PDF):</label>
            <input type="file" name="arquivo_pdf" accept=".pdf" required>

            <button type="submit">Salvar no Acervo</button>
        </form>
        <a href="index.php" class="btn-voltar">Cancelar e Voltar</a>
    </div>
</body>
</html>