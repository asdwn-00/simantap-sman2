<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Halaman Overview (dashboard OLAP versi ringkas) khusus Koordinator Sarpras.
 *
 * Bedanya dengan halaman Rekapitulasi:
 * - Rekapitulasi mengirim SEMUA baris fakta ke browser, lalu JavaScript yang menghitung.
 * - Overview menghitung di DATABASE. Setiap kali filter dipilih, halaman dimuat ulang
 *   dengan alamat seperti /overview?ta=2024/2025&sem=Genap&kat=Elektronik, lalu controller
 *   ini menjalankan query GROUP BY yang sesuai.
 *
 * Operasi OLAP yang terjadi di sini:
 * - Slice / dice  : filter Tahun Ajaran, Semester, Kategori, Nama Barang menjadi WHERE.
 * - Drill-down    : grafik rincian turun level, dari kategori ke nama barang lalu ke unit.
 * - Roll-up       : jejak "Semua data > ... " di atas halaman dipakai untuk naik level lagi.
 */
class OverviewController extends Controller
{
    public function index(Request $request)
    {
        $pengguna = Auth::guard('pengguna')->user();

        // Sama seperti Rekapitulasi, hanya Koordinator yang boleh membuka halaman ini.
        abort_unless($pengguna->isKoordinator(), 403);

        // Koneksi ke Data Warehouse dw_simantap_olap (lihat config/database.php).
        $olap = DB::connection('olap');

        // =====================================================================
        // 1. Isi dropdown filter, diambil dari tabel dimensi
        // =====================================================================
        $daftarTahunAjaran = $olap->table('dim_waktu')
            ->where('tahun_ajaran', '<>', 'Belum dimulai') // baris default 99991231 tidak ikut
            ->distinct()
            ->orderBy('tahun_ajaran')
            ->pluck('tahun_ajaran');

        $daftarSemester = collect(['Ganjil', 'Genap']);

        // Hanya kategori yang pernah dilaporkan rusak (ada di fakta_laporan).
        $daftarKategori = $olap->table('fakta_laporan as f')
            ->join('dim_barang as b', 'b.barang_key', '=', 'f.barang_key')
            ->distinct()
            ->orderBy('b.kategori')
            ->pluck('b.kategori');

        // =====================================================================
        // 2. Baca filter dari alamat (query string)
        //    Nilai hanya diterima kalau memang ada di daftar dropdown.
        //    Nilai lain (misalnya diketik asal di alamat) dianggap "Semua".
        // =====================================================================
        $ta = $this->pilihDari($request->query('ta'), $daftarTahunAjaran->all());
        $sem = $this->pilihDari($request->query('sem'), $daftarSemester->all());
        $kat = $this->pilihDari($request->query('kat'), $daftarKategori->all());

        // Daftar nama barang baru muncul setelah kategori dipilih (urutan drill-down).
        $daftarNamaBarang = $kat
            ? $olap->table('fakta_laporan as f')
                ->join('dim_barang as b', 'b.barang_key', '=', 'f.barang_key')
                ->where('b.kategori', $kat)
                ->distinct()
                ->orderBy('b.nama_barang')
                ->pluck('b.nama_barang')
            : collect();

        $nama = $kat ? $this->pilihDari($request->query('nama'), $daftarNamaBarang->all()) : null;

        $filter = ['ta' => $ta, 'sem' => $sem, 'kat' => $kat, 'nama' => $nama];

        // Membuat alamat /overview dengan filter sekarang yang diubah sebagian.
        // array_filter membuang nilai null, jadi ['nama' => null] berarti "lepas filter nama".
        $tautan = fn (array $ubah) => route('overview.index', array_filter(array_merge($filter, $ubah)));

        // =====================================================================
        // 3. Slice / dice: satu fungsi yang menempelkan WHERE sesuai filter.
        //    when() hanya menambahkan WHERE kalau nilainya tidak kosong.
        //    Alias w = dim_waktu dan b = dim_barang dipakai di ketiga fakta.
        // =====================================================================
        $saring = fn ($query) => $query
            ->when($ta, fn ($q) => $q->where('w.tahun_ajaran', $ta))
            ->when($sem, fn ($q) => $q->where('w.semester', $sem))
            ->when($kat, fn ($q) => $q->where('b.kategori', $kat))
            ->when($nama, fn ($q) => $q->where('b.nama_barang', $nama));

        // Query dasar tiap fakta (fakta JOIN dimensinya), dibuat sebagai fungsi
        // supaya setiap pemakaian mendapat query baru yang masih bersih.
        $laporan = fn () => $saring(
            $olap->table('fakta_laporan as f')
                ->join('dim_waktu as w', 'w.waktu_key', '=', 'f.waktu_lapor_key')
                ->join('dim_barang as b', 'b.barang_key', '=', 'f.barang_key')
                ->join('dim_status_laporan as s', 's.status_laporan_key', '=', 'f.status_laporan_key')
        );

        $pengajuan = fn () => $saring(
            $olap->table('fakta_pengajuan_dana as f')
                ->join('dim_waktu as w', 'w.waktu_key', '=', 'f.waktu_pengajuan_key')
                ->join('dim_barang as b', 'b.barang_key', '=', 'f.barang_key')
                ->join('dim_status_pengajuan as s', 's.status_pengajuan_key', '=', 'f.status_pengajuan_key')
        );

        $tindakLanjut = fn () => $saring(
            $olap->table('fakta_tindak_lanjut as f')
                ->join('dim_waktu as w', 'w.waktu_key', '=', 'f.waktu_mulai_key')
                ->join('dim_barang as b', 'b.barang_key', '=', 'f.barang_key')
                ->join('dim_status_tindakan as s', 's.status_tindakan_key', '=', 'f.status_tindakan_key')
        );

        // =====================================================================
        // 4. Angka ringkasan (KPI), semuanya ikut filter
        // =====================================================================
        $totalLaporan = (int) $laporan()->sum('f.jumlah_laporan');
        $jumlahUnit = (int) $laporan()->distinct()->count('b.inventaris_id');

        // A3: unit (nomor inventaris) yang dilaporkan lebih dari sekali.
        $unitBerulang = $laporan()
            ->select('b.inventaris_id')
            ->groupBy('b.inventaris_id')
            ->havingRaw('SUM(f.jumlah_laporan) > 1')
            ->get()
            ->count();

        // C1: rata-rata lama penyelesaian (jam dibagi 24 = hari), hanya laporan berstatus selesai.
        $selesai = fn () => $laporan()
            ->where('s.status_laporan', 'selesai')
            ->whereNotNull('f.durasi_penyelesaian_jam');

        $rataHari = $selesai()->avg('f.durasi_penyelesaian_jam');
        $rataHari = $rataHari === null ? null : (float) $rataHari / 24;

        $rataPerPrioritas = $selesai()
            ->select('s.prioritas')
            ->selectRaw('AVG(f.durasi_penyelesaian_jam) / 24 as hari')
            ->groupBy('s.prioritas')
            ->pluck('hari', 'prioritas'); // hasilnya: ['tinggi' => 16.6, 'rendah' => 21.9]

        // B1: biaya yang disetujui (bukan estimasi).
        $dana = $pengajuan()
            ->selectRaw('COUNT(*) as jumlah')
            ->selectRaw("SUM(s.status_pengajuan = 'disetujui') as jumlah_disetujui")
            ->selectRaw('COALESCE(SUM(f.biaya_disetujui), 0) as disetujui')
            ->first();

        // D2: persen tindak lanjut yang dikonfirmasi pelapor "masih bermasalah".
        $konfirmasi = $tindakLanjut()
            ->where('s.hasil_konfirmasi', '<>', 'Belum dikonfirmasi')
            ->selectRaw('COUNT(*) as terkonfirmasi')
            ->selectRaw('COALESCE(SUM(f.flag_masih_bermasalah), 0) as bermasalah')
            ->first();

        $terkonfirmasi = (int) $konfirmasi->terkonfirmasi;
        $bermasalah = (int) $konfirmasi->bermasalah;

        // =====================================================================
        // 5. Grafik waktu: jumlah laporan per semester (klik batang = filter semester itu)
        // =====================================================================
        $perSemester = $laporan()
            ->select('w.tahun_ajaran', 'w.semester')
            ->selectRaw('SUM(f.jumlah_laporan) as jumlah')
            ->groupBy('w.tahun_ajaran', 'w.semester')
            ->orderBy('w.tahun_ajaran')
            ->orderBy('w.semester')
            ->get()
            ->map(fn ($r) => [
                // "2024/2025" + "Genap" menjadi label pendek "Genap 24/25"
                'label' => $r->semester.' '.substr($r->tahun_ajaran, 2, 2).'/'.substr($r->tahun_ajaran, 7, 2),
                'jumlah' => (int) $r->jumlah,
                'url' => $tautan(['ta' => $r->tahun_ajaran, 'sem' => $r->semester]),
            ]);

        // =====================================================================
        // 6. Grafik barang (drill-down): levelnya tergantung filter yang sudah dipilih
        //    belum pilih kategori  -> rincian per kategori
        //    sudah pilih kategori  -> rincian per nama barang
        //    sudah pilih nama      -> rincian per unit (nomor inventaris), level paling bawah
        // =====================================================================
        if (! $kat) {
            $level = ['kolom' => 'b.kategori', 'judul' => 'kategori barang', 'filter' => 'kat'];
        } elseif (! $nama) {
            $level = ['kolom' => 'b.nama_barang', 'judul' => 'nama barang', 'filter' => 'nama'];
        } else {
            $level = ['kolom' => 'b.inventaris_id', 'judul' => 'unit (nomor inventaris)', 'filter' => null];
        }

        $rincian = $laporan()
            ->select($level['kolom'].' as nilai')
            ->selectRaw('SUM(f.jumlah_laporan) as jumlah')
            ->groupBy($level['kolom'])
            ->orderByDesc('jumlah')
            ->orderBy('nilai')
            ->limit(12)
            ->get()
            ->map(fn ($r) => [
                'label' => $level['filter'] ? $r->nilai : $nama.' #'.$r->nilai,
                'jumlah' => (int) $r->jumlah,
                // Di level unit tidak ada lagi yang bisa dibuka, jadi url = null.
                'url' => $level['filter'] ? $tautan([$level['filter'] => $r->nilai]) : null,
            ]);

        // =====================================================================
        // 7. Tabel: unit yang paling sering dilaporkan pada filter ini
        // =====================================================================
        $unitTeratas = $laporan()
            ->select('b.inventaris_id', 'b.nama_barang', 'b.kategori')
            ->selectRaw('SUM(f.jumlah_laporan) as jumlah')
            ->selectRaw('MAX(w.tanggal) as terakhir')
            ->groupBy('b.inventaris_id', 'b.nama_barang', 'b.kategori')
            ->orderByDesc('jumlah')
            ->orderByDesc('terakhir')
            ->limit(10)
            ->get();

        // =====================================================================
        // 8. Jejak posisi (roll-up): setiap langkah bisa diklik untuk naik level
        // =====================================================================
        $jejak = [['label' => 'Semua data', 'url' => route('overview.index')]];
        $sejauhIni = [];
        foreach (['ta' => $ta, 'sem' => $sem ? 'Semester '.$sem : null, 'kat' => $kat, 'nama' => $nama] as $kunci => $label) {
            if (! $filter[$kunci]) {
                continue;
            }
            $sejauhIni[$kunci] = $filter[$kunci];
            $jejak[] = ['label' => $label, 'url' => route('overview.index', $sejauhIni)];
        }

        return view('overview.index', [
            'pengguna' => $pengguna,
            'filter' => $filter,
            'daftarTahunAjaran' => $daftarTahunAjaran,
            'daftarSemester' => $daftarSemester,
            'daftarKategori' => $daftarKategori,
            'daftarNamaBarang' => $daftarNamaBarang,
            'jejak' => $jejak,
            'totalLaporan' => $totalLaporan,
            'jumlahUnit' => $jumlahUnit,
            'unitBerulang' => $unitBerulang,
            'rataHari' => $rataHari,
            'rataPerPrioritas' => $rataPerPrioritas,
            'dana' => $dana,
            'terkonfirmasi' => $terkonfirmasi,
            'bermasalah' => $bermasalah,
            'perSemester' => $perSemester,
            'level' => $level,
            'rincian' => $rincian,
            'unitTeratas' => $unitTeratas,
        ]);
    }

    /**
     * Mengembalikan $nilai kalau ada di $daftar, selain itu null (artinya "Semua").
     */
    private function pilihDari($nilai, array $daftar): ?string
    {
        return is_string($nilai) && in_array($nilai, $daftar, true) ? $nilai : null;
    }
}
