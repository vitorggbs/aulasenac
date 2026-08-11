<?php

$usuario = $_POST['usuario'];
$senha = $_POST['senha'];


if ($usuario == "vitorg" && $senha == "1234") {
    echo "Login aprovado!<br>";
} else {
    echo "Usuario ou senha incorretos!<br>";

}
?>