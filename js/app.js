// Interações gerais do Observatório
document.addEventListener('DOMContentLoaded', function () {
  var botao = document.getElementById('abrir-menu');
  var sidebar = document.getElementById('sidebar');
  if (botao && sidebar) {
    botao.addEventListener('click', function () {
      sidebar.classList.toggle('aberta');
    });
    sidebar.addEventListener('click', function (ev) {
      if (ev.target.tagName === 'A') sidebar.classList.remove('aberta');
    });
  }

  // Envio automático dos filtros ao mudar um select
  document.querySelectorAll('form[data-auto] select').forEach(function (s) {
    s.addEventListener('change', function () { s.form.submit(); });
  });

  // Confirmação de exclusão
  document.querySelectorAll('[data-confirmar]').forEach(function (el) {
    el.addEventListener('click', function (ev) {
      if (!confirm(el.getAttribute('data-confirmar'))) ev.preventDefault();
    });
  });

  // Registro de download antes de abrir o arquivo
  document.querySelectorAll('[data-download]').forEach(function (el) {
    el.addEventListener('click', function () {
      var dados = new URLSearchParams({
        recurso: el.getAttribute('data-download'),
        tipo: el.getAttribute('data-tipo') || 'arquivo'
      });
      fetch(el.getAttribute('data-endpoint'), { method: 'POST', body: dados }).catch(function () {});
    });
  });
});
