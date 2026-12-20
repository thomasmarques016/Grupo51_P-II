<html> <!-- comeco da pagina -->
<head> <!-- informacoes da pagina -->
<meta http-equiv="Content-Type" content="text/html;charset=UTF-8"> <!-- o meta diz-nos que o conteudo está em UTF-8 (aparecem os acentos) -->
<title>FIFAIS - Portal do Administrador</title> <!-- texto que aparece no separador do browser -->
</head> <!-- acabam as informacoes da pagina -->
<body> <!-- comeca o conteudo visivel -->
<h2>Registar Novo Estádio</h2> <!-- titulo -->
<?php
require('bd_admin.php');
$estadios = new Admin;
$estadios -> ligarBD();
if(isset($_POST["denominacao"])){
    if($estadios -> novoEstadio($_POST["denominacao"], $_POST["localidade"], $_POST["lotacao"], $_POST["pais"])){
        echo "<p class='sucesso'>Estádio registado.</p>";
    } else {
        echo "<p class='erro'>Erro: " . $estadios->ultimoErro() . "</p>";
    }
}

?>



<form method="post" action="admin_estadios.php">

    <label>Denominação:</label><br/>
    <input type ="text" name="denominacao" required>
    <br/>

    <label>Localidade: </label><br/>
    <input type = "text" name = "localidade" required>
    <br/>

    


    <label>Lotação: </label><br/>
    <input type = "number" name = "lotacao" required>
    <br/>

    <label>País: </label> <br/>
    <select name="pais" required>
    <?php
    $estadios -> listarPaises();
    ?>
    </select>

    <br/><br/>

    <input type="submit" value="Registar">
</form>

<h3>Estádios registados</h3>

<?php
$estadios -> listarEstadios();
$estadios -> fecharBD();
?>

<br>
<a href="admin.php">voltar ao Portal do Administrador</a> | <a href="index.php">voltar ao início</a>
</body>
</html>