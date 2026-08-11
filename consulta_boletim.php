<?php

$servidor = "localhost";
$usuario = "root";
$senha = "usbw";
$banco = "boletim";

$conexao = mysqli_connect($servidor, $usuario, $senha, $banco);

if (!$conexao) {
    $sql = "SELECT * FROM alunos";
    $resultado = mysqli_query($conexao, $sql);
}

?>
