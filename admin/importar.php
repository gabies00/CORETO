<?php
require_once __DIR__ . '/../includes/auth.php';

$resultado = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigirEdicao();

    if (!csrfValido()) {
        http_response_code(400);
        exit('CSRF inválido');
    }

    $texto = (string) ($_POST['csv'] ?? '');

    if (!empty($_FILES['arquivo']['tmp_name']) && is_uploaded_file($_FILES['arquivo']['tmp_name'])) {
        if ($_FILES['arquivo']['size'] > 5_000_000) {
            $resultado = ['erroGeral' => 'Arquivo maior que 5 MB. Divida a carga.'];
        } else {
            $texto = file_get_contents($_FILES['arquivo']['tmp_name']);
        }
    }

    $fonte = mb_substr(trim((string) ($_POST['fonte'] ?? 'RAIS/CAGED')), 0, 120);

    if (!$resultado) {
        $resultado = importarCsv($texto, $fonte);
    }
}

//Função de importação 
function importarCsv(string $texto, string $fonte): array
{
    $texto  = preg_replace('/^\xEF\xBB\xBF/', '', $texto);
    $linhas = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', $texto))));

    if (count($linhas) < 2) {
        return ['erroGeral' => 'O arquivo precisa de cabeçalho e ao menos uma linha de dados.'];
    }
    if (count($linhas) > 2001) {
        return ['erroGeral' => 'Envie no máximo 2000 linhas por carga.'];
    }

    $sep      = substr_count($linhas[0], ';') > substr_count($linhas[0], ',') ? ';' : ',';
    $cab      = array_map(fn($c) => strtolower(trim($c)), str_getcsv($linhas[0], $sep));
    $faltando = array_diff(['bairro', 'rpa', 'periodo', 'renda_media', 'empregos_formais'], $cab);

    if ($faltando) {
        return ['erroGeral' => 'Colunas obrigatórias ausentes: ' . implode(', ', $faltando)];
    }

    $num = fn($v) => ($v === '' || $v === null) ? null : (float) str_replace(',', '.', $v);
    $res = ['importados' => 0, 'bairrosCriados' => 0, 'ignoradas' => 0, 'erros' => []];

    $pdo = db();
    $pdo->beginTransaction();

    try {
        foreach (array_slice($linhas, 1) as $i => $linha) {
            $vals = str_getcsv($linha, $sep);
            $r    = [];

            foreach ($cab as $k => $c) {
                $r[$c] = trim($vals[$k] ?? '');
            }

            $nLinha = $i + 2;
            $rpa    = (int) $r['rpa'];
            $genero = strtolower($r['genero'] ?? '') ?: 'todos';

            // Validação da linha
            if (
                $r['bairro'] === ''
                || $rpa < 1 || $rpa > 6
                || !preg_match('/^\d{4}( T[1-4])?$/', $r['periodo'])
                || !in_array($genero, ['todos', 'homens', 'mulheres'], true)
            ) {
                $res['ignoradas']++;
                $res['erros'][] = "Linha $nLinha: bairro, RPA (1-6), período (ex.: 2025 T1) ou gênero inválido.";
                continue;
            }

            $inf = $num($r['informalidade'] ?? '');

            if ($inf !== null && ($inf < 0 || $inf > 100)) {
                $res['ignoradas']++;
                $res['erros'][] = "Linha $nLinha: informalidade deve estar entre 0 e 100.";
                continue;
            }

            // Bairro: cria ou atualiza
            $b = consultaUma('SELECT id FROM bairros WHERE nome = ?', [mb_substr($r['bairro'], 0, 120)]);

            if (!$b) {
                executa(
                    'INSERT INTO bairros (nome, rpa, populacao, setor_predominante) VALUES (?,?,?,?)',
                    [
                        mb_substr($r['bairro'], 0, 120),
                        $rpa,
                        $num($r['populacao'] ?? ''),
                        $r['setor_predominante'] ?? null,
                    ]
                );
                $bairroId = (int) $pdo->lastInsertId();
                $res['bairrosCriados']++;
            } else {
                $bairroId = (int) $b['id'];
                executa(
                    'UPDATE bairros SET rpa = ?, populacao = COALESCE(?, populacao), setor_predominante = COALESCE(NULLIF(?,""), setor_predominante) WHERE id = ?',
                    [
                        $rpa,
                        $num($r['populacao'] ?? ''),
                        $r['setor_predominante'] ?? '',
                        $bairroId,
                    ]
                );
            }

            // Indicadores do bairro
            executa(
                'INSERT INTO indicadores_bairro
                  (bairro_id, periodo, genero, renda_media, empregos_formais, saldo, informalidade, desemprego_jovem, observacoes, fonte)
                 VALUES (?,?,?,?,?,?,?,?,?,?)
                 ON DUPLICATE KEY UPDATE renda_media=VALUES(renda_media), empregos_formais=VALUES(empregos_formais),
                   saldo=VALUES(saldo), informalidade=VALUES(informalidade), desemprego_jovem=VALUES(desemprego_jovem),
                   observacoes=VALUES(observacoes), fonte=VALUES(fonte)',
                [
                    $bairroId,
                    $r['periodo'],
                    $genero,
                    $num($r['renda_media']),
                    $num($r['empregos_formais']),
                    $num($r['saldo'] ?? ''),
                    $inf,
                    $num($r['desemprego_jovem'] ?? ''),
                    $num($r['observacoes'] ?? ''),
                    $fonte,
                ]
            );

            $res['importados']++;
        }

        $pdo->commit();
    } catch (Throwable $t) {
        $pdo->rollBack();
        return ['erroGeral' => 'Falha na importação: ' . $t->getMessage()];
    }

    return $res;
}

