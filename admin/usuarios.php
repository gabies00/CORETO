<?php
require_once __DIR__ . '/../includes/auth.php';
$eu = exigirLogin();
if (!ehAdmin($eu)) { http_response_code(403); exit('Apenas administradores.'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValido()) { http_response_code(400); exit('CSRF inválido'); }
    $id = (int) ($_POST['id'] ?? 0);
    $papel = $_POST['papel'] ?? '';
    if ($id === (int) $eu['id']) {
        $_SESSION['flash'] = ['erro', 'Você não pode alterar o próprio papel.'];
    } elseif (in_array($papel, ['admin', 'editor'], true)) {
        executa("UPDATE usuarios SET papel = ? WHERE id = ? AND status = 'ativo'", [$papel, $id]);
        $_SESSION['flash'] = ['ok', 'Papel atualizado.'];
    }
    redireciona('admin/usuarios.php');
}

$tituloAdmin = 'Usuários e papéis';
require __DIR__ . '/layout.php';
$lista = consulta("SELECT id, nome, email, papel, criado_em FROM usuarios WHERE status = 'ativo' ORDER BY criado_em");
?>
<section class="card panel">
  <h2>Equipe com acesso</h2>
  <div class="tabela-wrap"><table>
    <thead><tr><th>Nome</th><th>E-mail</th><th>Desde</th><th>Papel</th></tr></thead>
    <?php foreach ($lista as $u): ?>
      <tr>
        <td><?= e($u['nome']) ?></td><td class="small"><?= e($u['email']) ?></td>
        <td class="small muted"><?= e(date('d/m/Y', strtotime($u['criado_em']))) ?></td>
        <td>
          <form method="post" data-auto style="display:flex;gap:6px">
            <?= csrfCampo() ?><input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
            <select name="papel" <?= (int) $u['id'] === (int) $eu['id'] ? 'disabled' : '' ?>>
              <?php foreach (['admin' => 'Administrador', 'editor' => 'Usuário'] as $k => $r): ?>
                <option value="<?= $k ?>" <?= $u['papel'] === $k ? 'selected' : '' ?>><?= $r ?></option>
              <?php endforeach; ?>
            </select>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table></div>
  <p class="rodape">Administradores fazem tudo que os usuários fazem e ainda aprovam ou recusam novos cadastros em “Solicitações”.</p>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
