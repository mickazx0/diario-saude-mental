<?php require 'config.php'; exigir_login(); $uid = $_SESSION['uid'];
$mes = preg_match('/^\d{4}-\d{2}$/', $_GET['mes'] ?? '') ? $_GET['mes'] : date('Y-m');
$regs = array_reverse(buscar_registros($uid, $mes));
$med = fn($k) => $regs ? array_sum(array_column($regs, $k)) / count($regs) : null;
$st = db()->prepare('SELECT t.nome, COUNT(*) c FROM registro_tags rt JOIN tags t ON t.id=rt.tag_id JOIN registros r ON r.id=rt.registro_id
  WHERE r.usuario_id=? AND t.tipo="gatilho" AND DATE_FORMAT(r.data,"%Y-%m")=? GROUP BY t.id ORDER BY c DESC LIMIT 5');
$st->execute([$uid, $mes]); $top = $st->fetchAll();
topo('Relatório'); ?>
<main class="container py-4" style="max-width:820px">
  <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3 no-print">
    <form class="d-flex gap-2" method="get"><input class="form-control" type="month" name="mes" value="<?= e($mes) ?>" aria-label="Mês"><button class="btn btn-outline-primary">Ver</button></form>
    <button class="btn btn-primary" onclick="window.print()">Gerar relatório (PDF/Impressão)</button>
  </div>
  <h1 class="h3">Relatório de <?= date('m/Y', strtotime($mes . '-01')) ?> — <?= e($_SESSION['nome']) ?></h1>
  <p>Registros: <strong><?= count($regs) ?></strong> · Humor médio: <strong><?= num($med('humor')) ?>/5</strong> · Sono médio: <strong><?= num($med('sono_horas')) ?> h</strong></p>
  <?php if ($top): ?><p>Gatilhos mais frequentes: <?php foreach ($top as $t) echo e($t['nome']) . ' (' . $t['c'] . '×)  '; ?></p><?php endif; ?>
  <div class="table-responsive"><table class="table table-sm">
    <thead><tr><th>Data</th><th>Humor</th><th>Sono</th><th>Hábitos e gatilhos</th><th>Anotação</th></tr></thead><tbody>
    <?php foreach ($regs as $r): ?><tr><td><?= date('d/m', strtotime($r['data'])) ?></td><td><?= HUMORES[$r['humor']][0] ?> <?= $r['humor'] ?></td><td><?= e($r['sono_horas']) ?> h</td><td><?= e($r['tags']) ?></td><td><?= e($r['nota']) ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
  <?php if (!$regs): ?><p class="text-secondary">Sem registros neste mês.</p><?php endif; ?>
  <p class="small text-secondary">Ferramenta de autoconhecimento. Não substitui acompanhamento médico ou psicológico.</p>
</main>
<?php rodape();
