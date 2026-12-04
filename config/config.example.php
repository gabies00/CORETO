<?php
/**
 * Exemplo de configuração.
 * Copie este arquivo para config.php e preencha com os dados do seu ambiente.
 * O config.php não vai para o Git (está no .gitignore).
 */

define('DB_HOST', '127.0.0.1');   // no Docker use o nome do serviço do MySQL, ex.: db
define('DB_NAME', 'observatorio_recife');
define('DB_USER', 'seu_usuario');
define('DB_PASS', 'sua_senha');
define('DB_PORT', 3306);

// Caminho da pasta do projeto na URL, SEM barra no final (usado nos links).
define('BASE_URL', '/observatorio_recife');

define('APP_NOME', 'Observatório de Emprego e Renda do Recife');

date_default_timezone_set('America/Recife');
mb_internal_encoding('UTF-8');

// Em produção, troque para '0'.
ini_set('display_errors', '1');
error_reporting(E_ALL);
