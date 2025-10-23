<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exclusão de produto | Supermercado do Russo</title>
    <link rel="stylesheet" type="text/css" href="../css/indexstyle.css">
</head>
<body>
    <div class="container">

        <div class="listra"></div><div class="main">
            <img id="mainlogo" src="../imagens/logo.png">

            <?php
            include "mysqlconecta.php";

            $id = $_GET['id'];

            $query = mysqli_query($conexao, "DELETE FROM produtos WHERE pro_id = '$id'") 
                     or die("Erro ao deletar produto: " . mysqli_error($conexao));
            $query2 = mysqli_query($conexao, "DELETE FROM estoque WHERE est_id_produto = '$id'") 
                     or die("Erro ao deletar produto: " . mysqli_error($conexao));

            echo "<h1>produto deletado com sucesso!</h1>";
            
            mysqli_close($conexao);

            ?>

            <form action="gerenciamento_produtos.php">
                <input type="submit" value="Voltar ao Gerenciamento">
            </form>

        </div><div class="visual"></div>

    </div>
</body>
</html>