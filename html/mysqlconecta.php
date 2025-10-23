<?php

$servidor = "127.0.0.1";
$usuario = "root";
$senha = "";
$bancoDados = "russo";

$conexao = mysqli_connect($servidor, $usuario, $senha, $bancoDados) or die ("Problemas para conectar no banco, verifique os dados!");
?>