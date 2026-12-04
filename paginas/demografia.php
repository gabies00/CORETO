<?php
require_once __DIR__ . '/../includes/dados.php';

$tituloPagina = 'Perfil Demográfico | Observatório Recife';
$descricaoPagina = 'Renda e ocupação por gênero, faixa etária e faixa salarial no Recife, com foco no desemprego jovem.';
require_once __DIR__ . '/../includes/header.php';

$genero = recorteGenero();
$etarias = faixasEtarias();
$faixas = faixasRenda();
$porGenero = rendaPorGenero();
$lista = bairros();
usort($lista, fn($a, $b) => (float) $b['desemprego_jovem'] <=> (float) $a['desemprego_jovem']);
$jovem = array_slice($lista, 0, 5);

$h = $genero[0] ?? null;
$m = $genero[1] ?? null;
$gap = ($h && $m && $h['renda_media'] > 0) ? (1 - $m['renda_media'] / $h['renda_media']) * 100 : 0;
?>
<div class="page-header">
  <div>
    <p class="eyebrow">Pessoas</p>
    <h1>Perfil Demográfico</h1>
    <p>Recortes por gênero, idade e faixa de renda para orientar políticas de inclusão produtiva.</p>
  </div>
</div>

<div class="grid g4">
  <?php foreach ($genero as $g): ?>
    <div class="card indicador neutra">
      <p class="rotulo">Renda média — <?= e($g['grupo']) ?></p>
      <p class="valor"><?= reais($g['renda_media']) ?></p>
      <p class="variacao">Participação: <?= pct($g['participacao']) ?></p>
    </div>
  <?php endforeach; ?>

  <div class="card indicador baixa">
    <p class="rotulo">Diferença salarial de gênero</p>
    <p class="valor"><?= pct($gap) ?></p>
    <p class="variacao">Mulheres recebem menos</p>
  </div>

  <div class="card indicador baixa">
    <p class="rotulo">Informalidade feminina</p>
    <p class="valor"><?= pct($m['informalidade'] ?? null) ?></p>
    <p class="variacao">Homens: <?= pct($h['informalidade'] ?? null) ?></p>
  </div>
</div>

<div class="grid g2 mt">
  <section class="card panel span2">
    <h2>Renda média por gênero e bairro</h2>
    <div style="height:320px"><canvas id="grafico-genero"></canvas></div>
  </section>

  <section class="card panel">
    <h2>Ocupação e desocupação por faixa etária</h2>
    <div style="height:280px"><canvas id="grafico-faixas-etarias"></canvas></div>
  </section>

  <section class="card panel">
    <h2>Distribuição por faixa salarial</h2>
    <div style="height:280px"><canvas id="grafico-faixas-renda"></canvas></div>
    <p class="rodape">SM = salário mínimo.</p>
  </section>

  <section class="card panel">
    <h2>Bairros com maior desemprego jovem</h2>
    <?php foreach ($jovem as $b): ?>
      <div style="margin-bottom:12px">
        <div style="display:flex;justify-content:space-between;font-size:13px">
          <span><?= e($b['nome']) ?></span>
          <strong><?= pct($b['desemprego_jovem']) ?></strong>
        </div>
        <div class="barra danger">
          <span style="width:<?= min(100, (float) $b['desemprego_jovem'] * 2.5) ?>%"></span>
        </div>
      </div>
    <?php endforeach; ?>
    <p class="rodape">Faixa de 18 a 24 anos.</p>
  </section>

  <section class="card panel">
    <h2>Tabela por faixa etária</h2>
    <table>
      <thead>
        <tr>
          <th>Faixa</th>
          <th class="num">Ocupação</th>
          <th class="num">Desocupação</th>
          <th class="num">Renda</th>
        </tr>
      </thead>
      <?php foreach ($etarias as $f): ?>
        <tr>
          <td><?= e($f['faixa']) ?></td>
          <td class="num"><?= pct($f['ocupacao']) ?></td>
          <td class="num"><?= pct($f['desocupacao']) ?></td>
          <td class="num"><?= reais($f['renda_media']) ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  </section>
</div>

<script>
window.GRAFICOS = {
  genero: <?= json_encode($porGenero, JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK) ?>,
  faixasEtarias: <?= json_encode($etarias, JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK) ?>,
  faixasRenda: <?= json_encode($faixas, JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK) ?>
};
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>