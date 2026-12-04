<?php
require_once __DIR__ . '/includes/auth.php';

$modo = ($_GET['modo'] ?? 'entrar') === 'criar' ? 'criar' : 'entrar';
$erro = '';
$ok = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValido()) {
        $erro = 'Sessão expirada. Tente novamente.';
    } elseif ($modo === 'entrar') {
        $erro = login($_POST['email'] ?? '', $_POST['senha'] ?? '');
        if ($erro === '') {
            redireciona('admin/index.php');
        }
    } else {
        $erro = criarUsuario($_POST['nome'] ?? '', $_POST['email'] ?? '', $_POST['senha'] ?? '');
        if ($erro === '') {
            // Só o primeiro cadastro do sistema (administrador) entra direto.
            if (login($_POST['email'], $_POST['senha']) === '') {
                redireciona('admin/index.php');
            }
            $ok   = 'Solicitação enviada! Um administrador vai analisar seu pedido. Você poderá entrar assim que ele for aprovado.';
            $modo = 'entrar';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Acesso técnico | Observatório de Emprego e Renda do Recife</title>
  <meta name="description" content="Área técnica do Observatório para importar bases, publicar boletins e gerenciar indicadores.">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Public+Sans:wght@700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('css/estilo.css') ?>">
  <link rel="icon" href="<?= url('img/favicon.ico') ?>">
</head>
<body>
  <div class="login-wrap">
    <div class="card login-card">

      <div class="login-topo">
      <img class="logo" src="<?= url('img/logo.jpg') ?>" width="68" height="68" alt="Logo do Observatório de Emprego e Renda do Recife">
        <strong>Observatório de Emprego e Renda</strong>
        <span>Recife</span>
      </div>

      <div class="login-corpo">
        <p class="eyebrow">Área técnica</p>
        <h1 style="font-size:24px;margin-top:6px"><?= $modo === 'entrar' ? 'Entrar no Observatório' : 'Solicitar acesso técnico' ?></h1>
        <p class="small muted">Gestores públicos e pesquisadores autorizados importam bases, publicam boletins e acompanham o uso dos dados.</p>

        <?php if ($erro): ?>
          <div class="aviso erro"><?= e($erro) ?></div>
        <?php endif; ?>

        <?php if ($ok): ?>
          <div class="aviso ok"><?= e($ok) ?></div>
        <?php endif; ?>

        <?php if ($modo === 'criar'): ?>
          <p class="small muted">Seu pedido será analisado por um administrador antes da liberação do acesso.</p>
        <?php endif; ?>

        <form method="post" class="mt">
          <?= csrfCampo() ?>

          <?php if ($modo === 'criar'): ?>
            <div class="campo">
              <label for="nome">Nome</label>
              <input id="nome" name="nome" maxlength="120" required>
            </div>
          <?php endif; ?>

          <div class="campo">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" maxlength="180" required>
          </div>

          <div class="campo">
            <label for="senha">Senha</label>
            <input id="senha" name="senha" type="password" minlength="8" maxlength="72" required>
          </div>

          <button class="btn" style="width:100%"><?= $modo === 'entrar' ? 'Entrar' : 'Solicitar acesso' ?></button>
        </form>

        <p class="small" style="text-align:center;margin-top:18px">
          <?php if ($modo === 'entrar'): ?>
            <a href="?modo=criar" style="text-decoration:underline">Não tenho acesso - solicitar acesso</a>
          <?php else: ?>
            <a href="?modo=entrar" style="text-decoration:underline">Já tenho acesso - entrar</a>
          <?php endif; ?>
        </p>

        <p class="small" style="text-align:center">
          <a href="<?= url('index.php') ?>" class="muted">← Voltar ao painel público</a>
        </p>
      </div>

    </div>
  </div>
</body>
</html>