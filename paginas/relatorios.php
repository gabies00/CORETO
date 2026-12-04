<?php
require_once __DIR__ . '/../includes/dados.php';

$tituloPagina    = 'Relatórios Trimestrais | Observatório Recife';
$descricaoPagina = 'Boletins e relatórios analíticos periódicos sobre emprego, renda e desigualdade no Recife.';

require_once __DIR__ . '/../includes/header.php';

$lista = boletins();
?>

<div class="page-header">
  <div>
    <p class="eyebrow">Publicações</p>
    <h1>Relatórios Trimestrais</h1>
    <p>Publicações analíticas produzidas pela equipe técnica e por parcerias com universidades.</p>
  </div>
</div>

<div class="grid g2">
  <?php foreach ($lista as $b): ?>
    <article class="card panel" style="display:flex;flex-direction:column">
      <p class="eyebrow"><?= e($b['periodo']) ?></p>
      <h2 style="font-size:17px;margin-top:6px"><?= e($b['titulo']) ?></h2>
      <p class="small muted" style="flex:1"><?= e($b['resumo']) ?></p>

      <div style="display:flex;justify-content:space-between;align-items:center">
        <span class="small muted"><?= e($b['arquivo_info'] ?? '—') ?></span>

        <?php if ($b['arquivo_url']): ?>
          <a class="btn mini" target="_blank" rel="noopener" href="<?= e($b['arquivo_url']) ?>"
             data-download="<?= e($b['titulo']) ?>" data-tipo="pdf" data-endpoint="<?= url('api/registrar_download.php') ?>">Baixar boletim</a>
        <?php else: ?>
          <span class="tag">Arquivo em breve</span>
        <?php endif; ?>
      </div>
    </article>
  <?php endforeach; ?>

  <?php if (!$lista): ?>
    <p class="muted">Nenhum boletim publicado até o momento.</p>
  <?php endif; ?>
</div>

<section class="card panel mt">
  <h2>Calendário de publicação</h2>
  <table>
    <tr><td>Boletim de emprego formal (CAGED)</td>                <td class="num muted">Trimestral</td></tr>
    <tr><td>Boletim de renda e desigualdade</td>                  <td class="num muted">Semestral</td></tr>
    <tr><td>Estudos temáticos com universidades parceiras</td>    <td class="num muted">Anual</td></tr>
  </table>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>