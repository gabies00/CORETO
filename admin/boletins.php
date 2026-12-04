<?php
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigirEdicao();

    if (!csrfValido()) {
        http_response_code(400);
        exit('CSRF inválido');
    }

    $acao = $_POST['acao'] ?? '';
    $id   = (int) ($_POST['id'] ?? 0);

    if ($acao === 'salvar') {
        $dados = [
            mb_substr(trim($_POST['titulo'] ?? ''), 0, 180),
            mb_substr(trim($_POST['periodo'] ?? ''), 0, 60),
            mb_substr(trim($_POST['resumo'] ?? ''), 0, 4000),
            filter_var($_POST['arquivo_url'] ?? '', FILTER_VALIDATE_URL) ?: null,
            mb_substr(trim($_POST['arquivo_info'] ?? ''), 0, 60) ?: null,
            isset($_POST['publicado']) ? 1 : 0,
        ];

        if ($dados[0] === '' || $dados[1] === '') {
            $_SESSION['flash'] = ['erro', 'Título e período são obrigatórios.'];
        } elseif ($id) {
            executa(
                'UPDATE boletins SET titulo=?, periodo=?, resumo=?, arquivo_url=?, arquivo_info=?, publicado=? WHERE id=?',
                [...$dados, $id]
            );
            $_SESSION['flash'] = ['ok', 'Boletim atualizado.'];
        } else {
            executa(
                'INSERT INTO boletins (titulo, periodo, resumo, arquivo_url, arquivo_info, publicado) VALUES (?,?,?,?,?,?)',
                $dados
            );
            $_SESSION['flash'] = ['ok', 'Boletim criado.'];
        }
    } elseif ($acao === 'excluir' && $id) {
        executa('DELETE FROM boletins WHERE id = ?', [$id]);
        $_SESSION['flash'] = ['ok', 'Boletim excluído.'];
    }

    redireciona('admin/boletins.php');
}

//Dados da página (GET)
$tituloAdmin = 'Boletins';
require __DIR__ . '/layout.php';

$editar = isset($_GET['editar'])
    ? consultaUma('SELECT * FROM boletins WHERE id = ?', [(int) $_GET['editar']])
    : null;

$lista = boletins(false);
?>
<div class="grid g2">

  <!-- Formulário -->
  <section class="card panel">
    <h2><?= $editar ? 'Editar boletim' : 'Novo boletim' ?></h2>

    <form method="post">
      <?= csrfCampo() ?>
      <input type="hidden" name="acao" value="salvar">
      <input type="hidden" name="id" value="<?= (int) ($editar['id'] ?? 0) ?>">

      <div class="campo">
        <label>Título</label>
        <input name="titulo" required maxlength="180" value="<?= e($editar['titulo'] ?? '') ?>">
      </div>

      <div class="campo">
        <label>Período</label>
        <input name="periodo" required maxlength="60" placeholder="Ex.: Março 2025" value="<?= e($editar['periodo'] ?? '') ?>">
      </div>

      <div class="campo">
        <label>Resumo</label>
        <textarea name="resumo" rows="4"><?= e($editar['resumo'] ?? '') ?></textarea>
      </div>

      <div class="campo">
        <label>Link do arquivo (PDF)</label>
        <input name="arquivo_url" type="url" value="<?= e($editar['arquivo_url'] ?? '') ?>">
      </div>

      <div class="campo">
        <label>Informação do arquivo</label>
        <input name="arquivo_info" placeholder="PDF 2.4MB" value="<?= e($editar['arquivo_info'] ?? '') ?>">
      </div>

      <div class="campo">
        <label style="display:flex;gap:8px;align-items:center">
          <input type="checkbox" name="publicado" style="width:auto" <?= ($editar['publicado'] ?? 1) ? 'checked' : '' ?>>
          Publicado no site
        </label>
      </div>

      <div class="linha-botoes">
        <button class="btn">Salvar</button>
        <?php if ($editar): ?>
          <a class="btn sec" href="boletins.php">Cancelar</a>
        <?php endif; ?>
      </div>
    </form>
  </section>

  <!-- Lista -->
  <section class="card panel">
    <h2>Boletins cadastrados</h2>

    <table>
      <?php foreach ($lista as $b): ?>
        <tr>
          <td>
            <strong class="small"><?= e($b['titulo']) ?></strong><br>
            <span class="small muted"><?= e($b['periodo']) ?></span>
          </td>

          <td>
            <span class="tag <?= $b['publicado'] ? 'ok' : 'off' ?>">
              <?= $b['publicado'] ? 'publicado' : 'rascunho' ?>
            </span>
          </td>

          <td class="num" style="white-space:nowrap">
            <a class="btn sec mini" href="?editar=<?= (int) $b['id'] ?>">Editar</a>

            <form method="post" style="display:inline">
              <?= csrfCampo() ?>
              <input type="hidden" name="acao" value="excluir">
              <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
              <button class="btn perigo mini" data-confirmar="Excluir este boletim?">Excluir</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </section>

</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>