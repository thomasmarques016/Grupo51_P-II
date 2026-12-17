<?php
require_once('bdmundial.php');

class Consulta extends BDMundial {

  function limpar($texto) {
    return mysqli_real_escape_string($this->ligacao, $texto);
  }

  function obterLinhas($sql) {
    $result_set = $this->executarSQL($sql);
    $linhas = array();
    if ($result_set == false) { 
      return $linhas;
    }
    while ($row = mysqli_fetch_assoc($result_set)) {
      $linhas[] = $row;
    }
    return $linhas;
  }

  function grupos() {
    return $this->obterLinhas("SELECT DISTINCT GRUPO FROM selecao ORDER BY GRUPO");
  }

  function fases() {
    return $this->obterLinhas("SELECT DISTINCT FASE FROM jogo ORDER BY FASE");
  }

  function nomesSelecoes() {
    return $this->obterLinhas("SELECT SELECAO_ID, NOME FROM selecao ORDER BY NOME");
  }

  function selecoes($grupo, $nome) {

    $sql = "SELECT * FROM selecao WHERE 1=1";
    if ($grupo != "") {
      $sql .= " AND GRUPO = '" . $this->limpar($grupo) . "'";
    }
    if ($nome != "") {
      $sql .= " AND NOME LIKE '%" . $this->limpar($nome) . "%'";
    }
    $sql .= " ORDER BY PONTOS DESC, NOME";
    return $this->obterLinhas($sql);
  }

  function jogos($fase, $selecao, $data) {

    $sql = "SELECT j.NUM_JOGO, j.DATA, j.HORA, j.FASE, j.RESULTADO,
                   e.DENOMINACAO, e.LOCALIDADE,
                   GROUP_CONCAT(s.NOME ORDER BY s.SELECAO_ID SEPARATOR ' vs ') AS SELECOES
            FROM jogo j
            JOIN estadio e ON e.ESTADIO_ID = j.FK_ESTADIO_ID
            LEFT JOIN jogo_selecao_disputa d ON d.FK_JOGO_NUM_JOGO = j.NUM_JOGO
            LEFT JOIN selecao s ON s.SELECAO_ID = d.FK_SELECAO_ID
            WHERE 1=1";
    if ($fase != "") {
      $sql .= " AND j.FASE = '" . $this->limpar($fase) . "'";
    }
    if ($selecao > 0) {
    
      $sql .= " AND EXISTS (SELECT * FROM jogo_selecao_disputa f
                            WHERE f.FK_JOGO_NUM_JOGO = j.NUM_JOGO
                              AND f.FK_SELECAO_ID = " . (int) $selecao . ")";
    }
    if ($data != "") {
      $sql .= " AND j.DATA = '" . $this->limpar($data) . "'";
    }
    $sql .= " GROUP BY j.NUM_JOGO, j.DATA, j.HORA, j.FASE, j.RESULTADO, e.DENOMINACAO, e.LOCALIDADE
              ORDER BY j.DATA, j.HORA";
    return $this->obterLinhas($sql);
  }

  function jogo($num_jogo) {
    $linhas = $this->obterLinhas("SELECT j.*, e.DENOMINACAO, e.LOCALIDADE, e.LOTACAO
                                  FROM jogo j
                                  JOIN estadio e ON e.ESTADIO_ID = j.FK_ESTADIO_ID
                                  WHERE j.NUM_JOGO = " . (int) $num_jogo);
    if (count($linhas) == 0) {
      return null;
    }
    return $linhas[0];
  }

  function selecoesJogo($num_jogo) {
    return $this->obterLinhas("SELECT s.SELECAO_ID, s.NOME
                               FROM jogo_selecao_disputa d
                               JOIN selecao s ON s.SELECAO_ID = d.FK_SELECAO_ID
                               WHERE d.FK_JOGO_NUM_JOGO = " . (int) $num_jogo . "
                               ORDER BY s.SELECAO_ID");
  }

  function convocados($num_jogo, $selecao) {
    return $this->obterLinhas("SELECT jg.NUM_CAMISOLA, el.NOME, jg.POSICAO, jg.CLUBE
                               FROM jogo_jogador_convocado c
                               JOIN jogador jg ON jg.NUM_SERIE = c.FK_JOGADOR_NUM_SERIE
                               JOIN elemento el ON el.NUM_SERIE = jg.NUM_SERIE
                               WHERE c.FK_JOGO_NUM_JOGO = " . (int) $num_jogo . "
                                 AND jg.FK_SELECAO_ID = " . (int) $selecao . "
                               ORDER BY jg.NUM_CAMISOLA");
  }

  function arbitros($num_jogo) {
    return $this->obterLinhas("SELECT el.NOME, el.NACIONALIDADE, a.TIPO
                               FROM jogo_arbitro_participa p
                               JOIN arbitro a ON a.NUM_SERIE = p.FK_ARBITRO_NUM_SERIE
                               JOIN elemento el ON el.NUM_SERIE = a.NUM_SERIE
                               WHERE p.FK_JOGO_NUM_JOGO = " . (int) $num_jogo . "
                               ORDER BY a.TIPO DESC, el.NOME"); 
  }
}
?>