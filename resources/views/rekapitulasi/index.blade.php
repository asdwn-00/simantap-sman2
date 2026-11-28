{{--
    Halaman Rekapitulasi (dashboard OLAP) Koordinator Sarpras.
    Desain: SIMANTAP_Overview_Koordinator_Interaktif.html (versi interaktif + Statistika Deskriptif).
    Data: RekapitulasiController (koneksi 'olap').
    Perubahan dari file desain asli:
    - font Poppins memakai Google Fonts (bukan base64), Chart.js 4.4.1 dari CDN (bukan ditempel),
    - header contoh diganti navbar internal SIMANTAP,
    - nama "Ratna" diganti nama pengguna yang login,
    - data dummy 'const D' diganti data asli dari Data Warehouse ($dataDw).
    Versi sebelumnya disimpan di index.blade.php.bak.
--}}
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Rekapitulasi Koordinator - SIMANTAP</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/navbar-internal.css') }}">
<style>

:root{
  --navy:#2b4885; --navy-d:#1e3566; --navy-900:#16264d;
  --yellow:#f5c518; --yellow-d:#d9a900;
  --bg:#f4f7fb; --card:#fff; --line:#e6ebf3; --line-2:#eef2f7;
  --ink:#1e2f57; --text:#334155; --muted:#64748b; --faint:#94a3b8;
  --blue:#3b82f6; --blue-t:#eff6ff; --blue-i:#1d4ed8;
  --red:#dc2626; --red-t:#fef2f2;
  --amber:#f59e0b; --amber-t:#fef3c7; --amber-i:#b45309;
  --green:#10b981; --green-t:#d1fae5; --green-i:#047857;
  --shadow:0 4px 24px rgba(43,72,133,.07);
}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth;scroll-padding-top:170px}
body{font-family:'Poppins',system-ui,-apple-system,'Segoe UI',sans-serif;background:var(--bg);color:var(--text);font-size:14px;line-height:1.5;-webkit-font-smoothing:antialiased}
button,select,input{font-family:inherit}
.wrap{max-width:1400px;margin:0 auto;padding:0 48px}

