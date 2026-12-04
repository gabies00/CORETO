<div align="center">

# CORETO
### Observatório de Emprego e Renda do Recife

![Equipe](https://img.shields.io/badge/equipe-InovandoTech-0057B8?style=for-the-badge)
![Desafio](https://img.shields.io/badge/desafio-Uninassau-0057B8?style=for-the-badge)

</div>

---

## Sobre o projeto

O CORETO é um site público onde qualquer pessoa pode consultar dados de emprego e renda por bairro do Recife. Ele mostra indicadores como renda média, empregos formais, saldo de vagas, informalidade e desemprego jovem, com filtros por RPA, gênero e período. Também tem uma área restrita para a equipe técnica importar novas bases em CSV e publicar boletins.

Projeto feito pela equipe InovandoTech para o desafio CORETO da Uninassau: Observatório de Emprego e Renda do Recife.

Link do desafio: https://coreto.app.emprel.gov.br/banco-de-bo/observatorio-de-emprego-e-renda-do-recife

Os dados que estão no sistema são fictícios, criados só para demonstração. Para uso real, é só importar as bases oficiais pela área administrativa.

## Problema

Recife não tem hoje um retrato local, detalhado e atualizado do mercado de trabalho e da renda. IBGE, CAGED e RAIS são fontes confiáveis, mas não mostram o que acontece em cada bairro, nem com a rapidez que gestores públicos e pesquisadores precisam para planejar ações no território. O resultado são políticas genéricas, que nem sempre atacam os problemas reais e as desigualdades de cada região da cidade.

## Objetivos

O objetivo principal é criar uma plataforma pública e interativa que reúna dados de emprego, renda, setor econômico, gênero, idade e bairro, dando uma base de evidências para decisões e políticas públicas mais direcionadas.

Na prática, o projeto quer:

- reunir indicadores por bairro e por RPA num só lugar;
- deixar visíveis as desigualdades entre territórios, gêneros e faixas etárias;
- oferecer dados abertos e boletins para download;
- permitir que a equipe técnica atualize a base sem mexer no código, por importação de CSV;
- respeitar a LGPD, escondendo valores calculados com poucas observações.

Quem se beneficia: gestores públicos municipais e regionais, pesquisadores e estudantes, organizações da sociedade civil e cidadãos que querem entender a economia local.

## O que já foi feito

**Área pública**

- Visão Geral (`index.php`): cartões com os principais indicadores, renda média por bairro, variação do saldo por setor, alerta de desigualdade territorial e boletins recentes.
- Mapa por Bairros (`paginas/mapa.php`): filtros de indicador, RPA, gênero e período, bairros coloridos numa escala de 5 níveis, ranking dos 10 primeiros, detalhes do bairro escolhido e tabela completa.
- Setores Econômicos (`paginas/setores.php`): admissões e desligamentos por período, composição do emprego formal e renda por setor.
- Perfil Demográfico (`paginas/demografia.php`): renda por gênero, ocupação e desocupação por faixa etária, distribuição por faixa salarial e bairros com maior desemprego jovem.
- Relatórios Trimestrais (`paginas/relatorios.php`): lista de boletins publicados.
- Dados Abertos (`paginas/dados_abertos.php`): download dos indicadores em CSV, catálogo de bases, metodologia e nota sobre a LGPD.

**Área técnica (precisa de login)**

- Login, logout e pedido de acesso.
- Painel com totais e downloads recentes.
- Importação de CSV com validação linha a linha e relatório de erros. Se algo falhar no meio, nada é gravado.
- Cadastro, edição, publicação e exclusão de boletins e de bases de dados.
- Aprovação ou recusa de novos cadastros, e troca de papel dos usuários (administrador ou editor).

**Outras regras do sistema**

- Registros com menos de 5 observações aparecem como "sob sigilo", tanto no site quanto no CSV baixado.
- Consultas com PDO e parâmetros, token CSRF nos formulários, escape do que é exibido e senhas guardadas com hash.
- Cada download fica registrado, para medir o uso da plataforma.
- Layout que se adapta ao celular.

## O que falta fazer

- Mapa geográfico de verdade (Leaflet com GeoJSON dos bairros). Hoje o mapa é uma grade de bairros coloridos. A página já está preparada: basta adicionar `data/bairros.geojson` e `js/mapa.js`.
- Trocar os dados fictícios por dados reais de RAIS, CAGED e IBGE.
- API pública em JSON. Por enquanto só existe a exportação em CSV.
- Upload de arquivo nos boletins (hoje só é guardado o link).
- Ler a configuração de variáveis de ambiente, em vez de editar o `config.php`.
- Recuperação e troca de senha pelo próprio usuário.
- Paginação nas tabelas grandes.
- Testes automatizados.
- Publicar o sistema com HTTPS.
- Deixar Chart.js e fontes dentro do projeto, para funcionar sem internet.

## Tecnologias

- Front-end: HTML, CSS e JavaScript puro.
- Gráficos: Chart.js 4.4.1, carregado por CDN.
- Fontes: Inter e Public Sans (Google Fonts).
- Back-end: PHP 7.4 ou superior, sem framework, usando PDO.
- Banco de dados: MySQL 8.0.
- Ambiente de desenvolvimento: Docker Compose (nginx, PHP-FPM, MySQL e phpMyAdmin) ou XAMPP.
- Organização do trabalho: Trello e GitHub. O protótipo visual foi feito no Lovable.

No começo avaliamos usar Python e PostgreSQL, mas a versão atual ficou em PHP e MySQL.

## Arquitetura

É uma aplicação PHP simples, em camadas. As páginas chamam funções de consulta, e essas funções falam com o MySQL.

```
Navegador
   |
   |-- paginas/ e index.php  (área pública)
   |-- admin/                (área técnica, exige login)
   |-- api/                  (CSV e registro de downloads)
        |
        v
   includes/dados.php   consultas e regra de sigilo da LGPD
   includes/auth.php    sessão, papéis e CSRF
   includes/helpers.php formatação, CSRF, redirecionamento
        |
        v
   config/db.php  ->  MySQL (banco observatorio_recife)
```

Estrutura de pastas:

```
observatorio_recife/
  index.php            Visão Geral
  login.php, logout.php
  paginas/             mapa, setores, demografia, relatórios, dados abertos
  admin/               painel, importar CSV, boletins, bases, solicitações, usuários
  api/                 indicadores_csv.php e registrar_download.php
  includes/            auth, dados, helpers, header e footer
  config/              config.example.php (modelo), config.php (local, fora do Git) e db.php (conexão)
  css/ js/ img/        estilo, scripts, logo e favicon
  database/            observatorio_recife.sql (estrutura e dados de exemplo)
```

Tabelas do banco:

- `bairros`: bairros, RPA (1 a 6), população e setor predominante.
- `indicadores_bairro`: indicadores por bairro, período e gênero. Tem chave única nessa combinação e ligação com `bairros`.
- `series_setoriais`: admissões, desligamentos, empregos e renda por setor e período.
- `faixas_etarias`, `faixas_renda` e `recorte_genero`: dados da página de demografia.
- `boletins` e `bases_dados`: conteúdo publicado nas páginas de relatórios e dados abertos.
- `downloads`: registro de downloads.
- `usuarios`: contas da área técnica, com papel e status (pendente, ativo ou recusado).

## Pré-requisitos

- PHP 7.4 ou superior, com as extensões `pdo_mysql` e `mbstring`.
- MySQL 8.0 ou superior. O arquivo `.sql` usa o collation `utf8mb4_0900_ai_ci`, que só existe no MySQL 8. Se você usa MariaDB (o padrão do XAMPP), troque esse nome por `utf8mb4_unicode_ci` no arquivo antes de importar.
- Apache (XAMPP) ou nginx com PHP-FPM (Docker).
- Internet no navegador, por causa do Chart.js e das fontes.
- Docker Desktop, se for usar a opção com contêineres.

## Como instalar e rodar

Primeiro, baixe o projeto:

```bash
git clone <URL-DO-REPOSITORIO>
```

### Com Docker Compose

1. Deixe a pasta do projeto em `app/observatorio_recife`, ao lado do seu `docker-compose.yml`.
2. Suba os contêineres:
   ```bash
   docker compose up -d --build
   ```
3. Abra o phpMyAdmin em `http://localhost:8080` (usuário `root`), crie o banco `observatorio_recife` e importe `database/observatorio_recife.sql`.
4. Copie `config/config.example.php` para `config/config.php` e configure assim:
   ```php
   define('DB_HOST', 'db');
   define('DB_NAME', 'observatorio_recife');
   define('DB_USER', 'root');
   define('DB_PASS', 'senha-do-mysql');
   define('BASE_URL', '/observatorio_recife');
   ```
   O host é `db` porque é o nome do serviço do MySQL no compose. Se usar outro usuário que não seja o `root`, ele precisa ter permissão no banco `observatorio_recife`.
5. Acesse `http://localhost/observatorio_recife/`.

### Com XAMPP

1. Instale o XAMPP e ligue o Apache e o MySQL.
2. Copie a pasta para `C:\xampp\htdocs\observatorio_recife`.
3. Em `http://localhost/phpmyadmin`, crie o banco `observatorio_recife` e importe `database/observatorio_recife.sql` (lembre do ajuste de collation, se for MariaDB).
4. Copie `config/config.example.php` para `config/config.php` e confira `DB_USER` e `DB_PASS`.
5. Acesse `http://localhost/observatorio_recife/`.

### Em servidor Linux

1. Envie a pasta para `/var/www/html/observatorio_recife`, por exemplo pelo WinSCP.
2. Crie o banco `observatorio_recife` e importe `database/observatorio_recife.sql`.
3. Copie `config/config.example.php` para `config/config.php` e coloque o usuário e a senha do MySQL.
4. Acesse `http://endereco-do-servidor/observatorio_recife/`.

Atenção: o `BASE_URL` precisa ter o mesmo nome da pasta do projeto. Se a pasta for renomeada e o `BASE_URL` não for ajustado, o CSS e o JavaScript param de carregar.

### Primeiro acesso à área técnica

1. Entre em `/login.php`.
2. Clique em "Não tenho acesso - solicitar acesso" e crie sua conta. O banco de exemplo não traz usuários, então o primeiro cadastro vira administrador e já entra.
3. Os próximos cadastros ficam pendentes até um administrador aprovar em "Solicitações".

### Como importar um CSV

Colunas obrigatórias: `bairro`, `rpa`, `periodo`, `renda_media`, `empregos_formais`.

Colunas opcionais: `populacao`, `genero`, `saldo`, `informalidade`, `desemprego_jovem`, `setor_predominante`, `observacoes` (número de observações, usado na regra de sigilo).

Regras: RPA de 1 a 6, período no formato `2025 T1`, gênero `todos`, `homens` ou `mulheres`, separador vírgula ou ponto e vírgula, até 5 MB e 2000 linhas por envio. Bairros que não existem são criados, e registros do mesmo bairro, período e gênero são atualizados.

Exemplo:

```csv
bairro,rpa,populacao,periodo,genero,renda_media,empregos_formais,saldo,informalidade,desemprego_jovem,setor_predominante,observacoes
Boa Viagem,6,122922,2025 T1,todos,5200,48000,320,18.5,12.4,Serviços,150
```

### Antes de publicar

Em `config/config.php`, troque `display_errors` para `'0'`.

## Variáveis de ambiente

O sistema ainda não lê variáveis de ambiente. Toda a configuração está em constantes no arquivo `config/config.php`, que você cria a partir do `config/config.example.php`:

| Constante | O que é | Exemplo |
|---|---|---|
| `DB_HOST` | servidor do MySQL | `127.0.0.1` (local) ou `db` (Docker) |
| `DB_PORT` | porta do MySQL | `3306` |
| `DB_NAME` | nome do banco | `observatorio_recife` |
| `DB_USER` | usuário do banco | `root` |
| `DB_PASS` | senha do banco | (a sua) |
| `BASE_URL` | pasta do projeto na URL, sem barra no final | `/observatorio_recife` |
| `APP_NOME` | nome mostrado no sistema | `Observatório de Emprego e Renda do Recife` |

O `config/config.php` está no `.gitignore`, então a senha do seu banco não vai para o GitHub. Só o `config.example.php`, com valores genéricos, fica no repositório.

## Equipe InovandoTech

| Integrante | Matrícula | Principais contribuições |
|---|---|---|
| Gabriela Micaela Primo dos Santos | 01636751 | Design e layout das telas, área administrativa e upload de arquivos, publicação do código no GitHub |
| Débora Vitória Pereira do Nascimento | 01634436 | Painel público e mapa interativo |
| Nickolas Mac'Hamilton Renaux Alves | 0165153 | Documentação da ideia e dos requisitos do protótipo |
| Reinaldo Rodrigues da Silva Neto | 01480460 | Design e layout das telas, criação e estruturação do banco de dados |
| Larah Helloyse Teles de Freitas | 01606559 | Pesquisa e preparação dos dados de exemplo |

As contribuições seguem a divisão de tarefas do nosso quadro no Trello e podem mudar conforme o projeto avança.

## Link do sistema

Ainda não publicado. Quando houver link, ele entra aqui.
