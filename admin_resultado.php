<html>
<head>
<meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
<title>FIFAIS - Registar resultado</title>
<link rel="stylesheet" href="estilo.css">
</head>
<body>
<h2>Registar resultado de um jogo</h2>
 
<?php
require('bd_resultado.php');
$resultados = new Resultados;
$resultados->ligarBD();
 
// 1) se o formulário dos golos foi enviado, regista o resultado
if (isset($_POST["num_jogo"])) {
    $num_jogo = (int) $_POST["num_jogo"];
    $golos1   = (int) $_POST["golos1"];
    $golos2   = (int) $_POST["golos2"];
 
    if ($resultados->registarResultado($num_jogo, $golos1, $golos2)) {
        echo "<p class='sucesso'>Resultado do jogo $num_jogo registado com sucesso. Classificação atualizada.</p>";
    } else {
        echo "<p class='erro'>Erro: " . $resultados->ultimoErro() . "</p>";
    }
}
 
// 2) jogo escolhido na lista (0 se ainda não foi escolhido nenhum)
if (isset($_GET["jogo"])) {
    $escolhido = (int) $_GET["jogo"];
} else {
    $escolhido = 0;
}
?>
 
<!-- Passo 1: escolher o jogo -->
<form method="get" action="admin_resultado.php">
    <label for="jogo">Jogo:</label><br/>
    <select name="jogo" id="jogo">
        <option value="0">-- escolha um jogo --</option>
        <?php $resultados->listarJogos($escolhido); ?>
    </select>
    <input type="submit" value="Escolher">
</form>
 
<?php
// 3) se já foi escolhido um jogo, mostra o formulário com os golos de cada seleção
if ($escolhido > 0) {
    $selecoes = $resultados->selecoesJogo($escolhido);
?>
    <!-- Passo 2: escrever os golos -->
    <form method="post" action="admin_resultado.php?jogo=<?php echo $escolhido; ?>">
        <input type="hidden" name="num_jogo" value="<?php echo $escolhido; ?>">
 
        <label>Golos – <?php echo $selecoes[0]["NOME"]; ?>:</label><br/>
        <input type="number" name="golos1" min="0" required>
        <br/>
 
        <label>Golos – <?php echo $selecoes[1]["NOME"]; ?>:</label><br/>
        <input type="number" name="golos2" min="0" required>
        <br/><br/>
 
        <input type="submit" value="Guardar resultado">
    </form>
<?php
}
?>
 
<h3>Classificação atual</h3>
<?php
$resultados->listarClassificacao();
$resultados->fecharBD();
?>
 
<br>
<a href="admin.php">voltar ao Portal do Administrador</a> | <a href="index.php">voltar ao início</a>
</body>
</html>