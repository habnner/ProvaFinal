<?php
session_start();
require_once '../model/usuario_model.php';
require_once '../view/utils/auth.php';

verificarLogin();

$usuario_id = $_SESSION['usuario_id'];
$termo_pesquisa = "";
$resultados = false; 

if (isset($_GET["acao"]) && isset($_GET["id"])) {
    $seguido_id = intval($_GET["id"]);
    
    if ($_GET["acao"] === "seguir") {
        if (!verificarSeguir($usuario_id, $seguido_id)) {
            seguirUsuario($usuario_id, $seguido_id);
        }
    } elseif ($_GET["acao"] === "deixar_de_seguir") {
        if (verificarSeguir($usuario_id, $seguido_id)) {
            deixarDeSeguirUsuario($usuario_id, $seguido_id);
        }
    }

    $redirect_url = "pesquisa_controller.php";
    if (isset($_GET['termo']) && !empty(trim($_GET['termo']))) {
        $redirect_url .= "?termo=" . urlencode($_GET['termo']);
    }
    header("Location: " . $redirect_url);
    exit;
}

if (isset($_GET['termo']) && !empty(trim($_GET['termo']))) {
    $termo_pesquisa = trim($_GET['termo']);
    $resultados = pesquisarUsuarios($termo_pesquisa, $usuario_id);
}

include '../view/pesquisa.php';
?>