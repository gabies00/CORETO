<?php
require_once __DIR__ . '/../includes/auth.php';

//Processamento do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exigirEdicao();

    if (!csrfValido()) {
        http_response_code(400);
        exit('CSRF inválido');
    }

    $acao = $_POST['acao'] ?? '';
    $id   = (int) ($_POST['id'] ?? 0);

    if ($acao === 'salvar') {
        $formato = in_array($_POST['formato'] ?? '', ['CSV', 'PDF', 'XLSX', 'JSON'], true)
            ? $_POST['formato']
            : 'CSV';

        $dados = [
            mb_substr(trim($_POST['nome'] ?? ''), 0, 180),
            $formato,
            mb_substr(trim($_POST['tamanho'] ?? ''), 0, 30) ?: null,
            mb_substr(trim($_POST['atualizacao'] ?? ''), 0, 30) ?: null,
            mb_substr(trim($_POST['orgao'] ?? ''), 0, 120) ?: null,
            filter_var($_POST['url'] ?? '', FILTER_VALIDATE_URL) ?: null,
            isset($_POST['publicado']) ? 1 : 0,
        ];

        if ($dados[0] === '') {
            $_SESSION['flash'] = ['erro', 'Informe o nome da base.'];
        } elseif ($id) {
            executa(
                'UPDATE bases_dados SET nome=?, formato=?, tamanho=?, atualizacao=?, orgao=?, url=?, publicado=? WHERE id=?',
                [...$dados, $id]
            );
            $_SESSION['flash'] = ['ok', 'Base atualizada.'];
        } else {
            executa(
                'INSERT INTO bases_dados (nome, formato, tamanho, atualizacao, orgao, url, publicado) VALUES (?,?,?,?,?,?,?)',
                $dados
            );
            $_SESSION['flash'] = ['ok', 'Base cadastrada.'];
        }
    } elseif ($acao === 'excluir' && $id) {
        executa('DELETE FROM bases_dados WHERE id = ?', [$id]);
        $_SESSION['flash'] = ['ok', 'Base excluída.'];
    }

    redireciona('admin/bases.php');
}

//Dados da página 
$tituloAdmin = 'Bases de dados';
require __DIR__ . '/layout.php';

$editar = isset($_GET['editar'])
    ? consultaUma('SELECT * FROM bases_dados WHERE id = ?', [(int) $_GET['editar']])
    : null;

$lista = basesDados(false);
?>
<div class="grid g2">

  <!-- Formulário -->
  <section class="card panel">
    <h2><?= $editar ? 'Editar base' : 'Nova base' ?></h2>

    <form method="post">
      <?= csrfCampo() ?>
      <input type="hidden" name="acao" value="salvar">
      <input type="hidden" name="id" value="<?= (int) ($editar['id'] ?? 0) ?>">

      <div class="campo">
        <label>Nome</label>
        <input name="nome" required maxlength="180" value="<?= e($editar['nome'] ?? '') ?>">
      </div>

      <div class="grid g2">
        <div class="campo">
          <label>Formato</label>
          <select name="formato">
            <?php foreach (['CSV', 'PDF', 'XLSX', 'JSON'] as $f): ?>
              <option <?= ($editar['formato'] ?? '') === $f ? 'selected' : '' ?>><?= $f ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="campo">
          <label>Tamanho</label>
          <input name="tamanho" placeholder="12.4 MB" value="<?= e($editar['tamanho'] ?? '') ?>">
        </div>

        <div class="campo">
          <label>Atualização</label>
          <input name="atualizacao" placeholder="Q1 2025" value="<?= e($editar['atualizacao'] ?? '') ?>">
        </div>

        <div class="campo">
          <label>Órgão de origem</label>
          <input name="orgao" value="<?= e($editar['orgao'] ?? '') ?>">
        </div>
      </div>

      <div class="campo">
        <label>Link do arquivo</label>
        <input name="url" type="url" value="<?= e($editar['url'] ?? '') ?>">
      </div>

      <div class="campo">
        <label style="display:flex;gap:8px;align-items:center">
          <input type="checkbox" name="publicado" style="width:auto" <?= ($editar['publicado'] ?? 1) ? 'checked' : '' ?>>
          Visível em Dados Abertos
        </label>
      </div>

      <div class="linha-botoes">
        <button class="btn">Salvar</button>
        <?php if ($editar): ?>
          <a class="btn sec" href="bases.php">Cancelar</a>
        <?php endif; ?>
      </div>
    </form>
  </section>

  <!-- Lista -->
  <section class="card panel">
    <h2>Bases cadastradas</h2>

    <table>
      <?php foreach ($lista as $b): ?>
        <tr>
          <td>
            <strong class="small"><?= e($b['nome']) ?></strong><br>
            <span class="small muted"><?= e($b['formato']) ?> · <?= e($b['atualizacao'] ?? '—') ?></span>
          </td>

          <td>
            <span class="tag <?= $b['publicado'] ? 'ok' : 'off' ?>">
              <?= $b['publicado'] ? 'visível' : 'oculta' ?>
            </span>
          </td>

          <td class="num" style="white-space:nowrap">
            <a class="btn sec mini" href="?editar=<?= (int) $b['id'] ?>">Editar</a>

            <form method="post" style="display:inline">
              <?= csrfCampo() ?>
              <input type="hidden" name="acao" value="excluir">
              <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
              <button class="btn perigo mini" data-confirmar="Excluir esta base?">Excluir</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </section>

</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>