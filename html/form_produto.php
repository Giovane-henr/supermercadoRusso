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
            <h1>Cadastro de produto</h1>

            <form method="POST" action="cadastrar_produto.php">
                <label for="nome">Nome:</label><br>
                <input type="text" id="nome" name="nome" required><br>

                <label for="descri">descrição:</label><br>
                <textarea type="text" id="descri" name="descri"></textarea><br>

                <label for="compra">valor compra:</label><br>
                <input type="number" id="compra" name="compra"><br>

                <label for="venda">valor venda:</label><br>
                <input type="number" id="venda" name="venda" required><br>

                <label for="forn">fornecedor:</label><br>
                <select name="forn" id="0">
                    <?php
                    include "mysqlconecta.php";
                    $query = mysqli_query($conexao, "SELECT for_id, for_nome FROM fornecedores ORDER BY for_nome ASC");

                    while ($dados = mysqli_fetch_array($query)) {
                        $for_id = $dados[0];
                        $for_nome = $dados[1];

                        echo '<option value="'.$for_id.'">'.$for_nome.'</option>';
                    }
                    ?>
                </select>

                <input type="submit" value="Cadastrar Cliente">
            </form>
        </div><div class="visual"></div>

    </div>
</body>
</html>
