<div align="center">

# CORETO
### Observatório de Emprego e Renda do Recife

![Equipe](https://img.shields.io/badge/equipe-InovandoTech-0057B8?style=for-the-badge)
![Desafio](https://img.shields.io/badge/desafio-Uninassau-0057B8?style=for-the-badge)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)

</div>

---

## Sumário

1. [Nome e descrição do projeto](#1-nome-e-descrição-do-projeto)
2. [Problema que o sistema pretende solucionar](#2-problema-que-o-sistema-pretende-solucionar)
3. [Objetivos do projeto](#3-objetivos-do-projeto)
4. [Principais funcionalidades implementadas](#4-principais-funcionalidades-implementadas)
5. [Funcionalidades pendentes de implementação](#5-funcionalidades-pendentes-de-implementação)
6. [Tecnologias, frameworks e bibliotecas](#6-tecnologias-frameworks-e-bibliotecas)
7. [Arquitetura da solução](#7-arquitetura-da-solução)
8. [Pré-requisitos](#8-pré-requisitos)
9. [Instalação, configuração e execução](#9-instalação-configuração-e-execução)
10. [Configuração de variáveis de ambiente](#10-configuração-de-variáveis-de-ambiente)
11. [Equipe](#11-equipe)
12. [Link do sistema publicado](#12-link-do-sistema-publicado)

---

## 1. Nome e descrição do projeto

**Nome:** CORETO — Observatório de Emprego e Renda do Recife

**Descrição:** plataforma pública para consulta de dados de emprego e renda por bairro do Recife. O sistema reúne indicadores inspirados em bases como RAIS, CAGED, Censo/IBGE e PNAD Contínua e os apresenta em painéis, gráficos, ranking e mapa por bairro, com filtros por indicador, RPA, gênero e período. Uma área técnica protegida por login permite importar bases em CSV, publicar boletins e acompanhar o uso dos dados.

- **Equipe:** InovandoTech
- **Desafio CORETO:** Observatório de Emprego e Renda do Recife
- **Link do desafio:** https://coreto.app.emprel.gov.br/banco-de-bo/observatorio-de-emprego-e-renda-do-recife

> [!NOTE]
> Os dados que acompanham o projeto são **fictícios**, criados apenas para demonstração. Para uso real, basta importar bases oficiais pela área administrativa.

---

## 2. Problema que o sistema pretende solucionar

Recife não possui hoje um panorama local, detalhado e atualizado sobre mercado de trabalho e renda. Fontes nacionais como IBGE, CAGED e RAIS são confiáveis, mas não mostram o que acontece em cada bairro nem com a agilidade que gestores públicos e pesquisadores precisam para planejar ações no território. Isso resulta em políticas genéricas, que nem sempre resolvem os problemas reais e as desigualdades específicas de cada região da cidade.

---

## 3. Objetivos do projeto

**Objetivo geral:** criar o Observatório de Emprego e Renda do Recife, uma plataforma digital pública e interativa que reúne, organiza e apresenta dados sobre emprego, renda, setor econômico, gênero, idade e bairro, oferecendo uma base de evidências para decisões e políticas públicas mais direcionadas.

**Objetivos específicos:**
- Consolidar indicadores de emprego e renda por bairro e por RPA (Região Político-Administrativa).
- Evidenciar desigualdades territoriais, de gênero e de faixa etária.
- Disponibilizar dados abertos e boletins periódicos para download.
- Permitir que a equipe técnica atualize a base de forma simples, via importação de CSV.
- Respeitar a LGPD, ocultando informações com poucas observações (sigilo estatístico).

**Público beneficiado:**
- Gestores públicos municipais e regionais;
- Pesquisadores e estudantes universitários;
- Organizações da sociedade civil;
- Cidadãos interessados em entender a economia local.

---

## 4. Principais funcionalidades implementadas

### Área pública

| Página | Arquivo | O que oferece |
|---|---|---|
| **Visão Geral** | `index.php` | Cartões de indicadores (estoque de empregos, renda média ponderada pela população, bairro com maior saldo, informalidade, população coberta), renda média por bairro, variação do saldo por setor, alerta de desigualdade territorial e boletins recentes. |
| **Mapa por Bairros** | `paginas/mapa.php` | Filtros por indicador (renda, empregos formais, saldo, informalidade, desemprego jovem), RPA, gênero e período; mapa de densidade por bairro (grade com escala de 5 cores), ranking dos 10 primeiros, painel de detalhes do bairro selecionado e tabela completa. |
| **Setores Econômicos** | `paginas/setores.php` | Admissões e desligamentos por período, composição do emprego formal, renda média por setor e tabela de detalhamento setorial. |
| **Perfil Demográfico** | `paginas/demografia.php` | Renda por gênero e bairro, ocupação e desocupação por faixa etária, distribuição por faixa salarial e bairros com maior desemprego jovem. |
| **Relatórios Trimestrais** | `paginas/relatorios.php` | Lista de boletins publicados, com link para o arquivo e calendário de publicação. |
| **Dados Abertos** | `paginas/dados_abertos.php` | Download dos indicadores em CSV, catálogo de bases, metodologia e nota de privacidade/LGPD. |

### Área técnica (login obrigatório)

| Recurso | Arquivo | O que faz |
|---|---|---|
| **Login e cadastro** | `login.php`, `logout.php` | Entrada por e-mail e senha (hash com `password_hash`) e solicitação de acesso. |
| **Painel administrativo** | `admin/index.php` | Totais de bairros, registros, boletins e downloads; downloads recentes e por formato. |
| **Importar CSV** | `admin/importar.php` | Importa indicadores por bairro (arquivo ou texto colado), com validação linha a linha, relatório de erros e transação (tudo ou nada). |
| **Boletins** | `admin/boletins.php` | Criar, editar, publicar/despublicar e excluir boletins. |
| **Bases de dados** | `admin/bases.php` | Gerenciar o catálogo de bases exibido em Dados Abertos. |
| **Solicitações** | `admin/solicitacoes.php` | Administrador aprova ou recusa novos cadastros e define o papel. |
| **Usuários** | `admin/usuarios.php` | Administrador altera o papel (admin / editor) de quem tem acesso. |

### Regras transversais

- **Controle de acesso por papel:** `admin` (tudo) e `editor` (importa dados, boletins e bases). O primeiro cadastro de um banco sem usuários vira administrador; os demais ficam pendentes até aprovação.
- **LGPD:** registros com menos de 5 observações têm renda e desemprego jovem ocultados ("sob sigilo") no site e no CSV exportado.
- **Segurança básica:** consultas com PDO e *prepared statements*, token CSRF nos formulários, escape de saída (`htmlspecialchars`) e senhas com hash.
- **Registro de downloads** como indicador de uso da plataforma (`api/registrar_download.php`).
- **Layout responsivo** com menu lateral que vira menu retrátil no celular.

---

## 5. Funcionalidades pendentes de implementação

- [ ] **Mapa geográfico real** (Leaflet + GeoJSON) com a divisão territorial dos bairros do Recife. Hoje o mapa é uma grade de bairros coloridos; a página já está preparada para ativar o mapa quando existirem `data/bairros.geojson` e `js/mapa.js`.
- [ ] **Substituir os dados fictícios** por bases reais de RAIS, CAGED e IBGE.
- [ ] **API pública em JSON** (por exemplo, `/api/public/dados`). Atualmente só existe a exportação em CSV.
- [ ] **Upload de arquivos de boletim** (hoje o boletim guarda apenas o link do arquivo).
- [ ] **Leitura da configuração por variáveis de ambiente** (ver [seção 10](#10-configuração-de-variáveis-de-ambiente)).
- [ ] **Recuperação de senha** e troca de senha pelo usuário.
- [ ] **Paginação** das tabelas maiores.
- [ ] **Testes automatizados** (validação da importação de CSV e regras de supressão LGPD).
- [ ] **Publicação (deploy)** em ambiente definitivo e uso de HTTPS.
- [ ] **Hospedar localmente** Chart.js e fontes, para funcionar sem internet.

---

## 6. Tecnologias, frameworks e bibliotecas

| Camada | Tecnologia |
|---|---|
| Front-end | HTML5, CSS3 (`css/estilo.css`), JavaScript puro (`js/app.js`) |
| Gráficos | [Chart.js 4.4.1](https://www.chartjs.org/) via CDN (`js/graficos.js`) |
| Fontes | Google Fonts — Inter e Public Sans |
| Back-end | PHP 7.4+ (sem framework, organizado em `includes/`), PDO |
| Banco de dados | MySQL 8.0 (InnoDB, `utf8mb4`) |
| Ambiente local | Docker Compose (nginx, PHP-FPM, MySQL e phpMyAdmin) ou XAMPP |
| Protótipo inicial | Lovable (protótipo visual, usado como referência de layout) |
| Gestão e versionamento | Trello e Git/GitHub |

> Python e PostgreSQL chegaram a ser avaliados no início do projeto, mas a versão atual usa **PHP + MySQL**.

---

## 7. Arquitetura da solução

Aplicação web em PHP organizada em camadas simples, seguindo o fluxo *página → funções de dados → banco*:

```mermaid
flowchart LR
    U[Cidadão / Gestor / Pesquisador] -->|navegador| P[Páginas públicas<br/>index.php e paginas/]
    T[Equipe técnica] -->|login| A[Área administrativa<br/>admin/]
    P --> D[includes/dados.php<br/>consultas e regras LGPD]
    A --> AU[includes/auth.php<br/>sessão, papéis, CSRF]
    A --> D
    P --> API[api/<br/>CSV e registro de downloads]
    D --> DB[(MySQL<br/>observatorio_recife)]
    AU --> DB
    API --> DB
    P -.CDN.-> C[Chart.js e Google Fonts]
```

### Estrutura de pastas

```
observatorio_recife/
├── index.php                  # Visão Geral
├── login.php / logout.php     # Acesso à área técnica
├── paginas/                   # mapa, setores, demografia, relatórios, dados abertos
├── admin/                     # painel, importar CSV, boletins, bases, solicitações, usuários
├── api/                       # indicadores_csv.php, registrar_download.php
├── includes/                  # auth, dados (consultas), helpers, header, footer
├── config/                    # config.php (parâmetros) e db.php (conexão PDO)
├── css/  js/  img/            # estilo, scripts, logo e favicon
└── database/
    └── observatorio_recife.sql  # estrutura + dados de exemplo
```

### Modelo de dados (MySQL)

| Tabela | Finalidade |
|---|---|
| `bairros` | Bairros do Recife, RPA (1 a 6), população e setor predominante |
| `indicadores_bairro` | Indicadores por bairro, período e gênero (renda, empregos formais, saldo, informalidade, desemprego jovem, nº de observações, fonte). Chave única `(bairro_id, periodo, genero)` e FK para `bairros` |
| `series_setoriais` | Admissões, desligamentos, empregos e renda por setor e período |
| `faixas_etarias` | Ocupação, desocupação e renda por faixa etária |
| `faixas_renda` | Distribuição de pessoas por faixa salarial |
| `recorte_genero` | Renda, participação e informalidade por gênero |
| `boletins` | Boletins publicados (título, período, resumo, link) |
| `bases_dados` | Catálogo das bases abertas |
| `downloads` | Registro de downloads (indicador de uso) |
| `usuarios` | Contas da área técnica, papel e status (`pendente`, `ativo`, `recusado`) |

---

## 8. Pré-requisitos

- **PHP 7.4 ou superior** com as extensões `pdo_mysql` e `mbstring`.
- **MySQL 8.0 ou superior.**
  O dump usa o collation `utf8mb4_0900_ai_ci`, exclusivo do MySQL 8. Com **MariaDB** (padrão do XAMPP), troque esse nome por `utf8mb4_unicode_ci` no arquivo `.sql` antes de importar.
- Servidor web: **Apache** (XAMPP) ou **nginx + PHP-FPM** (Docker).
- Acesso à internet no navegador (Chart.js e fontes vêm de CDN).
- Opcional: **Docker Desktop** (com WSL 2 no Windows) para o ambiente em contêineres.

---

## 9. Instalação, configuração e execução

### Passo 1 — Obter o código

```bash
git clone <URL-DO-REPOSITORIO>
cd observatorio_recife
```

### Opção A — Docker Compose (recomendado)

1. Coloque a pasta do projeto em `app/observatorio_recife`, dentro da pasta do seu `docker-compose.yml`.
2. Suba os contêineres:

   ```bash
   docker compose up -d --build
   ```

3. Crie o banco e importe os dados no **phpMyAdmin** (`http://localhost:8080`, usuário `root`): crie o banco `observatorio_recife`, abra a aba **Importar** e envie `database/observatorio_recife.sql`.
4. Edite `config/config.php` para o ambiente Docker:

   ```php
   define('DB_HOST', 'db');          // nome do serviço MySQL no compose
   define('DB_NAME', 'observatorio_recife');
   define('DB_USER', 'root');         // ou um usuário com acesso ao banco criado
   define('DB_PASS', '<senha-do-mysql>');
   define('BASE_URL', '/observatorio_recife');
   ```

   > O usuário `admin` do compose só tem acesso ao banco `app_db`. Para usá-lo com `observatorio_recife`, conceda a permissão no phpMyAdmin ou use o `root`.

5. Acesse: **http://localhost/observatorio_recife/**

### Opção B — XAMPP (Windows)

1. Instale o XAMPP e inicie **Apache** e **MySQL**.
2. Copie a pasta para `C:\xampp\htdocs\observatorio_recife`.
3. Em `http://localhost/phpmyadmin`, crie o banco `observatorio_recife` e importe `database/observatorio_recife.sql` (lembre do ajuste de collation descrito nos pré-requisitos).
4. Ajuste `config/config.php` (`DB_HOST` como `127.0.0.1`, `DB_USER`, `DB_PASS`).
5. Acesse: **http://localhost/observatorio_recife/**

### Opção C — Servidor Linux

1. Envie a pasta para `/var/www/html/observatorio_recife` (por exemplo, pelo WinSCP).
2. Crie o banco `observatorio_recife` e importe `database/observatorio_recife.sql`.
3. Informe usuário e senha do MySQL em `config/config.php`.
4. Acesse `http://endereco-do-servidor/observatorio_recife/`.

> [!IMPORTANT]
> O valor de `BASE_URL` precisa ser **igual ao nome da pasta** (ex.: `/observatorio_recife`). Se a pasta for renomeada e o valor não for ajustado, o CSS e o JavaScript deixam de carregar.

### Primeiro acesso à área técnica

1. Abra `/login.php`.
2. O dump de exemplo já contém contas de teste. Se você não souber as senhas, apague-as no phpMyAdmin com `DELETE FROM usuarios;`.
3. Clique em **Não tenho acesso - solicitar acesso** e crie a conta: com a tabela `usuarios` vazia, **o primeiro cadastro vira administrador** e entra direto.
4. Os cadastros seguintes ficam **pendentes** até o administrador aprovar em **Solicitações**.

### Importação de CSV

- **Colunas obrigatórias:** `bairro`, `rpa`, `periodo`, `renda_media`, `empregos_formais`.
- **Colunas opcionais:** `populacao`, `genero`, `saldo`, `informalidade`, `desemprego_jovem`, `setor_predominante`, `observacoes` (nº de observações, usado na regra de sigilo).
- **Formato:** RPA de 1 a 6; período como `2025 T1`; gênero `todos`, `homens` ou `mulheres`; separador `,` ou `;`.
- **Limites:** 5 MB e 2000 linhas por carga.
- **Comportamento:** bairros inexistentes são criados; registros já existentes (mesmo bairro, período e gênero) são atualizados.

Exemplo:

```csv
bairro,rpa,populacao,periodo,genero,renda_media,empregos_formais,saldo,informalidade,desemprego_jovem,setor_predominante,observacoes
Boa Viagem,6,122922,2025 T1,todos,5200,48000,320,18.5,12.4,Serviços,150
```

### Produção

Em `config/config.php`, altere `display_errors` para `'0'` antes de publicar.

---

## 10. Configuração de variáveis de ambiente

Atualmente a configuração fica **em constantes no arquivo `config/config.php`**, sem leitura de variáveis de ambiente:

| Constante | Descrição | Exemplo |
|---|---|---|
| `DB_HOST` | Servidor MySQL | `127.0.0.1` (local) ou `db` (Docker) |
| `DB_PORT` | Porta do MySQL | `3306` |
| `DB_NAME` | Nome do banco | `observatorio_recife` |
| `DB_USER` | Usuário do banco | `<usuario>` |
| `DB_PASS` | Senha do banco | `<senha>` |
| `BASE_URL` | Caminho da pasta na URL, sem barra final | `/observatorio_recife` |
| `APP_NOME` | Nome exibido no sistema | `Observatório de Emprego e Renda do Recife` |

> [!WARNING]
> **Nunca publique no GitHub usuário e senha reais do banco.** Antes do commit, deixe valores genéricos em `config/config.php` (ou mantenha o arquivo fora do repositório com `.gitignore`).

---

## 11. Equipe

**Equipe InovandoTech**

| Integrante | Matrícula | Principais contribuições |
|---|---|---|
| Gabriela Micaela Primo dos Santos | 01636751 | Design e layout das telas; área administrativa e upload de arquivos; publicação do código no GitHub |
| Débora Vitória Pereira do Nascimento | 01634436 | Construção do painel público e do mapa interativo |
| Nickolas Mac'Hamilton Renaux Alves | 0165153 | Documentação da ideia e requisitos do protótipo |
| Reinaldo Rodrigues da Silva Neto | 01480460 | Design e layout das telas; criação e estruturação do banco de dados |
| Larah Helloyse Teles de Freitas | 01606559 | Pesquisa e preparação dos dados de exemplo |

> [!NOTE]
> Contribuições baseadas na distribuição de tarefas do quadro Trello da equipe; podem ser ajustadas conforme o projeto avança.

---

## 12. Link do sistema publicado

> **A definir** — o sistema ainda não foi publicado em ambiente definitivo. Link do ambiente de testes: _preencher quando houver_.
