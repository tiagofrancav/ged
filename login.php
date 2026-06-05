<?php
session_start();
include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cpf = mysqli_real_escape_string($conexao, $_POST['cpf']);
    $senha_digitada = $_POST['senha'];

    $sql = "SELECT * FROM usuarios WHERE cpf = '$cpf'";
    $resultado = mysqli_query($conexao, $sql);
    $usuario = mysqli_fetch_assoc($resultado);

    if ($usuario && password_verify($senha_digitada, $usuario['senha'])) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['nivel_acesso'] = $usuario['nivel_acesso'];
        header("Location: index.php"); 
        exit;
    } else {
        $erro = "CPF ou senha incorretos!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - OKTO GED</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">
    <div class="form-box form-box-login">
        <img src="logo.png" alt="OKTO Serviços" onerror="this.style.display='none'">
        <h2>Sistema GED</h2>
        
        <?php if(isset($erro)) { echo "<div class='mensagem erro'>$erro</div>"; } ?>
        
        <form method="POST" action="">
            <label>Login</label>
            <input type="text" name="cpf" required placeholder="Apenas números">
            
            <label>Senha</label>
            <input type="password" name="senha" required>
            
            <button type="submit">Acessar Plataforma</button>
        </form>
    </div>
</body>
</html>