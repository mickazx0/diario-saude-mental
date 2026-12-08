<?php require 'config.php'; exigir_admin();
$q = trim($_GET['q'] ?? '');
$sql = 'SELECT u.id,u.nome,u.email,u.is_admin,u.is_teste,u.criado_em,u.consentimento_em, COUNT(r.id) total, MAX(r.data) ultimo
        FROM usuarios u LEFT JOIN registros r ON r.usuario_id = u.id';
$p = [];
if ($q !== '') { $sql .= ' WHERE u.nome LIKE ? OR u.email LIKE ?'; $p = ["%$q%", "%$q%"]; }
$st = db()->prepare($sql . ' GROUP BY u.id ORDER BY u.criado_em DESC LIMIT 200'); $st->execute($p);
$contas = $st->fetchAll();
$n = db()->query('SELECT (SELECT COUNT(*) FROM usuarios WHERE is_admin=0) contas, (SELECT COUNT(*) FROM registros) regs,
  (SELECT COUNT(DISTINCT usuario_id) FROM registros WHERE data >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)) ativos')->fetch();
$dt = fn($d) => $d ? date('d/m/Y', strtotime($d)) : '–';
topo('Administração'); ?>
<main class="container py-4">
  <h1 class="h3 mb-3">Contas de usuários</h1>
  <div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card p-3"><div class="text-secondary small">Contas de usuários</div><div class="stat"><?= (int)$n['contas'] ?></div></div></div>
    <div class="col-md-4"><div class="card p-3"><div class="text-secondary small">Registros no total</div><div class="stat"><?= (int)$n['regs'] ?></div></div></div>
    <div class="col-md-4"><div class="card p-3"><div class="text-secondary small">Contas ativas (7 dias)</div><div class="stat"><?= (int)$n['ativos'] ?></div></div></div>
  </div>
  <form class="d-flex gap-2 mb-3" method="get">
    <input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Buscar por nome ou e-mail" aria-label="Buscar">
    <button class="btn btn-primary">Buscar</button>
  </form>
  <div class="card"><div class="table-responsive"><table class="table table-sm align-middle mb-0">
    <thead><tr><th>Nome</th><th>E-mail</th><th>Cadastro</th><th>Consentimento</th><th>Registros</th><th>Último registro</th></tr></thead><tbody>
    <?php foreach ($contas as $c): ?>
      <tr><td><?= e($c['nome']) ?> <?= $c['is_admin'] ? '<span class="badge text-bg-secondary">admin</span>' : '' ?><?= $c['is_teste'] ? ' <span class="badge text-bg-warning">teste</span>' : '' ?></td>
        <td><?= e($c['email']) ?></td><td><?= $dt($c['criado_em']) ?></td><td><?= $dt($c['consentimento_em']) ?></td>
        <td><?= (int)$c['total'] ?></td><td><?= $dt($c['ultimo']) ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$contas): ?><tr><td colspan="6" class="text-secondary p-3">Nenhuma conta encontrada.</td></tr><?php endif; ?>
    </tbody></table></div></div>
  <p class="small text-secondary mt-3">Por privacidade (LGPD), o administrador vê os dados da conta e as contagens de uso, mas não o conteúdo dos registros de humor, sono e anotações.</p>
</main>
<?php rodape();
