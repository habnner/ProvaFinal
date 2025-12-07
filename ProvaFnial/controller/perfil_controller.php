<?php
session_start();
require_once '../model/usuario_model.php';
require_once '../view/utils/auth.php';
require_once '../view/utils/validacoes.php';

verificarLogin();

$usuario_id = $_SESSION['usuario_id'];
$erro = "";
$sucesso = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["atualizar_info"])) {
    $nome = trim($_POST['nome'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $data_nascimento = $_POST['data_nascimento'] ?? '';
    $genero = $_POST['genero'] ?? '';

    if (empty($nome) || empty($username) || empty($email) || empty($data_nascimento) || empty($genero)) {
        $erro = "Todos os campos de informação são obrigatórios.";
    } else {
        $usuario_atual = buscarUsuarioPorId($usuario_id);
        
        $existe_email = buscarUsuarioPorEmail(sanitizarEmail($email));
        if ($existe_email && $existe_email['id'] != $usuario_id) {
            $erro = "Este email já está sendo usado por outro usuário.";
        }
        
        if ($username !== $usuario_atual['username'] && buscarUsuarioPorUsername($username)) {
            $erro = "Este nome de usuário (@) já está em uso.";
        }

        if (empty($erro)) {
            if (atualizarPerfil($usuario_id, $nome, $username, sanitizarEmail($email), $data_nascimento, $genero)) {
                $sucesso = "Informações atualizadas com sucesso!";
                $_SESSION['usuario_nome'] = $nome;
                $_SESSION['usuario_username'] = $username;
            } else {
                $erro = "Erro ao atualizar informações. Tente novamente.";
            }
        }
    }
}

// Upload da foto no banco em formato binariooo
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["atualizar_foto"])) {
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $foto_temp = $_FILES['foto']['tmp_name'];
        $foto_mime = mime_content_type($foto_temp);

        if (in_array($foto_mime, ['image/jpeg', 'image/png', 'image/gif']) && $_FILES['foto']['size'] <= 5000000) { // 5MB limit
            $foto_blob = file_get_contents($foto_temp);
            
            if (atualizarFotoPerfil($usuario_id, $foto_blob)) {
                $sucesso = "Foto de perfil atualizada com sucesso!";
            } else {
                $erro = "Erro ao salvar a foto no banco de dados.";
            }
        } else {
            $erro = "Arquivo inválido ou muito grande (máx: 5MB). Use JPEG, PNG ou GIF.";
        }
    } else if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
        $erro = "Erro no upload da foto. Código: " . $_FILES['foto']['error'];
    }
}

$perfil = buscarUsuarioPorId($usuario_id);

include '../view/perfil.php';
?>