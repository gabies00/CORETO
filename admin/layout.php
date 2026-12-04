<?php
/** Cabeçalho comum da área administrativa. Defina $tituloAdmin antes de incluir. */
require_once __DIR__ . '/../includes/auth.php';
$usuario = exigirLogin();
$tituloPagina = ($tituloAdmin ?? 'Painel') . ' | Área técnica — Observatório Recife';
require_once __DIR__ . '/../includes/header.php';

$abas = [
    'index.php' => 'Resumo',
    'importar.php' => 'Importar CSV',
    'boletins.php' => 'Boletins',
    'bases.php' => 'Bases de dados',
    'solicitacoes.php' => 'Solicitações',
    'usuarios.php' => 'Usuários',
];

// Nº de pedidos de acesso aguardando decisão (só administradores veem).
$pendentes = ehAdmin($usuario)
    ? (int) (consultaUma("SELECT COUNT(*) AS t FROM usuarios WHERE status = 'pendente'")['t'] ?? 0)
    : 0;
?>
<div class="page-header">
  <div>
    <p class="eyebrow">Área técnica · <?= e($usuario['nome']) ?> (<?= e($usuario['papel']) ?>)</p>
    <h1><?= e($tituloAdmin ?? 'Painel') ?></h1>
  </div>
  <div class="linha-botoes">
    <?php foreach ($abas as $arq => $rot):
      if (in_array($arq, ['usuarios.php', 'solicitacoes.php'], true) && !ehAdmin($usuario)) continue; ?>
      <a class="btn <?= basename($_SERVER['PHP_SELF']) === $arq ? '' : 'sec' ?> mini" href="<?= url('admin/' . $arq) ?>"><?= e($rot) ?><?= $arq === 'solicitacoes.php' && $pendentes ? ' (' . $pendentes . ')' : '' ?></a>
    <?php endforeach; ?>
  </div>
</div>
<?php if (!podeEditar($usuario)): ?>
  <div class="aviso info">Seu acesso é <strong>somente leitura</strong>. Um administrador pode liberar a edição em “Usuários”.</div>
<?php endif; ?>
<?php if (!empty($_SESSION['flash'])): ?>
  <div class="aviso <?= e($_SESSION['flash'][0]) ?>"><?= e($_SESSION['flash'][1]) ?></div>
  <?php unset($_SESSION['flash']); ?>
<?php endif; ?>
