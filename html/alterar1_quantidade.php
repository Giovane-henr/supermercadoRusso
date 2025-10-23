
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
               <h1>Registro adicionado!</h1>

        <a href="estoque.php"><button>voltar</button></a>
        
    </body>
</html>

<?php
    session_start();
    include "mysqlconecta.php";

        $quant = $_POST['quanti'];
        $cod = $_SESSION['cod'];
//est_id_produto, est_nome_produto, est_quantidade
       $query = mysqli_query($conexao, "UPDATE estoque set est_quantidade = (est_quantidade+\"$quant\") WHERE est_id_produto = \"$cod\" ") or die("erro1000");     
       session_destroy();   
?>


        </div><div class="visual"></div>

    </div>
</body>
</html>

