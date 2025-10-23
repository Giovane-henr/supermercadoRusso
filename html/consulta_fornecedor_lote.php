<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Fornecedores | Supermercado do Russo</title>
    <link rel="stylesheet" type="text/css" href="../css/indexstyle.css">
</head>
<body>
    <div class="container">

        <div class="listra"></div><div class="main">
            <img id="mainlogo" src="../imagens/logo.png">
            <h1>Resultado da Busca de Fornecedores</h1>
        <?php
        
        include "mysqlconecta.php";
        
        $busca = isset($_POST['busca']) ? $_POST['busca'] : '';
        
        echo "Busca por Nome/Razão Social: " . htmlspecialchars($busca); 

        $query = mysqli_query($conexao, "SELECT for_id, for_nome, for_cnpj, for_telefone, for_email 
                                          FROM fornecedores 
                                          WHERE for_nome LIKE '%$busca%' 
                                          GROUP BY for_id, for_nome, for_cnpj, for_telefone, for_email;") 
                or die ("Erro de SQL: " . mysqli_error($conexao));

        echo "<table>";
        echo "<tr><th>ID</th><th>Nome/Razão Social</th><th>CNPJ</th><th>Telefone</th><th>E-mail</th><th>Ações</th></tr>";

        while ($saida = mysqli_fetch_array($query)) {
            
            $codigo   = $saida[0]; // for_id
            $nome     = $saida[1]; // for_nome
            $cnpj     = $saida[2]; // for_cnpj (NOVO)
            $telefone = $saida[3]; // for_telefone
            $email    = $saida[4]; // for_email

            echo("<tr bgcolor=#EBEAD8>");
            
          
            echo("<td><A HREF=consulta_escolha_fornecedor_excluir.php?id=".$codigo.">".htmlspecialchars($codigo)."</A></td>");
            
            echo("<td><font face=\"verdana, arial, helvetica\" size = 1>".htmlspecialchars($nome)."</font></td>");
            
            echo("<td><font face=\"verdana, arial, helvetica\" size=1>".htmlspecialchars($cnpj)."</font></td>");
        
            echo("<td><font face=\"verdana, arial, helvetica\" size=1>".htmlspecialchars($telefone)."</font></td>");
            
            echo("<td><font face=\"verdana, arial, helvetica\" size=1>".htmlspecialchars($email)."</font></td>");

            echo("<td><A HREF=consulta_escolha_fornecedor_excluir.php?id=".$codigo.">Excluir</A> | <A HREF=editar_fornecedor.php?id=".$codigo.">Editar</A></td>");
            
            echo("</tr>"); 
        }

        echo "</table>";

        mysqli_close($conexao);

        ?>
        </div><div class="visual"></div>

    </div>
</body>
</html>