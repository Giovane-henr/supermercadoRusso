<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Atualização de Fornecedor | Supermercado do Russo</title>
    <link rel="stylesheet" type="text/css" href="../css/indexstyle.css">
</head>
<body>
    <div class="container">

        <div class="listra"></div><div class="main">
            <img id="mainlogo" src="../imagens/logo.png">

            <?php
            include "mysqlconecta.php";

            // 1. RECEBIMENTO DOS DADOS: CPF mudou para CNPJ
            $cod = $_POST['codigo'];
            $nome = $_POST['nome'];
            $cnpj = $_POST['cnpj']; // Alterado de $cpf para $cnpj
            $email = $_POST['email'];
            $telefone = $_POST['telefone'];

            // 2. QUERY ATUALIZADA: Tabela 'fornecedores' e prefixos 'for_...'
            $query = mysqli_query($conexao, "UPDATE fornecedores SET 
                for_nome = \"$nome\", 
                for_cnpj = \"$cnpj\", 
                for_email = \"$email\", 
                for_telefone = \"$telefone\" 
                WHERE for_id = '$cod'") or die("Erro ao alterar fornecedor: " . mysqli_error($conexao)); 
            
            // Fecha a conexão (após a query)
            mysqli_close($conexao);
            ?>
            
            <h1>Registro de Fornecedor alterado com sucesso!</h1>
            
            <a href="gerenciamento_fornecedores.php"><button>Voltar ao Gerenciamento</button></a>

        </div><div class="visual"></div>

    </div>
</body>
</html>