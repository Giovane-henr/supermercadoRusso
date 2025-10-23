<?php
include "mysqlconecta.php";

$nome = $_POST['nome'];
$cpf = $_POST['cpf'];
$email = $_POST['email'];
$tel = $_POST['telefone'];


$query = mysqli_query($conexao, "insert into clientes (cli_nome, cli_cpf, cli_telefone, cli_email) values ('$nome', '$cpf', '$tel', '$email');");
mysqli_close($conexao);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bem vindo ao supermercado do Russo</title>
    <link rel="stylesheet" type="text/css" href="../css/indexstyle.css">
</head>
<body>
    <div class="container">

        <div class="listra"></div><div class="main">
            <img id="mainlogo" src="../imagens/logo.png">
            <h1>cliente cadastrado com sucesso!<h1>
            <a href="gerenciamento_clientes.php">
        <button>voltar</button>
        </a>
        </div><div class="visual"></div>

    </div>
</body>
</html>


