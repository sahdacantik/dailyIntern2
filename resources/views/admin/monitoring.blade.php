<!DOCTYPE html>
<html lang="id">
<head>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Monitoring Laporan Peserta Magang</title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.263.1/umd/lucide.min.js"></script>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
      background: linear-gradient(to bottom right, #e0f3f8, #c7e6f1);
      min-height: 100vh;
      padding: 1.5rem;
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

    .content {
      background: white;
      border-radius: 0 0 1rem 1rem;
      box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
      padding: 2rem;
    }

    .section {
      background: #e0f3f8;
      border-radius: 0.75rem;
      padding: 1.5rem;
      margin-bottom: 1.5rem;
    }

    .section-header {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      margin-bottom: 1rem;
    }

    .section-title {
      font-size: 1.25rem;
      font-weight: 600;
      color: #94bbc8;
    }

    .search-input {
      width: 100%;
      padding: 0.5rem 1rem;
      border: 1px solid #bacdd3;
      border-radius: 0.5rem;
      font-size: 1rem;
    }

    .search-input:focus {
      outline: none;
      border-color: #94bbc8;
      box-shadow: 0 0 0 3px rgba(148, 187, 200, 0.1);
    }

    .btn-group {
      display: flex;
      justify-content: flex-end;
      gap: 0.75rem;
      margin-bottom: 1.5rem;
    }

    .btn-download {
      background: #5eead4;
      color: white;
      border: none;
      padding: 0.75rem 1.5rem;
      border-radius: 0.5rem;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      font-weight: 500;
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
      transition: background 0.3s;
    }

    .btn-download:hover {
      background: #2dd4bf;
    }

    table {
      width: 100%;
      background: white;
      border-radius: 0.5rem;
      overflow: hidden;
      box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
    }

    thead {
      background: #94bbc8;
      color: white;
    }

    th, td {
      padding: 1rem 1.5rem;
      text-align: left;
    }

    tbody tr {
      border-bottom: 1px solid #e5e7eb;
      transition: background 0.3s;
    }

    tbody tr:hover {
      background: #e0f3f8;
    }

    .status-badge {
      padding: 0.25rem 0.75rem;
      border-radius: 9999px;
      font-size: 0.75rem;
      font-weight: 600;
      display: inline-block;
    }

    .status-aktif {
      background: #d1fae5;
      color: #065f46;
    }

    .status-selesai {
      background: #f3f4f6;
      color: #374151;
    }

    .status-hadir {
      background: #d1fae5;
      color: #065f46;
    }

    .status-izin {
      background: #fef3c7;
      color: #92400e;
    }

    .btn-detail {
      background: #94bbc8;
      color: white;
      border: none;
      padding: 0.5rem 1rem;
      border-radius: 0.5rem;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      transition: background 0.3s;
    }

    .btn-detail:hover {
      background: #afd0dd;
    }

    .info-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1rem;
      background: white;
      padding: 1.5rem;
      border-radius: 0.5rem;
    }

    .info-item p:first-child {
      font-size: 0.875rem;
      color: #6b7280;
      margin-bottom: 0.25rem;
    }

    .info-item p:last-child {
      font-size: 1.125rem;
      font-weight: 600;
    }

    .hidden {
      display: none;
    }

    label {
      display: block;
      font-size: 0.875rem;
      font-weight: 500;
      color: #374151;
      margin-bottom: 0.5rem;
    }

    .check-icon {
      color: #10b981;
    }

    .unverified {
      color: #9ca3af;
      font-size: 0.75rem;
    }

    a {
      color: #94bbc8;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }

    .text-center {
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
        <div class="header-left">
            <span class="back-btn" onclick="window.history.back()">←</span>
            <h1 class="page-title">Monitoring Laporan Peserta Magang</h1>
        </div>
    </div>

    <!-- Main List View -->
    <div id="listView" class="content">
      <!-- Filter & Pencarian -->
      <div class="section">
        <div class="section-header">
          <i data-lucide="search" style="color: #94bbc8;"></i>
          <h2 class="section-title">Filter & Pencarian</h2>
        </div>
        
        <div>
          <label>
            <i data-lucide="search" style="width: 16px; height: 16px; display: inline; vertical-align: middle;"></i>
            Cari berdasarkan nama atau universitas:
          </label>
          <input 
            type="text" 
            id="searchInput"
            class="search-input" 
            placeholder="Ketik untuk mencari..."
          />
        </div>
      </div>

      <!-- Daftar Peserta -->
      <div class="section">
        <div class="section-header">
          <i data-lucide="file-text" style="color: #94bbc8;"></i>
          <h2 class="section-title">Daftar Laporan Peserta</h2>
        </div>

        <div style="overflow-x: auto;">
          <table>
            <thead>
              <tr>
                <th>No</th>
                <th>Nama Peserta</th>
                <th>Universitas</th>
                <th>Program Studi</th>
                <th>Periode Magang</th>
                <th>Status</th>
                <th>Total Kehadiran</th>
                <th>Total Izin</th>
                <th>Total Logbook</th>
                <th class="text-center">Aksi</th>
              </tr>
            </thead>
            <tbody id="pesertaTableBody">
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div id="detailView" class="content hidden">

    <!-- Tombol kembali -->
    <button class="btn-detail" onclick="showListView()" style="margin-bottom: 1.5rem;">
      ← Kembali ke Daftar
    </button>

    <!-- 🟢 Tambahkan tombol download PDF DI SINI -->
    <button class="btn-download" onclick="downloadPDF()" style="margin-bottom: 1.5rem;">
        <i data-lucide="download"></i> Download PDF
    </button>

    <!-- Setelah itu baru div pdfArea -->
    <div id="pdfArea">

      
      <!-- Informasi Peserta -->
      <div class="section">
        <div class="section-header">
          <i data-lucide="user" style="color: #94bbc8;"></i>
          <h2 class="section-title">Informasi Peserta Magang</h2>
        </div>
        <div class="info-grid" id="pesertaInfo">
        </div>
      </div>

      <!-- Tabel Kehadiran -->
      <div class="section">
        <div class="section-header">
          <i data-lucide="calendar" style="color: #94bbc8;"></i>
          <h2 class="section-title">Tabel Kehadiran</h2>
        </div>
        <div style="overflow-x: auto;">
          <table>
            <thead>
              <tr>
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Jam Keluar</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody id="kehadiranTableBody">
            </tbody>
          </table>
        </div>
      </div>

      <!-- Tabel Izin -->
      <div class="section">
        <div class="section-header">
          <i data-lucide="file-text" style="color: #94bbc8;"></i>
          <h2 class="section-title">Tabel Izin</h2>
        </div>
        <div style="overflow-x: auto;">
          <table>
            <thead>
              <tr>
                <th>Tanggal</th>
                <th>Keterangan</th>
              </tr>
            </thead>
            <tbody id="izinTableBody">
            </tbody>
          </table>
        </div>
      </div>

      <!-- Tabel Logbook -->
      <div class="section">
        <div class="section-header">
          <i data-lucide="file-text" style="color: #94bbc8;"></i>
          <h2 class="section-title">Tabel Logbook</h2>
        </div>
        <div style="overflow-x: auto;">
          <table>
            <thead>
              <tr>
                <th>Tanggal</th>
                <th>Kegiatan</th>
              </tr>
            </thead>
            <tbody id="logbookTableBody">
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <script>
    let pesertaData = [];
    let selectedPeserta = null;

    // ===============================
    // LOAD DATA LIST PESERTA
    // ===============================
    async function loadPeserta() {
        const res = await fetch('/admin/monitoring/peserta');
        pesertaData = await res.json();
        renderPesertaTable(pesertaData);
    }

    // ===============================
    // RENDER TABEL UTAMA
    // ===============================
    function renderPesertaTable(data) {
        const tbody = document.getElementById('pesertaTableBody');
        tbody.innerHTML = '';

        data.forEach((p, index) => {
            const row = `
            <tr>
                <td>${index + 1}</td>
                <td>${p.nama}</td>
                <td>${p.universitas}</td>
                <td>${p.prodi}</td>
                <td>${p.tanggal_mulai} - ${p.tanggal_selesai}</td>
                <td><span class="status-badge">${p.status}</span></td>
                <td class="text-center">${p.attendances_count}</td>
                <td class="text-center">${p.izin_count}</td>
                <td class="text-center">${p.logbooks_count}</td>
                <td class="text-center">
                    <button class="btn-detail" onclick="showDetail(${p.id})">
                        <i data-lucide="eye"></i> Detail
                    </button>
                </td>
            </tr>
            `;
            tbody.innerHTML += row;
        });

        lucide.createIcons();
    }

    // ===============================
    // DETAIL PER PESERTA (FETCH DARI BACKEND)
    // ===============================
    async function showDetail(id) {
        const res = await fetch(`/admin/monitoring/peserta/${id}`);
        selectedPeserta = await res.json();

        document.getElementById('listView').classList.add('hidden');
        document.getElementById('detailView').classList.remove('hidden');

        renderPesertaDetail();
    }

    // ===============================
    // RENDER ISI DETAIL
    // ===============================
    function renderPesertaDetail() {
        const p = selectedPeserta;

        // ======== Info Peserta ========
        document.getElementById('pesertaInfo').innerHTML = `
            <div class="info-item"><p>Nama Lengkap</p><p>${p.nama}</p></div>
            <div class="info-item"><p>Program Studi</p><p>${p.prodi}</p></div>
            <div class="info-item"><p>Universitas</p><p>${p.universitas}</p></div>
            <div class="info-item"><p>Status</p><p>${p.status}</p></div>
            <div class="info-item"><p>Tanggal Mulai</p><p>${p.tanggal_mulai}</p></div>
            <div class="info-item"><p>Tanggal Selesai</p><p>${p.tanggal_selesai}</p></div>
        `;

        // ======== Tabel Kehadiran ========
        document.getElementById('kehadiranTableBody').innerHTML =
            p.attendances.map(a => `
            <tr>
                <td>${a.tanggal}</td>
                <td>${a.jam_masuk ?? '-'}</td>
                <td>${a.jam_keluar ?? '-'}</td>
                <td><span class="status-badge">${a.status}</span></td>
            </tr>
            `).join('');

        // ======== Tabel Izin ========
        document.getElementById('izinTableBody').innerHTML =
            p.izin.map(i => `
            <tr>
                <td>${i.created_at.substring(0, 10)}</td>
                <td>${i.alasan}</td>
            </tr>
            `).join('');

        // ======== Tabel Logbook ========
        document.getElementById('logbookTableBody').innerHTML =
            p.logbooks.map(l => `
            <tr>
                <td>${l.date ?? '-'}</td>
                <td>${l.description ?? '-'}</td>
            </tr>
            `).join('');

        lucide.createIcons();
    }

    // ===============================
    // KEMBALI KE LIST
    // ===============================
    function showListView() {
        document.getElementById('detailView').classList.add('hidden');
        document.getElementById('listView').classList.remove('hidden');
    }

    // ===============================
    // SEARCH
    // ===============================
    document.getElementById('searchInput').addEventListener('input', (e) => {
        const q = e.target.value.toLowerCase();
        const filtered = pesertaData.filter(p =>
            p.nama.toLowerCase().includes(q) ||
            p.universitas.toLowerCase().includes(q)
        );
        renderPesertaTable(filtered);
    });

    // ===============================
    // START
    // ===============================
    loadPeserta();
    lucide.createIcons();

    function downloadPDF() {
      const element = document.getElementById('pdfArea');

      const opt = {
          margin:       0.5,
          filename:     `Laporan_${selectedPeserta.nama.replace(/\s+/g, '_')}.pdf`,
          image:        { type: 'jpeg', quality: 0.98 },
          html2canvas:  { scale: 2 },
          jsPDF:        { unit: 'cm', format: 'a4', orientation: 'portrait' }
      };

      html2pdf().set(opt).from(element).save();
  }
    </script>
</body>
</html>