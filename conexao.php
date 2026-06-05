<?php
// Configurações do Banco de Dados
$host = "localhost";
$user = "root";
$senha = "";
$banco = "ged_okto";
$porta = "3310"; //colocar a variavel quando a porta for altarada deixando de ser 3309 padrao

// Estabelece a conexão
$conexao = mysqli_connect($host, $user, $senha, $banco, $porta);

// Verifica se houve erro
if (!$conexao) {
    die("Erro crítico na conexão com o banco de dados: " . mysqli_connect_error());
}

// Configura o charset para evitar problemas com acentuação (ç, ã, á) puxada do banco
mysqli_set_charset($conexao, "utf8mb4");
?>