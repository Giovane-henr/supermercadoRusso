<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Produtos | Supermercado do Russo</title>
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

        // Captura o termo de busca
        $busca = isset($_POST['busca']) ? $_POST['busca'] : '';
        
        echo "Busca por Nome do Produto: " . htmlspecialchars($busca); 

        // Consulta os produtos
        $query = mysqli_query($conexao, "
            SELECT pro_id, pro_nome, pro_descrição, pro_valor_compra, pro_valor_venda, pro_id_fornecedor
            FROM produtos
            WHERE pro_nome LIKE '%$busca%'
            GROUP BY pro_id, pro_nome, pro_descrição, pro_valor_compra, pro_valor_venda, pro_id_fornecedor
        ") or die('Erro de SQL: ' . mysqli_error($conexao));

        // Tabela de resultados
        echo "<table>";
        echo "<tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Valor de Compra</th>
                <th>Valor de Venda</th>
                <th>ID Fornecedor</th>
                <th>Ações</th>
              </tr>";

        while ($saida = mysqli_fetch_array($query)) {
            $codigo      = $saida['pro_id'];
            $nome        = $saida['pro_nome'];
            $descricao   = $saida['pro_descrição'];
            $valorCompra = $saida['pro_valor_compra'];
            $valorVenda  = $saida['pro_valor_venda'];
            $idFornecedor= $saida['pro_id_fornecedor'];

            echo("<tr bgcolor=#EBEAD8>");
            
            echo("<td><a href='consulta_escolha_produto_excluir.php?id=".$codigo."'>".htmlspecialchars($codigo)."</a></td>");
            echo("<td><font face='verdana, arial, helvetica' size='1'>".htmlspecialchars($nome)."</font></td>");
            echo("<td><font face='verdana, arial, helvetica' size='1'>".htmlspecialchars($descricao)."</font></td>");
            echo("<td><font face='verdana, arial, helvetica' size='1'>R$ ".number_format($valorCompra, 2, ',', '.')."</font></td>");
            echo("<td><font face='verdana, arial, helvetica' size='1'>R$ ".number_format($valorVenda, 2, ',', '.')."</font></td>");
            echo("<td><font face='verdana, arial, helvetica' size='1'>".htmlspecialchars($idFornecedor)."</font></td>");
            echo("<td>
                    <a href='consulta_escolha_produto_excluir.php?id=".$codigo."'>Excluir</a> |
                    <a href='editar_produto.php?id=".$codigo."'>Editar</a>
                  </td>");
            
            echo("</tr>");
        }

        echo "</table>";

        mysqli_close($conexao);
        ?>
        </div>
        <div class="visual"></div>
    </div>
</body>
</html>
