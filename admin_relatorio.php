<?php require 'config.php'; exigir_admin();
$st = db()->prepare('SELECT * FROM relatorios_admin WHERE id = ?'); $st->execute([(int)($_GET['id'] ?? 0)]);
$r = $st->fetch();
if (!$r) { header('Location: admin_relatorios.php'); exit; }
$d = json_decode($r['dados'], true); $res = $d['res'];
$dist = array_column($d['dist'], 'c', 'h'); $total = max(1, (int)$res['registros']);
topo($r['titulo']); ?>
<main class="container py-4" style="max-width:900px">
  <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3 no-print">
    <a href="admin_relatorios.php">&larr; Todos os relatórios</a>
    <button class="btn btn-primary" onclick="window.print()">Imprimir / salvar em PDF</button>
  </div>
  <h1 class="h3"><?= e($r['titulo']) ?></h1>
  <p class="text-secondary">Período <?= date('d/m/Y', strtotime($r['inicio'])) ?> a <?= date('d/m/Y', strtotime($r['fim'])) ?> · gerado em <?= date('d/m/Y H:i', strtotime($r['criado_em'])) ?><?= $r['incluir_teste'] ? ' · inclui contas de teste' : '' ?></p>
  <?php if ((int)$res['contas'] < 3 && (int)$res['registros'] > 0): ?>
    <div class="alert alert-warning">Poucas contas no período: com menos de 3 pessoas, os números podem permitir identificar alguém. Evite divulgar este relatório.</div>
  <?php endif; ?>
  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="card p-3"><div class="small text-secondary">Contas</div><div class="stat"><?= (int)$res['contas'] ?></div></div></div>
    <div class="col-6 col-md-3"><div class="card p-3"><div class="small text-secondary">Registros</div><div class="stat"><?= (int)$res['registros'] ?></div></div></div>
    <div class="col-6 col-md-3"><div class="card p-3"><div class="small text-secondary">Humor médio</div><div class="stat"><?= num($res['humor'] === null ? null : (float)$res['humor']) ?></div></div></div>
    <div class="col-6 col-md-3"><div class="card p-3"><div class="small text-secondary">Sono médio (h)</div><div class="stat"><?= num($res['sono'] === null ? null : (float)$res['sono']) ?></div></div></div>
  </div>
  <?php if (!$res['registros']): ?><p class="text-secondary">Não há registros neste período.</p><?php else: ?>
  <div class="card p-3 mb-4"><h2 class="h6">Registros por dia e humor médio</h2><div class="grafico-box"><canvas id="g"></canvas></div></div>
  <div class="row g-3">
    <div class="col-md-6"><div class="card p-3 h-100"><h2 class="h6">Distribuição do humor</h2>
      <?php foreach (HUMORES as $v => [$emo, $nome]): $c = (int)($dist[$v] ?? 0); ?>
        <div class="d-flex align-items-center gap-2 mb-2"><span style="width:110px"><?= $emo ?> <?= $nome ?></span>
          <div class="progress flex-grow-1" role="progressbar" aria-label="<?= e($nome) ?>"><div class="progress-bar" style="width:<?= round($c / $total * 100) ?>%"></div></div>
          <span class="small" style="width:70px"><?= $c ?> (<?= round($c / $total * 100) ?>%)</span></div>
      <?php endforeach; ?></div></div>
    <div class="col-md-6"><div class="card p-3 h-100"><h2 class="h6">Tags mais usadas</h2>
      <?php foreach ($d['tags'] as $t): ?><div class="d-flex justify-content-between border-bottom py-1"><span><?= e($t['nome']) ?> <small class="text-secondary">(<?= $t['tipo'] === 'gatilho' ? 'gatilho' : 'hábito' ?>)</small></span><strong><?= (int)$t['c'] ?>×</strong></div><?php endforeach; ?>
      <?php if (!$d['tags']) echo '<p class="text-secondary mb-0">Nenhuma tag usada.</p>'; ?></div></div>
  </div>
  <?php endif; ?>
  <p class="small text-secondary mt-4">Relatório agregado e anônimo: não contém nomes, e-mails nem anotações dos usuários.</p>
</main>
<?php rodape('<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script><script>
const D=' . json_encode($d['dias'], JSON_HEX_TAG) . ';
if(D.length&&document.getElementById("g")) new Chart(document.getElementById("g"),{type:"bar",data:{labels:D.map(x=>x.d.slice(8)+"/"+x.d.slice(5,7)),datasets:[
{type:"line",label:"Humor médio",data:D.map(x=>+x.humor),borderColor:"#3B82F6",backgroundColor:"#3B82F6",tension:.3,yAxisID:"y"},
{type:"bar",label:"Registros",data:D.map(x=>+x.c),backgroundColor:"rgba(16,185,129,.35)",yAxisID:"y1",order:2}]},
options:{responsive:true,maintainAspectRatio:false,scales:{y:{min:1,max:5,title:{display:true,text:"Humor"}},y1:{position:"right",beginAtZero:true,grid:{drawOnChartArea:false},title:{display:true,text:"Registros"}}}}});
</script>');
