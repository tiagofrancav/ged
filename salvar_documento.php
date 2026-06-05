<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header("Location: login.php"); exit; }
include 'conexao.php';

$cliente_id = (int)$_POST['cliente_id'];
$tipo_id = (int)$_POST['tipo_id'];
$usuario_id = $_SESSION['usuario_id'];
$numero_processo = mysqli_real_escape_string($conexao, $_POST['numero_processo']);
$deputado = mysqli_real_escape_string($conexao, $_POST['deputado_parte']);
$assunto = mysqli_real_escape_string($conexao, $_POST['assunto']);

$query_cliente = mysqli_query($conexao, "SELECT nome FROM clientes WHERE id = $cliente_id");
$nome_cliente = mysqli_fetch_assoc($query_cliente)['nome'];

$pasta_destino = "arquivos/" . $nome_cliente . "/" . date('Y') . "/" . date('m') . "/";
if (!is_dir($pasta_destino)) { mkdir($pasta_destino, 0777, true); }

$nome_seguro = uniqid() . "_" . basename($_FILES['arquivo_pdf']['name']);
$caminho_completo = $pasta_destino . $nome_seguro;

if (move_uploaded_file($_FILES['arquivo_pdf']['tmp_name'], $caminho_completo)) {
    $sql = "INSERT INTO documentos (cliente_id, tipo_id, usuario_id, numero_processo, deputado_parte, assunto, caminho_arquivo) 
            VALUES ($cliente_id, $tipo_id, $usuario_id, '$numero_processo', '$deputado', '$assunto', '$caminho_completo')";
            
    if (mysqli_query($conexao, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Erro no banco: " . mysqli_error($conexao);
    }
} else {
    echo "Erro de upload.";
}
?>