<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Progress Magang</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #e0f3f8 0%, #c7e6f1 100%);
            padding: 20px;
            min-height: 100vh;
        }

        /* Header */
        .top-header {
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
            padding: 80px 30px 30px; 
            max-width: 100%;
            margin: 0 auto;
        }

        .header-info {
            background: white;
            padding: 25px;
            border-radius: 10px;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px 40px;
            margin-bottom: 25px;
        }

        .info-item label {
            display: block;
            font-size: 13px;
            color: #94bbc8;
            margin-bottom: 8px;
            font-weight: 400;
        }

        .info-item span {
            font-size: 16px;
            font-weight: 600;
            color: #2c3e50;
            display: block;
        }

        .section {
            background: #e0f3f8;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .section h2 {
            color: #94bbc8;
            font-size: 20px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .table-container {
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #94bbc8;
        }

        th {
            padding: 18px 20px;
            text-align: left;
            font-weight: 600;
            color: white;
            font-size: 14px;
        }

        td {
            padding: 18px 20px;
            border-bottom: 1px solid #e0f3f8;
            color: #2c3e50;
            background: white;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
        }

        .status-hadir {
            background: #d4edda;
            color: #155724;
        }

        .status-izin {
            background: #fff3cd;
            color: #856404;
        }

        .status-alpha {
            background: #f8d7da;
            color: #721c24;
        }

        .btn-container {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }

        .btn {
            padding: 15px 30px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-primary {
            background: #94bbc8;
            color: white;
        }

        .btn-primary:hover {
            background: #bacdd3;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(148, 187, 200, 0.4);
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .summary-card {
            background: linear-gradient(135deg, #e0f3f8 0%, #c7e6f1 100%);
            padding: 20px;
            border-radius: 12px;
            text-align: center;
        }

        .summary-card h3 {
            font-size: 32px;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .summary-card p {
            color: #5a6c7d;
            font-size: 14px;
            font-weight: 500;
        }

        @media print {
            body {
                background: white;
                margin: 0 !important;
                padding: 0 !important;
            }
            .no-print, .btn-download {
                display: none !important;
            }

            #contentToPrint {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
            }
            
            .container {
                padding-top: 20px !important; 
                padding-left: 20px !important;
                padding-right: 20px !important;
            }
        }

    </style>
</head>
<body>

    <!-- HEADER YG TIDAK IKUT MASUK PDF -->
    <div class="top-header no-print">
        <div class="header-left">
            <span class="back-btn" onclick="window.history.back()">←</span>
            <h1 class="page-title">Progress Magang</h1>
        </div>
    </div>

    <div class="container" id="contentToPrint">
    
    <button class="btn-download" onclick="downloadPDF()" style="margin-bottom: 1.5rem;">
        <i data-lucide="download"></i> Download PDF
    </button>

    <!-- Setelah itu baru div pdfArea -->
    <div id="pdfArea"></div>

        <div class="header-info">
            <div class="info-item">
                <label>Nama Lengkap</label>
                <span>{{ $peserta->nama }}</span>
            </div>
            <div class="info-item">
                <label>Program Studi</label>
                <span>{{ $peserta->prodi }}</span>
            </div>
            <div class="info-item">
                <label>Universitas</label>
                <span>{{ $peserta->universitas }}</span>
            </div>
            <div class="info-item">
                <label>Status</label>
                <span>{{ $peserta->status }}</span>
            </div>
            <div class="info-item">
                <label>Tanggal Mulai</label>
                <span>{{ $peserta->tanggal_mulai }}</span>
            </div>
            <div class="info-item">
                <label>Tanggal Selesai</label>
                <span>{{ $peserta->tanggal_selesai }}</span>
            </div>
        </div>

        <!-- TABEL KEHADIRAN -->
        <div class="section">
            <h2>Tabel Kehadiran</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Jam Keluar</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($peserta->attendances as $a)
                        <tr>
                            <td>{{ $a->tanggal }}</td>
                            <td>{{ $a->jam_masuk ?? '-' }}</td>
                            <td>{{ $a->jam_keluar ?? '-' }}</td>
                            <td>{{ $a->status }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="text-align:center">Belum ada data kehadiran</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- LOGBOOK -->
        <div class="section">
            <h2>📝 Tabel Logbook</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Kegiatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($peserta->logbooks as $log)
                        <tr>
                            <td>{{ $log->date }}</td>
                            <td>{{ $log->description }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" style="text-align:center">Belum ada data logbook</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- IZIN -->
        <div class="section">
            <h2>Izin</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($peserta->izin as $i)
                        <tr>
                            <td>{{ $i->created_at->format('Y-m-d') }}</td>
                            <td>{{ $i->alasan }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" style="text-align:center">Tidak ada data izin</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
        function downloadPDF() {
        // Targetkan div utama yang berisi semua konten
        const element = document.getElementById('contentToPrint'); 

        // Hapus konfigurasi 'pagebreak' agar konten mengalir tanpa pemisahan yang dipaksakan
        const opt = {
            margin: [10, 10, 10, 10], // Margin dalam mm
            filename: 'Laporan_Magang_Sahda.pdf', 
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { 
                scale: 2, 
                useCORS: true,
                letterRendering: true,
                logging: false
            },
            jsPDF: { 
                unit: 'mm',
                format: 'a4', 
                orientation: 'portrait',
                compress: true
            }
            // *** OPSI 'pagebreak' DIHAPUS DI SINI ***
        };
        
        const downloadButton = document.querySelector('.btn-download');
        if (downloadButton) {
            downloadButton.style.display = 'none';
        }

        html2pdf().set(opt).from(element).save().then(() => {
            if (downloadButton) {
                downloadButton.style.display = '';
            }
        });
    }
    </script>
</body>        
</html>