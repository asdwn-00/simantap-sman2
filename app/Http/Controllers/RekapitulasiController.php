<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Dashboard OLAP Koordinator Sarpras, membaca dw_simantap_olap lewat koneksi 'olap'.
 */
class RekapitulasiController extends Controller
{
    public function index()
    {
        $pengguna = Auth::guard('pengguna')->user();

        abort_unless($pengguna->isKoordinator(), 403);

        $olap = DB::connection('olap');

        // fakta_laporan (S1, S2)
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
                'jam' => $r->jam === null ? null : (float) $r->jam,
            ]);

        // fakta_pengajuan_dana (S3)
        $pengajuan = $olap->table('fakta_pengajuan_dana as f')
            ->join('dim_waktu as w', 'w.waktu_key', '=', 'f.waktu_pengajuan_key')
            ->join('dim_barang as b', 'b.barang_key', '=', 'f.barang_key')
            ->join('dim_status_pengajuan as s', 's.status_pengajuan_key', '=', 'f.status_pengajuan_key')
            ->select([
                'f.pengajuan_id as id',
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
                // kolom decimal terbaca sebagai string
                'est' => (float) ($r->est ?? 0),
                'ok' => (float) ($r->ok ?? 0),
            ]);

        // fakta_tindak_lanjut (S4)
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
