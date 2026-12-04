<?php
require_once __DIR__ . '/config.php';

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo '<h1 style="font-family:sans-serif">Não foi possível conectar ao banco</h1>';
        echo '<p style="font-family:sans-serif">Verifique se o MySQL está ligado e se o arquivo '
            . '<code>config/config.php</code> tem os dados corretos.<br>Detalhe: '
            . htmlspecialchars($e->getMessage()) . '</p>';
        exit;
    }
    return $pdo;
}

//Executa uma consulta e devolve todas as linhas. 
function consulta(string $sql, array $params = []): array
{
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st->fetchAll();
}

//Executa uma consulta e devolve a primeira linha (ou null).
function consultaUma(string $sql, array $params = []): ?array
{
    $st = db()->prepare($sql);
    $st->execute($params);
    $linha = $st->fetch();
    return $linha === false ? null : $linha;
}

//Executa comando de escrita e devolve nº de linhas afetadas. 
function executa(string $sql, array $params = []): int
{
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st->rowCount();
}
