<?php
require_once('bdmundial.php');

/**Esta classe implementa o Portal da Equipa Técnica: gestão das convocatórias
e do estado dos jogadores.*/

class Tecnica extends BDMundial {
  /**Variável responsável pelas operações diretas na Base de dados.*/
  var $db_tecnica;

  /**Inicializa a ligação à base de dados.*/
  function Tecnica() {
    $this->db_tecnica = new BDMundial;
    $this->db_tecnica->ligarBD();
  }

  /**Devolve a mensagem do último erro (ex: convocatória recusada pelo trigger T1)*/
  function ultimoErro() {
    return $this->db_tecnica->ultimoErro();
  }

  /**Escreve as opções de uma lista com todos os jogos, para escolher o jogo
  @param selecionado O número do jogo que fica selecionado*/
  function listarJogos($selecionado) {
    $rs = $this->db_tecnica->executarSQL("SELECT NUM_JOGO, DATA, FASE FROM jogo ORDER BY NUM_JOGO");
    while ($row = mysqli_fetch_assoc($rs)) {
      $sel = ($row["NUM_JOGO"] == $selecionado) ? "selected" : "";
      echo "<option value=" . $row["NUM_JOGO"] . " $sel>Jogo " . $row["NUM_JOGO"] . " - " . $row["DATA"] . " (" . $row["FASE"] . ")</option>\n";
    }
  }

  /**Escreve as duas seleções de um jogo, cada uma com os seus jogadores
  @param jogo O número do jogo*/
  function selecoesJogo($jogo) {
    $sql = "SELECT s.SELECAO_ID, s.NOME
            FROM jogo_selecao_disputa d, selecao s
            WHERE d.FK_SELECAO_ID = s.SELECAO_ID AND d.FK_JOGO_NUM_JOGO = $jogo";
    $rs = $this->db_tecnica->executarSQL($sql);
    while ($row = mysqli_fetch_assoc($rs)) {
      echo "<h4>" . $row["NOME"] . "</h4>\n";
      $this->jogadoresSelecao($row["SELECAO_ID"], $jogo);
    }
  }

  /**Escreve a tabela de jogadores de uma seleção, com o botão Convocar
  @param selecao O identificador da seleção
  @param jogo O número do jogo para onde se convoca*/
  function jogadoresSelecao($selecao, $jogo) {
    $sql = "SELECT jg.NUM_SERIE, e.NOME, jg.NUM_CAMISOLA, jg.POSICAO, jg.ESTADO
            FROM jogador jg, elemento e
            WHERE jg.NUM_SERIE = e.NUM_SERIE AND jg.FK_SELECAO_ID = $selecao
            ORDER BY jg.NUM_CAMISOLA";
    $rs = $this->db_tecnica->executarSQL($sql);
    echo "<table border=1 cellpadding=0 cellspacing=0>\n";
    while ($row = mysqli_fetch_assoc($rs)) {
      echo "<tr><td>" . $row["NUM_CAMISOLA"] . "</td><td>" . $row["NOME"] . "</td><td>" . $row["POSICAO"] . "</td><td>" . $row["ESTADO"] . "</td>";
      echo "<form action=\"tecnica_convocatoria.php\" method=post><td>";
      echo "<input type=hidden name=jogo value=$jogo><input type=hidden name=jogador value=" . $row["NUM_SERIE"] . ">";
      echo "<input type=hidden name=acao value=convocar><input type=submit value=Convocar></td></form></tr>\n";
    }
    echo "</table>\n";
  }

  /**Escreve a tabela dos jogadores já convocados para um jogo, com o botão Retirar
  @param jogo O número do jogo*/
  function convocadosJogo($jogo) {
    $sql = "SELECT jg.NUM_SERIE, e.NOME, jg.POSICAO, s.NOME AS SELECAO
            FROM jogo_jogador_convocado c, jogador jg, elemento e, selecao s
            WHERE c.FK_JOGADOR_NUM_SERIE = jg.NUM_SERIE AND jg.NUM_SERIE = e.NUM_SERIE
              AND jg.FK_SELECAO_ID = s.SELECAO_ID AND c.FK_JOGO_NUM_JOGO = $jogo";
    $rs = $this->db_tecnica->executarSQL($sql);
    echo "<table border=1 cellpadding=0 cellspacing=0>\n";
    while ($row = mysqli_fetch_assoc($rs)) {
      echo "<tr><td>" . $row["NOME"] . "</td><td>" . $row["SELECAO"] . "</td><td>" . $row["POSICAO"] . "</td>";
      echo "<form action=\"tecnica_convocatoria.php\" method=post><td>";
      echo "<input type=hidden name=jogo value=$jogo><input type=hidden name=jogador value=" . $row["NUM_SERIE"] . ">";
      echo "<input type=hidden name=acao value=retirar><input type=submit value=Retirar></td></form></tr>\n";
    }
    echo "</table>\n";
  }

