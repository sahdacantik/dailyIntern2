<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - DailyIntern</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: whitesmoke;
            min-height: 100vh;
            color: #333;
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
            width: 100%;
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
            padding: 120px 30px 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .main-title {
            font-size: 32px;
            font-weight: 800;
            color: #333;
            margin-bottom: 35px;
            text-align: left;
            text-shadow: 0 2px 4px rgba(255, 255, 255, 0.3);
        }

        /* Search Bar with Suggestions */
        .search-container {
            position: relative;
            margin-bottom: 35px;
            max-width: 550px;
        }

        .search-box {
            width: 100%;
            padding: 18px 25px 18px 50px;
            border: 2px solid #c7e6f1;
            border-radius: 30px;
            font-size: 16px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .search-box:focus {
            outline: none;
            border-color: #afd0dd;
            box-shadow: 0 6px 25px rgba(175, 208, 221, 0.3);
            transform: translateY(-2px);
        }

        .search-box::placeholder {
            color: #999;
            font-style: italic;
        }

        .search-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #94bbc8;
            font-size: 20px;
        }

        .filter-container {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }

        .filter-container input {
            padding: 12px 18px;
            border-radius: 15px;
            border: 2px solid #c7e6f1;
            font-size: 14px;
            flex: 1;
            background: rgba(255, 255, 255, 0.95);
            transition: all 0.3s ease;
        }

        .filter-container input:focus {
            outline: none;
            border-color: #afd0dd;
            box-shadow: 0 4px 15px rgba(175, 208, 221, 0.2);
        }

        /* Table */
        .table-container {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 20px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
            overflow: hidden;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table thead {
            background: linear-gradient(135deg, #bacdd3 0%, #afd0dd 100%);
        }

        .table th {
            padding: 22px 18px;
            text-align: left;
            font-weight: 700;
            color: #333;
            font-size: 15px;
            border-right: 1px solid rgba(255, 255, 255, 0.3);
            text-shadow: 0 1px 2px rgba(255, 255, 255, 0.3);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table th:last-child {
            border-right: none;
        }

        .table tbody tr {
            border-bottom: 1px solid #e0f3f8;
            transition: all 0.3s ease;
            background: white;
        }

        .table tbody tr:nth-child(even) {
            background: rgba(240, 248, 251, 0.5);
        }

        .table tbody tr:hover {
            background: linear-gradient(135deg, rgba(224, 243, 248, 0.8) 0%, rgba(199, 230, 241, 0.6) 100%);
            transform: translateX(5px);
            box-shadow: 0 4px 15px rgba(175, 208, 221, 0.3);
        }

        .table td {
            padding: 20px 18px;
            font-size: 14px;
            color: #555;
            border-right: 1px solid #f0f8fb;
            vertical-align: middle;
        }

        .table td:last-child {
            border-right: none;
        }

        .table tbody tr:last-child {
            border-bottom: none;
        }

        /* Column Widths */
        .col-no {
            width: 60px;
            text-align: center;
            font-weight: 700;
            color: #94bbc8;
            font-size: 16px;
        }

        .col-nama {
            width: 180px;
            font-weight: 600;
            color: #333;
        }

        .col-tanggal {
            width: 120px;
            color: #666;
            font-weight: 500;
        }

        .col-universitas {
            width: 200px;
            color: #666;
        }

        .col-kegiatan {
            width: auto;
            min-width: 300px;
            line-height: 1.6;
            color: #555;
        }

        .col-status {
            width: 80px;
            text-align: center;
            font-size: 20px;
        }

        .col-detail {
            width: 100px;
            text-align: center;
        }

        /* Status Icon */
        .status-icon {
            display: inline-block;
            color: #4CAF50;
            font-size: 22px;
            animation: fadeIn 0.5s ease;
        }

        /* Detail Button */
        .detail-btn {
            background: linear-gradient(135deg, #afd0dd 0%, #94bbc8 100%);
            color: #333;
            border: none;
            padding: 10px 22px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(175, 208, 221, 0.3);
        }

        .detail-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(175, 208, 221, 0.5);
            background: linear-gradient(135deg, #94bbc8 0%, #bacdd3 100%);
        }

        .detail-btn:active {
            transform: translateY(-1px);
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(8px);
            animation: fadeIn 0.3s ease;
        }

        .modal-content {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(240, 248, 251, 0.95) 100%);
            margin: 50px auto;
            padding: 0;
            border-radius: 20px;
            width: 92%;
            max-width: 900px;
            max-height: 90vh;
            overflow: hidden;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(20px);
            animation: slideUp 0.4s ease;
        }

        .modal-header {
            background: linear-gradient(135deg, #bacdd3 0%, #afd0dd 100%);
            color: #333;
            padding: 25px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-title {
            font-size: 24px;
            font-weight: 700;
            text-shadow: 0 1px 2px rgba(255, 255, 255, 0.3);
        }

        .close-btn {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: #333;
            font-size: 24px;
            cursor: pointer;
            padding: 0;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .close-btn:hover {
            background: rgba(255, 255, 255, 0.4);
            transform: scale(1.1) rotate(90deg);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .modal-body {
            padding: 35px;
            max-height: 65vh;
            overflow-y: auto;
        }

        .modal-body p {
            margin-bottom: 15px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .modal-body strong {
            color: #333;
            min-width: 150px;
            font-weight: 700;
        }

        .modal-body span {
            color: #555;
            flex: 1;
            line-height: 1.6;
        }

        .modal-footer {
            padding: 25px 35px;
            background: linear-gradient(135deg, rgba(240, 248, 251, 0.9) 0%, rgba(224, 243, 248, 0.8) 100%);
            display: flex;
            justify-content: flex-end;
            gap: 18px;
            border-top: 2px solid rgba(199, 230, 241, 0.5);
            backdrop-filter: blur(10px);
        }

        .cancel-btn {
            background: linear-gradient(135deg, #bacdd3 0%, #c7e6f1 100%);
            color: #333;
            border: none;
            padding: 15px 28px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .cancel-btn:hover {
            background: linear-gradient(135deg, #c7e6f1 0%, #e0f3f8 100%);
            transform: translateY(-2px);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: #94bbc8;
        }

        .empty-state-icon {
            font-size: 64px;
            margin-bottom: 25px;
            opacity: 0.7;
        }

        .empty-state-text {
            font-size: 20px;
            font-weight: 600;
        }

        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Scroll styling for webkit browsers */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(199, 230, 241, 0.3);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #afd0dd 0%, #94bbc8 100%);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #94bbc8 0%, #bacdd3 100%);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header {
                padding: 15px 18px;
            }

            .page-title {
                font-size: 20px;
            }

            .container {
                padding: 100px 20px 20px;
            }

            .main-title {
                font-size: 24px;
                margin-bottom: 25px;
            }

            .search-box {
                padding: 15px 20px 15px 45px;
                font-size: 14px;
            }

            .filter-container {
                flex-direction: column;
            }

            .table-container {
                overflow-x: auto;
            }

            .table {
                min-width: 900px;
            }

            .table th,
            .table td {
                padding: 15px 10px;
                font-size: 13px;
            }

            .modal-content {
                width: 96%;
                margin: 20px auto;
            }

            .modal-body p {
                flex-direction: column;
            }

            .modal-body strong {
                min-width: auto;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <span class="back-btn" onclick="window.history.back()">←</span>
            <h1 class="page-title">Manajemen Kegiatan Magang</h1>
        </div>
    </div>

    <div class="container">
        <h2 class="main-title">📋 Daftar Logbook Harian Peserta Magang</h2>

        <div class="filter-container">
            <input type="text" id="filterNama" placeholder="Filter berdasarkan Nama">
            <input type="text" id="filterUniversitas" placeholder="Filter berdasarkan Universitas">
        </div>

        <div class="table-container">
            <table class="table" id="logbookTable" data-logbooks='@json($logbooks)'>
                <thead>
                    <tr>
                        <th class="col-no">No</th>
                        <th class="col-nama">Nama Peserta</th>
                        <th class="col-tanggal">Tanggal</th>
                        <th class="col-universitas">Universitas/Sekolah</th>
                        <th class="col-kegiatan">Kegiatan Terakhir</th>
                        <th class="col-status">Status</th>
                        <th class="col-detail">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logbooks as $index => $logbook)
                    <tr>
                        <td class="col-no">{{ $index + 1 }}</td>
                        <td class="col-nama">{{ $logbook->user->peserta->nama ?? '-' }}</td>
                        <td class="col-tanggal">{{ \Carbon\Carbon::parse($logbook->date)->format('d M Y') }}</td>
                        <td class="col-universitas">{{ $logbook->user->peserta->universitas ?? '-' }}</td>
                        <td class="col-kegiatan">{{ \Illuminate\Support\Str::limit($logbook->description, 80) }}</td>
                        <td class="col-status">
                            <span class="status-icon">✓</span>
                        </td>
                        <td class="col-detail">
                            <button class="detail-btn" data-id="{{ $logbook->id }}" onclick="showDetail(this)">Detail</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Detail -->
    <div id="detailModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">📋 Detail Laporan Kegiatan</h2>
                <button class="close-btn" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <p><strong>Nama:</strong> <span id="detailNama"></span></p>
                <p><strong>Universitas:</strong> <span id="detailUniversitas"></span></p>
                <p><strong>Tanggal:</strong> <span id="detailTanggal"></span></p>
                <p><strong>Kegiatan:</strong> <span id="detailKegiatan"></span></p>
            </div>
            <div class="modal-footer">
                <button class="cancel-btn" onclick="closeModal()">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        const filterNama = document.getElementById('filterNama');
        const filterUniversitas = document.getElementById('filterUniversitas');
        const table = document.getElementById('logbookTable').getElementsByTagName('tbody')[0];

        function filterTable() {
            const namaValue = filterNama.value.toLowerCase();
            const universitasValue = filterUniversitas.value.toLowerCase();

            Array.from(table.rows).forEach(row => {
                const nama = row.cells[1].textContent.toLowerCase();
                const universitas = row.cells[3].textContent.toLowerCase();

                if (nama.includes(namaValue) && universitas.includes(universitasValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        filterNama.addEventListener('input', filterTable);
        filterUniversitas.addEventListener('input', filterTable);

        function showDetail(button) {
            const logbooks = JSON.parse(document.getElementById('logbookTable').dataset.logbooks);
            const id = button.dataset.id;
            const logbook = logbooks.find(l => l.id == id);

            if (!logbook) return;

            document.getElementById('detailNama').textContent = logbook.user.peserta.nama;
            document.getElementById('detailUniversitas').textContent = logbook.user.peserta.universitas;
            document.getElementById('detailTanggal').textContent = new Date(logbook.date).toLocaleDateString('id-ID', {
                day: '2-digit', month: 'long', year: 'numeric'
            });
            document.getElementById('detailKegiatan').textContent = logbook.description;

            document.getElementById('detailModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('detailModal').style.display = 'none';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('detailModal');
            if (event.target === modal) {
                closeModal();
            }
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });

        // Add staggered animation on load
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                document.querySelectorAll('.table tbody tr').forEach((row, index) => {
                    row.style.animation = `fadeInUp 0.5s ease forwards ${index * 0.08}s`;
                    row.style.opacity = '0';
                    setTimeout(() => {
                        row.style.opacity = '1';
                    }, index * 80);
                });
            }, 300);
        });
    </script>
</body>
</html>