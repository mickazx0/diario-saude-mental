<?php require 'config.php'; exigir_login(); checar_csrf(); $uid = $_SESSION['uid'];
$data = $_POST['data'] ?? '';
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data) || $data > date('Y-m-d')) $data = date('Y-m-d');
$humor = max(1, min(5, (int)($_POST['humor'] ?? 3)));
$horas = max(0, min(24, (float)($_POST['sono_horas'] ?? 0)));
$pdo = db(); $pdo->beginTransaction();
$pdo->prepare('INSERT INTO registros (usuario_id,data,humor,sono_horas,nota) VALUES (?,?,?,?,?)
  ON DUPLICATE KEY UPDATE humor=VALUES(humor), sono_horas=VALUES(sono_horas), nota=VALUES(nota)')
  ->execute([$uid, $data, $humor, $horas, trim($_POST['nota'] ?? '')]);
$st = $pdo->prepare('SELECT id FROM registros WHERE usuario_id=? AND data=?'); $st->execute([$uid, $data]);
$rid = (int)$st->fetchColumn();
$pdo->prepare('DELETE FROM registro_tags WHERE registro_id=?')->execute([$rid]);
$ins = $pdo->prepare('INSERT IGNORE INTO registro_tags (registro_id,tag_id) SELECT ?, id FROM tags WHERE id=?');
foreach ((array)($_POST['tags'] ?? []) as $tid) $ins->execute([$rid, (int)$tid]);
$pdo->commit();
header('Location: dashboard.php');
