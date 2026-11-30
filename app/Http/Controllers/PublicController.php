<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\Pengaturan;
use App\Models\PermohonanSurat;
use App\Models\TtdDigital;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $beritaTerbaru = Berita::where('status', 'publish')
            ->whereNotNull('slug')
            ->where('slug', '!=', '')
            ->orderBy('tanggal_publish', 'desc')
            ->take(4)
            ->get();

        $fotoLurah  = Pengaturan::getValue('foto_lurah');
        $namaLurah  = Pengaturan::getValue('nama_lurah', 'Jupran, SE, MM');
        $jabatLurah = Pengaturan::getValue('jabat_lurah', 'Kepala Kelurahan Teritih');

        return view('home', compact('beritaTerbaru', 'fotoLurah', 'namaLurah', 'jabatLurah'));
    }

    public function demografi()
    {
        $statistik       = \App\Models\StatistikDemografi::withPendudukOverride();
        $fasilitasLokasi = \App\Http\Controllers\Admin\PengaturanController::getFasilitasLokasi();
        $fasKategori     = \App\Http\Controllers\Admin\PengaturanController::getFasKategori();
        $batasWilayah    = \App\Http\Controllers\Admin\PengaturanController::getBatasWilayah();

        return response()
            ->view('informasi', compact(
                'statistik', 'fasilitasLokasi', 'fasKategori', 'batasWilayah'
            ))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function berita(Request $request)
    {
        $query = Berita::where('status', 'publish')
            ->whereNotNull('slug')
            ->where('slug', '!=', '')
            ->orderBy('tanggal_publish', 'desc');

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($qb) use ($q) {
                $qb->where('judul', 'like', "%{$q}%")
                    ->orWhere('isi', 'like', "%{$q}%");
            });
        }

        $totalBerita    = (clone $query)->count();
        $beritaList     = $query->paginate(12);
        $beritaFeatured = $beritaList->first();
        $beritaGrid     = $beritaList;

        return view('informasi-berita', compact(
            'beritaFeatured',
            'beritaGrid',
            'beritaList',
            'totalBerita'
        ));
    }

    public function detailBerita($slug)
    {
        $berita = Berita::where('slug', $slug)
            ->where('status', 'publish')
            ->firstOrFail();

        $berita->increment('views');

        $beritaLainnya = Berita::where('status', 'publish')
            ->whereNotNull('slug')
            ->where('slug', '!=', '')
            ->where('id_berita', '!=', $berita->id_berita)
            ->orderBy('tanggal_publish', 'desc')
            ->take(4)
            ->get();

        return view('berita-detail', compact('berita', 'beritaLainnya'));
    }

    public function verifikasiSurat($nomor)
    {
        $nomor = urldecode($nomor);

        $permohonan = PermohonanSurat::with(['jenisSurat', 'approval', 'user'])
            ->where('nomor_surat', $nomor)
            ->first();

        // Fallback jika ada perbedaan spasi
        if (!$permohonan) {
            $permohonan = PermohonanSurat::with(['jenisSurat', 'approval', 'user'])
                ->whereRaw("REPLACE(nomor_surat, ' ', '') = ?", [str_replace(' ', '', $nomor)])
                ->first();
        }

        // Ambil TTD digital yang aktif sebagai sumber utama penandatangan
        $ttdAktif   = TtdDigital::where('is_aktif', true)->first();

        // Gunakan nama & jabatan dari TTD aktif jika ada, fallback ke pengaturan
        $namaLurah  = $ttdAktif?->nama  ?? Pengaturan::getValue('nama_lurah', 'Jupran, SE, MM');
        $jabatLurah = $ttdAktif?->jabatan ?? Pengaturan::getValue('jabat_lurah', 'Kepala Kelurahan Teritih');

        return view('verifikasi-surat', compact('permohonan', 'nomor', 'namaLurah', 'jabatLurah', 'ttdAktif'));
    }
}
