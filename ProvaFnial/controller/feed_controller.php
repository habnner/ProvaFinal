<?php
session_start();
require_once '../model/post_model.php';
require_once '../view/utils/auth.php'; 
require_once '../model/usuario_model.php'; 

verificarLogin();

$usuario_id = $_SESSION['usuario_id'];
$erro_post = "";

// Lógica de Postagem
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["conteudo"])) {
    $texto = trim($_POST["conteudo"]);
    if (empty($texto)) {
        $erro_post = "O conteúdo do post não pode estar vazio.";
    } else {
        inserirPost($usuario_id, $texto);
        header("Location: feed_controller.php"); // Evita reenvio do formulário
        exit;
    }
}

// Lógica de Curtir/Descurtir
if (isset($_GET["acao"]) && $_GET["acao"] === "curtir" && isset($_GET["post_id"])) {
    $post_id = intval($_GET["post_id"]);
    
    // Apenas incrementamos a curtida para o modelo de "aluno"
    incrementarCurtida($post_id); 
    
    header("Location: feed_controller.php");
    exit;
}

// Carrega os posts para a View
$posts_resultado = listarPostsDoFeed($usuario_id);

include '../view/feed.php';
?>