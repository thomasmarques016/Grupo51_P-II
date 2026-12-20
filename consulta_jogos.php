<html>
<head>
<meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
<title>FIFAIS - Jogos do Mundial</title>
</head>
<body>
<h2>Jogos do Mundial</h2>

<?php
require('bd_consulta.php');
$consulta = new Consulta;
$consulta->ligarBD();

// filtros escolhidos
$fase    = isset($_POST["fase"])    ? $_POST["fase"] : "";
$selecao = isset($_POST["selecao"]) ? (int) $_POST["selecao"] : 0;
$data    = isset($_POST["data"])    ? $_POST["data"] : "";
?>

<form method="post" action="consulta_jogos.php">
    <label for="fase">Fase:</label>
    <select name="fase" id="fase">
        <option value="">-- todas --</option>
        <?php
        foreach ($consulta->fases() as $f) {
            $sel = ($f["FASE"] == $fase) ? "selected" : "";
            echo "<option value='" . $f["FASE"] . "' $sel>" . $f["FASE"] . "</option>\n";
        }
        ?>
    </select>

    <label for="selecao">Seleção:</label>
    <select name="selecao" id="selecao">
        <option value="0">-- todas --</option>
        <?php
        foreach ($consulta->nomesSelecoes() as $s) {
            $sel = ($s["SELECAO_ID"] == $selecao) ? "selected" : "";
            echo "<option value='" . $s["SELECAO_ID"] . "' $sel>" . $s["NOME"] . "</option>\n";
        }
        ?>
    </select>

    <label for="data">Data:</label>
    <input type="date" name="data" id="data" value="<?php echo htmlspecialchars($data); ?>">

    <input type="submit" value="Filtrar">
    <a href="consulta_jogos.php">limpar filtros</a>
</form>

<?php
$jogos = $consulta->jogos($fase, $selecao, $data);

if (count($jogos) > 0) {
    echo "<table border=1 cellpadding=4 cellspacing=0>\n";
    echo "<tr><th>Jogo</th><th>Data</th><th>Hora</th><th>Fase</th><th>Estádio</th>"
       . "<th>Localidade</th><th>Seleções</th><th>Resultado</th><th></th></tr>\n";
    foreach ($jogos as $j) {
        $resultado = ($j["RESULTADO"] == NULL) ? "por jogar" : $j["RESULTADO"];
        $hora = substr($j["HORA"], 0, 5); // 18:00:00 -> 18:00
        echo "<tr><td>{$j['NUM_JOGO']}</td><td>{$j['DATA']}</td><td>$hora</td><td>{$j['FASE']}</td>"
           . "<td>{$j['DENOMINACAO']}</td><td>{$j['LOCALIDADE']}</td><td>{$j['SELECOES']}</td><td>$resultado</td>"
           . "<td><a href='consulta_jogo.php?jogo={$j['NUM_JOGO']}'>detalhes</a></td></tr>\n";
    }
    echo "</table>\n";
} else {
    echo "<p>Não foram encontrados jogos.</p>";
}
$consulta->fecharBD();
?>

<br>
<a href="consulta.php">voltar ao Portal de Consulta</a> | <a href="index.php">voltar ao início</a>
</body>
</html>