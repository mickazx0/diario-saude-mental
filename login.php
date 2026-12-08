<?php require 'config.php';
if (!empty($_SESSION['uid'])) { header('Location: dashboard.php'); exit; }
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  checar_csrf();
  $st = db()->prepare('SELECT id,nome,senha_hash,is_admin FROM usuarios WHERE email = ?');
  $st->execute([strtolower(trim($_POST['email'] ?? ''))]);
  $u = $st->fetch();
  if ($u && password_verify($_POST['senha'] ?? '', $u['senha_hash'])) {
    session_regenerate_id(true);
    $_SESSION['uid'] = $u['id']; $_SESSION['nome'] = $u['nome'];
    if ($u['is_admin']) { $_SESSION['admin'] = true; header('Location: admin.php'); exit; }
    header('Location: dashboard.php'); exit;
  }
  $erro = 'E-mail ou senha incorretos. Confira os dados e tente de novo.';
}
topo('Entrar'); ?>
<main class="container py-5" style="max-width:460px">
  <div class="card p-4">
    <h1 class="h3 mb-3">Entrar</h1>
    <?php if ($erro): ?><div class="alert alert-danger" role="alert"><?= e($erro) ?></div><?php endif; ?>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= csrf() ?>">
      <div class="mb-3"><label class="form-label" for="email">E-mail ou usuário</label><input class="form-control" type="text" id="email" name="email" required autocomplete="username" value="<?= e($_POST['email'] ?? '') ?>"></div>
      <div class="mb-3"><label class="form-label" for="senha">Senha</label><input class="form-control" type="password" id="senha" name="senha" required autocomplete="current-password"></div>
      <button class="btn btn-primary w-100">Entrar</button>
    </form>
    <p class="text-center small mt-3 mb-0">Ainda não tem conta? <a href="cadastro.php">Criar conta</a></p>
  </div>
</main>
<?php rodape();
