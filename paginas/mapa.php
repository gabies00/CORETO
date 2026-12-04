<?php
require_once __DIR__ . '/../includes/dados.php';

$tituloPagina    = 'Mapa por Bairros | Observatório Recife';
$descricaoPagina = 'Compare renda, empregos formais, informalidade e desemprego jovem entre os bairros e RPAs do Recife.';

require_once __DIR__ . '/../includes/header.php';

function formatarIndicador(string $campo, $valor): string
{
    if ($valor === null) {
        return 'sob sigilo';
    }

    switch ($campo) {
        case 'renda_media':      return reais($valor);
        case 'empregos_formais': return numero($valor);
        case 'saldo':            return comSinal($valor);
        default:                 return pct($valor);
    }
}


$indicadoresDisp = [
    'renda_media'      => ['Renda média do trabalho',      false],
    'empregos_formais' => ['Empregos formais',             false],
    'saldo'            => ['Saldo de vínculos (CAGED)',    false],
    'informalidade'    => ['Taxa de informalidade',        true],
    'desemprego_jovem' => ['Desemprego jovem (18-24)',     true],
];

$indicador  = array_key_exists($_GET['indicador'] ?? '', $indicadoresDisp) ? $_GET['indicador'] : 'renda_media';
$generoSel  = in_array($_GET['genero'] ?? '', ['todos', 'homens', 'mulheres'], true) ? $_GET['genero'] : 'todos';
$rpaSel     = $_GET['rpa'] ?? 'todas';
$periodoSel = $_GET['periodo'] ?? periodoAtual();

$invertido  = $indicadoresDisp[$indicador][1];

$lista = bairros([
    'periodo' => $periodoSel,
    'genero'  => $generoSel,
    'rpa'     => $rpaSel,
]);

// Valores válidos do indicador (ignora nulos) para calcular a escala de cores
$valores = array_values(array_filter(
    array_map(fn($b) => $b[$indicador] !== null ? (float) $b[$indicador] : null, $lista),
    fn($v) => $v !== null
));

$min = $valores ? min($valores) : 0;
$max = $valores ? max($valores) : 1;

// Ordena do maior para o menor valor do indicador
usort($lista, fn($a, $b) => (float) $b[$indicador] <=> (float) $a[$indicador]);


$selecionadoId = (int) ($_GET['bairro'] ?? ($lista[0]['id'] ?? 0));

$sel = null;
foreach ($lista as $b) {
    if ((int) $b['id'] === $selecionadoId) {
        $sel = $b;
    }
}
$sel = $sel ?? ($lista[0] ?? null);

$arquivoGeo = __DIR__ . '/../data/bairros.geojson';
$temGeo     = is_file($arquivoGeo);
$temImagem  = is_file(__DIR__ . '/../img/mapa-recife.png');

$baseQuery = http_build_query([
    'indicador' => $indicador,
    'rpa'       => $rpaSel,
    'genero'    => $generoSel,
    'periodo'   => $periodoSel,
]);

$dadosMapa = [];
foreach ($lista as $b) {
    $v = $b[$indicador] !== null ? (float) $b[$indicador] : null;

    $dadosMapa[] = [
        'id'    => (int) $b['id'],
        'nome'  => $b['nome'],
        'rpa'   => (int) $b['rpa'],
        'nivel' => $v !== null ? nivelCor($v, $min, $max, $invertido) : 0,
        'valor' => formatarIndicador($indicador, $b[$indicador]),
    ];
}

$ranking = array_map(
    fn($b) => ['nome' => $b['nome'], 'valor' => (float) $b[$indicador]],
    array_slice($lista, 0, 10)
);
?>

<div class="page-header">
  <div>
    <p class="eyebrow">Território</p>
    <h1>Mapa por Bairros</h1>
    <p>Escolha o indicador e os recortes para identificar onde as políticas de emprego e renda são mais urgentes.</p>
  </div>
</div>

<form class="card panel" method="get" data-auto>
  <div class="filtros">

    <div>
      <label for="indicador">Indicador</label>
      <select name="indicador" id="indicador">
        <?php foreach ($indicadoresDisp as $k => [$rot, $inv]): ?>
          <option value="<?= e($k) ?>" <?= $indicador === $k ? 'selected' : '' ?>><?= e($rot) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div>
      <label for="rpa">RPA</label>
      <select name="rpa" id="rpa">
        <option value="todas">Todas as RPAs</option>
        <?php for ($i = 1; $i <= 6; $i++): ?>
          <option value="<?= $i ?>" <?= (string) $rpaSel === (string) $i ? 'selected' : '' ?>>RPA <?= $i ?></option>
        <?php endfor; ?>
      </select>
    </div>

    <div>
      <label for="genero">Recorte de gênero</label>
      <select name="genero" id="genero">
        <option value="todos"    <?= $generoSel === 'todos'    ? 'selected' : '' ?>>Todos</option>
        <option value="homens"   <?= $generoSel === 'homens'   ? 'selected' : '' ?>>Homens</option>
        <option value="mulheres" <?= $generoSel === 'mulheres' ? 'selected' : '' ?>>Mulheres</option>
      </select>
    </div>

    <div>
      <label for="periodo">Período</label>
      <select name="periodo" id="periodo">
        <?php foreach (periodos() as $p): ?>
          <option value="<?= e($p) ?>" <?= $periodoSel === $p ? 'selected' : '' ?>><?= e($p) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

  </div>
</form>


