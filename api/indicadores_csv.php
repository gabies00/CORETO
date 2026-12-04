<?php
require_once __DIR__ . '/../includes/dados.php';

registrarDownload('Indicadores por bairro (CSV)', 'csv');

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="observatorio-recife_indicadores.csv"');

$saida = fopen('php://output', 'w');
fwrite($saida, "\xEF\xBB\xBF"); 
fputcsv($saida, ['bairro', 'rpa', 'populacao', 'periodo', 'genero', 'renda_media', 'empregos_formais', 'saldo', 'informalidade', 'desemprego_jovem', 'setor_predominante', 'fonte'], ';');

$linhas = consulta(
    'SELECT b.nome, b.rpa, b.populacao, i.periodo, i.genero, i.renda_media, i.empregos_formais, i.saldo,
            i.informalidade, i.desemprego_jovem, b.setor_predominante, i.fonte, i.observacoes
     FROM indicadores_bairro i JOIN bairros b ON b.id = i.bairro_id
     WHERE i.publicado = 1 ORDER BY i.periodo DESC, b.nome, i.genero'
);
foreach ($linhas as $l) {
    if ($l['observacoes'] !== null && (int) $l['observacoes'] < 5) {
        $l['renda_media'] = '';
        $l['desemprego_jovem'] = '';
    }
    unset($l['observacoes']);
    fputcsv($saida, array_values($l), ';');
}
fclose($saida);
