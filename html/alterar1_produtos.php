<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Atualização de Produto | Supermercado do Russo</title>
    <link rel="stylesheet" type="text/css" href="../css/indexstyle.css">
</head>
<body>
    <div class="container">

        <div class="listra"></div>
        <div class="main">
            <img id="mainlogo" src="../imagens/logo.png">

            <?php
            include "mysqlconecta.php";

            // RECEBIMENTO DOS DADOS
            $cod        = $_POST['codigo'];
            $nome       = $_POST['nome'];
            $descri     = $_POST['descri'];
            $preco      = $_POST['compra'];
            $venda      = $_POST['venda'];
            $forn_id    = $_POST['forn'];

            // QUERY DE ATUALIZAÇÃO NA TABELA produtos
            $query = mysqli_query($conexao, "
                UPDATE produtos SET
                    pro_nome = \"$nome\",
                    pro_descrição = \"$descri\",
                    pro_valor_compra = \"$preco\",
                    pro_valor_venda = \"$venda\",
                    pro_id_fornecedor = \"$forn_id\"
                WHERE pro_id = '$cod'
            ") or die('Erro ao alterar produto: ' . mysqli_error($conexao));

            // ATUALIZAR TAMBÉM O NOME NA TABELA estoque
            $updateEstoque = mysqli_query($conexao, "
                UPDATE estoque SET
                    est_nome_produto = \"$nome\"
                WHERE est_id_produto = '$cod'
            ") or die('Erro ao atualizar nome no estoque: ' . mysqli_error($conexao));

            // FECHA CONEXÃO
            mysqli_close($conexao);
            ?>

            <h1>Registro de Produto alterado com sucesso!</h1>
            
            <a href="gerenciamento_produtos.php"><button>Voltar ao Gerenciamento</button></a>

        </div>
        <div class="visual"></div>

    </div>
</body>
</html>
