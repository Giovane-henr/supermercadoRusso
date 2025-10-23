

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
               <h1>Registro alterado!</h1>

        <a href="consulta.php"><button>voltar</button></a>
        
    </body>
</html>

<?php
    include "mysqlconecta.php";

        $cod = $_POST['codigo'];
        $nome = $_POST['nome'];
        $cpf = $_POST['cpf'];
        $email = $_POST['email'];
        $telefone = $_POST['telefone'];

       $query = mysqli_query($conexao, "update clientes set cli_nome = \"$nome\", 
       cli_cpf = \"$cpf\", 
       cli_email = \"$email\", 
       cli_telefone = \"$telefone\" 
       WHERE cli_id = '$cod'") or die("erro1000");        
?>


        </div><div class="visual"></div>

    </div>
</body>
</html>

