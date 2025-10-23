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
            <h1>Área do gerente</h1>

            <form method="POST">
                <label>Nome:</label><br>
                <input type="text" name="nome" required><br>

                <label>Senha:</label><br>
                <input type="password" name="senha" required><br>

                <input type="submit" value="Entrar">
            </form><?php
session_start();
if($_SERVER['REQUEST_METHOD']=="POST"){
    $_SESSION['senha'] = $_POST['senha'];
     $_SESSION['nome']  = $_POST['nome'];
     $senha = $_SESSION['senha'];
     $user = $_SESSION['nome'];
     $logado = false;

    if($senha=="senha123" && $user=="admin" ){
        $logado = true;
        
    }
    else{
        
       
        echo "credenciais erradas.";
    }
if($logado){
    header('location: pagina_gerente.php');
}
}

?>

        </div><div class="visual"></div>

    </div>
</body>
</html>

