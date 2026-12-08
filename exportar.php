<?php require 'config.php'; exigir_login(); $uid = $_SESSION['uid'];
$st = db()->prepare('SELECT nome, email, consentimento_em, criado_em FROM usuarios WHERE id=?'); $st->execute([$uid]); $u = $st->fetch();
$regs = array_reverse(buscar_registros($uid));
$formato = ($_GET['formato'] ?? 'json') === 'csv' ? 'csv' : 'json';
$arq = 'meus-dados-diario-' . date('Y-m-d');

if ($formato === 'json') {
  header('Content-Type: application/json; charset=utf-8');
  header('Content-Disposition: attachment; filename="' . $arq . '.json"');
  echo json_encode(['conta' => $u, 'registros' => array_map(fn($r) => [
    'data' => $r['data'], 'humor' => (int)$r['humor'], 'sono_horas' => (float)$r['sono_horas'],
    'habitos_e_gatilhos' => $r['tags'] ? explode(', ', $r['tags']) : [], 'nota' => $r['nota']], $regs)],
    JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
  exit;
}
// CSV com ';' e BOM para abrir corretamente no Excel em português
$seguro = fn($v) => preg_match('/^[=+\-@\t\r]/', (string)$v) ? "'" . $v : $v;  // evita fórmulas no Excel
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $arq . '.csv"');
$o = fopen('php://output', 'w'); fwrite($o, "\xEF\xBB\xBF");
fputcsv($o, ['data', 'humor', 'sono_horas', 'habitos_e_gatilhos', 'nota'], ';');
foreach ($regs as $r) fputcsv($o, [$r['data'], $r['humor'], $r['sono_horas'], $seguro($r['tags']), $seguro($r['nota'])], ';');
