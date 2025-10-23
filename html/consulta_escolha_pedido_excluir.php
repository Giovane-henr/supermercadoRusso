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

<table>
    <tr>
        <td align=center><font face="verdana, arial, helvetica" size=1><b>Código</b></font></td>
        <td align=center><font face="verdana, arial, helvetica" size=1><b>Nome</b></font></td>
        <td align=center><font face="verdana, arial, helvetica" size=1><b>CPF</b></font></td>
        <td align=center><font face="verdana, arial, helvetica" size=1><b>Telefone</b></font></td>
        <td align=center><font face="verdana, arial, helvetica" size=1><b>E-mail</b></font></td>
        <td align=center><font face="verdana, arial, helvetica" size=1><b>Excluir?</b></font></td>
    
    <?php
    include "mysqlconecta.php";

    $id = $_GET['id'];
    
    
    $query = mysqli_query($conexao, "SELECT cli_id, cli_nome, cli_cpf, cli_telefone, cli_email 
                                     FROM clientes 
                                     WHERE cli_id='$id'") or die ("erro1000: Erro na consulta ao cliente: " . mysqli_error($conexao));

    while($saida = mysqli_fetch_array($query)){
        $cod = $saida[0];
        $nome = $saida[1];
        $cpf = $saida[2];     
        $tel = $saida[3];   
        $email = $saida[4];  

        echo "<tr bgcolor=#EBEAFF>";
        
        // Coluna Código
        echo "<td><font size=1>".htmlspecialchars($cod)."</font></td>"; 
  
        echo "<td><font size=1>".htmlspecialchars($nome)."</font></td>";

        echo "<td><font size=1>".htmlspecialchars($cpf)."</font></td>";

        echo "<td><font size=1>".htmlspecialchars($tel)."</font></td>";

        echo "<td><font size=1>".htmlspecialchars($email)."</font></td>";

        echo "<td><font size=1><A HREF=excluir.php?id=".urlencode($cod).">SIM</A></font></td>";

        echo "<td><font size=1><A HREF=editar_cliente.php?id=".urlencode($cod).">Editar</A></font></td>";
        
        echo "</tr>";
    }
    
    mysqli_close($conexao);
    ?>
    
</table>
        </div><div class="visual"></div>

    </div>
</body>
</html>