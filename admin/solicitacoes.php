<?php
require_once __DIR__ . '/../includes/auth.php';
$eu = exigirLogin();
if (!ehAdmin($eu)) { http_response_code(403); exit('Apenas administradores.'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfValido()) { http_response_code(400); exit('CSRF inválido'); }

    $id   = (int) ($_POST['id'] ?? 0);
    $acao = $_POST['acao'] ?? '';
    $alvo = consultaUma('SELECT nome, status FROM usuarios WHERE id = ?', [$id]);

    if (!$alvo || $alvo['status'] === 'ativo') {
        $_SESSION['flash'] = ['erro', 'Solicitação não encontrada ou já aprovada.'];
    } elseif ($acao === 'aceitar') {
        $papel = !empty($_POST['admin']) ? 'admin' : 'editor';
        executa("UPDATE usuarios SET status = 'ativo', papel = ? WHERE id = ? AND status <> 'ativo'", [$papel, $id]);
        $_SESSION['flash'] = ['ok', $alvo['nome'] . ' foi aprovado como ' . ($papel === 'admin' ? 'administrador.' : 'usuário.')];
    } elseif ($acao === 'recusar') {
        executa("UPDATE usuarios SET status = 'recusado' WHERE id = ? AND status = 'pendente'", [$id]);
        $_SESSION['flash'] = ['ok', 'Solicitação de ' . $alvo['nome'] . ' recusada.'];
    }
    redireciona('admin/solicitacoes.php');
}

$tituloAdmin = 'Solicitações de acesso';
require __DIR__ . '/layout.php';

$pendentesLista = consulta("SELECT id, nome, email, criado_em FROM usuarios WHERE status = 'pendente' ORDER BY criado_em");
$recusadasLista = consulta("SELECT id, nome, email, criado_em FROM usuarios WHERE status = 'recusado' ORDER BY criado_em DESC");
?>
<section class="card panel">
  <h2>Aguardando aprovação</h2>
  <div class="tabela-wrap"><table>
    <thead><tr><th>Nome</th><th>E-mail</th><th>Pedido em</th><th>Decisão</th></tr></thead>
    <?php foreach ($pendentesLista as $s): ?>
      <tr>
        <td><?= e($s['nome']) ?></td>
        <td class="small"><?= e($s['email']) ?></td>
        <td class="small muted"><?= e(date('d/m/Y H:i', strtotime($s['criado_em']))) ?></td>
        <td>
          <form method="post" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
            <?= csrfCampo() ?>
            <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
            <label class="small" style="display:flex;gap:6px;align-items:center">
              <input type="checkbox" name="admin" value="1"> Tornar administrador
            </label>
            <button class="btn mini" name="acao" value="aceitar">Aceitar</button>
            <button class="btn perigo mini" name="acao" value="recusar" data-confirmar="Recusar esta solicitação?">Recusar</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$pendentesLista): ?><tr><td colspan="4" class="muted small">Nenhuma solicitação pendente.</td></tr><?php endif; ?>
  </table></div>
  <p class="rodape">Quem for aceito entra como usuário da área técnica (mesmas permissões, exceto aprovar cadastros). Marque “Tornar administrador” para liberar também esta tela.</p>
</section>

<?php if ($recusadasLista): ?>
<section class="card panel mt">
  <h2>Recusadas</h2>
  <div class="tabela-wrap"><table>
    <thead><tr><th>Nome</th><th>E-mail</th><th>Pedido em</th><th></th></tr></thead>
    <?php foreach ($recusadasLista as $s): ?>
      <tr>
        <td><?= e($s['nome']) ?></td>
        <td class="small"><?= e($s['email']) ?></td>
        <td class="small muted"><?= e(date('d/m/Y H:i', strtotime($s['criado_em']))) ?></td>
        <td>
          <form method="post" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
            <?= csrfCampo() ?>
            <input type="hidden" name="id" value="<?= (int) $s['id'] ?>">
            <label class="small" style="display:flex;gap:6px;align-items:center">
              <input type="checkbox" name="admin" value="1"> Tornar administrador
            </label>
            <button class="btn sec mini" name="acao" value="aceitar">Aceitar mesmo assim</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table></div>
</section>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
