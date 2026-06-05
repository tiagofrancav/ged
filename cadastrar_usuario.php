<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['nivel_acesso'] != 'admin') { header("Location: index.php"); exit; }

$mensagem = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = mysqli_real_escape_string($conexao, $_POST['nome']);
    $cpf = mysqli_real_escape_string($conexao, $_POST['cpf']);
    $nivel = $_POST['nivel_acesso'];

    $cpf_limpo = preg_replace('/[^0-9]/', '', $cpf);
    $senha_provisoria = substr($cpf_limpo, 0, 6);
    $senha_hash = password_hash($senha_provisoria, PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nome, cpf, senha, nivel_acesso) VALUES ('$nome', '$cpf', '$senha_hash', '$nivel')";

    if (mysqli_query($conexao, $sql)) {
        $mensagem = "<div class='mensagem sucesso'>Criado! A senha inicial é: <strong>$senha_provisoria</strong></div>";
    } else {
        $mensagem = "<div class='mensagem erro'>Erro. Este CPF já está cadastrado.</div>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Usuários - OKTO GED</title>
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
        <h2>Novo Colaborador</h2>
        <?= $mensagem ?>
        <form method="POST" action="">
            <label>Nome Completo:</label>
            <input type="text" name="nome" required>

            <label>CPF (Login):</label>
            <input type="text" name="cpf" required placeholder="Apenas números">

            <label>Nível de Acesso:</label>
            <select name="nivel_acesso" required>
                <option value="colaborador">Colaborador</option>
                <option value="admin">Administrador</option>
            </select>

            <button type="submit">Criar Usuário</button>
        </form>
        <a href="index.php" class="btn-voltar">Voltar ao Painel</a>
    </div>
</body>
</html>