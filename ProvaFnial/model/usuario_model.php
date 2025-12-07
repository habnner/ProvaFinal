<?php
// CAMADA MODEL - manipulação dos dados da tabela usuarios
require_once 'conexao.php';

// --- Funções de Autenticação e Cadastro ---

function buscarUsuarioPorEmail($email) {
    global $conexao;
    $email_seguro = mysqli_real_escape_string($conexao, $email);
    $sql = "SELECT id, nome, username, email, senha, foto FROM usuarios WHERE email = '$email_seguro'";
    $resultado = mysqli_query($conexao, $sql);
    return mysqli_fetch_assoc($resultado);
}

function buscarUsuarioPorUsername($username) {
    global $conexao;
    $username_seguro = mysqli_real_escape_string($conexao, $username);
    $sql = "SELECT id FROM usuarios WHERE username = '$username_seguro'";
    $resultado = mysqli_query($conexao, $sql);
    return mysqli_num_rows($resultado) > 0;
}

function inserirUsuario($nome, $username, $email, $senha_hash, $data_nascimento, $genero) {
    global $conexao;
    $nome = mysqli_real_escape_string($conexao, $nome);
    $username = mysqli_real_escape_string($conexao, $username);
    $email = mysqli_real_escape_string($conexao, $email);
    $data_nascimento = mysqli_real_escape_string($conexao, $data_nascimento);
    $genero = mysqli_real_escape_string($conexao, $genero);

    $sql = "INSERT INTO usuarios (nome, username, email, senha, data_nascimento, genero)
            VALUES ('$nome', '$username', '$email', '$senha_hash', '$data_nascimento', '$genero')";
    return mysqli_query($conexao, $sql);
}

// --- Funções de Perfil ---

function buscarUsuarioPorId($id) {
    global $conexao;
    $id = intval($id);
    $sql = "SELECT id, nome, username, email, data_nascimento, genero, data_cadastro, foto FROM usuarios WHERE id = $id";
    $resultado = mysqli_query($conexao, $sql);
    return mysqli_fetch_assoc($resultado);
}

function atualizarPerfil($id, $nome, $username, $email, $data_nascimento, $genero) {
    global $conexao;
    $id = intval($id);
    $nome = mysqli_real_escape_string($conexao, $nome);
    $username = mysqli_real_escape_string($conexao, $username);
    $email = mysqli_real_escape_string($conexao, $email);
    $data_nascimento = mysqli_real_escape_string($conexao, $data_nascimento);
    $genero = mysqli_real_escape_string($conexao, $genero);

    $sql = "UPDATE usuarios SET nome='$nome', username='$username', email='$email', data_nascimento='$data_nascimento', genero='$genero' WHERE id=$id";
    return mysqli_query($conexao, $sql);
}

function atualizarFotoPerfil($id, $foto_blob) {
    global $conexao;
    $id = intval($id);
    // Para BLOB, é crucial usar mysqli_real_escape_string em todo o conteúdo
    $foto_blob_escaped = mysqli_real_escape_string($conexao, $foto_blob);

    $sql = "UPDATE usuarios SET foto='$foto_blob_escaped' WHERE id=$id";
    return mysqli_query($conexao, $sql);
}

// Retorna o BLOB da foto (usado no utils/auth.php para exibir)
function getFotoPerfil($usuario_id) {
    global $conexao;
    $usuario_id = intval($usuario_id);
    $sql = "SELECT foto FROM usuarios WHERE id = $usuario_id";
    $resultado = mysqli_query($conexao, $sql);
    $linha = mysqli_fetch_assoc($resultado);
    return $linha['foto'] ?? null;
}

// --- Funções de Pesquisa e Seguir ---

function pesquisarUsuarios($termo, $usuario_logado_id) {
    global $conexao;
    $termo_seguro = mysqli_real_escape_string($conexao, $termo);
    $usuario_logado_id = intval($usuario_logado_id);

    // Consulta por nome ou username, excluindo o próprio usuário
    $sql = "SELECT id, nome, username, foto
            FROM usuarios
            WHERE (nome LIKE '%$termo_seguro%' OR username LIKE '%$termo_seguro%')
            AND id != $usuario_logado_id 
            ORDER BY nome";
    return mysqli_query($conexao, $sql);
}

function verificarSeguir($seguidor_id, $seguido_id) {
    global $conexao;
    $seguidor_id = intval($seguidor_id);
    $seguido_id = intval($seguido_id);
    $sql = "SELECT id FROM seguidores WHERE seguidor_id = $seguidor_id AND seguido_id = $seguido_id";
    $resultado = mysqli_query($conexao, $sql);
    return mysqli_num_rows($resultado) > 0;
}

function seguirUsuario($seguidor_id, $seguido_id) {
    global $conexao;
    $seguidor_id = intval($seguidor_id);
    $seguido_id = intval($seguido_id);
    $sql = "INSERT INTO seguidores (seguidor_id, seguido_id) VALUES ($seguidor_id, $seguido_id)";
    return mysqli_query($conexao, $sql);
}

function deixarDeSeguirUsuario($seguidor_id, $seguido_id) {
    global $conexao;
    $seguidor_id = intval($seguidor_id);
    $seguido_id = intval($seguido_id);
    $sql = "DELETE FROM seguidores WHERE seguidor_id = $seguidor_id AND seguido_id = $seguido_id";
    return mysqli_query($conexao, $sql);
}
?>