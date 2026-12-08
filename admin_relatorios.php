<?php require 'config.php'; exigir_admin(); $aid = $_SESSION['uid'];
$msg = ''; $erro = '';
function consulta(string $sql, array $p = []): array { $s = db()->prepare($sql); $s->execute($p); return $s->fetchAll(); }

/** Relatório agregado e anônimo do período (nada de nomes, e-mails ou anotações). */
function gerar(string $ini, string $fim, bool $teste): array {
  $w = 'r.data BETWEEN ? AND ? AND u.is_admin = 0' . ($teste ? '' : ' AND u.is_teste = 0'); $p = [$ini, $fim];
  $base = "FROM registros r JOIN usuarios u ON u.id = r.usuario_id WHERE $w";
  return [
    'res'  => consulta("SELECT COUNT(*) registros, COUNT(DISTINCT r.usuario_id) contas, AVG(r.humor) humor, AVG(r.sono_horas) sono $base", $p)[0],
    'dist' => consulta("SELECT r.humor h, COUNT(*) c $base GROUP BY r.humor ORDER BY r.humor", $p),
    'tags' => consulta("SELECT t.nome, t.tipo, COUNT(*) c FROM registro_tags rt JOIN tags t ON t.id = rt.tag_id
                        JOIN registros r ON r.id = rt.registro_id JOIN usuarios u ON u.id = r.usuario_id WHERE $w
                        GROUP BY t.id ORDER BY c DESC LIMIT 10", $p),
    'dias' => consulta("SELECT r.data d, COUNT(*) c, AVG(r.humor) humor $base GROUP BY r.data ORDER BY r.data", $p),
  ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  checar_csrf(); $acao = $_POST['acao'] ?? ''; $pdo = db();
  if ($acao === 'gerar') {
    $ini = $_POST['inicio'] ?? ''; $fim = $_POST['fim'] ?? '';
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $ini) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $fim) || $ini > $fim) {
      $erro = 'Informe um período válido (a data inicial não pode ser depois da final).';
    } else {
      $teste = !empty($_POST['teste']);
      $titulo = mb_substr(trim($_POST['titulo'] ?? '') ?: 'Relatório de ' . date('d/m/Y', strtotime($ini)) . ' a ' . date('d/m/Y', strtotime($fim)), 0, 150);
      $pdo->prepare('INSERT INTO relatorios_admin (admin_id,titulo,inicio,fim,incluir_teste,dados) VALUES (?,?,?,?,?,?)')
          ->execute([$aid, $titulo, $ini, $fim, (int)$teste, json_encode(gerar($ini, $fim, $teste))]);
      header('Location: admin_relatorio.php?id=' . $pdo->lastInsertId()); exit;
    }
  } elseif ($acao === 'excluir') {
    $pdo->prepare('DELETE FROM relatorios_admin WHERE id = ?')->execute([(int)$_POST['id']]);
    $msg = 'Relatório excluído.';
  } elseif ($acao === 'teste') {
    $nu = max(1, min(30, (int)($_POST['usuarios'] ?? 5))); $nd = max(1, min(90, (int)($_POST['dias'] ?? 30)));
    $hash = password_hash('teste12345', PASSWORD_DEFAULT);
    $tagids = $pdo->query('SELECT id FROM tags')->fetchAll(PDO::FETCH_COLUMN);
    $pdo->beginTransaction();
    $iu = $pdo->prepare('INSERT INTO usuarios (nome,email,senha_hash,consentimento_em,is_teste) VALUES (?,?,?,NOW(),1)');
    $ir = $pdo->prepare('INSERT INTO registros (usuario_id,data,humor,sono_horas,nota) VALUES (?,?,?,?,?)');
    $it = $pdo->prepare('INSERT IGNORE INTO registro_tags (registro_id,tag_id) VALUES (?,?)');
    for ($i = 0; $i < $nu; $i++) {
      $iu->execute(['Usuário de teste', 'teste' . bin2hex(random_bytes(3)) . '@teste.local', $hash]); $uid = (int)$pdo->lastInsertId();
      for ($d = 0; $d < $nd; $d++) {
        if (rand(1, 10) <= 2) continue;                        // pula alguns dias, como acontece na vida real
        $sono = rand(8, 18) / 2; $humor = max(1, min(5, (int)round($sono / 2 - 0.5 + rand(-1, 1))));
        $ir->execute([$uid, date('Y-m-d', strtotime("-$d days")), $humor, $sono, 'Registro de teste']);
        $rid = (int)$pdo->lastInsertId();
        foreach (array_rand(array_flip($tagids), 2) as $t) $it->execute([$rid, $t]);
      }
    }
    $pdo->commit();
    $msg = "Criei $nu contas de teste com até $nd dias de registros cada. Entre em /login.php com o e-mail de uma delas e a senha teste12345 para ver o painel pelo lado do usuário.";
  } elseif ($acao === 'limpar_teste') {
    $n = $pdo->exec('DELETE FROM usuarios WHERE is_teste = 1');   // registros saem em cascata
    $msg = "Removi $n contas de teste e todos os registros delas.";
  }
}
$salvos = consulta('SELECT id,titulo,inicio,fim,incluir_teste,criado_em FROM relatorios_admin ORDER BY id DESC LIMIT 100');
$nt = (int)db()->query('SELECT COUNT(*) FROM usuarios WHERE is_teste = 1')->fetchColumn();
$ex = consulta('SELECT email FROM usuarios WHERE is_teste = 1 ORDER BY id DESC LIMIT 3');
topo('Relatórios'); ?>
<main class="container py-4" style="max-width:900px">
  <h1 class="h3 mb-3">Relatórios do administrador</h1>
  <?php if ($msg): ?><div class="alert alert-success" role="status"><?= e($msg) ?></div><?php endif; ?>
  <?php if ($erro): ?><div class="alert alert-danger" role="alert"><?= e($erro) ?></div><?php endif; ?>

  <div class="card p-4 mb-4">
    <h2 class="h5">Gerar novo relatório</h2>
    <p class="text-secondary small">Resumo agregado e anônimo do período. Você pode gerar quantos quiser; cada um fica salvo abaixo.</p>
    <form method="post" class="row g-3">
      <input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="acao" value="gerar">
      <div class="col-12"><label class="form-label" for="titulo">Título (opcional)</label><input class="form-control" id="titulo" name="titulo" maxlength="150"></div>
      <div class="col-sm-6"><label class="form-label" for="inicio">De</label><input class="form-control" type="date" id="inicio" name="inicio" value="<?= date('Y-m-d', strtotime('-29 days')) ?>" required></div>
      <div class="col-sm-6"><label class="form-label" for="fim">Até</label><input class="form-control" type="date" id="fim" name="fim" value="<?= date('Y-m-d') ?>" required></div>
      <div class="col-12 form-check ms-2"><input class="form-check-input" type="checkbox" id="teste" name="teste" value="1" <?= $nt ? 'checked' : '' ?>><label class="form-check-label" for="teste">Incluir contas de teste</label></div>
      <div class="col-12"><button class="btn btn-primary">Gerar relatório</button></div>
    </form>
  </div>

  <div class="card p-4 mb-4">
    <h2 class="h5">Dados de teste</h2>
    <p class="text-secondary small">Cria contas fictícias com registros aleatórios para você conferir gráficos e relatórios. Elas aparecem marcadas como “teste” e não entram nos relatórios, a menos que você marque a opção acima.</p>
    <form method="post" class="row g-2 align-items-end">
      <input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="acao" value="teste">
      <div class="col-sm-4"><label class="form-label" for="usuarios">Contas (1 a 30)</label><input class="form-control" type="number" id="usuarios" name="usuarios" min="1" max="30" value="5"></div>
      <div class="col-sm-4"><label class="form-label" for="dias">Dias (1 a 90)</label><input class="form-control" type="number" id="dias" name="dias" min="1" max="90" value="30"></div>
      <div class="col-sm-4"><button class="btn btn-outline-primary w-100">Criar dados de teste</button></div>
    </form>
    <?php if ($nt): ?>
      <p class="small mt-3 mb-2">Há <strong><?= $nt ?></strong> contas de teste (senha <code>teste12345</code>). Exemplo: <?= e(implode(', ', array_column($ex, 'email'))) ?></p>
      <form method="post" onsubmit="return confirm('Remover todas as contas de teste e seus registros?')">
        <input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="acao" value="limpar_teste">
        <button class="btn btn-sm btn-outline-danger">Remover todos os dados de teste</button>
      </form>
    <?php endif; ?>
  </div>

  <h2 class="h5">Relatórios salvos</h2>
  <?php if (!$salvos): ?><p class="text-secondary">Nenhum relatório gerado ainda.</p><?php endif; ?>
  <?php foreach ($salvos as $r): ?>
    <div class="card p-3 mb-2 d-flex flex-row justify-content-between align-items-center gap-2">
      <div><a class="fw-semibold" href="admin_relatorio.php?id=<?= (int)$r['id'] ?>"><?= e($r['titulo']) ?></a>
        <div class="small text-secondary">Período <?= date('d/m/Y', strtotime($r['inicio'])) ?> a <?= date('d/m/Y', strtotime($r['fim'])) ?> · gerado em <?= date('d/m/Y H:i', strtotime($r['criado_em'])) ?><?= $r['incluir_teste'] ? ' · com contas de teste' : '' ?></div></div>
      <form method="post" onsubmit="return confirm('Excluir este relatório?')">
        <input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="acao" value="excluir"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
        <button class="btn btn-sm btn-outline-danger">Excluir</button></form>
    </div>
  <?php endforeach; ?>
</main>
<?php rodape();
