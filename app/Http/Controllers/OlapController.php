<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

/**
 * Membaca Data Warehouse OLAP (dw_simantap_olap) lewat koneksi 'olap'.
 * Database web (simantap_sql) tidak disentuh di sini.
 */
class OlapController extends Controller
{
    /**
     * Uji koneksi: jumlah baris tiap tabel + satu contoh query fakta x dimensi.
     * Hanya aktif saat APP_ENV=local (lihat routes/web.php).
     */
    public function test()
    {
        $olap = DB::connection('olap');

        $tabel = [
            'dim_waktu', 'dim_barang', 'dim_status_laporan', 'dim_status_pengajuan',
            'dim_status_tindakan', 'fakta_laporan', 'fakta_pengajuan_dana', 'fakta_tindak_lanjut',
        ];

        $jumlahBaris = [];
        foreach ($tabel as $t) {
            $jumlahBaris[$t] = $olap->table($t)->count();
        }

        // Contoh roll-up: jumlah laporan kerusakan per semester & kategori barang.
        $laporanPerSemesterKategori = $olap->table('fakta_laporan as f')
            ->join('dim_waktu as w', 'w.waktu_key', '=', 'f.waktu_lapor_key')
            ->join('dim_barang as b', 'b.barang_key', '=', 'f.barang_key')
            ->selectRaw('w.tahun_ajaran, w.semester, b.kategori, SUM(f.jumlah_laporan) AS jumlah_laporan')
            ->groupBy('w.tahun_ajaran', 'w.semester', 'b.kategori')
            ->orderBy('w.tahun_ajaran')->orderBy('w.semester')->orderByDesc('jumlah_laporan')
            ->get();

        return response()->json([
            'koneksi' => 'olap',
            'database' => $olap->getDatabaseName(),
            'database_web' => DB::connection()->getDatabaseName(),
            'jumlah_baris' => $jumlahBaris,
            'contoh_laporan_per_semester_kategori' => $laporanPerSemesterKategori,
        ]);
    }
}
