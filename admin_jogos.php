<html> <!-- comeco da pagina -->
<head> <!-- informacoes da pagina -->
<meta http-equiv="Content-Type" content="text/html;charset=UTF-8"> <!-- o meta diz-nos que o conteudo está em UTF-8 (aparecem os acentos) -->
<title>FIFAIS - Portal do Administrador</title> <!-- texto que aparece no separador do browser -->
</head> <!-- acabam as informacoes da pagina -->
<body> <!-- comeca o conteudo visivel -->
<h2>Registar Novo Jogo</h2> <!-- titulo -->
<?php
require('bd_admin.php');
$jogos = new Admin;
$jogos -> ligarBD();
/*
if(isset($_POST["denominacao"])){
    $jogos -> novoEstadio($_POST["denominacao"], $_POST["localidade"], $_POST["lotacao"], $_POST["pais"]);
}*/

?>



<form method="post" action="admin_jogos.php">

    <label>Data:</label><br/>
    <input type ="date" name="data">
    <br/>

    <label>Hora: </label><br/>
    <input type = "time" name = "hora">
    <br/>

    <label>Fase: </label><br/>
    <input type = "text" name = "fase">
    <br/>

    <label>Estadio: </label> <br/>
    <select name="estadio">
    <?php
    $jogos -> listarEstadiosOpcoes();
    ?>
    </select>
    <br/>

    <label>Seleção1: </label> <br/>
    <select name="selecao1">
    <?php
    $jogos -> listarSelecoes();
    ?>
    </select>
    <br/>

    <label>Seleção2: </label> <br/>
    <select name="selecao2">
    <?php
    $jogos -> listarSelecoes();
    ?>
    </select>
    <br/>


    <br/><br/>

    <input type="submit" value="Registar">
</form>

<h3>Jogos Registados</h3>

<?php
//$jogos -> listarEstadios();
$jogos -> fecharBD();
?>

</body>
</html>