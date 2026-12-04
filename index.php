<?php
require_once __DIR__ . '/includes/dados.php';

$tituloPagina = 'Visão Geral | Observatório de Emprego e Renda do Recife';
$descricaoPagina = 'Panorama do mercado de trabalho e da renda no Recife: estoque de empregos, renda média, informalidade e desigualdade por bairro.';
require_once __DIR__ . '/includes/header.php';

$indicadores = indicadoresCidade();
$lista = bairros();
$variacao = variacaoSetorial();
$ultimos = array_slice(boletins(), 0, 3);

$rendas = array_values(array_filter(array_map(fn($b) => $b['renda_media'] !== null ? (float) $b['renda_media'] : null, $lista)));
$minRenda = $rendas ? min($rendas) : 0;
$maxRenda = $rendas ? max($rendas) : 1;

$ordenadoRenda = $lista;
usort($ordenadoRenda, fn($a, $b) => (float) $b['renda_media'] <=> (float) $a['renda_media']);
$maiores = array_slice($ordenadoRenda, 0, 3);
$menores = array_slice(array_reverse($ordenadoRenda), 0, 3);
$razao = ($menores[0]['renda_media'] ?? 0) > 0 ? ($maiores[0]['renda_media'] / $menores[0]['renda_media']) : 0;
?>
<div class="page-header">
  <div>
    <p class="eyebrow">Painel público · Período <?= e(periodoAtual()) ?></p>
    <h1>Visão Geral do Emprego e da Renda</h1>
    <p>Base de evidências para o desenho de políticas públicas de desenvolvimento econômico
       e redução das desigualdades territoriais no Recife.</p>
  </div>
  <a class="btn" href="<?= url('api/indicadores_csv.php') ?>">Baixar indicadores (CSV)</a>
</div>

<div class="grid g5">
  <?php foreach ($indicadores as $i): ?>
    <div class="card indicador <?= e($i['tendencia']) ?>">
      <p class="rotulo"><?= e($i['rotulo']) ?></p>
      <p class="valor"><?= e($i['valor']) ?></p>
      <p class="variacao"><?= e($i['variacao']) ?></p>
    </div>
  <?php endforeach; ?>
</div>

<div class="grid g2 mt">
  <section class="card panel span2">
    <h2>Renda média do trabalho por bairro</h2>
    <div class="mapa-grid">
      <?php foreach ($lista as $b):
        $n = $b['renda_media'] !== null ? nivelCor((float) $b['renda_media'], $minRenda, $maxRenda) : 1; ?>
        <a class="mapa-celula n<?= $n ?>" href="<?= url('paginas/mapa.php?bairro=' . (int) $b['id']) ?>">
          <span class="n"><?= e($b['nome']) ?></span>
          <span class="v"><?= $b['suprimido'] ? 'sob sigilo' : reais($b['renda_media']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
    <div class="legenda">
      <span>Menor renda</span>
      <i class="n1"></i><i class="n2"></i><i class="n3"></i><i class="n4"></i><i class="n5"></i>
      <span>Maior renda</span>
    </div>
    <p class="rodape">Clique em um bairro para abrir o detalhamento no mapa interativo.</p>
  </section>

  <section class="card panel">
    <h2>Variação do saldo por setor</h2>
    <?php foreach ($variacao as $v): ?>
      <div style="margin-bottom:14px">
        <div style="display:flex;justify-content:space-between;font-size:13px">
          <span><?= e($v['setor']) ?></span>
          <strong style="color:<?= $v['variacao'] >= 0 ? 'var(--success)' : 'var(--danger)' ?>">
            <?= ($v['variacao'] >= 0 ? '+' : '') . numero($v['variacao'], 1) ?>%
          </strong>
        </div>
        <div class="barra <?= $v['variacao'] >= 0 ? '' : 'danger' ?>">
          <span style="width:<?= min(100, abs($v['variacao'])) ?>%"></span>
        </div>
        <p class="small muted" style="margin:4px 0 0">Participação no emprego formal: <?= pct($v['peso']) ?></p>
      </div>
    <?php endforeach; ?>
    <p class="rodape">Comparação entre o primeiro e o último período das séries CAGED.</p>
  </section>

  <section class="card panel">
    <h2>Alerta de desigualdade territorial</h2>
    <div class="aviso info">
      A renda média do bairro de maior rendimento é <strong><?= numero($razao, 1) ?>×</strong>
      a do bairro de menor rendimento monitorado.
    </div>
    <table>
      <tr>
        <th>Maiores rendas</th>
        <th class="num">Renda</th>
      </tr>
      <?php foreach ($maiores as $b): ?>
        <tr>
          <td><?= e($b['nome']) ?> <span class="tag">RPA <?= (int) $b['rpa'] ?></span></td>
          <td class="num"><?= reais($b['renda_media']) ?></td>
        </tr>
      <?php endforeach; ?>

      <tr>
        <th>Menores rendas</th>
        <th class="num">Renda</th>
      </tr>
      <?php foreach ($menores as $b): ?>
        <tr>
          <td><?= e($b['nome']) ?> <span class="tag">RPA <?= (int) $b['rpa'] ?></span></td>
          <td class="num"><?= reais($b['renda_media']) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
    <p class="rodape">Indicador-chave para priorização de programas de qualificação e renda.</p>
  </section>

  <section class="card panel span2">
    <h2>Boletins recentes</h2>
    <div class="grid g3">
      <?php foreach ($ultimos as $b): ?>
        <article class="card panel">
          <p class="eyebrow"><?= e($b['periodo']) ?></p>
          <h3 style="font-size:14px;margin-top:6px"><?= e($b['titulo']) ?></h3>
          <p class="small muted"><?= e(mb_strimwidth((string) $b['resumo'], 0, 150, '…')) ?></p>
          <a class="btn sec mini" href="<?= url('paginas/relatorios.php') ?>">Ver boletim</a>
        </article>
      <?php endforeach; ?>

      <?php if (!$ultimos): ?>
        <p class="muted small">Nenhum boletim publicado ainda.</p>
      <?php endif; ?>
    </div>
  </section>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>