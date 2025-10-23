<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>estoque produtos | Supermercado do Russo</title>
    <link rel="stylesheet" type="text/css" href="../css/indexstyle.css">
</head>
<body>
    <div class="container">

        <div class="listra"></div>
        <div class="main">
            <img id="mainlogo" src="../imagens/logo.png">
            <h1>Resultado da Busca de Produtos</h1>

        <?php
        include "mysqlconecta.php";


        $query = mysqli_query($conexao, "
            SELECT est_id_produto, est_nome_produto, est_quantidade
            FROM estoque
            ORDER BY est_id_produto") or die('Erro de SQL: ' . mysqli_error($conexao));

        // Tabela de resultados
        echo "<table>";
        echo "<tr>
                <th>ID</th>
                <th>Nome</th>
                <th>quantidade</th>

              </tr>";

        while ($saida = mysqli_fetch_array($query)) {
            $codigo      = $saida['est_id_produto'];
            $nome        = $saida['est_nome_produto'];
            $quantidade   = $saida['est_quantidade'];


            echo("<tr bgcolor=#EBEAD8>");
            
            echo("<td><a href='consulta_escolha_produto_excluir.php?id=".$codigo."'>".htmlspecialchars($codigo)."</a></td>");
            echo("<td><font face='verdana, arial, helvetica' size='1'>".htmlspecialchars($nome)."</font></td>");
            echo("<td><font face='verdana, arial, helvetica' size='1'>".htmlspecialchars($quantidade)."</font></td>");
            echo("<td>
                    <a href='alterar_quantidade.php?id=".$codigo."'>modificar quantidade estoque</a> |
                  </td>");
            
            echo("</tr>");
        }

        echo "</table>";

        mysqli_close($conexao);
        ?>
        <form action="gerenciamento_produtos.php">
                <input type="submit" value="Voltar ao Gerenciamento">
            </form>
        </div>
        <div class="visual"></div>
    </div>
</body>
</html>
