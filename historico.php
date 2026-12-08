<?php require 'config.php'; exigir_login(); $uid = $_SESSION['uid'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  checar_csrf();
  db()->prepare('DELETE FROM registros WHERE id=? AND usuario_id=?')->execute([(int)$_POST['id'], $uid]);
  header('Location: historico.php?' . http_build_query(array_intersect_key($_GET, ['mes' => 1, 'humor' => 1]))); exit;
}
$mes = $_GET['mes'] ?? ''; $hum = (int)($_GET['humor'] ?? 0);
$regs = buscar_registros($uid, $mes, $hum);
topo('Histórico'); ?>
<main class="container py-4" style="max-width:820px">
  <h1 class="h3 mb-3">Histórico</h1>
  <form class="row g-2 mb-4" method="get">
    <div class="col-sm-4"><label class="form-label small" for="mes">Mês</label><input class="form-control" type="month" id="mes" name="mes" value="<?= e($mes) ?>"></div>
    <div class="col-sm-4"><label class="form-label small" for="humor">Humor</label>
      <select class="form-select" id="humor" name="humor"><option value="0">Todos</option>
        <?php foreach (HUMORES as $v => [$emo, $n]): ?><option value="<?= $v ?>" <?= $hum == $v ? 'selected' : '' ?>><?= $emo ?> <?= $n ?></option><?php endforeach; ?></select></div>
    <div class="col-sm-4 d-flex align-items-end gap-2"><button class="btn btn-primary">Filtrar</button><a class="btn btn-outline-secondary" href="historico.php">Limpar</a>
      <a class="btn btn-outline-primary ms-auto" href="relatorio.php<?= $mes ? '?mes=' . e($mes) : '' ?>">Relatório</a></div>
  </form>
  <?php if (!$regs): ?><p class="text-secondary">Nenhum registro encontrado para esse filtro.</p><?php endif; ?>
  <?php foreach ($regs as $r): [$emo, $nome] = HUMORES[$r['humor']]; ?>
    <article class="card item-registro h<?= (int)$r['humor'] ?>b p-3 mb-2">
      <div class="d-flex justify-content-between gap-2">
        <div><strong><?= date('d/m/Y', strtotime($r['data'])) ?></strong> · <?= $emo ?> <?= $nome ?> · <?= e($r['sono_horas']) ?> h de sono
          <?php if ($r['tags']): ?><div class="small text-secondary mt-1"><?= e($r['tags']) ?></div><?php endif; ?>
          <?php if ($r['nota']): ?><p class="mb-0 mt-2"><?= nl2br(e($r['nota'])) ?></p><?php endif; ?></div>
        <div class="text-nowrap">
          <a class="btn btn-sm btn-outline-primary" href="checkin.php?data=<?= e($r['data']) ?>">Editar</a>
          <form class="d-inline" method="post" onsubmit="return confirm('Excluir este registro?')">
            <input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
            <button class="btn btn-sm btn-outline-danger">Excluir</button></form>
        </div>
      </div>
    </article>
  <?php endforeach; ?>
</main>
<?php rodape();
