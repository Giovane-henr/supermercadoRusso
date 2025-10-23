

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

            <?php

include "mysqlconecta.php";

    $id = $_GET['id'];

    $query = mysqli_query($conexao, "DELETE from clientes WHERE cli_id = '$id'") or die("erro 1000");

    echo("<tr> <tr bgcolor=#EBEAD8    ");
    echo("<td><h3><font size=1>deletado!!!"); echo("</font></h3></td>");
    echo("</tr>")


?>

<form action="gerenciamento_clientes.php">
    <input type="submit" value="voltar">
</form>

        </div><div class="visual"></div>

    </div>
</body>
</html>

