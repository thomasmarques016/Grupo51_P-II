<?php
require_once ('bdmundial.php');

class Admin extends BDMundial{

    function listarPaises(){
        $sql = "SELECT PAIS_ID, NOME_PAIS FROM pais ORDER BY NOME_PAIS";
        $result_set = $this->executarSQL($sql);

        while($row = mysqli_fetch_assoc($result_set)){
            echo "<option>" . $row["NOME_PAIS"] . "</option>";
        }

    }

}

?>