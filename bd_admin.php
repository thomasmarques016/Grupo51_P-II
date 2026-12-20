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

    /*function novoJogo(){
        $sql = "INSERT INTO jogo("
    }*/

}

?>