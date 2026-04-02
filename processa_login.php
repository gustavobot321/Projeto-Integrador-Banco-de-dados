<?php
session_start();
require 'conecta.php';

// Verifica se os dados foram enviados
if (isset($_POST['email']) && isset($_POST['senha'])) {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // CORREÇÃO: "usuarios" no plural para bater com o seu banco de dados
    $sql = "SELECT * FROM usuarios WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':email', $email);
    $stmt->execute();

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    // Teste de comparação simples (já que você inseriu '123' puro no HeidiSQL)
    if ($usuario && $senha == $usuario['senha']) {
        $_SESSION['usuario_id']   = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        
        // Verifique se o arquivo admin.php ou admin_painel.php existe
        header("Location: admin.php");
        exit;
    } else {
        echo "E-mail ou senha inválidos.";
    }
} else {
    header("Location: login.php");
    exit;
}
?>