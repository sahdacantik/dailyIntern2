<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logbook Kegiatan Magang</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: whitesmoke;
            min-height: 100vh;
            position: relative;
        }

        /* Floating Elements Background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(224, 243, 248, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(199, 230, 241, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(175, 208, 221, 0.2) 0%, transparent 50%);
            pointer-events: none;
            z-index: 0;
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

        .page-container {
            padding: 100px 30px 30px;
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .datetime-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            padding: 30px;
            margin-bottom: 30px;
            text-align: center;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }

        .datetime-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(224, 243, 248, 0.4), transparent);
            transition: left 0.6s ease;
        }

        .datetime-card:hover::before {
            left: 100%;
        }

        .current-date {
            font-size: 1.8rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
            position: relative;
            z-index: 2;
        }

        .current-time {
            font-size: 2.5rem;
            font-weight: 300;
            color: #94bbc8;
            position: relative;
            z-index: 2;
            letter-spacing: -1px;
        }

        .main-content {
            background: rgba(255, 255, 255, 0.95);
            padding: 35px;
            border-radius: 25px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .main-content::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(175, 208, 221, 0.1), transparent);
            transition: left 0.8s ease;
        }

        .main-content:hover::before {
            left: 100%;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
            z-index: 2;
        }

        .form-label {
            display: block;
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }

        .form-textarea {
            width: 100%;
            min-height: 150px;
            padding: 20px;
            border: 2px solid rgba(175, 208, 221, 0.3);
            border-radius: 20px;
            font-size: 16px;
            font-family: inherit;
            resize: vertical;
            background: rgba(255, 255, 255, 0.8);
            color: #333;
            transition: all 0.3s ease;
        }

        .form-textarea:focus {
            outline: none;
            border-color: #94bbc8;
            box-shadow: 0 0 0 3px rgba(148, 187, 200, 0.2);
            background: white;
        }

        .form-textarea::placeholder {
            color: #94bbc8;
        }

        .submit-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #94bbc8, #bacdd3);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s ease;
            margin-top: 10px;
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transition: all 0.4s ease;
            transform: translate(-50%, -50%);
        }

        .submit-btn:hover::before {
            width: 300px;
            height: 300px;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(148, 187, 200, 0.4);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .submit-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        /* History Section */
        .history-section {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            padding: 35px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }

        .history-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(175, 208, 221, 0.1), transparent);
            transition: left 0.8s ease;
        }

        .history-section:hover::before {
            left: 100%;
        }

        .history-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 25px;
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .history-title::before {
            content: '📋';
            font-size: 1.3rem;
        }

        .history-item {
            background: rgba(224, 243, 248, 0.3);
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 15px;
            position: relative;
            z-index: 2;
            transition: all 0.3s ease;
            border: 1px solid rgba(175, 208, 221, 0.2);
        }

        .history-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(224, 243, 248, 0.4);
            background: rgba(224, 243, 248, 0.5);
        }

        .history-date {
            font-size: 0.9rem;
            color: #94bbc8;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .history-content {
            color: #333;
            line-height: 1.6;
            font-size: 0.95rem;
        }

        .new-item {
            background: rgba(76, 175, 80, 0.1) !important;
            border-color: rgba(76, 175, 80, 0.3) !important;
            animation: highlightNew 2s ease-in-out;
        }

        @keyframes highlightNew {
            0%, 100% { background: rgba(224, 243, 248, 0.3) !important; }
            50% { background: rgba(76, 175, 80, 0.2) !important; }
        }

        .empty-history {
            text-align: center;
            color: #94bbc8;
            font-style: italic;
            padding: 40px 20px;
            position: relative;
            z-index: 2;
        }



        /* Responsive Design */
        @media (max-width: 768px) {
            .page-container {
                padding: 90px 20px 30px;
            }

            .header {
                padding: 15px 20px;
            }

            .page-title {
                font-size: 20px;
            }

            .current-date {
                font-size: 1.4rem;
            }

            .current-time {
                font-size: 2rem;
            }

            .main-content, .history-section {
                padding: 25px;
            }

            .back-btn, .profile-icon, .notification-icon {
                width: 40px;
                height: 40px;
            }
        }

        /* Loading Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .datetime-card {
            animation: fadeInUp 0.6s ease forwards;
            animation-delay: 0.1s;
        }

        .main-content {
            animation: fadeInUp 0.6s ease forwards;
            animation-delay: 0.3s;
        }

        .history-section {
            animation: fadeInUp 0.6s ease forwards;
            animation-delay: 0.5s;
        }

        /* Notification Animations */
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes slideOutRight {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(100px);
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <span class="back-btn" onclick="window.history.back()">←</span>
            <h1 class="page-title">Logbook</h1>
        </div>
    </div>
    
    <div class="page-container">
        <div class="datetime-card">
            <div class="current-date" id="current-date"></div>
            <div class="current-time" id="current-time"></div>
        </div>

        <div class="main-content">
            <form action="{{ route('peserta.laporan_peserta.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="description">Deskripsi Kegiatan Magang Hari Ini</label>
                    <textarea class="form-textarea" id="description" name="description" placeholder="Deskripsikan kegiatan magang yang telah dilakukan hari ini..." required></textarea>
                </div>

                <button type="submit" class="submit-btn" id="submitBtn">
                    <span>💾</span>
                    Simpan Logbook
                </button>
            </form>
        </div>

        <div class="history-section">
        <div class="history-title">Riwayat Kegiatan Magang</div>
        <div id="history-container">

            @if($logbooks->isEmpty())
                <div class="empty-history">
                    Belum ada kegiatan yang dicatat. Mulai tulis logbook pertama Anda!
                </div>
            @else
                @foreach($logbooks as $log)
                    <div class="history-item">
                        <div class="history-date">
                            {{ \Carbon\Carbon::parse($log->date)->format('d M Y') }}
                        </div>
                        <div class="history-description">
                            {{ $log->description }}
                        </div>
                    </div>
                @endforeach
            @endif
    </div>
</div>

    </div>

    <script>
        // Storage key untuk menyimpan data logbook
        const LOGBOOK_STORAGE_KEY = 'logbook_data';

        function navigateTo(page, event = null) {
            const routes = {
                notifikasi_peserta: '/peserta.notifikasi_peserta',
                profile_peserta: '/peserta.profile_peserta'
            };
            window.location.href = routes[page] || '/';
        }

        // Format tanggal Indonesia
        function formatIndonesianDate(date) {
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                           'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            
            const dayName = days[date.getDay()];
            const day = date.getDate();
            const month = months[date.getMonth()];
            const year = date.getFullYear();
            
            return `${dayName}, ${day} ${month} ${year}`;
        }

        // Format tanggal dan waktu untuk history
        function formatHistoryDateTime(date) {
            const formattedDate = formatIndonesianDate(date);
            const hours = String(date.getHours()).padStart(2, '0');
            const minutes = String(date.getMinutes()).padStart(2, '0');
            
            return `${formattedDate} - ${hours}:${minutes}`;
        }

        // Update waktu dan tanggal real-time
        function updateDateTime() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            
            document.getElementById('current-time').textContent = `${hours}:${minutes}:${seconds}`;
            document.getElementById('current-date').textContent = formatIndonesianDate(now);
        }

        // Simpan data ke memory (karena tidak bisa pakai localStorage di artifacts)
        let logbookData = [];

        // Load existing data saat halaman dimuat
        function loadLogbookData() {
            // Simulasi data awal untuk demo
            const existingData = [
                {
                    id: 1,
                    date: new Date(2025, 7, 10, 14, 30),
                    description: "Orientasi dan pengenalan lingkungan kerja, pertemuan dengan mentor, pemberian brief tentang proyek yang akan dikerjakan."
                },
                {
                    id: 2,
                    date: new Date(2025, 7, 11, 9, 15),
                    description: "Mulai belajar tentang sistem manajemen database yang digunakan perusahaan, mengikuti training online tentang tools development."
                }
            ];
            
            logbookData = existingData;
            displayHistory();
        }

        // Submit logbook - FUNGSI UTAMA
        function submitLogbook(event) {
            event.preventDefault();
            
            console.log('Submit logbook dipanggil'); // Debug
            
            const description = document.getElementById('activityDescription').value.trim();
            
            if (!description) {
                showNotification('Mohon isi deskripsi kegiatan!', 'warning');
                return;
            }

            const submitBtn = document.getElementById('submitBtn');
            const originalHTML = submitBtn.innerHTML;
            
            submitBtn.innerHTML = '<span>⏳</span> Menyimpan...';
            submitBtn.disabled = true;

            // Simulasi proses penyimpanan
            setTimeout(() => {
                console.log('Mulai menyimpan data'); // Debug
                
                // Buat entry baru
                const newEntry = {
                    id: Date.now(),
                    date: new Date(),
                    description: description
                };
                
                console.log('Entry baru:', newEntry); // Debug
                
                // Tambahkan ke array data
                logbookData.unshift(newEntry);
                
                console.log('Data setelah ditambah:', logbookData); // Debug
                
                // Update tampilan history
                displayHistory();
                
                // Highlight entry baru setelah sedikit delay
                setTimeout(() => {
                    highlightNewEntry(newEntry.id);
                }, 100);
                
                // Reset form
                document.getElementById('activityDescription').value = '';
                
                // Reset button
                submitBtn.innerHTML = originalHTML;
                submitBtn.disabled = false;
                
                showNotification('Logbook berhasil disimpan!', 'success');
                
                console.log('Proses selesai'); // Debug
            }, 1000); // Kurangi delay jadi 1 detik
        }

        // Display semua history - FUNGSI UTAMA UNTUK TAMPILKAN RIWAYAT
        function displayHistory() {
            console.log('displayHistory dipanggil, data:', logbookData); // Debug
            
            const historyContainer = document.getElementById('history-container');
            
            if (!historyContainer) {
                console.error('History container tidak ditemukan!');
                return;
            }
            
            if (logbookData.length === 0) {
                historyContainer.innerHTML = `
                    <div class="empty-history">
                        Belum ada kegiatan yang dicatat. Mulai tulis logbook pertama Anda!
                    </div>
                `;
                return;
            }
            
            historyContainer.innerHTML = '';
            
            logbookData.forEach((entry, index) => {
                console.log(`Membuat entry ${index}:`, entry); // Debug
                
                const historyItem = document.createElement('div');
                historyItem.className = 'history-item';
                historyItem.setAttribute('data-id', entry.id);
                
                historyItem.innerHTML = `
                    <div class="history-date">${formatHistoryDateTime(entry.date)}</div>
                    <div class="history-content">${entry.description}</div>
                `;
                
                historyContainer.appendChild(historyItem);
            });
            
            console.log('History berhasil ditampilkan'); // Debug
        }

        // Highlight entry baru
        function highlightNewEntry(id) {
            const entry = document.querySelector(`[data-id="${id}"]`);
            if (entry) {
                entry.classList.add('new-item');
                setTimeout(() => {
                    entry.classList.remove('new-item');
                }, 3000);
            }
        }

        // Update setiap detik
        setInterval(updateDateTime, 1000);
        updateDateTime();

        // Notification function
        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 15px 25px;
                border-radius: 12px;
                color: white;
                font-weight: 600;
                z-index: 10000;
                animation: slideInRight 0.3s ease;
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
                max-width: 300px;
            `;
            
            if (type === 'success') {
                notification.style.background = 'linear-gradient(135deg, #4CAF50, #45a049)';
            } else if (type === 'warning') {
                notification.style.background = 'linear-gradient(135deg, #ff9800, #f57c00)';
            }
            
            notification.textContent = message;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOutRight 0.3s ease';
                setTimeout(() => {
                    notification.remove();
                }, 300);
            }, 3000);
        }

        // Auto-resize textarea
        document.getElementById('activityDescription').addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.max(150, this.scrollHeight) + 'px';
        });

        // Load data saat halaman dimuat
        window.addEventListener('load', function() {
            loadLogbookData();
        });
    </script>
</body>
</html>