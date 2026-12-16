<?php
require_once('bdmundial.php');

/**Esta classe implementa o registo de resultados dos jogos e a consulta
da classificação das seleções na base de dados do Mundial*/

class Resultados extends BDMundial {

  /** Lista as classificacoes de todas as selecoes, ordenadas por pontos (nome em caso de empate)*/
  function listarClassificacao() {
    // abre uma tabela html
    echo "<table border=1 cellpadding=0 cellspacing=0>\n";
    $result_set = $this->executarSQL("SELECT * -- seleciona-se todas as colunas
                                    FROM selecao -- da tabela selecao
                                    ORDER BY PONTOS DESC, NOME -- ordenando por pontos, e fazendo o desempate pelo nome");
    // mysqli_num_rows conta quantas linhas vieram do resultado e guardamos na variavel $tuplos
    $tuplos = mysqli_num_rows($result_set);
    // se existir selecoes
    if ($tuplos > 0) {
        // escremos a linha de titulos da tabela <tr> corresponde a uma linha e <th> corresponde a uma celula de titulo
        echo "<tr><th>Seleção</th><th>Grupo</th><th>V</th><th>E</th><th>D</th><th>Pontos</th></tr>\n";
        // fazemos um ciclo para percorrer todas as selecoes
        for($registo=0; $registo < $tuplos; $registo++) {
            echo "<tr>\n"; // abre uma linha da tabela
            $row = mysqli_fetch_assoc($result_set); // a variavel $row fica com os dados da selecao em causa
            //chamamos a funcao escreve selecao para escrever as celulas da selecao
            $this->escreveSelecao($row["NOME"], $row["GRUPO"], $row["VITORIAS"], $row["EMPATES"], $row["DERROTAS"], $row["PONTOS"]);
            echo "</tr>\n"; // fechamos a linha
        }
        echo "</table>\n"; // depois de listar todas as selecoes fechamos a tabela
    }
    // se nao forem encontradas selecoes
    else {
        echo "Não foram encontradas seleções";
    }
  }

  /**Escreve os detalhes de uma seleção numa linha da tabela
  @param nome - nome da seleção
  @param grupo - grupo da seleção
  @param vitorias - número de vitórias
  @param empates - número de empates
  @param derrotas - número de derrotas
  @param pontos - número de pontos*/
  function escreveSelecao($nome, $grupo, $vitorias, $empates, $derrotas, $pontos) {
      printf("<td>$nome</td><td>$grupo</td><td>$vitorias</td><td>$empates</td><td>$derrotas</td><td>$pontos</td>\n");
  }

  /**Escreve as opcoes (<option>) da lista de jogos, para o administrador escolher um jogo.
  @param escolhido - número do jogo que deve aparecer selecionado (0 se nenhum)*/
  function listarJogos($escolhido) {
    $sql = "SELECT j.NUM_JOGO, j.DATA, j.RESULTADO, -- dados do jogo
                    GROUP_CONCAT(s.NOME ORDER BY s.SELECAO_ID SEPARATOR ' vs ') AS SELECOES -- junta o nome das duas selecoes
            FROM jogo j, jogo_selecao_disputa d, selecao s -- precisamos dados das tres tabelas
            WHERE d.FK_JOGO_NUM_JOGO = j.NUM_JOGO -- liga cada jogo as duas selecoes que a disputam
            AND s.SELECAO_ID = d.FK_SELECAO_ID  -- vai buscar o nome das selecoes
            GROUP BY j.NUM_JOGO, j.DATA, j.RESULTADO -- uma linha por jogo
            ORDER BY j.NUM_JOGO"; // ordenar pelo numero de jogo
    // executa o sql e guarda o retorno numa variavel
    $result_set = $this->executarSQL($sql);
    // guardamos o numero de linhas que vieram do resultado
    $tuplos = mysqli_num_rows($result_set);
    // fazemos um ciclo para percorrer todos os jogos
    for($registo=0; $registo < $tuplos; $registo++) {
        // a variavel $row fica com os dados do jogo em causa
        $row = mysqli_fetch_assoc($result_set);
        // para cada jogo chama escreve jogo
        $this->escreveJogo($row["NUM_JOGO"], $row["DATA"], $row["SELECOES"], $row["RESULTADO"], $escolhido);
    }
  }

  /**Escreve um jogo como uma opcao da lista
  @param num_jogo - número do jogo
  @param data - data do jogo
  @param selecoes - as duas seleções do jogo (ex.: Itália vs Argentina)
  @param resultado - resultado do jogo (NULL se ainda nao foi jogado)
  @param escolhido - número do jogo que deve aparecer selecionado*/
  function escreveJogo($num_jogo, $data, $selecoes, $resultado, $escolhido) {
    if ($resultado == NULL) { // se ainda nao houver resultado por no texto (por jogar)
        $estado = "(por jogar)";
    } 
    else {
        // se houver gurdamos o retultado em $estado
        $estado = "(resultado: $resultado)";
    }
    printf("<option value=$num_jogo>Jogo $num_jogo – $data – $selecoes $estado</option>\n");
  }

  /**Devolve as duas selecoes que disputam um jogo (id e nome), ordenadas pelo id.
  @param num_jogo - numero do jogo
  @return uma lista com as duas selecoes*/
  function selecoesJogo($num_jogo) {
    $sql = "SELECT s.SELECAO_ID, s.NOME -- quero o numero e o nome de cada selecao
            FROM jogo_selecao_disputa d, selecao s -- as tabelas da disputa
            WHERE s.SELECAO_ID = d.FK_SELECAO_ID -- liga cada linha da disputa ao nome da selecao
            AND d.FK_JOGO_NUM_JOGO = $num_jogo -- so as linhas do jogo que quemos
            ORDER BY s.SELECAO_ID -- pela ordem do numero da selecao "; 
    // executa a query e guarda em $result_set        
    $result_set = $this->executarSQL($sql);
    // cria-se uma lista vazia chamada $selecoes, para guardas as selecoes
    $selecoes = array();
    // enquanto houver linhas
    while ($row = mysqli_fetch_assoc($result_set)) {
        //acrescentamos na array
        $selecoes[] = $row;
    }
    // retorna a lista com as duas selecoes
    return $selecoes;
  }

  /**Regista o resultado de um jogo e atualiza a classificacao das duas selecoes
  A vencedora e a selecao com mais golos; em caso de empate nao ha vencedora
  @param num_jogo - numero do jogo
  @param golos1 - golos da primeira selecao
  @param golos2 - golos da segunda selecao
  @return true se correu bem, false se deu erro (ver ultimoErro())*/
  function registarResultado($num_jogo, $golos1, $golos2) {
    $selecoes = $this->selecoesJogo($num_jogo);
    $sel1 = $selecoes[0];
    $sel2 = $selecoes[1];

    // guardamos o resultado no formato 'x-y'
    $resultado = $golos1 . "-" . $golos2;

    // determinar a selecao vencedora (NULL em caso de empate)
    if ($golos1 > $golos2) {
        $vencedora = "'" . $sel1["NOME"] . "'";
    } elseif ($golos2 > $golos1) {
        $vencedora = "'" . $sel2["NOME"] . "'";
    } else {
        $vencedora = "NULL";
    }

    // 1 fazemos update do resultado no jogo (o trigger T2 valida)
    $sql = "UPDATE jogo SET RESULTADO = '$resultado', VENCEDORA = $vencedora
            WHERE NUM_JOGO = $num_jogo";
    // o T2 vai verificar tudo e se recusar o executarSQL vai devlver false e a pagina vai mostrar a mensagem com o ultimo erro        
    if ($this->executarSQL($sql) == false) {
        return false;
    }

    // 2 recalculamos as vitórias, os empates e as derrotas das duas seleções
    $ids = $sel1["SELECAO_ID"] . ", " . $sel2["SELECAO_ID"];
    $sql = "UPDATE selecao s
            SET VITORIAS = (SELECT COUNT(*) FROM jogo j, jogo_selecao_disputa d
                              WHERE d.FK_JOGO_NUM_JOGO = j.NUM_JOGO
                                AND d.FK_SELECAO_ID = s.SELECAO_ID
                                AND j.VENCEDORA = s.NOME),
                EMPATES  = (SELECT COUNT(*) FROM jogo j, jogo_selecao_disputa d
                              WHERE d.FK_JOGO_NUM_JOGO = j.NUM_JOGO
                                AND d.FK_SELECAO_ID = s.SELECAO_ID
                                AND j.RESULTADO IS NOT NULL
                                AND j.VENCEDORA IS NULL),
                DERROTAS = (SELECT COUNT(*) FROM jogo j, jogo_selecao_disputa d
                              WHERE d.FK_JOGO_NUM_JOGO = j.NUM_JOGO
                                AND d.FK_SELECAO_ID = s.SELECAO_ID
                                AND j.VENCEDORA IS NOT NULL
                                AND j.VENCEDORA <> s.NOME)
            WHERE s.SELECAO_ID IN ($ids)";
    if ($this->executarSQL($sql) == false) {
        return false;
    }

    // 3 recalculamos os pontos (3 pontos por vitoria, 1 ponto por empate)
    $sql = "UPDATE selecao SET PONTOS = 3 * VITORIAS + EMPATES WHERE SELECAO_ID IN ($ids)";
    return $this->executarSQL($sql);
  }

}
?>