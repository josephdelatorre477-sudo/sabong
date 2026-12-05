<?php
require __DIR__ . '/config.php';
if (empty($_SESSION['ok'])) { http_response_code(401); exit('Kailangan munang mag-login.'); }
try {
  $pdo = db();
  $q = $pdo->prepare('SELECT f.*, COALESCE(e.event_name, "") AS event_name FROM fights f LEFT JOIN events e ON e.event_date=f.event_date ORDER BY f.event_date, f.no');
  $q->execute();
  $rows = $q->fetchAll();
} catch (Throwable $e) {
  http_response_code(500); exit('Hindi ma-export ang datos: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}
function csvText($value) {
  $value = (string)$value;
  return preg_match('/^[\t\r ]*[=+\-@]/', $value) ? "'" . $value : $value;
}
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="maasin-cockpit-report-' . date('Y-m-d') . '.csv"');
header('Cache-Control: no-store');
$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM para maayos buksan sa Excel.
fputcsv($out, ['Petsa', 'Event', 'Fight #', 'Entry A', 'Parada A', 'Entry B', 'Parada B', 'Meron', 'Meron Parada', 'Wala', 'Wala Parada', 'Resulta', 'Refund sa Draw', 'Kita ng Bahay']);
foreach ($rows as $r) {
  $ms = ($r['meron_side'] ?? 'a') === 'b' ? 'b' : 'a';
  $ws = $ms === 'a' ? 'b' : 'a';
  if ($r['winner'] === 'draw') $result = 'DRAW';
  elseif ($r['winner'] === '') $result = 'PENDING';
  else $result = $r['winner'] === $ms ? 'MERON' : 'WALA';
  $refund = $result === 'DRAW' ? (int)$r['a_parada'] + (int)$r['b_parada'] : '';
  $house = $result === 'DRAW' ? 0 : '';
  fputcsv($out, [
    $r['event_date'], csvText($r['event_name']), (int)$r['no'], csvText($r['a_name']), (int)$r['a_parada'],
    csvText($r['b_name']), (int)$r['b_parada'], csvText($r[$ms . '_name']), (int)$r[$ms . '_parada'],
    csvText($r[$ws . '_name']), (int)$r[$ws . '_parada'], $result, $refund, $house
  ]);
}
fclose($out);
