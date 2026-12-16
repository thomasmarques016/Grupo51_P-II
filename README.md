# Projeto BD – Parte 2 – Protótipo Web (FIFAIS)

Guia para o grupo: como está organizado o código e o que cada um tem de fazer.
Seguimos a **mesma estrutura do exercício da Loja** das aulas (classe de ligação + uma classe por assunto).

---

## Distribuição do trabalho

| Aluno | Parte | Ficheiros |
|---|---|---|
| **Aluno 1** | Base + Registar resultado | `bdmundial.php`, `bd_resultado.php`, `admin_resultado.php`, `index.php`, `admin.php`, `consulta.php`, `tecnica.php`, `estilo.css` |
| **Aluno 2** | Portal do Administrador (jogos e estádios) | `bd_admin.php`, `admin_jogos.php`, `admin_estadios.php` |
| **Aluno 3** | Portal de Consulta do Mundial | `bd_consulta.php`, `consulta_selecoes.php`, `consulta_jogos.php`, `consulta_jogo.php` |
| **Aluno 4** | Portal da Equipa Técnica | `bd_tecnica.php`, `tecnica_convocatoria.php`, `tecnica_estado.php` |

**No fim:**
- **Vídeo .mp4** – junta: **Aluno 4** (cada um grava 1–2 min da sua parte e envia-lhe).
- **Backup .sql** – **Aluno 2**.
- **Relatório, integração/testes finais e .zip final** – **Aluno 3**.
- Entrega: **dia 21**.

> O Aluno 1 faz a sua parte **primeiro**. Os outros só começam depois de o `bdmundial.php` estar no GitHub, porque as classes deles dependem dele.

---

## Como pôr a funcionar

1. No phpMyAdmin: **New → `bd2627` → Create**, depois **Import** do ficheiro `.sql` dos professores (com a `bd2627` selecionada).
2. Criar na `bd2627` os nossos automatismos (T1, T2, P1, P2, F1, F2 – estão no relatório).
3. No VS Code: `Cmd + Shift + P` → **Git: Clone** → `https://github.com/thomasmarques016/ProjetoMundialBD.git` → guardar em **`/Applications/XAMPP/xamppfiles/htdocs`**.
4. Abrir no browser: **http://localhost/ProjetoMundialBD/**

---

## Estrutura do código

```
                 BDMundial  (bdmundial.php – Aluno 1)
                 ligarBD(), executarSQL(), ultimoErro(), fecharBD()
     ┌─────────────┬──────────────┬──────────────┐
 Resultados      Admin         Consulta        Tecnica
 (Aluno 1)     (Aluno 2)      (Aluno 3)      (Aluno 4)
```

- **`BDMundial`** (Aluno 1) – liga à base e executa as queries. **Ninguém mais mexe neste ficheiro.**
- Cada aluno faz **a sua classe** com `extends BDMundial`, e herda assim as funções da ligação.
- As **páginas** só têm HTML e chamam as funções da classe.

### Funções da classe base (`BDMundial`)

| Função | O que faz |
|---|---|
| `ligarBD()` | Liga à base `bd2627` |
| `executarSQL($sql)` | Executa a query. Devolve o resultado, ou `false` se der erro |
| `ultimoErro()` | Devolve a mensagem do último erro (por ex. a mensagem do trigger T1/T2) |
| `fecharBD()` | Fecha a ligação |

### Exemplo de uma classe (Aluno 2)

```php
<?php
require_once('bdmundial.php');

class Admin extends BDMundial {

    function novoEstadio($denominacao, $localidade, $lotacao, $pais) {
        $sql = "INSERT INTO estadio (DENOMINACAO, LOCALIDADE, LOTACAO, FK_PAIS_ID)
                VALUES ('$denominacao', '$localidade', '$lotacao', $pais)";
        return $this->executarSQL($sql);
    }

    function listarEstadios() {
        $resultado = $this->executarSQL("SELECT * FROM estadio ORDER BY DENOMINACAO");
        echo "<table>";
        echo "<tr><th>Estádio</th><th>Localidade</th><th>Lotação</th></tr>";
        while ($linha = mysqli_fetch_assoc($resultado)) {
            echo "<tr><td>" . $linha["DENOMINACAO"] . "</td><td>" . $linha["LOCALIDADE"] .
                 "</td><td>" . $linha["LOTACAO"] . "</td></tr>";
        }
        echo "</table>";
    }
}
?>
```

