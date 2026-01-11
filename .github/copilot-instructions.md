## Resumo rápido

Este repositório é uma aplicação PHP (sem framework completo) organizada sob o namespace PSR-4 `Src\` que mapeia para `src/` (veja `composer.json`). O código separa responsabilidades em `Controller`, `Model`, `VO`, `Resource` e `View`.

## Arquitetura e padrões essenciais

- Autoload: PSR-4 definido em `composer.json` (namespace `Src\\` -> `src/`) e `vendor/autoload.php` usado para carregar dependências.
- Controllers: em `src/Controller`. Nomes terminam com `CTRL` (ex.: `ChamadoCTRL.php`). Controllers validam entrada e delegam para Models.
- Models: em `src/Model`. Nomes terminam com `MODEL`. Use-as para acesso ao banco. Ex.: `Conexao.php` fornece um singleton PDO via `Conexao::retornarConexao()`.
- VO (Value Objects): em `src/VO` — métodos do controller recebem VO (e.g., `ChamadoVO`) e o repassam ao model.
- Views / Dataview / API: recursos JS e endpoints estão em `src/Resource` (ex.: `dataview/inicial_dataview.php` é um coletor de dados para a interface/API).
- Config e constantes: `src/Config/fixos.php` define constantes do projeto (PATH, flags, funções e SECRET JWT). Conexão usa constantes para DB/host.

## Convenções do projeto (faça assim)

- Use o namespace `Src\` em novos arquivos sob `src/` para cumprir o autoload.
- Controllers: funções públicas devem validar campos mínimos (veja `AbrirChamadoCTRL` em `ChamadoCTRL.php`) e retornar códigos/arrays conforme padrão local.
- Models: devolvem arrays/booleanos ou inteiros (ex.: inserção retorna id ou 0). Use `Conexao::retornarConexao()` para obter PDO.
- Logs de erro: use `Conexao::GravarErroLog($vo)` ou escreva em `PATH . 'Model/logs/log_erro.txt'` (PATH vem de `src/Config/fixos.php`).

## Comandos e fluxo de desenvolvimento (rápido)

- Instalar dependências: execute `composer install` na raiz do projeto.
- Rodar localmente: este projeto é feito para rodar sob o Apache do XAMPP. O diretório já está em `c:\xampp\htdocs\ControleOs`. Abra no navegador `http://localhost/ControleOs/` (a constante `PATH` aponta para `/ControleOs/src/`).
- Autoload manual: incluir `vendor/autoload.php` quando escrever scripts fora do fluxo padrão.

## Integrações e pontos de atenção

- Bibliotecas: `dompdf/dompdf` está instalado via composer (veja `composer.json`).
- Database: `Conexao.php` cria PDO com atributos `ATTR_ERRMODE => ERRMODE_EXCEPTION`. Confirme credenciais/DB no topo de `Conexao.php` e nas constantes em `src/Config/fixos.php`.
- Rotas/entradas: endpoints e AJAX estão em `src/Resource/ajax` e `src/resource/dataview`. Ao inspecionar comportamento de uma página, siga o fluxo: view -> JS (ajax) -> dataview -> Controller -> Model -> DB.

## Exemplos concretos (consultar arquivos)

- Validação simples em controller: `src/Controller/ChamadoCTRL.php` — `AbrirChamadoCTRL` valida `problema` e `idAlocar` e então chama `ChamadoMODEL`.
- Conexão e log: `src/Model/Conexao.php` — singleton PDO + `GravarErroLog` escreve em `Model/logs/log_erro.txt`.
- Constantes e PATH: `src/Config/fixos.php` define `PATH` e várias constantes de flags/rotinas (ex.: `SITUACAO_EQUIPAMENTO_MANUTENCAO`, `SECRET`).

## O que um agente deve fazer primeiro

1. Rodar `composer install` e abrir o projeto no navegador via XAMPP para confirmar o ponto de entrada.
2. Ler `src/Config/fixos.php`, `src/Model/Conexao.php` e um controller exemplar (`src/Controller/ChamadoCTRL.php`) para entender fluxos de dados.
3. Para modificar rotas/funcionalidades UI, siga `src/Resource/dataview` e `src/Resource/ajax` para ver como o frontend chama a API.

## Limitações e notas

- Não há testes automatizados detectados — adicione testes localmente se precisar proteger mudanças.
- Entrada/saída de dados frequentemente usa arrays/VOs e códigos numéricos; mantenha a compatibilidade retornando os mesmos formatos.

Se quiser, eu posso: 1) mesclar este conteúdo com um `.github/copilot-instructions.md` existente (se houver), ou 2) expandir com exemplos de linhas de código a partir de controllers/models específicos. Está faltando alguma área que você quer que eu detalhe? 
