<?php
// CAMADA MODEL - manipulação dos dados das tabelas posts e curtidas
require_once 'conexao.php';

function inserirPost($usuario_id, $conteudo) {
    global $conexao;
    $usuario_id = intval($usuario_id);
    $conteudo = mysqli_real_escape_string($conexao, $conteudo);

    $sql = "INSERT INTO posts (usuario_id, conteudo) VALUES ($usuario_id, '$conteudo')";
    return mysqli_query($conexao, $sql);
}

function listarPostsDoFeed($usuario_logado_id) {
    global $conexao;
    $usuario_logado_id = intval($usuario_logado_id);
    
    // Consulta os posts do próprio usuário E dos usuários que ele segue.
    $sql = "SELECT 
                p.id AS post_id,
                p.conteudo,
                p.curtidas,
                DATE_FORMAT(p.data_criacao, '%d/%m/%Y %H:%i') AS data_formatada,
                u.id AS usuario_id,
                u.nome,
                u.username,
                u.foto
            FROM posts p
            INNER JOIN usuarios u ON p.usuario_id = u.id
            WHERE p.usuario_id IN (
                SELECT seguido_id
                FROM seguidores
                WHERE seguidor_id = $usuario_logado_id
                UNION
                SELECT $usuario_logado_id -- inclui o próprio usuário
            )
            ORDER BY p.data_criacao DESC";

    return mysqli_query($conexao, $sql);
}

function incrementarCurtida($post_id) {
    global $conexao;
    $post_id = intval($post_id);
    $sql = "UPDATE posts SET curtidas = curtidas + 1 WHERE id = $post_id";
    return mysqli_query($conexao, $sql);
}

function decrementarCurtida($post_id) {
    global $conexao;
    $post_id = intval($post_id);
    // Garante que o número de curtidas não fique negativo
    $sql = "UPDATE posts SET curtidas = GREATEST(curtidas - 1, 0) WHERE id = $post_id";
    return mysqli_query($conexao, $sql);
}
?>