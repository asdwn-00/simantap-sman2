{{--
    Halaman Dashboard (OLAP Data Warehouse) Koordinator Sarpras, URL /dashboard (dulu bernama "Rekapitulasi", /rekapitulasi).
    Desain: SIMANTAP_Overview_Koordinator_Interaktif.html (versi interaktif).
    Bagian Statistika Deskriptif dari desain asli sengaja dihapus (1 Des 2026) karena tidak menjawab strategic information S1, S2, S3, S4.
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
<title>Dashboard Koordinator - SIMANTAP</title>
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

/* ===================== TAMBAHAN: interaktivitas ===================== */
main.wrap>.hero:first-child{margin-top:28px}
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
@media(max-width:760px){.totop{right:14px;bottom:14px}}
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
  </form>

  <div class="kpis" id="kpis">
    <a class="kpi" href="#s1"><span class="code">S1</span>
      <div class="ic" style="background:#fef2f2"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 0 1 15.5-6.2L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-15.5 6.2L3 16"/><path d="M3 21v-5h5"/></svg></div>
      <div class="v" id="k1">–</div><div class="l">Unit rusak berulang</div><div class="s" id="k1s"></div></a>
    <a class="kpi" href="#s2"><span class="code">S2</span>
      <div class="ic" style="background:#fef3c7"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="13" r="8"/><path d="M12 9v4l2.5 2M9 2h6"/></svg></div>
      <div class="v" id="k2">–</div><div class="l">Rata-rata hingga selesai</div><div class="s" id="k2s"></div></a>
    <a class="kpi" href="#s3"><span class="code">S3</span>
      <div class="ic" style="background:#d1fae5"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M15 9.5c-.4-1-1.5-1.5-3-1.5-1.7 0-3 .8-3 2s1.2 1.7 3 2 3 .8 3 2-1.3 2-3 2c-1.5 0-2.600-.5-3-1.500M12 6v2m0 8v2"/></svg></div>
      <div class="v" id="k3">–</div><div class="l">Biaya disetujui</div><div class="s" id="k3s"></div></a>
    <a class="kpi" href="#s4"><span class="code">S4</span>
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

    <!-- S1 -->
    <div class="card c12" id="s1">
      <div class="q"><div class="t"><span class="badge">S1</span><h3>Unit barang mana yang rusak berulang kali?</h3></div>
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

    <!-- S2 -->
    <div class="card c12" id="s2">
      <div class="q"><div class="t"><span class="badge">S2</span><h3>Berapa rata-rata lama laporan sampai selesai, dan apakah prioritas tinggi lebih cepat?</h3></div>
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

    <!-- S3 -->
    <div class="card c12" id="s3">
      <div class="q"><div class="t"><span class="badge">S3</span><h3>Berapa estimasi biaya yang disetujui per semester dan tahun ajaran?</h3></div>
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

    <!-- S4 -->
    <div class="card c12" id="s4">
      <div class="q"><div class="t"><span class="badge">S4</span><h3>Berapa persen tindak lanjut yang dikonfirmasi “masih bermasalah”?</h3></div>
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
  // S1
  const byInv = {}; L.forEach(r=>{(byInv[r.inv] ||= {inv:r.inv,nama:r.nama,kat:r.kat,n:0,last:0,st:''}); const o=byInv[r.inv]; o.n++; if(r.d>=o.last){o.last=r.d;o.st=r.st}});
  const units = Object.values(byInv).sort((a,b)=>b.n-a.n||a.inv-b.inv);
  const rep = units.filter(u=>u.n>1);
  // S2
  const sel = L.filter(r=>r.st==='selesai'&&r.jam!=null);
  const hi = sel.filter(r=>r.pr==='tinggi'), lo = sel.filter(r=>r.pr==='rendah');
  // S3
  const ok = sum(P,r=>r.ok), est = sum(P,r=>r.est);
  // S4
  const conf = T.filter(r=>r.hk!=='Belum dikonfirmasi'), bad = sum(conf,r=>r.flag);
  return {L,P,T,units,rep,sel,hi,lo,ok,est,conf,bad};
}

function verifyRef(){
  const sv = {...S}; S.ta='all';S.sem='all';S.kat='all';
  const c = calc(); S.ta=sv.ta;S.sem=sv.sem;S.kat=sv.kat;
  const chk = [
    ['S1', c.rep.length===47], ['S2 tinggi', c.hi.length===155 && nf(avg(c.hi.map(durDays)),1)==='16,6'],
    ['S2 rendah', c.lo.length===297 && nf(avg(c.lo.map(durDays)),1)==='21,9'],
    ['S3', Math.round(c.ok)===104320000], ['S4', c.bad===37 && c.conf.length===490]];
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

  // --- S1 ---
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

  // --- S2 ---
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

  // --- S3 ---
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

  // --- S4 ---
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
// TAMBAHAN: interaktivitas (KPI tren, peta panas, navigasi)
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
// 1) KPI: angka berjalan (animasi dari angka lama ke angka baru)
//    Dihapus 1 Des 2026: grafik garis kecil (sparkline) dan lencana
//    perubahan (▲/▼ %, tooltip "Semester penuh terakhir") di kartu KPI.
// =====================================================================
// f = cara menampilkan angka di kartu (k1 = S1, k2 = S2, k3 = S3, k4 = S4)
const KPI = [
  {k:'k1', f:v=>nf(Math.round(v))+'<small>unit</small>'},
  {k:'k2', f:v=>nf(v,1)+'<small>hari</small>'},
  {k:'k3', f:v=>rps(v)},
  {k:'k4', f:v=>nf(v,1)+'%'}];
function renderKpi(c){
  // Nilai setiap kartu sesuai filter yang sedang aktif
  const now = {k1:c.rep.length, k2:avg(c.sel.map(durDays)), k3:c.ok, k4:c.conf.length?pct(c.bad,c.conf.length):null};
  KPI.forEach(o=>tween($(o.k), now[o.k], v=>v==null?'–':o.f(v)));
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
// 3) Tombol ke atas dan animasi muncul
//    (menu lompat di bar filter dihapus; kartu KPI S1-S4 sudah bisa diklik untuk lompat ke bagiannya)
// =====================================================================
document.body.insertAdjacentHTML('beforeend','<button class="totop" id="toTop" type="button" aria-label="Kembali ke atas"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5M5 12l7-7 7 7"/></svg></button>');
$('toTop').onclick = () => scrollTo({top:0, behavior:RM?'auto':'smooth'});
// Tombol "ke atas" baru muncul setelah halaman digulir lebih dari 700 px
let spyRaf = 0;
const spy = () => { spyRaf = 0; $('toTop').classList.toggle('on', scrollY>700); };
addEventListener('scroll', ()=>{ if(!spyRaf) spyRaf = requestAnimationFrame(spy); }, {passive:true});
if('IntersectionObserver' in window && !RM){
  const io = new IntersectionObserver(es=>es.forEach(e=>{ if(e.isIntersecting){ e.target.classList.add('in'); io.unobserve(e.target); } }), {threshold:.06});
  document.querySelectorAll('.card').forEach(el=>{ if(el.getBoundingClientRect().top > innerHeight){ el.classList.add('rv'); io.observe(el); } });
}

// --- sambungkan ke render bawaan ---
const baseRender = render;
render = function(){ baseRender(); const c = calc(); renderKpi(c); renderHeat(); };

render();
document.documentElement.dataset.ready='1';
});
</script>
@endverbatim
</body>
</html>
