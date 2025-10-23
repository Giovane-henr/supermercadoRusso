<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Alterar Fornecedor | Supermercado Russo</title> <link rel="stylesheet" type="text/css" href="../css/indexstyle.css">
</head>
<body>
    <div class="container">
        <div class="listra"></div>
        <div class="main">
            <h1>Alterar Cadastro de Fornecedor</h1> <?php
            include "mysqlconecta.php";

            $id = $_GET["id"];

            // 1. QUERY ATUALIZADA: Tabela 'fornecedores' e prefixos 'for_...'
            $query = mysqli_query($conexao, "SELECT for_id, for_nome, for_cnpj, for_email, for_telefone 
                                             FROM fornecedores 
                                             WHERE for_id = '$id'") or die ("erro1000: Erro na consulta ao fornecedor: " . mysqli_error($conexao));

            while ($saida = mysqli_fetch_array($query)) {
                // 2. MAPEAMENTO ATUALIZADO: CNPJ no índice 2
                $cod = htmlspecialchars($saida[0]);    // for_id
                $nome = htmlspecialchars($saida[1]);   // for_nome
                $cnpj = htmlspecialchars($saida[2]);   // for_cnpj (NOVO)
                $email = htmlspecialchars($saida[3]);  // for_email
                $telefone = htmlspecialchars($saida[4]);// for_telefone

                echo '<form method="POST" action="alterar1_fornecedores.php">';
    
                echo '<h2>Código: '.$cod.'</h2>';
                
                echo '<input type="hidden" name="codigo" value="'.$cod.'">';
    
                echo '<label for="nome">Nome/Razão Social:</label><br>';
                echo '<input type="text" id="nome" name="nome" value="'.$nome.'" required><br><br>';
    
                echo '<label for="cnpj">CNPJ:</label><br>';
                echo '<input type="text" id="cnpj" name="cnpj" value="'.$cnpj.'" required><br><br>';
    
                echo '<label for="telefone">Telefone:</label><br>';
                echo '<input type="text" id="telefone" name="telefone" value="'.$telefone.'"><br><br>';
    
                echo '<label for="email">Email:</label><br>';
                echo '<input type="text" id="email" name="email" value="'.$email.'"><br><br>';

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