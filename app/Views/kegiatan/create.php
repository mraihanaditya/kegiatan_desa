<?php // FILE: app/Views/kegiatan/create.php ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?> — Desa Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary:      #16a34a;
            --primary-dark: #15803d;
            --primary-soft: #f0fdf4;
            --sidebar-w:    240px;
            --radius:       14px;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f8fafc;
            color: #1e293b;
            min-height: 100vh;
        }

        /* ── SIDEBAR (same as index) ──────────────────── */
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-w); height: 100vh;
            background: #fff; border-right: 1px solid #e2e8f0;
            display: flex; flex-direction: column; z-index: 100;
        }
        .sidebar-brand {
            display: flex; align-items: center; gap: 10px;
            padding: 20px 20px 16px; border-bottom: 1px solid #f1f5f9;
            text-decoration: none;
        }
        .brand-icon { width:36px;height:36px;background:var(--primary);border-radius:10px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px; }
        .brand-text strong { display:block;font-size:13px;font-weight:700;color:#0f172a; }
        .brand-text span   { font-size:11px;color:#94a3b8;font-weight:500; }
        .sidebar-nav { flex:1;padding:16px 12px; }
        .nav-section-label { font-size:10px;font-weight:700;color:#94a3b8;letter-spacing:.08em;text-transform:uppercase;padding:0 8px 8px;margin-top:8px; }
        .nav-item a { display:flex;align-items:center;gap:10px;padding:9px 10px;border-radius:9px;font-size:13.5px;font-weight:500;color:#64748b;text-decoration:none;transition:background .15s,color .15s; }
        .nav-item a:hover  { background:#f8fafc;color:#0f172a; }
        .nav-item a.active { background:var(--primary-soft);color:var(--primary);font-weight:600; }
        .nav-item a i { font-size:16px;width:20px;text-align:center; }
        .sidebar-footer { padding:16px 20px;border-top:1px solid #f1f5f9;font-size:12px;color:#94a3b8; }

        /* ── MAIN ─────────────────────────────────────── */
        .main-wrap { margin-left: var(--sidebar-w); min-height: 100vh; display: flex; flex-direction: column; }

        .topbar {
            background: #fff; border-bottom: 1px solid #e2e8f0;
            padding: 14px 28px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 50;
        }
        .page-title { font-size:15px;font-weight:700;color:#0f172a; }
        .breadcrumb-trail { font-size:12px;color:#94a3b8;margin:0; }
        .breadcrumb-trail a { color:#94a3b8;text-decoration:none; }
        .breadcrumb-trail a:hover { color:var(--primary); }
        .breadcrumb-trail span { color:#64748b;font-weight:500; }
        .avatar { width:34px;height:34px;background:#bbf7d0;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#15803d; }

        .page-body { padding: 28px; flex: 1; }

        /* ── FORM CARD ────────────────────────────────── */
        .form-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: var(--radius);
            overflow: hidden;
            max-width: 760px;
            box-shadow: 0 1px 3px rgba(0,0,0,.06);
        }

        .form-card-header {
            padding: 22px 28px;
            border-bottom: 1px solid #f1f5f9;
            display: flex; align-items: center; gap: 14px;
        }

        .header-icon {
            width: 44px; height: 44px;
            background: var(--primary-soft);
            border-radius: 11px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; color: var(--primary);
        }

        .form-card-header h5 { font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 2px; }
        .form-card-header p  { font-size: 12px; color: #94a3b8; margin: 0; }

        .form-body { padding: 28px; }

        /* ── INPUTS ───────────────────────────────────── */
        .field-group { margin-bottom: 20px; }

        .field-label {
            display: block;
            font-size: 13px; font-weight: 600; color: #374151;
            margin-bottom: 6px;
        }
        .field-label .req { color: #ef4444; margin-left: 2px; }
        .field-hint { font-size: 11px; color: #94a3b8; font-weight: 400; margin-left: 4px; }

        .field-input,
        .field-select,
        .field-textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid #e2e8f0;
            border-radius: 9px;
            font-size: 13.5px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #0f172a;
            background: #fff;
            transition: border-color .15s, box-shadow .15s;
            outline: none;
            -webkit-appearance: none;
        }
        .field-input::placeholder,
        .field-textarea::placeholder { color: #cbd5e1; }
        .field-input:focus,
        .field-select:focus,
        .field-textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(22,163,74,.12);
        }
        .field-input.is-error,
        .field-select.is-error,
        .field-textarea.is-error {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239,68,68,.1);
        }
        .field-textarea { resize: vertical; min-height: 110px; line-height: 1.6; }
        .field-select { cursor: pointer; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 12px center; background-size: 16px; padding-right: 36px; }

        .field-error { font-size: 12px; color: #ef4444; margin-top: 5px; display: flex; align-items: center; gap: 4px; }
        .field-error i { font-size: 12px; }

        /* ── STATUS OPTIONS (visual radio) ───────────── */
        .status-options { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }

        .status-option { position: relative; }
        .status-option input[type="radio"] { position: absolute; opacity: 0; pointer-events: none; }

        .status-option label {
            display: flex; flex-direction: column; align-items: center; gap: 6px;
            padding: 14px 10px; border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            cursor: pointer; transition: all .15s;
            text-align: center; font-size: 12.5px; font-weight: 600; color: #64748b;
        }
        .status-option label .opt-icon { font-size: 20px; }
        .status-option label .opt-desc { font-size: 11px; font-weight: 400; color: #94a3b8; }

        .status-option input:checked + label.opt-datang   { border-color: #3b82f6; background: #eff6ff; color: #2563eb; }
        .status-option input:checked + label.opt-berjalan { border-color: #f59e0b; background: #fffbeb; color: #d97706; }
        .status-option input:checked + label.opt-selesai  { border-color: #16a34a; background: #f0fdf4; color: #15803d; }
        .status-option label:hover { border-color: #cbd5e1; background: #f8fafc; }

        /* ── ERROR ALERT ──────────────────────────────── */
        .error-alert {
            background: #fef2f2; border: 1px solid #fecaca;
            border-radius: 10px; padding: 14px 16px; margin-bottom: 24px;
        }
        .error-alert-title { font-size: 13px; font-weight: 700; color: #dc2626; margin: 0 0 8px; display: flex; align-items: center; gap: 6px; }
        .error-alert ul { margin: 0; padding-left: 18px; }
        .error-alert li { font-size: 12.5px; color: #dc2626; line-height: 1.8; }

        /* ── DIVIDER ──────────────────────────────────── */
        .form-divider { border: none; border-top: 1px solid #f1f5f9; margin: 24px 0; }

        /* ── BUTTONS ──────────────────────────────────── */
        .btn-primary-custom {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--primary); color: #fff;
            border: none; padding: 10px 22px;
            border-radius: 9px; font-size: 13.5px; font-weight: 600;
            font-family: 'Plus Jakarta Sans', sans-serif;
            cursor: pointer; transition: background .15s, transform .1s;
        }
        .btn-primary-custom:hover  { background: var(--primary-dark); transform: translateY(-1px); }
        .btn-primary-custom:active { transform: translateY(0); }

        .btn-ghost {
            display: inline-flex; align-items: center; gap: 8px;
            background: #fff; color: #64748b;
            border: 1.5px solid #e2e8f0; padding: 10px 20px;
            border-radius: 9px; font-size: 13.5px; font-weight: 600;
            font-family: 'Plus Jakarta Sans', sans-serif;
            cursor: pointer; text-decoration: none;
            transition: background .15s, color .15s;
        }
        .btn-ghost:hover { background: #f8fafc; color: #0f172a; }

        .form-actions { display: flex; align-items: center; gap: 10px; }

        /* ── 2-COL GRID ───────────────────────────────── */
        .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        @media (max-width: 560px) { .two-col { grid-template-columns: 1fr; } .status-options { grid-template-columns: 1fr; } }

        @media (max-width: 768px) { .sidebar{display:none;} .main-wrap{margin-left:0;} }
    </style>
</head>
<body>

<!-- SIDEBAR -->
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
            <li class="nav-item"><a href="#"><i class="bi bi-grid-1x2"></i> Dashboard</a></li>
            <li class="nav-item"><a href="/kegiatan" class="active"><i class="bi bi-calendar-event"></i> Kegiatan</a></li>
            <li class="nav-item"><a href="#"><i class="bi bi-people"></i> Warga</a></li>
            <li class="nav-item"><a href="#"><i class="bi bi-cash-coin"></i> Keuangan</a></li>
            <li class="nav-item"><a href="#"><i class="bi bi-file-earmark-text"></i> Surat</a></li>
        </ul>
    </nav>
    <div class="sidebar-footer">&copy; <?= date('Y') ?> Sistem Desa v1.0</div>
</aside>

<!-- MAIN -->
<div class="main-wrap">
    <header class="topbar">
        <div>
            <div class="page-title"><?= esc($title) ?></div>
            <div class="breadcrumb-trail">
                <a href="/kegiatan">Kegiatan</a> / <span>Tambah Baru</span>
            </div>
        </div>
        <div style="display:flex;align-items:center;gap:12px;">
            <div style="font-size:13px;color:#64748b;font-weight:500;">Admin Desa</div>
            <div class="avatar">AD</div>
        </div>
    </header>

    <main class="page-body">
        <div class="form-card">

            <!-- Card Header -->
            <div class="form-card-header">
                <div class="header-icon"><i class="bi bi-plus-circle"></i></div>
                <div>
                    <h5>Tambah Kegiatan Baru</h5>
                    <p>Isi formulir di bawah untuk menambahkan agenda kegiatan desa.</p>
                </div>
            </div>

            <div class="form-body">

                <!-- Error Validation Alert -->
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="error-alert">
                        <p class="error-alert-title">
                            <i class="bi bi-exclamation-circle-fill"></i> Terdapat kesalahan pada form:
                        </p>
                        <ul>
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="/kegiatan/store" method="POST">
                    <?= csrf_field() ?>

                    <!-- Nama Kegiatan -->
                    <div class="field-group">
                        <label class="field-label" for="nama_kegiatan">
                            Nama Kegiatan <span class="req">*</span>
                        </label>
                        <input type="text"
                               class="field-input <?= $validation->hasError('nama_kegiatan') ? 'is-error' : '' ?>"
                               id="nama_kegiatan" name="nama_kegiatan"
                               placeholder="contoh: Gotong Royong Bersih Desa"
                               value="<?= old('nama_kegiatan') ?>">
                        <?php if ($validation->hasError('nama_kegiatan')): ?>
                            <div class="field-error"><i class="bi bi-exclamation-circle"></i> <?= $validation->getError('nama_kegiatan') ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Deskripsi -->
                    <div class="field-group">
                        <label class="field-label" for="deskripsi">
                            Deskripsi <span class="field-hint">(opsional)</span>
                        </label>
                        <textarea class="field-textarea"
                                  id="deskripsi" name="deskripsi"
                                  placeholder="Jelaskan detail, tujuan, dan manfaat kegiatan ini..."><?= old('deskripsi') ?></textarea>
                    </div>

                    <!-- Tanggal & Lokasi -->
                    <div class="two-col">
                        <div class="field-group" style="margin-bottom:0;">
                            <label class="field-label" for="tanggal_kegiatan">
                                Tanggal Kegiatan <span class="req">*</span>
                            </label>
                            <input type="date"
                                   class="field-input <?= $validation->hasError('tanggal_kegiatan') ? 'is-error' : '' ?>"
                                   id="tanggal_kegiatan" name="tanggal_kegiatan"
                                   value="<?= old('tanggal_kegiatan') ?>">
                            <?php if ($validation->hasError('tanggal_kegiatan')): ?>
                                <div class="field-error"><i class="bi bi-exclamation-circle"></i> <?= $validation->getError('tanggal_kegiatan') ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="field-group" style="margin-bottom:0;">
                            <label class="field-label" for="lokasi">
                                Lokasi <span class="req">*</span>
                            </label>
                            <input type="text"
                                   class="field-input <?= $validation->hasError('lokasi') ? 'is-error' : '' ?>"
                                   id="lokasi" name="lokasi"
                                   placeholder="contoh: Balai Desa"
                                   value="<?= old('lokasi') ?>">
                            <?php if ($validation->hasError('lokasi')): ?>
                                <div class="field-error"><i class="bi bi-exclamation-circle"></i> <?= $validation->getError('lokasi') ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <hr class="form-divider">

                    <!-- Status (Visual Radio) -->
                    <div class="field-group" style="margin-bottom:0;">
                        <label class="field-label">Status Kegiatan <span class="req">*</span></label>
                        <div class="status-options">
                            <div class="status-option">
                                <input type="radio" name="status" id="s1" value="Akan Datang"
                                       <?= old('status', 'Akan Datang') === 'Akan Datang' ? 'checked' : '' ?>>
                                <label for="s1" class="opt-datang">
                                    <span class="opt-icon">🗓️</span>
                                    Akan Datang
                                    <span class="opt-desc">Belum dimulai</span>
                                </label>
                            </div>
                            <div class="status-option">
                                <input type="radio" name="status" id="s2" value="Sedang Berjalan"
                                       <?= old('status') === 'Sedang Berjalan' ? 'checked' : '' ?>>
                                <label for="s2" class="opt-berjalan">
                                    <span class="opt-icon">⚡</span>
                                    Sedang Berjalan
                                    <span class="opt-desc">Aktif saat ini</span>
                                </label>
                            </div>
                            <div class="status-option">
                                <input type="radio" name="status" id="s3" value="Selesai"
                                       <?= old('status') === 'Selesai' ? 'checked' : '' ?>>
                                <label for="s3" class="opt-selesai">
                                    <span class="opt-icon">✅</span>
                                    Selesai
                                    <span class="opt-desc">Sudah rampung</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <hr class="form-divider">

                    <!-- Actions -->
                    <div class="form-actions">
                        <button type="submit" class="btn-primary-custom">
                            <i class="bi bi-check-lg"></i> Simpan Kegiatan
                        </button>
                        <a href="/kegiatan" class="btn-ghost">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>