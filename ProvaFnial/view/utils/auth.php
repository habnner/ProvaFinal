<?php
// Função para verificar se o usuário está logado
function verificarLogin() {
    if (!isset($_SESSION['usuario_id'])) {
        header("Location: login_controller.php");
        exit;
    }
}

if (basename($_SERVER['PHP_SELF']) == 'auth.php') {
    require_once '../../model/usuario_model.php';
    
    $usuario_id = intval($_GET['id'] ?? 0);
    $foto_blob = getFotoPerfil($usuario_id);

    if ($foto_blob) {
        header("Content-type: image/jpeg"); 
        echo $foto_blob;
    } else {
        header("Content-type: image/svg+xml");
        echo '<svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="#2b3f50ff" viewBox="0 0 16 16"><path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/><path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/></svg>';
    }
    exit;
}
?>