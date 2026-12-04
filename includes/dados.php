<?php
require_once __DIR__ . '/helpers.php';

// Último período disponível na base de indicadores. 
function periodoAtual(): string
{
    $r = consultaUma('SELECT periodo FROM indicadores_bairro ORDER BY periodo DESC LIMIT 1');

    return $r['periodo'] ?? '—';
}

//Lista de períodos disponíveis. 
function periodos(): array
{
    return array_column(
        consulta('SELECT DISTINCT periodo FROM indicadores_bairro ORDER BY periodo DESC'),
        'periodo'
    );
}


function bairros(array $filtros = []): array
{
    $periodo = $filtros['periodo'] ?? periodoAtual();
    $genero  = $filtros['genero'] ?? 'todos';
    $rpa     = $filtros['rpa'] ?? '';

    $sql = 'SELECT b.id, b.nome, b.rpa, b.populacao, b.setor_predominante,
                   i.periodo, i.genero, i.renda_media, i.empregos_formais, i.saldo,
                   i.informalidade, i.desemprego_jovem, i.observacoes, i.fonte
            FROM bairros b
            JOIN indicadores_bairro i ON i.bairro_id = b.id
            WHERE i.publicado = 1 AND i.periodo = ? AND i.genero = ?';
    $params = [$periodo, $genero];

    if ($rpa !== '' && $rpa !== 'todas') {
        $sql .= ' AND b.rpa = ?';
        $params[] = (int) $rpa;
    }

    $sql .= ' ORDER BY i.renda_media DESC';

    $linhas = consulta($sql, $params);

    foreach ($linhas as &$l) {
        if ($l['observacoes'] !== null && (int) $l['observacoes'] < 5) {
            // Supressão por sigilo estatístico
            $l['renda_media']      = null;
            $l['desemprego_jovem'] = null;
            $l['suprimido']        = true;
        } else {
            $l['suprimido'] = false;
        }
    }

    return $linhas;
}

//Indicadores agregados da cidade.
function indicadoresCidade(): array
{
    $lista = bairros();

    if (!$lista) {
        return [];
    }

    $empregos = array_sum(array_column($lista, 'empregos_formais'));
    $pop      = array_sum(array_column($lista, 'populacao'));

    $rendaPonderada = 0;
    $peso           = 0;

    foreach ($lista as $b) {
        if ($b['renda_media'] !== null && $b['populacao']) {
            $rendaPonderada += (float) $b['renda_media'] * (int) $b['populacao'];
            $peso           += (int) $b['populacao'];
        }
    }

    $rendaMedia    = $peso ? $rendaPonderada / $peso : 0;
    $informalidade = array_sum(array_column($lista, 'informalidade')) / count($lista);

    usort($lista, fn($a, $b) => (int) $b['saldo'] <=> (int) $a['saldo']);
    $melhor = $lista[0];

    return [
        [
            'rotulo'    => 'Estoque de Empregos',
            'valor'     => numero($empregos),
            'variacao'  => 'Período ' . periodoAtual(),
            'tendencia' => 'alta',
        ],
        [
            'rotulo'    => 'Renda Média do Trabalho',
            'valor'     => reais($rendaMedia),
            'variacao'  => 'Média ponderada pela população',
            'tendencia' => 'neutra',
        ],
        [
            'rotulo'    => 'Maior Saldo (Bairro)',
            'valor'     => $melhor['nome'],
            'variacao'  => comSinal($melhor['saldo']) . ' vínculos',
            'tendencia' => 'alta',
        ],
        [
            'rotulo'    => 'Informalidade Estimada',
            'valor'     => pct($informalidade),
            'variacao'  => 'Média dos bairros monitorados',
            'tendencia' => 'baixa',
        ],
        [
            'rotulo'    => 'População Coberta',
            'valor'     => numero($pop),
            'variacao'  => count($lista) . ' bairros na base',
            'tendencia' => 'neutra',
        ],
    ];
}


//Composição setorial no período mais recente.
function composicaoSetorial(): array
{
    $periodo = consultaUma('SELECT periodo FROM series_setoriais ORDER BY periodo DESC LIMIT 1')['periodo'] ?? '';

    return consulta(
        'SELECT setor, participacao, empregos, renda_media, admissoes, desligamentos,
                (admissoes - desligamentos) AS saldo
         FROM series_setoriais WHERE periodo = ? ORDER BY participacao DESC',
        [$periodo]
    );
}

//Evolução de admissões e desligamentos por período (todos os setores somados).
function evolucaoEmprego(): array
{
    return consulta(
        'SELECT periodo, SUM(admissoes) AS admissoes, SUM(desligamentos) AS desligamentos
         FROM series_setoriais GROUP BY periodo ORDER BY periodo'
    );
}

//Variação percentual do saldo setorial entre o primeiro e o último período. 
function variacaoSetorial(): array
{
    $linhas = consulta(
        'SELECT setor, periodo, (admissoes - desligamentos) AS saldo, participacao
         FROM series_setoriais ORDER BY setor, periodo'
    );

    $porSetor = [];
    foreach ($linhas as $l) {
        $porSetor[$l['setor']][] = $l;
    }

    $saida = [];
    foreach ($porSetor as $setor => $serie) {
        $ini = (float) $serie[0]['saldo'];
        $fim = (float) end($serie)['saldo'];
        $var = $ini != 0 ? (($fim - $ini) / abs($ini)) * 100 : 0;

        $saida[] = [
            'setor'    => $setor,
            'variacao' => round($var, 1),
            'peso'     => (float) $serie[0]['participacao'],
        ];
    }

    usort($saida, fn($a, $b) => $b['variacao'] <=> $a['variacao']);

    return $saida;
}


function faixasRenda(): array
{
    return consulta('SELECT faixa, pessoas FROM faixas_renda ORDER BY ordem');
}

function faixasEtarias(): array
{
    return consulta('SELECT faixa, ocupacao, desocupacao, renda_media FROM faixas_etarias ORDER BY ordem');
}

function recorteGenero(): array
{
    return consulta('SELECT grupo, renda_media, participacao, informalidade FROM recorte_genero ORDER BY grupo DESC');
}

//Renda média por bairro separada por gênero (para a página de demografia).
function rendaPorGenero(): array
{
    return consulta(
        "SELECT b.nome,
                MAX(CASE WHEN i.genero='homens' THEN i.renda_media END) AS homens,
                MAX(CASE WHEN i.genero='mulheres' THEN i.renda_media END) AS mulheres
         FROM bairros b JOIN indicadores_bairro i ON i.bairro_id = b.id
         WHERE i.periodo = ? AND i.genero IN ('homens','mulheres')
         GROUP BY b.id, b.nome
         ORDER BY homens DESC",
        [periodoAtual()]
    );
}


function boletins(bool $somentePublicados = true): array
{
    $sql = 'SELECT * FROM boletins';

    if ($somentePublicados) {
        $sql .= ' WHERE publicado = 1';
    }

    return consulta($sql . ' ORDER BY criado_em DESC, id DESC');
}

function basesDados(bool $somentePublicadas = true): array
{
    $sql = 'SELECT * FROM bases_dados';

    if ($somentePublicadas) {
        $sql .= ' WHERE publicado = 1';
    }

    return consulta($sql . ' ORDER BY id');
}