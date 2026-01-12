<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Peserta</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --color-1: #e0f3f8;
            --color-2: #c7e6f1;
            --color-3: #afd0dd;
            --color-4: #bacdd3;
            --color-5: #94bbc8;
        }
        
        body {
            background: linear-gradient(135deg, var(--color-1) 0%, var(--color-2) 50%, var(--color-3) 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 999;
            background: linear-gradient(135deg, #bacdd3 0%, #94bbc8 100%);
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .back-btn {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            font-size: 20px;
            cursor: pointer;
            color: #333;
            transition: all 0.3s ease;
            padding: 10px 12px;
            border-radius: 12px;
            backdrop-filter: blur(10px);
            font-weight: bold;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.4);
            border-color: rgba(255, 255, 255, 0.6);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        .page-title {
            font-size: 26px;
            font-weight: 700;
            color: black;
            text-shadow: 0 2px 4px rgba(255, 255, 255, 0.3);
        }

        .container {
            padding: 120px 30px 40px;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .main-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(148, 187, 200, 0.3);
            margin-top: 2rem;
            margin-bottom: 2rem;
            padding: 2rem;
        }
        
        .page-header {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
        }
        
        .page-header h2 {
            color: var(--color-5);
            font-weight: 700;
            font-size: 2.5rem;
            text-shadow: 2px 2px 4px rgba(148, 187, 200, 0.3);
            margin-bottom: 0.5rem;
        }
        
        .page-header::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, var(--color-3), var(--color-5));
            border-radius: 2px;
        }
        
        .custom-card {
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(148, 187, 200, 0.2);
            transition: all 0.3s ease;
            margin-bottom: 2rem;
        }
        
        .custom-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(148, 187, 200, 0.3);
        }
        
        .custom-card-header {
            background: linear-gradient(135deg, var(--color-3), var(--color-4));
            color: white;
            font-weight: 600;
            border-radius: 15px 15px 0 0 !important;
            padding: 1rem 1.5rem;
            border: none;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }
        
        .form-control, .form-select {
            border: 2px solid transparent;
            background: rgba(224, 243, 248, 0.3);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--color-5);
            box-shadow: 0 0 0 0.25rem rgba(148, 187, 200, 0.25);
            background: rgba(255, 255, 255, 0.9);
        }
        
        .btn-custom-primary {
            background: linear-gradient(135deg, var(--color-4), var(--color-5));
            border: none;
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(148, 187, 200, 0.3);
        }
        
        .btn-custom-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(148, 187, 200, 0.4);
            background: linear-gradient(135deg, var(--color-5), var(--color-4));
            color: white;
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #ffeaa7, #fdcb6e);
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: 500;
        }
        
        .btn-warning:hover {
            background: linear-gradient(135deg, #fdcb6e, #e17055);
            color: white;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #fab1a0, #e17055);
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: 500;
        }
        
        .btn-success {
            background: linear-gradient(135deg, #00b894, #00cec9);
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0, 184, 148, 0.3);
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 184, 148, 0.4);
            background: linear-gradient(135deg, #00cec9, #55a3ff);
            color: white;
        }
        
        .table-container {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(148, 187, 200, 0.2);
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead th {
            background: linear-gradient(135deg, var(--color-3), var(--color-4));
            color: white;
            border: none;
            padding: 1rem;
            font-weight: 600;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }
        
        .table tbody tr {
            transition: all 0.3s ease;
        }
        
        .table tbody tr:hover {
            background: rgba(224, 243, 248, 0.5);
            transform: scale(1.01);
        }
        
        .table tbody td {
            padding: 1rem;
            border-color: rgba(148, 187, 200, 0.2);
            vertical-align: middle;
        }
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
        }
        
        .status-pending {
            background: linear-gradient(135deg, #ffeaa7, #fdcb6e);
            color: white;
        }
        
        .status-sedang_magang {
            background: linear-gradient(135deg, var(--color-3), var(--color-4));
            color: white;
        }
        
        .status-selesai {
            background: linear-gradient(135deg, #00b894, #00cec9);
            color: white;
        }
        
        .filter-section {
            background: rgba(224, 243, 248, 0.5);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(148, 187, 200, 0.3);
        }
        
        .section-title {
            color: var(--color-5);
            font-weight: 600;
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #00b894, #00cec9);
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: 500;
        }
        
        .kuota-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(148, 187, 200, 0.3);
            margin-top: 3rem; /* Jaga margin atas ini untuk pemisahan */
            padding: 2rem;
        }
        
        .modal-content {
            border-radius: 15px;
            border: none;
        }
        
        .modal-header {
            background: linear-gradient(135deg, var(--color-3), var(--color-4));
            color: white;
            border-radius: 15px 15px 0 0;
        }
        
        .icon-section {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .feature-icon {
            display: inline-block;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--color-3), var(--color-4));
            border-radius: 50%;
            line-height: 60px;
            color: white;
            font-size: 1.5rem;
            margin: 0 1rem;
            box-shadow: 0 5px 15px rgba(148, 187, 200, 0.3);
            transition: all 0.3s ease;
        }
        
        .feature-icon:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(148, 187, 200, 0.4);
        }
        
        /* CSS Tambahan untuk Merapikan Kolom Aksi */
        .table-action-cell {
            padding: 0.5rem 0.5rem !important; /* Kurangi padding di sel action */
            width: 1%;
            white-space: nowrap; 
        }

        .action-buttons-group {
            gap: 0.25rem !important; /* Mengurangi jarak antar tombol aksi jadi sangat rapat */
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div class="header-left">
            <span class="back-btn" onclick="window.history.back()">←</span>
            <h1 class="page-title">Manajemen Peserta Magang</h1>
        </div>
    </div>
    <div class="main-container">
        {{-- ALERT --}}
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif

        {{-- FILTER & SEARCH --}}
        <div class="filter-section">
            <h5 class="section-title">
                <i class="fas fa-filter me-2"></i>Filter & Pencarian
            </h5>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="filterStatus" class="form-label fw-semibold">
                        <i class="fas fa-tasks me-1"></i>Filter berdasarkan status:
                    </label>
                    <select id="filterStatus" class="form-select" onchange="filterAndSearch()">
                        <option value="all">Semua Status</option>
                        <option value="pending">Belum Magang</option>
                        <option value="sedang_magang">Sedang Magang</option>
                        <option value="selesai">Sudah Magang</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="searchBar" class="form-label fw-semibold">
                        <i class="fas fa-search me-1"></i>Cari berdasarkan nama atau universitas:
                    </label>
                    <input type="text" id="searchBar" class="form-control" placeholder="Ketik untuk mencari..." onkeyup="filterAndSearch()">
                </div>
            </div>

            {{-- DATE FILTER --}}
            <div class="row">
                <div class="col-md-6">
                    <label for="startDateFilter" class="form-label fw-semibold">
                        <i class="fas fa-calendar-alt me-1"></i>Tanggal Mulai Setelah:
                    </label>
                    <input type="date" id="startDateFilter" class="form-control" onchange="filterAndSearch()">
                </div>
                <div class="col-md-6">
                    <label for="endDateFilter" class="form-label fw-semibold">
                        <i class="fas fa-calendar-check me-1"></i>Tanggal Selesai Sebelum:
                    </label>
                    <input type="date" id="endDateFilter" class="form-control" onchange="filterAndSearch()">
                </div>
            </div>
        </div>

        {{-- BUTTON TAMBAH PESERTA & DOWNLOAD --}}
        <div class="text-center mb-4">
            <button type="button" class="btn btn-custom-primary btn-lg me-3" data-bs-toggle="modal" data-bs-target="#addPesertaModal">
                <i class="fas fa-user-plus me-2"></i>Tambah Peserta Baru
            </button>
            <button type="button" class="btn btn-success btn-lg" onclick="downloadExcel()">
                <i class="fas fa-file-excel me-2"></i>Download Excel
            </button>
        </div>
        
        {{-- TABEL PESERTA --}}
        <div class="table-container">
            <div class="p-3">
                <h5 class="section-title mb-0">
                    <i class="fas fa-table me-2"></i>Daftar Peserta
                </h5>
            </div>
            <table class="table table-hover" id="pesertaTable">
                <thead>
                <tr>
                    <th><i class="fas fa-user me-1"></i>Nama</th>
                    <th><i class="fas fa-university me-1"></i>Universitas</th>
                    <th><i class="fas fa-graduation-cap me-1"></i>Prodi</th>
                    <th><i class="fas fa-calendar-alt me-1"></i>Tanggal Mulai</th>
                    <th><i class="fas fa-calendar-check me-1"></i>Tanggal Selesai</th>
                    <th><i class="fas fa-info-circle me-1"></i>Status</th>
                    <th><i class="fas fa-cogs me-1"></i>Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse($pesertas as $p)
                    <tr data-status="{{ $p->status }}" data-nama="{{ strtolower($p->nama) }}" data-universitas="{{ strtolower($p->universitas) }}" data-tanggal-mulai="{{ $p->tanggal_mulai }}" data-tanggal-selesai="{{ $p->tanggal_selesai }}">
                        <td><strong>{{ $p->nama }}</strong></td>
                        <td>{{ $p->universitas }}</td>
                        <td>{{ $p->prodi }}</td>
                        <td>{{ $p->tanggal_mulai }}</td>
                        <td>{{ $p->tanggal_selesai }}</td>
                        <td>
                            <span class="status-badge status-{{ $p->status }}">
                                {{ $p->status }}
                            </span>
                        </td>
                        <td class="table-action-cell">
                            <div class="d-flex action-buttons-group">
                                {{-- TOMBOL EDIT --}}
                                <button type="button"
                                            class="btn btn-warning btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editModal"
                                            data-id="{{ $p->id }}"
                                            data-nama="{{ $p->nama }}"
                                            data-universitas="{{ $p->universitas }}"
                                            data-prodi="{{ $p->prodi }}"
                                            data-tanggal_mulai="{{ $p->tanggal_mulai }}"
                                            data-tanggal_selesai="{{ $p->tanggal_selesai }}">
                                    <i class="fas fa-edit me-1"></i>Edit
                                </button>

                                {{-- HAPUS --}}
                                <form action="{{ route('admin.peserta.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash-alt me-1"></i>Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada peserta terdaftar</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    {{-- BARU DIPINDAH DI SINI: KUOTA MAGANG (di luar main-container) --}}
    {{-- Perhatikan bahwa blok ini dipindahkan di luar `main-container` yang sebelumnya, 
        namun tetap berada di dalam `div class="container"` yang lebih besar. 
        Karena CSS-nya sudah ada, tata letaknya akan tetap rapi. --}}
    <div class="kuota-container">
        <div class="page-header">
            <h4 class="section-title text-center">
                <i class="fas fa-chart-bar me-2"></i>Antrian Magang per Bulan
            </h4>
        </div>
        <div class="table-container">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th><i class="fas fa-calendar me-1"></i>Bulan</th>
                        <th><i class="fas fa-users me-1"></i>Kuota Maksimal</th>
                        <th><i class="fas fa-user-check me-1"></i>Jumlah Terisi</th>
                        <th><i class="fas fa-user-plus me-1"></i>Sisa Kuota</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($kuotas as $k)
                    <tr>
                        <td><strong>{{ \Carbon\Carbon::createFromFormat('Y-m', $k->bulan)->translatedFormat('F Y') }}</strong></td>

                        <td>
                            <span class="badge bg-primary rounded-pill fs-6">{{ $k->kuota_maksimal }}</span>
                        </td>
                        <td>
                            <span class="badge bg-success rounded-pill fs-6">{{ $k->jumlah_terisi }}</span>
                        </td>
                        <td>
                            <span class="badge bg-warning rounded-pill fs-6">{{ $k->kuota_maksimal - $k->jumlah_terisi }}</span>
                        </td>
                    </tr>
                @empty
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ===== Modal Tambah Peserta ===== --}}
<div class="modal fade" id="addPesertaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin.peserta.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-user-plus me-2"></i>Tambah Peserta Baru
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-user me-1"></i>Nama
                            </label>
                            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-university me-1"></i>Universitas
                            </label>
                            <input type="text" name="universitas" class="form-control" placeholder="Nama universitas" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-graduation-cap me-1"></i>Program Studi
                            </label>
                            <input type="text" name="prodi" class="form-control" placeholder="Program studi" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-3">
                            </div>
                        <div class="col-md-3">
                            </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-calendar-alt me-1"></i>Tanggal Mulai
                            </label>
                            <input type="date" name="tanggal_mulai" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-calendar-check me-1"></i>Tanggal Selesai
                            </label>
                            <input type="date" name="tanggal_selesai" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-custom-primary">
                        <i class="fas fa-plus-circle me-1"></i>Tambah Peserta
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ===== Modal Edit (CUMA 1X, GLOBAL) ===== --}}
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" id="editForm">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-user-edit me-2"></i>Edit Peserta
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-user me-1"></i>Nama
                            </label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-university me-1"></i>Universitas
                            </label>
                            <input type="text" name="universitas" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-graduation-cap me-1"></i>Program Studi
                            </label>
                            <input type="text" name="prodi" class="form-control" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-calendar-alt me-1"></i>Tanggal Mulai
                            </label>
                            <input type="date" name="tanggal_mulai" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-calendar-check me-1"></i>Tanggal Selesai
                            </label>
                            <input type="date" name="tanggal_selesai" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-custom-primary">
                        <i class="fas fa-save me-1"></i>Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- JS Bootstrap + Script isi data modal --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function filterAndSearch() {
        const filter = document.getElementById('filterStatus').value.toLowerCase();
        const search = document.getElementById('searchBar').value.toLowerCase();
        const startDate = document.getElementById('startDateFilter').value;
        const endDate = document.getElementById('endDateFilter').value;
        const rows = document.querySelectorAll('#pesertaTable tbody tr');

        rows.forEach((row) => {
            const status = (row.getAttribute('data-status') || '').trim().toLowerCase();
            const nama = (row.getAttribute('data-nama') || '').trim().toLowerCase();
            const universitas = (row.getAttribute('data-universitas') || '').trim().toLowerCase();
            const rowStartDate = row.getAttribute('data-tanggal-mulai');
            const rowEndDate = row.getAttribute('data-tanggal-selesai');

            const matchesStatus = (filter === 'all' || status === filter);
            const matchesSearch = (nama.includes(search) || universitas.includes(search));
            const matchesDate = 
                (!startDate || new Date(rowStartDate) >= new Date(startDate)) &&
                (!endDate || new Date(rowEndDate) <= new Date(endDate));

            row.style.display = (matchesStatus && matchesSearch && matchesDate) ? '' : 'none';
        });
    }

    // Terapkan filter saat halaman load
    document.addEventListener('DOMContentLoaded', filterAndSearch);

    // Script untuk modal edit
    const editModal = document.getElementById('editModal');
    editModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const nama = button.getAttribute('data-nama');
        const universitas = button.getAttribute('data-universitas');
        const prodi = button.getAttribute('data-prodi');
        const tanggalMulai = button.getAttribute('data-tanggal_mulai');
        const tanggalSelesai = button.getAttribute('data-tanggal_selesai');

        const form = editModal.querySelector('#editForm');
        form.action = `/admin/peserta/${id}`;
        
        form.querySelector('input[name="nama"]').value = nama;
        form.querySelector('input[name="universitas"]').value = universitas;
        form.querySelector('input[name="prodi"]').value = prodi;
        form.querySelector('input[name="tanggal_mulai"]').value = tanggalMulai;
        form.querySelector('input[name="tanggal_selesai"]').value = tanggalSelesai;
    });

    // Function untuk download Excel
    function downloadExcel() {
        // Ambil data dari tabel
        const table = document.getElementById('pesertaTable');
        const rows = table.querySelectorAll('tbody tr:not([style*="display: none"])'); // hanya ambil yang tidak di-hide oleh filter
        
        if (rows.length === 0 || (rows.length === 1 && rows[0].cells[0].colSpan === 7)) {
            alert('Tidak ada data untuk di-download!');
            return;
        }

        let csvContent = '\uFEFF'; // BOM untuk UTF-8
        csvContent += 'Nama,Universitas,Program Studi,Tanggal Mulai,Tanggal Selesai,Status\n';
        
        const dataRows = [];
        rows.forEach(row => {
            if (row.cells.length > 1) { // Skip empty row
                const nama = row.cells[0].textContent.trim();
                const universitas = row.cells[1].textContent.trim();
                const prodi = row.cells[2].textContent.trim();
                // Index 3 dan 4 untuk Tanggal Mulai dan Selesai (perhatikan index kolom!)
                const tanggalMulai = row.cells[3].textContent.trim(); 
                const tanggalSelesai = row.cells[4].textContent.trim(); 
                const status = row.cells[6].textContent.trim(); 
                
                dataRows.push(`"${nama}","${universitas}","${prodi}","${tanggalMulai}","${tanggalSelesai}","${status}"`);
            }
        });

        csvContent += dataRows.join('\n');


        // Create download link
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        link.setAttribute('href', url);
        link.setAttribute('download', `data_peserta_magang_${new Date().toISOString().split('T')[0]}.csv`);
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
</script>
</body>
</html>