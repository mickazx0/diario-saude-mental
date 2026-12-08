<?php require 'config.php'; exigir_login(); $uid = $_SESSION['uid'];
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  checar_csrf();
  $st = db()->prepare('SELECT senha_hash FROM usuarios WHERE id=?'); $st->execute([$uid]);
  if (!password_verify($_POST['senha'] ?? '', (string)$st->fetchColumn())) {
    $erro = 'Senha incorreta. Digite sua senha atual para confirmar a exclusão.';
  } else {
    db()->prepare('DELETE FROM usuarios WHERE id=?')->execute([$uid]);   // registros e tags saem em cascata
    $_SESSION = []; session_destroy();
    header('Location: index.php?excluida=1'); exit;
  }
}
$st = db()->prepare('SELECT COUNT(*) FROM registros WHERE usuario_id=?'); $st->execute([$uid]); $total = (int)$st->fetchColumn();
topo('Minha conta'); ?>
<main class="container py-4" style="max-width:680px">
  <h1 class="h3 mb-4">Minha conta</h1>
  <div class="card p-4 mb-4">
    <h2 class="h5">Baixar meus dados</h2>
    <p class="text-secondary">Você tem <?= $total ?> <?= $total === 1 ? 'registro' : 'registros' ?>. Baixe uma cópia com seus dados de conta e todos os registros.</p>
    <div class="d-flex gap-2 flex-wrap">
      <a class="btn btn-primary" href="exportar.php?formato=csv">Baixar em CSV (Excel)</a>
      <a class="btn btn-outline-primary" href="exportar.php?formato=json">Baixar em JSON</a>
    </div>
  </div>
  <div class="card p-4 border-danger-subtle">
    <h2 class="h5 text-danger">Excluir minha conta</h2>
    <p class="text-secondary">Isso apaga seu cadastro e todos os seus registros de forma definitiva. Não é possível desfazer. Se quiser guardar uma cópia, baixe seus dados antes.</p>
    <?php if ($erro): ?><div class="alert alert-danger" role="alert"><?= e($erro) ?></div><?php endif; ?>
    <form method="post" onsubmit="return confirm('Excluir a conta e todos os registros de forma definitiva?')">
      <input type="hidden" name="csrf" value="<?= csrf() ?>">
      <label class="form-label" for="senha">Digite sua senha para confirmar</label>
      <input class="form-control mb-3" type="password" id="senha" name="senha" required autocomplete="current-password">
      <button class="btn btn-danger">Excluir conta e dados</button>
    </form>
  </div>
</main>
<?php rodape();
