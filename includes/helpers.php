<?php
require_once __DIR__ . '/../config/db.php';


function e(?string $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

function url(string $caminho = ''): string
{
    return BASE_URL . '/' . ltrim($caminho, '/');
}

/** Redireciona e encerra. */
function redireciona(string $caminho): void
{
    header('Location: ' . url($caminho));
    exit;
}


function reais($valor): string
{
    if ($valor === null || $valor === '') {
        return '—';
    }

    return 'R$ ' . number_format((float) $valor, 0, ',', '.');
}

function numero($valor, int $dec = 0): string
{
    if ($valor === null || $valor === '') {
        return '—';
    }

    return number_format((float) $valor, $dec, ',', '.');
}

function pct($valor, int $dec = 1): string
{
    if ($valor === null || $valor === '') {
        return '—';
    }

    return number_format((float) $valor, $dec, ',', '.') . '%';
}

function comSinal($valor): string
{
    $v = (float) $valor;

    return ($v > 0 ? '+' : '') . numero($v);
}


/** Token CSRF simples para os formulários administrativos. */
function csrfToken(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }

    return $_SESSION['csrf'];
}

function csrfCampo(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrfToken()) . '">';
}

function csrfValido(): bool
{
    return isset($_POST['csrf']) && hash_equals(csrfToken(), (string) $_POST['csrf']);
}


/** Registra um download/acesso a recurso (indicador de sucesso da plataforma). */
function registrarDownload(string $recurso, string $tipo): void
{
    executa(
        'INSERT INTO downloads (recurso, tipo) VALUES (?, ?)',
        [mb_substr($recurso, 0, 180), mb_substr($tipo, 0, 20)]
    );
}


/** Escala coroplética (5 níveis) usada no mapa e nos rankings. */
function nivelCor(float $valor, float $min, float $max, bool $invertido = false): int
{
    if ($max <= $min) {
        return 3;
    }

    $p = ($valor - $min) / ($max - $min);

    if ($invertido) {
        $p = 1 - $p;
    }

    return max(1, min(5, (int) ceil($p * 5)));
}