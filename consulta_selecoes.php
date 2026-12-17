<html>
<head>
<meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
<title>FIFAIS - Seleções e classificação</title>
<link rel="stylesheet" href="estilo.css">
</head>
<body>
<h2>Seleções e classificação</h2>

<?php
require('bd_consulta.php');
$consulta = new Consulta;
$consulta->ligarBD();

$grupo = isset($_POST["grupo"]) ? $_POST["grupo"] : "";
$nome  = isset($_POST["nome"])  ? trim($_POST["nome"]) : "";
?>

<form method="post" action="consulta_selecoes.php">
    <label for="grupo">Grupo:</label>
    <select name="grupo" id="grupo">
        <option value="">-- todos --</option>
        <?php
        foreach ($consulta->grupos() as $g) {
            $sel = ($g["GRUPO"] == $grupo) ? "selected" : ""; 
            echo "<option value='" . $g["GRUPO"] . "' $sel>" . $g["GRUPO"] . "</option>\n";
        }
        ?>
    </select>

    <label for="nome">Nome:</label>
    <input type="text" name="nome" id="nome" value="<?php echo htmlspecialchars($nome); ?>">

    <input type="submit" value="Filtrar">
    <a href="consulta_selecoes.php">limpar filtros</a>
</form>

<?php
$selecoes = $consulta->selecoes($grupo, $nome);

if (count($selecoes) > 0) {
    echo "<table border=1 cellpadding=0 cellspacing=0>\n";
    echo "<tr><th>Seleção</th><th>Grupo</th><th>V</th><th>E</th><th>D</th><th>Pontos</th></tr>\n";
    foreach ($selecoes as $s) {
        echo "<tr><td>{$s['NOME']}</td><td>{$s['GRUPO']}</td><td>{$s['VITORIAS']}</td>"
           . "<td>{$s['EMPATES']}</td><td>{$s['DERROTAS']}</td><td>{$s['PONTOS']}</td></tr>\n";
    }
    echo "</table>\n";
} else {
    echo "<p>Não foram encontradas seleções.</p>";
}
$consulta->fecharBD();
?>

<br>
<a href="consulta.php">voltar ao Portal de Consulta</a> | <a href="index.php">voltar ao início</a>
</body>
</html>