// Cada página coloca a configuração em window.GRAFICOS antes de carregar este arquivo.
(function () {
  var CORES = ['#1b5fa8', '#17a2b8', '#17406e', '#6f9fd0', '#b07d15', '#b3341f'];

  function moeda(v) {
    return 'R$ ' + Number(v).toLocaleString('pt-BR', { maximumFractionDigits: 0 });
  }

  function base(tipo, dados, opcoesExtra) {
    return {
      type: tipo,
      data: dados,
      options: Object.assign({
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { labels: { boxWidth: 12, font: { size: 11 } } }
        },
        scales: tipo === 'doughnut' || tipo === 'pie' ? {} : {
          x: { grid: { display: false }, ticks: { font: { size: 11 } } },
          y: { grid: { color: '#eef1f5' }, ticks: { font: { size: 11 } } }
        }
      }, opcoesExtra || {})
    };
  }

  function desenhar(id, cfg) {
    var el = document.getElementById(id);
    if (!el || typeof Chart === 'undefined') return;
    new Chart(el, cfg);
  }

  document.addEventListener('DOMContentLoaded', function () {
    var G = window.GRAFICOS || {};

    if (G.evolucao) {
      desenhar('grafico-evolucao', base('line', {
        labels: G.evolucao.map(function (d) { return d.periodo; }),
        datasets: [
          { label: 'Admissões', data: G.evolucao.map(function (d) { return d.admissoes; }), borderColor: CORES[0], backgroundColor: 'rgba(27,95,168,.12)', fill: true, tension: .3 },
          { label: 'Desligamentos', data: G.evolucao.map(function (d) { return d.desligamentos; }), borderColor: CORES[5], backgroundColor: 'rgba(179,52,31,.10)', fill: true, tension: .3 }
        ]
      }));
    }

    if (G.composicao) {
      desenhar('grafico-composicao', base('doughnut', {
        labels: G.composicao.map(function (d) { return d.setor; }),
        datasets: [{ data: G.composicao.map(function (d) { return d.participacao; }), backgroundColor: CORES }]
      }, { cutout: '58%' }));

      desenhar('grafico-renda-setor', base('bar', {
        labels: G.composicao.map(function (d) { return d.setor; }),
        datasets: [{ label: 'Renda média', data: G.composicao.map(function (d) { return d.renda_media; }), backgroundColor: CORES[0], borderRadius: 4 }]
      }, {
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: function (c) { return moeda(c.parsed.y); } } } }
      }));
    }

    if (G.faixasRenda) {
      desenhar('grafico-faixas-renda', base('bar', {
        labels: G.faixasRenda.map(function (d) { return d.faixa; }),
        datasets: [{ label: 'Pessoas ocupadas', data: G.faixasRenda.map(function (d) { return d.pessoas; }), backgroundColor: CORES[1], borderRadius: 4 }]
      }, { plugins: { legend: { display: false } } }));
    }

    if (G.faixasEtarias) {
      desenhar('grafico-faixas-etarias', base('bar', {
        labels: G.faixasEtarias.map(function (d) { return d.faixa; }),
        datasets: [
          { label: 'Taxa de ocupação (%)', data: G.faixasEtarias.map(function (d) { return d.ocupacao; }), backgroundColor: CORES[0], borderRadius: 4 },
          { label: 'Taxa de desocupação (%)', data: G.faixasEtarias.map(function (d) { return d.desocupacao; }), backgroundColor: CORES[5], borderRadius: 4 }
        ]
      }));
    }

    if (G.genero) {
      desenhar('grafico-genero', base('bar', {
        labels: G.genero.map(function (d) { return d.nome; }),
        datasets: [
          { label: 'Homens', data: G.genero.map(function (d) { return d.homens; }), backgroundColor: CORES[0], borderRadius: 4 },
          { label: 'Mulheres', data: G.genero.map(function (d) { return d.mulheres; }), backgroundColor: CORES[1], borderRadius: 4 }
        ]
      }, { plugins: { tooltip: { callbacks: { label: function (c) { return c.dataset.label + ': ' + moeda(c.parsed.y); } } } } }));
    }

    if (G.ranking) {
      desenhar('grafico-ranking', base('bar', {
        labels: G.ranking.map(function (d) { return d.nome; }),
        datasets: [{ label: G.rankingRotulo || 'Indicador', data: G.ranking.map(function (d) { return d.valor; }), backgroundColor: CORES[0], borderRadius: 4 }]
      }, { indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: { grid: { color: '#eef1f5' } }, y: { grid: { display: false } } } }));
    }
  });
})();
