<html>
<head>
<meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
<title>FIFAIS - Detalhes do jogo</title>
</head>
<body>
<h2>Detalhes do jogo</h2>

<?php
require('bd_consulta.php');
$consulta = new Consulta;
$consulta->ligarBD();

// número do jogo vindo do link "detalhes"
$num_jogo = isset($_POST["jogo"]) ? (int) $_POST["jogo"] : 0;
$jogo = $consulta->jogo($num_jogo);

if ($jogo == null) {
    echo "<p class='erro'>Jogo ainda não foi jogado.</p>";
} else {
    $resultado = ($jogo["RESULTADO"] == NULL) ? "por jogar" : $jogo["RESULTADO"];
    // sem vencedora pode ser porque empatou ou porque ainda não se jogou
    if ($jogo["VENCEDORA"] != NULL) {
        $vencedora = $jogo["VENCEDORA"];
    } elseif ($jogo["RESULTADO"] != NULL) {
        $vencedora = "Empate";
    } else {
        $vencedora = "-";
    }
    $selecoes = $consulta->selecoesJogo($num_jogo);

    echo "<h3>Jogo {$jogo['NUM_JOGO']}</h3>\n";
    echo "<p>Data: {$jogo['DATA']}<br>Hora: " . substr($jogo["HORA"], 0, 5) . "<br>Fase: {$jogo['FASE']}<br>"
       . "Resultado: $resultado<br>Vencedora: $vencedora</p>\n";

    echo "<h3>Estádio</h3>\n";
    echo "<p>{$jogo['DENOMINACAO']}, {$jogo['LOCALIDADE']}<br>Lotação: {$jogo['LOTACAO']}</p>\n";

    echo "<h3>Seleções participantes</h3>\n<p>";
    foreach ($selecoes as $s) {
        echo $s["NOME"] . "<br>";
    }
    echo "</p>\n";

    // uma tabela de convocados por cada seleção
    foreach ($selecoes as $s) {
        echo "<h3>Convocados – {$s['NOME']}</h3>\n";
        $jogadores = $consulta->convocados($num_jogo, $s["SELECAO_ID"]);
        if (count($jogadores) == 0) {
            echo "<p>Ainda não há jogadores convocados.</p>";
            continue;
        }
        echo "<table border=1 cellpadding=0 cellspacing=0>\n";
        echo "<tr><th>Nº</th><th>Nome</th><th>Posição</th><th>Clube</th></tr>\n";
        foreach ($jogadores as $jg) {
            echo "<tr><td>{$jg['NUM_CAMISOLA']}</td><td>{$jg['NOME']}</td><td>{$jg['POSICAO']}</td><td>{$jg['CLUBE']}</td></tr>\n";
        }
        echo "</table>\n";
    }

    echo "<h3>Árbitros</h3>\n";
    $arbitros = $consulta->arbitros($num_jogo);
    if (count($arbitros) == 0) {
        echo "<p>Ainda não há árbitros associados.</p>";
    } else {
        echo "<table border=1 cellpadding=0 cellspacing=0>\n";
        echo "<tr><th>Nome</th><th>Nacionalidade</th><th>Tipo</th></tr>\n";
        foreach ($arbitros as $a) {
            echo "<tr><td>{$a['NOME']}</td><td>{$a['NACIONALIDADE']}</td><td>{$a['TIPO']}</td></tr>\n";
        }
        echo "</table>\n";
    }
}
$consulta->fecharBD();
?>

<br>
<a href="consulta_jogos.php">voltar aos jogos</a> | <a href="index.php">voltar ao início</a>
</body>
</html>