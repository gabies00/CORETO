<?php
require_once __DIR__ . '/../includes/dados.php';

$tituloPagina    = 'Setores Econômicos | Observatório Recife';
$descricaoPagina = 'Admissões, desligamentos, composição do emprego formal e renda média por setor de atividade no Recife.';

require_once __DIR__ . '/../includes/header.php';

$composicao    = composicaoSetorial();
$evolucao      = evolucaoEmprego();
$ultimo        = end($evolucao) ?: ['admissoes' => 0, 'desligamentos' => 0, 'periodo' => '—'];
$totalEmpregos = array_sum(array_column($composicao, 'empregos'));
?>

<div class="page-header">
  <div>
    <p class="eyebrow">Atividade econômica</p>
    <h1>Setores Econômicos</h1>
    <p>Dinâmica do emprego formal por setor de atividade, com base nas séries do CAGED e da RAIS.</p>
  </div>
</div>

<div class="grid g4">
  <div class="card indicador neutra">
    <p class="rotulo">Empregos formais</p>
    <p class="valor"><?= numero($totalEmpregos) ?></p>
    <p class="variacao">Soma dos setores</p>
  </div>

  <div class="card indicador alta">
    <p class="rotulo">Admissões</p>
    <p class="valor"><?= numero($ultimo['admissoes']) ?></p>
    <p class="variacao"><?= e($ultimo['periodo']) ?></p>
  </div>

  <div class="card indicador baixa">
    <p class="rotulo">Desligamentos</p>
    <p class="valor"><?= numero($ultimo['desligamentos']) ?></p>
    <p class="variacao"><?= e($ultimo['periodo']) ?></p>
  </div>

  <div class="card indicador alta">
    <p class="rotulo">Saldo</p>
    <p class="valor"><?= comSinal($ultimo['admissoes'] - $ultimo['desligamentos']) ?></p>
    <p class="variacao">Admissões − desligamentos</p>
  </div>
</div>

<div class="grid g2 mt">
  <section class="card panel span2">
    <h2>Admissões e desligamentos por período</h2>
    <div style="height:300px"><canvas id="grafico-evolucao"></canvas></div>
    <p class="rodape">Fonte: CAGED (soma de todos os setores).</p>
  </section>

  <section class="card panel">
    <h2>Composição do emprego formal</h2>
    <div style="height:280px"><canvas id="grafico-composicao"></canvas></div>
  </section>

  <section class="card panel">
    <h2>Renda média por setor</h2>
    <div style="height:280px"><canvas id="grafico-renda-setor"></canvas></div>
  </section>

  <section class="card panel span2">
    <h2>Detalhamento setorial</h2>

    <div class="tabela-wrap">
      <table>
        <thead>
          <tr>
            <th>Setor</th>
            <th class="num">Participação</th>
            <th class="num">Empregos</th>
            <th class="num">Renda média</th>
            <th class="num">Saldo</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($composicao as $s): ?>
            <tr>
              <td><?= e($s['setor']) ?></td>
              <td class="num"><?= pct($s['participacao']) ?></td>
              <td class="num"><?= numero($s['empregos']) ?></td>
              <td class="num"><?= reais($s['renda_media']) ?></td>
              <td class="num"><?= comSinal($s['saldo']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<script>
  window.GRAFICOS = {
    evolucao: <?= json_encode($evolucao, JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK) ?>,
    composicao: <?= json_encode($composicao, JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK) ?>
  };
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>