### Exemplo de uma página

```php
<?php
require('bd_admin.php');
$admin = new Admin;
$admin->ligarBD();

// se o formulário foi enviado, insere
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($admin->novoEstadio($_POST["denominacao"], $_POST["localidade"], $_POST["lotacao"], (int) $_POST["pais"])) {
        echo "<p class='sucesso'>Estádio registado.</p>";
    } else {
        echo "<p class='erro'>Erro: " . $admin->ultimoErro() . "</p>";
    }
}

$admin->listarEstadios();
$admin->fecharBD();
?>
```

---

## Regras para o grupo

1. **Antes de começar a trabalhar:** Source Control → `...` → **Pull**.
2. **Cada um só mexe nos seus ficheiros.** Se for mesmo preciso mudar um ficheiro comum (menus, CSS), avisar primeiro no grupo.
3. **Commit + Sync Changes** no fim de cada página (não deixar tudo para o fim).
4. Números que vêm de formulários: usar `(int)` – ex.: `(int) $_POST["jogo"]`.
5. Para mostrar os erros dos triggers, verificar se a função devolveu `false` e mostrar `ultimoErro()`.

---

## Aluno 2 – Portal do Administrador (jogos e estádios)

**Classe `Admin` (`bd_admin.php`)**

| Função | Query |
|---|---|
| `novoJogo($data, $hora, $fase, $estadio, $sel1, $sel2)` | Número do jogo: `SELECT MAX(NUM_JOGO) + 1 FROM jogo` (a tabela não tem número automático). Depois `INSERT INTO jogo (NUM_JOGO, DATA, HORA, FASE, FK_ESTADIO_ID) ...` e **dois** `INSERT INTO jogo_selecao_disputa (FK_JOGO_NUM_JOGO, FK_SELECAO_ID) ...`. Validar que `$sel1 != $sel2`. |
| `listarJogos()` | Lista dos jogos; botão **Apagar** só nos que têm `RESULTADO IS NULL`. |
| `apagarJogo($jogo)` | Apagar **primeiro** os registos associados e **só depois** o jogo: `DELETE FROM jogo_jogador_convocado WHERE FK_JOGO_NUM_JOGO = ...`, `DELETE FROM jogo_arbitro_participa ...`, `DELETE FROM jogo_selecao_disputa ...`, `DELETE FROM jogo WHERE NUM_JOGO = ... AND RESULTADO IS NULL`. |
| `listarEstadios()`, `listarSelecoes()` | Para as listas (`<select>`) do formulário. |
| `listarPaises()` | `SELECT PAIS_ID, NOME_PAIS FROM pais ORDER BY NOME_PAIS` – para a lista de países. |
| `novoEstadio($denominacao, $localidade, $lotacao, $pais)` | `INSERT INTO estadio (DENOMINACAO, LOCALIDADE, LOTACAO, FK_PAIS_ID) ...` (o `ESTADIO_ID` é automático). |

**Páginas:** `admin_jogos.php` (registar + apagar), `admin_estadios.php` (registar + lista).

---

## Aluno 3 – Portal de Consulta do Mundial

**Classe `Consulta` (`bd_consulta.php`)**

| Função | Query |
|---|---|
| `listarSelecoes($grupo, $nome)` | `SELECT NOME, GRUPO, VITORIAS, EMPATES, DERROTAS, PONTOS FROM selecao WHERE ... ORDER BY PONTOS DESC, NOME`. Filtro por grupo só se `$grupo` não estiver vazio; nome com `NOME LIKE '%$nome%'`. |
| `listarJogos($fase, $selecao, $data)` | Ver query abaixo. Cada linha com link para `consulta_jogo.php?jogo=NUM`. |
| `detalheJogo($jogo)` | Jogo + estádio (denominação, localidade, lotação), resultado e vencedora. Dica: `CALL P2($jogo)` já devolve isto. |
| `selecoesJogo($jogo)` | As duas seleções do jogo (`jogo_selecao_disputa` + `selecao`). |
| `convocadosJogo($jogo)` | `jogo_jogador_convocado` + `jogador` + `elemento`. |
| `arbitrosJogo($jogo)` | `jogo_arbitro_participa` + `arbitro` + `elemento`. |

