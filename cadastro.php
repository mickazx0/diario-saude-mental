<?php require 'config.php';
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  checar_csrf();
  $nome = trim($_POST['nome'] ?? ''); $email = strtolower(trim($_POST['email'] ?? '')); $senha = $_POST['senha'] ?? '';
  if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $erro = 'Informe seu nome e um e-mail válido.';
  elseif (strlen($senha) < 8) $erro = 'A senha precisa ter pelo menos 8 caracteres.';
  elseif (empty($_POST['consentimento'])) $erro = 'Para criar a conta, aceite o termo de uso dos dados.';
  else {
    $st = db()->prepare('SELECT 1 FROM usuarios WHERE email = ?'); $st->execute([$email]);
    if ($st->fetch()) $erro = 'Já existe uma conta com esse e-mail. Tente entrar.';
    else {
      db()->prepare('INSERT INTO usuarios (nome,email,senha_hash,consentimento_em) VALUES (?,?,?,NOW())')
        ->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT)]);
      session_regenerate_id(true);
      $_SESSION['uid'] = (int)db()->lastInsertId(); $_SESSION['nome'] = $nome;
      header('Location: dashboard.php'); exit;
    }
  }
}
topo('Criar conta'); ?>
<main class="container py-5" style="max-width:460px">
  <div class="card p-4">
    <h1 class="h3 mb-3">Criar conta</h1>
    <?php if ($erro): ?><div class="alert alert-danger" role="alert"><?= e($erro) ?></div><?php endif; ?>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= csrf() ?>">
      <div class="mb-3"><label class="form-label" for="nome">Nome</label><input class="form-control" id="nome" name="nome" maxlength="80" required value="<?= e($_POST['nome'] ?? '') ?>"></div>
      <div class="mb-3"><label class="form-label" for="email">E-mail</label><input class="form-control" type="email" id="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></div>
      <div class="mb-3"><label class="form-label" for="senha">Senha (mínimo 8 caracteres)</label><input class="form-control" type="password" id="senha" name="senha" minlength="8" required autocomplete="new-password"></div>
      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" id="consentimento" name="consentimento" value="1" required>
        <label class="form-check-label small" for="consentimento">Li e concordo que meus dados serão usados apenas para visualização pessoal, conforme a LGPD.</label>
      </div>
      <button class="btn btn-primary w-100">Criar conta</button>
    </form>
    <p class="text-center small mt-3 mb-0">Já tem conta? <a href="login.php">Entrar</a></p>
  </div>
</main>
<?php rodape();
