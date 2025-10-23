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
            <img id="mainlogo" src="../imagens/logo.png">
            <h1>Área do operador</h1>

            <form method="POST" action="pagina_vendedor.php">
                <label>Nome:</label><br>
                <input type="text" name="nome" required><br>

                <label>Senha:</label><br>
                <input type="password" name="senha" required><br>

                <input type="submit" value="Entrar">
            </form>
        </div><div class="visual"></div>

    </div>
</body>
</html>


