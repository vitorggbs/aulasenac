<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servidor = "localhost";
$usuario = "root";
$senha = "usbw";
$banco = "senac";

$conexao = mysqli_connect($servidor, $usuario, $senha, $banco);
if (!$conexao) {
    die("Erro na conexão: " . mysqli_connect_error());
}

$nome = $_POST['nome'];
$matricula = $_POST['matricula'];
$nota1 = $_POST['nota1'];
$nota2 = $_POST['nota2'];
$nota3 = $_POST['nota3'];
$nota4 = $_POST['nota4'];
$mediafinal = ($nota1 + $nota2 + $nota3 + $nota4) / 4;


$sql = "INSERT INTO alunos
(nome, matricula, nota1, nota2, nota3, nota4, mediafinal)
VALUES 
('$nome', '$matricula', '$nota1', '$nota2', '$nota3', '$nota4', '$mediafinal')";

if (mysqli_query($conexao, $sql)) {
    echo "Cadastro realizado com sucesso! " . $nome . "<br>";
} else {
    echo "Erro ao inserir: " . mysqli_error($conexao);
}


if ($mediafinal >= 6) {
    echo "Aprovado<br>";
} else {
    echo "Não foi aprovado<br>";
}

echo "Seja bem-vindo(a)! " . $nome . "!<br>";
echo "Sua matrícula é " . $matricula . "!<br>";
echo "Sua média é: " . $mediafinal . "."; 
?>