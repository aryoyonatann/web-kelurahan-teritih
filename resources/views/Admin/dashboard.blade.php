@extends('Admin.layouts.app')

@section('title', 'Dashboard')

@push('styles')<style>
:root {
    --blue:#1c64f2; --blue-dk:#1a56db; --blue-lt:#eff6ff;
    --navy:#0f172a; --slate:#334155; --muted:#64748b;
    --border:#e2e8f0; --bg:#f1f5f9;
    --green:#10b981; --orange:#f59e0b; --red:#ef4444; --purple:#8b5cf6; --yellow:#eab308;
}
body { font-family:'Plus Jakarta Sans',sans-serif; background:var(--bg); color:var(--navy); font-size:14px; }

/* PAGE */
.page-wrapper { padding: 20px 16px 40px; }
@media(min-width:768px){ .page-wrapper{ padding:28px 28px 48px; } }

.page-title    { font-size:20px; font-weight:800; color:var(--navy); }
.page-subtitle { font-size:13px; color:var(--muted); margin-top:2px; }
@media(min-width:576px){ .page-title{ font-size:22px; } }

/* STAT CARDS */
.stat-card {
    background:white; border-radius:12px; border:1px solid var(--border);
    padding:16px 18px;
    display:flex; align-items:flex-start; justify-content:space-between;
    transition:box-shadow .2s; height:100%;
}
.stat-card:hover { box-shadow:0 6px 20px rgba(0,0,0,.08); }
.stat-label { font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:var(--muted); margin-bottom:4px; }
.stat-value { font-size:26px; font-weight:800; color:var(--navy); line-height:1.1; }
@media(min-width:768px){ .stat-value{ font-size:28px; } }
.stat-sub { font-size:11px; margin-top:6px; display:flex; align-items:center; gap:4px; }
.stat-sub.up     { color:var(--green); }
.stat-sub.warn   { color:var(--orange); }
.stat-sub.info   { color:var(--blue); }
.stat-sub.danger { color:var(--red); }
.stat-icon {
    width:42px; height:42px; border-radius:10px;
    display:flex; align-items:center; justify-content:center;
    font-size:20px; flex-shrink:0;
}
@media(min-width:768px){ .stat-icon{ width:46px; height:46px; font-size:22px; } }
.icon-blue   { background:#eff6ff; color:var(--blue); }
.icon-orange { background:#fffbeb; color:var(--orange); }
.icon-green  { background:#ecfdf5; color:var(--green); }
.icon-red    { background:#fef2f2; color:var(--red); }
.icon-purple { background:#f5f3ff; color:var(--purple); }
.icon-teal   { background:#f0fdfa; color:#0d9488; }

/* QUICK MENU */
.quick-card {
    background:white; border-radius:12px; border:1px solid var(--border);
    padding:14px 10px; text-align:center; text-decoration:none;
    color:var(--navy); display:flex; flex-direction:column;
    align-items:center; justify-content:center;
    transition:all .2s; height:100%;
}
.quick-card:hover { box-shadow:0 6px 20px rgba(0,0,0,.09); transform:translateY(-2px); color:var(--blue); }
.quick-icon {
    width:44px; height:44px; border-radius:11px;
    display:flex; align-items:center; justify-content:center;
    font-size:20px; margin:0 auto 8px;
}
@media(min-width:576px){ .quick-icon{ width:48px; height:48px; font-size:22px; } }
.quick-title { font-size:12px; font-weight:700; margin-bottom:2px; }
.quick-desc  { font-size:11px; color:var(--muted); display:none; }
@media(min-width:576px){ .quick-desc{ display:block; } }

/* DASH CARD */
.dash-card { background:white; border-radius:12px; border:1px solid var(--border); overflow:hidden; display:flex; flex-direction:column; }
.dash-card-header {
    display:flex; align-items:center; justify-content:space-between;
    padding:12px 16px; border-bottom:1px solid var(--border); gap:8px;
}
@media(min-width:576px){ .dash-card-header{ padding:14px 18px; } }
.dash-card-title { font-size:13px; font-weight:700; color:var(--navy); display:flex; align-items:center; gap:7px; }
.dash-card-title i { color:var(--blue); font-size:15px; }
.dash-card-body { padding:4px 16px 6px; flex:1 1 auto; }
@media(min-width:576px){ .dash-card-body{ padding:6px 18px; } }

.btn-card-add {
    display:inline-flex; align-items:center; gap:4px;
    padding:5px 10px; border-radius:6px; font-size:11px; font-weight:600;
    background:var(--blue); color:white; border:none; cursor:pointer;
    text-decoration:none; transition:background .18s; white-space:nowrap;
}
.btn-card-add:hover { background:var(--blue-dk); color:white; }
.btn-card-link {
    display:inline-flex; align-items:center; gap:4px;
    padding:5px 10px; border-radius:6px; font-size:11px; font-weight:600;
    background:var(--blue-lt); color:var(--blue); border:none; cursor:pointer;
    text-decoration:none; transition:background .18s; white-space:nowrap;
}
.btn-card-link:hover { background:#eff6ff; }

/* BERITA */
.berita-item { display:flex; align-items:center; gap:14px; padding:16px 0; border-bottom:1px solid var(--border); }
.berita-item:last-child { border-bottom:none; }
.berita-thumb {
    width:60px; height:48px; border-radius:9px;
    background:var(--bg); flex-shrink:0;
    display:flex; align-items:center; justify-content:center;
    color:var(--muted); font-size:22px; overflow:hidden;
}
@media(min-width:576px){ .berita-thumb{ width:76px; height:60px; } }
.berita-thumb img { width:100%; height:100%; object-fit:cover; }
.berita-title { font-size:13px; font-weight:600; color:var(--navy); overflow:hidden; text-overflow:ellipsis; white-space:nowrap; max-width:180px; }
@media(min-width:576px){ .berita-title{ font-size:15px; max-width:none; } }
.berita-meta { font-size:12px; color:var(--muted); margin-top:5px; }

.action-icon-btn {
    width:32px; height:32px; border-radius:7px;
    border:1px solid var(--border); background:white;
    cursor:pointer; display:inline-flex; align-items:center; justify-content:center;
    font-size:13px; color:var(--muted); text-decoration:none; transition:all .18s;
}
.action-icon-btn.edit:hover { background:var(--blue-lt); color:var(--blue); border-color:#93c5fd; }

.btn-detail-act {
    display:inline-flex; align-items:center; gap:5px;
    padding:6px 14px; border-radius:7px; font-size:12px; font-weight:600;
    background:var(--blue-lt); color:var(--blue);
    border:1px solid #bfdbfe; text-decoration:none; transition:all .18s;
    white-space:nowrap;
}
.btn-detail-act:hover {
    background:var(--blue); color:white; border-color:var(--blue-dk);
    transform:translateY(-1px); box-shadow:0 2px 6px rgba(28,100,242,.2);
}
.btn-detail-act i { font-size:13px; }

.card-more-link {
    display:block; text-align:center; padding:10px;
    font-size:12px; font-weight:600; color:var(--blue);
    border-top:1px solid var(--border); text-decoration:none; transition:background .18s;
}
.card-more-link:hover { background:var(--blue-lt); }

#dash-notif-list { max-height:340px; overflow-y:auto; }

/* BADGES */
.bdg { display:inline-flex; align-items:center; padding:2px 8px; border-radius:20px; font-size:10px; font-weight:600; }
.bdg-published  { background:#ecfdf5; color:var(--green); }
.bdg-draft      { background:#fffbeb; color:var(--orange); }
.bdg-pending    { background:#eff6ff; color:var(--blue); }
.bdg-approved   { background:#ecfdf5; color:var(--green); }
.bdg-rejected   { background:#fef2f2; color:var(--red); }

/* AKTIVITAS TABLE */
.aktivitas-tbl { width:100%; border-collapse:collapse; font-size:13px; }
.aktivitas-tbl th {
    padding:9px 16px; text-align:left; font-size:10px; font-weight:700;
    text-transform:uppercase; letter-spacing:.05em;
    color:var(--muted); border-bottom:1px solid var(--border); background:#f8fafc;
    white-space:nowrap;
}
.aktivitas-tbl td { padding:11px 16px; border-bottom:1px solid var(--border); color:var(--slate); vertical-align:middle; }
.aktivitas-tbl tbody tr:last-child td { border-bottom:none; }
.aktivitas-tbl tbody tr:hover td { background:#f8fafc; }
.user-cell { display:flex; align-items:center; gap:8px; }
.user-av {
    width:32px; height:32px; border-radius:8px;
    color:white; font-size:11px; font-weight:700;
    display:flex; align-items:center; justify-content:center; flex-shrink:0;
}
.user-av.blue   { background:linear-gradient(135deg,var(--blue),#60a5fa); }
.user-av.green  { background:linear-gradient(135deg,var(--green),#6ee7b7); }
.user-av.purple { background:linear-gradient(135deg,var(--purple),#c4b5fd); }
.user-av.orange { background:linear-gradient(135deg,var(--orange),#fcd34d); }
.user-nm  { font-weight:600; color:var(--navy); font-size:13px; line-height:1.2; }
.user-nik { font-size:11px; color:var(--muted); }

/* JAM OPERASIONAL */
.jam-body { padding:6px 16px 14px; flex:1 1 auto; display:flex; flex-direction:column; }
.jam-row {
    display:flex; justify-content:space-between; align-items:center;
    padding:9px 0; border-bottom:1px dashed var(--border); font-size:13px;
}
.jam-row:last-child { border-bottom:none; }
.jam-day  { font-weight:600; color:var(--navy); }
.jam-time { color:var(--slate); font-size:12px; }
.bdg-closed { display:inline-flex; padding:2px 9px; border-radius:20px; font-size:10px; font-weight:600; background:#fef2f2; color:var(--red); }
#status-kantor { margin-top:auto; }

/* HERO BANNER */
.dash-hero {
    background:linear-gradient(135deg,#0d1b3e 0%,var(--blue) 50%,#60a5fa 100%);
    border-radius:14px; padding:20px; margin-bottom:20px;
    position:relative; overflow:hidden;
    display:flex; align-items:center; justify-content:space-between; gap:12px;
}
.dash-hero::before {
    content:''; position:absolute; right:-30px; top:-30px;
    width:160px; height:160px; border-radius:50%;
    border:30px solid rgba(255,255,255,.06);
}
.dash-hero-title { font-size:17px; font-weight:800; color:white; margin-bottom:2px; }
@media(min-width:576px){ .dash-hero-title{ font-size:20px; } }
.dash-hero-sub   { font-size:12px; color:rgba(255,255,255,.75); }
.dash-hero-date  {
    background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.25);
    border-radius:8px; padding:6px 12px; font-size:12px; font-weight:600;
    color:white; white-space:nowrap; display:flex; align-items:center; gap:6px;
    cursor:pointer; transition:background .18s; user-select:none;
}
.dash-hero-date:hover { background:rgba(255,255,255,.25); }

/* MODAL PERMOHONAN PER BULAN */
.month-modal-overlay {
    position:fixed; inset:0; z-index:9999;
    background:rgba(15,23,42,.5); backdrop-filter:blur(4px);
    display:flex; align-items:center; justify-content:center;
    padding:16px; opacity:0; pointer-events:none; transition:opacity .2s;
}
.month-modal-overlay.show { opacity:1; pointer-events:all; }
.month-modal {
    background:white; border-radius:16px; width:100%; max-width:700px;
    max-height:90vh; display:flex; flex-direction:column;
    box-shadow:0 24px 64px rgba(0,0,0,.2);
    transform:translateY(16px) scale(.97); transition:transform .25s;
}
.month-modal-overlay.show .month-modal { transform:translateY(0) scale(1); }
.month-modal-header {
    display:flex; align-items:center; justify-content:space-between;
    padding:18px 20px; border-bottom:1px solid var(--border); flex-shrink:0;
}
.month-modal-title { font-size:15px; font-weight:800; color:var(--navy); display:flex; align-items:center; gap:8px; }
.month-modal-title i { color:var(--blue); }
.month-modal-close {
    width:32px; height:32px; border-radius:8px; border:1px solid var(--border);
    background:white; cursor:pointer; display:flex; align-items:center; justify-content:center;
    color:var(--muted); font-size:16px; transition:all .18s;
}
.month-modal-close:hover { background:#fef2f2; color:var(--red); border-color:#fecaca; }
.month-modal-filter {
    display:flex; align-items:center; gap:10px; padding:14px 20px;
    border-bottom:1px solid var(--border); flex-shrink:0; flex-wrap:wrap;
}
.month-modal-filter label { font-size:12px; font-weight:600; color:var(--navy); }
.month-select {
    padding:7px 12px; border-radius:8px; border:1.5px solid var(--border);
    font-size:13px; font-family:inherit; color:var(--navy);
    background:white; outline:none; cursor:pointer; transition:border-color .18s;
}
.month-select:focus { border-color:var(--blue); }
.btn-filter-apply {
    padding:7px 16px; border-radius:8px; border:none;
    background:var(--blue); color:white; font-size:13px; font-weight:600;
    cursor:pointer; transition:background .18s; font-family:inherit;
    display:flex; align-items:center; gap:6px;
}
.btn-filter-apply:hover { background:var(--blue-dk); }
.btn-print-apply {
    padding:7px 16px; border-radius:8px; border:1.5px solid var(--border);
    background:white; color:var(--navy); font-size:13px; font-weight:600;
    cursor:pointer; transition:all .18s; font-family:inherit;
    display:flex; align-items:center; gap:6px;
}
.btn-print-apply:first-of-type { margin-left:auto; }
.btn-print-apply:hover:not(:disabled) { background:#f8fafc; border-color:#cbd5e1; }
.btn-print-apply:disabled { opacity:.5; cursor:not-allowed; }
.month-modal-body { overflow-y:auto; flex:1; padding:0; }
.month-summary {
    display:flex; gap:10px; padding:14px 20px; flex-wrap:wrap;
    background:#f8fafc; border-bottom:1px solid var(--border);
}
.month-sum-item {
    flex:1; min-width:80px; background:white; border-radius:9px;
    border:1px solid var(--border); padding:10px 14px; text-align:center;
}
.month-sum-val  { font-size:20px; font-weight:800; color:var(--navy); }
.month-sum-lbl  { font-size:10px; font-weight:600; color:var(--muted); text-transform:uppercase; margin-top:2px; }
.month-tbl { width:100%; border-collapse:collapse; font-size:13px; }
.month-tbl th {
    padding:9px 16px; text-align:left; font-size:10px; font-weight:700;
    text-transform:uppercase; letter-spacing:.05em;
    color:var(--muted); border-bottom:1px solid var(--border); background:#f8fafc;
    white-space:nowrap; position:sticky; top:0;
}
.month-tbl td { padding:10px 16px; border-bottom:1px solid var(--border); color:var(--slate); vertical-align:middle; }
.month-tbl tbody tr:last-child td { border-bottom:none; }
.month-tbl tbody tr:hover td { background:#f8fafc; }
.month-empty { padding:48px 20px; text-align:center; color:var(--muted); font-size:13px; }
.month-empty i { font-size:36px; display:block; margin-bottom:10px; color:#e2e8f0; }
</style>
@endpush

@section('content')

@include('Admin.partials.header')

<div class="page-wrapper">

    <div class="dash-hero mb-4">
        <div style="position:relative;z-index:1">
            <div class="dash-hero-title">Dashboard Admin</div>
            <div class="dash-hero-sub">Kelurahan Teritih — Ringkasan aktivitas hari ini</div>
        </div>
        <div class="dash-hero-date" id="btn-open-month-modal" style="position:relative;z-index:1"
             title="Klik untuk lihat data permohonan per bulan">
            <i class="bi bi-calendar3"></i>
            {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
            <i class="bi bi-chevron-down" style="font-size:10px;opacity:.7"></i>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Total Warga</div>
                    <div class="stat-value" id="stat-total-warga">{{ number_format($totalWarga) }}</div>
                    <div class="stat-sub info"><i class="bi bi-people"></i> Terdaftar</div>
                </div>
                <div class="stat-icon icon-blue"><i class="bi bi-people-fill"></i></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Perlu Verifikasi</div>
                    <div class="stat-value" id="stat-perlu-verifikasi">{{ number_format($perluVerifikasi) }}</div>
                    <div class="stat-sub warn" id="stat-perlu-verifikasi-sub">
                        <i class="bi bi-exclamation-circle"></i>
                        <span class="d-none d-sm-inline">{{ $perluVerifikasi > 0 ? 'Segera proses' : 'Sudah beres' }}</span>
                    </div>
                </div>
                <div class="stat-icon icon-orange"><i class="bi bi-clipboard2-check-fill"></i></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Surat Keluar</div>
                    <div class="stat-value" id="stat-surat-keluar">{{ number_format($suratKeluar) }}</div>
                    <div class="stat-sub info"><i class="bi bi-envelope-check"></i> Disetujui</div>
                </div>
                <div class="stat-icon icon-green"><i class="bi bi-envelope-paper-fill"></i></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div>
                    <div class="stat-label">Surat Hari Ini</div>
                    <div class="stat-value" id="stat-surat-hari-ini">{{ number_format($suratHariIni ?? 0) }}</div>
                    <div class="stat-sub" id="stat-surat-hari-ini-sub" class="{{ ($suratHariIni ?? 0) > 0 ? 'up' : 'info' }}">
                        <i class="bi bi-{{ ($suratHariIni ?? 0) > 0 ? 'arrow-up-circle' : 'dash-circle' }}"></i>
                        <span class="d-none d-sm-inline">{{ ($suratHariIni ?? 0) > 0 ? 'Masuk hari ini' : 'Belum ada' }}</span>
                    </div>
                </div>
                <div class="stat-icon icon-teal"><i class="bi bi-file-earmark-text-fill"></i></div>
            </div>
        </div>
    </div>

    <div class="row g-2 g-md-3 mb-4">
        <div class="col-3">
            <a href="{{ route('kelola-akun.index') }}" class="quick-card">
                <div class="quick-icon icon-blue"><i class="bi bi-person-vcard-fill"></i></div>
                <div class="quick-title">Data Warga</div>
                <div class="quick-desc">Kelola Akun Masyarakat</div>
            </a>
        </div>
        <div class="col-3">
            <a href="{{ route('permohonan.index') }}" class="quick-card">
                <div class="quick-icon" style="background:#fffbeb;color:var(--yellow)"><i class="bi bi-shield-check"></i></div>
                <div class="quick-title">Verifikasi</div>
                <div class="quick-desc">Dokumen masuk</div>
            </a>
        </div>
        <div class="col-3">
            <a href="{{ route('berita-admin.index') }}" class="quick-card">
                <div class="quick-icon" style="background:#fff7ed;color:var(--orange)"><i class="bi bi-newspaper"></i></div>
                <div class="quick-title">Berita</div>
                <div class="quick-desc">Kelola konten</div>
            </a>
        </div>
        <div class="col-3">
            <a href="{{ route('admin.statistik.edit') }}" class="quick-card">
                <div class="quick-icon" style="background:#ecfdf5;color:var(--green)"><i class="bi bi-bar-chart-fill"></i></div>
                <div class="quick-title">Statistik</div>
                <div class="quick-desc">Demografi</div>
            </a>
        </div>
    </div>

    <div class="row g-3 mb-3">

        <div class="col-12 col-xl-8">
            <div class="dash-card h-100">
                <div class="dash-card-header">
                    <div class="dash-card-title"><i class="bi bi-newspaper"></i> Manajemen Berita</div>
                    <a href="{{ route('berita-admin.create') }}" class="btn-card-add">
                        <i class="bi bi-plus-lg"></i> <span class="d-none d-sm-inline">Tulis Baru</span>
                    </a>
                </div>
                <div class="dash-card-body">
                    @forelse($beritaTerbaru as $berita)
                    <div class="berita-item">
                        <div class="berita-thumb">
                            @if($berita->gambar)
                                <img src="{{ asset('storage/'.$berita->gambar) }}" alt="">
                            @else
                                <i class="bi bi-image"></i>
                            @endif
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <div class="berita-title">{{ $berita->judul }}</div>
                            <div class="berita-meta d-flex align-items-center gap-2">
                                @if($berita->status == 'publish')
                                    <span class="bdg bdg-published">Terbit</span>
                                @else
                                    <span class="bdg bdg-draft">Draft</span>
                                @endif
                                <span class="d-none d-sm-inline">
                                    {{ $berita->tanggal_publish ? \Carbon\Carbon::parse($berita->tanggal_publish)->format('d M Y') : 'Belum terbit' }}
                                </span>
                            </div>
                        </div>
                        <div class="d-flex gap-1 flex-shrink-0">
                            <a href="{{ route('berita-admin.edit', $berita->id_berita) }}" class="action-icon-btn edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </div>
                    </div>
                    @empty
                    <div style="text-align:center;padding:24px;color:var(--muted);font-size:13px;">
                        <i class="bi bi-newspaper" style="font-size:28px;display:block;margin-bottom:8px;color:var(--border)"></i>
                        Belum ada berita. <a href="{{ route('berita-admin.create') }}" style="color:var(--blue)">Tulis sekarang</a>
                    </div>
                    @endforelse
                </div>
                <a href="{{ route('berita-admin.index') }}" class="card-more-link">Kelola Semua Berita →</a>
            </div>
        </div>

        <div class="col-12 col-xl-4 d-flex flex-column gap-3">

            <div class="dash-card">
                <div class="dash-card-header">
                    <div class="dash-card-title">
                        <i class="bi bi-bell-fill"></i> Pemberitahuan
                        <span id="dash-notif-count"
                              style="font-size:11px;font-weight:600;background:#eff6ff;color:#1c64f2;border-radius:20px;padding:2px 8px;display:none"></span>
                    </div>
                </div>
                <div id="dash-notif-list" style="padding:4px 0">
                    <div style="padding:24px 18px;text-align:center;color:#94a3b8;font-size:13px">
                        <i class="bi bi-arrow-clockwise" style="font-size:20px;display:block;margin-bottom:6px"></i>
                        Memuat...
                    </div>
                </div>
                <a href="{{ route('permohonan.index') }}" class="card-more-link">Lihat semua permohonan →</a>
            </div>

            <div class="dash-card flex-grow-1">
                <div class="dash-card-header">
                    <div class="dash-card-title"><i class="bi bi-clock-fill"></i> Jam Operasional</div>
                </div>
                <div class="jam-body">
                    <div class="jam-row" id="row-senin-kamis">
                        <span class="jam-day">Senin – Kamis</span>
                        <span class="jam-time">07.30 – 16.00</span>
                    </div>
                    <div class="jam-row" id="row-jumat">
                        <span class="jam-day">Jumat</span>
                        <span class="jam-time">07.30 – 16.30</span>
                    </div>
                    <div class="jam-row" id="row-sabtu-minggu">
                        <span class="jam-day">Sabtu – Minggu</span>
                        <span class="bdg-closed">Tutup</span>
                    </div>
                    <div id="status-kantor"
                         style="border-radius:8px;padding:9px 12px;font-size:12px;display:flex;align-items:center;gap:6px;"></div>
                </div>
            </div>

        </div>
    </div>

    <div class="row g-3">
        <div class="col-12">
            <div class="dash-card">
                <div class="dash-card-header">
                    <div class="dash-card-title"><i class="bi bi-activity"></i> Aktivitas Terbaru</div>
                    <a href="{{ route('permohonan.index') }}" class="btn-card-link">
                        <i class="bi bi-arrow-right-short"></i> Lihat Semua
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="aktivitas-tbl" id="aktivitas-tbl-body-wrap">
                        <thead>
                            <tr>
                                <th>NAMA PEMOHON</th>
                                <th>NIK</th>
                                <th>JENIS LAYANAN</th>
                                <th>STATUS</th>
                                <th>TANGGAL</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody id="aktivitas-tbody">
                            @forelse($permohonanTerbaru as $p)
                            @php
                                $namaPemohon = $p->nama_pemohon ?? $p->user->nama ?? 'U';
                                $initials    = collect(explode(' ', $namaPemohon))->map(fn($w) => strtoupper(substr($w,0,1)))->take(2)->join('');
                                $colors      = ['blue','green','purple','orange'];
                                $color       = $colors[$loop->index % count($colors)];
                                $status      = optional($p->approval)->status ?? 'pending';
                            @endphp
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div class="user-av {{ $color }}">{{ $initials }}</div>
                                        <div class="user-nm">{{ $namaPemohon }}</div>
                                    </div>
                                </td>
                                <td>
                                    <span class="user-nik">{{ $p->nik_pemohon ?? $p->user->nik ?? '-' }}</span>
                                </td>
                                <td>{{ $p->jenisSurat->nama_surat ?? '-' }}</td>
                                <td>
                                    @if($status === 'disetujui')
                                        <span class="bdg bdg-approved">Disetujui</span>
                                    @elseif($status === 'ditolak')
                                        <span class="bdg bdg-rejected">Ditolak</span>
                                    @else
                                        <span class="bdg bdg-pending">Pending</span>
                                    @endif
                                </td>
                                <td style="font-size:12px;color:var(--muted);white-space:nowrap">
                                    {{ \Carbon\Carbon::parse($p->tanggal_pengajuan)->format('d M Y') }}
                                </td>
                                <td>
                                    <a href="{{ route('permohonan.show', $p->id_permohonan) }}"
                                       class="btn-detail-act" title="Lihat detail">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" style="text-align:center;padding:32px;color:var(--muted);font-size:13px;">
                                    <i class="bi bi-inbox" style="font-size:28px;display:block;margin-bottom:8px;color:var(--border)"></i>
                                    Belum ada permohonan masuk.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="month-modal-overlay" id="monthModalOverlay">
    <div class="month-modal">
        <div class="month-modal-header">
            <div class="month-modal-title">
                <i class="bi bi-calendar3"></i> Data Permohonan per Bulan
            </div>
            <button class="month-modal-close" id="btnCloseMonthModal">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="month-modal-filter">
            <label>Bulan:</label>
            <select class="month-select" id="selectBulan">
                @php $bulanList = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember']; @endphp
                @foreach($bulanList as $i => $bln)
                    <option value="{{ $i+1 }}" {{ ($i+1) == $defaultBulan ? 'selected' : '' }}>{{ $bln }}</option>
                @endforeach
            </select>
            <label>Tahun:</label>
            <select class="month-select" id="selectTahun">
                @for($y = now()->year; $y >= min(now()->year - 4, $defaultTahun); $y--)
                    <option value="{{ $y }}" {{ $y == $defaultTahun ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <button class="btn-filter-apply" id="btnApplyFilter">
                <i class="bi bi-search"></i> Tampilkan
            </button>
            <button class="btn-print-apply" id="btnPrintRekap" disabled>
                <i class="bi bi-printer"></i> Cetak / Rekap
            </button>
            <button class="btn-print-apply" id="btnExcelRekap" disabled style="margin-left:0">
                <i class="bi bi-file-earmark-excel" style="color:#16a34a"></i> Unduh Excel
            </button>
        </div>
        <div class="month-modal-body" id="monthModalBody">
            <div style="padding:48px 20px;text-align:center;color:#94a3b8;font-size:13px;">
                <i class="bi bi-calendar3" style="font-size:36px;display:block;margin-bottom:10px;color:#e2e8f0"></i>
                Pilih bulan dan tahun lalu klik Tampilkan
            </div>
        </div>
    </div>
</div>

@include('Admin.partials.footer')

@endsection



@push('scripts')
<script>
// ── Utility global ──────────────────────────────────────────────────────────
function escHtml(s) {
    return String(s ?? '').replace(/[&<>"']/g, function (c) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
}

// ── Status Kantor ────────────────────────────────────────────────────────────
(function () {
    function update() {
        var now  = new Date(new Date().toLocaleString('en-US', { timeZone: 'Asia/Jakarta' }));
        var day  = now.getDay();
        var time = now.getHours() + now.getMinutes() / 60;
        var buka = false;

        document.querySelectorAll('.jam-row').forEach(function (r) { r.style.background = ''; });

        if (day >= 1 && day <= 4) {
            document.getElementById('row-senin-kamis').style.background = '#f0f9ff';
            buka = time >= 8 && time < 15;
        } else if (day === 5) {
            document.getElementById('row-jumat').style.background = '#f0f9ff';
            buka = time >= 8 && time < 11.5;
        } else {
            document.getElementById('row-sabtu-minggu').style.background = '#fef2f2';
        }

        var el = document.getElementById('status-kantor');
        if (buka) {
            el.style.cssText = 'background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;margin-top:12px;border-radius:8px;padding:9px 12px;font-size:12px;display:flex;align-items:center;gap:6px';
            el.innerHTML = '<i class="bi bi-circle-fill" style="font-size:8px;color:#16a34a"></i> Kantor sedang <strong style="margin-left:3px">Buka</strong>';
        } else {
            el.style.cssText = 'background:#fef2f2;border:1px solid #fecaca;color:#991b1b;margin-top:12px;border-radius:8px;padding:9px 12px;font-size:12px;display:flex;align-items:center;gap:6px';
            var msg = (day === 6 || day === 0) ? 'Libur akhir pekan' : 'Di luar jam operasional';
            el.innerHTML = '<i class="bi bi-circle-fill" style="font-size:8px;color:#ef4444"></i> Kantor sedang <strong style="margin-left:3px">Tutup</strong> &mdash; ' + msg;
        }
    }
    update();
    setInterval(update, 60000);
})();

// ── Notifikasi sidebar ───────────────────────────────────────────────────────
(function () {
    var API   = '{{ route("admin.notifikasi") }}';
    var panel = document.getElementById('dash-notif-list');
    var pill  = document.getElementById('dash-notif-count');

    function load() {
        fetch(API, { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                var items = data.items || [];
                var count = data.count || 0;

                pill.style.display = count > 0 ? '' : 'none';
                if (count > 0) pill.textContent = count + ' baru';

                if (!items.length) {
                    panel.innerHTML = '<div style="padding:20px 18px;text-align:center;color:#94a3b8;font-size:13px">'
                        + '<i class="bi bi-bell-slash" style="font-size:22px;display:block;margin-bottom:6px;color:#e2e8f0"></i>'
                        + 'Tidak ada notifikasi baru</div>';
                    return;
                }

                panel.innerHTML = items.slice(0, 5).map(function (n) {
                    return '<a href="' + escHtml(n.url) + '"'
                        + ' style="display:flex;gap:10px;align-items:flex-start;padding:10px 16px;border-bottom:1px dashed #e2e8f0;text-decoration:none;color:inherit;transition:background .15s"'
                        + ' onmouseover="this.style.background=\'#f8fafc\'" onmouseout="this.style.background=\'\'">'
                        + '<div style="width:8px;height:8px;border-radius:50%;background:#1c64f2;margin-top:5px;flex-shrink:0"></div>'
                        + '<div style="flex:1">'
                        + '<div style="font-size:12px;color:#334155;line-height:1.5">' + escHtml(n.message) + '</div>'
                        + '<div style="font-size:11px;color:#94a3b8;margin-top:2px">'
                        + '<i class="bi bi-clock" style="font-size:10px"></i> ' + escHtml(n.time)
                        + '</div></div></a>';
                }).join('');
            })
            .catch(function () {
                panel.innerHTML = '<div style="padding:16px;font-size:12px;color:#94a3b8">Gagal memuat notifikasi.</div>';
            });
    }

    load();
    setInterval(load, 30000);
})();

// ── Modal Data Permohonan per Bulan ─────────────────────────────────────────
(function () {
    var overlay  = document.getElementById('monthModalOverlay');
    var btnOpen  = document.getElementById('btn-open-month-modal');
    var btnClose = document.getElementById('btnCloseMonthModal');
    var btnApply = document.getElementById('btnApplyFilter');
    var btnPrint = document.getElementById('btnPrintRekap');
    var btnExcel = document.getElementById('btnExcelRekap');
    var body     = document.getElementById('monthModalBody');
    var selBulan = document.getElementById('selectBulan');
    var selTahun = document.getElementById('selectTahun');

    var BULAN = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    // State fetch terakhir — dipakai tombol Cetak & Excel
    var lastResult = null;
    var lastBulan  = null;
    var lastTahun  = null;

    // Buka / tutup modal
    function openModal()  { overlay.classList.add('show');    document.body.style.overflow = 'hidden'; }
    function closeModal() { overlay.classList.remove('show'); document.body.style.overflow = '';       }

    btnOpen.addEventListener('click', openModal);
    btnClose.addEventListener('click', closeModal);
    overlay.addEventListener('click', function (e) { if (e.target === overlay) closeModal(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeModal(); });

    // Badge status berwarna
    function statusBadge(s) {
        var map = {
            disetujui:    '<span class="bdg bdg-approved">Disetujui</span>',
            ditolak:      '<span class="bdg bdg-rejected">Ditolak</span>',
            siap_diambil: '<span class="bdg" style="background:#eff6ff;color:#1c64f2;border:1px solid #bfdbfe">Siap Diambil</span>',
            selesai:      '<span class="bdg" style="background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0">Selesai</span>',
            diproses:     '<span class="bdg" style="background:#fffbeb;color:#92400e;border:1px solid #fde68a">Diproses</span>',
        };
        return map[s] || '<span class="bdg bdg-pending">Pending</span>';
    }

    // Label teks status (untuk cetak/CSV)
    function statusLabel(s) {
        var map = {
            disetujui: 'Disetujui', ditolak: 'Ditolak',
            siap_diambil: 'Siap Diambil', selesai: 'Selesai', diproses: 'Diproses',
        };
        return map[s] || 'Pending';
    }

    // ── Fetch & render tabel ─────────────────────────────────────────────────
    function loadData() {
        var bulan = selBulan.value;
        var tahun = selTahun.value;

        btnPrint.disabled = true;
        btnExcel.disabled = true;
        body.innerHTML = '<div style="padding:48px 20px;text-align:center;color:#94a3b8;font-size:13px">'
            + '<i class="bi bi-arrow-clockwise" style="font-size:32px;display:block;margin-bottom:10px;color:#e2e8f0"></i>'
            + 'Memuat data...</div>';

        var url = '{{ url("admin/dashboard/permohonan-bulan") }}?bulan=' + bulan + '&tahun=' + tahun;
        var xhr = new XMLHttpRequest();
        xhr.open('GET', url, true);
        xhr.setRequestHeader('Accept', 'application/json');
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.withCredentials = true;

        xhr.onload = function () {
            var ct = xhr.getResponseHeader('Content-Type') || '';

            // Sesi berakhir atau response bukan JSON
            if (xhr.status === 401 || !ct.includes('application/json')) {
                body.innerHTML = '<div class="month-empty" style="padding:36px 20px;text-align:center">'
                    + '<i class="bi bi-lock-fill" style="font-size:32px;display:block;margin-bottom:10px;color:#e2e8f0"></i>'
                    + '<div style="font-size:14px;font-weight:700;color:#64748b;margin-bottom:6px">Sesi telah berakhir</div>'
                    + '<a href="{{ route("admin.login") }}" style="display:inline-flex;align-items:center;gap:5px;padding:8px 18px;background:#1c64f2;color:white;border-radius:8px;font-size:13px;font-weight:600;text-decoration:none">'
                    + '<i class="bi bi-box-arrow-in-right"></i> Login Ulang</a></div>';
                return;
            }

            var data;
            try {
                data = JSON.parse(xhr.responseText);
            } catch (e) {
                body.innerHTML = '<div class="month-empty"><i class="bi bi-exclamation-circle"></i> Gagal memproses data dari server.</div>';
                return;
            }

            var items  = data.data      || [];
            var total  = data.total     || 0;
            var setuju = data.disetujui || 0;
            var tolak  = data.ditolak   || 0;
            var pend   = data.pending   || 0;

            lastResult = data;
            lastBulan  = bulan;
            lastTahun  = tahun;
            btnPrint.disabled = items.length === 0;
            btnExcel.disabled = items.length === 0;

            // Ringkasan angka
            var html = '<div class="month-summary">'
                + '<div class="month-sum-item"><div class="month-sum-val">' + total + '</div><div class="month-sum-lbl">Total</div></div>'
                + '<div class="month-sum-item" style="border-color:#bbf7d0"><div class="month-sum-val" style="color:var(--green)">' + setuju + '</div><div class="month-sum-lbl">Disetujui</div></div>'
                + '<div class="month-sum-item" style="border-color:#fecaca"><div class="month-sum-val" style="color:var(--red)">'   + tolak  + '</div><div class="month-sum-lbl">Ditolak</div></div>'
                + '<div class="month-sum-item" style="border-color:#bfdbfe"><div class="month-sum-val" style="color:var(--blue)">'  + pend   + '</div><div class="month-sum-lbl">Pending</div></div>'
                + '</div>';

            if (!items.length) {
                html += '<div class="month-empty"><i class="bi bi-inbox"></i>Tidak ada permohonan di '
                    + BULAN[parseInt(bulan, 10)] + ' ' + tahun + '</div>';
            } else {
                html += '<div class="table-responsive"><table class="month-tbl">'
                    + '<thead><tr>'
                    + '<th>NO</th><th>NAMA PEMOHON</th><th>JENIS SURAT</th><th>TANGGAL</th><th>STATUS</th>'
                    + '</tr></thead><tbody>';

                items.forEach(function (p, i) {
                    html += '<tr>'
                        + '<td style="color:var(--muted);font-size:12px">' + (i + 1) + '</td>'
                        + '<td>'
                        +   '<div style="font-weight:600;color:var(--navy);font-size:13px">' + escHtml(p.nama_pemohon || '-') + '</div>'
                        +   '<div style="font-size:11px;color:var(--muted)">NIK: ' + escHtml(p.nik_pemohon || '-') + '</div>'
                        + '</td>'
                        + '<td style="font-size:12px">' + escHtml(p.jenis_surat || '-') + '</td>'
                        + '<td style="font-size:12px;color:var(--muted)">' + escHtml(p.tanggal || '-') + '</td>'
                        + '<td>' + statusBadge(p.status) + '</td>'
                        + '</tr>';
                });

                html += '</tbody></table></div>';
            }

            body.innerHTML = html;
        };

        xhr.onerror = function () {
            body.innerHTML = '<div class="month-empty"><i class="bi bi-wifi-off"></i>Tidak dapat terhubung ke server.</div>';
            btnPrint.disabled = true;
            btnExcel.disabled = true;
        };

        xhr.send();
    }

    // ── Cetak rekap ──────────────────────────────────────────────────────────
    function cetakRekap() {
        if (!lastResult || !lastResult.data || !lastResult.data.length) return;

        var items        = lastResult.data;
        var periode      = BULAN[parseInt(lastBulan, 10)] + ' ' + lastTahun;
        var tanggalCetak = new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });

        var rows = items.map(function (p, i) {
            return '<tr>'
                + '<td style="text-align:center">' + (i + 1) + '</td>'
                + '<td>' + escHtml(p.nama_pemohon || '-') + '</td>'
                + '<td>' + escHtml(p.nik_pemohon  || '-') + '</td>'
                + '<td>' + escHtml(p.jenis_surat  || '-') + '</td>'
                + '<td>' + escHtml(p.tanggal      || '-') + '</td>'
                + '<td style="text-align:center">' + statusLabel(p.status) + '</td>'
                + '</tr>';
        }).join('');

        var printHtml = '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">'
            + '<title>Rekap Permohonan Surat - ' + periode + '</title>'
            + '<style>'
            + '* { box-sizing:border-box; }'
            + 'body { font-family:Arial,Helvetica,sans-serif; color:#0f172a; padding:32px; }'
            + '.hdr { border-bottom:2px solid #0d1b3e; padding-bottom:14px; margin-bottom:18px; }'
            + '.hdr h1 { font-size:16px; margin:0; color:#0d1b3e; }'
            + '.hdr p  { font-size:12px; margin:2px 0 0; color:#475569; }'
            + '.ttl { text-align:center; margin-bottom:6px; }'
            + '.ttl h2 { font-size:15px; margin:0; text-transform:uppercase; letter-spacing:.03em; }'
            + '.ttl p  { font-size:12px; margin:2px 0 16px; color:#475569; }'
            + '.sum { display:flex; gap:14px; margin:14px 0 4px; font-size:12px; }'
            + '.sum div { border:1px solid #cbd5e1; border-radius:6px; padding:8px 14px; }'
            + '.sum strong { display:block; font-size:16px; }'
            + 'table { width:100%; border-collapse:collapse; font-size:12px; margin-top:10px; }'
            + 'th, td { border:1px solid #cbd5e1; padding:7px 10px; }'
            + 'th { background:#f1f5f9; text-transform:uppercase; font-size:10.5px; letter-spacing:.03em; }'
            + '.foot { margin-top:26px; font-size:11px; color:#64748b; display:flex; justify-content:space-between; }'
            + '@media print { body { padding:0 24px; } @page { margin:18mm 14mm; } }'
            + '</style></head><body>'
            + '<div class="hdr">'
            + '<h1>Pemerintah Kota Serang &mdash; Kelurahan Teritih</h1>'
            + '<p>Jl. Raya Kaloran - Sidapurna No.1 Teritih, Kecamatan Walantaka, Kota Serang, Banten 42183</p>'
            + '</div>'
            + '<div class="ttl"><h2>Rekap Data Permohonan Surat</h2><p>Periode: ' + periode + '</p></div>'
            + '<div class="sum">'
            + '<div>Total<strong>'     + (lastResult.total     || 0) + '</strong></div>'
            + '<div>Disetujui<strong>' + (lastResult.disetujui || 0) + '</strong></div>'
            + '<div>Ditolak<strong>'   + (lastResult.ditolak   || 0) + '</strong></div>'
            + '<div>Pending<strong>'   + (lastResult.pending   || 0) + '</strong></div>'
            + '</div>'
            + '<table><thead><tr>'
            + '<th>No</th><th>Nama Pemohon</th><th>NIK</th><th>Jenis Surat</th><th>Tanggal</th><th>Status</th>'
            + '</tr></thead><tbody>' + rows + '</tbody></table>'
            + '<div class="foot">'
            + '<span>Dicetak pada ' + tanggalCetak + '</span>'
            + '<span>Sistem Layanan Informasi Kelurahan Teritih</span>'
            + '</div></body></html>';

        var win = window.open('', '_blank', 'width=900,height=700');
        if (!win) {
            alert('Popup diblokir browser. Izinkan popup untuk situs ini agar bisa mencetak.');
            return;
        }
        win.document.open();
        win.document.write(printHtml);
        win.document.close();
        win.onload = function () { win.focus(); win.print(); };
    }

    // ── Unduh Excel (CSV + BOM UTF-8) ────────────────────────────────────────
    function unduhExcel() {
        if (!lastResult || !lastResult.data || !lastResult.data.length) return;

        var items   = lastResult.data;
        var periode = BULAN[parseInt(lastBulan, 10)] + '_' + lastTahun;

        function csvCell(val) {
            return '"' + String(val != null ? val : '-').replace(/"/g, '""') + '"';
        }

        var header = ['No', 'Nama Pemohon', 'NIK', 'Jenis Surat', 'Tanggal', 'Status'];
        var csv = header.map(csvCell).join(',') + '\r\n';

        items.forEach(function (p, i) {
            var row = [
                i + 1,
                p.nama_pemohon || '-',
                p.nik_pemohon  || '-',
                p.jenis_surat  || '-',
                p.tanggal      || '-',
                statusLabel(p.status),
            ];
            csv += row.map(csvCell).join(',') + '\r\n';
        });

        // BOM UTF-8 agar Excel membaca karakter Indonesia dengan benar
        var blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
        var url  = URL.createObjectURL(blob);
        var a    = document.createElement('a');
        a.href     = url;
        a.download = 'rekap-permohonan-' + periode + '.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }

    // Event listeners tombol
    btnApply.addEventListener('click', loadData);
    btnPrint.addEventListener('click', cetakRekap);
    btnExcel.addEventListener('click', unduhExcel);
})();

// ── Polling Stats Dashboard (tiap 15 detik) ─────────────────────────────────
(function () {
    var POLL_MS  = 15000;
    var API      = '{{ route("admin.dashboard.stats") }}';
    var COLORS   = ['blue','green','purple','orange'];

    var elWarga   = document.getElementById('stat-total-warga');
    var elVerif   = document.getElementById('stat-perlu-verifikasi');
    var elVerifSub= document.getElementById('stat-perlu-verifikasi-sub');
    var elKeluar  = document.getElementById('stat-surat-keluar');
    var elHariIni = document.getElementById('stat-surat-hari-ini');
    var elHariIniSub = document.getElementById('stat-surat-hari-ini-sub');
    var tbody     = document.getElementById('aktivitas-tbody');

    function flash(el) {
        if (!el) return;
        el.style.transition = 'color .3s';
        el.style.color = '#1c64f2';
        setTimeout(function () { el.style.color = ''; }, 600);
    }

    function renderAktivitas(rows) {
        if (!tbody || !rows) return;
        var BADGE = {
            pending:      '<span class="bdg bdg-pending">Pending</span>',
            disetujui:    '<span class="bdg bdg-approved">Disetujui</span>',
            ditolak:      '<span class="bdg bdg-rejected">Ditolak</span>',
            siap_diambil: '<span class="bdg" style="background:#fff7ed;color:#c2410c">Siap Diambil</span>',
            selesai:      '<span class="bdg bdg-approved">Selesai</span>',
            cancelled:    '<span class="bdg" style="background:#f1f5f9;color:#64748b">Dibatalkan</span>',
        };
        tbody.innerHTML = rows.map(function (p, i) {
            var init   = p.nama.split(' ').map(function(w){ return w[0]||''; }).slice(0,2).join('').toUpperCase();
            var color  = COLORS[i % COLORS.length];
            var badge  = BADGE[p.status] || BADGE['pending'];
            return '<tr>'
                + '<td><div class="user-cell">'
                + '<div class="user-av ' + color + '">' + escHtml(init) + '</div>'
                + '<div><span style="font-weight:600">' + escHtml(p.nama) + '</span></div>'
                + '</div></td>'
                + '<td><span class="user-nik">' + escHtml(p.nik || '-') + '</span></td>'
                + '<td>' + escHtml(p.jenis_surat) + '</td>'
                + '<td>' + badge + '</td>'
                + '<td style="font-size:12px;color:var(--muted);white-space:nowrap">' + escHtml(p.tanggal) + '</td>'
                + '<td><a href="' + escHtml(p.url) + '" class="btn-detail-act"><i class="bi bi-eye"></i> Detail</a></td>'
                + '</tr>';
        }).join('');
    }

    function fetchStats() {
        fetch(API, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (elWarga   && elWarga.textContent   !== d.total_warga)      { flash(elWarga);   elWarga.textContent   = d.total_warga; }
                if (elVerif   && elVerif.textContent   !== d.perlu_verifikasi) { flash(elVerif);   elVerif.textContent   = d.perlu_verifikasi; }
                if (elKeluar  && elKeluar.textContent  !== d.surat_keluar)     { flash(elKeluar);  elKeluar.textContent  = d.surat_keluar; }
                if (elHariIni && elHariIni.textContent !== d.surat_hari_ini)   { flash(elHariIni); elHariIni.textContent = d.surat_hari_ini; }
                if (elVerifSub) elVerifSub.innerHTML = '<i class="bi bi-exclamation-circle"></i><span class="d-none d-sm-inline">' + (d.perlu_verifikasi_raw > 0 ? 'Segera proses' : 'Sudah beres') + '</span>';
                if (elHariIniSub) {
                    var ada = d.surat_hari_ini_raw > 0;
                    elHariIniSub.className = 'stat-sub ' + (ada ? 'up' : 'info');
                    elHariIniSub.innerHTML = '<i class="bi bi-' + (ada ? 'arrow-up-circle' : 'dash-circle') + '"></i><span class="d-none d-sm-inline">' + (ada ? 'Masuk hari ini' : 'Belum ada') + '</span>';
                }
                renderAktivitas(d.permohonan_terbaru);
            })
            .catch(function () {});
    }

    fetchStats();
    setInterval(fetchStats, POLL_MS);
})();
</script>
@endpush
