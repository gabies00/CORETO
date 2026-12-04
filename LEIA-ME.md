# Observatório de Emprego e Renda do Recife - versão PHP + MySQL

Este arquivo é o guia rápido para rodar o sistema. A descrição completa do projeto está no `README.md`.

## O que vem na pasta
- `index.php` - Visão Geral
- `paginas/mapa.php` - Mapa por Bairros (filtros de indicador, RPA, gênero e período)
- `paginas/setores.php` - Setores Econômicos (gráficos)
- `paginas/demografia.php` - Perfil Demográfico (gênero, idade, faixa salarial)
- `paginas/relatorios.php` - Relatórios Trimestrais
- `paginas/dados_abertos.php` - Dados Abertos + download CSV
- `login.php` / `logout.php` - Acesso à área técnica
- `admin/` - Painel, importação de CSV, boletins, bases, solicitações de acesso e usuários
- `api/` - Exportação CSV e registro de downloads
- `includes/` - Autenticação, consultas ao banco, funções auxiliares, header e footer
- `config/` - Configuração do sistema (`config.php`) e conexão com o banco (`db.php`)
- `css/` e `js/` - Estilo e JavaScript (gráficos com Chart.js)
- `img/` - Logo e favicon
- `database/observatorio_recife.sql` - Banco completo com dados de exemplo

## Requisitos
- PHP 7.4 ou superior, com `pdo_mysql` e `mbstring`.
- MySQL 8.0 ou superior.
- Se usar MariaDB (o padrão do XAMPP), abra `database/observatorio_recife.sql` e troque `utf8mb4_0900_ai_ci` por `utf8mb4_unicode_ci` antes de importar. Sem isso dá erro de collation.

## Como rodar (XAMPP)
1. Instale o XAMPP e ligue o Apache e o MySQL.
2. Copie a pasta `observatorio_recife` para `C:\xampp\htdocs\`.
3. Abra `http://localhost/phpmyadmin`, crie o banco `observatorio_recife`, vá na aba Importar, escolha `database/observatorio_recife.sql` e execute.
4. Acesse `http://localhost/observatorio_recife/`.

Antes de abrir o site, copie `config/config.example.php` para `config/config.php`. Se o MySQL tiver senha ou a pasta tiver outro nome, ajuste nele (`DB_USER`, `DB_PASS` e `BASE_URL`).

## Como rodar (Docker Compose)
1. Deixe a pasta do projeto em `app/observatorio_recife` e rode `docker compose up -d --build`.
2. No phpMyAdmin (`http://localhost:8080`), crie o banco `observatorio_recife` e importe `database/observatorio_recife.sql`.
3. Copie `config/config.example.php` para `config/config.php` e use `DB_HOST` = `db` (nome do serviço do MySQL no compose, não `127.0.0.1`) e um usuário com acesso ao banco, como o `root`.
4. Acesse `http://localhost/observatorio_recife/`.

## Como rodar (servidor Linux)
1. Envie a pasta para `/var/www/html/observatorio_recife` (por exemplo, pelo WinSCP).
2. Crie o banco `observatorio_recife` e importe `database/observatorio_recife.sql`.
3. Copie `config/config.example.php` para `config/config.php` e coloque o usuário e a senha do MySQL.
4. Acesse `http://endereco-do-servidor/observatorio_recife/`.

Atenção: o `BASE_URL` em `config/config.php` precisa ser igual ao nome da pasta (ex.: `/observatorio_recife`). Se você renomear a pasta e não ajustar esse valor, o CSS e o JavaScript deixam de carregar.

## Acesso à área técnica
- Em `login.php`, clique em "Não tenho acesso - solicitar acesso" e crie uma conta (senha com no mínimo 8 caracteres).
- O banco de exemplo não traz usuários, então o primeiro cadastro vira administrador e entra direto.
- Os demais cadastros ficam pendentes: o administrador aceita ou recusa (e pode torná-lo administrador) em Solicitações.
- Existem dois papéis: Administrador e Usuário (editor).

## Importar CSV
- Colunas obrigatórias: `bairro`, `rpa`, `periodo`, `renda_media`, `empregos_formais`.
- Colunas opcionais: `populacao`, `genero`, `saldo`, `informalidade`, `desemprego_jovem`, `setor_predominante`, `observacoes`.
- RPA de 1 a 6; período no formato `2025 T1`; gênero `todos`, `homens` ou `mulheres`.
- Máximo de 5 MB e 2000 linhas por carga. Bairros novos são criados e os registros do mesmo bairro, período e gênero são atualizados.

## Observações
- Os números são ilustrativos. Para usar dados reais, importe um CSV em Importar CSV.
- Linhas com menos de 5 observações são escondidas automaticamente (LGPD).
- O mapa aparece como grade de bairros. Para ativar o mapa geográfico (Leaflet), adicione `data/bairros.geojson` e `js/mapa.js`.
- Os gráficos e as fontes vêm de CDN, então é preciso ter internet.
- Em produção, troque `display_errors` para `'0'` em `config/config.php`.
- O `config/config.php` fica fora do Git (`.gitignore`). Só o `config.example.php` vai para o repositório.
