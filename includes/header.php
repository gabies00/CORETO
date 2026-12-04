<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/dados.php';

$usuario         = usuarioAtual();
$paginaAtual     = basename($_SERVER['PHP_SELF']);
$tituloPagina    = $tituloPagina ?? APP_NOME;
$descricaoPagina = $descricaoPagina ?? 'Dados de emprego, renda e desigualdade por bairro do Recife.';

$menu = [
    ['index.php',         'Visão Geral',            '▦'],
    ['paginas/mapa.php',          'Mapa por Bairros',       '◵'],
    ['paginas/setores.php',       'Setores Econômicos',     '⌸'],
    ['paginas/demografia.php',    'Perfil Demográfico',     '☰'],
    ['paginas/relatorios.php',    'Relatórios Trimestrais', '❐'],
    ['paginas/dados_abertos.php', 'Dados Abertos',          '⤓'],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title><?= e($tituloPagina) ?></title>
  <meta name="description" content="<?= e($descricaoPagina) ?>">

  <meta property="og:title" content="<?= e($tituloPagina) ?>">
  <meta property="og:description" content="<?= e($descricaoPagina) ?>">
  <meta property="og:type" content="website">
  <meta property="og:image" content="<?= url('img/logo.jpg') ?>">
  <meta name="twitter:card" content="summary">

  <link rel="icon" href="<?= url('img/favicon.ico') ?>">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Public+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= url('css/estilo.css') ?>">

  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
</head>
<body>

<div class="topbar">
  <button id="abrir-menu" aria-label="Abrir menu">☰</button>
  <img class="logo-mini" src="<?= url('img/logo.jpg') ?>" alt="" width="30" height="30">
  <strong>Observatório de Emprego e Renda do Recife</strong>
</div>

<div class="layout">

  <aside class="sidebar" id="sidebar">
    <div class="marca">
      <img class="logo" src="<?= url('img/logo.jpg') ?>" alt="Logo do Observatório de Emprego e Renda do Recife" width="48" height="48">
      <span>
        <strong>Observatório de Emprego e Renda</strong>
        <span>Prefeitura do Recife</span>
      </span>
    </div>

    <nav>
      <?php foreach ($menu as [$arq, $rot, $ic]): ?>
        <a href="<?= url($arq) ?>" class="<?= $paginaAtual === basename($arq) ? 'ativo' : '' ?>"><span><?= $ic ?></span><?= e($rot) ?></a>
      <?php endforeach; ?>

      <p class="grupo">Área técnica</p>

      <?php if ($usuario): ?>
        <a href="<?= url('admin/index.php') ?>"><span>⚙</span>Painel administrativo</a>
        <a href="<?= url('logout.php') ?>"><span>⏻</span>Sair (<?= e($usuario['papel']) ?>)</a>
      <?php else: ?>
        <a href="<?= url('login.php') ?>"><span>⚙</span>Entrar na área técnica</a>
      <?php endif; ?>
    </nav>

    <p class="rodape">
      Dados harmonizados de RAIS, CAGED, Censo e PNAD Contínua.<br>
      Período mais recente: <strong><?= e(periodoAtual()) ?></strong><br>
      Conformidade com a LGPD (Lei nº 13.709/2018).
    </p>
  </aside>

  <main class="conteudo">