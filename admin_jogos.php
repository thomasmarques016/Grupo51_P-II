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
<<<<<<< HEAD
/*
if(isset($_POST["denominacao"])){
    $jogos -> novoEstadio($_POST["denominacao"], $_POST["localidade"], $_POST["lotacao"], $_POST["pais"]);
}*/
=======

if(isset($_POST["data"])){
    if($jogos -> novoJogo($_POST["data"], $_POST["hora"], $_POST["fase"], $_POST["estadio"], $_POST["selecao1"], $_POST["selecao2"])){
        echo "<p class='sucesso'>Jogo registado.</p>";
    } else {
        echo "<p class='erro'>Erro: " . $jogos->ultimoErro() . "</p>";
    }
}

if(isset($_POST["apagarJogo"])){
    if($jogos -> apagarJogo($_POST["apagarJogo"])){
        echo "<p class='sucesso'>Jogo apagado.</p>";
    } else {
        echo "<p class='erro'>Erro: " . $jogos->ultimoErro() . "</p>";
    }
}
>>>>>>> de575ddc655c1e27042ec12cb97f6857aa78a51e

?>



<form method="post" action="admin_jogos.php">

    <label>Data:</label><br/>
<<<<<<< HEAD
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
=======
    <input type ="date" name="data" required>
    <br/>

    <label>Hora: </label><br/>
    <input type = "time" name = "hora" required>
    <br/>

    <label>Fase: </label><br/>
    <input type = "text" name = "fase" required>
    <br/>

    <label>Estadio: </label> <br/>
    <select name="estadio" required>
>>>>>>> de575ddc655c1e27042ec12cb97f6857aa78a51e
    <?php
    $jogos -> listarEstadiosOpcoes();
    ?>
    </select>
    <br/>

<<<<<<< HEAD
    <label>Seleção1: </label> <br/>
    <select name="selecao1">
=======
    <br/>

    <label>Seleção1: </label> <br/>
    <select name="selecao1" required>
>>>>>>> de575ddc655c1e27042ec12cb97f6857aa78a51e
    <?php
    $jogos -> listarSelecoes();
    ?>
    </select>
    <br/>

<<<<<<< HEAD
    <label>Seleção2: </label> <br/>
    <select name="selecao2">
=======
    <br/>

    <label>Seleção2: </label> <br/>
    <select name="selecao2" required>
>>>>>>> de575ddc655c1e27042ec12cb97f6857aa78a51e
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
<<<<<<< HEAD
//$jogos -> listarEstadios();
$jogos -> fecharBD();
?>

=======
$jogos -> listarJogos();
$jogos -> fecharBD();
?>

<br>
<a href="admin.php">voltar ao Portal do Administrador</a> | <a href="index.php">voltar ao início</a>
>>>>>>> de575ddc655c1e27042ec12cb97f6857aa78a51e
</body>
</html>