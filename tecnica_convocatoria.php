<html>
<head>
<meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
<title>FIFAIS - Convocatória</title>
</head>
<body bgcolor="#FFFFFF">
<p><h3>Gestão da convocatória</h3></p>
<?php
require('bd_tecnica.php');
$tecnica = new Tecnica;
$tecnica->Tecnica();

$jogo = isset($_REQUEST["jogo"]) ? (int)$_REQUEST["jogo"] : 0;

// se o utilizador carregou em Convocar ou Retirar
if ($jogo && isset($_POST["acao"])) {
  $jogador = (int)$_POST["jogador"];
  if ($_POST["acao"] == "convocar") {
    if ($tecnica->convocar($jogo, $jogador)) {
      echo "<b>Jogador convocado com sucesso.</b>";
    } else {
      $erro = $tecnica->ultimoErro();
      if (strpos($erro, "Duplicate") !== false) {
        echo "<b>Este jogador já está convocado para este jogo.</b>";
      } else {
        echo "<b>Não foi possível convocar o jogador: o jogo já tem resultado registado ou o jogador não pertence a uma das duas seleções que o disputam.</b>";
        echo "<br><small>Detalhe: " . $erro . "</small>";
      }
    }
  } else {
    if ($tecnica->retirar($jogo, $jogador)) {
      echo "<b>Jogador retirado da convocatória.</b>";
    } else {
      echo "<b>Não foi possível retirar o jogador da convocatória.</b>";
    }
  }
}
?>
<form method="get" action="tecnica_convocatoria.php">
  <select name="jogo"><?php $tecnica->listarJogos($jogo); ?></select>
  <input type="submit" value="Ver jogo">
</form>
<?php
if ($jogo) {
  $tecnica->selecoesJogo($jogo);
  echo "<h4>Jogadores convocados</h4>";
  $tecnica->convocadosJogo($jogo);
}
$tecnica->fecharBDTecnica();
?>
<br>
<a href="index.php">voltar ao menu</a>
</body>
</html>