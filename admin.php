<html> <!-- comeco da pagina -->
<head> <!-- informacoes da pagina -->
<meta http-equiv="Content-Type" content="text/html;charset=UTF-8"> <!-- o meta diz-nos que o conteudo está em UTF-8 (aparecem os acentos) -->
<title>FIFAIS - Portal do Administrador</title> <!-- texto que aparece no separador do browser -->
</head> <!-- acabam as informacoes da pagina -->
<body> <!-- comeca o conteudo visivel -->
<h2>Portal do Administrador</h2> <!-- titulo -->

<!-- tres botoes para escolher a pagina -->
<!-- cada formulario tem um botao (logo é do tipo submit), 
value é o texto do botao,e quando o botao é pressionado o form leva-nos para a pagina indicada no action-->
<form action="admin_jogos.php">
    <input type="submit" value="Gerir jogos (registar / apagar)">
</form>

<form action="admin_estadios.php">
    <input type="submit" value="Registar novo estádio">
</form>

<form action="admin_resultado.php">
    <input type="submit" value="Registar resultado de um jogo">
</form>

<br> <!-- vai para a proxima linha -->
<a href="index.php">voltar ao início</a> <!-- link para voltar ao inicio -->
</body> <!-- acaba conteudo visivel -->
</html> <!-- acaba a pagina -->