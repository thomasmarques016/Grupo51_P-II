<html> <!-- comeco da pagina -->
    
<head> <!-- informacoes da pagina -->
<meta http-equiv="Content-Type" content="text/html;charset=UTF-8"> <!-- o meta diz-nos que o conteudo está em UTF-8 (aparecem os acentos) -->
<title>FIFAIS - Registar resultado</title> <!-- texto que aparece no separador do browser -->
<link rel="stylesheet" href="estilo.css">
</head> <!-- acabam as informacoes da pagina -->

<body> <!-- comeca o conteudo visivel -->
<h2>Registar resultado de um jogo</h2> <!-- meter o titulo grande (</h2>) -->
 
<?php // passa-se de html para codigo php
require('bd_resultado.php');
$resultados = new Resultados; // cria-se um novo objeto e guarda-se em $ resultados
$resultados->ligarBD(); // ligamos a base, para fazer as querys
 
// isset($_POST["num_jogo"]) so existe se clicaram em guardar resultado, se existir regista-se o resultado
if (isset($_POST["num_jogo"])) {
    // vai buscar os valores enviados garantindo que são números inteiros
    $num_jogo = (int) $_POST["num_jogo"];
    $golos1   = (int) $_POST["golos1"];
    $golos2   = (int) $_POST["golos2"];
 
    // regista-se os resultados, se correr bem mostra a mensagem de sucesso, se nao mostra a de erro
    if ($resultados->registarResultado($num_jogo, $golos1, $golos2)) {
        echo "<p>Resultado do jogo $num_jogo registado com sucesso. Classificação atualizada.</p>";
    } else {
        echo "<p>Erro: " . $resultados->ultimoErro() . "</p>";
    }
}
 
// obtemos o numero do jogo escolhido da lista (0 se ainda não foi escolhido nenhum)
if (isset($_GET["jogo"])) {
    $escolhido = (int) $_GET["jogo"];
} else {
    $escolhido = 0;
}
?> <!-- voltamos para html -->
 
<!-- menu para escolher o jogo -->
<form method="get" action="admin_resultado.php">
    <label for="jogo">Jogo:</label><br/> <!-- escrevemos "Jogo:" e mudamos de linha -->
    <select name="jogo" id="jogo">  <!-- o menu, o name="jogo" é o nome com que o valor é enviado ($_GET["jogo"]) -->
        <option value="0">-- escolha um jogo --</option>
        <?php $resultados->listarJogos($escolhido); ?> <!-- as opções dos jogos são listadas pela função listarJogos -->
    </select>
    <input type="submit" value="Escolher"> <!-- opcao para submeter a opcao -->
</form>
 
<?php
// se já foi escolhido um jogo, mostra o formulário com os golos de cada seleção
if ($escolhido > 0) {
    $selecoes = $resultados->selecoesJogo($escolhido);
?>
    <!-- menu para escrever os golos -->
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
 
<!-- tabela das classificações, sempre visível e atualizada depois de guardar -->
<h3>Classificação atual</h3>
<?php
$resultados->listarClassificacao(); // escreve as tabela
$resultados->fecharBD(); // fecha a BD ja que nao ha mais querys
?>

<!-- links para voltar ao menu do portal ou à página inicial -->
<br> <!-- troca de linha -->
<a href="admin.php">voltar ao Portal do Administrador</a> | <a href="index.php">voltar ao início</a>
</body> <!-- acaba conteudo visivel -->
</html> <!-- acaba a pagina -->