<?php
require_once ('bdmundial.php');

class Admin extends BDMundial{

    function listarPaises(){
        $sql = "SELECT PAIS_ID, NOME_PAIS FROM pais ORDER BY NOME_PAIS";
        $result_set = $this->executarSQL($sql);

        while($row = mysqli_fetch_assoc($result_set)){
            echo "<option value = '". $row["PAIS_ID"] . "'>" . $row["NOME_PAIS"] . "</option>";
        }

    }

    function novoEstadio($denominacao, $localidade, $lotacao, $pais){
        $sql = "INSERT INTO estadio(DENOMINACAO, LOCALIDADE, LOTACAO, FK_PAIS_ID)
                VALUES ('$denominacao', '$localidade', $lotacao, $pais)";
        return $this->executarSQL($sql);
    }

    function listarEstadios(){
        $sql = "SELECT DENOMINACAO, LOCALIDADE, LOTACAO, (SELECT NOME_PAIS
                                                         FROM pais
                                                         WHERE FK_PAIS_ID = PAIS_ID) AS NOME_PAIS
        FROM estadio
        ORDER BY DENOMINACAO";
        $result_set = $this->executarSQL($sql);

        echo "<table border=1>";
        echo "<tr><th>Denominação</th><th>Localidade</th><th>Lotação</th><th>País</th></tr>";
        while($row = mysqli_fetch_assoc($result_set)){
            echo "<tr>";
            echo "<td>" . $row["DENOMINACAO"] . "</td>";
            echo "<td>" . $row["LOCALIDADE"] . "</td>";
            echo "<td>" . $row["LOTACAO"] . "</td>";
            echo "<td>" . $row["NOME_PAIS"] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }

    function listarEstadiosOpcoes(){
        $sql = "SELECT ESTADIO_ID, DENOMINACAO FROM estadio ORDER BY DENOMINACAO";
        $result_set = $this->executarSQL($sql);
        while($row = mysqli_fetch_assoc($result_set)){
            echo "<option value = '". $row["ESTADIO_ID"] . "'>" . $row["DENOMINACAO"] . "</option>";
        }

    }

    function listarSelecoes(){
        $sql = "SELECT SELECAO_ID, NOME FROM selecao ORDER BY NOME";
        $result_set = $this->executarSQL($sql);
        while($row = mysqli_fetch_assoc($result_set)){
            echo "<option value = '". $row["SELECAO_ID"] . "'>" . $row["NOME"] . "</option>";
        }
    }

<<<<<<< HEAD
    /*function novoJogo(){
        $sql = "INSERT INTO jogo("
    }*/
=======
    function novoJogo($data, $hora, $fase, $estadio, $sel1, $sel2){
        $result_set = $this->executarSQL("SELECT IFNULL(MAX(NUM_JOGO), 0) + 1 AS NUM FROM jogo");
        $row = mysqli_fetch_assoc($result_set);
        $num = $row["NUM"];

        if($sel1 == $sel2){
            $this->erro = "As duas seleções têm de ser diferentes";
            return false;
        }

        $sql = "INSERT INTO jogo(NUM_JOGO, DATA, HORA, FASE, FK_ESTADIO_ID)
                VALUES ($num, '$data', '$hora', '$fase', $estadio)";
        $this->executarSQL($sql);

        $sql = "INSERT INTO jogo_selecao_disputa (FK_JOGO_NUM_JOGO, FK_SELECAO_ID)
        VALUES ($num, $sel1)";
        $this->executarSQL($sql);

        $sql = "INSERT INTO jogo_selecao_disputa (FK_JOGO_NUM_JOGO, FK_SELECAO_ID)
        VALUES ($num, $sel2)";
        return $this->executarSQL($sql);
    }

    function listarJogos(){
        $sql = "SELECT NUM_JOGO, DATA, RESULTADO, VENCEDORA
                FROM jogo
                ORDER BY NUM_JOGO";
        $result_set = $this->executarSQL($sql);

        echo "<table border=1>";
        echo "<tr><th>Número de jogo</th><th>Data</th><th>Resultado</th><th>Seleções</th><th>Vencedora</th><th>Apagar</th></tr>";
        while($row = mysqli_fetch_assoc($result_set)){
            echo "<tr>";
            echo "<td>" . $row["NUM_JOGO"] . "</td>";
            echo "<td>" . $row["DATA"] . "</td>";
            echo "<td>" . $row["RESULTADO"] . "</td>";
            echo "<td>";
            $this->escreverSelecoes($row["NUM_JOGO"]);
            echo "</td>";
            echo "<td>" . $row["VENCEDORA"] . "</td>";
            echo "<td>";
            if($row["RESULTADO"] == null){
                echo "<form method='post' action='admin_jogos.php'>";
                echo "<input type='hidden' name='apagarJogo' value='". $row["NUM_JOGO"] ."'>";
                echo "<input type='submit' value='Apagar'>";
                echo "</form>";
            }
            echo "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }

    
    function escreverSelecoes($numJogo){
        $sql = "SELECT NOME
                FROM selecao
                WHERE SELECAO_ID IN (SELECT FK_SELECAO_ID
                                    FROM jogo_selecao_disputa
                                    WHERE FK_JOGO_NUM_JOGO = $numJogo)";
        $result_set = $this->executarSQL($sql);

        while($row = mysqli_fetch_assoc($result_set)){
            echo $row["NOME"] . "<br>";
        }
    }

    function apagarJogo($numJogo){

        $result_set = $this->executarSQL("SELECT RESULTADO FROM jogo WHERE NUM_JOGO = $numJogo");
        $row = mysqli_fetch_assoc($result_set);

        if ($row == null || $row["RESULTADO"] != null) {
            $this->erro = "Não se pode apagar um jogo com resultado.";
            return false;
        }
        
        $sql = "DELETE FROM jogo_jogador_convocado WHERE FK_JOGO_NUM_JOGO = $numJogo";
        $this->executarSQL($sql);

        $sql = "DELETE FROM jogo_arbitro_participa WHERE FK_JOGO_NUM_JOGO = $numJogo";
        $this->executarSQL($sql);

        $sql = "DELETE FROM jogo_selecao_disputa WHERE FK_JOGO_NUM_JOGO = $numJogo";
        $this->executarSQL($sql);

        $sql = "DELETE FROM jogo WHERE NUM_JOGO = $numJogo AND RESULTADO IS NULL";
        return $this->executarSQL($sql);
    }
>>>>>>> de575ddc655c1e27042ec12cb97f6857aa78a51e

}

?>