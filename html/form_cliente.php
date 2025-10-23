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
            <h1>Cadastro de Cliente</h1>

            <form method="POST" action="cadastrar_cliente.php">
                <label for="nome">Nome:</label><br>
                <input type="text" id="nome" name="nome" required><br>

                <label for="cpf">CPF:</label><br>
                <input type="text" id="cpf" name="cpf" pattern="\d{3}\.\d{3}\.\d{3}-\d{2}" title="Formato: 000.000.000-00" required><br>

                <label for="telefone">Telefone:</label><br>
                <input type="tel" id="telefone" name="telefone" pattern="\(\d{2}\) \d{4,5}-\d{4}" title="Formato: (00) 00000-0000" required><br>

                <label for="email">E-mail:</label><br>
                <input type="email" id="email" name="email" required><br>
                
                <input type="submit" value="Cadastrar Cliente">
            </form>
        </div><div class="visual"></div>

    </div>
</body>
</html>