  /**Convoca um jogador para um jogo (o trigger T1 pode recusar)
  @return false se a operação foi recusada*/
  function convocar($jogo, $jogador) {
    $sql = "INSERT INTO jogo_jogador_convocado (FK_JOGO_NUM_JOGO, FK_JOGADOR_NUM_SERIE) VALUES ($jogo, $jogador)";
    return $this->db_tecnica->executarSQL($sql);
  }

  /**Retira um jogador da convocatória de um jogo*/
  function retirar($jogo, $jogador) {
    $sql = "DELETE FROM jogo_jogador_convocado WHERE FK_JOGO_NUM_JOGO = $jogo AND FK_JOGADOR_NUM_SERIE = $jogador";
    return $this->db_tecnica->executarSQL($sql);
  }

  /**Escreve as opções de uma lista com as seleções
  @param selecionada O identificador da seleção que fica selecionada*/
  function listarSelecoes($selecionada) {
    $rs = $this->db_tecnica->executarSQL("SELECT SELECAO_ID, NOME FROM selecao ORDER BY NOME");
    while ($row = mysqli_fetch_assoc($rs)) {
      $sel = ($row["SELECAO_ID"] == $selecionada) ? "selected" : "";
      echo "<option value=" . $row["SELECAO_ID"] . " $sel>" . $row["NOME"] . "</option>\n";
    }
  }

  /**Escreve a tabela de jogadores de uma seleção, com a lista para mudar o estado
  @param selecao O identificador da seleção*/
  function jogadoresEstado($selecao) {
    $estados = array("Convocado", "Dispensado", "Lesionado", "Castigado");
    $sql = "SELECT jg.NUM_SERIE, e.NOME, jg.NUM_CAMISOLA, jg.POSICAO, jg.ESTADO
            FROM jogador jg, elemento e
            WHERE jg.NUM_SERIE = e.NUM_SERIE AND jg.FK_SELECAO_ID = $selecao
            ORDER BY jg.NUM_CAMISOLA";
    $rs = $this->db_tecnica->executarSQL($sql);
    echo "<table border=1 cellpadding=0 cellspacing=0>\n";
    while ($row = mysqli_fetch_assoc($rs)) {
      echo "<tr><td>" . $row["NUM_CAMISOLA"] . "</td><td>" . $row["NOME"] . "</td><td>" . $row["POSICAO"] . "</td>";
      echo "<form action=\"tecnica_estado.php\" method=post><td>";
      echo "<input type=hidden name=selecao value=$selecao><input type=hidden name=jogador value=" . $row["NUM_SERIE"] . ">";
      echo "<select name=estado>";
      foreach ($estados as $e) {
        $sel = ($e == $row["ESTADO"]) ? "selected" : "";
        echo "<option $sel>$e</option>";
      }
      echo "</select> <input type=submit value=Guardar></td></form></tr>\n";
    }
    echo "</table>\n";
  }

  /**Muda o estado de um jogador (só aceita Convocado, Dispensado, Lesionado ou Castigado)*/
  function mudarEstado($jogador, $estado) {
    $validos = array("Convocado", "Dispensado", "Lesionado", "Castigado");
    if (!in_array($estado, $validos)) {
      $this->db_tecnica->erro = "Estado inválido.";
      return false;
    }
    $sql = "UPDATE jogador SET ESTADO = '$estado' WHERE NUM_SERIE = $jogador";
    return $this->db_tecnica->executarSQL($sql);
  }

  /**Corta a ligação à base de dados*/
  function fecharBDTecnica() {
    $this->db_tecnica->fecharBD();
  }
}
?>