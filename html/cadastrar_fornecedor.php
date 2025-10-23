<?php
include "mysqlconecta.php";

$nome = $_POST['nome'];
$cnpj = $_POST['cnpj'];
$email = $_POST['email'];
$tel = $_POST['telefone'];


$query = mysqli_query($conexao, "INSERT INTO fornecedores (for_nome, for_cnpj, for_telefone, for_email) 
                                 VALUES ('$nome', '$cnpj', '$tel', '$email');");

if (!$query) {
    die("Erro ao cadastrar fornecedor: " . mysqli_error($conexao));
}

mysqli_close($conexao);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cadastro Realizado | Supermercado Russo</title>
    <link rel="stylesheet" type="text/css" href="../css/indexstyle.css">
</head>
<body>
    <div class="container">

        <div class="listra"></div><div class="main">
            <img id="mainlogo" src="../imagens/logo.png">
            <h1>Fornecedor cadastrado com sucesso!</h1>
            
            <a href="gerenciamento_fornecedores.php">
                <button>Voltar ao Gerenciamento de Fornecedores</button>
            </a>
        </div><div class="visual"></div>

    </div>
</body>
</html>