Query base da lista de jogos (as duas seleções numa coluna):

```sql
SELECT j.NUM_JOGO, j.DATA, j.HORA, j.FASE, j.RESULTADO,
       e.DENOMINACAO, e.LOCALIDADE,
       GROUP_CONCAT(s.NOME SEPARATOR ' vs ') AS SELECOES
FROM jogo j, estadio e, jogo_selecao_disputa d, selecao s
WHERE j.FK_ESTADIO_ID = e.ESTADIO_ID
  AND d.FK_JOGO_NUM_JOGO = j.NUM_JOGO
  AND s.SELECAO_ID = d.FK_SELECAO_ID
GROUP BY j.NUM_JOGO
ORDER BY j.DATA, j.HORA;
```
(Filtrar por seleção: `HAVING SELECOES LIKE '%nome%'`; por fase/data: acrescentar ao `WHERE`.)

**Páginas:** `consulta_selecoes.php`, `consulta_jogos.php`, `consulta_jogo.php` (detalhe).

---

## Aluno 4 – Portal da Equipa Técnica

**Classe `Tecnica` (`bd_tecnica.php`)**

| Função | Query |
|---|---|
| `listarJogos()` | Para escolher o jogo. |
| `selecoesJogo($jogo)` | As duas seleções desse jogo. |
| `jogadoresSelecao($selecao)` | `SELECT jg.NUM_SERIE, e.NOME, jg.NUM_CAMISOLA, jg.POSICAO, jg.ESTADO FROM jogador jg, elemento e WHERE jg.NUM_SERIE = e.NUM_SERIE AND jg.FK_SELECAO_ID = ...` |
| `convocadosJogo($jogo)` | Jogadores já convocados para o jogo. |
| `convocar($jogo, $jogador)` | `INSERT INTO jogo_jogador_convocado (FK_JOGO_NUM_JOGO, FK_JOGADOR_NUM_SERIE) VALUES (...)` – **o T1 recusa** se o jogo já tiver resultado ou o jogador não for de uma das seleções. Mostrar `ultimoErro()`. |
| `retirar($jogo, $jogador)` | `DELETE FROM jogo_jogador_convocado WHERE FK_JOGO_NUM_JOGO = ... AND FK_JOGADOR_NUM_SERIE = ...` |
| `listarSelecoes()` | Para escolher a seleção na página dos estados. |
| `mudarEstado($jogador, $estado)` | `UPDATE jogador SET ESTADO = '...' WHERE NUM_SERIE = ...` – só aceitar **Convocado, Dispensado, Lesionado, Castigado** (usar um `<select>` com estas 4 opções). |

**Páginas:** `tecnica_convocatoria.php`, `tecnica_estado.php`.

---

## Aluno 1 – Base + Registar resultado

**`bdmundial.php`** – classe `BDMundial` (ver tabela acima).

**Classe `Resultados` (`bd_resultado.php`)**

| Função | O que faz |
|---|---|
| `listarJogos()` | Lista para escolher o jogo (com o resultado atual ou "por jogar"). |
| `selecoesJogo($jogo)` | As duas seleções do jogo. |
| `registarResultado($jogo, $golos1, $golos2, ...)` | Grava `RESULTADO = 'x-y'` e a `VENCEDORA` (seleção com mais golos; `NULL` em empate) – o **T2** valida. Depois recalcula vitórias, empates, derrotas e pontos das duas seleções. |
| `listarClassificacao()` | Tabela com a classificação atual. |

**Páginas:** `index.php` (3 portais), `admin.php` / `consulta.php` / `tecnica.php` (menus de cada portal, já com os links para as páginas dos colegas), `admin_resultado.php`, `estilo.css`.
