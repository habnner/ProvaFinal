<?php
session_start();
require_once '../model/usuario_model.php';
require_once '../view/utils/validacoes.php'; 

if (isset($_SESSION['usuario_id'])) {
    header("Location: feed_controller.php");
    exit;
}

$erro = "";
$sucesso = "";
$email_preenchido = "";

if (isset($_GET['sucesso']) && $_GET['sucesso'] === 'cadastro') {
    $sucesso = "Cadastro realizado com sucesso! Faça login para continuar.";
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $senha = trim($_POST["senha"] ?? "");
    $email_preenchido = htmlspecialchars($email);

    if (empty($email) || empty($senha)) {
        $erro = "Preencha todos os campos!";
    } else {
        $usuario = buscarUsuarioPorEmail(sanitizarEmail($email));

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            // Autenticação bem-sucedida
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_username'] = $usuario['username'];
            
            header("Location: feed_controller.php");
            exit;
        } else {
            $erro = "E-mail ou senha inválidos.";
        }
    }
}

include '../view/login.php';
?>