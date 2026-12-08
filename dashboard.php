<?php require 'config.php'; exigir_login(); $uid = $_SESSION['uid'];
$st = db()->prepare('SELECT data,humor,sono_horas FROM registros WHERE usuario_id=? AND data>=? ORDER BY data');
$st->execute([$uid, date('Y-m-d', strtotime('-29 days'))]); $r30 = $st->fetchAll();
$sem = array_values(array_filter($r30, fn($r) => $r['data'] >= date('Y-m-d', strtotime('-6 days'))));
$med = fn($a, $k) => $a ? array_sum(array_column($a, $k)) / count($a) : null;

$st = db()->prepare('SELECT data FROM registros WHERE usuario_id=? ORDER BY data DESC LIMIT 400');
$st->execute([$uid]); $datas = array_flip(array_column($st->fetchAll(), 'data'));
$fez = isset($datas[date('Y-m-d')]);
$d = strtotime($fez ? 'today' : 'yesterday'); $seq = 0;
while (isset($datas[date('Y-m-d', $d)])) { $seq++; $d = strtotime('-1 day', $d); }

topo('Painel'); ?>
<main class="container py-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="h3 mb-0">Olá, <?= e(explode(' ', $_SESSION['nome'])[0]) ?></h1>
    <a class="btn btn-primary btn-lg" href="checkin.php"><?= $fez ? 'Editar o registro de hoje' : 'Registrar meu dia' ?></a>
  </div>
  <div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card p-3"><div class="text-secondary small">Média de humor (7 dias)</div><div class="stat"><?= num($med($sem, 'humor')) ?><small class="fs-6 text-secondary"> / 5</small></div></div></div>
    <div class="col-md-4"><div class="card p-3"><div class="text-secondary small">Média de sono (7 dias)</div><div class="stat"><?= num($med($sem, 'sono_horas')) ?><small class="fs-6 text-secondary"> h</small></div></div></div>
    <div class="col-md-4"><div class="card p-3"><div class="text-secondary small">Dias seguidos registrando</div><div class="stat"><?= $seq ?></div></div></div>
  </div>
  <div class="card p-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <h2 class="h5 mb-0">Evolução do humor e do sono</h2>
      <div class="btn-group btn-group-sm"><button class="btn btn-outline-primary" data-dias="7">7 dias</button><button class="btn btn-outline-primary active" data-dias="30">30 dias</button></div>
    </div>
    <?php if (count($r30) < 2): ?><p class="text-secondary mb-0 py-4">Registre pelo menos dois dias para ver o gráfico.</p>
    <?php else: ?><div class="grafico-box"><canvas id="grafico"></canvas></div><?php endif; ?>
  </div>
</main>
<?php rodape('<script>window.DADOS=' . json_encode($r30, JSON_HEX_TAG) . ';</script><script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script><script src="assets/app.js"></script>');
