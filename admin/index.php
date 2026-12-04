<?php
$tituloAdmin = 'Painel administrativo';
require __DIR__ . '/layout.php';

$cont = fn($t) => (int) consultaUma("SELECT COUNT(*) t FROM $t")['t'];
$downloads = consulta('SELECT recurso, tipo, criado_em FROM downloads ORDER BY id DESC LIMIT 12');
$porTipo = consulta('SELECT tipo, COUNT(*) t FROM downloads GROUP BY tipo ORDER BY t DESC');
?>
<div class="grid g4">
  <div class="card indicador neutra"><p class="rotulo">Bairros</p><p class="valor"><?= $cont('bairros') ?></p></div>
  <div class="card indicador neutra"><p class="rotulo">Registros de indicadores</p><p class="valor"><?= $cont('indicadores_bairro') ?></p><p class="variacao">Período mais recente: <?= e(periodoAtual()) ?></p></div>
  <div class="card indicador neutra"><p class="rotulo">Boletins</p><p class="valor"><?= $cont('boletins') ?></p></div>
  <div class="card indicador alta"><p class="rotulo">Downloads totais</p><p class="valor"><?= $cont('downloads') ?></p><p class="variacao">Indicador de sucesso</p></div>
</div>
<div class="grid g2 mt">
  <section class="card panel">
    <h2>Downloads recentes</h2>
    <table>
      <thead><tr><th>Recurso</th><th>Tipo</th><th class="num">Quando</th></tr></thead>
      <?php foreach ($downloads as $d): ?>
        <tr><td><?= e($d['recurso']) ?></td><td><span class="tag"><?= e($d['tipo']) ?></span></td><td class="num small"><?= e(date('d/m/Y H:i', strtotime($d['criado_em']))) ?></td></tr>
      <?php endforeach; ?>
      <?php if (!$downloads): ?><tr><td colspan="3" class="muted small">Nenhum download ainda.</td></tr><?php endif; ?>
    </table>
  </section>
  <section class="card panel">
    <h2>Downloads por formato</h2>
    <table>
      <?php foreach ($porTipo as $p): ?><tr><td><?= e(strtoupper($p['tipo'])) ?></td><td class="num"><?= (int) $p['t'] ?></td></tr><?php endforeach; ?>
    </table>
    <p class="rodape">Use estes números no relatório de impacto do Observatório.</p>
  </section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
