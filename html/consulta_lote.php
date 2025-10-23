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
        
       
        $busca = isset($_POST['busca']) ? $_POST['busca'] : '';
        
        echo "Busca: " . htmlspecialchars($busca); 

        

        $query = mysqli_query($conexao, "SELECT cli_id, cli_nome, cli_telefone, cli_email 
                                          FROM clientes 
                                          WHERE cli_nome LIKE '%$busca%' 
                                          GROUP BY cli_id, cli_nome, cli_telefone, cli_email;") 
                or die ("Erro de SQL: " . mysqli_error($conexao));// <-- EXIBIR O ERRO REAL

        echo "<table>";
        echo "<tr><th>ID</th><th>Nome</th><th>Telefone</th><th>E-mail</th></tr>";

        while ($saida = mysqli_fetch_array($query)) {
            
            $codigo   = $saida[0]; 
            $nome     = $saida[1]; 
            $telefone = $saida[2]; 
            $email    = $saida[3]; 

            echo("<tr bgcolor=#EBEAD8>");
            echo("<td><A HREF=consulta_escolha_pedido_excluir.php?id=".$codigo.">".htmlspecialchars($codigo)."</A></td>");
            echo("<td><font align= center face=\"verdana, arial, helvetica\" size = 1>".htmlspecialchars($nome)."</font></td>");
            echo("<td><font align= center face= \"verdana, arial, helvetica\" size=1>".htmlspecialchars($telefone)."</font></td>");
            echo("<td><font align= center face= \"verdana, arial, helvetica\" size=1>".htmlspecialchars($email)."</font></td>");
            echo("</tr>"); 
        }

        echo "</table>";

        mysqli_close($conexao);

        ?>
        <form action="gerenciamento_clientes.php">
        <input type="submit" value="voltar">
    </form>
        </div><div class="visual"></div>

    </div>
</body>
</html>

        