<?php
// CAMADA MODEL - Responsável pela conexão com o banco
$servidor = "sql103.infinityfree.com"; 
$usuario = "if0_40620184";    
$senha = "0OLO1CrbJ0k";           
$banco_dados = "if0_40620184_prova"; 

// Criação da conexão
$conexao = mysqli_connect($servidor, $usuario, $senha, $banco_dados);

// Verifica se deu erro
if (mysqli_connect_errno()) {
    die("Falha na conexão: " . mysqli_connect_error());
}

// deu erro e pelo visto isso deve ajudar 
mysqli_set_charset($conexao, "utf8mb4");
?>