<?php require 'config.php'; exigir_login(); $uid = $_SESSION['uid'];
$data = $_GET['data'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data) || $data > date('Y-m-d')) $data = date('Y-m-d');
$st = db()->prepare('SELECT * FROM registros WHERE usuario_id=? AND data=?'); $st->execute([$uid, $data]); $reg = $st->fetch();
$marcadas = [];
if ($reg) { $st = db()->prepare('SELECT tag_id FROM registro_tags WHERE registro_id=?'); $st->execute([$reg['id']]); $marcadas = array_column($st->fetchAll(), 'tag_id'); }
$tags = db()->query('SELECT * FROM tags ORDER BY tipo, nome')->fetchAll();
$grupos = ['habito' => 'Hábitos do dia', 'gatilho' => 'Gatilhos de estresse'];
topo('Check-in'); ?>
<main class="container py-4" style="max-width:640px">
  <div class="card p-4">
    <h1 class="h3 mb-1"><?= $reg ? 'Editar registro' : 'Como foi seu dia?' ?></h1>
    <p class="text-secondary"><?= date('d/m/Y', strtotime($data)) ?></p>
    <form method="post" action="salvar.php">
      <input type="hidden" name="csrf" value="<?= csrf() ?>"><input type="hidden" name="data" value="<?= e($data) ?>">
      <fieldset class="mb-4"><legend class="h6">Humor</legend><div class="humores">
        <?php foreach (HUMORES as $v => [$emo, $nome]): ?>
          <input type="radio" class="btn-check" name="humor" id="h<?= $v ?>" value="<?= $v ?>" required <?= ($reg['humor'] ?? 0) == $v ? 'checked' : '' ?>>
          <label class="btn btn-outline-primary" for="h<?= $v ?>"><span class="fs-2"><?= $emo ?></span><br><small><?= $nome ?></small></label>
        <?php endforeach; ?>
      </div></fieldset>
      <div class="mb-4">
        <label class="form-label h6" for="sono">Horas de sono: <output id="saida"><?= e($reg['sono_horas'] ?? 7) ?></output> h</label>
        <input type="range" class="form-range" id="sono" name="sono_horas" min="0" max="14" step="0.5" value="<?= e($reg['sono_horas'] ?? 7) ?>" oninput="saida.value=this.value">
      </div>
      <?php foreach ($grupos as $tipo => $titulo): ?>
        <fieldset class="mb-4"><legend class="h6"><?= $titulo ?></legend><div class="d-flex flex-wrap gap-2">
          <?php foreach ($tags as $t) if ($t['tipo'] === $tipo): ?>
            <input type="checkbox" class="btn-check" name="tags[]" id="t<?= $t['id'] ?>" value="<?= $t['id'] ?>" <?= in_array($t['id'], $marcadas) ? 'checked' : '' ?>>
            <label class="btn btn-outline-<?= $tipo === 'habito' ? 'primary' : 'secondary' ?> rounded-pill btn-sm" for="t<?= $t['id'] ?>"><?= e($t['nome']) ?></label>
          <?php endif; ?>
        </div></fieldset>
      <?php endforeach; ?>
      <div class="mb-4"><label class="form-label h6" for="nota">Anotação (opcional)</label><textarea class="form-control" id="nota" name="nota" rows="3"><?= e($reg['nota'] ?? '') ?></textarea></div>
      <div class="d-flex gap-2"><button class="btn btn-primary flex-grow-1">Salvar registro</button><a class="btn btn-outline-secondary" href="dashboard.php">Cancelar</a></div>
    </form>
  </div>
</main>
<?php rodape();
