<?php // FILE: app/Views/kegiatan/index.php ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?> — Desa Digital</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary:      #16a34a;
            --primary-dark: #15803d;
            --primary-soft: #f0fdf4;
            --primary-mid:  #bbf7d0;
            --sidebar-w:    240px;
            --radius:       14px;
            --shadow-sm:    0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
            --shadow-md:    0 4px 16px rgba(0,0,0,.08);
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f8fafc;
            color: #1e293b;
            min-height: 100vh;
        }

        /* ── SIDEBAR ─────────────────────────────────── */
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-w);
            height: 100vh;
            background: #fff;
            border-right: 1px solid #e2e8f0;
            display: flex; flex-direction: column;
            z-index: 100;
            padding: 0;
        }

        .sidebar-brand {
            display: flex; align-items: center; gap: 10px;
            padding: 20px 20px 16px;
            border-bottom: 1px solid #f1f5f9;
            text-decoration: none;
        }

        .brand-icon {
            width: 36px; height: 36px;
            background: var(--primary);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 18px;
            flex-shrink: 0;
        }

        .brand-text { line-height: 1.2; }
        .brand-text strong { display: block; font-size: 13px; font-weight: 700; color: #0f172a; }
        .brand-text span   { font-size: 11px; color: #94a3b8; font-weight: 500; }

        .sidebar-nav { flex: 1; padding: 16px 12px; overflow-y: auto; }

        .nav-section-label {
            font-size: 10px; font-weight: 700; color: #94a3b8;
            letter-spacing: .08em; text-transform: uppercase;
            padding: 0 8px 8px; margin-top: 8px;
        }

        .nav-item a {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 10px;
            border-radius: 9px;
            font-size: 13.5px; font-weight: 500;
            color: #64748b;
            text-decoration: none;
            transition: background .15s, color .15s;
        }
        .nav-item a:hover   { background: #f8fafc; color: #0f172a; }
        .nav-item a.active  { background: var(--primary-soft); color: var(--primary); font-weight: 600; }
        .nav-item a i { font-size: 16px; width: 20px; text-align: center; }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid #f1f5f9;
            font-size: 12px; color: #94a3b8;
        }

        /* ── MAIN CONTENT ────────────────────────────── */
        .main-wrap {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex; flex-direction: column;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 14px 28px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 50;
        }

        .page-title { font-size: 15px; font-weight: 700; color: #0f172a; }
        .breadcrumb-trail { font-size: 12px; color: #94a3b8; margin: 0; }
        .breadcrumb-trail span { color: #64748b; font-weight: 500; }

        .topbar-right { display: flex; align-items: center; gap: 12px; }

        .avatar {
            width: 34px; height: 34px;
            background: var(--primary-mid);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 700; color: var(--primary-dark);
        }

        /* ── PAGE BODY ───────────────────────────────── */
        .page-body { padding: 28px; flex: 1; }

        /* ── STAT CARDS ──────────────────────────────── */
        .stat-cards { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 28px; }

        .stat-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: var(--radius);
            padding: 18px 20px;
            display: flex; align-items: center; gap: 14px;
            box-shadow: var(--shadow-sm);
            transition: box-shadow .2s, transform .2s;
        }
        .stat-card:hover { box-shadow: var(--shadow-md); transform: translateY(-1px); }

        .stat-icon {
            width: 44px; height: 44px;
            border-radius: 11px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; flex-shrink: 0;
        }

        .stat-icon.green  { background: #f0fdf4; color: #16a34a; }
        .stat-icon.blue   { background: #eff6ff; color: #2563eb; }
        .stat-icon.amber  { background: #fffbeb; color: #d97706; }
        .stat-icon.violet { background: #f5f3ff; color: #7c3aed; }

        .stat-num { font-size: 24px; font-weight: 700; line-height: 1; color: #0f172a; }
        .stat-lbl { font-size: 12px; color: #64748b; font-weight: 500; margin-top: 3px; }

        /* ── MAIN TABLE CARD ─────────────────────────── */
        .table-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }

        .table-card-header {
            padding: 18px 22px;
            display: flex; align-items: center; justify-content: space-between;
            border-bottom: 1px solid #f1f5f9;
        }

        .table-card-header h6 { font-size: 14px; font-weight: 700; color: #0f172a; margin: 0; }
        .table-card-header small { font-size: 12px; color: #94a3b8; font-weight: 400; }

        .btn-add {
            display: inline-flex; align-items: center; gap: 7px;
            background: var(--primary);
            color: #fff;
            border: none;
            padding: 9px 18px;
            border-radius: 9px;
            font-size: 13px; font-weight: 600;
            text-decoration: none;
            transition: background .15s, transform .1s;
            cursor: pointer;
        }
        .btn-add:hover   { background: var(--primary-dark); color: #fff; transform: translateY(-1px); }
        .btn-add:active  { transform: translateY(0); }

        /* ── TABLE ───────────────────────────────────── */
        .data-table { width: 100%; border-collapse: collapse; }

        .data-table thead tr {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .data-table thead th {
            padding: 11px 18px;
            font-size: 11px; font-weight: 700;
            color: #94a3b8; text-transform: uppercase; letter-spacing: .07em;
            white-space: nowrap;
        }

        .data-table tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: background .12s;
        }
        .data-table tbody tr:last-child { border-bottom: none; }
        .data-table tbody tr:hover { background: #fafbfc; }

        .data-table tbody td {
            padding: 14px 18px;
            font-size: 13.5px; vertical-align: middle; color: #334155;
        }

        .kegiatan-name { font-weight: 600; color: #0f172a; font-size: 14px; margin: 0 0 2px; }
        .kegiatan-desc { font-size: 12px; color: #94a3b8; margin: 0; }

        .date-cell { display: flex; align-items: center; gap: 6px; color: #64748b; font-size: 13px; }
        .date-cell i { color: #94a3b8; }

        .lokasi-cell { display: flex; align-items: center; gap: 6px; font-size: 13px; color: #64748b; }
        .lokasi-cell i { color: #94a3b8; }

        /* ── BADGES ──────────────────────────────────── */
        .status-badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 4px 10px; border-radius: 20px;
            font-size: 12px; font-weight: 600; white-space: nowrap;
        }
        .status-badge .dot {
            width: 6px; height: 6px; border-radius: 50%;
        }

        .badge-datang  { background: #eff6ff; color: #2563eb; }
        .badge-datang  .dot { background: #2563eb; }
        .badge-berjalan { background: #fffbeb; color: #d97706; }
        .badge-berjalan .dot { background: #f59e0b; }
        .badge-selesai  { background: #f0fdf4; color: #16a34a; }
        .badge-selesai  .dot { background: #16a34a; }

        /* ── ACTION BUTTONS ──────────────────────────── */
        .action-wrap { display: flex; align-items: center; gap: 6px; }

        .btn-icon {
            width: 32px; height: 32px;
            display: inline-flex; align-items: center; justify-content: center;
            border-radius: 8px; border: 1px solid #e2e8f0;
            font-size: 14px; background: #fff;
            text-decoration: none; transition: all .15s; cursor: pointer;
        }
        .btn-icon:hover { transform: translateY(-1px); }
        .btn-icon.edit  { color: #d97706; }
        .btn-icon.edit:hover  { background: #fffbeb; border-color: #fcd34d; }
        .btn-icon.del   { color: #ef4444; }
        .btn-icon.del:hover   { background: #fef2f2; border-color: #fca5a5; }

        /* ── FLASH ALERT ─────────────────────────────── */
        .flash-alert {
            display: flex; align-items: center; gap: 10px;
            background: #f0fdf4; border: 1px solid #bbf7d0;
            border-radius: 10px; padding: 12px 16px;
            font-size: 13.5px; color: #15803d; font-weight: 500;
            margin-bottom: 20px;
        }
        .flash-alert i { font-size: 16px; }
        .flash-close { margin-left: auto; background: none; border: none; cursor: pointer; color: #86efac; font-size: 16px; }
        .flash-close:hover { color: #15803d; }

        /* ── EMPTY STATE ─────────────────────────────── */
        .empty-state { text-align: center; padding: 64px 20px; color: #94a3b8; }
        .empty-icon { font-size: 48px; margin-bottom: 12px; color: #cbd5e1; display: block; }
        .empty-state p { font-size: 14px; margin: 4px 0; }

        /* ── TABLE FOOTER ────────────────────────────── */
        .table-foot {
            padding: 12px 18px;
            background: #f8fafc;
            border-top: 1px solid #f1f5f9;
            font-size: 12px; color: #94a3b8;
        }

        /* ── RESPONSIVE ──────────────────────────────── */
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-wrap { margin-left: 0; }
            .stat-cards { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>

<!-- ════════════════════════════════════════════════════
     SIDEBAR
════════════════════════════════════════════════════ -->
<aside class="sidebar">
    <a href="/kegiatan" class="sidebar-brand">
        <div class="brand-icon"><i class="bi bi-house-heart-fill"></i></div>
        <div class="brand-text">
            <strong>Desa Digital</strong>
            <span>Sistem Manajemen</span>
        </div>
    </a>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Menu Utama</div>
        <ul class="list-unstyled mb-0">
            <li class="nav-item">
                <a href="#"><i class="bi bi-grid-1x2"></i> Dashboard</a>
            </li>
            <li class="nav-item">
                <a href="/kegiatan" class="active"><i class="bi bi-calendar-event"></i> Kegiatan</a>
            </li>
            <!-- <li class="nav-item">
                <a href="#"><i class="bi bi-people"></i> Warga</a>
            </li>
            <li class="nav-item">
                <a href="#"><i class="bi bi-cash-coin"></i> Keuangan</a>
            </li>
            <li class="nav-item">
                <a href="#"><i class="bi bi-file-earmark-text"></i> Surat</a>
            </li> -->
        </ul>

        <!-- <div class="nav-section-label mt-3">Pengaturan</div>
        <ul class="list-unstyled mb-0">
            <li class="nav-item"><a href="#"><i class="bi bi-gear"></i> Pengaturan</a></li>
            <li class="nav-item"><a href="#"><i class="bi bi-box-arrow-right"></i> Keluar</a></li>
        </ul> -->
    </nav>

    <div class="sidebar-footer">
        &copy; <?= date('Y') ?> Sistem Desa v1.0
    </div>
</aside>

<!-- ════════════════════════════════════════════════════
     MAIN WRAP
════════════════════════════════════════════════════ -->
<div class="main-wrap">

    <!-- TOP BAR -->
    <header class="topbar">
        <div>
            <div class="page-title"><?= esc($title) ?></div>
            <div class="breadcrumb-trail">Beranda / <span>Kegiatan</span></div>
        </div>
        <div class="topbar-right">
            <div style="font-size:13px; color:#64748b; font-weight:500;">Admin Desa</div>
            <div class="avatar">AD</div>
        </div>
    </header>

    <!-- PAGE BODY -->
    <main class="page-body">

        <!-- STAT CARDS -->
        <?php
        $all      = $kegiatan;
        $total    = count($all);
        $datang   = count(array_filter($all, fn($k) => $k->status === 'Akan Datang'));
        $berjalan = count(array_filter($all, fn($k) => $k->status === 'Sedang Berjalan'));
        $selesai  = count(array_filter($all, fn($k) => $k->status === 'Selesai'));
        ?>
        <div class="stat-cards">
            <div class="stat-card">
                <div class="stat-icon green"><i class="bi bi-calendar2-check"></i></div>
                <div><div class="stat-num"><?= $total ?></div><div class="stat-lbl">Total Kegiatan</div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue"><i class="bi bi-clock-history"></i></div>
                <div><div class="stat-num"><?= $datang ?></div><div class="stat-lbl">Akan Datang</div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon amber"><i class="bi bi-activity"></i></div>
                <div><div class="stat-num"><?= $berjalan ?></div><div class="stat-lbl">Sedang Berjalan</div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon violet"><i class="bi bi-check2-circle"></i></div>
                <div><div class="stat-num"><?= $selesai ?></div><div class="stat-lbl">Selesai</div></div>
            </div>
        </div>

        <!-- FLASH MESSAGE -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="flash-alert" id="flashAlert">
                <i class="bi bi-check-circle-fill"></i>
                <?= esc(session()->getFlashdata('success')) ?>
                <button class="flash-close" onclick="document.getElementById('flashAlert').remove()">
                    <i class="bi bi-x"></i>
                </button>
            </div>
        <?php endif; ?>

        <!-- TABLE CARD -->
        <div class="table-card">
            <div class="table-card-header">
                <div>
                    <h6>Daftar Kegiatan <span style="font-weight:400;color:#94a3b8;">(<?= $total ?> data)</span></h6>
                    <small>Diurutkan berdasarkan tanggal terbaru</small>
                </div>
                <a href="/kegiatan/create" class="btn-add">
                    <i class="bi bi-plus-lg"></i> Tambah Kegiatan
                </a>
            </div>

            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:44px;">#</th>
                            <th>Nama Kegiatan</th>
                            <th>Tanggal</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th style="text-align:center; width:100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (! empty($kegiatan)): ?>
                            <?php foreach ($kegiatan as $i => $k): ?>
                                <tr>
                                    <td style="color:#cbd5e1; font-weight:600; font-size:13px;"><?= $i + 1 ?></td>
                                    <td>
                                        <p class="kegiatan-name"><?= esc($k->nama_kegiatan) ?></p>
                                        <?php if ($k->deskripsi): ?>
                                            <p class="kegiatan-desc"><?= esc(mb_strimwidth($k->deskripsi, 0, 55, '…')) ?></p>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="date-cell">
                                            <i class="bi bi-calendar3"></i>
                                            <?= date('d M Y', strtotime($k->tanggal_kegiatan)) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="lokasi-cell">
                                            <i class="bi bi-geo-alt"></i>
                                            <?= esc($k->lokasi) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php
                                        [$cls, $label] = match($k->status) {
                                            'Akan Datang'     => ['badge-datang',   'Akan Datang'],
                                            'Sedang Berjalan' => ['badge-berjalan', 'Berjalan'],
                                            'Selesai'         => ['badge-selesai',  'Selesai'],
                                            default           => ['badge-datang',   $k->status],
                                        };
                                        ?>
                                        <span class="status-badge <?= $cls ?>">
                                            <span class="dot"></span><?= $label ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-wrap" style="justify-content:center;">
                                            <a href="/kegiatan/edit/<?= $k->id ?>" class="btn-icon edit" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="/kegiatan/delete/<?= $k->id ?>"
                                               class="btn-icon del" title="Hapus"
                                               onclick="return confirm('Hapus kegiatan \'<?= esc($k->nama_kegiatan, 'js') ?>\'?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6">
                                <div class="empty-state">
                                    <i class="bi bi-calendar-x empty-icon"></i>
                                    <p style="font-weight:600;color:#475569;font-size:15px;">Belum ada kegiatan</p>
                                    <p>Mulai tambahkan kegiatan desa pertama Anda.</p>
                                    <a href="/kegiatan/create" class="btn-add mt-3">
                                        <i class="bi bi-plus-lg"></i> Tambah Sekarang
                                    </a>
                                </div>
                            </td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="table-foot">
                Menampilkan <strong><?= $total ?></strong> kegiatan &mdash; Terakhir diperbarui <?= date('d M Y, H:i') ?> WIB
            </div>
        </div>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>