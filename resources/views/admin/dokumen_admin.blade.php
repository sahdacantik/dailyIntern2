<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Laporan</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        :root {
            --primary-blue: #e0f3f8;
            --secondary-blue: #c7e6f1;
            --accent-blue: #afd0dd;
            --dark-blue: #bacdd3;
            --darker-blue: #94bbc8;
            --text-primary: #2c3e50;
            --text-secondary: #5a6c7d;
            --white: #ffffff;
            --shadow-light: rgba(148, 187, 200, 0.15);
            --shadow-medium: rgba(148, 187, 200, 0.25);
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

        h2 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 30px;
            background: linear-gradient(135deg, var(--text-primary), var(--darker-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Upload Section */
        .upload-section {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(240, 248, 251, 0.9) 100%);
            backdrop-filter: blur(20px);
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px var(--shadow-light);
            border: 1px solid var(--secondary-blue);
        }

        .upload-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .upload-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .upload-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-secondary);
        }

        .form-input,
        .form-select {
            padding: 12px 16px;
            border: 2px solid var(--secondary-blue);
            border-radius: 12px;
            font-size: 14px;
            background: rgba(255, 255, 255, 0.9);
            color: var(--text-primary);
            transition: all 0.3s ease;
        }

        .form-input:focus,
        .form-select:focus {
            outline: none;
            border-color: var(--darker-blue);
            box-shadow: 0 0 0 4px var(--shadow-light);
        }

        /* File Upload Area */
        .file-upload-area {
            border: 3px dashed var(--secondary-blue);
            border-radius: 15px;
            padding: 40px;
            text-align: center;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .file-upload-area:hover {
            border-color: var(--darker-blue);
            background: rgba(224, 243, 248, 0.6);
            transform: translateY(-2px);
        }

        .file-upload-area.dragover {
            border-color: var(--accent-blue);
            background: rgba(175, 208, 221, 0.3);
            transform: scale(1.02);
        }

        .upload-icon {
            font-size: 48px;
            margin-bottom: 15px;
            color: var(--darker-blue);
        }

        .upload-text {
            font-size: 16px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .upload-hint {
            font-size: 13px;
            color: var(--text-secondary);
        }

        #fileInput {
            display: none;
        }

        .file-preview {
            display: none;
            margin-top: 15px;
            padding: 15px;
            background: rgba(175, 208, 221, 0.2);
            border-radius: 12px;
            align-items: center;
            gap: 15px;
        }

        .file-preview.active {
            display: flex;
        }

        .file-icon {
            font-size: 32px;
        }

        .file-info {
            flex: 1;
        }

        .file-name {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 4px;
        }

        .file-size {
            font-size: 12px;
            color: var(--text-secondary);
        }

        .remove-file-btn {
            background: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .remove-file-btn:hover {
            background: rgba(231, 76, 60, 0.2);
            transform: scale(1.05);
        }

        .upload-submit-btn {
            background: linear-gradient(135deg, var(--accent-blue), var(--darker-blue));
            color: white;
            border: none;
            padding: 14px 32px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 15px;
            box-shadow: 0 4px 15px var(--shadow-medium);
            width: 100%;
        }

        .upload-submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px var(--shadow-medium);
        }

        .upload-submit-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .filter-box {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            padding: 24px;
            border-radius: 20px;
            display: flex;
            align-items: end;
            gap: 20px;
            width: fit-content;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px var(--shadow-light);
            border: 1px solid var(--secondary-blue);
            transition: all 0.3s ease;
        }

        .filter-box:hover {
            box-shadow: 0 12px 40px var(--shadow-medium);
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .filter-label {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-secondary);
            margin-bottom: 4px;
        }

        input[type="date"],
        select {
            padding: 12px 16px;
            border: 2px solid var(--secondary-blue);
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            background: rgba(255, 255, 255, 0.8);
            color: var(--text-primary);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            min-width: 160px;
        }

        input[type="date"]:focus,
        select:focus {
            outline: none;
            border-color: var(--darker-blue);
            box-shadow: 0 0 0 4px var(--shadow-light);
            background: white;
        }

        .btn {
            background: linear-gradient(135deg, var(--accent-blue), var(--darker-blue));
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 14px;
            box-shadow: 0 4px 15px var(--shadow-medium);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px var(--shadow-medium);
        }

        .btn:active {
            transform: translateY(0);
        }

        .reset-btn {
            background: linear-gradient(135deg, var(--dark-blue), var(--text-secondary));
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

        .badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 20px;
            color: white;
            font-size: 12px;
            font-weight: 600;
            text-transform: capitalize;
            letter-spacing: 0.5px;
        }

        .belum {
            background: linear-gradient(135deg, #4a90e2, #357abd);
            box-shadow: 0 2px 8px rgba(74, 144, 226, 0.3);
        }

        .sedang {
            background: linear-gradient(135deg, #27ae60, #219a52);
            box-shadow: 0 2px 8px rgba(39, 174, 96, 0.3);
        }

        .selesai {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            box-shadow: 0 2px 8px rgba(231, 76, 60, 0.3);
        }

        .lihat-link {
            color: var(--darker-blue);
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            padding: 4px 8px;
            border-radius: 6px;
        }

        .lihat-link:hover {
            color: var(--text-primary);
            background: var(--primary-blue);
            text-decoration: none;
        }

        .delete-btn {
            background: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s ease;
        }

        .delete-btn:hover {
            background: rgba(231, 76, 60, 0.2);
            transform: scale(1.05);
        }

        .no-data {
            text-align: center;
            padding: 50px;
            color: var(--text-secondary);
            font-style: italic;
            font-size: 16px;
        }

        /* Loading animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .table-container {
            animation: fadeInUp 0.6s ease-out;
        }

        .filter-box {
            animation: fadeInUp 0.4s ease-out;
        }

        .upload-section {
            animation: fadeInUp 0.5s ease-out;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .header {
                padding: 15px 20px;
            }

            .container {
                padding: 100px 20px 30px;
            }

            .upload-form {
                grid-template-columns: 1fr;
            }

            .filter-box {
                flex-direction: column;
                align-items: stretch;
                width: 100%;
                gap: 16px;
            }

            .filter-group {
                width: 100%;
            }

            input[type="date"], select, .btn {
                width: 100%;
                min-width: auto;
            }

            .table-container {
                overflow-x: auto;
            }

            table {
                min-width: 600px;
            }

            h2 {
                font-size: 24px;
            }

            .file-upload-area {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <span class="back-btn" onclick="window.history.back()">←</span>
            <h1 class="page-title">Manajemen Dokumen</h1>
        </div>
    </div>

    <div class="container">
        <!-- Upload Section -->
        <div class="upload-section">
            <div class="upload-header">
                <h3 class="upload-title">
                    <span>📤</span>
                    Upload Dokumen Peserta Magang
                </h3>
            </div>

            <form id="uploadForm" class="upload-form" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">Nama Peserta</label>
                    <input type="text" class="form-input" id="pesertaNama" placeholder="Masukkan nama peserta" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Tanggal Dokumen</label>
                    <input type="date" class="form-input" id="tanggalDokumen" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Status Magang</label>
                    <select class="form-select" id="statusMagang" required>
                        <option value="">Pilih Status</option>
                        <option value="belum">Belum Mulai Magang</option>
                        <option value="sedang">Sedang Magang</option>
                        <option value="selesai">Selesai Magang</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Periode Magang</label>
                    <input type="text" class="form-input" id="periodeMagang" placeholder="Contoh: 10/09/2025 – 10/10/2025" required>
                </div>

                <div class="form-group full-width">
                    <label class="form-label">Upload Dokumen</label>
                    <div class="file-upload-area" id="fileUploadArea">
                        <div class="upload-icon">📄</div>
                        <div class="upload-text">Klik atau drag file ke sini</div>
                        <div class="upload-hint">Format: PDF, DOC, DOCX (Maksimal 10MB)</div>
                        <input type="file" id="fileInput" accept=".pdf,.doc,.docx" required>
                    </div>
                    <div class="file-preview" id="filePreview">
                        <span class="file-icon">📎</span>
                        <div class="file-info">
                            <div class="file-name" id="fileName"></div>
                            <div class="file-size" id="fileSize"></div>
                        </div>
                        <button type="button" class="remove-file-btn" onclick="removeFile()">Hapus</button>
                    </div>
                </div>

                <div class="form-group full-width">
                    <button type="submit" class="upload-submit-btn">
                        ✅ Upload Dokumen
                    </button>
                </div>
            </form>
        </div>

        <!-- Filter Section -->
        <div class="filter-box">
            <div class="filter-group">
                <label class="filter-label">Tanggal</label>
                <input type="date" id="dateFilter">
            </div>
            <div class="filter-group">
                <label class="filter-label">Status</label>
                <select id="statusFilter">
                    <option value="">Semua Status</option>
                    <option value="belum">Belum Mulai Magang</option>
                    <option value="sedang">Sedang Magang</option>
                    <option value="selesai">Selesai Magang</option>
                </select>
            </div>
            <button class="btn" onclick="applyFilter()">Filter</button>
            <button class="btn reset-btn" onclick="resetFilter()">Reset</button>
        </div>

        <!-- Table Section -->
        <div class="table-section">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Tanggal</th>
                        <th>Laporan</th>
                        <th>Status</th>
                        <th>Periode</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @forelse($dokumens as $index => $dokumen)
                        <tr data-status="{{ $dokumen->status }}" data-date="{{ $dokumen->tanggal }}">
                            <td data-label="No">{{ $index + 1 }}</td>
                            <td data-label="Nama">{{ $dokumen->nama }}</td>
                            <td data-label="Tanggal">{{ \Carbon\Carbon::parse($dokumen->tanggal)->format('d/m/Y') }}</td>
                            <td data-label="Laporan">
                                @if($dokumen->file_path)
                                    Sudah Mengirim – <a href="{{ asset('storage/' . $dokumen->file_path) }}" target="_blank" class="lihat-link">Lihat</a>
                                @else
                                    Belum Mengirim
                                @endif
                            </td>
                            <td data-label="Status"><span class="badge {{ $dokumen->status }}">{{ ucfirst($dokumen->status) }}</span></td>
                            <td data-label="Periode">{{ $dokumen->periode }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="no-data">Belum ada dokumen.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        let allData = [];
        let filteredData = [];
        let selectedFile = null;

        // File Upload Handlers
        const fileUploadArea = document.getElementById('fileUploadArea');
        const fileInput = document.getElementById('fileInput');
        const filePreview = document.getElementById('filePreview');

        fileUploadArea.addEventListener('click', () => {
            fileInput.click();
        });

        fileUploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            fileUploadArea.classList.add('dragover');
        });

        fileUploadArea.addEventListener('dragleave', () => {
            fileUploadArea.classList.remove('dragover');
        });

        fileUploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            fileUploadArea.classList.remove('dragover');
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                handleFileSelect(files[0]);
            }
        });

        fileInput.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                handleFileSelect(e.target.files[0]);
            }
        });

        function handleFileSelect(file) {
            const maxSize = 10 * 1024 * 1024; // 10MB
            const allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];

            if (file.size > maxSize) {
                showNotification('Ukuran file terlalu besar! Maksimal 10MB', 'error');
                return;
            }

            if (!allowedTypes.includes(file.type)) {
                showNotification('Format file tidak didukung! Gunakan PDF, DOC, atau DOCX', 'error');
                return;
            }

            selectedFile = file;
            document.getElementById('fileName').textContent = file.name;
            document.getElementById('fileSize').textContent = formatFileSize(file.size);
            filePreview.classList.add('active');
        }

        function removeFile() {
            selectedFile = null;
            fileInput.value = '';
            filePreview.classList.remove('active');
        }

        function formatFileSize(bytes) {
            if (bytes < 1024) return bytes + ' B';
            if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(2) + ' KB';
            return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
        }

        document.getElementById('uploadForm').addEventListener('submit', function(e) {
            e.preventDefault();

            if (!selectedFile) {
                showNotification('Pilih file terlebih dahulu!', 'error');
                return;
            }

            const formData = new FormData();
            formData.append('nama', document.getElementById('pesertaNama').value);
            formData.append('tanggal', document.getElementById('tanggalDokumen').value);
            formData.append('status', document.getElementById('statusMagang').value);
            formData.append('periode', document.getElementById('periodeMagang').value);
            formData.append('file', selectedFile);

            fetch("{{ route('admin.dokumen_admin.store') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if(data.success){
                    showNotification(data.message, 'success');

                    const newRow = {
                        no: allData.length + 1,
                        nama: formData.get('nama'),
                        tanggal: formatDisplayDate(formData.get('tanggal')),
                        laporan: 'Sudah Mengirim – <a href="#" class="lihat-link">Lihat</a>',
                        status: formData.get('status'),
                        statusText: getStatusText(formData.get('status')),
                        periode: formData.get('periode'),
                        dateValue: formData.get('tanggal')
                    };
                    allData.push(newRow);
                    filteredData = [...allData];
                    displayFilteredData();

                    this.reset();
                    removeFile();
                } else {
                    showNotification('Terjadi kesalahan!', 'error');
                }
            })
            .catch(err => {
                console.log(err);
                showNotification('Terjadi kesalahan server!', 'error');
            });
        });

        function formatDisplayDate(dateString) {
            const date = new Date(dateString);
            const day = date.getDate();
            const month = date.getMonth() + 1;
            const year = date.getFullYear();
            return `${day}/${month}/${year}`;
        }

        function getStatusText(status) {
            const statusMap = {
                'belum': 'Belum Mulai Magang',
                'sedang': 'Sedang Magang',
                'selesai': 'Selesai Magang'
            };
            return statusMap[status] || status;
        }

        // Delete Document
        function deleteDocument(button) {
            if (confirm('Apakah Anda yakin ingin menghapus dokumen ini?')) {
                const row = button.closest('tr');
                const nama = row.cells[1].textContent;
                
                // Remove from arrays
                const index = allData.findIndex(item => item.nama === nama);
                if (index > -1) {
                    allData.splice(index, 1);
                    filteredData = [...allData];
                    displayFilteredData();
                    showNotification('Dokumen berhasil dihapus! 🗑️', 'success');
                }
            }
        }

        // Initialize data from table
        function initializeData() {
            const rows = document.querySelectorAll('#tableBody tr');
            rows.forEach((row, index) => {
                const cells = row.querySelectorAll('td');
                if (cells.length > 0) {
                    const data = {
                        no: cells[0].textContent,
                        nama: cells[1].textContent,
                        tanggal: cells[2].textContent,
                        laporan: cells[3].innerHTML,
                        status: row.getAttribute('data-status'),
                        statusText: cells[4].textContent,
                        periode: cells[5].textContent,
                        dateValue: row.getAttribute('data-date')
                    };
                    allData.push(data);
                }
            });
            filteredData = [...allData];
        }

        // Filter functions
        function applyFilter() {
            const dateFilter = document.getElementById('dateFilter').value;
            const statusFilter = document.getElementById('statusFilter').value;

            filteredData = allData.filter(item => {
                let matchDate = true;
                let matchStatus = true;

                if (dateFilter) {
                    matchDate = item.dateValue === dateFilter;
                }

                if (statusFilter) {
                    matchStatus = item.status === statusFilter;
                }

                return matchDate && matchStatus;
            });

            displayFilteredData();
        }

        function resetFilter() {
            document.getElementById('dateFilter').value = '';
            document.getElementById('statusFilter').value = '';
            filteredData = [...allData];
            displayFilteredData();
        }

        function displayFilteredData() {
            const tableBody = document.getElementById('tableBody');
            
            if (filteredData.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="7" class="no-data">Tidak ada data yang sesuai dengan filter</td></tr>';
                return;
            }

            let html = '';
            filteredData.forEach((item, index) => {
                const statusClass = item.status;
                const statusText = getStatusText(item.status);
                
                html += `
                    <tr data-status="${item.status}" data-date="${item.dateValue}">
                        <td data-label="No">${index + 1}</td>
                        <td data-label="Nama">${item.nama}</td>
                        <td data-label="Tanggal">${item.tanggal}</td>
                        <td data-label="Laporan">${item.laporan}</td>
                        <td data-label="Status"><span class="badge ${statusClass}">${statusText}</span></td>
                        <td data-label="Periode">${item.periode}</td>
                        <td data-label="Aksi"><button class="delete-btn" onclick="deleteDocument(this)">🗑️ Hapus</button></td>
                    </tr>
                `;
            });
            
            tableBody.innerHTML = html;
        }

        // Show notification
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            const bgColor = type === 'success' 
                ? 'linear-gradient(135deg, var(--accent-blue), var(--darker-blue))' 
                : 'linear-gradient(135deg, #e74c3c, #c0392b)';
            
            notification.style.cssText = `
                position: fixed;
                top: 100px;
                right: 30px;
                background: ${bgColor};
                color: white;
                padding: 16px 24px;
                border-radius: 12px;
                box-shadow: 0 8px 25px var(--shadow-medium);
                z-index: 10000;
                font-weight: 600;
                animation: slideIn 0.3s ease-out;
            `;
            
            const style = document.createElement('style');
            style.textContent = `
                @keyframes slideIn {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
                @keyframes slideOut {
                    from { transform: translateX(0); opacity: 1; }
                    to { transform: translateX(100%); opacity: 0; }
                }
            `;
            document.head.appendChild(style);
            
            notification.textContent = message;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease-out';
                setTimeout(() => {
                    if (notification.parentNode) {
                        document.body.removeChild(notification);
                    }
                    document.head.removeChild(style);
                }, 300);
            }, 3000);
        }

        // Navigation function
        function navigateTo(page) {
            const routes = {
                profile_admin: '/admin.profile_admin',        
                notifikasi_admin: '/admin.notifikasi_admin', 
                settings: '/settings',      
            };
            const target = routes[page] || '/';
            window.location.href = target;
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            initializeData();
            
            // Set default date to today
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('tanggalDokumen').value = today;
            
            // Add ripple effects
            const clickableElements = document.querySelectorAll('.btn, .back-btn, .upload-submit-btn');
            
            clickableElements.forEach(element => {
                element.addEventListener('click', function(e) {
                    const ripple = document.createElement('span');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;
                    
                    ripple.style.cssText = `
                        position: absolute;
                        width: ${size}px;
                        height: ${size}px;
                        left: ${x}px;
                        top: ${y}px;
                        background: rgba(255, 255, 255, 0.4);
                        border-radius: 50%;
                        transform: scale(0);
                        animation: ripple 0.6s linear;
                        pointer-events: none;
                    `;
                    
                    if (this.style.position !== 'absolute' && this.style.position !== 'relative') {
                        this.style.position = 'relative';
                    }
                    this.style.overflow = 'hidden';
                    
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        if (ripple.parentNode) {
                            this.removeChild(ripple);
                        }
                    }, 600);
                });
            });
            
            // Add ripple animation to style
            const rippleStyle = document.createElement('style');
            rippleStyle.textContent = `
                @keyframes ripple {
                    to {
                        transform: scale(4);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(rippleStyle);
        });
    </script>
</body>
</html>