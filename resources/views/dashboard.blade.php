<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Rental Playstation</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Tabler Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css" rel="stylesheet">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f4f6fa;
            color: #1a1a2e;
            margin: 0;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 240px;
            background: #fff;
            border-right: 1px solid #e8eaf0;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .sidebar-logo {
            padding: 20px 20px 16px;
            border-bottom: 1px solid #e8eaf0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-box {
            width: 36px;
            height: 36px;
            background: #6558f5;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 18px;
        }

        .logo-name {
            font-size: 15px;
            font-weight: 600;
            color: #1a1a2e;
        }

        .logo-sub {
            font-size: 11px;
            color: #8b8fa8;
        }

        .nav-section {
            padding: 18px 16px 6px;
            font-size: 10.5px;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #adb0c0;
        }

        .nav-link-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 14px;
            margin: 1px 10px;
            border-radius: 8px;
            font-size: 13.5px;
            color: #5a5f7d;
            cursor: pointer;
            text-decoration: none;
            transition: background .15s, color .15s;
        }

        .nav-link-item i {
            font-size: 18px;
            width: 20px;
            text-align: center;
        }

        .nav-link-item:hover {
            background: #f4f4ff;
            color: #6558f5;
        }

        .nav-link-item.active {
            background: #eeecff;
            color: #6558f5;
            font-weight: 500;
        }

        .nav-link-item.active i {
            color: #6558f5;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 14px 10px;
            border-top: 1px solid #e8eaf0;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 100%;
            padding: 9px 14px;
            border: none;
            background: transparent;
            border-radius: 8px;
            font-size: 13.5px;
            color: #d94040;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            transition: background .15s;
        }

        .logout-btn:hover {
            background: #fff0f0;
        }

        .logout-btn i {
            font-size: 18px;
        }

        /* ── MAIN AREA ── */
        .main-wrap {
            margin-left: 240px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── TOPBAR ── */
        .topbar {
            height: 62px;
            background: #fff;
            border-bottom: 1px solid #e8eaf0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .breadcrumb-wrap {
            font-size: 13px;
            color: #adb0c0;
        }

        .breadcrumb-wrap span {
            color: #1a1a2e;
            font-weight: 500;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .icon-btn {
            width: 36px;
            height: 36px;
            border: 1px solid #e8eaf0;
            border-radius: 8px;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #5a5f7d;
            font-size: 17px;
            transition: background .15s;
        }

        .icon-btn:hover {
            background: #f4f4ff;
            color: #6558f5;
        }

        .divider-v {
            width: 1px;
            height: 28px;
            background: #e8eaf0;
        }

        .user-chip {
            display: flex;
            align-items: center;
            gap: 9px;
            cursor: pointer;
            padding: 4px 6px;
            border-radius: 8px;
            transition: background .15s;
        }

        .user-chip:hover {
            background: #f4f4ff;
        }

        .avatar-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #6558f5;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
        }

        .user-info .u-name {
            font-size: 13.5px;
            font-weight: 500;
            color: #1a1a2e;
            line-height: 1.2;
        }

        .user-info .u-role {
            font-size: 11px;
            color: #adb0c0;
        }

        /* ── CONTENT ── */
        .content-area {
            padding: 28px 28px 40px;
            flex: 1;
        }

        .page-heading {
            font-size: 20px;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 4px;
        }

        .page-sub {
            font-size: 13px;
            color: #8b8fa8;
            margin-bottom: 24px;
        }

        /* ── STAT CARDS ── */
        .stat-card {
            background: #fff;
            border: 1px solid #e8eaf0;
            border-radius: 12px;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .si-purple {
            background: #eeecff;
            color: #6558f5;
        }

        .si-green {
            background: #e6f7ed;
            color: #27a85a;
        }

        .si-coral {
            background: #fef0ee;
            color: #e05c42;
        }

        .si-amber {
            background: #fef6e4;
            color: #c98a00;
        }

        .stat-num {
            font-size: 26px;
            font-weight: 600;
            color: #1a1a2e;
            line-height: 1;
        }

        .stat-label {
            font-size: 12px;
            color: #8b8fa8;
            margin-top: 3px;
        }

        /* ── SECTION CARD ── */
        .section-card {
            background: #fff;
            border: 1px solid #e8eaf0;
            border-radius: 14px;
            overflow: hidden;
        }

        .section-header {
            padding: 16px 22px;
            border-bottom: 1px solid #e8eaf0;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .section-title {
            font-size: 15px;
            font-weight: 600;
            color: #1a1a2e;
        }

        .btn-add {
            background: #6558f5;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-family: 'Inter', sans-serif;
            transition: background .15s;
        }

        .btn-add:hover {
            background: #4d43d4;
        }

        /* ── PS CARD GRID ── */
        .ps-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            padding: 22px;
        }

        .ps-card {
            border: 1px solid #e8eaf0;
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
            transition: box-shadow .2s, transform .2s;
        }

        .ps-card:hover {
            box-shadow: 0 4px 20px rgba(101, 88, 245, .10);
            transform: translateY(-2px);
        }

        .ps-card-img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            display: block;
            background: #f4f6fa;
        }

        .ps-card-body {
            padding: 13px 15px;
        }

        .ps-name {
            font-size: 14px;
            font-weight: 600;
            color: #1a1a2e;
            margin-bottom: 6px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .ps-type-badge {
            display: inline-block;
            font-size: 11px;
            font-weight: 600;
            padding: 2px 9px;
            border-radius: 5px;
            background: #eeecff;
            color: #6558f5;
            margin-bottom: 10px;
        }

        .ps-price {
            font-size: 17px;
            font-weight: 600;
            color: #1a1a2e;
        }

        .ps-price-sub {
            font-size: 11px;
            color: #adb0c0;
            margin-bottom: 8px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 500;
            padding: 3px 9px;
            border-radius: 5px;
        }

        .status-badge .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }

        .sb-available {
            background: #e6f7ed;
            color: #27a85a;
        }

        .sb-available .dot {
            background: #27a85a;
        }

        .sb-rented {
            background: #fef0ee;
            color: #e05c42;
        }

        .sb-rented .dot {
            background: #e05c42;
        }

        .sb-maintenance {
            background: #fef6e4;
            color: #c98a00;
        }

        .sb-maintenance .dot {
            background: #c98a00;
        }

        .ps-card-footer {
            padding: 10px 15px;
            border-top: 1px solid #f0f0f6;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
        }

        .act-btn {
            border-radius: 7px;
            padding: 7px 0;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            border: 1px solid #e8eaf0;
            background: #fff;
            color: #5a5f7d;
            font-family: 'Inter', sans-serif;
            width: 100%;
            transition: background .12s;
        }

        .act-btn.edit {
            border-color: #c5c0fb;
            color: #6558f5;
            background: #f5f4ff;
        }

        .act-btn.edit:hover {
            background: #eeecff;
        }

        .act-btn.sewa {
            border-color: #a7e0bf;
            color: #27a85a;
            background: #f0fbf5;
        }

        .act-btn.sewa:hover {
            background: #e6f7ed;
        }

        .act-btn.hapus {
            border-color: #f5b8ae;
            color: #e05c42;
            background: #fff8f7;
            grid-column: span 2;
        }

        .act-btn.hapus:hover {
            background: #fef0ee;
        }

        .act-btn i {
            font-size: 14px;
        }

        /* ── MODAL ── */
        .modal-content {
            border: 1px solid #e8eaf0 !important;
            border-radius: 14px !important;
            box-shadow: 0 8px 40px rgba(0, 0, 0, .12) !important;
        }

        .modal-header {
            border-bottom: 1px solid #e8eaf0 !important;
            padding: 16px 22px !important;
        }

        .modal-title {
            font-size: 15px !important;
            font-weight: 600 !important;
            color: #1a1a2e !important;
        }

        .modal-body {
            padding: 20px 22px !important;
        }

        .modal-footer {
            border-top: 1px solid #e8eaf0 !important;
            padding: 14px 22px !important;
        }

        .form-control,
        .form-select {
            border: 1px solid #e0e2ee !important;
            border-radius: 8px !important;
            font-size: 13.5px !important;
            padding: 9px 13px !important;
            color: #1a1a2e !important;
            font-family: 'Inter', sans-serif !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #6558f5 !important;
            box-shadow: 0 0 0 3px rgba(101, 88, 245, .12) !important;
        }

        .form-label {
            font-size: 12.5px;
            font-weight: 500;
            color: #5a5f7d;
            margin-bottom: 4px;
        }

        .btn-save {
            background: #6558f5;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 9px 22px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
        }

        .btn-save:hover {
            background: #4d43d4;
        }

        .btn-cancel {
            background: #fff;
            color: #5a5f7d;
            border: 1px solid #e0e2ee;
            border-radius: 8px;
            padding: 9px 18px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
        }

        .btn-cancel:hover {
            background: #f4f6fa;
        }

        @media (max-width: 1200px) {
            .ps-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 900px) {
            .ps-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>

<body>

    {{-- ═══════════════════════════════ SIDEBAR ═══════════════════════════════ --}}
    <div class="sidebar">

        <div class="sidebar-logo">
            <div class="logo-box"><i class="ti ti-device-gamepad-2"></i></div>
            <div>
                <div class="logo-name">PS Rental</div>
                <div class="logo-sub">Management System</div>
            </div>
        </div>

        <div class="nav-section">Main Menu</div>
        <a href="#" class="nav-link-item active">
            <i class="ti ti-layout-dashboard"></i> Dashboard
        </a>
        <a href="#" class="nav-link-item">
            <i class="ti ti-device-gamepad-2"></i> Unit Playstation
        </a>

        <div class="nav-section">Transaksi</div>
        <a href="#" class="nav-link-item">
            <i class="ti ti-receipt"></i> Data Sewa
        </a>
        <a href="#" class="nav-link-item">
            <i class="ti ti-clock-history"></i> Riwayat
        </a>

        <div class="nav-section">Sistem</div>
        <a href="#" class="nav-link-item">
            <i class="ti ti-users"></i> Pelanggan
        </a>
        <a href="#" class="nav-link-item">
            <i class="ti ti-settings"></i> Pengaturan
        </a>

        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="ti ti-logout"></i> Logout
                </button>
            </form>
        </div>

    </div>

    {{-- ═══════════════════════════════ MAIN WRAP ═══════════════════════════════ --}}
    <div class="main-wrap">

        {{-- ── TOPBAR ── --}}
        <div class="topbar">
            <div class="breadcrumb-wrap">
                PS Rental &nbsp;/&nbsp; <span>Dashboard</span>
            </div>
            <div class="topbar-actions">
                <div class="icon-btn"><i class="ti ti-search"></i></div>
                <div class="icon-btn"><i class="ti ti-bell"></i></div>
                <div class="divider-v"></div>
                <div class="user-chip">
                    <div class="avatar-circle">AB</div>
                    <div class="user-info">
                        <div class="u-name">Admin Belqis</div>
                        <div class="u-role">Administrator</div>
                    </div>
                    <i class="ti ti-chevron-down" style="font-size:14px; color:#adb0c0;"></i>
                </div>
            </div>
        </div>

        {{-- ── CONTENT ── --}}
        <div class="content-area">

            <div class="page-heading">Dashboard Rental Playstation</div>
            <div class="page-sub">Selamat datang kembali, Belqis! Berikut ringkasan unit hari ini.</div>

            {{-- STAT CARDS --}}
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon si-purple"><i class="ti ti-device-gamepad-2"></i></div>
                        <div>
                            <div class="stat-num">{{ $totalUnit }}</div>
                            <div class="stat-label">Total Unit</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon si-green"><i class="ti ti-circle-check"></i></div>
                        <div>
                            <div class="stat-num">{{ $available }}</div>
                            <div class="stat-label">Tersedia</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon si-coral"><i class="ti ti-clock"></i></div>
                        <div>
                            <div class="stat-num">{{ $rented }}</div>
                            <div class="stat-label">Disewa</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon si-amber"><i class="ti ti-tool"></i></div>
                        <div>
                            <div class="stat-num">{{ $maintenance }}</div>
                            <div class="stat-label">Maintenance</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PS UNIT TABLE --}}
            <div class="section-card">
                <div class="section-header">
                    <div class="section-title">Data Unit Playstation</div>
                    <button class="btn-add" data-bs-toggle="modal" data-bs-target="#addModal">
                        <i class="ti ti-plus" style="font-size:16px;"></i> Tambah Unit
                    </button>
                </div>

                <div class="ps-grid">
                    @foreach ($playstations as $ps)
                        <div class="ps-card">

                            @if ($ps->gambar)
                                <img src="{{ asset('storage/' . $ps->gambar) }}" class="ps-card-img"
                                    alt="{{ $ps->nama_unit }}">
                            @else
                                <img src="https://placehold.co/400x300?text={{ $ps->tipe_ps }}" class="ps-card-img"
                                    alt="{{ $ps->nama_unit }}">
                            @endif

                            <div class="ps-card-body">
                                <div class="ps-name">{{ $ps->nama_unit }}</div>
                                <div><span class="ps-type-badge">{{ $ps->tipe_ps }}</span></div>
                                <div class="ps-price">Rp {{ number_format($ps->harga_sewa_per_hari) }}</div>
                                <div class="ps-price-sub">per hari</div>

                                @if ($ps->status == 'Available')
                                    <span class="status-badge sb-available">
                                        <span class="dot"></span> Tersedia
                                    </span>
                                @elseif ($ps->status == 'Disewa')
                                    <span class="status-badge sb-rented">
                                        <span class="dot"></span> Disewa
                                    </span>
                                @else
                                    <span class="status-badge sb-maintenance">
                                        <span class="dot"></span> Maintenance
                                    </span>
                                @endif
                            </div>

                            <div class="ps-card-footer">
                                <button class="act-btn edit" data-bs-toggle="modal" data-bs-target="#editModal"
                                    onclick="openEditModal({{ json_encode($ps) }})">
                                    <i class="ti ti-edit"></i> Edit
                                </button>
                                <button class="act-btn sewa">
                                    <i class="ti ti-device-gamepad-2"></i> Sewa
                                </button>

                                <form id="delete-form-{{ $ps->id }}" method="POST"
                                    action="/playstations/{{ $ps->id }}" style="display:none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                <button type="button" onclick="confirmDelete({{ $ps->id }})"
                                    class="act-btn hapus">
                                    <i class="ti ti-trash"></i> Hapus Unit
                                </button>
                            </div>

                        </div>
                    @endforeach
                </div>
            </div>

        </div>{{-- end content-area --}}
    </div>{{-- end main-wrap --}}


    {{-- ═══════════════════════════════ MODAL TAMBAH ═══════════════════════════════ --}}
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="/playstations" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Unit Playstation</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Unit</label>
                            <input name="nama_unit" class="form-control" placeholder="Contoh: PS5 Unit A">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Foto Unit</label>
                            <input type="file" name="gambar" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tipe Playstation</label>
                            <select name="tipe_ps" class="form-control">
                                <option>PS3</option>
                                <option>PS4</option>
                                <option>PS5</option>
                            </select>
                        </div>
                        <div class="mb-1">
                            <label class="form-label">Harga Sewa per Hari (Rp)</label>
                            <input name="harga_sewa_per_hari" type="number" class="form-control"
                                placeholder="Contoh: 100000">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-save">Simpan Unit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    {{-- ═══════════════════════════════ MODAL EDIT ═══════════════════════════════ --}}
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" id="formEdit" action="" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Unit Playstation</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Unit</label>
                            <input name="nama_unit" id="edit_nama_unit" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tipe Playstation</label>
                            <select name="tipe_ps" id="edit_tipe_ps" class="form-control">
                                <option value="PS3">PS3</option>
                                <option value="PS4">PS4</option>
                                <option value="PS5">PS5</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Harga Sewa per Hari (Rp)</label>
                            <input type="number" name="harga_sewa_per_hari" id="edit_harga" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" id="edit_status" class="form-control">
                                <option value="Available">Available</option>
                                <option value="Disewa">Disewa</option>
                                <option value="Maintenance">Maintenance</option>
                            </select>
                        </div>
                        <div class="mb-1">
                            <label class="form-label">Ganti Foto (opsional)</label>
                            <input type="file" name="gambar" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-cancel" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-save">Update Unit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    {{-- ═══════════════════════════════ SCRIPTS ═══════════════════════════════ --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus Unit?',
                text: 'Data tidak dapat dikembalikan',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya Hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#e05c42',
                cancelButtonColor: '#adb0c0'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }

        function openEditModal(data) {
            document.getElementById('formEdit').action = '/playstations/' + data.id;
            document.getElementById('edit_nama_unit').value = data.nama_unit;
            document.getElementById('edit_tipe_ps').value = data.tipe_ps;
            document.getElementById('edit_harga').value = data.harga_sewa_per_hari;
            document.getElementById('edit_status').value = data.status;
        }
    </script>

</body>

</html>
