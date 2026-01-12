<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi Magang DPRD Kota Bogor</title>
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

        /* Main Content */
        .main-content {
            padding: 120px 30px 40px;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Control Section */
        .control-section {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(255, 255, 255, 0.7) 100%);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            display: flex;
            gap: 40px;
            align-items: flex-end;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .control-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .control-label {
            font-size: 16px;
            font-weight: 600;
            color: #0f2a36;
            margin-bottom: 4px;
        }

        .date-input, .status-select {
            padding: 14px 18px;
            border: 2px solid #afd0dd;
            border-radius: 12px;
            font-size: 15px;
            background: rgba(255, 255, 255, 0.8);
            transition: all 0.3s ease;
            color: #0f2a36;
            font-weight: 500;
        }

        .date-input:focus, .status-select:focus {
            outline: none;
            border-color: #94bbc8;
            background: white;
            box-shadow: 0 0 0 4px rgba(148, 187, 200, 0.1);
            transform: translateY(-2px);
        }

        .status-select {
            width: 200px;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg width='12' height='8' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M0 0l6 8 6-8z' fill='%23666'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 18px center;
            background-size: 12px 8px;
        }

        .control-buttons {
            display: flex;
            gap: 15px;
            align-items: flex-end;
        }

        .go-btn, .reset-btn {
            padding: 14px 28px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .go-btn {
            background: linear-gradient(135deg, #94bbc8 0%, #afd0dd 100%);
            color: white;
            box-shadow: 0 8px 20px rgba(148, 187, 200, 0.3);
        }

        .reset-btn {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            color: #6c757d;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .go-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(148, 187, 200, 0.4);
            background: linear-gradient(135deg, #afd0dd 0%, #94bbc8 100%);
        }

        .reset-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
            background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
            color: #495057;
        }

        /* Filter Info */
        .filter-info {
            background: linear-gradient(135deg, #c7e6f1, #afd0dd);
            border-left: 5px solid #94bbc8;
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            font-size: 15px;
            color: #0f2a36;
            font-weight: 500;
            display: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .filter-info.show {
            display: block;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Table Section */
        .table-section {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.8) 100%);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            overflow-x: auto;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        th {
            background: linear-gradient(135deg, #bacdd3 0%, #afd0dd 100%);
            padding: 18px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 15px;
            color: white;
            border: none;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: relative;
        }

        th:first-child {
            border-radius: 15px 0 0 0;
        }

        th:last-child {
            border-radius: 0 15px 0 0;
        }

        td {
            padding: 18px 15px;
            font-size: 14px;
            color: #0f2a36;
            border-bottom: 1px solid rgba(175, 208, 221, 0.3);
            vertical-align: middle;
            font-weight: 500;
        }

        tbody tr {
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.5);
        }

        tbody tr:nth-child(even) {
            background: rgba(231, 243, 248, 0.3);
        }

        tbody tr:hover {
            background: linear-gradient(135deg, #c7e6f1 0%, #afd0dd 100%);
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        tbody tr.hidden {
            display: none;
        }

        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-hadir {
            background: linear-gradient(135deg, #c7e6f1, #afd0dd);
            color: #0f2a36;
        }

        .status-sakit {
            background: linear-gradient(135deg, #ff6b6b, #ee5a52);
            color: white;
        }

        .status-izin {
            background: linear-gradient(135deg, #ffd93d, #ffcd02);
            color: #333;
        }

        .status-alpa {
            background: linear-gradient(135deg, #94bbc8, #bacdd3);
            color: white;
        }

        .status-belum {
            background: linear-gradient(135deg, #e0f3f8, #c7e6f1);
            color: #0f2a36;
        }

        .time-badge {
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 600;
            display: inline-block;
            margin: 2px;
            text-transform: uppercase;
        }

        .time-tepat {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
        }

        .time-telat {
            background: linear-gradient(135deg, #FF9800, #F57C00);
            color: white;
        }

        .time-info {
            font-size: 12px;
            color: #666;
            display: block;
            margin-top: 4px;
            font-weight: 500;
        }

        .attendance-cell {
            min-width: 140px;
        }

        .lihat-bukti-btn {
            background: linear-gradient(135deg, #afd0dd, #94bbc8);
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .lihat-bukti-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(148, 187, 200, 0.3);
            background: linear-gradient(135deg, #94bbc8, #bacdd3);
        }

        /* Export Section */
        .export-section {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 25px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(255, 255, 255, 0.7) 100%);
            backdrop-filter: blur(20px);
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .export-text {
            font-size: 18px;
            color: #0f2a36;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .export-btn {
            padding: 15px 25px;
            border: none;
            border-radius: 15px;
            font-size: 14px;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .export-excel {
            background: linear-gradient(135deg, #1F7A1F, #4CAF50);
            color: white;
        }

        .export-excel:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(76, 175, 80, 0.4);
            background: linear-gradient(135deg, #4CAF50, #66BB6A);
        }

        /* Column widths */
        .col-no { width: 60px; }
        .col-nama { width: 160px; }
        .col-tanggal { width: 120px; }
        .col-masuk { width: 160px; }
        .col-pulang { width: 160px; }
        .col-status { width: 120px; }
        .col-bukti { width: 120px; }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }

        .empty-state h3 {
            font-size: 24px;
            margin-bottom: 10px;
            color: #94bbc8;
        }

        .empty-state p {
            font-size: 16px;
            margin-bottom: 20px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .control-section {
                flex-direction: column;
                align-items: stretch;
                gap: 20px;
            }
            
            .control-buttons {
                flex-direction: column;
                gap: 10px;
            }
            
            .main-content {
                padding: 15px;
                padding-top: 100px;
            }
            
            .header {
                padding: 15px 20px;
            }
            
            .header-title {
                font-size: 18px;
            }

            .page-title {
                font-size: 22px;
            }

            table {
                font-size: 12px;
            }

            th, td {
                padding: 12px 8px;
            }

            .export-section {
                flex-direction: column;
                gap: 15px;
            }

            .export-btn {
                width: 100%;
                justify-content: center;
            }
        }

        /* Loading animation */
        .loading {
            opacity: 0.6;
            pointer-events: none;
        }

        /* Notification styles */
        .notification {
            position: fixed;
            top: 100px;
            right: 30px;
            padding: 15px 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            z-index: 10000;
            font-weight: 500;
            color: white;
        }

        .notification.success {
            background: linear-gradient(135deg, #4CAF50, #45a049);
        }

        .notification.info {
            background: linear-gradient(135deg, #2196F3, #1976D2);
        }

        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @keyframes slideOutRight {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <span class="back-btn" onclick="window.history.back()">←</span>
            <h1 class="page-title">Manajemen Kehadiran</h1>
        </div>
    </div>

    <div class="main-content">
        <div class="control-section">
            <form action="{{ route('admin.absensi_admin') }}" method="GET" class="filter-form">
            <div class="control-group">
                <label class="control-label">Tanggal</label>
                <input type="date" name="tanggal" class="date-input" 
                    value="{{ $selectedTanggal ?? '' }}">
            </div>
            
            <div class="control-group">
                <label class="control-label">Status</label>
                <select name="status" class="status-select">
                    <option value="">Semua Status</option>
                    <option value="Hadir" {{ ($selectedStatus ?? '') == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                    <option value="Sakit" {{ ($selectedStatus ?? '') == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                    <option value="Izin" {{ ($selectedStatus ?? '') == 'Izin' ? 'selected' : '' }}>Izin</option>
                    <option value="Alpa" {{ ($selectedStatus ?? '') == 'Alpa' ? 'selected' : '' }}>Alpa</option>
                    <option value="Telat" {{ ($selectedStatus ?? '') == 'Telat' ? 'selected' : '' }}>Telat</option>
                    <option value="Belum Absen" {{ ($selectedStatus ?? '') == 'Belum Absen' ? 'selected' : '' }}>Belum Absen</option>
                </select>
            </div>

            <div class="control-buttons">
                <button type="submit" class="go-btn">Filter Data</button>
                <a href="{{ route('admin.absensi_admin') }}" class="reset-btn">Reset Filter</a>
            </div>
        </form>
        </div>

        <div class="filter-info" id="filterInfo">
            <span id="filterText">Menampilkan semua data</span>
        </div>

        <div class="table-section">
            <table id="attendanceTable">
                <thead>
                    <tr>
                        <th class="col-no">No</th>
                        <th class="col-nama">Nama</th>
                        <th class="col-tanggal">Tanggal</th>
                        <th class="col-masuk">Absen Masuk</th>
                        <th class="col-pulang">Absen Pulang</th>
                        <th class="col-status">Status</th>
                        <th class="col-bukti">Bukti</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($attendances as $index => $attendance)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $attendance->user->name ?? 'Tidak diketahui' }}</td>
                            <td>{{ \Carbon\Carbon::parse($attendance->tanggal)->format('d/m/Y') }}</td>
                            <td>{{ $attendance->jam_masuk ?? '—' }}</td>
                            <td>{{ $attendance->jam_keluar ?? '—' }}</td>
                            <td>{{ $attendance->status }}</td>
                            <td>—</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;">Tidak ada data kehadiran</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            
            <div class="empty-state" id="emptyState" style="display: none;">
                <h3>Tidak Ada Data</h3>
                <p>Tidak ditemukan data dengan filter yang dipilih.</p>
                <button class="reset-btn" onclick="resetFilter()">Reset Filter</button>
            </div>
        </div>

        <div class="export-section">
            <span class="export-text">Unduh Laporan</span>
            <button class="export-btn export-excel" onclick="exportToExcel()">
                <span>📊</span>
                Export Excel
            </button>
        </div>
    </div>

    <script>
        // Filter functionality
        function handleFilter() {
            const dateInput = document.querySelector('.date-input');
            const statusSelect = document.querySelector('.status-select');
            const selectedDate = dateInput.value;
            const selectedStatus = statusSelect.value.toLowerCase();
            const tableRows = document.querySelectorAll('tbody tr');
            const filterInfo = document.getElementById('filterInfo');
            const filterText = document.getElementById('filterText');
            const tableSection = document.querySelector('.table-section');
            const emptyState = document.getElementById('emptyState');
            const table = document.getElementById('attendanceTable');
            
            // Add loading state
            tableSection.classList.add('loading');
            
            setTimeout(() => {
                // Update date in all rows if date is selected
                if (selectedDate) {
                    const dateCells = document.querySelectorAll('tbody td:nth-child(3)');
                    const formattedDate = formatDate(selectedDate);
                    dateCells.forEach(cell => {
                        cell.textContent = formattedDate;
                    });
                }

                let visibleCount = 0;
                
                tableRows.forEach(row => {
                    let showRow = false;
                    
                    if (selectedStatus === '') {
                        showRow = true;
                    } else {
                        const rowStatus = row.getAttribute('data-status');
                        const isLate = row.getAttribute('data-telat') === 'true';
                        
                        switch(selectedStatus) {
                            case 'hadir':
                                showRow = rowStatus === 'hadir';
                                break;
                            case 'sakit':
                                showRow = rowStatus === 'sakit';
                                break;
                            case 'izin':
                                showRow = rowStatus === 'izin';
                                break;
                            case 'alpa':
                                showRow = rowStatus === 'alpa';
                                break;
                            case 'telat':
                                showRow = rowStatus === 'hadir' && isLate;
                                break;
                            case 'belum absen':
                                showRow = rowStatus === 'belum absen';
                                break;
                            default:
                                showRow = false;
                        }
                    }
                    
                    if (showRow) {
                        row.classList.remove('hidden');
                        visibleCount++;
                    } else {
                        row.classList.add('hidden');
                    }
                });
                
                // Show/hide empty state
                if (visibleCount === 0) {
                    table.style.display = 'none';
                    emptyState.style.display = 'block';
                } else {
                    table.style.display = 'table';
                    emptyState.style.display = 'none';
                }
                
                // Update filter info
                if (selectedStatus === '' && !selectedDate) {
                    filterInfo.classList.remove('show');
                } else {
                    filterInfo.classList.add('show');
                    let filterDesc = 'Filter: ';
                    
                    if (selectedDate) {
                        filterDesc += `Tanggal ${formatDate(selectedDate)}`;
                        if (selectedStatus) filterDesc += ', ';
                    }
                    
                    if (selectedStatus) {
                        const statusText = statusSelect.options[statusSelect.selectedIndex].text;
                        filterDesc += `Status ${statusText}`;
                    }
                    
                    filterDesc += ` - Menampilkan ${visibleCount} data`;
                    filterText.textContent = filterDesc;
                }
                
                // Update row numbers after filtering
                updateRowNumbers();
                
                // Remove loading state
                tableSection.classList.remove('loading');
                
                // Show notification
                if (selectedStatus || selectedDate) {
                    showNotification(`Filter berhasil diterapkan! Menampilkan ${visibleCount} data.`, 'success');
                }
            }, 300);
        }

        // Reset filter
        function resetFilter() {
            const dateInput = document.querySelector('.date-input');
            const statusSelect = document.querySelector('.status-select');
            const filterInfo = document.getElementById('filterInfo');
            const tableRows = document.querySelectorAll('tbody tr');
            const emptyState = document.getElementById('emptyState');
            const table = document.getElementById('attendanceTable');
            
            // Reset form values
            dateInput.value = '2025-07-18';
            statusSelect.value = '';
            
            // Show all rows
            tableRows.forEach(row => {
                row.classList.remove('hidden');
            });
            
            // Hide filter info
            filterInfo.classList.remove('show');
            
            // Show table, hide empty state
            table.style.display = 'table';
            emptyState.style.display = 'none';
            
            // Reset date display
            const dateCells = document.querySelectorAll('tbody td:nth-child(3)');
            dateCells.forEach(cell => {
                cell.textContent = '18/7/2025';
            });
            
            // Update row numbers
            updateRowNumbers();
            
            showNotification('Filter berhasil direset!', 'info');
        }

        // Update row numbers after filtering
        function updateRowNumbers() {
            const visibleRows = document.querySelectorAll('tbody tr:not(.hidden)');
            visibleRows.forEach((row, index) => {
                const firstCell = row.querySelector('td:first-child');
                if (firstCell) {
                    firstCell.textContent = index + 1;
                }
            });
        }

        // Format date from YYYY-MM-DD to DD/MM/YYYY
        function formatDate(dateString) {
            const date = new Date(dateString);
            const day = date.getDate().toString().padStart(2, '0');
            const month = (date.getMonth() + 1).toString().padStart(2, '0');
            const year = date.getFullYear();
            return `${day}/${month}/${year}`;
        }

        // Show proof modal
        function showProof(nama, status) {
            alert(`Menampilkan bukti ${status.toLowerCase()} untuk ${nama}\n\nFitur ini akan menampilkan gambar/dokumen bukti yang diupload oleh peserta magang.`);
        }

        // Export to Excel functionality
        function exportToExcel() {
            const table = document.getElementById('attendanceTable');
            const visibleRows = table.querySelectorAll('tbody tr:not(.hidden)');
            
            if (visibleRows.length === 0) {
                showNotification('Tidak ada data untuk diexport!', 'info');
                return;
            }
            
            const rows = [];
            
            // Get headers
            const headerRow = [];
            const headers = table.querySelectorAll('thead th');
            headers.forEach(header => {
                headerRow.push(header.textContent.trim());
            });
            rows.push(headerRow);
            
            // Get visible data rows
            visibleRows.forEach((row, index) => {
                const rowData = [];
                const cells = row.querySelectorAll('td');
                
                cells.forEach((cell, cellIndex) => {
                    if (cellIndex === 0) {
                        // Row number
                        rowData.push(index + 1);
                    } else if (cellIndex === 3 || cellIndex === 4) {
                        // Absen Masuk & Pulang columns
                        const timeBadge = cell.querySelector('.time-badge');
                        const timeInfo = cell.querySelector('.time-info');
                        if (timeBadge && timeInfo) {
                            rowData.push(`${timeBadge.textContent} (${timeInfo.textContent})`);
                        } else {
                            rowData.push(cell.textContent.trim());
                        }
                    } else if (cellIndex === 5) {
                        // Status column
                        const statusBadge = cell.querySelector('.status-badge');
                        rowData.push(statusBadge ? statusBadge.textContent.trim() : cell.textContent.trim());
                    } else if (cellIndex === 6) {
                        // Bukti column
                        const buktiBtn = cell.querySelector('.lihat-bukti-btn');
                        rowData.push(buktiBtn ? 'Ada Bukti' : 'Tidak Ada');
                    } else {
                        rowData.push(cell.textContent.trim());
                    }
                });
                rows.push(rowData);
            });
            
            // Create CSV content
            let csvContent = '';
            rows.forEach(row => {
                const csvRow = row.map(cell => {
                    const cellStr = String(cell).replace(/"/g, '""');
                    return cellStr.includes(',') || cellStr.includes('"') || cellStr.includes('\n') 
                        ? `"${cellStr}"` 
                        : cellStr;
                }).join(',');
                csvContent += csvRow + '\n';
            });
            
            // Add BOM for proper UTF-8 encoding in Excel
            const BOM = '\uFEFF';
            csvContent = BOM + csvContent;
            
            // Create and download file
            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            
            if (link.download !== undefined) {
                const url = URL.createObjectURL(blob);
                link.setAttribute('href', url);
                
                // Generate filename
                const currentDate = new Date();
                const dateStr = currentDate.toISOString().split('T')[0];
                const selectedDate = document.querySelector('.date-input').value || dateStr;
                const selectedStatus = document.querySelector('.status-select').value;
                
                let filename = `Laporan_Absensi_${selectedDate.replace(/-/g, '_')}`;
                if (selectedStatus) {
                    filename += `_${selectedStatus.replace(/\s+/g, '_')}`;
                }
                filename += '.csv';
                
                link.setAttribute('download', filename);
                link.style.visibility = 'hidden';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                
                showNotification(`Data berhasil diexport! (${visibleRows.length} baris)`, 'success');
            } else {
                alert('Browser Anda tidak mendukung download otomatis. Silakan gunakan browser yang lebih baru.');
            }
        }

        // Show notification function
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.textContent = message;
            notification.style.animation = 'slideInRight 0.3s ease-out';
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOutRight 0.3s ease-out';
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', function() {
            // Set default date to today
            const today = new Date().toISOString().split('T')[0];
            document.querySelector('.date-input').value = today;
            
            // Update initial row numbers
            updateRowNumbers();
            
            // Auto-filter when status changes
            document.querySelector('.status-select').addEventListener('change', function() {
                if (this.value !== '') {
                    handleFilter();
                }
            });
            
            // Auto-update dates when date changes
            document.querySelector('.date-input').addEventListener('change', function() {
                const dateCells = document.querySelectorAll('tbody td:nth-child(3)');
                const formattedDate = formatDate(this.value);
                dateCells.forEach(cell => {
                    cell.textContent = formattedDate;
                });
            });            
        });
    </script>
</body>
</html>