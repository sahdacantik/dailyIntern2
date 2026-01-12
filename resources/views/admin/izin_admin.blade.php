<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Izin Magang</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e0f3f8 0%, #c7e6f1 100%);
            min-height: 100vh;
            padding: 20px;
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
            color: #333;
            text-shadow: 0 2px 4px rgba(255, 255, 255, 0.3);
        }

        /* Main Content */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 130px 30px 30px;
        }

        .filter-section {
            background: #f8fbfd;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            border: 1px solid #e0f3f8;
        }

        .filter-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 15px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
        }

        .filter-group label {
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
        }

        .filter-group label::before {
            content: '≡';
            margin-right: 8px;
            font-size: 18px;
            color: #94bbc8;
        }

        .filter-group select,
        .filter-group input {
            padding: 12px 15px;
            border: 2px solid #e0f3f8;
            border-radius: 10px;
            font-size: 14px;
            background: white;
            transition: all 0.3s;
            color: #666;
        }

        .filter-group select:focus,
        .filter-group input:focus {
            outline: none;
            border-color: #94bbc8;
            background: #f0f9fc;
        }

        .search-input {
            position: relative;
        }

        .search-input::before {
            content: '🔍';
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
        }

        .search-input input {
            padding-left: 45px;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 15px;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-download {
            background: linear-gradient(135deg, #94bbc8 0%, #7ea9b8 100%);
            color: white;
        }

        .btn-download:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(148, 187, 200, 0.4);
        }

        .table-header {
            font-size: 18px;
            color: #94bbc8;
            margin-bottom: 15px;
            font-weight: 600;
            display: flex;
            align-items: center;
        }

        .table-header::before {
            content: '☰';
            margin-right: 10px;
            font-size: 22px;
        }

        .table-container {
            overflow-x: auto;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        thead {
            background: linear-gradient(135deg, #afd0dd 0%, #94bbc8 100%);
        }

        thead th {
            padding: 18px 15px;
            text-align: left;
            font-weight: 600;
            color: white;
            font-size: 14px;
            border-bottom: 3px solid #7ea9b8;
        }

        tbody tr {
            border-bottom: 1px solid #e0f3f8;
            transition: all 0.3s;
        }

        tbody tr:hover {
            background: #f0f9fc;
            transform: scale(1.01);
        }

        tbody td {
            padding: 16px 15px;
            color: #333;
            font-size: 14px;
        }

        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
            text-align: center;
            min-width: 120px;
        }

        .status-menunggu {
            background: linear-gradient(135deg, #c7e6f1 0%, #afd0dd 100%);
            color: #5a8a9c;
        }

        .status-disetujui {
            background: linear-gradient(135deg, #94bbc8 0%, #7ea9b8 100%);
            color: white;
        }

        .status-ditolak {
            background: linear-gradient(135deg, #f8c7c7 0%, #f0a8a8 100%);
            color: #c54444;
        }

        .action-btns {
            display: flex;
            gap: 8px;
        }

        .btn-action {
            padding: 8px 15px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-approve {
            background: linear-gradient(135deg, #94bbc8 0%, #7ea9b8 100%);
            color: white;
        }

        .btn-approve:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(148, 187, 200, 0.4);
        }

        .btn-reject {
            background: linear-gradient(135deg, #f0a8a8 0%, #e88888 100%);
            color: white;
        }

        .btn-reject:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(240, 168, 168, 0.4);
        }

        .btn-apply-filter {
            background: linear-gradient(135deg, #7ea9b8 0%, #94bbc8 100%);
            color: white;
        }

        .btn-apply-filter:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(148, 187, 200, 0.4);
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #94bbc8;
            font-size: 16px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }

            h1 {
                font-size: 24px;
            }

            .filter-row {
                grid-template-columns: 1fr;
            }

            .table-container {
                overflow-x: scroll;
            }

            table {
                min-width: 900px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <span class="back-btn" onclick="window.history.back()">←</span>
            <h1 class="page-title">Manajemen Izin</h1>
        </div>
    </div>

    <div class="container">
        <div class="filter-section">
            <div class="filter-row">
                <div class="filter-group">
                    <label>Filter berdasarkan status:</label>
                    <select id="statusFilter">
                        <option value="">Semua Status</option>
                        <option value="menunggu">Menunggu Persetujuan</option>
                        <option value="disetujui">Disetujui</option>
                        <option value="ditolak">Ditolak</option>
                    </select>
                </div>

                <div class="filter-group search-input">
                    <label>Cari berdasarkan nama atau universitas:</label>
                    <input type="text" placeholder="Ketik untuk mencari..." id="searchInput">
                </div>
            </div>

            <div class="action-buttons">
                <button class="btn btn-download" onclick="downloadExcel()">
                    📥 Download Excel
                </button>

                <button class="btn btn-apply-filter" onclick="applyFilter()">
                    🔎 Terapkan Filter
                </button>
            </div>
        </div>

        <div class="table-header">Daftar Pengajuan Izin</div>
        <div class="table-container"> <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Universitas</th>
                    <th>Jenis Izin</th>
                    <th>Alasan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($izins as $izin)
                    <tr>
                        <td>{{ $izin->user->name }}</td>
                        <td>{{ $izin->user->universitas ?? '-' }}</td>
                        <td>{{ $izin->jenis_izin }}</td>
                        <td>{{ $izin->alasan }}</td>

                        <td>
                            <span class="status-badge status-{{ strtolower($izin->status) }}"> {{ strtoupper($izin->status) }}
                            </span>
                        </td>

                        <td>
                            <div class="action-btns"> @if ($izin->status == 'menunggu')
                                    <form method="POST" action="{{ route('admin.izin.setuju', $izin->id) }}">
                                        @csrf
                                        <button type="submit" class="btn-action btn-approve">✔ Setuju</button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.izin.tolak', $izin->id) }}">
                                        @csrf
                                        <button type="submit" class="btn-action btn-reject">✖ Tolak</button>
                                    </form>
                                @else
                                    —
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="no-data">Tidak ada data izin ditemukan.</td> </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        function downloadExcel() {
            const table = document.querySelector("table"); // pilih tabel izin
            const html = table.outerHTML.replace(/ /g, '%20');

            const fileName = "data_izin.xls";

            const a = document.createElement('a');
            a.href = 'data:application/vnd.ms-excel,' + html;
            a.download = fileName;
            a.click();
        }

        // Filter dan search functionality
        function applyFilter() {
            const statusValue = document.getElementById('statusFilter').value.toLowerCase();
            const searchValue = document.getElementById('searchInput').value.toLowerCase();

            const rows = document.querySelectorAll("tbody tr");

            rows.forEach(row => {
                const nama = row.children[0].innerText.toLowerCase();
                const universitas = row.children[1].innerText.toLowerCase();
                const status = row.children[4].innerText.toLowerCase();

                // cek status
                const matchStatus = statusValue === "" || status.includes(statusValue);

                // cek search
                const matchSearch =
                    nama.includes(searchValue) ||
                    universitas.includes(searchValue);

                // tampilkan atau sembunyikan
                if (matchStatus && matchSearch) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            });
        }
    </script>
</body>
</html>