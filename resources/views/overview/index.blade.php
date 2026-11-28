{{--
    Halaman Overview (dashboard OLAP ringkas) Koordinator Sarpras.
    Data: OverviewController (koneksi 'olap'). Semua angka sudah dihitung di controller,
    view ini hanya menampilkan. Gaya visual mengikuti halaman Rekapitulasi (desain teman).

    Cara kerja filter:
    - Form filter memakai method GET, jadi pilihan masuk ke alamat, misalnya
      /overview?ta=2024/2025&sem=Genap&kat=Elektronik
    - Setiap dropdown berubah, form langsung dikirim (onchange) dan halaman dimuat ulang.
    - Klik batang grafik = drill-down / slice, klik jejak posisi = roll-up.
--}}
@php
    // Pembantu format angka gaya Indonesia (titik ribuan, koma desimal).
    $angka = fn ($n, $d = 0) => number_format((float) $n, $d, ',', '.');
    $rupiah = fn ($n) => 'Rp'.number_format((float) $n, 0, ',', '.');

    // Kalimat konteks, misalnya "semester Genap 2024/2025, kategori Elektronik".
    $konteks = collect([
        $filter['sem'] ? 'semester '.$filter['sem'] : null,
        $filter['ta'] ? 'tahun ajaran '.$filter['ta'] : null,
        $filter['kat'] ? 'kategori '.$filter['kat'] : null,
        $filter['nama'] ? 'barang '.$filter['nama'] : null,
    ])->filter()->implode(', ');

    $persenBermasalah = $terkonfirmasi > 0 ? $bermasalah / $terkonfirmasi * 100 : null;
    $teratas = $rincian->first();
@endphp
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Overview Koordinator - SIMANTAP</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/navbar-internal.css') }}">
<style>
/* Warna dan ukuran disalin dari halaman Rekapitulasi supaya temanya sama */
:root{
  --navy:#2b4885; --navy-d:#1e3566; --navy-900:#16264d;
  --yellow:#f5c518;
  --bg:#f4f7fb; --line:#e6ebf3; --line-2:#eef2f7;
  --ink:#1e2f57; --text:#334155; --muted:#64748b; --faint:#94a3b8;
  --blue-t:#eff6ff; --blue-i:#1d4ed8;
  --red:#dc2626; --red-t:#fef2f2;
  --amber-t:#fef3c7; --amber-i:#b45309;
  --green-t:#d1fae5; --green-i:#047857;
  --shadow:0 4px 24px rgba(43,72,133,.07);
}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Poppins',system-ui,-apple-system,'Segoe UI',sans-serif;background:var(--bg);color:var(--text);font-size:14px;line-height:1.5;-webkit-font-smoothing:antialiased}
button,select,input{font-family:inherit}
.wrap{max-width:1400px;margin:0 auto;padding:0 48px}

