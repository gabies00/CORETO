<?php
require_once __DIR__ . '/../includes/dados.php';

$tituloPagina = 'Dados Abertos | Observatório Recife';
$descricaoPagina = 'Baixe as bases anonimizadas de emprego e renda do Recife em formatos abertos, com metodologia e conformidade à LGPD.';
require_once __DIR__ . '/../includes/header.php';

$bases = basesDados();
?>
<div class="page-header">
  <div>
    <p class="eyebrow">Transparência</p>
    <h1>Dados Abertos</h1>
    <p>Bases estruturadas, anonimizadas e documentadas para gestores, pesquisadores e sociedade civil.</p>
  </div>
  <a class="btn" href="<?= url('api/indicadores_csv.php') ?>">Baixar indicadores (CSV)</a>
</div>

<div class="grid g2">
  <?php foreach ($bases as $b): ?>
    <div class="card panel" style="display:flex;gap:14px;align-items:center">
      <span style="width:52px;height:52px;border-radius:9px;background:var(--surface-muted);display:grid;place-items:center;font-weight:800;font-size:12px">
        <?= e($b['formato']) ?>
      </span>

      <div style="flex:1">
        <strong style="font-size:14px"><?= e($b['nome']) ?></strong>
        <p class="small muted" style="margin:2px 0">
          <?= e($b['tamanho'] ?? '—') ?> · Atualizado em <?= e($b['atualizacao'] ?? '—') ?>
        </p>
        <?php if ($b['orgao']): ?>
          <p class="small muted" style="margin:0"><?= e($b['orgao']) ?></p>
        <?php endif; ?>
      </div>

      <?php if ($b['url']): ?>
        <a class="btn mini"
           target="_blank"
           rel="noopener"
           href="<?= e($b['url']) ?>"
           data-download="<?= e($b['nome']) ?>"
           data-tipo="<?= e(strtolower($b['formato'])) ?>"
           data-endpoint="<?= url('api/registrar_download.php') ?>">Baixar</a>
      <?php else: ?>
        <span class="tag">Em breve</span>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>

  <?php if (!$bases): ?>
    <p class="muted">Nenhuma base publicada até o momento.</p>
  <?php endif; ?>
</div>

<div class="grid g2 mt">
  <section class="card panel">
    <h2>Metodologia</h2>
    <p class="small muted">
      Os indicadores são construídos a partir de registros administrativos (RAIS e CAGED) e de pesquisas domiciliares (Censo e PNAD Contínua), harmonizados para a malha de bairros e RPAs do Recife. Séries com quebra metodológica são sinalizadas no dicionário de variáveis.
    </p>
  </section>

  <section class="card panel">
    <h2>Privacidade e LGPD</h2>
    <p class="small muted">
      Nenhum microdado identificável é publicado. Células com menos de 5 observações são suprimidas para impedir reidentificação em escalas geográficas pequenas, conforme a Lei nº 13.709/2018.
    </p>
  </section>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>