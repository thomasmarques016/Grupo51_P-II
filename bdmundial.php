<?php
/** Classe que faz a ligacao a base de dados do mundial (bd2627) */
class BDMundial {

    /** Variavel que guarda a ligacao a base de dados */
    var $ligacao;

    /** Variavel que guarda a mensagem do ultimo erro (ex: operacao recusada por um trigger) */
    var $erro = "";

    /** Cria uma funcao que chamamos para nos ligar a base de dados */
    function ligarBD() {
        // o mysqli_connect liga o php a MariaDB recebendo onde esta a base de dados, com que utilizador o site entra na BD , a password e a base de dados em questao
        $this->ligacao = mysqli_connect("localhost", "root", "", "mundialprojeto");
        if (!$this->ligacao) { // se a ligacao falhou retorna -1
        return -1;
        }
        // define como devem aparecer as letras (com acentos corretamente), depois da ligacao a BD
        mysqli_set_charset($this->ligacao, "utf8mb4");
    }

    /** Executa um comando SQL e devolve o resultado (true ou false) */
    function executarSQL($sql_command) {
        try {
            // tenta enviar a query a BD, recebendo a ligacao e a query, retornando a resposta da BD
            return mysqli_query($this->ligacao, $sql_command);
        } 
        // se der erro o erro fica guardado em $e
        catch (mysqli_sql_exception $e) {
            //guardamos a mensagem do erro em $erro
            $this->erro = $e->getMessage();
            // retornamos false para avisar que correu mal
            return false;
        }
    }

    /** Retorna a mensagem do ultimo erro */
    function ultimoErro() {
        return $this->erro;
    }

    /** Fecha a ligação a base de dados, chama-se no fim de cada pagina */
    function fecharBD() {
        mysqli_close($this->ligacao);
    }
}
?>