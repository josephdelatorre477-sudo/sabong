<?php
require __DIR__ . '/config.php';
if (isset($_GET['out'])) { session_destroy(); header('Location: ./'); exit; }
$bad = false;
if (isset($_POST['pw'])) {
  $pw = (string)$_POST['pw'];
  if (hash_equals(PASSWORD_ENCODER, $pw)) { $_SESSION['ok'] = 1; $_SESSION['role'] = 'encoder'; header('Location: ./'); exit; }
  if (hash_equals(PASSWORD_EDITOR, $pw))  { $_SESSION['ok'] = 1; $_SESSION['role'] = 'editor';  header('Location: ./'); exit; }
  $bad = true;
}
if (empty($_SESSION['ok'])) { ?>
<!DOCTYPE html><html lang="fil"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login · Maasin Cockpit Arena</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>body{font-family:"Segoe UI",system-ui,sans-serif}</style></head>
<body class="grid min-h-screen place-items-center bg-stone-100 px-4 text-stone-900">
<form method="post" class="grid w-full max-w-sm gap-4 rounded-2xl border border-stone-200 bg-white p-7 text-center shadow-xl shadow-stone-900/10 sm:p-9">
<img src="logo.png" width="90" class="mx-auto rounded-xl" alt=""><b class="text-lg tracking-wide">MAASIN COCKPIT ARENA</b>
<input type="password" name="pw" placeholder="Password" autofocus class="w-full rounded-lg border border-stone-300 bg-stone-50 px-3 py-3 text-base outline-none transition placeholder:text-stone-400 focus:border-amber-500 focus:bg-white focus:ring-4 focus:ring-amber-500/20"><?php if ($bad) echo '<small class="text-red-700">Maling password</small>'; ?><button class="rounded-lg bg-stone-900 px-4 py-3 font-bold text-white shadow-md transition hover:bg-stone-700 focus:outline-none focus:ring-4 focus:ring-stone-400/50">Pumasok</button></form></body></html>
<?php exit; } ?>
<!DOCTYPE html>
<html lang="fil">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Registration · Maasin Cockpit Arena</title>
<script>window.tailwind=window.tailwind||{};window.tailwind.config={darkMode:'class'};try{if(localStorage.getItem('mca-theme')==='dark')document.documentElement.classList.add('dark')}catch(e){}</script>
<script src="https://cdn.tailwindcss.com"></script>
<style>
:root{--bg:#f3f1ee;--ink:#1c1b1a;--mute:#6b6762;--line:#cfc9c0}
*{box-sizing:border-box}
html,body{height:100%;overflow:hidden}
body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.35 "Segoe UI",system-ui,sans-serif;display:flex;flex-direction:column}
header{flex:none;display:flex;flex-wrap:wrap;gap:8px 12px;align-items:center;padding:10px clamp(10px,1.5vw,20px);background:var(--ink);color:#fff}
header h1{font-size:18px;line-height:1.2;margin:0;flex:1 1 250px;letter-spacing:.7px}
header h1 small{font-size:11px;font-weight:400;opacity:.75;letter-spacing:0}
.nav-control{font-size:12px;display:flex;align-items:center;gap:6px;font-weight:600;color:#e7e5e4;white-space:nowrap}
.nav-control input,.nav-control select{font:inherit;font-size:13px;padding:7px 8px;border-radius:6px;border:1px solid #57534e;background:#292524;color:#fff;outline:none;min-width:0}
.nav-control input:focus,.nav-control select:focus{border-color:#fbbf24;box-shadow:0 0 0 3px #fbbf2440}
#eventName{width:clamp(130px,15vw,220px)}
#fightSearch{width:74px}
header a{color:#e7e5e4;font-size:12px;text-decoration:underline;text-underline-offset:3px;white-space:nowrap}
header a:hover{color:#fcd34d}
.nav-button{font:inherit;font-size:12px;font-weight:700;padding:7px 10px;border:1px solid #78716c;border-radius:7px;background:#292524;color:#fff;cursor:pointer;white-space:nowrap}
.nav-button:hover{background:#44403c}
main{flex:1;min-height:0;overflow:auto;padding:12px clamp(8px,1.5vw,20px) 18px}
.table-shell{border:1px solid #ded9d1;border-radius:12px;background:#fff;box-shadow:0 5px 18px #29252412}
table{border-collapse:separate;border-spacing:0;background:#fff;table-layout:fixed;min-width:0;width:100%}
col.fight-col{width:5%} col.entry-col{width:14%} col.print-col{width:6%} col.parada-col{width:13%} col.win-col{width:7%} col.final-col{width:17%}
th,td{border-right:1px solid var(--line);border-bottom:1px solid var(--line);padding:6px;text-align:left;vertical-align:middle;overflow-wrap:anywhere}
tbody tr:last-child td{border-bottom:0}
tbody tr:hover td{background:#fffbeb}
thead th{position:sticky;top:0;z-index:3;background:#ebe7e0;font-size:11px;text-transform:uppercase;letter-spacing:.35px;color:#44403c;white-space:nowrap}
th:first-child,td:first-child{position:sticky;left:0;z-index:2;background:#fff;border-right:2px solid var(--line)}
tbody tr:hover td:first-child{background:#fffbeb}
thead th:first-child{z-index:5;background:#ebe7e0}
td.no{width:auto;text-align:center;font-weight:800;font-size:18px}
td input,td select{font:inherit;font-size:15px;width:100%;padding:7px;border:1px solid var(--line);border-radius:6px;min-width:0;background:#fff;color:var(--ink);transition:border-color .15s,box-shadow .15s}
td input:focus,td select:focus{outline:none;border-color:#d99c00;box-shadow:0 0 0 3px #fbbf2438}
td input.nm{font-weight:800;font-size:16px;min-width:0;text-transform:uppercase}
.money{position:relative;min-width:0;width:100%}
.money b{position:absolute;left:8px;top:50%;transform:translateY(-50%);font-size:16px}
.money input{padding-left:25px;text-align:right;font-weight:700}
td select{font-weight:700;min-width:0}
.pb{font:inherit;font-weight:800;font-size:12px;letter-spacing:.5px;padding:8px 5px;border:2px solid #e0a800;background:#ffd84a;color:var(--ink);border-radius:7px;cursor:pointer;box-shadow:0 2px 0 #c28f00;width:100%;transition:transform .15s,filter .15s}
.pb:hover{filter:brightness(.97);transform:translateY(-1px)}
.fin{min-width:0}
.fb{font:inherit;font-weight:800;font-size:13px;letter-spacing:.4px;padding:8px;border:2px solid var(--ink);background:var(--ink);color:#fff;border-radius:7px;cursor:pointer;width:100%;box-shadow:0 2px 0 #000;transition:transform .15s,background .15s}
.fb:hover{background:#3f3c39;transform:translateY(-1px)}
.fb small{font-weight:400;letter-spacing:0}
.par{font:inherit;font-weight:800;font-size:11px;padding:6px;margin-top:6px;border:2px solid #a8a29e;background:#fff;border-radius:7px;cursor:pointer;width:100%}
.par:hover{background:#f5f5f4}
.sum{font-size:11px;margin-top:5px;color:var(--mute);line-height:1.45}.sum b{color:var(--ink);font-size:12px}
.x{border:0;background:none;color:var(--mute);cursor:pointer;font-size:11px;margin-top:3px;text-decoration:underline;text-underline-offset:2px}
button:disabled{opacity:.35;cursor:not-allowed;transform:none}
.add{margin-top:10px;font:inherit;font-size:14px;font-weight:700;padding:9px 15px;border:2px dashed #a8a29e;background:#ffffff80;color:var(--ink);border-radius:8px;cursor:pointer;transition:background .15s,border-color .15s}
.add:hover{background:#fff;border-color:#57534e}
.search-hit td{outline:3px solid #eab308;outline-offset:-3px}
html.dark{color-scheme:dark;--ink:#f5f5f4;--mute:#a8a29e;--line:#44403c}
html.dark body{background:#171614;color:#f5f5f4}
html.dark header{background:#292524;color:#fafaf9}
html.dark .nav-control input,html.dark .nav-control select,html.dark .nav-button{background:#1c1917;color:#fafaf9;border-color:#57534e}
html.dark header a{color:#e7e5e4}
html.dark .table-shell{background:#1c1917;border-color:#44403c;box-shadow:0 8px 24px #0005}
html.dark table,html.dark th:first-child,html.dark td:first-child{background:#1c1917}
html.dark th,html.dark td{border-color:#44403c}
html.dark thead th,html.dark thead th:first-child{background:#292524;color:#e7e5e4}
html.dark tbody tr:hover td,html.dark tbody tr:hover td:first-child{background:#292524}
html.dark td input,html.dark td select{background:#292524;color:#fafaf9;border-color:#57534e}
html.dark .pb{color:#1c1b1a}
html.dark .fb{background:#fbbf24;border-color:#fbbf24;color:#1c1b1a;box-shadow:0 2px 0 #b77900}
html.dark .fb:hover{background:#fcd34d}
html.dark .par{background:#292524;border-color:#57534e;color:#f5f5f4}
html.dark .par:hover{background:#3f3c39}
html.dark .add{background:#292524;border-color:#78716c;color:#f5f5f4}
html.dark .add:hover{background:#3f3c39;border-color:#a8a29e}
#receipt{display:none}
@media(max-width:1100px){
  table{display:block;min-width:0;width:100%;background:transparent}
  thead{display:none}
  tbody{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,390px),1fr));gap:10px;padding:10px}
  tbody tr{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);grid-template-areas:"fight fight" "entrya entryb" "paradaa paradab" "printa printb" "winner winner" "final final";gap:7px;padding:10px;border:1px solid #ded9d1;border-radius:10px;background:#fff;box-shadow:0 3px 12px #29252412;min-width:0}
  tbody tr:last-child td{border-bottom:0}
  th,td{position:static!important;left:auto!important;border:0!important;padding:2px;min-width:0;background:transparent!important}
  tbody tr:hover td{background:transparent!important}
  td::before{content:attr(data-label);display:block;margin:0 0 3px;font-size:10px;font-weight:800;letter-spacing:.45px;color:#78716c;text-transform:uppercase}
  html.dark td::before{color:#a8a29e}
  td.fight-a{grid-area:fight;text-align:left;font-size:18px;padding-bottom:6px;border-bottom:1px solid #ded9d1!important}
  td.fight-a::before{display:none}
  td.entry-a{grid-area:entrya} td.entry-b{grid-area:entryb}
  td.parada-a{grid-area:paradaa} td.parada-b{grid-area:paradab}
  td.print-a{grid-area:printa} td.print-b{grid-area:printb}
  td.winner-cell{grid-area:winner}
  td.final-cell{grid-area:final;border-top:1px solid #ded9d1!important;padding-top:7px}
  td.fight-b{display:none}
  td.no{width:auto;text-align:left}
  td input,td select{font-size:16px;padding:9px}
  td input.nm{font-size:17px;min-width:0}
  .money{min-width:0}
  .pb{font-size:13px;padding:9px}
  .fb{font-size:14px;padding:9px}
  .sum{font-size:12px}
  .sum b{font-size:13px}
  .fin{min-width:0}
  html.dark tbody tr{background:#1c1917;border-color:#44403c}
  html.dark td.fight-a,html.dark td.final-cell{border-color:#44403c!important}
  .search-hit{outline:3px solid #eab308;outline-offset:-3px}
}
@media(max-width:640px){
  header{gap:7px;padding:9px}
  header h1{flex-basis:100%;font-size:16px}
  .nav-control{flex:1 1 auto;justify-content:space-between}
  .nav-control.event-control{flex-basis:100%}
  #eventName{width:min(62vw,260px)}
  .nav-button{padding:8px}
  header a{padding:5px 2px}
  main{padding:8px 6px 12px}
  tbody{grid-template-columns:minmax(0,1fr);padding:6px;gap:8px}
}
@media print{
  html,body{height:auto;overflow:visible}body{display:block;background:#fff;color:#000}
  html.dark body{background:#fff;color:#000}
  header,main{display:none!important}
  #receipt{display:block;font:12px/1.35 "Courier New",monospace;color:#000;width:var(--rw,72mm)}
  .slip{break-after:page}.slip:last-child{break-after:auto}
  .slip img{display:block;margin:0 auto 4px;width:var(--lw,36mm);height:auto}
  .c{text-align:center}.big{font-size:16px;font-weight:700}
  .ln{display:flex;gap:6px;border-bottom:1px solid #000;min-height:20px;margin:8px 0}
  .ln b{white-space:nowrap}.ln span{flex:1;text-align:center;font-weight:700}
  .t{font-weight:700;font-size:14px}
}
</style>
<style id="pagesize">@page{size:80mm auto;margin:3mm}</style>
</head>
<body class="min-h-screen bg-stone-100 text-stone-900 dark:bg-stone-950 dark:text-stone-100">
<header class="sticky top-0 z-10 shadow-lg shadow-stone-950/20">
  <h1 class="text-base font-extrabold tracking-wide sm:text-lg">REGISTRATION · MAASIN COCKPIT ARENA <small>(<?= $_SESSION['role'] === 'editor' ? 'PC 2 · Editor ng Pusta' : 'PC 1 · Encoder' ?>)</small></h1>
  <label class="nav-control">Petsa <input type="date" id="date"></label>
  <label class="nav-control">Event <input type="text" id="eventName" maxlength="120" placeholder="Pangalan ng event" autocomplete="off"></label>
  <label class="nav-control">Papel <select id="paper"><option value="80">80mm</option><option value="58">58mm</option></select></label>
  <form id="searchForm" class="nav-control" role="search"><label for="fightSearch">Fight #</label><input type="number" id="fightSearch" min="1" step="1" placeholder="#"><button class="nav-button" type="submit">Hanapin</button></form>
  <button type="button" id="themeToggle" aria-pressed="false" class="nav-button dark:border-amber-400 dark:text-amber-200">Dark mode</button>
  <a class="nav-link" href="reports.php">Reports</a>
  <a class="nav-link" href="export.php">Export CSV</a>
  <a class="nav-link" href="?out=1">Logout</a>
</header>
<main class="w-full">
  <div class="table-shell max-w-full">
  <table>
    <colgroup><col class="fight-col"><col class="entry-col"><col class="print-col"><col class="parada-col"><col class="win-col"><col class="fight-col"><col class="entry-col"><col class="print-col"><col class="parada-col"><col class="final-col"></colgroup>
    <thead><tr>
      <th>Fight #</th><th>Entry Name</th><th>Print</th><th>Parada</th><th>Win</th>
      <th>Fight #</th><th>Entry Name</th><th>Print</th><th>Parada</th><th>Final</th>
    </tr></thead>
    <tbody id="tb"></tbody>
  </table>
  </div>
  <button class="add w-full sm:w-auto" id="add">+ Bagong laban</button>
</main>
<div id="receipt"></div>
<datalist id="owners"></datalist>
<script>
const ROLE = <?= json_encode($_SESSION['role']) ?>, EDITOR = ROLE === "editor";
const $ = id => document.getElementById(id);
const themeToggle = $("themeToggle");
function setTheme(theme){const dark=theme==="dark";document.documentElement.classList.toggle("dark",dark);themeToggle.textContent=dark?"Light mode":"Dark mode";themeToggle.setAttribute("aria-pressed",String(dark));}
let savedTheme="light";try{savedTheme=localStorage.getItem("mca-theme")||"light"}catch(e){}setTheme(savedTheme);
themeToggle.onclick=()=>{const next=document.documentElement.classList.contains("dark")?"light":"dark";setTheme(next);try{localStorage.setItem("mca-theme",next)}catch(e){}};
let currentEventName="", eventSaveQ=Promise.resolve(), eventSaving=0;
const peso=n=>"P"+Number(n||0).toLocaleString("en-US");
const pesoS=n=>"₱ "+Number(n||0).toLocaleString("en-US");
const esc=s=>String(s).replace(/[&<>]/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;"}[c]));
const attr=s=>String(s).replace(/&/g,"&amp;").replace(/"/g,"&quot;").replace(/</g,"&lt;");
const digits=s=>String(s).replace(/\D/g,"");
const fmtN=n=>(+n>0)?Number(n).toLocaleString("en-US"):"";
const other=s=>s==="a"?"b":"a";
const meronSide=f=>{const a=+f.a_parada,b=+f.b_parada;return a>b?"a":b>a?"b":(f.meron_side||"a")};
const api=async(a,body)=>{const r=await fetch("api.php?a="+a,{method:body?"POST":"GET",headers:{"Content-Type":"application/json"},body:body?JSON.stringify(body):undefined,cache:"no-store"});if(r.status===401){location.reload();throw new Error("login")}return r.json()};
function fmtInput(el){const before=digits(el.value.slice(0,el.selectionStart)).length,d=digits(el.value);el.value=d?Number(d).toLocaleString("en-US"):"";let i=0,c=0;while(i<el.value.length&&c<before){if(/\d/.test(el.value[i]))c++;i++}el.setSelectionRange(i,i)}
$("date").value=new Date().toLocaleDateString("en-CA");
try{$("paper").value=localStorage.getItem("buwangan-paper")||"80"}catch(e){}
$("paper").onchange=()=>{try{localStorage.setItem("buwangan-paper",$("paper").value)}catch(e){}};
if(EDITOR){$("eventName").disabled=true;$("eventName").title="Event name: Encoder ng PC 1 lang ang maaaring mag-edit."}
async function syncEventName(){const date=$("date").value;if(document.activeElement===$("eventName")||eventSaving)return;const s=await api("event&date="+encodeURIComponent(date));if(date!==$("date").value||eventSaving)return;currentEventName=s.event_name||"";$("eventName").value=currentEventName;}
$("eventName").addEventListener("change",()=>{if(EDITOR)return;const date=$("date").value,name=$("eventName").value.trim().slice(0,120);$("eventName").value=name;eventSaving++;eventSaveQ=eventSaveQ.then(async()=>{const r=await api("event",{date,event_name:name});if(r.error){alert(r.error);return}if(date===$("date").value){currentEventName=r.event_name||"";$("eventName").value=currentEventName}}).catch(()=>{}).finally(()=>{eventSaving--});});
let lastSig="",pending=0;
async function load(force){const date=$("date").value;const s=await api("list&date="+encodeURIComponent(date));if(s.error)return alert(s.error);if(!s.fights.length&&!EDITOR){await api("add",{date});return load(true)}const sig=JSON.stringify([s.fights,s.owners.length]);if(!force&&sig===lastSig)return;const active=document.activeElement;if(!force&&(pending||(active&&active.closest&&active.closest("#tb"))))return;lastSig=sig;$("owners").innerHTML=s.owners.map(o=>`<option value="${attr(o)}">`).join("");$("tb").innerHTML="";s.fights.forEach(f=>$ ("tb").appendChild(mkRow(f)));}
function mkRow(f){
  const tr=document.createElement("tr");tr.dataset.fightNo=String(f.no);
  const side=s=>`<td class="entry-${s}" data-label="Entry Name"><input class="nm" data-k="${s}_name" list="owners" autocomplete="off" value="${attr(f[s+"_name"])}" placeholder="Pangalan" aria-label="Entry name ${s}"></td>
    <td class="print-${s}" data-label="Print"><button class="pb" data-s="${s}">PRINT</button></td>
    <td class="parada-${s}" data-label="Parada"><div class="money"><b>₱</b><input class="pp" data-k="${s}_parada" inputmode="numeric" autocomplete="off" value="${fmtN(f[s+"_parada"])}" placeholder="0" aria-label="Parada ${s}"></div></td>`;
  tr.innerHTML=`<td class="no fight-a" data-label="Fight #">${f.no}</td>${side("a")}
    <td class="winner-cell" data-label="Declare Winner"><select data-k="winner" aria-label="Declare Winner"><option value="">—</option><option value="M">MERON</option><option value="W">WALA</option><option value="D">DRAW</option></select></td>
    <td class="no fight-b" data-label="Fight #">${f.no}</td>${side("b")}
    <td class="fin final-cell" data-label="Final"><button class="fb">FINAL PRINT<br><small>(2 kopya)</small></button><div class="sum"></div>${EDITOR?'<button class="par">⇄ PAREHA ANG PUSTA</button>':''}<button class="x">× burahin</button></td>`;
  const sum=()=>{const a=+f.a_parada,b=+f.b_parada,ms=meronSide(f);let text=(a||b?`Total <b>${pesoS(a+b)}</b> · Diff <b>${pesoS(Math.abs(a-b))}</b><br>Meron: <b>${esc(f[ms+"_name"]||"-")}</b>`:"");if(f.winner==="draw")text+=`<br><b>DRAW</b> · Refund: <b>${pesoS(a+b)}</b> · House: <b>₱ 0</b>`;if(+f.printed)text+=`<br>✓ na-print${+f.rev?` · rev ${f.rev}`:""}`;tr.querySelector(".sum").innerHTML=text;tr.querySelector(".fb").disabled=!(f.a_name&&f.b_name);tr.querySelector("select").value=f.winner==="draw"?"D":f.winner?(f.winner===ms?"M":"W"):""};
  sum();if(EDITOR){tr.querySelectorAll('[data-k$="_name"],select').forEach(e=>e.disabled=true);tr.querySelectorAll(".pb,.x").forEach(e=>e.style.visibility="hidden")}
  tr.addEventListener("change",e=>{const k=e.target.dataset.k;if(!k)return;let v=e.target.value;if(k.endsWith("_name"))v=v.toUpperCase();if(k==="winner")v=v==="M"?meronSide(f):v==="W"?other(meronSide(f)):v==="D"?"draw":"";else if(k.endsWith("_parada"))v=digits(v)||"0";f[k]=k.endsWith("_parada")?Number(v):v;pending++;f.q=(f.q||Promise.resolve()).then(async()=>{const r=await api("save",{id:f.id,field:k,value:v});if(r.error){alert(r.error);return load(true)}Object.assign(f,r);sum()}).catch(()=>{}).finally(()=>{pending--});sum()});
  tr.addEventListener("input",e=>{const k=e.target.dataset.k;if(k&&k.endsWith("_name")){const start=e.target.selectionStart;e.target.value=e.target.value.toUpperCase();try{e.target.setSelectionRange(start,start)}catch(err){}}if(k&&k.endsWith("_parada")){fmtInput(e.target);f[k]=Number(digits(e.target.value))||0;sum()}});
  tr.onkeydown=e=>{if(e.key==="Enter"&&e.target.tagName==="INPUT"){e.preventDefault();const all=[...document.querySelectorAll("#tb input")],i=all.indexOf(e.target);(all[i+1]||e.target).focus()}};
  tr.querySelectorAll(".pb").forEach(b=>b.onclick=async()=>{await f.q;await eventSaveQ;const r=await api("reg",{id:f.id,side:b.dataset.s});if(r.error)return alert("Ilagay muna ang pangalan.");await printHtml(slipReg(r,b.dataset.s))});
  tr.querySelector(".fb").onclick=async()=>{await f.q;await eventSaveQ;if((!(+f.a_parada)||!(+f.b_parada))&&!confirm("May walang Parada pa. I-print pa rin?"))return;const r=await api("final",{id:f.id});if(r.error)return alert(r.error);Object.assign(f,r);sum();await printHtml(["MONTON","ANNOUNCER"].map(c=>slipFinal(f,c)).join(""))};
  const par=tr.querySelector(".par");if(par)par.onclick=async()=>{await f.q;const a=+f.a_parada,b=+f.b_parada;if(!a||!b)return alert("Kailangan may Parada ang dalawa.");if(a===b)return alert("Pantay na ang pusta.");const hi=a>b?"a":"b",lo=Math.min(a,b),nm=f[hi+"_name"]||"entry";if(!confirm(`Ibaba ang pusta ni ${nm} mula ${pesoS(Math.max(a,b))} hanggang ${pesoS(lo)}?\nSi ${nm} pa rin ang Meron.`))return;const r=await api("save",{id:f.id,field:hi+"_parada",value:String(lo)});if(r.error)return alert(r.error);load(true)};
  tr.querySelector(".x").onclick=async()=>{if(!confirm(`Burahin ang Fight #${f.no}?`))return;await api("del",{id:f.id});load(true)};return tr;
}
function dateText(){const[y,m,d]=$("date").value.split("-").map(Number),dt=new Date(y,m-1,d);return dt.toLocaleDateString("en-US",{month:"short"}).toUpperCase()+". "+d+", "+y}
const head=title=>`<img src="logo.png" alt=""><div class="c big">MAASIN COCKPIT ARENA</div><div class="c t">EVENT: ${esc(currentEventName||"—")}</div><div class="c">${dateText()}</div><div class="t" style="margin-top:6px">${title}</div>`;
const ln=(l,v)=>`<div class="ln"><b>${l}</b><span>${v}</span></div>`;
const slipReg=(f,s)=>`<div class="slip">${head("BET WIN SLIP")}${ln("FIGHT #",f.no)}${ln("ENTRY NAME",esc(f[s+"_name"]))}${ln("PARADA",+f[s+"_parada"]?peso(f[s+"_parada"]):"")}${ln("","")}${ln("","")}</div>`;
function slipFinal(f,copy){const m=meronSide(f),w=other(m),mp=+f[m+"_parada"],wp=+f[w+"_parada"];const draw=f.winner==="draw"?`<div class="c t">RESULT: DRAW · REFUND ${peso(mp+wp)} · HOUSE P0</div>`:"";return `<div class="slip">${head("BETTING SLIP")}${+f.rev?'<div class="c t">*** REVISED ***</div>':""}${draw}${ln("FIGHT #",f.no)}<div class="t">MERON</div>${ln("ENTRY NAME",esc(f[m+"_name"]))}${ln("BET",peso(mp))}<div class="t">WALA</div>${ln("ENTRY NAME",esc(f[w+"_name"]))}${ln("BET",peso(wp))}${ln("BET DIFFERENCE",peso(Math.abs(mp-wp)))}<div class="c">— KOPYA: ${copy} —</div></div>`}
async function printHtml(html){const w=$("paper").value;$("pagesize").textContent=`@page{size:${w}mm auto;margin:3mm}`;document.documentElement.style.setProperty("--rw",(w-8)+"mm");document.documentElement.style.setProperty("--lw",(w==58?28:36)+"mm");$("receipt").innerHTML=html;await Promise.all([...$("receipt").querySelectorAll("img")].map(i=>i.decode?i.decode().catch(()=>0):0));window.print()}
$("date").onchange=()=>{lastSig="";load(true);syncEventName().catch(()=>{})};
$("searchForm").onsubmit=e=>{e.preventDefault();const n=String(parseInt($("fightSearch").value,10));if(!n||n==="NaN")return alert("Ilagay ang Fight # na hahanapin.");const row=[...document.querySelectorAll("#tb tr")].find(r=>r.dataset.fightNo===n);if(!row)return alert(`Hindi makita ang Fight #${n} sa napiling petsa.`);document.querySelectorAll(".search-hit").forEach(r=>r.classList.remove("search-hit"));row.classList.add("search-hit");row.scrollIntoView({behavior:"smooth",block:"center"});setTimeout(()=>row.classList.remove("search-hit"),3500)};
if(EDITOR)$("add").style.display="none";
$("add").onclick=async()=>{await api("add",{date:$("date").value});lastSig="";load(true)};
load(true);syncEventName().catch(()=>{});
setInterval(()=>{load(false).catch(()=>{});syncEventName().catch(()=>{})},2500);
</script>
</body>
</html>
