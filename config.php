<?php
const DB_HOST = 'localhost', DB_NAME = 'diario_saude', DB_USER = 'root', DB_PASS = '';
const HUMORES = [1 => ['😞','Péssimo'], 2 => ['🙁','Ruim'], 3 => ['😐','Neutro'], 4 => ['🙂','Bom'], 5 => ['😄','Ótimo']];

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

function db(): PDO {
  static $p;
  return $p ??= new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
}
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function exigir_login(): void { if (empty($_SESSION['uid'])) { header('Location: login.php'); exit; } }
function exigir_admin(): void {
  if (!empty($_SESSION['uid'])) {
    $st = db()->prepare('SELECT is_admin FROM usuarios WHERE id = ?'); $st->execute([$_SESSION['uid']]);
    if ((int)$st->fetchColumn() === 1) return;
  }
  header('Location: admin_login.php'); exit;
}
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function checar_csrf(): void {
  if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(400); exit('Sessão expirada. Recarregue a página.'); }
}
function num($x, $d = 1): string { return $x === null ? '–' : number_format($x, $d, ',', '.'); }

/** Registros do usuário com tags concatenadas; filtros opcionais de mês (AAAA-MM) e humor. */
function buscar_registros(int $uid, string $mes = '', int $humor = 0): array {
  $sql = 'SELECT r.*, GROUP_CONCAT(t.nome ORDER BY t.nome SEPARATOR ", ") tags FROM registros r
          LEFT JOIN registro_tags rt ON rt.registro_id = r.id LEFT JOIN tags t ON t.id = rt.tag_id WHERE r.usuario_id = ?';
  $p = [$uid];
  if (preg_match('/^\d{4}-\d{2}$/', $mes)) { $sql .= ' AND DATE_FORMAT(r.data, "%Y-%m") = ?'; $p[] = $mes; }
  if ($humor >= 1 && $humor <= 5) { $sql .= ' AND r.humor = ?'; $p[] = $humor; }
  $st = db()->prepare($sql . ' GROUP BY r.id ORDER BY r.data DESC LIMIT 400');
  $st->execute($p);
  return $st->fetchAll();
}

function topo(string $titulo): void { $logado = !empty($_SESSION['uid']); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titulo) ?> · Diário de Saúde Mental</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-md bg-white border-bottom no-print"><div class="container">
  <a class="navbar-brand fw-bold" href="index.php">Diário de Saúde Mental</a>
  <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Abrir menu"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="menu"><ul class="navbar-nav ms-auto align-items-md-center gap-md-2">
  <?php if ($logado): ?>
    <?php if (!empty($_SESSION['admin'])): ?>
    <li class="nav-item"><a class="nav-link" href="admin.php">Contas</a></li>
    <li class="nav-item"><a class="nav-link" href="admin_relatorios.php">Relatórios</a></li>
  <?php else: ?>
    <li class="nav-item"><a class="nav-link" href="dashboard.php">Painel</a></li>
    <li class="nav-item"><a class="nav-link" href="historico.php">Histórico</a></li>
    <li class="nav-item"><a class="nav-link" href="relatorio.php">Relatório</a></li>
    <li class="nav-item"><a class="nav-link" href="conta.php">Minha conta</a></li>
  <?php endif; ?>
    <li class="nav-item"><a class="nav-link" href="logout.php">Sair</a></li>
  <?php else: ?>
    <li class="nav-item"><a class="nav-link" href="login.php">Entrar</a></li>
    <li class="nav-item"><a class="btn btn-primary" href="cadastro.php">Criar conta</a></li>
  <?php endif; ?>
  </ul></div>
</div></nav>
<?php }

function rodape(string $scripts = ''): void { ?>
<footer class="container py-4 mt-5 border-top small text-secondary no-print">
  Esta plataforma é uma ferramenta de autoconhecimento e <strong>não substitui acompanhamento médico ou psicológico</strong>.
  Se precisar de apoio emocional, ligue para o <strong>CVV: 188</strong> (24 horas, gratuito).
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $scripts ?>
</body></html>
<?php }
