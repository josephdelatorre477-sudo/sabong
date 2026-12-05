<?php
require __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function out($x) { echo json_encode($x, JSON_UNESCAPED_UNICODE); exit; }
function fail($m, $c = 400) { http_response_code($c); out(['error' => $m]); }
function upperName($s) { return function_exists('mb_strtoupper') ? mb_strtoupper($s, 'UTF-8') : strtoupper($s); }
if (empty($_SESSION['ok'])) fail('login', 401);
$admin = ($_SESSION['role'] ?? '') === 'encoder';
$need = function () use ($admin) { if (!$admin) fail('Hindi pwede sa PC na ito.', 403); };
$in = json_decode(file_get_contents('php://input'), true) ?: [];
$a  = $_GET['a'] ?? '';
$okDate = fn($s) => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$s) ? $s : date('Y-m-d');
try {
  $d = db();
  $get = function ($id) use ($d) {
    $s = $d->prepare('SELECT * FROM fights WHERE id=?'); $s->execute([$id]);
    return $s->fetch() ?: fail('wala');
  };
  switch ($a) {
    case 'list':
      $s = $d->prepare('SELECT * FROM fights WHERE event_date=? ORDER BY no'); $s->execute([$okDate($_GET['date'] ?? '')]);
      $owners = $d->prepare('SELECT name FROM owners ORDER BY name'); $owners->execute();
      out(['role' => $_SESSION['role'], 'fights' => $s->fetchAll(), 'owners' => $owners->fetchAll(PDO::FETCH_COLUMN)]);

    case 'event':
      $dt = $okDate($_GET['date'] ?? ($in['date'] ?? ''));
      if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $s = $d->prepare('SELECT event_name FROM events WHERE event_date=?'); $s->execute([$dt]);
        $row = $s->fetch(); out(['event_name' => $row['event_name'] ?? '']);
      }
      $need();
      $name = function_exists('mb_substr') ? mb_substr(trim((string)($in['event_name'] ?? '')), 0, 120, 'UTF-8') : substr(trim((string)($in['event_name'] ?? '')), 0, 120);
      $s = $d->prepare('INSERT INTO events(event_date,event_name) VALUES(?,?) ON DUPLICATE KEY UPDATE event_name=VALUES(event_name)');
      $s->execute([$dt, $name]); out(['event_name' => $name]);

    case 'add':
      $need();
      $dt = $okDate($in['date'] ?? '');
      $s = $d->prepare('INSERT INTO fights(event_date,no) SELECT ?,COALESCE(MAX(no),0)+1 FROM fights WHERE event_date=?');
      $s->execute([$dt, $dt]); out(['ok' => 1]);

    case 'save':
      $f = $get((int)($in['id'] ?? 0)); $k = $in['field'] ?? ''; $v = $in['value'] ?? '';
      if (!$admin && !in_array($k, ['a_parada', 'b_parada'], true)) fail('Pusta lang ang pwedeng i-edit sa PC na ito.', 403);
      if (in_array($k, ['a_name', 'b_name'], true)) {
        $v = upperName(trim((string)$v));
        $v = function_exists('mb_substr') ? mb_substr($v, 0, 80, 'UTF-8') : substr($v, 0, 80);
      }
      elseif (in_array($k, ['a_parada', 'b_parada'], true)) {
        $v = max(0, (int)preg_replace('/\D/', '', (string)$v));
        if ($f['printed'] && (int)$f[$k] !== $v) {
          $s = $d->prepare('INSERT INTO parada_log(fight_id,side,old_val,new_val,at) VALUES(?,?,?,?,?)');
          $s->execute([$f['id'], $k[0], $f[$k], $v, date('Y-m-d H:i:s')]);
          $s = $d->prepare('UPDATE fights SET rev=rev+1 WHERE id=?'); $s->execute([$f['id']]);
        }
        // Meron = mas malaki ang parada. Kapag pantay, mananatili ang dating Meron.
        $pa = $k === 'a_parada' ? $v : (int)$f['a_parada']; $pb = $k === 'b_parada' ? $v : (int)$f['b_parada'];
        $side = $f['meron_side']; if ($pa > $pb) $side = 'a'; elseif ($pb > $pa) $side = 'b';
        $s = $d->prepare('UPDATE fights SET meron_side=? WHERE id=?'); $s->execute([$side, $f['id']]);
      }
      elseif ($k === 'winner') $v = in_array($v, ['a', 'b', 'draw'], true) ? $v : '';
      else fail('field');
      // Field name is restricted to the explicit whitelist above.
      $s = $d->prepare("UPDATE fights SET $k=? WHERE id=?"); $s->execute([$v, $f['id']]);
      out($get($f['id']));

    case 'reg':   // print ng registration slip: i-save ang pangalan sa autocomplete
      $need();
      $f = $get((int)($in['id'] ?? 0)); $side = ($in['side'] ?? '') === 'b' ? 'b' : 'a';
      if ($f[$side . '_name'] === '') fail('walang-pangalan');
      $s = $d->prepare('INSERT IGNORE INTO owners(name) VALUES(?)'); $s->execute([$f[$side . '_name']]);
      out($f);

    case 'final':
      $f = $get((int)($in['id'] ?? 0));
      $s = $d->prepare('UPDATE fights SET printed=1 WHERE id=?'); $s->execute([$f['id']]);
      foreach (['a_name', 'b_name'] as $c) if ($f[$c] !== '') {
        $s = $d->prepare('INSERT IGNORE INTO owners(name) VALUES(?)'); $s->execute([$f[$c]]);
      }
      out($get($f['id']));

    case 'del':
      $need();
      $id = (int)($in['id'] ?? 0);
      $s = $d->prepare('DELETE FROM parada_log WHERE fight_id=?'); $s->execute([$id]);
      $s = $d->prepare('DELETE FROM fights WHERE id=?'); $s->execute([$id]);
      out(['ok' => 1]);

    default: fail('aksyon');
  }
} catch (Throwable $e) { http_response_code(500); out(['error' => 'db: ' . $e->getMessage()]); }
