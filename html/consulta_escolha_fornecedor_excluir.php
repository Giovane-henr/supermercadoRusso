<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ações do Fornecedor | Supermercado do Russo</title>
    <link rel="stylesheet" type="text/css" href="../css/indexstyle.css">
</head>
<body>
    <div class="container">

        <div class="listra"></div><div class="main">
            <img id="mainlogo" src="../imagens/logo.png">
            <h1>Detalhes e Ações do Fornecedor</h1>

<table>
    <tr>
        <td align=center><font face="verdana, arial, helvetica" size=1><b>Código</b></font></td>
        <td align=center><font face="verdana, arial, helvetica" size=1><b>Nome</b></font></td>
        <td align=center><font face="verdana, arial, helvetica" size=1><b>CNPJ</b></font></td> <td align=center><font face="verdana, arial, helvetica" size=1><b>Telefone</b></font></td>
        <td align=center><font face="verdana, arial, helvetica" size=1><b>E-mail</b></font></td>
        <td align=center><font face="verdana, arial, helvetica" size=1><b>Excluir?</b></font></td>
        <td align=center><font face="verdana, arial, helvetica" size=1><b>Editar</b></font></td> </tr>
    
    <?php
    include "mysqlconecta.php";

    // Pega o ID (for_id) enviado via URL
    $id = $_GET['id'];
    
    
    // 1. QUERY ATUALIZADA: Tabela 'fornecedores' e prefixos 'for_...'
    $query = mysqli_query($conexao, "SELECT for_id, for_nome, for_cnpj, for_telefone, for_email 
                                      FROM fornecedores 
                                      WHERE for_id='$id'") or die ("erro1000: Erro na consulta ao fornecedor: " . mysqli_error($conexao));

    while($saida = mysqli_fetch_array($query)){
        // 2. MAPEAMENTO ATUALIZADO: CNPJ no índice 2
        $cod = $saida[0];    // for_id
        $nome = $saida[1];   // for_nome
        $cnpj = $saida[2];   // for_cnpj (Anteriormente era CPF)
        $tel = $saida[3];    // for_telefone
        $email = $saida[4];  // for_email

        echo "<tr bgcolor=#EBEAFF>";
        
        // Coluna Código
        echo "<td><font size=1>".htmlspecialchars($cod)."</font></td>"; 
        
        // Coluna Nome
        echo "<td><font size=1>".htmlspecialchars($nome)."</font></td>";

        // Coluna CNPJ (Anteriormente CPF)
        echo "<td><font size=1>".htmlspecialchars($cnpj)."</font></td>";

        // Coluna Telefone
        echo "<td><font size=1>".htmlspecialchars($tel)."</font></td>";

        // Coluna E-mail
        echo "<td><font size=1>".htmlspecialchars($email)."</font></td>";

        // 3. LINK DE EXCLUSÃO ATUALIZADO: Aponta para 'excluir_fornecedor.php'
        echo "<td><font size=1><A HREF=excluir_fornecedor.php?id=".urlencode($cod).">SIM</A></font></td>";

        // 4. LINK DE EDIÇÃO ATUALIZADO: Aponta para 'editar_fornecedor.php'
        echo "<td><font size=1><A HREF=editar_fornecedor.php?id=".urlencode($cod).">Editar</A></font></td>";
        
        echo "</tr>";
    }
    
    mysqli_close($conexao);
    ?>
    
</table>
        </div><div class="visual"></div>

    </div>
</body>
</html>