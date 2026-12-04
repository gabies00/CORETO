<?php
require_once __DIR__ . '/helpers.php';


function iniciarSessao(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

function usuarioAtual(): ?array
{
    iniciarSessao();

    if (empty($_SESSION['usuario_id'])) {
        return null;
    }

    return consultaUma("SELECT id, nome, email, papel FROM usuarios WHERE id = ? AND status = 'ativo'", [$_SESSION['usuario_id']]);
}

/** Tenta entrar. Devolve '' se deu certo ou a mensagem de erro para exibir. */
function login(string $email, string $senha): string
{
    $u = consultaUma('SELECT id, senha_hash, status FROM usuarios WHERE email = ?', [mb_strtolower(trim($email))]);

    if (!$u || !password_verify($senha, $u['senha_hash'])) {
        return 'E-mail ou senha incorretos.';
    }

    if ($u['status'] === 'pendente') {
        return 'Seu cadastro ainda aguarda a aprovação de um administrador.';
    }

    if ($u['status'] === 'recusado') {
        return 'Seu pedido de acesso foi recusado. Procure um administrador.';
    }

    iniciarSessao();
    $_SESSION['usuario_id'] = (int) $u['id'];

    return '';
}

function logout(): void
{
    iniciarSessao();
    session_destroy();
}


function exigirLogin(): array
{
    $u = usuarioAtual();

    if (!$u) {
        redireciona('login.php');
    }

    return $u;
}

function podeEditar(?array $u): bool
{
    return $u !== null && in_array($u['papel'], ['admin', 'editor'], true);
}

function ehAdmin(?array $u): bool
{
    return $u !== null && $u['papel'] === 'admin';
}

function exigirEdicao(): array
{
    $u = exigirLogin();

    if (!podeEditar($u)) {
        http_response_code(403);
        echo '<p style="font-family:sans-serif;padding:2rem">Seu acesso é somente leitura. '
            . 'Peça a um administrador para alterar seu papel.</p>';
        exit;
    }

    return $u;
}


function criarUsuario(string $nome, string $email, string $senha): string
{
    $email = mb_strtolower(trim($email));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Informe um e-mail válido.';
    }

    if (mb_strlen($senha) < 8) {
        return 'A senha precisa de ao menos 8 caracteres.';
    }

    $existente = consultaUma('SELECT status FROM usuarios WHERE email = ?', [$email]);

    if ($existente) {
        if ($existente['status'] === 'pendente') {
            return 'Já existe uma solicitação de acesso pendente para este e-mail.';
        }

        if ($existente['status'] === 'recusado') {
            return 'A solicitação de acesso deste e-mail foi recusada. Procure um administrador.';
        }

        return 'Já existe uma conta com este e-mail.';
    }

    // Só o primeiro cadastro do sistema entra direto, como administrador.
    // Todos os outros ficam pendentes até um administrador aprovar.
    $total    = (int) (consultaUma('SELECT COUNT(*) AS t FROM usuarios')['t'] ?? 0);
    $primeiro = $total === 0;

    executa(
        'INSERT INTO usuarios (nome, email, senha_hash, papel, status) VALUES (?,?,?,?,?)',
        [
            mb_substr(trim($nome), 0, 120) ?: 'Sem nome',
            $email,
            password_hash($senha, PASSWORD_DEFAULT),
            $primeiro ? 'admin' : 'editor',
            $primeiro ? 'ativo' : 'pendente',
        ]
    );

    return '';
}