<div class="grid g2 mt">

  <section class="card panel span2">
    <h2>Mapa de densidade — <?= e($indicadoresDisp[$indicador][0]) ?></h2>

    <?php if (!$lista): ?>
      <p class="muted small">Nenhum dado para os filtros escolhidos.</p>
    <?php else: ?>

      <?php if ($temGeo): ?>
        <div id="mapa-leaflet" class="mapa-leaflet"></div>
      <?php endif; ?>

      <?php if ($temImagem): ?>
        <figure class="mapa-imagem" id="mapa-imagem" <?= $temGeo ? 'hidden' : '' ?>>
          <img src="<?= url('img/mapa-recife.png') ?>" alt="Mapa do Recife com a renda média por área, em tons de azul">
          <figcaption>Ilustração do mapa do Recife (renda média por área). Use a grade abaixo para filtrar e abrir os detalhes de cada bairro.</figcaption>
        </figure>
      <?php endif; ?>

      <div class="mapa-grid" id="mapa-grid" <?= $temGeo ? 'hidden' : '' ?>>
        <?php foreach ($lista as $b):
          $v = $b[$indicador] !== null ? (float) $b[$indicador] : null;
          $n = $v !== null ? nivelCor($v, $min, $max, $invertido) : 1;
          $q = http_build_query([
              'indicador' => $indicador,
              'rpa'       => $rpaSel,
              'genero'    => $generoSel,
              'periodo'   => $periodoSel,
              'bairro'    => $b['id'],
          ]); ?>
          <a class="mapa-celula n<?= $n ?> <?= $sel && $sel['id'] === $b['id'] ? 'selecionada' : '' ?>" href="?<?= e($q) ?>">
            <span class="n"><?= e($b['nome']) ?></span>
            <span class="v"><?= e(formatarIndicador($indicador, $b[$indicador])) ?></span>
          </a>
        <?php endforeach; ?>
      </div>

      <div class="legenda">
        <span>Situação mais favorável</span>
        <i class="n1"></i><i class="n2"></i><i class="n3"></i><i class="n4"></i><i class="n5"></i>
        <span>Situação mais crítica</span>
      </div>

    <?php endif; ?>

    <p class="rodape">Escala coroplética de 5 níveis. Indicadores negativos (informalidade, desemprego) têm a escala invertida.</p>
  </section>

  <section class="card panel">
    <h2>Ranking dos 10 primeiros</h2>
    <div style="height:320px"><canvas id="grafico-ranking"></canvas></div>
  </section>


  <section class="card panel">
    <h2>Detalhes do bairro</h2>

    <?php if ($sel): ?>
      <p class="eyebrow">RPA <?= (int) $sel['rpa'] ?> · <?= e($sel['periodo']) ?></p>
      <h3 style="font-size:18px;margin:4px 0 12px"><?= e($sel['nome']) ?></h3>

      <table>
        <tr><td>Renda média do trabalho</td><td class="num"><?= $sel['suprimido'] ? 'sob sigilo' : reais($sel['renda_media']) ?></td></tr>
        <tr><td>Empregos formais</td>       <td class="num"><?= numero($sel['empregos_formais']) ?></td></tr>
        <tr><td>Saldo de vínculos</td>      <td class="num"><?= comSinal($sel['saldo']) ?></td></tr>
        <tr><td>Informalidade</td>          <td class="num"><?= pct($sel['informalidade']) ?></td></tr>
        <tr><td>Desemprego jovem</td>       <td class="num"><?= pct($sel['desemprego_jovem']) ?></td></tr>
        <tr><td>População</td>              <td class="num"><?= numero($sel['populacao']) ?></td></tr>
        <tr><td>Setor predominante</td>     <td class="num"><?= e($sel['setor_predominante']) ?></td></tr>
        <tr><td>Fonte</td>                  <td class="num"><?= e($sel['fonte'] ?? '—') ?></td></tr>
      </table>
    <?php else: ?>
      <p class="muted small">Selecione um bairro no mapa.</p>
    <?php endif; ?>

    <p class="rodape">Dados anonimizados; nenhum microdado identificável é publicado.</p>
  </section>


  <section class="card panel span2">
    <h2>Tabela completa</h2>

    <div class="tabela-wrap">
      <table>
        <thead>
          <tr>
            <th>Bairro</th>
            <th class="num">RPA</th>
            <th class="num">Renda</th>
            <th class="num">Empregos</th>
            <th class="num">Saldo</th>
            <th class="num">Informalidade</th>
            <th class="num">Desemp. jovem</th>
            <th class="num">População</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($lista as $b): ?>
            <tr>
              <td><?= e($b['nome']) ?></td>
              <td class="num"><?= (int) $b['rpa'] ?></td>
              <td class="num"><?= $b['suprimido'] ? '—' : reais($b['renda_media']) ?></td>
              <td class="num"><?= numero($b['empregos_formais']) ?></td>
              <td class="num"><?= comSinal($b['saldo']) ?></td>
              <td class="num"><?= pct($b['informalidade']) ?></td>
              <td class="num"><?= pct($b['desemprego_jovem']) ?></td>
              <td class="num"><?= numero($b['populacao']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

</div>

<?php if ($temGeo): ?>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css">
  <script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>
  <script>
    window.MAPA = {
      geojson: <?= json_encode(url('data/bairros.geojson')) ?>,
      dados: <?= json_encode($dadosMapa, JSON_UNESCAPED_UNICODE) ?>,
      selecionado: <?= (int) ($sel['id'] ?? 0) ?>,
      urlBase: <?= json_encode('?' . $baseQuery . '&bairro=') ?>
    };
  </script>
  <script src="<?= url('js/mapa.js') ?>"></script>
<?php endif; ?>


<script>
  window.GRAFICOS = {
    ranking: <?= json_encode($ranking, JSON_UNESCAPED_UNICODE) ?>,
    rankingRotulo: <?= json_encode($indicadoresDisp[$indicador][0], JSON_UNESCAPED_UNICODE) ?>
  };
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>