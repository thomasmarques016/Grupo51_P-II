<html> <!-- comeco da pagina -->
<head> <!-- informacoes da pagina -->
<meta http-equiv="Content-Type" content="text/html;charset=UTF-8"> <!-- o meta diz-nos que o conteudo está em UTF-8 (aparecem os acentos) -->
<title>FIFAIS - Portal do Administrador</title> <!-- texto que aparece no separador do browser -->
</head> <!-- acabam as informacoes da pagina -->
<body> <!-- comeca o conteudo visivel -->
<h2>Teste</h2> <!-- titulo -->
<?php
require('bd_admin.php');
$estadios = new Admin;
$estadios -> ligarBD();

?>

<select name="pais">
    <?php
    $estadios -> listarPaises();
    ?>
</select>

<?php
$estadios -> fecharBD();
?>

</body>
</html>