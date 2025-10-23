<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Fornecedores | Supermercado Russo</title>
    <link rel="stylesheet" type="text/css" href="../css/indexstyle.css">
</head>
<body>
    <div class="container">

        <div class="listra"></div><div class="main">
            <img id="mainlogo" src="../imagens/logo.png">
            
            <h1>Consultar Fornecedores</h1>

            <form method="POST" action="consulta_fornecedor_lote.php">
                <label>Qual fornecedor deseja buscar?</label>
                <p>Nome/Razão Social: <input type="text" name="busca"><br></p>
                <input type="submit" value="Consultar">
            </form>

            <form action="gerenciamento_fornecedores.php">
                <input type="submit" value="Voltar ao Gerenciamento">
            </form>
        </div><div class="visual"></div>

    </div>
</body>
</html>