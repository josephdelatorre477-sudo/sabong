<?php
require __DIR__ . '/config.php';
if (empty($_SESSION['ok'])) { header('Location: ./'); exit; }
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
try {
  $pdo = db();
  $q = $pdo->prepare('SELECT f.*, COALESCE(e.event_name, "") AS event_name FROM fights f LEFT JOIN events e ON e.event_date=f.event_date ORDER BY f.event_date DESC, f.no');
  $q->execute(); $rows = $q->fetchAll();
} catch (Throwable $e) { http_response_code(500); exit('Hindi mabuksan ang report: ' . h($e->getMessage())); }
function reportResult($r) {
  if ($r['winner'] === 'draw') return 'DRAW';
  if ($r['winner'] === '') return 'PENDING';
  $ms = ($r['meron_side'] ?? 'a') === 'b' ? 'b' : 'a';
  return $r['winner'] === $ms ? 'MERON' : 'WALA';
}
?>
<!doctype html><html lang="fil"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Reports · Maasin Cockpit Arena</title>
<script>window.tailwind=window.tailwind||{};window.tailwind.config={darkMode:'class'};try{if(localStorage.getItem('mca-theme')==='dark')document.documentElement.classList.add('dark')}catch(e){}</script>
<script src="https://cdn.tailwindcss.com"></script>
<style>body{font-family:"Segoe UI",system-ui,sans-serif}html.dark{color-scheme:dark}html.dark body{background:#171614;color:#f5f5f4}html.dark .report-card{background:#1c1917;border-color:#44403c}html.dark th{background:#292524;color:#e7e5e4}html.dark td{border-color:#44403c}html.dark tbody tr:hover{background:#292524}@media print{.no-print{display:none!important}body{background:#fff!important;color:#000!important}main{max-width:none!important;padding:0!important}}</style>
</head><body class="min-h-screen bg-stone-100 text-stone-900 dark:bg-stone-950 dark:text-stone-100">
<header class="no-print flex flex-wrap items-center gap-3 bg-stone-900 px-4 py-3 text-white"><h1 class="mr-auto text-lg font-extrabold tracking-wide">REPORTS · MAASIN COCKPIT ARENA</h1><a class="rounded border border-stone-500 px-3 py-2 text-sm hover:bg-stone-700" href="./">Bumalik</a><a class="rounded bg-amber-400 px-3 py-2 text-sm font-bold text-stone-900 hover:bg-amber-300" href="export.php">Export CSV</a><button id="themeToggle" class="rounded border border-stone-500 px-3 py-2 text-sm hover:bg-stone-700">Dark mode</button></header>
<main class="mx-auto max-w-screen-2xl p-3 sm:p-6"><div class="report-card overflow-hidden rounded-xl border border-stone-200 bg-white shadow"><div class="overflow-x-auto"><table class="w-full min-w-[900px] border-collapse text-left text-sm"><thead class="sticky top-0 bg-stone-200 uppercase text-stone-700"><tr><?php foreach (['Petsa','Event','Fight #','Entry A','Parada A','Entry B','Parada B','Resulta','Refund sa Draw','Kita ng Bahay'] as $head) echo '<th class="px-3 py-3">'.h($head).'</th>'; ?></tr></thead><tbody>
<?php foreach ($rows as $r): $result=reportResult($r); $refund=$result==='DRAW'?(int)$r['a_parada']+(int)$r['b_parada']:null; ?><tr class="border-t border-stone-200 hover:bg-amber-50"><td class="px-3 py-2 whitespace-nowrap"><?=h($r['event_date'])?></td><td class="px-3 py-2"><?=h($r['event_name'] ?: '—')?></td><td class="px-3 py-2 text-center font-bold"><?= (int)$r['no'] ?></td><td class="px-3 py-2"><?=h($r['a_name'])?></td><td class="px-3 py-2 text-right">₱ <?=number_format((int)$r['a_parada'])?></td><td class="px-3 py-2"><?=h($r['b_name'])?></td><td class="px-3 py-2 text-right">₱ <?=number_format((int)$r['b_parada'])?></td><td class="px-3 py-2 font-bold <?= $result==='DRAW'?'text-amber-700 dark:text-amber-300':'' ?>"><?=h($result)?></td><td class="px-3 py-2 text-right"><?=$refund===null?'—':'₱ '.number_format($refund)?></td><td class="px-3 py-2 text-right"><?=$result==='DRAW'?'₱ 0':'—'?></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="10" class="px-4 py-8 text-center text-stone-500">Wala pang datos sa report.</td></tr><?php endif; ?>
</tbody></table></div><p class="border-t border-stone-200 px-4 py-3 text-xs text-stone-500 dark:border-stone-700 dark:text-stone-400">Ang Refund sa Draw ay kabuuan ng dalawang aggregate parada. Report record lamang ito; hindi nagsasagawa ng aktuwal na payout ang system.</p></div></main>
<script>try{if(localStorage.getItem('mca-theme')==='dark')document.documentElement.classList.add('dark')}catch(e){}const b=document.getElementById('themeToggle');function sync(){const d=document.documentElement.classList.contains('dark');b.textContent=d?'Light mode':'Dark mode'}sync();b.onclick=()=>{document.documentElement.classList.toggle('dark');try{localStorage.setItem('mca-theme',document.documentElement.classList.contains('dark')?'dark':'light')}catch(e){}sync()};</script>
</body></html>
