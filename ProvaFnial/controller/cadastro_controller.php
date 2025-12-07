<?php
session_start();
require_once '../model/usuario_model.php';
require_once '../view/utils/validacoes.php'; 

if (isset($_SESSION['usuario_id'])) {
    header("Location: feed_controller.php");
    exit;
}

$erro = "";
$campos = [
    'nome' => '', 
    'username' => '', 
    'email' => '', 
    'senha' => '', 
    'confirmar' => '', 
    'data_nascimento' => '', 
    'genero' => ''
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $campos['nome'] = trim($_POST['nome'] ?? '');
    $campos['username'] = trim($_POST['username'] ?? '');
    $campos['email'] = trim($_POST['email'] ?? '');
    $campos['senha'] = $_POST['senha'] ?? '';
    $campos['confirmar'] = $_POST['confirmar'] ?? '';
    $campos['data_nascimento'] = $_POST['data_nascimento'] ?? '';
    $campos['genero'] = $_POST['genero'] ?? '';

    // Validação de Campos Vazios
    if (in_array('', $campos) || empty($campos['data_nascimento'])) {
        $erro = "Preencha todos os campos obrigatórios!";
    } 
    // Validação de Senhas
    else if ($campos['senha'] !== $campos['confirmar']) {
        $erro = "As senhas não coincidem!";
    } 
    // Validação de Email
    else if (!filter_var($campos['email'], FILTER_VALIDATE_EMAIL)) {
        $erro = "Email inválido.";
    } else if (buscarUsuarioPorEmail(sanitizarEmail($campos['email']))) {
        $erro = "Este email já está cadastrado.";
    } 
    // Validação de Username
    else if (buscarUsuarioPorUsername($campos['username'])) {
        $erro = "Este nome de usuário (@) já está em uso.";
    }
    // Validação de Senha (força)
    else if (!validarSenha($campos['senha'])) {
        $erro = "A senha deve ter no mínimo 6 caracteres, pelo menos 1 letra maiúscula e 1 número.";
    }
    // Validação de Gênero
    else if (!in_array($campos['genero'], ['feminino', 'masculino', 'outro'])) {
        $erro = "Gênero inválido.";
    }
    // Validação de Data de Nascimento (simples)
    else if (!validarDataNascimento($campos['data_nascimento'])) {
        $erro = "Data de nascimento inválida.";
    }
    
    // Sucesso no Cadastro
    if (empty($erro)) {
        $email_sanitizado = sanitizarEmail($campos['email']);
        $senha_hash = password_hash($campos['senha'], PASSWORD_DEFAULT);
        
        if (inserirUsuario($campos['nome'], $campos['username'], $email_sanitizado, $senha_hash, $campos['data_nascimento'], $campos['genero'])) {
            header("Location: login_controller.php?sucesso=cadastro");
            exit;
        } else {
            $erro = "Erro ao cadastrar usuário. Tente novamente.";
        }
    }
}

// Mantém os valores preenchidos nos campos
foreach ($campos as $key => $value) {
    if (isset($campos[$key])) $campos[$key] = htmlspecialchars($value);
}

include '../view/cadastro.php';
?>