<?php require 'config.php';
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  checar_csrf();
  try {
    $st = db()->prepare('SELECT id,nome,senha_hash FROM usuarios WHERE email = ? AND is_admin = 1');
    $st->execute([strtolower(trim($_POST['email'] ?? ''))]);
    $u = $st->fetch();
  } catch (PDOException $ex) { $u = false; $erro = 'O banco de dados está desatualizado. Importe o arquivo atualizar_banco.sql no phpMyAdmin e tente de novo.'; }
  if ($u && password_verify($_POST['senha'] ?? '', $u['senha_hash'])) {
    session_regenerate_id(true);
    $_SESSION['uid'] = $u['id']; $_SESSION['nome'] = $u['nome']; $_SESSION['admin'] = true;
    header('Location: admin.php'); exit;
  }
  usleep(500000);
  if ($erro === '') $erro = 'Credenciais de administrador incorretas.';
}
topo('Acesso administrativo'); ?>
<main class="container py-5" style="max-width:460px">
  <div class="card p-4">
    <h1 class="h3 mb-3">Acesso administrativo</h1>
    <?php if ($erro): ?><div class="alert alert-danger" role="alert"><?= e($erro) ?></div><?php endif; ?>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= csrf() ?>">
      <div class="mb-3"><label class="form-label" for="email">Usuário ou e-mail</label><input class="form-control" type="text" id="email" name="email" required autocomplete="username"></div>
      <div class="mb-3"><label class="form-label" for="senha">Senha</label><input class="form-control" type="password" id="senha" name="senha" required autocomplete="current-password"></div>
      <button class="btn btn-primary w-100">Entrar como administrador</button>
    </form>
  </div>
</main>
<?php rodape();
