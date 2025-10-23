<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Alterar Cliente | Supermercado Russo</title>
    <link rel="stylesheet" type="text/css" href="../css/indexstyle.css">
</head>
<body>
    <div class="container">
        <div class="listra"></div>
        <div class="main">
            <h1>Alterar Cadastro de Cliente</h1>

            <?php
            include "mysqlconecta.php";

            $id = $_GET["id"];

            $query = mysqli_query($conexao, "SELECT cli_id, cli_nome, cli_cpf, cli_email, cli_telefone 
                                             FROM clientes 
                                             WHERE cli_id = '$id'") or die ("erro1000: Erro na consulta ao cliente.");

            while ($saida = mysqli_fetch_array($query)) {
                $cod = htmlspecialchars($saida[0]);
                $nome = htmlspecialchars($saida[1]);
                $cpf = htmlspecialchars($saida[2]);
                $email = htmlspecialchars($saida[3]);
                $telefone = htmlspecialchars($saida[4]);

                echo '<form method="POST" action="alterar1_clientes.php">';
    
                echo '<h2>Código: '.$cod.'</h2>';
                echo '<input type="hidden" name="codigo" value="'.$cod.'">';
  
                echo '<label for="nome">Nome:</label><br>';
                echo '<input type="text" id="nome" name="nome" value="'.$nome.'" required><br><br>';
 
                echo '<label for="cpf">CPF:</label><br>';
                echo '<input type="text" id="cpf" name="cpf" value="'.$cpf.'" required><br><br>';
 
                echo '<label for="telefone">Telefone:</label><br>';
                echo '<input type="text" id="telefone" name="telefone" value="'.$telefone.'"><br><br>';
 
                echo '<label for="email">Email:</label><br>';
                echo '<input type="text" id="email" name="email" value="'.$email.'"><br><br>';

                echo '<input type="submit" value="Salvar Alterações">';

                echo '</form>';
            }
            
            mysqli_close($conexao);
            ?>
            <form action="gerenciamento_clientes.php">
        <input type="submit" value="voltar">
    </form>
        </div>
        <div class="visual"></div>
    </div>
</body>
</html>