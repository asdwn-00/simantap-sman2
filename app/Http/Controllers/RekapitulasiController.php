<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Halaman Rekapitulasi (dashboard OLAP) khusus Koordinator Sarpras.
 *
 * Alurnya:
 * 1. Controller ini membaca Data Warehouse dw_simantap_olap lewat koneksi 'olap'
 *    (lihat config/database.php). Database web simantap tidak disentuh.
 * 2. Setiap tabel fakta di-JOIN ke dimensinya, lalu dikirim ke view sebagai tiga daftar
 *    L (laporan), P (pengajuan dana), dan T (tindak lanjut).
 * 3. View rekapitulasi/index memakai desain Alsa. Semua grafik dan filter dihitung
 *    oleh JavaScript di browser dari tiga daftar tersebut.
 *
 * Nama kunci (id, d, ta, sem, ...) sengaja dibuat pendek dan sama persis dengan
 * data contoh di desain Alsa, supaya JavaScript-nya tidak perlu diubah.
 */
class RekapitulasiController extends Controller
{
    public function index()
    {
        $pengguna = Auth::guard('pengguna')->user();

        // Dashboard OLAP hanya untuk Koordinator. Role lain mendapat halaman 403 (dilarang).
        abort_unless($pengguna->isKoordinator(), 403);

        $olap = DB::connection('olap');

        // ---------- L: fakta_laporan (dipakai SI S1 dan S2) ----------
        $laporan = $olap->table('fakta_laporan as f')
            ->join('dim_waktu as w', 'w.waktu_key', '=', 'f.waktu_lapor_key')
            ->join('dim_barang as b', 'b.barang_key', '=', 'f.barang_key')
            ->join('dim_status_laporan as s', 's.status_laporan_key', '=', 'f.status_laporan_key')
            ->select([
                'f.laporan_id as id',
                'f.waktu_lapor_key as d',
                'w.tahun_ajaran as ta',
                'w.semester as sem',
                'b.kategori as kat',
                'b.nama_barang as nama',
                'b.inventaris_id as inv',
                's.status_laporan as st',
                's.prioritas as pr',
                'f.durasi_penyelesaian_jam as jam',
            ])
            ->orderBy('f.laporan_id')
            ->get()
            ->map(fn ($r) => [
                'id' => (int) $r->id,
                'd' => (int) $r->d,
                'ta' => $r->ta,
                'sem' => $r->sem,
                'kat' => $r->kat,
                'nama' => $r->nama,
                'inv' => (int) $r->inv,
                'st' => $r->st,
                'pr' => $r->pr,
                // null tetap null: artinya laporan belum selesai, dan S2 menyaringnya.
                'jam' => $r->jam === null ? null : (float) $r->jam,
            ]);

        // ---------- P: fakta_pengajuan_dana (dipakai SI S3) ----------
        $pengajuan = $olap->table('fakta_pengajuan_dana as f')
            ->join('dim_waktu as w', 'w.waktu_key', '=', 'f.waktu_pengajuan_key')
            ->join('dim_barang as b', 'b.barang_key', '=', 'f.barang_key')
            ->join('dim_status_pengajuan as s', 's.status_pengajuan_key', '=', 'f.status_pengajuan_key')
            ->select([
                'f.pengajuan_id as id',
                // pm = pemeriksaan_id. Satu pemeriksaan = satu rantai pengajuan (versi awal + revisinya),
                // dipakai JavaScript untuk mencari versi PERTAMA setiap pengajuan ("Biaya awal diajukan").
                'f.pemeriksaan_id as pm',
                'f.waktu_pengajuan_key as d',
                'w.tahun_ajaran as ta',
                'w.semester as sem',
                'b.kategori as kat',
                'b.nama_barang as nama',
                's.status_pengajuan as st',
                'f.estimasi_biaya as est',
                'f.biaya_disetujui as ok',
            ])
            ->orderBy('f.pengajuan_id')
            ->get()
            ->map(fn ($r) => [
                'id' => (int) $r->id,
                'pm' => (int) $r->pm,
                'd' => (int) $r->d,
                'ta' => $r->ta,
                'sem' => $r->sem,
                'kat' => $r->kat,
                'nama' => $r->nama,
                'st' => $r->st,
                // Wajib diubah ke angka. Kolom decimal terbaca sebagai teks ("165000.00"),
                // dan di JavaScript 0 + "165000.00" malah menjadi teks "0165000.00".
                'est' => (float) ($r->est ?? 0),
                'ok' => (float) ($r->ok ?? 0),
            ]);

        // ---------- T: fakta_tindak_lanjut (dipakai SI S4) ----------
        $tindakLanjut = $olap->table('fakta_tindak_lanjut as f')
            ->join('dim_waktu as w', 'w.waktu_key', '=', 'f.waktu_mulai_key')
            ->join('dim_barang as b', 'b.barang_key', '=', 'f.barang_key')
            ->join('dim_status_tindakan as s', 's.status_tindakan_key', '=', 'f.status_tindakan_key')
            ->select([
                'f.penugasan_id as id',
                'f.waktu_mulai_key as d',
                'w.tahun_ajaran as ta',
                'w.semester as sem',
                'b.kategori as kat',
                'b.nama_barang as nama',
                's.status_tindakan as st',
                's.hasil_konfirmasi as hk',
                'f.flag_masih_bermasalah as flag',
            ])
            ->orderBy('f.penugasan_id')
            ->get()
            ->map(fn ($r) => [
                'id' => (int) $r->id,
                'd' => (int) $r->d,
                'ta' => $r->ta,
                'sem' => $r->sem,
                'kat' => $r->kat,
                'nama' => $r->nama,
                'st' => $r->st,
                'hk' => $r->hk,
                'flag' => (int) $r->flag,
            ]);

        return view('rekapitulasi.index', [
            'pengguna' => $pengguna,
            'dataDw' => [
                'L' => $laporan,
                'P' => $pengajuan,
                'T' => $tindakLanjut,
            ],
        ]);
    }
}
