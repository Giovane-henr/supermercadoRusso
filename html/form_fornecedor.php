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
            <h1>Cadastro de Fornecedor</h1> <form method="POST" action="cadastrar_fornecedor.php"> 
                
                <label for="nome">Nome/Razão Social:</label><br>
                <input type="text" id="nome" name="nome" required><br>

                <label for="cnpj">CNPJ:</label><br> <input type="text" id="cnpj" name="cnpj" pattern="\d{2}\.\d{3}\.\d{3}\/\d{4}-\d{2}" title="Formato: 00.000.000/0000-00" required><br>

                <label for="telefone">Telefone:</label><br>
                <input type="tel" id="telefone" name="telefone" pattern="\(\d{2}\) \d{4,5}-\d{4}" title="Formato: (00) 00000-0000" required><br>

                <label for="email">E-mail:</label><br>
                <input type="email" id="email" name="email" required><br>
                
                <input type="submit" value="Cadastrar Fornecedor">
            </form>
        </div><div class="visual"></div>

    </div>
</body>
</html>