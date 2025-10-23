<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Alterar Produto | Supermercado Russo</title>
    <link rel="stylesheet" type="text/css" href="../css/indexstyle.css">
</head>
<body>
    <div class="container">
        <div class="listra"></div>
        <div class="main">
            <h1>Alterar Cadastro de Produto</h1>
            <?php
            include "mysqlconecta.php";

            $id = $_GET["id"];

            // Buscar dados do produto selecionado
            $query = mysqli_query($conexao, "
                SELECT pro_id, pro_nome, pro_descrição, pro_valor_compra, pro_valor_venda, pro_id_fornecedor
                FROM produtos
                WHERE pro_id = '$id'
            ") or die("erro1000: Erro na consulta ao produto: " . mysqli_error($conexao));

            while ($saida = mysqli_fetch_array($query)) {
                $cod          = htmlspecialchars($saida['pro_id']);
                $nome         = htmlspecialchars($saida['pro_nome']);
                $descricao    = htmlspecialchars($saida['pro_descrição']);
                $valorCompra  = htmlspecialchars($saida['pro_valor_compra']);
                $valorVenda   = htmlspecialchars($saida['pro_valor_venda']);
                $idFornecedor = htmlspecialchars($saida['pro_id_fornecedor']);

                echo '<form method="POST" action="alterar1_produtos.php">';
    
                echo '<h2>Código: '.$cod.'</h2>';
                echo '<input type="hidden" name="codigo" value="'.$cod.'">';
    
                echo '<label for="nome">Nome do Produto:</label><br>';
                echo '<input type="text" id="nome" name="nome" value="'.$nome.'" required><br><br>';

                echo '<label for="descri">Descrição:</label><br>';
                echo '<textarea id="descri" name="descri" rows="3" cols="40" required>'.$descricao.'</textarea><br><br>';

                echo '<label for="compra">Valor de Compra (R$):</label><br>';
                echo '<input type="number" step="0.01" id="compra" name="compra" value="'.$valorCompra.'" required><br><br>';

                echo '<label for="venda">Valor de Venda (R$):</label><br>';
                echo '<input type="number" step="0.01" id="venda" name="venda" value="'.$valorVenda.'" required><br><br>';

                echo '<label for="forn">ID do Fornecedor:</label><br>';
                echo '<input type="number" id="forn" name="forn" value="'.$idFornecedor.'" required><br><br>';

                echo '<input type="submit" value="Salvar Alterações">';
                echo '</form>';
            }
            
            mysqli_close($conexao);
            ?>
        </div>
        <div class="visual"></div>
    </div>
</body>
</html>