/* ===== NAV ===== */
.nav{position:sticky;top:0;z-index:50;background:#fff;box-shadow:0 1px 12px rgba(43,72,133,.06)}
.nav .wrap{display:flex;align-items:center;gap:28px;height:77px}
.logo{font-weight:800;font-size:25px;letter-spacing:-.5px;color:var(--navy);text-decoration:none;white-space:nowrap}
.logo b{color:var(--yellow);font-weight:800}
.links{display:flex;gap:22px;flex:1;overflow-x:auto;scrollbar-width:none}
.links::-webkit-scrollbar{display:none}
.links a{color:var(--muted);font-weight:600;font-size:14px;text-decoration:none;padding:27px 0 24px;border-bottom:3px solid transparent;white-space:nowrap;transition:color .15s}
.links a:hover{color:var(--navy)}
.links a.on{color:var(--navy);border-bottom-color:var(--yellow)}
.user{display:flex;align-items:center;gap:12px;padding:8px 14px 8px 10px;border:1px solid var(--line);border-radius:999px;background:#f9fafb;white-space:nowrap}
.avatar{width:34px;height:34px;border-radius:50%;background:var(--navy);color:#fff;font-weight:700;font-size:13px;display:grid;place-items:center}
.user .nm{font-weight:600;font-size:13px;color:var(--navy);line-height:1.25}
.user .out{color:var(--red);font-weight:600;font-size:12px;border-left:1px solid var(--line);padding-left:12px;margin-left:2px}

/* ===== HEADINGS ===== */
.page-h{padding:34px 0 20px;display:flex;justify-content:space-between;align-items:flex-end;gap:24px;flex-wrap:wrap}
.page-h h1{font-size:28px;font-weight:800;color:var(--navy);letter-spacing:-.4px;line-height:1.2}
.page-h p{color:var(--muted);margin-top:4px;max-width:720px}
.src{background:var(--blue-t);color:var(--navy);font-weight:600;font-size:12px;padding:12px 18px;border-radius:14px;border:1px solid #dbeafe;max-width:340px}
.src span{display:block;font-weight:500;color:var(--muted);margin-top:2px}

/* ===== HERO ===== */
.hero{background:var(--navy);border-radius:24px;padding:36px 40px;color:#fff;position:relative;overflow:hidden;display:flex;justify-content:space-between;align-items:center;gap:32px;box-shadow:var(--shadow)}
.hero:before{content:"";position:absolute;right:-60px;top:-120px;width:300px;height:300px;border-radius:50%;background:rgba(255,255,255,.07)}
.hero:after{content:"";position:absolute;right:220px;bottom:-110px;width:170px;height:170px;border-radius:50%;background:rgba(245,197,24,.16)}
.hero>*{position:relative;z-index:1}
.hero h2{font-size:30px;font-weight:800;letter-spacing:-.4px;line-height:1.2;margin-bottom:10px}
.hero p{max-width:640px;color:#dbe5f8;font-size:14.5px}
.hero p b{color:#fff;font-weight:700}
.btn-y{background:var(--yellow);color:var(--navy-900);border:0;border-radius:12px;padding:14px 26px;font-weight:700;font-size:15px;cursor:pointer;white-space:nowrap;text-decoration:none;box-shadow:0 6px 18px rgba(245,197,24,.3);transition:transform .15s,background .15s;display:inline-block}
.btn-y:hover{background:#ffd23a;transform:translateY(-1px)}

/* ===== FILTER ===== */
.filter{position:sticky;top:90px;z-index:40;margin:22px 0 22px;background:#fff;border-radius:18px;padding:14px 18px;box-shadow:0 6px 28px rgba(43,72,133,.10);display:flex;gap:14px;align-items:center;flex-wrap:wrap;border:1px solid var(--line-2)}
.filter label{font-size:11px;font-weight:700;color:var(--faint);text-transform:uppercase;letter-spacing:.06em;display:flex;flex-direction:column;gap:3px}
select{appearance:none;-webkit-appearance:none;background:#f9fafb url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1.5l5 5 5-5' fill='none' stroke='%231e2f57' stroke-width='1.8' stroke-linecap='round'/%3E%3C/svg%3E") no-repeat right 14px center;border:1px solid var(--line);border-radius:12px;padding:9px 36px 9px 14px;font-size:13.5px;font-weight:600;color:var(--ink);cursor:pointer;min-width:150px;text-transform:none;letter-spacing:0}
select:focus-visible,button:focus-visible,input:focus-visible,a:focus-visible{outline:3px solid rgba(43,72,133,.35);outline-offset:2px}
.btn-n{background:var(--navy);color:#fff;border:0;border-radius:12px;padding:10px 20px;font-weight:700;font-size:13.5px;cursor:pointer;align-self:flex-end;transition:background .15s}
.btn-n:hover{background:var(--navy-d)}
.btn-g{background:#fff;color:var(--navy);border:1px solid var(--line);border-radius:12px;padding:9px 16px;font-weight:600;font-size:13px;cursor:pointer;align-self:flex-end}
.btn-g:hover{background:var(--blue-t)}
.spacer{flex:1}
.verify{align-self:flex-end;font-size:12px;font-weight:600;padding:8px 14px;border-radius:999px;display:inline-flex;gap:7px;align-items:center;cursor:help}
.verify.ok{background:var(--green-t);color:var(--green-i)}
.verify.no{background:var(--amber-t);color:var(--amber-i)}
.verify i{width:8px;height:8px;border-radius:50%;background:currentColor;display:inline-block}

/* ===== KPI ===== */
.kpis{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-bottom:26px}
.kpi{background:#fff;border-radius:20px;padding:22px 20px 20px;text-align:center;box-shadow:var(--shadow);border:0;cursor:pointer;transition:transform .18s,box-shadow .18s;text-decoration:none;color:inherit;display:block;position:relative}
.kpi:hover{transform:translateY(-3px);box-shadow:0 10px 30px rgba(43,72,133,.13)}
.kpi .code{position:absolute;top:14px;left:14px;font-size:11px;font-weight:700;padding:2px 9px;border-radius:999px;background:var(--blue-t);color:var(--blue-i)}
.kpi .ic{width:48px;height:48px;border-radius:14px;margin:0 auto 10px;display:grid;place-items:center}
.kpi .v{font-size:32px;font-weight:800;color:var(--navy);line-height:1.1;letter-spacing:-.6px}
.kpi .v small{font-size:15px;font-weight:700;margin-left:3px;color:var(--muted)}
.kpi .l{font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);margin-top:6px}
.kpi .s{font-size:12px;color:var(--muted);margin-top:8px;padding-top:8px;border-top:1px dashed var(--line)}
.kpi .s b{color:var(--ink)}

/* ===== SECTIONS ===== */
.sec-h{display:flex;align-items:center;gap:12px;margin:34px 0 14px}
.sec-h:before{content:"";width:5px;height:26px;border-radius:3px;background:var(--yellow)}
.sec-h h2{font-size:21px;font-weight:800;color:var(--navy);letter-spacing:-.3px}
.sec-h span{color:var(--muted);font-size:13px}
.grid{display:grid;grid-template-columns:repeat(12,1fr);gap:18px}
.card{background:#fff;border-radius:24px;padding:24px 26px;box-shadow:var(--shadow);min-width:0}
.c12{grid-column:span 12}.c7{grid-column:span 7}.c5{grid-column:span 5}.c6{grid-column:span 6}.c4{grid-column:span 4}.c8{grid-column:span 8}
.q{display:flex;gap:12px;align-items:flex-start;justify-content:space-between;margin-bottom:6px;flex-wrap:wrap}
.q .t{display:flex;gap:12px;align-items:center}
.badge{font-weight:800;font-size:13px;color:#fff;background:var(--navy);border-radius:10px;padding:5px 11px;letter-spacing:.02em}
.card h3{font-size:16px;font-weight:700;color:var(--navy);line-height:1.35}
.card .sub{font-size:12.5px;color:var(--muted);margin:2px 0 14px}
.chips{display:flex;gap:8px;flex-wrap:wrap}
.chip{font-size:11.5px;font-weight:700;padding:3px 11px;border-radius:999px;background:var(--blue-t);color:var(--blue-i)}
.chip.red{background:var(--red-t);color:var(--red)}
.chip.amb{background:var(--amber-t);color:var(--amber-i)}
.chip.grn{background:var(--green-t);color:var(--green-i)}
.chip.gry{background:#f1f5f9;color:var(--muted)}
.cv{position:relative;width:100%}
.insight{margin-top:14px;border-radius:14px;padding:12px 16px;background:#f8fafc;border:1px solid var(--line-2);font-size:13px;color:var(--text);display:flex;gap:10px}
.insight:before{content:"";flex:0 0 4px;border-radius:2px;background:var(--yellow)}
.insight b{color:var(--ink)}
.decision{margin-top:10px;display:flex;gap:10px;align-items:flex-start;font-size:12.5px;color:var(--muted)}
.decision b{color:var(--navy);font-weight:700;white-space:nowrap;font-size:11px;text-transform:uppercase;letter-spacing:.06em;background:var(--amber-t);color:var(--amber-i);padding:2px 10px;border-radius:999px}
.legend{display:flex;gap:16px;flex-wrap:wrap;font-size:12px;color:var(--muted);margin-bottom:10px}
.legend i{display:inline-block;width:10px;height:10px;border-radius:3px;margin-right:6px;vertical-align:-1px}
.legend i.ln{height:3px;width:16px;border-radius:2px;vertical-align:3px}

.range{display:flex;align-items:center;gap:12px;background:#f8fafc;border:1px solid var(--line-2);border-radius:14px;padding:10px 16px;margin-bottom:14px;font-size:12.5px;font-weight:600;color:var(--ink);flex-wrap:wrap}
.range output{background:var(--yellow);color:var(--navy-900);font-weight:800;border-radius:8px;padding:1px 10px;min-width:70px;text-align:center}
input[type=range]{flex:1;min-width:140px;accent-color:var(--navy);height:4px}
.seg{display:inline-flex;background:#f1f5f9;border-radius:12px;padding:3px}
.seg button{border:0;background:transparent;font-size:12px;font-weight:600;color:var(--muted);padding:6px 14px;border-radius:9px;cursor:pointer}
.seg button.on{background:#fff;color:var(--navy);box-shadow:0 1px 6px rgba(43,72,133,.15)}

/* table */
.tw{max-height:300px;overflow:auto;border:1px solid var(--line-2);border-radius:14px}
table{width:100%;border-collapse:collapse;font-size:13px}
th{position:sticky;top:0;background:#f8fafc;text-align:left;font-size:10.5px;text-transform:uppercase;letter-spacing:.07em;color:var(--muted);font-weight:700;padding:10px 12px;border-bottom:1px solid var(--line)}
td{padding:9px 12px;border-bottom:1px solid var(--line-2)}
td.n,th.n{text-align:right}
tr:last-child td{border-bottom:0}
tbody tr:hover{background:#f8fafc}
td b{color:var(--ink);font-weight:600}
td small{color:var(--muted);display:block;font-size:11.5px}
.st{font-size:11px;font-weight:700;padding:2px 10px;border-radius:999px;display:inline-block;white-space:nowrap}
.st.r{background:var(--red-t);color:var(--red)}.st.a{background:var(--amber-t);color:var(--amber-i)}.st.b{background:var(--blue-t);color:var(--blue-i)}.st.g{background:var(--green-t);color:var(--green-i)}
.empty{padding:26px;text-align:center;color:var(--muted);font-size:13px}

/* segmented bar */
.segbar{display:flex;height:22px;border-radius:8px;overflow:hidden;gap:2px;background:#fff}
.segbar div{min-width:3px;transition:flex .4s;cursor:default}
.segbar div:hover{filter:brightness(.92)}
.seglist{display:flex;gap:6px 22px;flex-wrap:wrap;margin-top:12px;font-size:12.5px}
.seglist span{display:inline-flex;gap:7px;align-items:center;color:var(--muted)}
.seglist i{width:10px;height:10px;border-radius:3px;display:inline-block}
.seglist b{color:var(--ink);font-weight:700}

.foot{margin:40px 0 50px;padding:20px 24px;border-radius:18px;background:#fff;box-shadow:var(--shadow);font-size:12.5px;color:var(--muted);display:grid;gap:6px}
.foot b{color:var(--navy)}

@media(max-width:1100px){.kpis{grid-template-columns:repeat(2,1fr)}.c7,.c5,.c8,.c4,.c6{grid-column:span 12}.hero{flex-direction:column;align-items:flex-start}}
@media(max-width:760px){.wrap{padding:0 16px}.nav .wrap{gap:14px;height:66px}.user .nm,.user .out{display:none}.user{padding:6px}.links a{padding:21px 0 18px}.page-h h1{font-size:23px}.hero{padding:26px 22px}.hero h2{font-size:23px}.filter{position:static}.kpis{gap:12px}.kpi .v{font-size:26px}.card{padding:20px 18px}.src{max-width:none}}
@media(max-width:520px){.kpis{grid-template-columns:1fr}.filter select{min-width:0;width:100%}.filter label{flex:1 1 140px}}
@media(prefers-reduced-motion:reduce){*{transition:none!important;scroll-behavior:auto!important}}

/* ===================== TAMBAHAN: interaktivitas & statistika deskriptif ===================== */
main.wrap>.hero:first-child{margin-top:28px}
/* quick nav (scroll-spy) */
.qnav{display:flex;gap:6px;align-self:flex-end;flex-wrap:wrap}
.qnav a{font-size:12px;font-weight:700;color:var(--muted);text-decoration:none;padding:7px 12px;border-radius:999px;background:#f1f5f9;transition:background .15s,color .15s}
.qnav a:hover{color:var(--navy);background:var(--blue-t)}
.qnav a.on{background:var(--navy);color:#fff}
/* KPI: delta + sparkline */
.kpi .dl{position:absolute;top:14px;right:14px;font-size:11px;font-weight:700;padding:2px 9px;border-radius:999px}
.dl.bad{background:var(--red-t);color:var(--red)}.dl.good{background:var(--green-t);color:var(--green-i)}.dl.neu{background:var(--blue-t);color:var(--blue-i)}.dl.eq{background:#f1f5f9;color:var(--muted)}
.kpi .spark{display:block;width:100%;height:34px;margin-top:10px;overflow:visible}
/* tooltip bersama */
.ptip{position:fixed;left:0;top:0;z-index:100;pointer-events:none;background:#fff;color:var(--text);border:1px solid #e2e8f0;border-radius:12px;padding:9px 12px;font-size:12px;line-height:1.5;box-shadow:0 10px 30px rgba(43,72,133,.16);max-width:300px;opacity:0;transition:opacity .12s}
.ptip.on{opacity:1}
.ptip b{color:var(--ink)}
.ptip .tt{display:block;font-weight:700;color:var(--ink);font-size:12.5px;margin-bottom:3px}
/* reveal saat scroll */
.rv{opacity:0;transform:translateY(16px);transition:opacity .55s ease,transform .55s ease}
.rv.in{opacity:1;transform:none}
/* tombol kembali ke atas */
.totop{position:fixed;right:22px;bottom:22px;z-index:60;width:46px;height:46px;border-radius:14px;border:0;background:var(--navy);color:var(--yellow);box-shadow:0 8px 24px rgba(43,72,133,.3);cursor:pointer;display:grid;place-items:center;opacity:0;transform:translateY(10px);pointer-events:none;transition:opacity .2s,transform .2s,background .15s}
.totop.on{opacity:1;transform:none;pointer-events:auto}
.totop:hover{background:var(--navy-d)}
/* heatmap */
.hm{overflow-x:auto;border:1px solid var(--line-2);border-radius:14px}
.hm table{font-size:12.5px;min-width:640px}
.hm th,.hm td{padding:4px;border-bottom:0;text-align:center}
.hm thead th{position:static;background:#fff;padding:10px 4px 6px;text-transform:none;letter-spacing:0}
.hm th.rk{text-align:left;padding-left:10px;white-space:nowrap}
.hm button{font:inherit;border:0;background:none;cursor:pointer;color:inherit}
.hm .hx,.hm .hk{font-size:11.5px;font-weight:700;color:var(--muted);padding:4px 8px;border-radius:8px;transition:background .15s,color .15s;white-space:nowrap}
.hm .hk{font-size:12.5px;color:var(--ink);font-weight:600}
.hm .hx:hover,.hm .hk:hover,.hm .hx.on,.hm .hk.on{background:var(--blue-t);color:var(--navy)}
.hm .hk.on,.hm .hx.on{box-shadow:inset 0 -2px 0 var(--yellow)}
.hm .hc{width:100%;min-width:64px;height:38px;border-radius:10px;font-weight:700;font-size:12.5px;transition:transform .12s,opacity .2s,box-shadow .12s}
.hm .hc:hover{transform:scale(1.06);box-shadow:0 4px 14px rgba(43,72,133,.25);position:relative;z-index:1}
.hm .hc.dim{opacity:.25}
.hm .hc.sel{outline:3px solid var(--yellow);outline-offset:1px}
.hm .tot{font-weight:700;color:var(--ink);text-align:left;padding-left:10px;white-space:nowrap}
.hm .tot i{display:inline-block;height:6px;border-radius:3px;background:var(--yellow);margin-right:8px;vertical-align:middle}
.hm tfoot td{font-size:11.5px;font-weight:700;color:var(--muted);padding:8px 4px 10px;border-top:1px solid var(--line-2)}
.hmleg{display:flex;align-items:center;gap:10px;justify-content:flex-end;font-size:11.5px;color:var(--muted);margin-top:10px}
.hmg{width:140px;height:10px;border-radius:5px;background:linear-gradient(90deg,rgba(43,72,133,.1),rgba(43,72,133,.93))}
/* statistika deskriptif */
.vpick{display:grid;grid-template-columns:repeat(5,1fr);gap:10px;margin-bottom:14px}
.vpick button{text-align:left;border:1px solid var(--line);background:#fff;border-radius:16px;padding:12px 14px;cursor:pointer;transition:border-color .15s,background .15s,transform .15s,box-shadow .15s;position:relative;overflow:hidden;display:flex;gap:11px;align-items:center}
.vpick button:hover{border-color:#c7d4ea;transform:translateY(-1px)}
.vpick .vi{flex:0 0 34px;height:34px;border-radius:11px;background:var(--blue-t);display:grid;place-items:center;color:var(--navy)}
.vpick b{display:block;font-size:13px;color:var(--navy);font-weight:700;line-height:1.3}
.vpick small{display:block;font-size:11.5px;color:var(--muted);margin-top:1px}
.vpick button.on{background:var(--navy);border-color:var(--navy);box-shadow:0 8px 22px rgba(43,72,133,.22)}
.vpick button.on b{color:#fff}.vpick button.on small{color:#c7d4ea}
.vpick button.on .vi{background:rgba(255,255,255,.12);color:var(--yellow)}
.vpick button.on:after{content:"";position:absolute;left:14px;right:14px;bottom:0;height:3px;border-radius:3px 3px 0 0;background:var(--yellow)}
.dsopt{display:flex;gap:14px;align-items:flex-end;flex-wrap:wrap;margin-bottom:16px}
.dsl{font-size:11px;font-weight:700;color:var(--faint);text-transform:uppercase;letter-spacing:.06em;display:flex;flex-direction:column;gap:3px}
.tgs{display:flex;gap:8px;flex-wrap:wrap}
.tg{display:inline-flex;cursor:pointer;position:relative}
.tg input{position:absolute;opacity:0;pointer-events:none}
.tg span{font-size:12px;font-weight:600;color:var(--muted);padding:8px 14px;border-radius:999px;border:1px solid var(--line);background:#f9fafb;display:inline-flex;gap:7px;align-items:center;transition:all .15s}
.tg span:before{content:"";width:14px;height:14px;border-radius:5px;border:1.5px solid #cbd5e1;background:#fff;transition:all .15s}
.tg input:checked+span{color:var(--navy);border-color:#c7d4ea;background:var(--blue-t)}
.tg input:checked+span:before{background:var(--navy) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='8' viewBox='0 0 10 8'%3E%3Cpath d='M1 4l2.6 2.6L9 1.2' fill='none' stroke='%23f5c518' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E") center/10px no-repeat;border-color:var(--navy)}
.tg input:focus-visible+span{outline:3px solid rgba(43,72,133,.35);outline-offset:2px}
.tg[hidden]{display:none}
.tiles{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}
.tile{background:#f8fafc;border:1px solid var(--line-2);border-radius:16px;padding:14px 16px;position:relative;transition:border-color .15s,background .15s,box-shadow .15s;cursor:help;min-width:0}
.tile:hover,.tile:focus-visible{border-color:#c7d4ea;background:#fff;box-shadow:0 6px 20px rgba(43,72,133,.08)}
.tile .tl{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--muted);display:flex;align-items:center;gap:7px}
.tile .tl i{width:8px;height:8px;border-radius:50%;flex:0 0 8px}
.tile .tl em{margin-left:auto;font-style:normal;width:17px;height:17px;border-radius:50%;background:#e2e8f0;color:var(--muted);font-size:10.5px;font-weight:800;display:grid;place-items:center;flex:0 0 17px}
.tile .tv{font-size:22px;font-weight:800;color:var(--navy);letter-spacing:-.4px;margin-top:4px;line-height:1.25;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.tile .ts{font-size:11.5px;color:var(--muted);margin-top:3px}
.tile .ts b{color:var(--ink);font-weight:600}
.pane{background:#fbfcfe;border:1px solid var(--line-2);border-radius:18px;padding:16px 18px;min-width:0}
.ph{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:10px}
.pt{font-size:13px;font-weight:700;color:var(--ink)}
.pane>.pt{margin-bottom:2px}
.ps{font-size:11.5px;color:var(--muted);margin-bottom:10px}
.sgx{display:inline-flex;background:#f1f5f9;border-radius:12px;padding:3px}
.sgx button{border:0;background:transparent;font-size:12px;font-weight:600;color:var(--muted);padding:6px 14px;border-radius:9px;cursor:pointer}
.sgx button.on{background:#fff;color:var(--navy);box-shadow:0 1px 6px rgba(43,72,133,.15)}
.bx svg{display:block;width:100%;overflow:visible}
.bx .row{cursor:pointer}
.bx .row .bg{fill:transparent;transition:fill .15s}
.bx .row:hover .bg{fill:#eff6ff}
.bx .row.on .bg{fill:#fef9e7}
.bx text{font-family:inherit}
.pq{display:inline-flex;gap:4px;flex-wrap:wrap}
.pq button{border:1px solid var(--line);background:#fff;border-radius:8px;font-size:11.5px;font-weight:700;color:var(--muted);padding:3px 8px;cursor:pointer}
.pq button:hover,.pq button.on{background:var(--navy);color:#fff;border-color:var(--navy)}
.pbig{font-size:13.5px;color:var(--text);background:#fff;border:1px dashed #c7d4ea;border-radius:14px;padding:12px 16px;margin-bottom:12px}
.pbig b{color:var(--navy);font-weight:700}
.pbig .pv{display:inline-block;font-size:19px;font-weight:800;color:var(--navy);margin-right:8px;background:var(--amber-t);padding:0 10px;border-radius:8px}
.pbig .pt2{display:block;margin-top:6px;font-size:12.5px;color:var(--muted)}
.gauge{position:relative;margin:30px 0 4px}
.gz{display:flex;height:12px;border-radius:6px;overflow:hidden;gap:2px}
.gm{position:absolute;top:-6px;width:3px;height:24px;background:var(--navy);border-radius:2px;transform:translateX(-50%);transition:left .6s cubic-bezier(.2,.8,.2,1);pointer-events:none}
.gm span{position:absolute;bottom:26px;left:50%;transform:translateX(-50%);background:var(--navy);color:#fff;font-size:11px;font-weight:700;padding:2px 8px;border-radius:6px;white-space:nowrap}
.gl{position:relative;height:16px;font-size:10.5px;color:var(--faint);font-weight:600}
.gl span{position:absolute;top:2px;transform:translateX(-50%)}
.gl span:first-child{transform:none}.gl span:last-child{transform:translateX(-100%)}
.shp{padding:12px 0;border-bottom:1px dashed var(--line)}
.shp:first-of-type{padding-top:4px}
.shp:last-child{border-bottom:0;padding-bottom:0}
.shp h4{font-size:12.5px;font-weight:700;color:var(--ink);display:flex;justify-content:space-between;align-items:center;gap:8px}
.shp p{font-size:12px;color:var(--muted);margin-top:6px}
.shp p b{color:var(--ink)}
table.cmp th{cursor:pointer;user-select:none;white-space:nowrap}
table.cmp th:hover{color:var(--navy)}
table.cmp th[aria-sort=ascending]:after{content:" ▲";color:var(--navy)}
table.cmp th[aria-sort=descending]:after{content:" ▼";color:var(--navy)}
table.cmp tbody tr{cursor:pointer}
table.cmp tbody tr.on{background:#fef9e7}
table.cmp tfoot td{font-weight:700;color:var(--ink);background:#f8fafc;border-top:1px solid var(--line)}
table.cmp td{white-space:nowrap}
.mb{display:flex;align-items:center;gap:8px;justify-content:flex-end}
.mb i{display:block;height:7px;border-radius:4px;background:var(--navy);min-width:2px;transition:width .4s}
.fb{display:block;height:8px;border-radius:4px;background:var(--navy);opacity:.85}
.chip.focus{border:0;cursor:pointer;background:var(--yellow);color:var(--navy-900)}
.chip.focus[hidden]{display:none}
@media(max-width:1100px){.vpick{grid-template-columns:repeat(3,1fr)}.tiles{grid-template-columns:repeat(2,1fr)}}
@media(max-width:760px){.vpick{grid-template-columns:1fr 1fr}.vpick .vi{display:none}.qnav{width:100%}.totop{right:14px;bottom:14px}.pane{padding:14px 12px}}
@media(max-width:520px){.tile .tv{font-size:18px}.tile{padding:12px}}
@media(prefers-reduced-motion:reduce){.rv{opacity:1;transform:none}}
</style>
</head>
<body>

@include('partials.navbar-internal')

<main class="wrap">

  <section class="hero" aria-live="polite">
    <div>
      <h2 id="greet">Selamat datang, {{ $pengguna->nama }}!</h2>
      <p id="heroText"></p>
    </div>
    <a class="btn-y" href="#strategis">Lihat Strategic Information</a>
  </section>

  <form class="filter" id="filters" onsubmit="return false" aria-label="Filter data">
    <label>Tahun Ajaran<select id="fTa"></select></label>
    <label>Semester<select id="fSem"><option value="all">Semua Semester</option><option>Ganjil</option><option>Genap</option></select></label>
    <label>Kategori Barang<select id="fKat"></select></label>
    <button class="btn-g" id="fReset" type="button">Reset</button>
    <span class="spacer"></span>
    <nav class="qnav" aria-label="Lompat ke bagian"><a href="#ringkasan">Ringkasan</a><a href="#a3">A3</a><a href="#c1">C1</a><a href="#b1">B1</a><a href="#d2">D2</a><a href="#statistik">Statistik</a></nav>
  </form>

  <div class="kpis" id="kpis">
    <a class="kpi" href="#a3"><span class="code">A3</span>
      <div class="ic" style="background:#fef2f2"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 0 1 15.5-6.2L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-15.5 6.2L3 16"/><path d="M3 21v-5h5"/></svg></div>
      <div class="v" id="k1">–</div><div class="l">Unit rusak berulang</div><div class="s" id="k1s"></div></a>
    <a class="kpi" href="#c1"><span class="code">C1</span>
      <div class="ic" style="background:#fef3c7"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="13" r="8"/><path d="M12 9v4l2.5 2M9 2h6"/></svg></div>
      <div class="v" id="k2">–</div><div class="l">Rata-rata hingga selesai</div><div class="s" id="k2s"></div></a>
    <a class="kpi" href="#b1"><span class="code">B1</span>
      <div class="ic" style="background:#d1fae5"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M15 9.5c-.4-1-1.5-1.5-3-1.5-1.7 0-3 .8-3 2s1.2 1.7 3 2 3 .8 3 2-1.3 2-3 2c-1.5 0-2.600-.5-3-1.500M12 6v2m0 8v2"/></svg></div>
      <div class="v" id="k3">–</div><div class="l">Biaya disetujui</div><div class="s" id="k3s"></div></a>
    <a class="kpi" href="#d2"><span class="code">D2</span>
      <div class="ic" style="background:#eff6ff"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 3v6c0 4.500-3.400 8-8 9-4.600-1-8-4.500-8-9V6z"/><path d="M12 8v4.500M12 16h.01"/></svg></div>
      <div class="v" id="k4">–</div><div class="l">Tindak lanjut masih bermasalah</div><div class="s" id="k4s"></div></a>
  </div>

  <!-- KONTEKS OPERASIONAL -->
  <div class="sec-h" id="ringkasan"><h2>Gambaran Umum Laporan</h2></div>
  <div class="grid">
    <div class="card c7">
      <h3>Laporan masuk per bulan</h3><p class="sub">Jumlah laporan kerusakan dari <code style="font-family:inherit">fakta_laporan</code> berdasarkan tanggal lapor</p>
      <div class="cv" style="height:250px"><canvas id="cTrend" role="img" aria-label="Grafik garis jumlah laporan per bulan"></canvas></div>
    </div>
    <div class="card c5">
      <h3>Laporan per kategori barang</h3><p class="sub">Kategori mana yang paling sering bermasalah</p>
      <div class="cv" style="height:250px"><canvas id="cKat" role="img" aria-label="Grafik batang laporan per kategori"></canvas></div>
    </div>
    <div class="card c12">
      <h3>Posisi status laporan</h3><p class="sub">Di tahap mana seluruh laporan berada saat ini</p>
      <div class="segbar" id="segLap"></div><div class="seglist" id="segLapL"></div>
    </div>

    <div class="card c12" id="heat">
      <div class="q"><div class="t"><h3>Peta panas laporan: kategori × semester</h3></div>
        <div class="chips"><span class="chip gry">fakta_laporan</span><span class="chip amb">Klik untuk memfilter</span></div></div>
      <p class="sub">Makin gelap warnanya, makin banyak laporan. Klik sel, nama kategori, atau judul semester untuk langsung menerapkan filter ke seluruh dashboard; klik sekali lagi untuk melepasnya.</p>
      <div class="hm" id="hm"></div>
      <div class="hmleg">sedikit <span class="hmg"></span> banyak</div>
    </div>
  </div>

  <!-- STRATEGIC INFORMATION -->
  <div class="sec-h" id="strategis"><h2>Strategic Information</h2></div>
  <div class="grid">

    <!-- A3 -->
    <div class="card c12" id="a3">
      <div class="q"><div class="t"><span class="badge">A3</span><h3>Unit barang mana yang rusak berulang kali?</h3></div>
        <div class="chips"><span class="chip gry">fakta_laporan</span><span class="chip red" id="a3chip"></span></div></div>
      <p class="sub">Unit dihitung per <b>inventaris</b>, bukan per jenis barang, sehingga yang terlihat adalah unit fisik yang sama dilaporkan berulang.</p>
      <div class="range"><label for="thr">Ambang “ganti unit”</label><input type="range" id="thr" min="2" max="6" step="1" value="3"><output id="thrO">≥ 3 laporan</output></div>
      <div class="grid" style="gap:22px">
        <div class="c7" style="min-width:0">
          <div class="legend"><span><i style="background:var(--red)"></i>Kandidat diganti (≥ ambang)</span><span><i style="background:var(--navy)"></i>Dipantau</span></div>
          <div class="cv" id="topBox" style="height:340px"><canvas id="cTop" role="img" aria-label="10 unit barang paling sering dilaporkan"></canvas></div>
        </div>
        <div class="c5" style="min-width:0">
          <p style="font-size:12.5px;font-weight:700;color:var(--ink);margin-bottom:8px">Sebaran unit berulang menurut frekuensi laporan</p>
          <div class="cv" style="height:150px"><canvas id="cFreq" role="img" aria-label="Jumlah unit menurut frekuensi laporan"></canvas></div>
          <p style="font-size:12.5px;font-weight:700;color:var(--ink);margin:14px 0 8px">Daftar kandidat ganti unit</p>
          <div class="tw" style="max-height:215px"><table><thead><tr><th>Unit</th><th class="n">Laporan</th><th>Terakhir</th></tr></thead><tbody id="a3tb"></tbody></table></div>
        </div>
      </div>
      <div class="insight" id="a3i"></div>
    </div>

    <!-- C1 -->
    <div class="card c12" id="c1">
      <div class="q"><div class="t"><span class="badge">C1</span><h3>Berapa rata-rata lama laporan sampai selesai, dan apakah prioritas tinggi lebih cepat?</h3></div>
        <div class="chips"><span class="chip gry">fakta_laporan</span><span class="chip amb" id="c1chip"></span></div></div>
      <p class="sub">Dihitung dari laporan berstatus <b>selesai</b> (durasi_penyelesaian_jam ÷ 24). Laporan yang masih berjalan atau dihentikan tidak ikut.</p>
      <div class="range"><label for="tgt">Target waktu layanan</label><input type="range" id="tgt" min="1" max="30" step="1" value="7"><output id="tgtO">7 hari</output><span class="chips"><span class="chip grn" id="inT"></span></span></div>
      <div class="grid" style="gap:22px">
        <div class="c5" style="min-width:0">
          <p style="font-size:12.5px;font-weight:700;color:var(--ink);margin-bottom:8px">Rata-rata durasi menurut prioritas (hari)</p>
          <div class="cv" style="height:190px"><canvas id="cPrio" role="img" aria-label="Rata-rata durasi penyelesaian per prioritas dibanding target"></canvas></div>
          <p style="font-size:12.5px;font-weight:700;color:var(--ink);margin:18px 0 8px">Sebaran durasi penyelesaian</p>
          <div class="legend" style="margin-bottom:4px"><span><i style="background:var(--red)"></i>Tinggi</span><span><i style="background:var(--blue)"></i>Rendah</span></div>
          <div class="cv" style="height:170px"><canvas id="cHist" role="img" aria-label="Histogram durasi penyelesaian"></canvas></div>
        </div>
        <div class="c7" style="min-width:0">
          <p style="font-size:12.5px;font-weight:700;color:var(--ink);margin-bottom:8px">Tren rata-rata durasi per semester (hari)</p>
          <div class="legend"><span><i style="background:var(--red)"></i>Prioritas tinggi</span><span><i style="background:var(--blue)"></i>Prioritas rendah</span><span><i class="ln" style="background:var(--navy)"></i>Target</span></div>
          <div class="cv" style="height:355px"><canvas id="cDur" role="img" aria-label="Tren durasi penyelesaian per semester"></canvas></div>
        </div>
      </div>
      <div class="insight" id="c1i"></div>
    </div>

    <!-- B1 -->
    <div class="card c12" id="b1">
      <div class="q"><div class="t"><span class="badge">B1</span><h3>Berapa estimasi biaya yang disetujui per semester dan tahun ajaran?</h3></div>
        <div class="chips"><span class="chip gry">fakta_pengajuan_dana</span><span class="chip grn" id="b1chip"></span></div></div>
      <p class="sub">Memakai <b>biaya_disetujui</b>, bukan estimasi_biaya, sehingga pengajuan yang belum atau tidak disetujui tidak ikut terhitung.</p>
      <div class="grid" style="gap:22px">
        <div class="c7" style="min-width:0">
          <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:8px">
            <div class="legend" style="margin:0"><span><i style="background:var(--navy)"></i>Biaya disetujui</span><span><i style="background:#cbd5e1"></i>Estimasi yang diajukan</span></div>
            <div class="seg" role="group" aria-label="Agregasi"><button class="on" data-g="sem">Per semester</button><button data-g="ta">Per tahun ajaran</button></div>
          </div>
          <div class="cv" style="height:300px"><canvas id="cBiaya" role="img" aria-label="Biaya disetujui dan estimasi per periode"></canvas></div>
        </div>
        <div class="c5" style="min-width:0">
          <p style="font-size:12.5px;font-weight:700;color:var(--ink);margin-bottom:8px">Status pengajuan dana</p>
          <div class="cv" style="height:150px"><canvas id="cDana" role="img" aria-label="Komposisi status pengajuan dana"></canvas></div>
          <p style="font-size:12.5px;font-weight:700;color:var(--ink);margin:16px 0 8px">Biaya disetujui per kategori</p>
          <div class="cv" style="height:140px" id="bkBox"><canvas id="cBK" role="img" aria-label="Biaya disetujui per kategori barang"></canvas></div>
        </div>
      </div>
      <div class="insight" id="b1i"></div>
    </div>

    <!-- D2 -->
    <div class="card c12" id="d2">
      <div class="q"><div class="t"><span class="badge">D2</span><h3>Berapa persen tindak lanjut yang dikonfirmasi “masih bermasalah”?</h3></div>
        <div class="chips"><span class="chip gry">fakta_tindak_lanjut</span><span class="chip" id="d2chip"></span></div></div>
      <p class="sub">Persentase dihitung dari tindak lanjut yang <b>sudah dikonfirmasi</b> pelapor (sesuai atau masih bermasalah).</p>
      <div class="grid" style="gap:22px">
        <div class="c4" style="min-width:0">
          <div class="cv" style="height:230px"><canvas id="cD2" role="img" aria-label="Komposisi hasil konfirmasi tindak lanjut"></canvas></div>
          <div class="legend" style="justify-content:center;margin:8px 0 0"><span><i style="background:var(--green)"></i>Sesuai</span><span><i style="background:var(--red)"></i>Masih bermasalah</span></div>
        </div>
        <div class="c4" style="min-width:0">
          <p style="font-size:12.5px;font-weight:700;color:var(--ink);margin-bottom:8px">% masih bermasalah per kategori <span style="font-weight:500;color:var(--muted)">(min. 5 terkonfirmasi)</span></p>
          <div class="cv" style="height:230px"><canvas id="cD2K" role="img" aria-label="Persentase masih bermasalah per kategori"></canvas></div>
        </div>
        <div class="c4" style="min-width:0">
          <p style="font-size:12.5px;font-weight:700;color:var(--ink);margin-bottom:8px">Tren per semester (%)</p>
          <div class="cv" style="height:230px"><canvas id="cD2T" role="img" aria-label="Tren persentase masih bermasalah"></canvas></div>
        </div>
        <div class="c12" style="min-width:0">
          <p style="font-size:12.5px;font-weight:700;color:var(--ink);margin-bottom:8px">Seluruh status tindak lanjut</p>
          <div class="segbar" id="segTL"></div><div class="seglist" id="segTLL"></div>
        </div>
      </div>
      <div class="insight" id="d2i"></div>
    </div>
  </div>

  <!-- STATISTIKA DESKRIPTIF -->
  <div class="sec-h" id="statistik"><h2>Statistika Deskriptif</h2><span>Eksplorasi interaktif · mengikuti filter di atas</span></div>
  <div class="grid">
    <div class="card c12" id="ds">
      <div class="q"><div class="t"><span class="badge">DS</span><h3>Bagaimana sebaran datanya? Pilih variabel, lalu jelajahi.</h3></div>
        <div class="chips"><span class="chip gry" id="dsSrc"></span><span class="chip" id="dsN"></span><button type="button" class="chip focus" id="dsFocus" hidden></button></div></div>
      <p class="sub" id="dsSub"></p>
      <div class="vpick" id="dsVars" role="group" aria-label="Pilih variabel"></div>
      <div class="dsopt">
        <label class="dsl">Kelompokkan menurut<select id="dsGrp"></select></label>
        <div class="tgs">
          <label class="tg" id="dsNormW"><input type="checkbox" id="dsNorm" checked><span>Kurva normal</span></label>
          <label class="tg" id="dsLogW"><input type="checkbox" id="dsLog" checked><span>Skala log</span></label>
          <label class="tg"><input type="checkbox" id="dsPts" checked><span>Titik data</span></label>
        </div>
        <span class="spacer"></span>
        <button class="btn-g" id="dsCsv" type="button">Unduh ringkasan (CSV)</button>
      </div>
      <div class="tiles" id="dsTiles"></div>
      <div class="grid" style="gap:18px;margin-top:18px">
        <div class="c7 pane">
          <div class="ph"><p class="pt">Histogram &amp; distribusi frekuensi <span id="dsHFor" style="font-weight:500;color:var(--muted)"></span></p>
            <div class="sgx" id="dsView" role="group" aria-label="Tampilan"><button type="button" class="on" data-v="chart">Grafik</button><button type="button" data-v="table">Tabel frekuensi</button></div></div>
          <div class="range" style="margin-bottom:10px"><label for="dsBins">Jumlah kelas</label><input type="range" id="dsBins" min="3" max="30" step="1" value="10"><output id="dsBinsO"></output></div>
          <div id="dsHChart">
            <div class="legend"><span><i class="ln" style="background:#d9a900"></i>Rata-rata</span><span><i class="ln" style="background:var(--navy)"></i>Median</span><span id="lgNorm"><i class="ln" style="background:var(--red)"></i>Kurva normal</span><span><i style="background:var(--amber)"></i>Wilayah pencilan</span></div>
            <div class="cv" style="height:300px"><canvas id="cDsH" role="img" aria-label="Histogram variabel terpilih"></canvas></div>
          </div>
          <div class="tw" id="dsFT" hidden style="max-height:360px"><table><thead><tr><th>Kelas</th><th class="n">Frekuensi</th><th class="n">Relatif</th><th class="n">Kumulatif</th><th style="width:30%"></th></tr></thead><tbody id="dsFTb"></tbody></table></div>
        </div>
        <div class="c5 pane">
          <p class="pt">Box plot <span id="dsBxFor" style="font-weight:500;color:var(--muted)"></span></p>
          <p class="ps">Kotak = 50% data tengah · garis tebal = median · ◆ = rata-rata · ○ merah = pencilan. Arahkan kursor untuk ringkasan lima angka, klik baris untuk fokus.</p>
          <div id="dsBox" class="bx"></div>
        </div>
        <div class="c7 pane">
          <p class="pt">Penjelajah persentil</p>
          <p class="ps">Geser untuk melihat batas nilai pada persentil tertentu (kurva = distribusi kumulatif empiris).</p>
          <div class="range"><label for="dsP">Persentil</label><input type="range" id="dsP" min="1" max="99" step="1" value="50"><output id="dsPO">P50</output><span class="pq" id="dsPQ"></span></div>
          <div class="pbig" id="dsPTxt" aria-live="polite"></div>
          <div class="cv" style="height:230px"><canvas id="cDsE" role="img" aria-label="Distribusi kumulatif empiris"></canvas></div>
        </div>
        <div class="c5 pane">
          <p class="pt" style="margin-bottom:6px">Bentuk distribusi</p>
          <div class="shp"><h4>Kemiringan (skewness) <span class="chip" id="skV"></span></h4>
            <div class="gauge"><div class="gz" id="skZ"></div><i class="gm" id="skM"><span id="skL"></span></i></div><div class="gl" id="skG"></div><p id="skT"></p></div>
          <div class="shp"><h4>Keruncingan (kurtosis) <span class="chip" id="kuV"></span></h4>
            <div class="gauge"><div class="gz" id="kuZ"></div><i class="gm" id="kuM"><span id="kuL"></span></i></div><div class="gl" id="kuG"></div><p id="kuT"></p></div>
          <div class="shp"><h4>Pencilan (aturan 1,5 × IQR) <span class="chip" id="ouV"></span></h4><p id="ouT"></p></div>
        </div>
        <div class="c12 pane">
          <div class="ph"><p class="pt">Perbandingan antarkelompok <span id="dsCmpFor" style="font-weight:500;color:var(--muted)"></span></p><span class="ps" style="margin:0">Klik judul kolom untuk mengurutkan · klik baris untuk fokus</span></div>
          <div class="tw" style="max-height:none"><table class="cmp" id="dsCmp"></table></div>
        </div>
      </div>
      <div class="insight" id="dsI"></div>
    </div>
  </div>
</main>

{{-- Chart.js 4.4.1, versi yang sama dengan desain asli --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>

{{-- Data dari Data Warehouse, dikirim RekapitulasiController --}}
<script>
window.SIMANTAP_DW = @json($dataDw);
window.SIMANTAP_NAMA = @json($pengguna->nama);
</script>

{{-- Blok verbatim: Blade tidak memproses isi skrip di bawah ini, jadi kode JS desain asli aman apa adanya --}}
@verbatim
<script>
const _fonts = document.fonts ? Promise.all(['400','500','600','700','800'].map(w=>document.fonts.load(w+' 12px Poppins'))) : Promise.resolve();
Promise.race([_fonts, new Promise(r=>setTimeout(r,2500))]).catch(()=>{}).then(()=>{
const D = window.SIMANTAP_DW; // L = laporan, P = pengajuan dana, T = tindak lanjut
const $ = id => document.getElementById(id);
const S = {ta:'all', sem:'all', kat:'all', thr:3, tgt:7, grp:'sem'};
const C = {navy:'#2b4885', red:'#dc2626', blue:'#3b82f6', green:'#10b981', amber:'#f59e0b', slate:'#cbd5e1', grid:'#eef2f7', muted:'#64748b', ink:'#1e2f57', gray:'#94a3b8'};
const MON = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
const MONF = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
const nf = (n,d=0)=> Number(n).toLocaleString('id-ID',{minimumFractionDigits:d,maximumFractionDigits:d});
const rp = v => 'Rp' + nf(Math.round(v));
const rps = v => v>=1e9 ? 'Rp'+nf(v/1e9,2)+' M' : v>=1e6 ? 'Rp'+nf(v/1e6,1)+' jt' : rp(v);
const dstr = k => { const s=String(k); return +s.slice(6)+' '+MON[+s.slice(4,6)-1]+' '+s.slice(0,4); };
const avg = a => a.length ? a.reduce((x,y)=>x+y,0)/a.length : null;
const sum = (a,f) => a.reduce((x,r)=>x+f(r),0);
const pct = (a,b) => b ? a/b*100 : null;

// ---------- periods ----------
const real = r => r.ta !== 'Belum dimulai';
const periodsAll = [...new Set(D.L.filter(real).map(r=>r.ta+'|'+r.sem))].sort((a,b)=>{const [ta,sa]=a.split('|'),[tb,sb]=b.split('|');return ta===tb?(sa==='Ganjil'?-1:1):(ta<tb?-1:1)});
const lastP = periodsAll[periodsAll.length-1];
const pl = p => {const [ta,sem]=p.split('|'); return sem+' '+ta.slice(2,4)+'/'+ta.slice(7)+(p===lastP?'*':'');};
const TAS = [...new Set(periodsAll.map(p=>p.split('|')[0]))];
const KATS = [...new Set(D.L.map(r=>r.kat))].sort();

// ---------- filter ----------
const fR = r => (S.ta==='all'||r.ta===S.ta)&&(S.sem==='all'||r.sem===S.sem)&&(S.kat==='all'||r.kat===S.kat);
const activeP = () => periodsAll.filter(p=>{const [ta,sem]=p.split('|');return (S.ta==='all'||ta===S.ta)&&(S.sem==='all'||sem===S.sem)});

// ---------- chart plumbing ----------
Chart.defaults.font.family = "'Poppins',system-ui,sans-serif";
Chart.defaults.font.size = 11.5;
Chart.defaults.color = C.muted;
Chart.defaults.maintainAspectRatio = false;
Chart.defaults.animation.duration = 450;
Chart.defaults.plugins.legend.display = false;
Object.assign(Chart.defaults.plugins.tooltip,{backgroundColor:'#fff',titleColor:C.ink,bodyColor:'#334155',borderColor:'#e2e8f0',borderWidth:1,padding:11,boxPadding:5,cornerRadius:12,titleFont:{weight:'700',size:12.5},bodyFont:{size:12},displayColors:true,usePointStyle:true});
Chart.defaults.plugins.tooltip.caretSize = 6;

const P_target = {id:'targetLine',afterDatasetsDraw(ch){
  const o = ch.options.plugins.targetLine; if(!o||o.value==null) return;
  const {ctx,chartArea:a,scales:{x,y}} = ch; ctx.save();
  ctx.strokeStyle = C.navy; ctx.lineWidth = 2; ctx.setLineDash([6,4]); ctx.beginPath();
  let lx, ly;
  if(o.axis==='x'){ const px=x.getPixelForValue(o.value); if(px<a.left||px>a.right){ctx.restore();return;} ctx.moveTo(px,a.top); ctx.lineTo(px,a.bottom); lx=px; ly=a.top; }
  else { const py=y.getPixelForValue(o.value); if(py<a.top||py>a.bottom){ctx.restore();return;} ctx.moveTo(a.left,py); ctx.lineTo(a.right,py); lx=a.right; ly=py; }
  ctx.stroke(); ctx.setLineDash([]);
  ctx.font = "700 11px Poppins"; const t = 'Target '+o.value+' hr'; const w = ctx.measureText(t).width+14;
  let bx = o.axis==='x' ? Math.min(lx+4, a.right-w) : a.right-w, by = o.axis==='x' ? a.top-2 : ly-24;
  if(o.axis==='x') by = a.top-24;
  ctx.fillStyle = C.navy; ctx.beginPath(); ctx.roundRect(bx,by,w,19,6); ctx.fill();
  ctx.fillStyle = '#fff'; ctx.textBaseline='middle'; ctx.fillText(t,bx+7,by+10);
  ctx.restore();
}};
const P_endLabels = {id:'endLabels',afterDatasetsDraw(ch){
  const o = ch.options.plugins.endLabels; if(!o||!o.labels) return;
  const {ctx} = ch; ctx.save(); ctx.font="700 11.5px Poppins"; ctx.fillStyle=C.ink; ctx.textBaseline='middle';
  const m = ch.getDatasetMeta(0);
  m.data.forEach((b,i)=>{ const t=o.labels[i]; if(t==null||t==='') return;
    if(o.vertical){ ctx.textAlign='center'; ctx.fillText(t,b.x,b.y-9); }
    else { ctx.textAlign='left'; ctx.fillText(t,b.x+7,b.y); } });
  ctx.restore();
}};
const P_center = {id:'centerText',afterDraw(ch){
  const o = ch.options.plugins.centerText; if(!o||o.big==null||ch.config.type!=='doughnut') return;
  const {ctx,chartArea:a} = ch; const cx=(a.left+a.right)/2, cy=(a.top+a.bottom)/2; ctx.save();
  ctx.textAlign='center'; ctx.textBaseline='middle';
  ctx.fillStyle=C.navy; ctx.font="800 26px Poppins"; ctx.fillText(o.big,cx,cy-6);
  ctx.fillStyle=C.muted; ctx.font="500 11px Poppins"; ctx.fillText(o.small,cx,cy+16); ctx.restore();
}};
Chart.register(P_target,P_endLabels,P_center);

const axX = (extra={}) => Object.assign({grid:{display:false},border:{color:'#e2e8f0'},ticks:{color:C.muted}},extra);
const axY = (extra={}) => Object.assign({grid:{color:C.grid},border:{display:false},ticks:{color:C.muted,padding:6},beginAtZero:true},extra);
const mk = (id,cfg) => new Chart($(id),cfg);
const charts = {};

charts.trend = mk('cTrend',{type:'line',data:{labels:[],datasets:[{label:'Laporan',data:[],borderColor:C.navy,borderWidth:2.5,tension:.35,fill:true,backgroundColor:ctx=>{const g=ctx.chart.ctx.createLinearGradient(0,0,0,250);g.addColorStop(0,'rgba(43,72,133,.22)');g.addColorStop(1,'rgba(43,72,133,0)');return g},pointRadius:0,pointHoverRadius:6,pointHoverBackgroundColor:C.navy,pointHoverBorderColor:'#fff',pointHoverBorderWidth:2}]},
  options:{interaction:{mode:'index',intersect:false},scales:{x:axX({ticks:{color:C.muted,maxTicksLimit:10,maxRotation:0}}),y:axY({ticks:{color:C.muted,precision:0}})},plugins:{tooltip:{callbacks:{title:i=>i[0].dataset.full[i[0].dataIndex],label:c=>' '+c.parsed.y+' laporan'}}}}});
charts.kat = mk('cKat',{type:'bar',data:{labels:[],datasets:[{data:[],backgroundColor:C.navy,borderRadius:6,borderSkipped:false,barPercentage:.68}]},
  options:{indexAxis:'y',layout:{padding:{right:34}},scales:{x:axY({grid:{color:C.grid},ticks:{precision:0}}),y:axX({ticks:{color:'#334155'}})},plugins:{endLabels:{labels:[]},tooltip:{callbacks:{label:c=>' '+c.parsed.x+' laporan'}}}}});
charts.top = mk('cTop',{type:'bar',data:{labels:[],datasets:[{data:[],backgroundColor:[],borderRadius:6,borderSkipped:false,barPercentage:.7}]},
  options:{indexAxis:'y',layout:{padding:{right:36}},scales:{x:axY({ticks:{precision:0,stepSize:1}}),y:axX({ticks:{color:'#334155',font:{size:11.5}}})},plugins:{endLabels:{labels:[]},tooltip:{callbacks:{title:i=>i[0].dataset.full[i[0].dataIndex],label:c=>' '+c.parsed.x+' laporan',afterLabel:c=>' '+c.dataset.kats[c.dataIndex]}}}}});
charts.freq = mk('cFreq',{type:'bar',data:{labels:[],datasets:[{data:[],backgroundColor:C.navy,borderRadius:6,borderSkipped:false,barPercentage:.6}]},
  options:{layout:{padding:{top:18}},scales:{x:axX(),y:axY({display:false})},plugins:{endLabels:{labels:[],vertical:true},tooltip:{callbacks:{label:c=>' '+c.parsed.y+' unit'}}}}});
charts.prio = mk('cPrio',{type:'bar',data:{labels:['Tinggi','Rendah'],datasets:[{data:[],backgroundColor:[C.red,C.blue],borderRadius:8,borderSkipped:false,barPercentage:.55}]},
  options:{indexAxis:'y',layout:{padding:{right:92,top:24}},scales:{x:axY({title:{display:false},suggestedMax:30}),y:axX({ticks:{color:'#334155',font:{weight:'600'}}})},plugins:{targetLine:{value:7,axis:'x'},endLabels:{labels:[]},tooltip:{callbacks:{label:c=>' '+nf(c.parsed.x,1)+' hari rata-rata',afterLabel:c=>' '+c.dataset.ns[c.dataIndex]+' laporan selesai'}}}}});
charts.dur = mk('cDur',{type:'line',data:{labels:[],datasets:[
  {label:'Prioritas tinggi',data:[],borderColor:C.red,backgroundColor:C.red,borderWidth:2.5,tension:.25,pointRadius:5,pointHoverRadius:7,pointBorderColor:'#fff',pointBorderWidth:2},
  {label:'Prioritas rendah',data:[],borderColor:C.blue,backgroundColor:C.blue,borderWidth:2.5,tension:.25,pointRadius:5,pointHoverRadius:7,pointBorderColor:'#fff',pointBorderWidth:2}]},
  options:{interaction:{mode:'index',intersect:false},scales:{x:axX(),y:axY({suggestedMax:30})},plugins:{targetLine:{value:7,axis:'y'},tooltip:{callbacks:{label:c=>' '+c.dataset.label+': '+(c.parsed.y==null?'–':nf(c.parsed.y,1)+' hari')}}}}});
charts.hist = mk('cHist',{type:'bar',data:{labels:['≤3 hr','4–7','8–14','15–30','31–60','>60'],datasets:[
  {label:'Tinggi',data:[],backgroundColor:C.red,borderColor:'#fff',borderWidth:{top:2},borderRadius:4,borderSkipped:false},
  {label:'Rendah',data:[],backgroundColor:C.blue,borderColor:'#fff',borderWidth:{top:2},borderRadius:4,borderSkipped:false}]},
  options:{interaction:{mode:'index',intersect:false},scales:{x:axX({stacked:true}),y:axY({stacked:true,ticks:{precision:0}})},plugins:{tooltip:{callbacks:{label:c=>' '+c.dataset.label+': '+c.parsed.y+' laporan'}}}}});
charts.biaya = mk('cBiaya',{type:'bar',data:{labels:[],datasets:[
  {label:'Biaya disetujui',data:[],backgroundColor:C.navy,borderRadius:7,borderSkipped:false,barPercentage:.82,categoryPercentage:.7},
  {label:'Estimasi diajukan',data:[],backgroundColor:C.slate,borderRadius:7,borderSkipped:false,barPercentage:.82,categoryPercentage:.7}]},
  options:{layout:{padding:{top:20}},interaction:{mode:'index',intersect:false},scales:{x:axX(),y:axY({ticks:{callback:v=>v>=1e6?nf(v/1e6)+' jt':v}})},plugins:{endLabels:{labels:[],vertical:true},tooltip:{callbacks:{label:c=>' '+c.dataset.label+': '+rp(c.parsed.y)}}}}});
charts.dana = mk('cDana',{type:'doughnut',data:{labels:['Disetujui','Revisi','Diajukan'],datasets:[{data:[],backgroundColor:[C.green,C.amber,C.gray],borderColor:'#fff',borderWidth:3,hoverOffset:6}]},
  options:{cutout:'68%',layout:{padding:4},plugins:{legend:{display:true,position:'right',labels:{usePointStyle:true,pointStyle:'rectRounded',boxWidth:9,boxHeight:9,padding:12,color:C.muted,generateLabels:ch=>ch.data.labels.map((l,i)=>({text:l+' · '+ch.data.datasets[0].data[i],fillStyle:ch.data.datasets[0].backgroundColor[i],strokeStyle:'#fff',fontColor:C.muted,index:i,pointStyle:'rectRounded'}))}},centerText:{big:'0',small:'pengajuan'},tooltip:{callbacks:{label:c=>' '+c.label+': '+c.parsed+' pengajuan',afterLabel:c=>' '+rp(c.dataset.sums[c.dataIndex])+' diajukan'}}}}});
charts.bk = mk('cBK',{type:'bar',data:{labels:[],datasets:[{data:[],backgroundColor:C.navy,borderRadius:6,borderSkipped:false,barPercentage:.7}]},
  options:{indexAxis:'y',layout:{padding:{right:62}},scales:{x:axY({display:false}),y:axX({ticks:{color:'#334155'}})},plugins:{endLabels:{labels:[]},tooltip:{callbacks:{label:c=>' '+rp(c.parsed.x)}}}}});
charts.d2 = mk('cD2',{type:'doughnut',data:{labels:['Sesuai','Masih bermasalah'],datasets:[{data:[],backgroundColor:[C.green,C.red],borderColor:'#fff',borderWidth:3,hoverOffset:6}]},
  options:{cutout:'70%',layout:{padding:4},plugins:{centerText:{big:'0%',small:'masih bermasalah'},tooltip:{callbacks:{label:c=>' '+c.label+': '+c.parsed+' tindak lanjut'}}}}});
charts.d2k = mk('cD2K',{type:'bar',data:{labels:[],datasets:[{data:[],backgroundColor:C.red,borderRadius:6,borderSkipped:false,barPercentage:.7}]},
  options:{indexAxis:'y',layout:{padding:{right:56}},scales:{x:axY({ticks:{callback:v=>v+'%'}}),y:axX({ticks:{color:'#334155'}})},plugins:{endLabels:{labels:[]},tooltip:{callbacks:{label:c=>' '+nf(c.parsed.x,1)+'% masih bermasalah',afterLabel:c=>' '+c.dataset.ns[c.dataIndex]}}}}});
charts.d2t = mk('cD2T',{type:'line',data:{labels:[],datasets:[{label:'% masih bermasalah',data:[],borderColor:C.red,backgroundColor:C.red,borderWidth:2.5,tension:.25,pointRadius:5,pointHoverRadius:7,pointBorderColor:'#fff',pointBorderWidth:2}]},
  options:{layout:{padding:{top:16,left:6,right:16}},scales:{x:axX(),y:axY({ticks:{callback:v=>v+'%'},suggestedMax:15})},plugins:{endLabels:{labels:[],vertical:true},tooltip:{callbacks:{label:c=>' '+nf(c.parsed.y,1)+'% masih bermasalah',afterLabel:c=>' '+c.dataset.ns[c.dataIndex]}}}}});
// endLabels for line charts: use dataset 0 meta
const setH = (id,px)=>{ $(id).style.height = px+'px'; };

// ---------- helpers ----------
const seg = (barId, listId, items) => {
  const tot = sum(items,i=>i.n);
  $(barId).innerHTML = items.filter(i=>i.n>0).map(i=>`<div style="flex:${i.n};background:${i.c}" title="${i.l}: ${i.n} (${nf(pct(i.n,tot),1)}%)"></div>`).join('');
  $(listId).innerHTML = items.map(i=>`<span><i style="background:${i.c}"></i>${i.l} <b>${nf(i.n)}</b> <small>(${tot?nf(pct(i.n,tot),1):0}%)</small></span>`).join('');
};
const durDays = r => r.jam/24;

// ---------- compute (also used for verification) ----------
function calc(){
  const L = D.L.filter(fR), P = D.P.filter(fR), T = D.T.filter(fR);
  // A3
  const byInv = {}; L.forEach(r=>{(byInv[r.inv] ||= {inv:r.inv,nama:r.nama,kat:r.kat,n:0,last:0,st:''}); const o=byInv[r.inv]; o.n++; if(r.d>=o.last){o.last=r.d;o.st=r.st}});
  const units = Object.values(byInv).sort((a,b)=>b.n-a.n||a.inv-b.inv);
  const rep = units.filter(u=>u.n>1);
  // C1
  const sel = L.filter(r=>r.st==='selesai'&&r.jam!=null);
  const hi = sel.filter(r=>r.pr==='tinggi'), lo = sel.filter(r=>r.pr==='rendah');
  // B1
  const ok = sum(P,r=>r.ok), est = sum(P,r=>r.est);
  // D2
  const conf = T.filter(r=>r.hk!=='Belum dikonfirmasi'), bad = sum(conf,r=>r.flag);
  return {L,P,T,units,rep,sel,hi,lo,ok,est,conf,bad};
}

function verifyRef(){
  const sv = {...S}; S.ta='all';S.sem='all';S.kat='all';
  const c = calc(); S.ta=sv.ta;S.sem=sv.sem;S.kat=sv.kat;
  const chk = [
    ['A3', c.rep.length===47], ['C1 tinggi', c.hi.length===155 && nf(avg(c.hi.map(durDays)),1)==='16,6'],
    ['C1 rendah', c.lo.length===297 && nf(avg(c.lo.map(durDays)),1)==='21,9'],
    ['B1', Math.round(c.ok)===104320000], ['D2', c.bad===37 && c.conf.length===490]];
  return chk;
}
const REF = verifyRef();

// ---------- render ----------
function render(){
  const c = calc(); const {L,P,T} = c; const AP = activeP();

  // hero + greeting
  const h = new Date().getHours();
  $('greet').textContent = 'Selamat '+(h<11?'Pagi':h<15?'Siang':h<18?'Sore':'Malam')+', '+window.SIMANTAP_NAMA+'!';
  const dAll = avg(c.sel.map(durDays));
  $('heroText').innerHTML = `Pada filter saat ini tercatat <b>${nf(L.length)} laporan</b>, <b>${nf(c.rep.length)} unit barang</b> rusak berulang, dan <b>${rps(c.ok)}</b> biaya perbaikan disetujui. Rata-rata laporan selesai dalam <b>${dAll==null?'–':nf(dAll,1)+' hari'}</b>, dan <b>${c.conf.length?nf(pct(c.bad,c.conf.length),1)+'%':'–'}</b> tindak lanjut terkonfirmasi masih bermasalah.`;

  // KPIs
  $('k1').innerHTML = nf(c.rep.length)+'<small>unit</small>';
  $('k1s').innerHTML = `dari <b>${nf(c.units.length)}</b> unit yang pernah dilaporkan`;
  $('k2').innerHTML = (dAll==null?'–':nf(dAll,1))+'<small>hari</small>';
  const dh=avg(c.hi.map(durDays)), dl=avg(c.lo.map(durDays));
  $('k2s').innerHTML = `Tinggi <b>${dh==null?'–':nf(dh,1)}</b> · Rendah <b>${dl==null?'–':nf(dl,1)}</b> hari`;
  $('k3').textContent = rps(c.ok);
  $('k3s').innerHTML = `<b>${c.est?nf(pct(c.ok,c.est),0):0}%</b> dari estimasi ${rps(c.est)}`;
  $('k4').textContent = c.conf.length ? nf(pct(c.bad,c.conf.length),1)+'%' : '–';
  $('k4s').innerHTML = `<b>${c.bad}</b> dari <b>${c.conf.length}</b> yang terkonfirmasi`;

  // --- Context: trend ---
  const months=[]; for(let y=2024;y<=2026;y++)for(let m=1;m<=12;m++){const ym=y*100+m; if(ym<202407||ym>202610)continue; const ta=m<=6?`${y-1}/${y}`:`${y}/${y+1}`, sem=m<=6?'Genap':'Ganjil';
    if((S.ta==='all'||ta===S.ta)&&(S.sem==='all'||sem===S.sem)) months.push(ym);}
  const cnt = {}; L.forEach(r=>{const k=Math.floor(r.d/100); cnt[k]=(cnt[k]||0)+1});
  charts.trend.data.labels = months.map(ym=>MON[ym%100-1]+' '+String(ym).slice(2,4));
  charts.trend.data.datasets[0].data = months.map(ym=>cnt[ym]||0);
  charts.trend.data.datasets[0].full = months.map(ym=>MONF[ym%100-1]+' '+Math.floor(ym/100));
  charts.trend.update();

  // --- Context: kategori ---
  const kc = {}; L.forEach(r=>kc[r.kat]=(kc[r.kat]||0)+1);
  let ks = Object.entries(kc).sort((a,b)=>b[1]-a[1]); if(ks.length>7){const rest=ks.slice(7).reduce((x,y)=>x+y[1],0); ks=ks.slice(0,7).concat([['Lainnya',rest]]);}
  charts.kat.data.labels = ks.map(k=>k[0]); charts.kat.data.datasets[0].data = ks.map(k=>k[1]);
  charts.kat.options.plugins.endLabels.labels = ks.map(k=>nf(k[1])); charts.kat.update();

  // --- Context: status laporan ---
  const stc = {}; L.forEach(r=>stc[r.st]=(stc[r.st]||0)+1);
  const stDef = [['selesai','Selesai',C.green],['dihentikan','Dihentikan',C.gray],['ditangani','Ditangani',C.blue],['disetujui','Disetujui',C.navy],['diperiksa','Diperiksa',C.amber],['masuk','Masuk','#7c3aed']];
  seg('segLap','segLapL',stDef.map(s=>({l:s[1],c:s[2],n:stc[s[0]]||0})));

  // --- A3 ---
  const thr = S.thr; $('thrO').textContent = '≥ '+thr+' laporan';
  const top = c.units.slice(0,10);
  charts.top.data.labels = top.map(u=>u.nama+' #'+u.inv);
  charts.top.data.datasets[0].data = top.map(u=>u.n);
  charts.top.data.datasets[0].backgroundColor = top.map(u=>u.n>=thr?C.red:C.navy);
  charts.top.data.datasets[0].full = top.map(u=>u.nama+' · inventaris #'+u.inv);
  charts.top.data.datasets[0].kats = top.map(u=>u.kat);
  charts.top.options.plugins.endLabels.labels = top.map(u=>u.n+'×');
  charts.top.update();
  const fr = {}; c.rep.forEach(u=>fr[u.n]=(fr[u.n]||0)+1);
  const fmax = Math.max(1,...Object.keys(fr).map(Number)); const fk = []; for(let i=2;i<=fmax;i++) fk.push(i);
  charts.freq.data.labels = fk.map(k=>k+'× lapor');
  charts.freq.data.datasets[0].backgroundColor = fk.map(k=>k>=thr?C.red:C.navy);
  charts.freq.data.datasets[0].data = fk.map(k=>fr[k]||0); charts.freq.options.plugins.endLabels.labels = fk.map(k=>fr[k]||''); charts.freq.update();
  const cand = c.units.filter(u=>u.n>=thr);
  $('a3tb').innerHTML = cand.length ? cand.map(u=>`<tr><td><b>${u.nama}</b><small>#${u.inv} · ${u.kat}</small></td><td class="n"><span class="st ${u.n>=5?'r':'a'}">${u.n}×</span></td><td>${dstr(u.last)}</td></tr>`).join('') : '<tr><td colspan="3" class="empty">Tidak ada unit di atas ambang.</td></tr>';
  $('a3chip').textContent = cand.length+' kandidat ganti unit';
  if(c.units.length){
    const mx = c.units[0].n, ties = c.units.filter(u=>u.n===mx);
    $('a3i').innerHTML = `<div><b>${ties.slice(0,3).map(u=>u.nama+' #'+u.inv).join(' dan ')}</b> paling sering dilaporkan (${mx}×). Ada <b>${c.rep.length} unit</b> yang dilaporkan lebih dari sekali, dan <b>${cand.length} unit</b> sudah mencapai ambang ${thr} laporan sehingga layak dipertimbangkan untuk diganti, bukan diperbaiki lagi.</div>`;
  } else $('a3i').innerHTML = '<div>Tidak ada data laporan pada filter ini.</div>';

  // --- C1 ---
  const tgt = S.tgt; $('tgtO').textContent = tgt+' hari';
  const hiD = c.hi.map(durDays), loD = c.lo.map(durDays);
  charts.prio.data.datasets[0].data = [dh??0, dl??0];
  charts.prio.data.datasets[0].ns = [c.hi.length,c.lo.length];
  charts.prio.options.plugins.targetLine.value = tgt;
  charts.prio.options.scales.x.suggestedMax = Math.max(30, Math.ceil(Math.max(dh||0,dl||0)/5)*5+5);
  charts.prio.options.plugins.endLabels.labels = [dh==null?'–':nf(dh,1)+' hr · n='+c.hi.length, dl==null?'–':nf(dl,1)+' hr · n='+c.lo.length];
  charts.prio.update();
  charts.dur.data.labels = AP.map(pl);
  const perP = (arr,p)=>{const [ta,sem]=p.split('|'); const a=arr.filter(r=>r.ta===ta&&r.sem===sem).map(durDays); return a.length?avg(a):null;};
  charts.dur.data.datasets[0].data = AP.map(p=>perP(c.hi,p));
  charts.dur.data.datasets[1].data = AP.map(p=>perP(c.lo,p));
  charts.dur.options.plugins.targetLine.value = tgt; charts.dur.update();
  const bins = d=> d<=3?0:d<=7?1:d<=14?2:d<=30?3:d<=60?4:5;
  const hh=[0,0,0,0,0,0], hl=[0,0,0,0,0,0]; hiD.forEach(d=>hh[bins(d)]++); loD.forEach(d=>hl[bins(d)]++);
  charts.hist.data.datasets[0].data = hh; charts.hist.data.datasets[1].data = hl; charts.hist.update();
  const inT = c.sel.length ? pct(c.sel.filter(r=>durDays(r)<=tgt).length, c.sel.length) : null;
  $('inT').textContent = inT==null ? '–' : nf(inT,0)+'% selesai ≤ '+tgt+' hari';
  if(dh!=null && dl!=null){
    const d = dl-dh;
    $('c1chip').textContent = d>=0 ? 'Prioritas tinggi lebih cepat '+nf(d,1)+' hari' : 'Prioritas tinggi lebih lambat '+nf(-d,1)+' hari';
    const both = dh>tgt && dl>tgt;
    $('c1i').innerHTML = `<div>Prioritas tinggi rata-rata <b>${nf(dh,1)} hari</b> (${c.hi.length} laporan) dan rendah <b>${nf(dl,1)} hari</b> (${c.lo.length} laporan). Prioritas tinggi ${d>=0?'memang lebih cepat sekitar':'justru lebih lambat sekitar'} <b>${nf(Math.abs(d),1)} hari</b>, namun ${both?'keduanya <b>masih jauh di atas</b> target '+tgt+' hari':(dh<=tgt&&dl<=tgt?'keduanya sudah <b>memenuhi</b> target '+tgt+' hari':'baru salah satu kelompok yang memenuhi target '+tgt+' hari')}. Hanya <b>${nf(inT,0)}%</b> laporan selesai dalam ${tgt} hari.</div>`;
  } else { $('c1chip').textContent = '–'; $('c1i').innerHTML = '<div>Data durasi belum cukup untuk membandingkan kedua prioritas pada filter ini.</div>'; }

  // --- B1 ---
  let gl, gs;
  if(S.grp==='sem'){ gl = AP; gs = (arr,p)=>{const [ta,sem]=p.split('|'); return arr.filter(r=>r.ta===ta&&r.sem===sem)}; gl = AP.map(p=>({k:p,l:pl(p)})); }
  else { const tas=[...new Set(AP.map(p=>p.split('|')[0]))]; gl = tas.map(t=>({k:t,l:'TA '+t+(t===lastP.split('|')[0]?'*':'')})); }
  const sel2 = k => S.grp==='sem' ? (r=>r.ta+'|'+r.sem===k) : (r=>r.ta===k);
  const okS = gl.map(g=>sum(P.filter(sel2(g.k)),r=>r.ok)), esS = gl.map(g=>sum(P.filter(sel2(g.k)),r=>r.est));
  charts.biaya.data.labels = gl.map(g=>g.l);
  charts.biaya.data.datasets[0].data = okS; charts.biaya.data.datasets[1].data = esS;
  charts.biaya.options.plugins.endLabels.labels = okS.map(v=>v?nf(v/1e6,1)+' jt':'');
  charts.biaya.update();
  const sc = {Disetujui:0,Revisi:0,Diajukan:0}, ss={Disetujui:0,Revisi:0,Diajukan:0};
  P.forEach(r=>{const k=r.st[0].toUpperCase()+r.st.slice(1); sc[k]++; ss[k]+=r.est;});
  charts.dana.data.datasets[0].data = [sc.Disetujui,sc.Revisi,sc.Diajukan];
  charts.dana.data.datasets[0].sums = [ss.Disetujui,ss.Revisi,ss.Diajukan];
  charts.dana.options.plugins.centerText = {big:nf(P.length),small:'pengajuan'}; charts.dana.update();
  const bk = {}; P.forEach(r=>bk[r.kat]=(bk[r.kat]||0)+r.ok);
  let bks = Object.entries(bk).filter(e=>e[1]>0).sort((a,b)=>b[1]-a[1]);
  if(bks.length>5){const rest=bks.slice(5).reduce((x,y)=>x+y[1],0); bks=bks.slice(0,5).concat([['Lainnya',rest]]);}
  charts.bk.data.labels = bks.map(e=>e[0]); charts.bk.data.datasets[0].data = bks.map(e=>e[1]);
  charts.bk.options.plugins.endLabels.labels = bks.map(e=>nf(e[1]/1e6,1)+' jt');
  setH('bkBox', Math.max(70, bks.length*28+10)); charts.bk.resize(); charts.bk.update();
  $('b1chip').textContent = 'Total '+rp(c.ok);
  const nonzero = okS.filter(v=>v>0);
  const mxI = okS.indexOf(Math.max(...okS));
  $('b1i').innerHTML = `<div>Total biaya yang <b>disetujui ${rp(c.ok)}</b>${c.est?` (${nf(pct(c.ok,c.est),0)}% dari estimasi ${rp(c.est)})`:''}. Dari ${P.length} pengajuan, <b>${sc.Disetujui}</b> disetujui, ${sc.Revisi} masih revisi, dan ${sc.Diajukan} baru diajukan; ketiganya hanya yang disetujui yang dihitung sebagai anggaran.${nonzero.length>1?` Periode dengan persetujuan terbesar: <b>${gl[mxI].l.replace('*','')}</b> (${rps(okS[mxI])}).`:''}${S.grp==='sem'&&S.ta==='all'&&S.sem==='all'?` Rata-rata <b>${rps(avg(okS.slice(0,-1)))}</b> per semester penuh.`:''}</div>`;

  // --- D2 ---
  const okc = c.conf.length-c.bad;
  charts.d2.data.datasets[0].data = [okc,c.bad];
  charts.d2.options.plugins.centerText = {big: c.conf.length?nf(pct(c.bad,c.conf.length),1)+'%':'–', small:c.bad+' dari '+c.conf.length+' terkonfirmasi'};
  charts.d2.update();
  const dk = {}; c.conf.forEach(r=>{(dk[r.kat] ||= {n:0,b:0}); dk[r.kat].n++; dk[r.kat].b+=r.flag;});
  let dks = Object.entries(dk).filter(e=>e[1].n>=5).map(e=>[e[0],pct(e[1].b,e[1].n),e[1]]).sort((a,b)=>b[1]-a[1]).slice(0,8);
  charts.d2k.data.labels = dks.map(e=>e[0]); charts.d2k.data.datasets[0].data = dks.map(e=>e[1]);
  charts.d2k.data.datasets[0].ns = dks.map(e=>e[2].b+' dari '+e[2].n+' terkonfirmasi');
  charts.d2k.options.plugins.endLabels.labels = dks.map(e=>nf(e[1],1)+'%'); charts.d2k.update();
  const dtp = AP.map(p=>{const [ta,sem]=p.split('|'); const a=c.conf.filter(r=>r.ta===ta&&r.sem===sem); return {v:a.length?pct(sum(a,r=>r.flag),a.length):null,b:sum(a,r=>r.flag),n:a.length};});
  charts.d2t.data.labels = AP.map(pl); charts.d2t.data.datasets[0].data = dtp.map(x=>x.v);
  charts.d2t.data.datasets[0].ns = dtp.map(x=>x.b+' dari '+x.n+' terkonfirmasi');
  charts.d2t.options.plugins.endLabels.labels = dtp.map(x=>x.v==null?'':nf(x.v,1)+'%'); charts.d2t.update();
  const tl = {}; T.forEach(r=>{const k = r.st==='selesai' ? 'selesai|'+(r.hk==='sesuai'?'sesuai':r.hk==='masih_bermasalah'?'bermasalah':'belum') : r.st; tl[k]=(tl[k]||0)+1});
  seg('segTL','segTLL',[
    {l:'Selesai · sesuai',c:C.green,n:tl['selesai|sesuai']||0},{l:'Selesai · masih bermasalah',c:C.red,n:tl['selesai|bermasalah']||0},{l:'Selesai · belum dikonfirmasi',c:'#6ee7b7',n:tl['selesai|belum']||0},
    {l:'Berjalan',c:C.blue,n:tl.berjalan||0},{l:'Ditugaskan',c:C.navy,n:tl.ditugaskan||0},{l:'Terkendala',c:C.amber,n:tl.terkendala||0},{l:'Dibatalkan',c:C.gray,n:tl.dibatalkan||0}]);
  $('d2chip').textContent = c.conf.length ? nf(pct(c.bad,c.conf.length),1)+'% masih bermasalah' : 'Belum ada konfirmasi';
  $('d2chip').className = 'chip '+(c.conf.length&&pct(c.bad,c.conf.length)>10?'red':'amb');
  if(c.conf.length){
    const worst = dks[0];
    $('d2i').innerHTML = `<div><b>${c.bad} dari ${c.conf.length}</b> tindak lanjut yang terkonfirmasi (<b>${nf(pct(c.bad,c.conf.length),1)}%</b>) dinyatakan pelapor masih bermasalah, artinya sekitar ${nf(100-pct(c.bad,c.conf.length),0)}% perbaikan sudah sesuai.${worst&&worst[1]>0?` Kategori dengan proporsi tertinggi: <b>${worst[0]}</b> (${nf(worst[1],1)}%).`:''}</div>`;
  } else $('d2i').innerHTML = '<div>Belum ada tindak lanjut terkonfirmasi pada filter ini.</div>';
}

// ---------- init controls ----------
$('fTa').innerHTML = '<option value="all">Semua Tahun Ajaran</option>'+TAS.map(t=>`<option value="${t}">${t}${t===lastP.split('|')[0]?' (berjalan)':''}</option>`).join('');
$('fKat').innerHTML = '<option value="all">Semua Kategori</option>'+KATS.map(k=>`<option>${k}</option>`).join('');
$('fTa').onchange = e=>{S.ta=e.target.value;render()};
$('fSem').onchange = e=>{S.sem=e.target.value;render()};
$('fKat').onchange = e=>{S.kat=e.target.value;render()};
$('fReset').onclick = ()=>{S.ta=S.sem=S.kat='all';$('fTa').value=$('fSem').value=$('fKat').value='all';render()};
$('thr').oninput = e=>{S.thr=+e.target.value;render()};
$('tgt').oninput = e=>{S.tgt=+e.target.value;render()};
document.querySelectorAll('.seg button').forEach(b=>b.onclick=()=>{S.grp=b.dataset.g;document.querySelectorAll('.seg button').forEach(x=>x.classList.toggle('on',x===b));render()});

// =====================================================================
// TAMBAHAN: interaktivitas (KPI tren, peta panas, navigasi) &
//           modul Statistika Deskriptif interaktif
// =====================================================================
const RM = !!(window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches);
const esc = s => String(s).replace(/[&<>"']/g, ch=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[ch]));
const cap = s => s ? s.charAt(0).toUpperCase()+s.slice(1) : s;
const plc = p => pl(p).replace('*',' (berjalan)');
const syncSel = () => { $('fTa').value=S.ta; $('fSem').value=S.sem; $('fKat').value=S.kat; };

// ---------- tooltip bersama (dipakai elemen ber-atribut data-tip) ----------
const tip = document.createElement('div'); tip.className='ptip'; tip.setAttribute('role','tooltip'); document.body.appendChild(tip);
let tipEl = null, tipSrc = '';
const placeTip = (x,y) => { const w=tip.offsetWidth, h=tip.offsetHeight; let px=x+14, py=y+14;
  if(px+w>innerWidth-8) px=Math.max(8,x-w-14); if(py+h>innerHeight-8) py=Math.max(8,y-h-14);
  tip.style.transform=`translate(${px}px,${py}px)`; };
const showTip = (el,x,y) => { tipEl=el; tipSrc=el.dataset.tip; tip.innerHTML=tipSrc; tip.classList.add('on'); placeTip(x,y); };
const hideTip = () => { tipEl=null; tip.classList.remove('on'); };
document.addEventListener('pointermove', e=>{
  const el = e.target.closest ? e.target.closest('[data-tip]') : null;
  if(!el){ if(tipEl) hideTip(); return; }
  if(el!==tipEl || tipSrc!==el.dataset.tip) showTip(el,e.clientX,e.clientY); else placeTip(e.clientX,e.clientY);
},{passive:true});
document.addEventListener('focusin', e=>{ const el=e.target.closest && e.target.closest('[data-tip]'); if(el){ const r=el.getBoundingClientRect(); showTip(el,r.left+8,r.bottom); } });
document.addEventListener('focusout', hideTip);
addEventListener('scroll', ()=>{ if(tipEl) hideTip(); }, {passive:true});

// ---------- animasi angka ----------
function tween(el, to, fmt){
  if(to==null || !isFinite(to)){ cancelAnimationFrame(el._raf); el.innerHTML = fmt(null); el._v = null; return; }
  const from = el._v==null ? 0 : el._v; el._v = to;
  cancelAnimationFrame(el._raf);
  if(RM || from===to){ el.innerHTML = fmt(to); return; }
  const t0 = performance.now(), dur = 700;
  const step = now => { const k=Math.min(1,(now-t0)/dur), e=1-Math.pow(1-k,3); el.innerHTML = fmt(from+(to-from)*e); if(k<1) el._raf=requestAnimationFrame(step); };
  el._raf = requestAnimationFrame(step);
}

// =====================================================================
// 1) KPI: angka berjalan + sparkline per semester + perubahan vs semester lalu
// =====================================================================
document.querySelectorAll('.kpi').forEach((k,i)=>{
  k.insertAdjacentHTML('beforeend', `<span class="dl" id="dl${i+1}" hidden></span>`);
  k.querySelector('.s').insertAdjacentHTML('beforebegin', `<svg class="spark" id="sp${i+1}" aria-hidden="true"></svg>`);
});
const KPI = [
  {k:'k1', f:v=>nf(Math.round(v))+'<small>unit</small>', fd:v=>v==null?'–':nf(Math.round(v))+' unit', bad:true},
  {k:'k2', f:v=>nf(v,1)+'<small>hari</small>', fd:v=>v==null?'–':nf(v,1)+' hari', bad:true},
  {k:'k3', f:v=>rps(v), fd:v=>v==null?'–':rps(v), bad:null},
  {k:'k4', f:v=>nf(v,1)+'%', fd:v=>v==null?'–':nf(v,1)+'%', bad:true}];
function kpiSeries(){
  const kOk = r => S.kat==='all' || r.kat===S.kat;
  return activeP().map(p=>{
    const [ta,sem] = p.split('|'); const inP = r => r.ta===ta && r.sem===sem && kOk(r);
    const L = D.L.filter(inP), P = D.P.filter(inP), T = D.T.filter(inP);
    const cnt = {}; L.forEach(r=>cnt[r.inv]=(cnt[r.inv]||0)+1);
    const sel = L.filter(r=>r.st==='selesai'&&r.jam!=null).map(durDays);
    const conf = T.filter(r=>r.hk!=='Belum dikonfirmasi');
    return {p, k1:Object.values(cnt).filter(n=>n>1).length, k2:avg(sel), k3:sum(P,r=>r.ok), k4:conf.length?pct(sum(conf,r=>r.flag),conf.length):null};
  });
}
function spark(el, ser, key, fd){
  const pts = ser.map((s,i)=>({i,v:s[key],p:s.p})).filter(o=>o.v!=null);
  if(ser.length<2 || pts.length<2){ el.innerHTML=''; el.style.display='none'; return; }
  el.style.display='';
  const w = el.clientWidth || 220, h = 34, vs = pts.map(o=>o.v), mn = Math.min(...vs), mx = Math.max(...vs), rg = (mx-mn)||1;
  const X = i => 6 + i*(w-12)/(ser.length-1), Y = v => h-5-(v-mn)/rg*(h-12);
  const d = pts.map((o,j)=>(j?'L':'M')+X(o.i).toFixed(1)+' '+Y(o.v).toFixed(1)).join(' ');
  const area = d+` L${X(pts[pts.length-1].i).toFixed(1)} ${h} L${X(pts[0].i).toFixed(1)} ${h} Z`;
  el.setAttribute('viewBox',`0 0 ${w} ${h}`);
  el.innerHTML = `<defs><linearGradient id="g${el.id}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#2b4885" stop-opacity=".18"/><stop offset="1" stop-color="#2b4885" stop-opacity="0"/></linearGradient></defs>`+
    `<path d="${area}" fill="url(#g${el.id})"/><path d="${d}" fill="none" stroke="#2b4885" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>`+
    pts.map(o=>{ const last=o.p===lastP; return `<circle cx="${X(o.i)}" cy="${Y(o.v)}" r="3" fill="${last?'#fff':(o.i===ser.length-1?'#f5c518':'#2b4885')}" stroke="#2b4885" stroke-width="${last?1.6:0}"/>`+
      `<circle cx="${X(o.i)}" cy="${Y(o.v)}" r="10" fill="transparent" data-tip="${esc(`<span class="tt">${plc(o.p)}</span>${fd(o.v)}`)}"/>`; }).join('');
}
function delta(el, ser, key, bad, fd){
  const full = ser.filter(s=>s.p!==lastP && s[key]!=null);
  if(full.length<2){ el.hidden=true; return; }
  const a = full[full.length-2], b = full[full.length-1], d = b[key]-a[key];
  const rel = a[key] ? d/Math.abs(a[key])*100 : null, mag = rel==null ? Math.abs(d) : Math.abs(rel);
  el.hidden = false;
  el.className = 'dl ' + (mag<1 ? 'eq' : bad===null ? 'neu' : ((d>0)===bad ? 'bad' : 'good'));
  el.textContent = (d>0?'▲ ':d<0?'▼ ':'') + (rel==null ? fd(Math.abs(d)) : nf(Math.abs(rel),0)+'%');
  el.dataset.tip = `<span class="tt">Semester penuh terakhir</span>${plc(a.p)}: <b>${fd(a[key])}</b><br>${plc(b.p)}: <b>${fd(b[key])}</b>`;
}
function renderKpi(c){
  const now = {k1:c.rep.length, k2:avg(c.sel.map(durDays)), k3:c.ok, k4:c.conf.length?pct(c.bad,c.conf.length):null};
  const ser = kpiSeries();
  KPI.forEach((o,i)=>{ tween($(o.k), now[o.k], v=>v==null?'–':o.f(v)); spark($('sp'+(i+1)), ser, o.k, o.fd); delta($('dl'+(i+1)), ser, o.k, o.bad, o.fd); });
}

// =====================================================================
// 2) Peta panas kategori × semester (klik = filter)
// =====================================================================
function renderHeat(){
  const R = D.L.filter(real), cnt = {}, rt = {}, ct = {};
  R.forEach(r=>{ const p=r.ta+'|'+r.sem, k=r.kat+'§'+p; cnt[k]=(cnt[k]||0)+1; rt[r.kat]=(rt[r.kat]||0)+1; ct[p]=(ct[p]||0)+1; });
  const kats = Object.keys(rt).sort((a,b)=>rt[b]-rt[a]);
  const mx = Math.max(1,...Object.values(cnt)), rmx = Math.max(1,...Object.values(rt));
  const anyF = S.kat!=='all' || S.ta!=='all' || S.sem!=='all';
  const inF = (k,p) => { const [ta,sem]=p.split('|'); return (S.kat==='all'||S.kat===k)&&(S.ta==='all'||S.ta===ta)&&(S.sem==='all'||S.sem===sem); };
  const exact = (k,p) => { const [ta,sem]=p.split('|'); return S.kat===k&&S.ta===ta&&S.sem===sem; };
  let h = '<table><thead><tr><th class="rk">Kategori</th>' + periodsAll.map(p=>{ const [ta,sem]=p.split('|'), on=S.ta===ta&&S.sem===sem;
    return `<th><button type="button" class="hx${on?' on':''}" data-p="${p}" data-tip="${esc(`<span class="tt">${plc(p)}</span><b>${nf(ct[p]||0)}</b> laporan · klik untuk memfilter semester ini`)}">${pl(p)}</button></th>`; }).join('') + '<th class="rk">Total</th></tr></thead><tbody>';
  kats.forEach(k=>{
    h += `<tr><th class="rk"><button type="button" class="hk${S.kat===k?' on':''}" data-k="${esc(k)}" data-tip="${esc(`<span class="tt">${esc(k)}</span><b>${nf(rt[k])}</b> laporan (${nf(pct(rt[k],R.length),1)}% dari semua) · klik untuk memfilter kategori ini`)}">${esc(k)}</button></th>`;
    periodsAll.forEach(p=>{
      const v = cnt[k+'§'+p]||0, a = v ? .1+.83*Math.pow(v/mx,.75) : 0;
      const bg = v ? `rgba(43,72,133,${a.toFixed(3)})` : '#f8fafc', fg = v ? (a>.45?'#fff':'#1e2f57') : '#cbd5e1';
      h += `<td><button type="button" class="hc${anyF&&!inF(k,p)?' dim':''}${exact(k,p)?' sel':''}" data-k="${esc(k)}" data-p="${p}" style="background:${bg};color:${fg}" aria-label="${esc(k)}, ${plc(p)}: ${v} laporan" data-tip="${esc(`<span class="tt">${esc(k)} · ${plc(p)}</span><b>${v}</b> laporan · ${ct[p]?nf(pct(v,ct[p]),1):0}% dari laporan semester ini`)}">${v||'·'}</button></td>`;
    });
    h += `<td class="tot"><i style="width:${Math.round(rt[k]/rmx*70)+2}px"></i>${nf(rt[k])}</td></tr>`;
  });
  h += '</tbody><tfoot><tr><td></td>' + periodsAll.map(p=>`<td>${nf(ct[p]||0)}</td>`).join('') + `<td class="tot">${nf(R.length)}</td></tr></tfoot></table>`;
  $('hm').innerHTML = h;
}
$('hm').addEventListener('click', e=>{
  const b = e.target.closest('button'); if(!b) return;
  if(b.classList.contains('hc')){ const [ta,sem]=b.dataset.p.split('|'), k=b.dataset.k;
    if(S.kat===k&&S.ta===ta&&S.sem===sem){ S.kat=S.ta=S.sem='all'; } else { S.kat=k; S.ta=ta; S.sem=sem; } }
  else if(b.classList.contains('hk')){ S.kat = S.kat===b.dataset.k ? 'all' : b.dataset.k; }
  else if(b.classList.contains('hx')){ const [ta,sem]=b.dataset.p.split('|'); if(S.ta===ta&&S.sem===sem){ S.ta=S.sem='all'; } else { S.ta=ta; S.sem=sem; } }
  hideTip(); syncSel(); render();
});

// =====================================================================
// 3) STATISTIKA DESKRIPTIF
// =====================================================================
const tcrit = df => { const T=[[1,12.71],[2,4.30],[3,3.18],[4,2.78],[5,2.57],[6,2.45],[7,2.36],[8,2.31],[9,2.26],[10,2.23],[12,2.18],[15,2.13],[20,2.09],[25,2.06],[30,2.04],[40,2.02],[60,2.00],[120,1.98]];
  for(const [k,v] of T) if(df<=k) return v; return 1.96; };
function describe(arr){
  const x = arr.filter(v=>v!=null&&isFinite(v)).sort((a,b)=>a-b), n = x.length; if(!n) return null;
  const q = p => { const h=(n-1)*p, lo=Math.floor(h), hi=Math.min(lo+1,n-1); return x[lo]+(h-lo)*(x[hi]-x[lo]); };
  const s = x.reduce((a,b)=>a+b,0), m = s/n;
  let m2=0; for(const v of x) m2+=(v-m)*(v-m);
  const vr = n>1 ? m2/(n-1) : 0, sd = Math.sqrt(vr);
  let z3=0, z4=0; if(sd>0) for(const v of x){ const z=(v-m)/sd; z3+=z*z*z; z4+=z*z*z*z; }
  const sk = n>2&&sd>0 ? n/((n-1)*(n-2))*z3 : null;
  const ku = n>3&&sd>0 ? n*(n+1)/((n-1)*(n-2)*(n-3))*z4 - 3*(n-1)*(n-1)/((n-2)*(n-3)) : null;
  const q1=q(.25), md=q(.5), q3=q(.75), iqr=q3-q1, lf=q1-1.5*iqr, hf=q3+1.5*iqr;
  const inn = x.filter(v=>v>=lf&&v<=hf), out = x.filter(v=>v<lf||v>hf);
  const fq = new Map(); x.forEach(v=>fq.set(v,(fq.get(v)||0)+1)); const fm = Math.max(...fq.values());
  const modes = fm>1 ? [...fq.entries()].filter(e=>e[1]===fm).map(e=>e[0]) : [];
  const se = n>1 ? sd/Math.sqrt(n) : null, tc = n>1 ? tcrit(n-1) : null;
  return {x,n,sum:s,mean:m,median:md,q1,q3,iqr,lf,hf,min:x[0],max:x[n-1],range:x[n-1]-x[0],vr,sd,cv:m?sd/Math.abs(m)*100:null,sk,ku,out,
    wlo:inn.length?inn[0]:x[0], whi:inn.length?inn[inn.length-1]:x[n-1], modes, fm, ci:se!=null?[m-tc*se,m+tc*se]:null, q};
}
const mShort = v => v>=1e6 ? nf(v/1e6, v>=1e7?0:1)+' jt' : v>=1e3 ? nf(v/1e3,0)+' rb' : nf(v,0);
const monthRows = c => { const cnt={}; c.L.forEach(r=>{const k=Math.floor(r.d/100); cnt[k]=(cnt[k]||0)+1}); const out=[];
  for(let y=2024;y<=2026;y++) for(let m=1;m<=12;m++){ const ym=y*100+m; if(ym<202407||ym>202610) continue;
    const ta=m<=6?`${y-1}/${y}`:`${y}/${y+1}`, sem=m<=6?'Genap':'Ganjil';
    if((S.ta==='all'||ta===S.ta)&&(S.sem==='all'||sem===S.sem)) out.push({v:cnt[ym]||0, r:{ta,sem,ym}}); }
  return out; };
const ICO = {
  dur:'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="13" r="8"/><path d="M12 9v4l2.5 2M9 2h6"/></svg>',
  est:'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="6" width="18" height="13" rx="3"/><path d="M3 10h18M16 15h2"/></svg>',
  ok:'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M8 12.5l2.6 2.6L16 9.5"/></svg>',
  freq:'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 0 1 15.5-6.2L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-15.5 6.2L3 16"/><path d="M3 21v-5h5"/></svg>',
  bulan:'<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>'};
const VARS = {
  dur:{l:'Durasi penyelesaian', u:'hari', ut:'Hari', src:'fakta_laporan', noun:'laporan selesai', short:'laporan',
    sub:'Lama setiap laporan berstatus <b>selesai</b> sampai tuntas (durasi_penyelesaian_jam ÷ 24).',
    f:v=>nf(v,1)+' hari', ax:v=>nf(v,Number.isInteger(+v.toFixed(6))?0:1), def:'prio', groups:['none','prio','kat','per','ta'],
    rows:c=>c.sel.map(r=>({v:durDays(r),r})),
    pTxt:(p,v)=>`<b>${p}%</b> laporan selesai dalam waktu <b>≤ ${v}</b>; ${100-p}% sisanya butuh waktu lebih lama.`},
  est:{l:'Estimasi biaya', u:'Rp', ut:'Rupiah', src:'fakta_pengajuan_dana', noun:'pengajuan dana', short:'pengajuan', money:true,
    sub:'Nilai <b>estimasi_biaya</b> pada setiap pengajuan dana (semua status).',
    f:v=>rps(v), ax:mShort, def:'st', groups:['none','st','kat','per','ta'],
    rows:c=>c.P.map(r=>({v:r.est,r})),
    pTxt:(p,v)=>`<b>${p}%</b> pengajuan dana mengestimasi biaya <b>≤ ${v}</b>; ${100-p}% sisanya lebih mahal.`},
  ok:{l:'Biaya disetujui', u:'Rp', ut:'Rupiah', src:'fakta_pengajuan_dana', noun:'pengajuan disetujui', short:'pengajuan', money:true,
    sub:'Nilai <b>biaya_disetujui</b> pada pengajuan dana berstatus <b>disetujui</b>.',
    f:v=>rps(v), ax:mShort, def:'kat', groups:['none','kat','per','ta'],
    rows:c=>c.P.filter(r=>r.st==='disetujui').map(r=>({v:r.ok,r})),
    pTxt:(p,v)=>`<b>${p}%</b> pengajuan yang disetujui bernilai <b>≤ ${v}</b>; ${100-p}% sisanya di atas nilai itu.`},
  freq:{l:'Laporan per unit', u:'kali', ut:'Kali dilaporkan', src:'fakta_laporan', noun:'unit inventaris', short:'unit', disc:true,
    sub:'Berapa kali setiap <b>unit inventaris</b> dilaporkan rusak pada filter ini.',
    f:v=>nf(v,Number.isInteger(+v.toFixed(6))?0:2)+'×', ax:v=>nf(v,0)+'×', def:'kat', groups:['none','kat'],
    rows:c=>c.units.map(u=>({v:u.n,r:u})),
    pTxt:(p,v)=>`<b>${p}%</b> unit dilaporkan <b>≤ ${v}</b>; ${100-p}% sisanya lebih sering bermasalah.`},
  bulan:{l:'Laporan per bulan', u:'laporan', ut:'Laporan per bulan', src:'fakta_laporan', noun:'bulan', short:'bulan', disc:true,
    sub:'Banyaknya laporan kerusakan yang masuk di setiap bulan.',
    f:v=>nf(v,Number.isInteger(+v.toFixed(6))?0:1)+' laporan', ax:v=>nf(v,0), def:'ta', groups:['none','ta','semT'],
    rows:monthRows,
    pTxt:(p,v)=>`Pada <b>${p}%</b> bulan, laporan yang masuk <b>≤ ${v}</b>; ${100-p}% bulan sisanya lebih sibuk.`}};
const GRP = {
  none:{l:'Tanpa pengelompokan', k:()=>'all', lab:()=>'Semua data'},
  prio:{l:'Prioritas', k:r=>r.pr, lab:k=>'Prioritas '+k, ord:['tinggi','rendah']},
  kat:{l:'Kategori barang', k:r=>r.kat, lab:k=>k},
  per:{l:'Semester', k:r=>r.ta+'|'+r.sem, lab:plc, ord:periodsAll},
  ta:{l:'Tahun ajaran', k:r=>r.ta, lab:k=>'TA '+k, ord:TAS},
  st:{l:'Status pengajuan', k:r=>r.st, lab:cap, ord:['disetujui','revisi','diajukan']},
  semT:{l:'Jenis semester', k:r=>r.sem, lab:k=>'Semester '+k, ord:['Ganjil','Genap']}};
const DS = {v:'dur', g:'prio', bins:null, norm:true, log:true, pts:true, p:50, focus:null, view:'chart', sort:{k:null,d:-1}, hl:null, _log:false, cur:null, hm:null, pm:null};

// --- histogram: plugin garis rata-rata/median, pita IQR/SD, kurva normal ---
const P_ds = {id:'dsMarks', afterDatasetsDraw(ch){
  const o = DS.hm; if(!o || !o.on) return;
  const {ctx, chartArea:a, scales:{x,y}} = ch, nb = ch.data.labels.length; if(!nb) return;
  const bw = nb>1 ? x.getPixelForValue(1)-x.getPixelForValue(0) : (a.right-a.left)*.9;
  const l0 = x.getPixelForValue(0)-bw/2, P = v => l0 + o.pos(v)*bw;
  ctx.save(); ctx.beginPath(); ctx.rect(a.left, a.top-40, a.right-a.left, a.bottom-a.top+40); ctx.clip();
  const band = (v1,v2,col) => { const p1=Math.max(a.left,P(v1)), p2=Math.min(a.right,P(v2)); if(p2>p1){ ctx.fillStyle=col; ctx.fillRect(p1,a.top,p2-p1,a.bottom-a.top); } };
  if(o.hl==='iqr') band(o.q1,o.q3,'rgba(245,197,24,.18)');
  if(o.hl==='sd') band(o.mean-o.sd,o.mean+o.sd,'rgba(220,38,38,.08)');
  if(o.norm && o.sd>0 && o.w){
    ctx.beginPath(); ctx.strokeStyle=C.red; ctx.lineWidth=2; ctx.globalAlpha=.85; let pen=false;
    for(let px=a.left; px<=a.right; px+=2){
      const v = o.inv((px-l0)/bw), yv = o.n*o.w*Math.exp(-.5*Math.pow((v-o.mean)/o.sd,2))/(o.sd*Math.sqrt(2*Math.PI));
      const py = y.getPixelForValue(yv); if(py<a.top){ pen=false; continue; }
      if(pen) ctx.lineTo(px,py); else { ctx.moveTo(px,py); pen=true; } }
    ctx.stroke(); ctx.globalAlpha=1; }
  const ms = [{k:'mean',v:o.mean,c:'#d9a900',bg:'#f5c518',fg:'#16264d',t:'Rata-rata '+o.fmt(o.mean),dash:[]},
              {k:'median',v:o.median,c:C.navy,bg:C.navy,fg:'#fff',t:'Median '+o.fmt(o.median),dash:[6,4]}];
  ctx.font = "700 11px Poppins"; let prev = null;
  ms.map(m=>({...m,px:P(m.v)})).sort((p,q)=>p.px-q.px).forEach(m=>{
    if(m.px<a.left-1 || m.px>a.right+1) return;
    const strong = o.hl===m.k, faded = o.hl && o.hl!==m.k && (o.hl==='mean'||o.hl==='median');
    ctx.globalAlpha = faded ? .3 : 1; ctx.strokeStyle=m.c; ctx.lineWidth = strong?3.5:2; ctx.setLineDash(m.dash);
    ctx.beginPath(); ctx.moveTo(m.px,a.top); ctx.lineTo(m.px,a.bottom); ctx.stroke(); ctx.setLineDash([]);
    const w = ctx.measureText(m.t).width+14; let bx = Math.min(Math.max(m.px-w/2,a.left), a.right-w), by = a.top-24;
    if(prev && bx < prev.x+prev.w+4){ by = a.top+4; }
    ctx.fillStyle=m.bg; ctx.beginPath(); ctx.roundRect(bx,by,w,19,6); ctx.fill();
    ctx.fillStyle=m.fg; ctx.textBaseline='middle'; ctx.fillText(m.t,bx+7,by+10); prev={x:bx,w};
  });
  ctx.restore();
}};
// --- ECDF: penanda persentil ---
const P_pm = {id:'pMark', afterDatasetsDraw(ch){
  const o = DS.pm; if(!o || o.v==null) return;
  const {ctx, chartArea:a, scales:{x,y}} = ch, px = x.getPixelForValue(o.v), py = y.getPixelForValue(o.p);
  if(!isFinite(px)) return;
  ctx.save(); ctx.strokeStyle='#d9a900'; ctx.lineWidth=1.6; ctx.setLineDash([5,4]);
  ctx.beginPath(); ctx.moveTo(a.left,py); ctx.lineTo(px,py); ctx.lineTo(px,a.bottom); ctx.stroke(); ctx.setLineDash([]);
  ctx.fillStyle='#f5c518'; ctx.strokeStyle=C.navy; ctx.lineWidth=2.5; ctx.beginPath(); ctx.arc(px,py,6,0,Math.PI*2); ctx.fill(); ctx.stroke();
  ctx.font="700 11px Poppins"; const t='P'+o.p+' = '+o.t, w=ctx.measureText(t).width+14;
  let bx = px+10, by = py-26; if(bx+w>a.right) bx = px-w-10; if(by<a.top-4) by = py+10;
  ctx.fillStyle=C.navy; ctx.beginPath(); ctx.roundRect(bx,by,w,19,6); ctx.fill(); ctx.fillStyle='#fff'; ctx.textBaseline='middle'; ctx.fillText(t,bx+7,by+10);
  ctx.restore();
}};

charts.dsh = mk('cDsH',{type:'bar',data:{labels:[],datasets:[{data:[],backgroundColor:[],hoverBackgroundColor:[],borderRadius:5,borderSkipped:false,barPercentage:.94,categoryPercentage:1}]},
  options:{layout:{padding:{top:28,right:6}},scales:{x:axX({ticks:{color:C.muted,maxRotation:0,autoSkip:true,autoSkipPadding:10},title:{display:true,text:'',color:C.muted,font:{size:11,weight:'600'}}}),y:axY({ticks:{color:C.muted,precision:0},title:{display:true,text:'Frekuensi',color:C.muted,font:{size:11,weight:'600'}}})},
    plugins:{tooltip:{callbacks:{title:i=>i[0].dataset.bins[i[0].dataIndex].full,
      label:c=>{const b=c.dataset.bins[c.dataIndex]; return ' '+nf(b.c)+' data ('+nf(pct(b.c,c.dataset.n),1)+'%)';},
      afterLabel:c=>' Kumulatif: '+nf(c.dataset.bins[c.dataIndex].cum,1)+'%'}}}},plugins:[P_ds]});
charts.dse = mk('cDsE',{type:'line',data:{datasets:[{data:[],stepped:'after',borderColor:C.navy,borderWidth:2.2,pointRadius:0,pointHoverRadius:5,pointHoverBackgroundColor:C.navy,pointHoverBorderColor:'#fff',fill:true,backgroundColor:'rgba(43,72,133,.07)'}]},
  options:{animation:{duration:300},layout:{padding:{top:8,right:10}},interaction:{mode:'nearest',axis:'x',intersect:false},
    scales:{x:{type:'linear',grid:{display:false},border:{color:'#e2e8f0'},ticks:{color:C.muted,maxTicksLimit:8,maxRotation:0,callback:v=>{ if(DS._log){ const r=v/Math.pow(10,Math.floor(Math.log10(v))); if(![1,2,5].includes(Math.round(r*100)/100)) return ''; } return VARS[DS.v].ax(v); }}},
      y:axY({min:0,max:100,ticks:{color:C.muted,stepSize:25,callback:v=>v+'%'}})},
    plugins:{tooltip:{callbacks:{title:i=>VARS[DS.v].f(i[0].parsed.x),label:c=>' '+nf(c.parsed.y,1)+'% data ≤ nilai ini'}}}},plugins:[P_pm]});

function niceStep(raw){ const e=Math.pow(10,Math.floor(Math.log10(raw))), f=raw/e; return (f<=1?1:f<=2?2:f<=2.5?2.5:f<=5?5:10)*e; }
function mkBins(d, V){
  const k0 = DS.bins || Math.min(30, Math.max(6, Math.ceil(2*Math.cbrt(d.n))));  // aturan Rice
  let bins, pos, inv, w;
  if(V.disc){
    const span = d.max-d.min+1; w = Math.max(1, Math.ceil(span/k0)); const k = Math.ceil(span/w);
    bins = [...Array(k)].map((_,i)=>({a:d.min+i*w, b:d.min+(i+1)*w-1, c:0}));
    d.x.forEach(v=>bins[Math.min(k-1,Math.floor((v-d.min)/w))].c++);
    bins.forEach(b=>{ b.lab = b.a===b.b ? V.ax(b.a) : V.ax(b.a)+'–'+V.ax(b.b); b.full = b.a===b.b ? V.f(b.a) : V.f(b.a)+' – '+V.f(b.b); b.mid=(b.a+b.b)/2; });
    pos = v => (v-d.min+.5)/w; inv = p => d.min + p*w - .5;
  } else if(DS._log){
    const t0 = Math.log10(Math.max(d.min,1)), t1 = Math.log10(Math.max(d.max,1)), k = t1>t0 ? k0 : 1, tw = (t1-t0)/k || 1;
    bins = [...Array(k)].map((_,i)=>({a:Math.pow(10,t0+i*tw), b:Math.pow(10,t0+(i+1)*tw), c:0}));
    d.x.forEach(v=>bins[Math.min(k-1,Math.max(0,Math.floor((Math.log10(Math.max(v,1))-t0)/tw)))].c++);
    bins.forEach(b=>{ b.lab = V.ax(b.a)+'–'+V.ax(b.b); b.full = V.f(b.a)+' – '+V.f(b.b); b.mid=Math.sqrt(b.a*b.b); });
    pos = v => (Math.log10(Math.max(v,1))-t0)/tw; inv = p => Math.pow(10,t0+p*tw); w = null;
  } else {
    w = d.max>d.min ? niceStep((d.max-d.min)/k0) : 1; const s = Math.floor(d.min/w)*w, k = Math.max(1, Math.ceil((d.max-s)/w - 1e-9));
    bins = [...Array(k)].map((_,i)=>({a:s+i*w, b:s+(i+1)*w, c:0}));
    d.x.forEach(v=>bins[Math.min(k-1,Math.floor((v-s)/w))].c++);
    bins.forEach(b=>{ b.lab = V.ax(b.a)+'–'+V.ax(b.b); b.full = V.f(b.a)+' – '+V.f(b.b); b.mid=(b.a+b.b)/2; });
    pos = v => (v-s)/w; inv = p => s + p*w;
  }
  let cum = 0; bins.forEach(b=>{ cum += b.c; b.cum = pct(cum,d.n); });
  return {bins, k0, pos, inv, w};
}

// --- tiles ---
const fmtVar = (v,V) => { if(V.money){ if(!v) return '0'; const e=Math.floor(Math.log10(v)); const sup='⁰¹²³⁴⁵⁶⁷⁸⁹'; return nf(v/Math.pow(10,e),2)+' × 10'+String(e).split('').map(ch=>sup[+ch]).join('')+' Rp²'; } return nf(v,2)+' '+V.u+'²'; };
const cvLevel = cv => cv==null ? '' : cv<15 ? '<span class="st g">Keragaman rendah</span>' : cv<=35 ? '<span class="st a">Keragaman sedang</span>' : '<span class="st r">Keragaman tinggi</span>';
const TILES = [
  {id:'n', l:'Banyak data', c:C.gray, tip:'Banyaknya pengamatan yang dihitung setelah filter diterapkan.'},
  {id:'mean', hl:'mean', l:'Rata-rata', c:'#d9a900', tip:'Jumlah semua nilai ÷ banyak data. Peka terhadap nilai ekstrem.<br><b>IK 95%</b>: rentang tempat rata-rata sebenarnya kemungkinan besar berada.'},
  {id:'median', hl:'median', l:'Median', c:C.navy, tip:'Nilai tengah setelah data diurutkan: separuh data di bawahnya, separuh di atasnya. Lebih tahan terhadap pencilan daripada rata-rata.'},
  {id:'mode', l:'Modus', c:C.blue, tip:'Nilai yang paling sering muncul. Untuk data kontinu dipakai <b>kelas modus</b>, yaitu kelas histogram dengan frekuensi tertinggi.'},
  {id:'sd', hl:'sd', l:'Simpangan baku', c:C.red, tip:'Rata-rata jarak data dari nilai rata-ratanya. Makin besar, makin menyebar. Arahkan kursor untuk melihat pita rata-rata ± 1 simpangan baku di histogram.'},
  {id:'cv', l:'Koef. variasi', c:C.amber, tip:'Simpangan baku ÷ rata-rata × 100%. Dipakai untuk membandingkan keragaman antarkelompok.<br>&lt;15% rendah · 15–35% sedang · &gt;35% tinggi.'},
  {id:'iqr', hl:'iqr', l:'Rentang antarkuartil', c:C.green, tip:'Q3 − Q1: lebar rentang 50% data di tengah. Dasar penentuan pencilan (di luar 1,5 × IQR dari Q1 atau Q3). Arahkan kursor untuk menyorotnya di histogram.'},
  {id:'range', l:'Jangkauan', c:'#7c3aed', tip:'Nilai maksimum − minimum. Sangat dipengaruhi nilai ekstrem.'}];
$('dsTiles').innerHTML = TILES.map(t=>`<div class="tile" tabindex="0"${t.hl?` data-hl="${t.hl}"`:''} data-tip="${esc(`<span class="tt">${t.l}</span>${t.tip}`)}"><div class="tl"><i style="background:${t.c}"></i>${t.l}<em aria-hidden="true">?</em></div><div class="tv" id="tv_${t.id}">–</div><div class="ts" id="ts_${t.id}"></div></div>`).join('');
document.querySelectorAll('.tile[data-hl]').forEach(t=>{
  const on = () => { DS.hl=t.dataset.hl; if(DS.hm) DS.hm.hl=DS.hl; charts.dsh.update('none'); };
  const off = () => { DS.hl=null; if(DS.hm) DS.hm.hl=null; charts.dsh.update('none'); };
  t.addEventListener('mouseenter',on); t.addEventListener('mouseleave',off); t.addEventListener('focus',on); t.addEventListener('blur',off);
});

// --- gauge bentuk distribusi ---
const SKZ = {lo:-3, hi:3, ticks:[-3,-1,0,1,3], z:[[-3,-1,'#fee2e2','Sangat menceng ke kiri','Ekor panjang ke arah nilai kecil.'],[-1,-.5,'#fef3c7','Agak menceng ke kiri','Sedikit lebih banyak nilai kecil yang ekstrem.'],[-.5,.5,'#d1fae5','Hampir simetris','Sebaran seimbang di kiri dan kanan pusat data.'],[.5,1,'#fef3c7','Agak menceng ke kanan','Ada beberapa nilai besar yang menarik rata-rata ke atas.'],[1,3,'#fee2e2','Sangat menceng ke kanan','Ekor panjang ke arah nilai besar: sebagian kecil data jauh lebih tinggi dari umumnya.']]};
const KUZ = {lo:-2, hi:8, ticks:[-2,0,2,4,8], z:[[-2,-.5,'#dbeafe','Platikurtik','Lebih datar dari normal, nilai ekstrem jarang.'],[-.5,.5,'#d1fae5','Mesokurtik','Keruncingan mirip distribusi normal.'],[.5,8,'#fef3c7','Leptokurtik','Lebih runcing dengan ekor tebal: nilai ekstrem lebih sering muncul.']]};
const gPos = (G,v) => (Math.min(G.hi,Math.max(G.lo,v))-G.lo)/(G.hi-G.lo)*100;
[['sk',SKZ],['ku',KUZ]].forEach(([id,G])=>{
  $(id+'Z').innerHTML = G.z.map(z=>`<div style="flex:${z[1]-z[0]};background:${z[2]}" data-tip="${esc(`<span class="tt">${z[3]}</span>${z[4]}`)}"></div>`).join('');
  $(id+'G').innerHTML = G.ticks.map(t=>`<span style="left:${gPos(G,t)}%">${t>0?'+':''}${nf(t)}</span>`).join('');
});
const zoneOf = (G,v) => G.z.find(z=>v>=z[0]&&v<z[1]) || (v<G.lo?G.z[0]:G.z[G.z.length-1]);

// --- kontrol ---
$('dsVars').innerHTML = Object.entries(VARS).map(([k,V])=>`<button type="button" data-v="${k}" aria-pressed="false"><span class="vi">${ICO[k]}</span><span><b>${V.l}</b><small id="vn_${k}"></small></span></button>`).join('');
const fillGrp = () => { const V=VARS[DS.v]; $('dsGrp').innerHTML = V.groups.map(g=>`<option value="${g}"${g===DS.g?' selected':''}>${GRP[g].l}</option>`).join(''); };
$('dsVars').addEventListener('click', e=>{ const b=e.target.closest('button'); if(!b||b.dataset.v===DS.v) return;
  DS.v=b.dataset.v; DS.g=VARS[DS.v].def; DS.bins=null; DS.focus=null; DS.sort={k:null,d:-1}; fillGrp(); renderDS(); });
$('dsGrp').onchange = e=>{ DS.g=e.target.value; DS.focus=null; DS.sort={k:null,d:-1}; renderDS(); };
$('dsNorm').onchange = e=>{ DS.norm=e.target.checked; renderDS(); };
$('dsLog').onchange = e=>{ DS.log=e.target.checked; DS.bins=null; renderDS(); };
$('dsPts').onchange = e=>{ DS.pts=e.target.checked; renderDS(); };
$('dsBins').oninput = e=>{ DS.bins=+e.target.value; renderDS(); };
$('dsFocus').onclick = ()=>{ DS.focus=null; renderDS(); };
document.querySelectorAll('#dsView button').forEach(b=>b.onclick=()=>{ DS.view=b.dataset.v; document.querySelectorAll('#dsView button').forEach(x=>x.classList.toggle('on',x===b));
  $('dsHChart').hidden = DS.view!=='chart'; $('dsFT').hidden = DS.view!=='table'; });
const PQ = [10,25,50,75,90,95];
$('dsPQ').innerHTML = PQ.map(p=>`<button type="button" data-p="${p}">P${p}</button>`).join('');
$('dsPQ').addEventListener('click', e=>{ const b=e.target.closest('button'); if(!b) return; DS.p=+b.dataset.p; $('dsP').value=DS.p; renderPct(); });
$('dsP').oninput = e=>{ DS.p=+e.target.value; renderPct(); };
const toggleFocus = k => { DS.focus = DS.focus===k ? null : k; renderDS(); };
$('dsBox').addEventListener('click', e=>{ const r=e.target.closest('.row'); if(r && r.dataset.k!=null && DS._ng>1) toggleFocus(r.dataset.k); });
$('dsBox').addEventListener('keydown', e=>{ if((e.key==='Enter'||e.key===' ') && e.target.classList.contains('row')){ e.preventDefault(); if(DS._ng>1) toggleFocus(e.target.dataset.k); } });
$('dsCmp').addEventListener('click', e=>{
  const th = e.target.closest('th[data-s]'); if(th){ const k=th.dataset.s; DS.sort = DS.sort.k===k ? {k, d:-DS.sort.d} : {k, d:k==='lab'?1:-1}; renderDS(); return; }
  const tr = e.target.closest('tbody tr[data-k]'); if(tr && DS._ng>1) toggleFocus(tr.dataset.k);
});

// --- data untuk modul ---
function dsData(c){
  const V = VARS[DS.v], G = GRP[DS.g], rows = V.rows(c);
  const map = new Map(); rows.forEach(o=>{ const k=String(G.k(o.r)); if(!map.has(k)) map.set(k,[]); map.get(k).push(o.v); });
  let groups = [...map.entries()].map(([k,a])=>({k, lab:G.lab(k), d:describe(a)})).filter(g=>g.d);
  if(G.ord) groups.sort((a,b)=>G.ord.indexOf(a.k)-G.ord.indexOf(b.k)); else groups.sort((a,b)=>b.d.n-a.d.n||a.lab.localeCompare(b.lab));
  const all = describe(rows.map(o=>o.v));
  if(DS.focus!=null && (groups.length<2 || !groups.some(g=>g.k===DS.focus))) DS.focus = null;
  const cur = DS.focus!=null ? groups.find(g=>g.k===DS.focus) : {k:null, lab:'Semua data', d:all};
  return {V, G, rows, groups, all, cur};
}

// --- box plot (SVG) ---
function renderBox(dd){
  const {V, groups} = dd, box = $('dsBox'), W = Math.max(260, box.clientWidth || 420);
  if(!groups.length){ box.innerHTML = '<div class="empty">Tidak ada data pada filter ini.</div>'; return; }
  const one = groups.length===1, rowH = one ? 92 : Math.round(Math.min(72, Math.max(36, 300/groups.length))), top = 6, axisH = 26, lw = Math.min(124, Math.round(W*.3)), R = 14;
  const H = top + groups.length*rowH + axisH;
  const tf = v => DS._log ? Math.log10(Math.max(v,1)) : v, itf = t => DS._log ? Math.pow(10,t) : t;
  let t0 = Math.min(...groups.map(g=>tf(g.d.min))), t1 = Math.max(...groups.map(g=>tf(g.d.max)));
  if(t1===t0){ t0-=1; t1+=1; } const pad = (t1-t0)*.04; t0-=pad; t1+=pad;
  const X = v => lw + (tf(v)-t0)/(t1-t0)*(W-lw-R);
  let ticks = [];
  if(DS._log){ for(let e=Math.floor(t0); e<=Math.ceil(t1); e++) [1,2,5].forEach(m=>{ const v=m*Math.pow(10,e); if(tf(v)>=t0&&tf(v)<=t1) ticks.push(v); }); if(ticks.length>7) ticks = ticks.filter(v=>Math.round(v/Math.pow(10,Math.floor(Math.log10(v))))!==2); }
  else { const st = niceStep((itf(t1)-itf(t0))/5); for(let v=Math.ceil(itf(t0)/st)*st; v<=itf(t1)+1e-9; v+=st) ticks.push(+v.toFixed(10)); }
  const jit = i => (((i*9301+49297)%233280)/233280)-.5;
  let s = `<svg viewBox="0 0 ${W} ${H}" height="${H}" role="img" aria-label="Box plot ${esc(V.l)}">`;
  ticks.forEach(v=>{ const x=X(v); s += `<line x1="${x}" x2="${x}" y1="${top}" y2="${H-axisH}" stroke="#eef2f7"/><text x="${x}" y="${H-8}" font-size="10.5" fill="#64748b" text-anchor="middle">${esc(V.ax(v))}</text>`; });
  groups.forEach((g,i)=>{
    const d = g.d, cy = top + i*rowH + rowH/2, bh = one ? 34 : Math.round(Math.min(26, rowH*.44)), on = DS.focus===g.k;
    const name = g.lab.length>17 ? g.lab.slice(0,16)+'…' : g.lab;
    const tipH = `<span class="tt">${esc(g.lab)}</span>n = <b>${nf(d.n)}</b><br>Min ${V.f(d.min)} · Q1 ${V.f(d.q1)}<br>Median <b>${V.f(d.median)}</b> · Rata-rata <b>${V.f(d.mean)}</b><br>Q3 ${V.f(d.q3)} · Maks ${V.f(d.max)}<br>Pencilan: <b>${d.out.length}</b>${groups.length>1?'<br><i style="color:#94a3b8">Klik untuk fokus</i>':''}`;
    s += `<g class="row${on?' on':''}" data-k="${esc(g.k)}" data-tip="${esc(tipH)}"${groups.length>1?` tabindex="0" role="button" aria-pressed="${on}" aria-label="${esc(g.lab)}"`:''}>`;
    s += `<rect class="bg" x="0" y="${cy-rowH/2+1}" width="${W}" height="${rowH-2}" rx="10"/>`;
    s += `<text x="8" y="${cy-(one?0:1)}" font-size="${one?12.5:11.5}" font-weight="600" fill="#1e2f57" dominant-baseline="middle">${esc(one?'Semua data':name)}</text>`;
    if(!one) s += `<text x="8" y="${cy+11}" font-size="9.5" fill="#94a3b8" dominant-baseline="middle">n=${nf(d.n)}</text>`;
    else s += `<text x="8" y="${cy+17}" font-size="10.5" fill="#94a3b8" dominant-baseline="middle">n = ${nf(d.n)}</text>`;
    if(DS.pts){ const spread = (one?rowH*.62:rowH*.55); d.x.forEach((v,j)=>{ s += `<circle cx="${X(v).toFixed(1)}" cy="${(cy+jit(j+i*7)*spread).toFixed(1)}" r="${one?2.4:1.9}" fill="#2b4885" opacity="${d.n>300?.13:.2}"/>`; }); }
    s += `<line x1="${X(d.wlo)}" x2="${X(d.q1)}" y1="${cy}" y2="${cy}" stroke="#2b4885" stroke-width="1.6"/><line x1="${X(d.q3)}" x2="${X(d.whi)}" y1="${cy}" y2="${cy}" stroke="#2b4885" stroke-width="1.6"/>`;
    s += `<line x1="${X(d.wlo)}" x2="${X(d.wlo)}" y1="${cy-bh/3}" y2="${cy+bh/3}" stroke="#2b4885" stroke-width="1.6"/><line x1="${X(d.whi)}" x2="${X(d.whi)}" y1="${cy-bh/3}" y2="${cy+bh/3}" stroke="#2b4885" stroke-width="1.6"/>`;
    s += `<rect x="${X(d.q1)}" y="${cy-bh/2}" width="${Math.max(2,X(d.q3)-X(d.q1))}" height="${bh}" rx="4" fill="${on?'#fde68a':'#dbe5f8'}" fill-opacity=".9" stroke="#2b4885" stroke-width="1.6"/>`;
    s += `<line x1="${X(d.median)}" x2="${X(d.median)}" y1="${cy-bh/2}" y2="${cy+bh/2}" stroke="#16264d" stroke-width="3"/>`;
    const mx = X(d.mean), r = one?6:4.5; s += `<path d="M${mx} ${cy-r}L${mx+r} ${cy}L${mx} ${cy+r}L${mx-r} ${cy}Z" fill="#f5c518" stroke="#16264d" stroke-width="1.3"/>`;
    d.out.forEach(v=>{ s += `<circle cx="${X(v).toFixed(1)}" cy="${cy}" r="${one?3.6:3}" fill="#fff" stroke="#dc2626" stroke-width="1.5"/>`; });
    s += `</g>`;
  });
  s += `<text x="${W-R}" y="${H-axisH+2}" font-size="0"></text></svg>`;
  box.innerHTML = s;
}

// --- persentil ---
function renderPct(){
  const dd = DS.cur; if(!dd) return; const {V} = dd, d = dd.cur.d;
  $('dsPO').textContent = 'P'+DS.p;
  document.querySelectorAll('#dsPQ button').forEach(b=>b.classList.toggle('on', +b.dataset.p===DS.p));
  if(!d){ $('dsPTxt').innerHTML='Tidak ada data.'; DS.pm=null; charts.dse.update('none'); return; }
  const v = d.q(DS.p/100);
  let extra = '';
  if(DS.v==='dur'){ const inT = pct(d.x.filter(x=>x<=S.tgt).length, d.n); extra = `<span class="pt2">Target layanan C1 (<b>${S.tgt} hari</b>) tercapai oleh <b>${nf(inT,0)}%</b> laporan${dd.cur.k!=null?' pada kelompok ini':''}.</span>`; }
  else if(V.money){ const tot = d.sum, below = sum(d.x.filter(x=>x<=v),x=>x); extra = `<span class="pt2">${DS.p}% pengajuan terkecil itu hanya menyumbang <b>${nf(pct(below,tot),1)}%</b> dari total nilai ${rps(tot)}.</span>`; }
  $('dsPTxt').innerHTML = `<span class="pv">P${DS.p} = ${V.f(v)}</span>${V.pTxt(DS.p, V.f(v))}${extra}`;
  DS.pm = {v, p:DS.p, t:V.f(v)}; charts.dse.update('none');
}

// --- render utama modul ---
function renderDS(c){
  c = c || calc();
  const dd = dsData(c); DS.cur = dd; const {V, G, groups, all, cur} = dd, d = cur.d;
  DS._log = !!(V.money && DS.log); DS._ng = groups.length;
  // kontrol
  document.querySelectorAll('#dsVars button').forEach(b=>{ const on=b.dataset.v===DS.v; b.classList.toggle('on',on); b.setAttribute('aria-pressed',on); });
  Object.entries(VARS).forEach(([k,X])=>{ $('vn_'+k).textContent = nf(X.rows(c).length)+' '+X.short+(X.u!=='Rp'?' · '+X.u:' · rupiah'); });
  $('dsLogW').hidden = !V.money; $('dsNormW').hidden = DS._log;
  $('lgNorm').style.display = (DS.norm && !DS._log) ? '' : 'none';
  $('dsSrc').textContent = V.src;
  $('dsN').textContent = 'n = '+nf(d?d.n:0); $('dsN').className = 'chip';
  $('dsSub').innerHTML = V.sub+' Semua angka mengikuti filter di atas.';
  $('dsFocus').hidden = cur.k==null; $('dsFocus').textContent = cur.k!=null ? 'Fokus: '+cur.lab+'  ✕' : '';
  const forTxt = cur.k!=null ? '· '+cur.lab : '';
  $('dsHFor').textContent = forTxt; $('dsBxFor').textContent = DS.g==='none' ? '' : '· per '+G.l.toLowerCase(); $('dsCmpFor').textContent = '· menurut '+G.l.toLowerCase();
  if(!d){
    TILES.forEach(t=>{ $('tv_'+t.id).textContent='–'; $('ts_'+t.id).innerHTML=''; });
    charts.dsh.data.labels=[]; charts.dsh.data.datasets[0].data=[]; DS.hm={on:false}; charts.dsh.update();
    charts.dse.data.datasets[0].data=[]; charts.dse.update(); $('dsFTb').innerHTML='<tr><td colspan="5" class="empty">Tidak ada data.</td></tr>';
    renderBox(dd); $('dsCmp').innerHTML=''; $('dsI').innerHTML='<div>Tidak ada data untuk variabel ini pada filter yang dipilih.</div>'; renderPct(); return;
  }
  // histogram
  const H = mkBins(d, V);
  const bins = H.bins, bin = $('dsBins');
  if(V.disc){ const span=d.max-d.min+1; bin.min=1; bin.max=Math.max(2,Math.min(30,span)); } else { bin.min=3; bin.max=30; }
  bin.value = Math.min(+bin.max, H.k0); bin.disabled = V.disc && d.max-d.min<1;
  $('dsBinsO').textContent = bins.length+' kelas';
  const isOut = b => b.mid>d.hf || b.mid<d.lf;
  const ds0 = charts.dsh.data.datasets[0];
  charts.dsh.data.labels = bins.map(b=>b.lab);
  ds0.data = bins.map(b=>b.c); ds0.bins = bins; ds0.n = d.n;
  ds0.backgroundColor = bins.map(b=>isOut(b)?C.amber:C.navy); ds0.hoverBackgroundColor = bins.map(b=>isOut(b)?'#d97706':'#1e3566');
  charts.dsh.options.scales.x.title.text = V.ut + (DS._log ? ' (skala log)' : '');
  DS.hm = {on:true, pos:H.pos, inv:H.inv, w:H.w, n:d.n, mean:d.mean, median:d.median, sd:d.sd, q1:d.q1, q3:d.q3, fmt:V.f, norm:DS.norm && !DS._log, hl:DS.hl};
  charts.dsh.update();
  const mxc = Math.max(...bins.map(b=>b.c));
  $('dsFTb').innerHTML = bins.map(b=>`<tr><td><b>${b.full}</b></td><td class="n">${nf(b.c)}</td><td class="n">${nf(pct(b.c,d.n),1)}%</td><td class="n">${nf(b.cum,1)}%</td><td><span class="fb" style="width:${mxc?Math.max(2,b.c/mxc*100):0}%;background:${isOut(b)?C.amber:C.navy}"></span></td></tr>`).join('')
    + `<tr><td><b>Total</b></td><td class="n"><b>${nf(d.n)}</b></td><td class="n"><b>100%</b></td><td></td><td></td></tr>`;
  // tiles
  const modal = bins.reduce((a,b)=>b.c>a.c?b:a, bins[0]);
  tween($('tv_n'), d.n, v=>nf(Math.round(v)));                 $('ts_n').innerHTML = V.noun + (cur.k!=null?` · <b>${esc(cur.lab)}</b>`:'');
  tween($('tv_mean'), d.mean, v=>V.f(v));                       $('ts_mean').innerHTML = d.ci ? `IK 95%: <b>${V.f(Math.max(0,d.ci[0]))}</b> – <b>${V.f(d.ci[1])}</b>` : '–';
  tween($('tv_median'), d.median, v=>V.f(v));                   $('ts_median').innerHTML = `Rata-rata − median: <b>${d.mean-d.median>=0?'+':'−'}${V.f(Math.abs(d.mean-d.median))}</b>`;
  if(V.disc){ $('tv_mode').textContent = d.modes.length ? d.modes.slice(0,3).map(V.f).join(', ') : 'Tidak ada'; $('ts_mode').innerHTML = d.modes.length ? `muncul <b>${nf(d.fm)}×</b> (${nf(pct(d.fm,d.n),1)}% data)` : 'semua nilai muncul sekali'; }
  else { $('tv_mode').textContent = modal.lab + (V.money?'':' '+V.u); $('ts_mode').innerHTML = `kelas modus · <b>${nf(modal.c)}</b> data (${nf(pct(modal.c,d.n),1)}%)`; }
  tween($('tv_sd'), d.sd, v=>V.f(v));                           $('ts_sd').innerHTML = `Varians: <b>${fmtVar(d.vr,V)}</b>`;
  tween($('tv_cv'), d.cv, v=>v==null?'–':nf(v,1)+'%');          $('ts_cv').innerHTML = cvLevel(d.cv);
  tween($('tv_iqr'), d.iqr, v=>V.f(v));                         $('ts_iqr').innerHTML = `Q1 <b>${V.f(d.q1)}</b> · Q3 <b>${V.f(d.q3)}</b>`;
  tween($('tv_range'), d.range, v=>V.f(v));                     $('ts_range').innerHTML = `Min <b>${V.f(d.min)}</b> · Maks <b>${V.f(d.max)}</b>`;
  // box plot
  renderBox(dd);
  // ECDF
  charts.dse.options.scales.x.type = DS._log ? 'logarithmic' : 'linear';
  charts.dse.options.scales.x.min = DS._log ? Math.pow(10,Math.floor(Math.log10(Math.max(d.min,1)))) : (V.disc||V.money ? 0 : undefined);
  charts.dse.data.datasets[0].data = [{x:d.min,y:0}].concat(d.x.map((v,i)=>({x:v,y:(i+1)/d.n*100})));
  renderPct();
  charts.dse.update();
  // bentuk distribusi
  const setG = (id,G,v,dec) => { if(v==null){ $(id+'M').style.display='none'; $(id+'V').textContent='–'; $(id+'V').className='chip gry'; return null; }
    const z = zoneOf(G,v); $(id+'M').style.display=''; $(id+'M').style.left = gPos(G,v)+'%'; $(id+'L').textContent = (v>0?'+':'')+nf(v,dec);
    $(id+'V').textContent = z[3]; $(id+'V').className = 'chip '+(z[2]==='#d1fae5'?'grn':z[2]==='#fee2e2'?'red':z[2]==='#dbeafe'?'':'amb'); return z; };
  const zs = setG('sk',SKZ,d.sk,2), zk = setG('ku',KUZ,d.ku,2);
  $('skT').innerHTML = zs ? `${zs[4]} ${d.mean>d.median?`Rata-rata (<b>${V.f(d.mean)}</b>) berada di atas median (<b>${V.f(d.median)}</b>).`:d.mean<d.median?`Rata-rata (<b>${V.f(d.mean)}</b>) berada di bawah median (<b>${V.f(d.median)}</b>).`:'Rata-rata sama dengan median.'}` : 'Butuh minimal 3 data.';
  $('kuT').innerHTML = zk ? `${zk[4]} Nilai di atas adalah <i>excess kurtosis</i> (normal = 0).` : 'Butuh minimal 4 data.';
  const op = pct(d.out.length,d.n), hiOut = d.out.filter(v=>v>d.hf).length, loOut = d.out.length-hiOut;
  $('ouV').textContent = nf(d.out.length)+' data · '+nf(op,1)+'%'; $('ouV').className = 'chip '+(op>10?'red':op>0?'amb':'grn');
  $('ouT').innerHTML = d.out.length ? `Batas normal: <b>${V.f(Math.max(0,d.lf))}</b> sampai <b>${V.f(d.hf)}</b>. ${hiOut?`<b>${hiOut}</b> data di atas batas atas`:''}${hiOut&&loOut?' dan ':''}${loOut?`<b>${loOut}</b> data di bawah batas bawah`:''}; nilai terbesar <b>${V.f(d.max)}</b>. Bin berwarna kuning di histogram menandai wilayah ini.`
    : `Tidak ada pencilan: semua data berada di antara <b>${V.f(Math.max(0,d.lf))}</b> dan <b>${V.f(d.hf)}</b>.`;
  // tabel perbandingan
  const cols = [['lab','Kelompok'],['n','n'],['mean','Rata-rata'],['median','Median'],['sd','Simp. baku'],['min','Min'],['max','Maks'],['cv','CV'],['out','Pencilan']];
  const val = (g,k) => k==='lab' ? g.lab : k==='out' ? g.d.out.length : g.d[k];
  let gs = groups.slice(); if(DS.sort.k){ const k=DS.sort.k, dir=DS.sort.d; gs.sort((a,b)=>{ const x=val(a,k), y=val(b,k); return (typeof x==='string' ? x.localeCompare(y) : (x??-Infinity)-(y??-Infinity))*dir; }); }
  const mxMean = Math.max(...groups.map(g=>g.d.mean));
  const cell = (d,V) => [`<td class="n">${nf(d.n)}</td>`, `<td class="n"><span class="mb"><i style="width:${Math.max(2,Math.round(d.mean/mxMean*64))}px"></i>${V.f(d.mean)}</span></td>`, `<td class="n">${V.f(d.median)}</td>`, `<td class="n">${V.f(d.sd)}</td>`, `<td class="n">${V.f(d.min)}</td>`, `<td class="n">${V.f(d.max)}</td>`, `<td class="n">${d.cv==null?'–':nf(d.cv,0)+'%'}</td>`, `<td class="n">${d.out.length?`<span class="st ${pct(d.out.length,d.n)>10?'r':'a'}">${d.out.length}</span>`:'<span class="st g">0</span>'}</td>`].join('');
  $('dsCmp').innerHTML = `<thead><tr>${cols.map(([k,l])=>`<th data-s="${k}" class="${k==='lab'?'':'n'}"${DS.sort.k===k?` aria-sort="${DS.sort.d>0?'ascending':'descending'}"`:''} title="Urutkan menurut ${l}">${l}</th>`).join('')}</tr></thead>`
    + `<tbody>${gs.map(g=>`<tr data-k="${esc(g.k)}" class="${DS.focus===g.k?'on':''}"><td><b>${esc(g.lab)}</b>${g.d.n<5?'<small>data sedikit, tafsirkan hati-hati</small>':''}</td>${cell(g.d,V)}</tr>`).join('')}</tbody>`
    + (groups.length>1 ? `<tfoot><tr><td>Semua data</td>${cell(all,V)}</tr></tfoot>` : '');
  // narasi
  const big = groups.filter(g=>g.d.n>=5), byMed = big.slice().sort((a,b)=>b.d.median-a.d.median);
  const skewTxt = d.mean>d.median*1.08 ? `Rata-rata lebih tinggi dari median karena ada sebagian kecil nilai yang sangat besar, sehingga <b>median lebih mewakili kondisi umum</b>.` : d.mean<d.median*.92 ? `Rata-rata lebih rendah dari median karena ada sebagian kecil nilai yang sangat kecil.` : `Keduanya berdekatan, jadi sebarannya relatif seimbang.`;
  let txt = `<div>Untuk <b>${V.l.toLowerCase()}</b>${cur.k!=null?` pada <b>${esc(cur.lab)}</b>`:''} (${nf(d.n)} ${V.noun}), nilai tipikal (median) adalah <b>${V.f(d.median)}</b> dan rata-ratanya <b>${V.f(d.mean)}</b>. ${skewTxt} Separuh data berada di rentang <b>${V.f(d.q1)} – ${V.f(d.q3)}</b>, dengan ${d.out.length?`<b>${d.out.length}</b> pencilan (${nf(op,1)}%)`:'tanpa pencilan'}.`;
  if(byMed.length>1 && cur.k==null) txt += ` Menurut ${G.l.toLowerCase()}, median tertinggi ada pada <b>${esc(byMed[0].lab)}</b> (${V.f(byMed[0].d.median)}) dan terendah pada <b>${esc(byMed[byMed.length-1].lab)}</b> (${V.f(byMed[byMed.length-1].d.median)}).`;
  $('dsI').innerHTML = txt + '</div>';
}

// --- ekspor CSV ---
$('dsCsv').onclick = () => {
  const dd = DS.cur; if(!dd || !dd.all) return;
  const num = (v,dec=4) => v==null||!isFinite(v) ? '' : String(+v.toFixed(dec)).replace('.',',');
  const hdr = ['Kelompok','n','Rata-rata','Median','Modus','Simpangan baku','Varians','Min','Q1','Q3','Maks','IQR','Jangkauan','CV (%)','Skewness','Kurtosis (excess)','Pencilan'];
  const line = (lab,d) => [lab, d.n, num(d.mean), num(d.median), d.modes.slice(0,3).map(v=>num(v)).join(' / '), num(d.sd), num(d.vr), num(d.min), num(d.q1), num(d.q3), num(d.max), num(d.iqr), num(d.range), num(d.cv,2), num(d.sk), num(d.ku), d.out.length];
  const rows = [[`Variabel: ${dd.V.l} (${dd.V.u})`],[`Filter: TA ${S.ta==='all'?'semua':S.ta} · Semester ${S.sem==='all'?'semua':S.sem} · Kategori ${S.kat==='all'?'semua':S.kat}`],[],hdr]
    .concat(dd.groups.length>1 ? dd.groups.map(g=>line(g.lab,g.d)) : []).concat([line('Semua data',dd.all)]);
  const csv = '﻿' + rows.map(r=>r.map(x=>{ const s=String(x); return /[;"\n]/.test(s) ? '"'+s.replace(/"/g,'""')+'"' : s; }).join(';')).join('\r\n');
  const a = document.createElement('a'); a.href = URL.createObjectURL(new Blob([csv],{type:'text/csv;charset=utf-8'}));
  a.download = `SIMANTAP_statistik_${DS.v}_${DS.g}.csv`; document.body.appendChild(a); a.click(); setTimeout(()=>{ URL.revokeObjectURL(a.href); a.remove(); },500);
};
fillGrp();

// =====================================================================
// 4) Navigasi cepat, scroll-spy, tombol ke atas, animasi muncul
// =====================================================================
document.body.insertAdjacentHTML('beforeend','<button class="totop" id="toTop" type="button" aria-label="Kembali ke atas"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5M5 12l7-7 7 7"/></svg></button>');
$('toTop').onclick = () => scrollTo({top:0, behavior:RM?'auto':'smooth'});
const qLinks = [...document.querySelectorAll('.qnav a')], qT = qLinks.map(a=>document.querySelector(a.getAttribute('href')));
let spyRaf = 0;
const spy = () => { spyRaf = 0; let cur = -1; qT.forEach((t,i)=>{ if(t && t.getBoundingClientRect().top <= 280) cur = i; });
  qLinks.forEach((a,i)=>a.classList.toggle('on', i===cur)); $('toTop').classList.toggle('on', scrollY>700); };
addEventListener('scroll', ()=>{ if(!spyRaf) spyRaf = requestAnimationFrame(spy); }, {passive:true});
if('IntersectionObserver' in window && !RM){
  const io = new IntersectionObserver(es=>es.forEach(e=>{ if(e.isIntersecting){ e.target.classList.add('in'); io.unobserve(e.target); } }), {threshold:.06});
  document.querySelectorAll('.card').forEach(el=>{ if(el.getBoundingClientRect().top > innerHeight){ el.classList.add('rv'); io.observe(el); } });
}
let rsT = 0; addEventListener('resize', ()=>{ clearTimeout(rsT); rsT = setTimeout(()=>{ renderKpi(calc()); if(DS.cur) renderBox(DS.cur); }, 150); });

// --- sambungkan ke render bawaan ---
const baseRender = render;
render = function(){ baseRender(); const c = calc(); renderKpi(c); renderHeat(); renderDS(c); };

render();
document.documentElement.dataset.ready='1';
});
</script>
@endverbatim
</body>
</html>
