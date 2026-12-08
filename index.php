<?php require 'config.php';
if (!empty($_SESSION['uid'])) { header('Location: dashboard.php'); exit; }
$ex = []; $h = [3,2,3,4,3,4,5,4,3,4,4,5,4,5]; $s = [6,5,6.5,7,6,7.5,8,7,6.5,7,7.5,8,7,8];
foreach ($h as $i => $v) $ex[] = ['data' => date('Y-m-d', strtotime('-' . (13 - $i) . ' days')), 'humor' => $v, 'sono_horas' => $s[$i]];
topo('Início'); ?>
<main class="container">
  <?php if (isset($_GET['excluida'])): ?><div class="alert alert-success mt-3" role="alert">Sua conta e todos os seus registros foram excluídos.</div><?php endif; ?>
  <section class="hero row align-items-center g-4">
    <div class="col-lg-6">
      <h1>Entenda como seus dias influenciam seu humor.</h1>
      <p class="lead text-secondary">Registre humor, sono e gatilhos de estresse em menos de um minuto. Os gráficos mostram o que se repete.</p>
      <a class="btn btn-primary btn-lg me-2" href="cadastro.php">Criar conta</a>
      <a class="btn btn-outline-primary btn-lg" href="login.php">Entrar</a>
    </div>
    <div class="col-lg-6"><div class="card p-3">
      <div class="small text-secondary mb-2">Exemplo de gráfico com dados fictícios</div>
      <div class="grafico-box"><canvas id="grafico"></canvas></div>
    </div></div>
  </section>
  <section class="row g-3 text-center">
    <div class="col-md-4"><div class="card p-3 h-100"><h2 class="h5">Check-in rápido</h2><p class="mb-0 text-secondary">Humor, horas de sono, hábitos e uma anotação opcional.</p></div></div>
    <div class="col-md-4"><div class="card p-3 h-100"><h2 class="h5">Gráficos simples</h2><p class="mb-0 text-secondary">Veja a linha do tempo do humor ao lado do sono.</p></div></div>
    <div class="col-md-4"><div class="card p-3 h-100"><h2 class="h5">Relatório para impressão</h2><p class="mb-0 text-secondary">Leve o resumo do mês para uma consulta com seu psicólogo.</p></div></div>
  </section>
</main>
<?php rodape('<script>window.DADOS=' . json_encode($ex) . ';</script><script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script><script src="assets/app.js"></script>');
