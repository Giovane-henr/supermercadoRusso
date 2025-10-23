<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exclusão de Fornecedor | Supermercado do Russo</title>
    <link rel="stylesheet" type="text/css" href="../css/indexstyle.css">
</head>
<body>
    <div class="container">

        <div class="listra"></div><div class="main">
            <img id="mainlogo" src="../imagens/logo.png">

            <?php
            include "mysqlconecta.php";

            $id = $_GET['id'];

            $query = mysqli_query($conexao, "DELETE FROM fornecedores WHERE for_id = '$id'") 
                     or die("Erro ao deletar fornecedor: " . mysqli_error($conexao));

            echo "<h1>Fornecedor deletado com sucesso!</h1>";
            
            mysqli_close($conexao);

            ?>

            <form action="gerenciamento_fornecedores.php">
                <input type="submit" value="Voltar ao Gerenciamento">
            </form>

        </div><div class="visual"></div>

    </div>
</body>
</html>