/* ===== HERO ===== */
.hero{margin-top:28px;background:var(--navy);border-radius:24px;padding:32px 40px;color:#fff;position:relative;overflow:hidden;display:flex;justify-content:space-between;align-items:center;gap:32px;box-shadow:var(--shadow)}
.hero:before{content:"";position:absolute;right:-60px;top:-120px;width:300px;height:300px;border-radius:50%;background:rgba(255,255,255,.07)}
.hero:after{content:"";position:absolute;right:220px;bottom:-110px;width:170px;height:170px;border-radius:50%;background:rgba(245,197,24,.16)}
.hero>*{position:relative;z-index:1}
.hero h2{font-size:28px;font-weight:800;letter-spacing:-.4px;line-height:1.2;margin-bottom:8px}
.hero p{max-width:680px;color:#dbe5f8;font-size:14.5px}
.hero p b{color:#fff;font-weight:700}
.btn-y{background:var(--yellow);color:var(--navy-900);border-radius:12px;padding:13px 24px;font-weight:700;font-size:14.5px;white-space:nowrap;text-decoration:none;box-shadow:0 6px 18px rgba(245,197,24,.3);transition:transform .15s,background .15s;display:inline-block}
.btn-y:hover{background:#ffd23a;transform:translateY(-1px)}

/* ===== FILTER ===== */
.filter{position:sticky;top:90px;z-index:30;margin:22px 0 12px;background:#fff;border-radius:18px;padding:14px 18px;box-shadow:0 6px 28px rgba(43,72,133,.10);display:flex;gap:14px;align-items:flex-end;flex-wrap:wrap;border:1px solid var(--line-2)}
.filter label{font-size:11px;font-weight:700;color:var(--faint);text-transform:uppercase;letter-spacing:.06em;display:flex;flex-direction:column;gap:3px}
select{appearance:none;-webkit-appearance:none;background:#f9fafb url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1.5l5 5 5-5' fill='none' stroke='%231e2f57' stroke-width='1.8' stroke-linecap='round'/%3E%3C/svg%3E") no-repeat right 14px center;border:1px solid var(--line);border-radius:12px;padding:9px 36px 9px 14px;font-size:13.5px;font-weight:600;color:var(--ink);cursor:pointer;min-width:160px}
select:disabled{opacity:.55;cursor:not-allowed}
select:focus-visible,a:focus-visible,button:focus-visible{outline:3px solid rgba(43,72,133,.35);outline-offset:2px}
.btn-g{background:#fff;color:var(--navy);border:1px solid var(--line);border-radius:12px;padding:9px 16px;font-weight:600;font-size:13px;text-decoration:none;display:inline-block}
.btn-g:hover{background:var(--blue-t)}
.spacer{flex:1}

/* ===== JEJAK POSISI (roll-up) ===== */
.crumb{display:flex;flex-wrap:wrap;gap:6px;align-items:center;font-size:12.5px;margin:0 0 22px;color:var(--muted)}
.crumb .lbl{font-weight:700;text-transform:uppercase;letter-spacing:.06em;font-size:11px;color:var(--faint);margin-right:4px}
.crumb a{color:var(--navy);font-weight:600;text-decoration:none;background:#fff;border:1px solid var(--line);padding:4px 12px;border-radius:999px}
.crumb a:hover{background:var(--blue-t)}
.crumb .now{background:var(--yellow);color:var(--navy-900);font-weight:700;padding:4px 12px;border-radius:999px}
.crumb .sep{color:var(--faint)}

/* ===== KPI ===== */
.kpis{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-bottom:26px}
.kpi{background:#fff;border-radius:20px;padding:22px 20px 20px;text-align:center;box-shadow:var(--shadow);position:relative}
.kpi .code{position:absolute;top:14px;left:14px;font-size:11px;font-weight:700;padding:2px 9px;border-radius:999px;background:var(--blue-t);color:var(--blue-i)}
.kpi .ic{width:48px;height:48px;border-radius:14px;margin:0 auto 10px;display:grid;place-items:center}
.kpi .v{font-size:30px;font-weight:800;color:var(--navy);line-height:1.1;letter-spacing:-.6px}
.kpi .v small{font-size:15px;font-weight:700;margin-left:3px;color:var(--muted)}
.kpi .l{font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);margin-top:6px}
.kpi .s{font-size:12px;color:var(--muted);margin-top:8px;padding-top:8px;border-top:1px dashed var(--line)}
.kpi .s b{color:var(--ink)}

/* ===== KARTU ===== */
.sec-h{display:flex;align-items:center;gap:12px;margin:30px 0 14px}
.sec-h:before{content:"";width:5px;height:26px;border-radius:3px;background:var(--yellow)}
.sec-h h2{font-size:21px;font-weight:800;color:var(--navy);letter-spacing:-.3px}
.sec-h span{color:var(--muted);font-size:13px}
.grid{display:grid;grid-template-columns:repeat(12,1fr);gap:18px}
.card{background:#fff;border-radius:24px;padding:24px 26px;box-shadow:var(--shadow);min-width:0}
.c12{grid-column:span 12}.c7{grid-column:span 7}.c5{grid-column:span 5}
.card h3{font-size:16px;font-weight:700;color:var(--navy);line-height:1.35}
.card .sub{font-size:12.5px;color:var(--muted);margin:2px 0 14px}
.q{display:flex;gap:12px;align-items:flex-start;justify-content:space-between;margin-bottom:4px;flex-wrap:wrap}
.chip{font-size:11.5px;font-weight:700;padding:3px 11px;border-radius:999px;background:var(--blue-t);color:var(--blue-i);white-space:nowrap}
.chip.red{background:var(--red-t);color:var(--red)}
.chip.amb{background:var(--amber-t);color:var(--amber-i)}
.chip.gry{background:#f1f5f9;color:var(--muted)}
.cv{position:relative;width:100%}
.insight{margin-top:14px;border-radius:14px;padding:12px 16px;background:#f8fafc;border:1px solid var(--line-2);font-size:13px;color:var(--text);display:flex;gap:10px}
.insight:before{content:"";flex:0 0 4px;border-radius:2px;background:var(--yellow)}
.insight b{color:var(--ink)}
.empty{padding:40px 20px;text-align:center;color:var(--muted);font-size:13px}

/* ===== TABEL ===== */
.tw{overflow:auto;border:1px solid var(--line-2);border-radius:14px}
table{width:100%;border-collapse:collapse;font-size:13px}
th{background:#f8fafc;text-align:left;font-size:10.5px;text-transform:uppercase;letter-spacing:.07em;color:var(--muted);font-weight:700;padding:10px 12px;border-bottom:1px solid var(--line)}
td{padding:9px 12px;border-bottom:1px solid var(--line-2)}
td.n,th.n{text-align:right}
tr:last-child td{border-bottom:0}
tbody tr:hover{background:#f8fafc}
td b{color:var(--ink);font-weight:600}

.foot{margin:34px 0 50px;padding:18px 24px;border-radius:18px;background:#fff;box-shadow:var(--shadow);font-size:12.5px;color:var(--muted)}
.foot b{color:var(--navy)}

@media(max-width:1100px){.kpis{grid-template-columns:repeat(2,1fr)}.c7,.c5{grid-column:span 12}.hero{flex-direction:column;align-items:flex-start}}
@media(max-width:760px){.wrap{padding:0 16px}.hero{padding:24px 22px}.hero h2{font-size:22px}.filter{position:static}.kpis{gap:12px}.kpi .v{font-size:25px}.card{padding:20px 18px}}
@media(max-width:520px){.kpis{grid-template-columns:1fr}.filter label{flex:1 1 140px}.filter select{min-width:0;width:100%}}
</style>
</head>
<body>

@include('partials.navbar-internal')

<main class="wrap">

  {{-- ================= HERO: ringkasan satu kalimat ================= --}}
  <section class="hero">
    <div>
      <h2>Overview Kerusakan Barang</h2>
      <p>
        Pada <b>{{ $konteks ?: 'seluruh data' }}</b>, tercatat
        <b>{{ $angka($totalLaporan) }} laporan kerusakan</b> dari
        <b>{{ $angka($jumlahUnit) }} unit barang</b>.
        Pilih filter di bawah atau klik batang grafik untuk menelusuri lebih dalam.
      </p>
    </div>
    <a class="btn-y" href="{{ route('rekapitulasi.index') }}">Buka Rekapitulasi Lengkap</a>
  </section>

  {{-- ================= FILTER (slice / dice) ================= --}}
  <form class="filter" method="GET" action="{{ route('overview.index') }}">
    <label>Tahun Ajaran
      <select name="ta" onchange="this.form.submit()">
        <option value="">Semua Tahun Ajaran</option>
        @foreach ($daftarTahunAjaran as $pilihan)
          <option value="{{ $pilihan }}" @selected($filter['ta'] === $pilihan)>{{ $pilihan }}</option>
        @endforeach
      </select>
    </label>

    <label>Semester
      <select name="sem" onchange="this.form.submit()">
        <option value="">Semua Semester</option>
        @foreach ($daftarSemester as $pilihan)
          <option value="{{ $pilihan }}" @selected($filter['sem'] === $pilihan)>{{ $pilihan }}</option>
        @endforeach
      </select>
    </label>

    <label>Kategori Barang
      {{-- Saat kategori diganti, pilihan nama barang dikosongkan dulu karena daftarnya ikut berganti --}}
      <select name="kat" onchange="if (this.form.nama) { this.form.nama.value = ''; } this.form.submit()">
        <option value="">Semua Kategori</option>
        @foreach ($daftarKategori as $pilihan)
          <option value="{{ $pilihan }}" @selected($filter['kat'] === $pilihan)>{{ $pilihan }}</option>
        @endforeach
      </select>
    </label>

    <label>Nama Barang
      <select name="nama" onchange="this.form.submit()" @disabled(! $filter['kat'])>
        <option value="">{{ $filter['kat'] ? 'Semua Barang' : 'Pilih kategori dulu' }}</option>
        @foreach ($daftarNamaBarang as $pilihan)
          <option value="{{ $pilihan }}" @selected($filter['nama'] === $pilihan)>{{ $pilihan }}</option>
        @endforeach
      </select>
    </label>

    <span class="spacer"></span>
    <a class="btn-g" href="{{ route('overview.index') }}">Reset</a>
  </form>

  {{-- ================= JEJAK POSISI (roll-up) ================= --}}
  <nav class="crumb" aria-label="Posisi filter">
    <span class="lbl">Posisi</span>
    @foreach ($jejak as $langkah)
      @if (! $loop->first)
        <span class="sep">›</span>
      @endif
      @if ($loop->last)
        <span class="now">{{ $langkah['label'] }}</span>
      @else
        <a href="{{ $langkah['url'] }}">{{ $langkah['label'] }}</a>
      @endif
    @endforeach
  </nav>

  {{-- ================= KPI: empat Strategic Information ================= --}}
  <section class="kpis" aria-label="Ringkasan strategic information">
    <div class="kpi"><span class="code">A3</span>
      <div class="ic" style="background:#fef2f2"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 0 1 15.5-6.2L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-15.5 6.2L3 16"/><path d="M3 21v-5h5"/></svg></div>
      <div class="v">{{ $angka($unitBerulang) }}<small>unit</small></div>
      <div class="l">Unit rusak berulang</div>
      <div class="s">dilaporkan lebih dari sekali, dari <b>{{ $angka($jumlahUnit) }}</b> unit</div>
    </div>

    <div class="kpi"><span class="code">C1</span>
      <div class="ic" style="background:#fef3c7"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="13" r="8"/><path d="M12 9v4l2.5 2M9 2h6"/></svg></div>
      <div class="v">{{ $rataHari === null ? '–' : $angka($rataHari, 1) }}<small>hari</small></div>
      <div class="l">Rata-rata hingga selesai</div>
      <div class="s">
        tinggi <b>{{ isset($rataPerPrioritas['tinggi']) ? $angka($rataPerPrioritas['tinggi'], 1) : '–' }}</b> ·
        rendah <b>{{ isset($rataPerPrioritas['rendah']) ? $angka($rataPerPrioritas['rendah'], 1) : '–' }}</b> hari
      </div>
    </div>

    <div class="kpi"><span class="code">B1</span>
      <div class="ic" style="background:#d1fae5"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 12h.01M18 12h.01"/></svg></div>
      <div class="v" style="font-size:24px">{{ $rupiah($dana->disetujui) }}</div>
      <div class="l">Biaya disetujui</div>
      <div class="s"><b>{{ $angka($dana->jumlah_disetujui) }}</b> dari {{ $angka($dana->jumlah) }} pengajuan disetujui</div>
    </div>

    <div class="kpi"><span class="code">D2</span>
      <div class="ic" style="background:#eff6ff"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.4 8-8 9-4.6-1-8-4.5-8-9V6z"/><path d="M12 8v4.5M12 16h.01"/></svg></div>
      <div class="v">{{ $persenBermasalah === null ? '–' : $angka($persenBermasalah, 1) }}<small>%</small></div>
      <div class="l">Tindak lanjut masih bermasalah</div>
      <div class="s"><b>{{ $angka($bermasalah) }}</b> dari {{ $angka($terkonfirmasi) }} yang sudah dikonfirmasi</div>
    </div>
  </section>

  {{-- ================= GRAFIK ================= --}}
  <div class="sec-h"><h2>Telusuri Laporan Kerusakan</h2><span>sumber: fakta_laporan</span></div>

  <div class="grid">
    {{-- Dimensi waktu --}}
    <div class="card c5">
      <div class="q"><h3>Laporan per semester</h3><span class="chip amb">Klik batang untuk memfilter</span></div>
      <p class="sub">Jumlah laporan kerusakan menurut semester dan tahun ajaran.</p>
      @if ($perSemester->isEmpty())
        <div class="empty">Tidak ada laporan pada filter ini.</div>
      @else
        <div class="cv" style="height:280px"><canvas id="grafikSemester" role="img" aria-label="Grafik jumlah laporan per semester"></canvas></div>
      @endif
    </div>

    {{-- Dimensi barang (drill-down) --}}
    <div class="card c7">
      <div class="q">
        <h3>Laporan per {{ $level['judul'] }}</h3>
        @if ($level['filter'])
          <span class="chip amb">Klik batang untuk membuka rincian</span>
        @else
          <span class="chip gry">Level paling rinci</span>
        @endif
      </div>
      <p class="sub">
        @if ($level['filter'])
          Menampilkan maksimal 12 teratas. Klik satu batang untuk turun ke level berikutnya (drill-down).
        @else
          Setiap batang adalah satu unit fisik dengan nomor inventaris yang sama.
        @endif
      </p>
      @if ($rincian->isEmpty())
        <div class="empty">Tidak ada laporan pada filter ini.</div>
      @else
        <div class="cv" style="height:{{ max(220, $rincian->count() * 30 + 40) }}px"><canvas id="grafikRincian" role="img" aria-label="Grafik jumlah laporan per {{ $level['judul'] }}"></canvas></div>
        <div class="insight"><div>
          <b>{{ $teratas['label'] }}</b> paling banyak dilaporkan, yaitu
          <b>{{ $angka($teratas['jumlah']) }} laporan</b>
          ({{ $totalLaporan > 0 ? $angka($teratas['jumlah'] / $totalLaporan * 100, 0) : 0 }}% dari {{ $angka($totalLaporan) }} laporan pada posisi ini).
        </div></div>
      @endif
    </div>

    {{-- Tabel unit --}}
    <div class="card c12">
      <div class="q"><h3>Unit yang paling sering dilaporkan</h3><span class="chip gry">10 teratas</span></div>
      <p class="sub">Unit yang dilaporkan 3 kali atau lebih layak dipertimbangkan untuk diganti, bukan diperbaiki lagi.</p>
      @if ($unitTeratas->isEmpty())
        <div class="empty">Tidak ada laporan pada filter ini.</div>
      @else
        <div class="tw">
          <table>
            <thead>
              <tr><th>Barang</th><th>No. Inventaris</th><th>Kategori</th><th class="n">Jumlah Laporan</th><th>Laporan Terakhir</th><th>Keterangan</th></tr>
            </thead>
            <tbody>
              @foreach ($unitTeratas as $unit)
                <tr>
                  <td><b>{{ $unit->nama_barang }}</b></td>
                  <td>#{{ $unit->inventaris_id }}</td>
                  <td>{{ $unit->kategori }}</td>
                  <td class="n"><b>{{ $angka($unit->jumlah) }}</b></td>
                  <td>{{ \Illuminate\Support\Carbon::parse($unit->terakhir)->translatedFormat('d M Y') }}</td>
                  <td>
                    @if ($unit->jumlah >= 3)
                      <span class="chip red">Kandidat ganti</span>
                    @elseif ($unit->jumlah == 2)
                      <span class="chip amb">Berulang</span>
                    @else
                      <span class="chip gry">Sekali</span>
                    @endif
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
  </div>

  <div class="foot">
    Sumber data <b>dw_simantap_olap</b>. Grafik dan tabel membaca <b>fakta_laporan</b>, sedangkan kartu B1 dan D2 membaca
    <b>fakta_pengajuan_dana</b> dan <b>fakta_tindak_lanjut</b>. Semua angka dihitung ulang oleh database setiap kali filter berubah.
  </div>
</main>

{{-- Chart.js 4.4.1, versi yang sama dengan halaman Rekapitulasi --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>

{{-- Data grafik dari OverviewController: setiap item berisi label, jumlah, dan url tujuan klik --}}
<script>
window.OVERVIEW = {
  semester: @json($perSemester),
  rincian: @json($rincian),
};
</script>

@verbatim
<script>
Chart.defaults.font.family = "'Poppins', system-ui, sans-serif";
Chart.defaults.color = '#64748b';

// Membuat grafik batang yang bisa diklik. Klik batang = pindah ke url milik batang itu.
function grafikBatang(idCanvas, baris, mendatar) {
  const kanvas = document.getElementById(idCanvas);
  if (!kanvas) return; // canvas tidak ada kalau datanya kosong

  new Chart(kanvas, {
    type: 'bar',
    data: {
      labels: baris.map(b => b.label),
      datasets: [{
        data: baris.map(b => b.jumlah),
        backgroundColor: '#2b4885',
        hoverBackgroundColor: '#f5c518',
        borderRadius: 6,
        borderSkipped: false,
        barPercentage: 0.7,
      }],
    },
    options: {
      indexAxis: mendatar ? 'y' : 'x', // 'y' = batang mendatar
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: { callbacks: { label: ctx => ctx.parsed[mendatar ? 'x' : 'y'] + ' laporan' } },
      },
      scales: {
        x: { grid: { display: !mendatar ? false : true, color: '#eef2f7' }, ticks: { precision: 0 } },
        y: { grid: { display: mendatar ? false : true, color: '#eef2f7' }, ticks: { precision: 0 } },
      },
      // Kursor berubah menjadi tangan kalau batangnya bisa diklik
      onHover: (event, elemen) => {
        const bisaDiklik = elemen.length && baris[elemen[0].index].url;
        event.native.target.style.cursor = bisaDiklik ? 'pointer' : 'default';
      },
      onClick: (event, elemen) => {
        if (elemen.length && baris[elemen[0].index].url) {
          window.location.href = baris[elemen[0].index].url;
        }
      },
    },
  });
}

grafikBatang('grafikSemester', window.OVERVIEW.semester, false);
grafikBatang('grafikRincian', window.OVERVIEW.rincian, true);
</script>
@endverbatim
</body>
</html>
