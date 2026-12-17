<html>
<head>
<meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
<title>FIFAIS - Estado dos jogadores</title>
</head>
<body bgcolor="#FFFFFF">
<p><h3>Estado dos jogadores</h3></p>
<?php
require('bd_tecnica.php');
$tecnica = new Tecnica;
$tecnica->Tecnica();

$selecao = isset($_REQUEST["selecao"]) ? (int)$_REQUEST["selecao"] : 0;

if ($selecao && isset($_POST["estado"])) {
  if ($tecnica->mudarEstado((int)$_POST["jogador"], $_POST["estado"])) echo "<b>Estado atualizado.</b>";
  else echo "<b>Erro: " . $tecnica->ultimoErro() . "</b>";
}
?>
<form method="get" action="tecnica_estado.php">
  <select name="selecao"><?php $tecnica->listarSelecoes($selecao); ?></select>
  <input type="submit" value="Ver jogadores">
</form>
<?php
if ($selecao) {
  $tecnica->jogadoresEstado($selecao);
}
$tecnica->fecharBDTecnica();
?>
<br>
<a href="index.php">voltar ao menu</a>
</body>
</html>