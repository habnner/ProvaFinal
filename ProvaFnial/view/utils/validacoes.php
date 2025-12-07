<?php

function sanitizarEmail($email) {
    return filter_var($email, FILTER_SANITIZE_EMAIL);
}


function validarSenha($senha) {
    if (strlen($senha) < 6) return false;
    if (!preg_match('/[A-Z]/', $senha)) return false; // Pelo menos 1 letra maiúscula
    if (!preg_match('/[0-9]/', $senha)) return false; // Pelo menos 1 número
    return true;
}

function validarDataNascimento($data) {

    if (preg_match("/^\d{4}-\d{2}-\d{2}$/", $data)) {
        list($ano, $mes, $dia) = explode('-', $data);
        return checkdate($mes, $dia, $ano);
    }
    return false;
}
?>