//Dados da página 
$tituloAdmin = 'Importar indicadores';
require __DIR__ . '/layout.php';

$exemplo = "bairro,rpa,populacao,periodo,genero,renda_media,empregos_formais,saldo,informalidade,desemprego_jovem,setor_predominante,observacoes\nBoa Viagem,6,122922,2025 T1,todos,7380,63100,420,17.9,11.1,Serviços,1820\nIbura,6,51000,2025 T1,todos,1790,6320,-25,51.8,30.4,Construção Civil,640";
?>

<!-- Resultado da importação -->
<?php if ($resultado): ?>
  <?php if (isset($resultado['erroGeral'])): ?>
    <div class="aviso erro"><?= e($resultado['erroGeral']) ?></div>
  <?php else: ?>
    <section class="card panel" style="margin-bottom:18px">
      <h2>Resultado da importação</h2>

      <p class="small">
        Registros gravados: <strong><?= $resultado['importados'] ?></strong> ·
        Bairros criados: <strong><?= $resultado['bairrosCriados'] ?></strong> ·
        Linhas ignoradas: <strong><?= $resultado['ignoradas'] ?></strong>
      </p>

      <?php if ($resultado['erros']): ?>
        <div class="aviso erro small">
          <?= implode('<br>', array_map('e', array_slice($resultado['erros'], 0, 50))) ?>
        </div>
      <?php endif; ?>
    </section>
  <?php endif; ?>
<?php endif; ?>

<!-- Formulário de carga -->
<section class="card panel">
  <h2>Carga de dados por bairro</h2>

  <div class="aviso info small">
    <strong>Colunas aceitas:</strong> bairro · rpa · populacao · periodo · genero · renda_media · empregos_formais · saldo · informalidade · desemprego_jovem · setor_predominante · observacoes<br>
    Linhas com menos de 5 observações são automaticamente suprimidas por sigilo estatístico (LGPD).
    Cada carga substitui os registros do mesmo bairro, período e gênero.
  </div>

  <form method="post" enctype="multipart/form-data">
    <?= csrfCampo() ?>

    <div class="grid g2">
      <div class="campo">
        <label for="arquivo">Arquivo CSV</label>
        <input type="file" id="arquivo" name="arquivo" accept=".csv,text/csv">
      </div>

      <div class="campo">
        <label for="fonte">Fonte da carga</label>
        <input id="fonte" name="fonte" value="RAIS/CAGED" maxlength="120">
      </div>
    </div>

    <div class="campo">
      <label for="csv">…ou cole o conteúdo CSV</label>
      <textarea id="csv" name="csv" rows="10" class="mono" placeholder="<?= e($exemplo) ?>"></textarea>
    </div>

    <div class="linha-botoes">
      <button class="btn">Importar dados</button>
      <button type="button" class="btn sec" onclick="document.getElementById('csv').value = <?= e(json_encode($exemplo, JSON_UNESCAPED_UNICODE)) ?>">Usar exemplo</button>
    </div>
  </form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>