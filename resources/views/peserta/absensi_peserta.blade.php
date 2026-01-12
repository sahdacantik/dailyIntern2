<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi</title>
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

        .container {
            padding: 100px 30px 30px;
            max-width: 1400px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .time-card {
            background: linear-gradient(135deg, #94bbc8 0%, #bacdd3 50%, #afd0dd 100%);
            border-radius: 30px;
            padding: 50px;
            text-align: center;
            color: white;
            margin-bottom: 30px;
            box-shadow: 0 20px 60px rgba(148, 187, 200, 0.3);
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .time-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            animation: shine 3s infinite;
        }

        @keyframes shine {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .time-display {
            font-size: 4.5rem;
            font-weight: 300;
            margin-bottom: 15px;
            letter-spacing: -2px;
            position: relative;
            z-index: 2;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .date-display {
            font-size: 1.3rem;
            opacity: 0.95;
            margin-bottom: 10px;
            position: relative;
            z-index: 2;
        }

        .work-hours {
            font-size: 1rem;
            opacity: 0.85;
            position: relative;
            z-index: 2;
        }

        .status-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 40px;
        }

        .status-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 25px;
            padding: 35px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .status-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.15);
        }

        .status-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(224, 243, 248, 0.4), transparent);
            transition: left 0.6s ease;
        }

        .status-card:hover::before {
            left: 100%;
        }

        .status-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 25px;
            position: relative;
            z-index: 2;
        }

        .status-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #e0f3f8, #c7e6f1);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 28px;
            color: #94bbc8;
            box-shadow: 0 8px 25px rgba(224, 243, 248, 0.3);
            position: relative;
            z-index: 2;
        }

        .status-text {
            text-align: center;
            color: #666;
            font-size: 0.95rem;
            position: relative;
            z-index: 2;
            line-height: 1.5;
        }

        .attendance-buttons {
            display: flex;
            flex-direction: column;
            gap: 20px;
            position: relative;
            z-index: 2;
        }

        .btn {
            padding: 18px 25px;
            border: none;
            border-radius: 16px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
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

        .btn:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-checkin {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
            box-shadow: 0 8px 25px rgba(76, 175, 80, 0.3);
        }

        .btn-checkin:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(76, 175, 80, 0.4);
        }

        .btn-checkout {
            background: linear-gradient(135deg, #f5f5f5, #e0e0e0);
            color: #999;
            border: 2px solid #e0e0e0;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
        }

        .btn-checkout:hover {
            background: linear-gradient(135deg, #e0e0e0, #d0d0d0);
            transform: translateY(-2px);
        }

        .btn-note {
            font-size: 0.85rem;
            color: #999;
            text-align: center;
            margin-top: -10px;
            font-style: italic;
        }

        .check-icon {
            font-size: 20px;
            position: relative;
            z-index: 2;
        }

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
            font-size: 1.3rem;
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
            content: '📊';
            font-size: 1.2rem;
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
            position: relative;
            z-index: 2;
        }

        .history-table th {
            background: linear-gradient(135deg, #e0f3f8, #c7e6f1);
            padding: 15px 12px;
            text-align: left;
            font-weight: 700;
            color: #333;
            font-size: 0.95rem;
            border-radius: 12px 12px 0 0;
            border-bottom: 2px solid rgba(175, 208, 221, 0.2);
        }

        .history-table th:first-child {
            border-radius: 12px 0 0 0;
        }

        .history-table th:last-child {
            border-radius: 0 12px 0 0;
        }

        .history-table td {
            padding: 15px 12px;
            border-bottom: 1px solid rgba(224, 243, 248, 0.3);
            font-size: 0.95rem;
            transition: background-color 0.3s ease;
        }

        .history-table tr:hover td {
            background: rgba(224, 243, 248, 0.1);
        }

        .status-badge {
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-hadir {
            background: linear-gradient(135deg, #e8f5e8, #d4edda);
            color: #4CAF50;
            border: 1px solid rgba(76, 175, 80, 0.2);
        }

        .status-terlambat {
            background: linear-gradient(135deg, #fff3cd, #ffeaa7);
            color: #856404;
            border: 1px solid rgba(133, 100, 4, 0.2);
        }

        .new-record {
            background: rgba(76, 175, 80, 0.1) !important;
            animation: highlightNew 2s ease-in-out;
        }

        @keyframes highlightNew {
            0%, 100% { background: rgba(224, 243, 248, 0.1); }
            50% { background: rgba(76, 175, 80, 0.2); }
        }

        @media (max-width: 768px) {
            .container {
                padding: 90px 20px 30px;
            }

            .header {
                padding: 15px 20px;
            }

            .time-display {
                font-size: 3rem;
            }
            
            .status-section {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .page-title {
                font-size: 20px;
            }

            .time-card {
                padding: 35px 25px;
            }

            .status-card {
                padding: 25px;
            }

            .history-section {
                padding: 25px;
                overflow-x: auto;
            }

            .history-table {
                min-width: 500px;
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

        .time-card {
            animation: fadeInUp 0.6s ease forwards;
            animation-delay: 0.1s;
        }

        .status-card:nth-child(1) {
            animation: fadeInUp 0.6s ease forwards;
            animation-delay: 0.3s;
        }

        .status-card:nth-child(2) {
            animation: fadeInUp 0.6s ease forwards;
            animation-delay: 0.4s;
        }

        .history-section {
            animation: fadeInUp 0.6s ease forwards;
            animation-delay: 0.5s;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <span class="back-btn" onclick="window.history.back()">←</span>
            <h1 class="page-title">Kehadiran</h1>
        </div>
    </div>

    <div class="container">
        <div class="time-card">
            <div class="time-display" id="current-time">11.18.53</div>
            <div class="date-display" id="current-date">Rabu, 23 Juli 2025</div>
            <div class="work-hours">Jam kerja: 09.00 - 15.00</div>
        </div>

        <div class="status-section">
            <div class="status-card">
                <div class="status-title">Status Hari Ini</div>
                <div class="status-icon" id="status-icon">🕐</div>
                <div class="status-text" id="status-text">
                    @if ($statusHariIni)
                        {{ $statusHariIni->status }} 
                        ({{ $statusHariIni->jam_masuk ? 'Masuk: '.$statusHariIni->jam_masuk : '' }}
                        {{ $statusHariIni->jam_keluar ? ', Keluar: '.$statusHariIni->jam_keluar : '' }})
                    @else
                        Belum melakukan absensi hari ini
                    @endif
                </div>
            </div>

            <div class="status-card">
                <div class="status-title">Absensi Hari Ini</div>
                <div class="attendance-buttons">
                    <form action="{{ route('peserta.absensi.masuk') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-checkin">
                            <span class="check-icon">✓</span>
                            Absen Masuk
                        </button>
                    </form>

                    <form action="{{ route('peserta.absensi.keluar') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-checkout">
                            <span class="check-icon">↗</span>
                            Absen Keluar
                        </button>
                    </form>
                    </button>
                    <div class="btn-note" id="checkout-note">Absen Masuk terlebih dahulu</div>
                </div>
            </div>
        </div>

        <div class="history-section">
            <div class="history-title">Riwayat Absensi Terbaru</div>
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Masuk</th>
                        <th>Keluar</th>
                    </tr>
                </thead>
                <tbody id="history-tbody">
                    @forelse ($attendances as $attendance)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($attendance->tanggal)->translatedFormat('d M') }}</td>
                            <td>
                                <span class="status-badge {{ str_contains($attendance->status, 'Telat') || str_contains($attendance->status, 'Lebih Awal') ? 'status-terlambat' : 'status-hadir' }}">
                                    {{ $attendance->status }}
                                </span>
                            </td>
                            <td>{{ $attendance->jam_masuk ?? '-' }}</td>
                            <td>{{ $attendance->jam_keluar ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center">Belum ada riwayat absensi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // State management
        let attendanceState = {
            isCheckedIn: false,
            checkinTime: null,
            checkoutTime: null,
            date: null
        };

        function navigateTo(page, event = null) {
            const routes = {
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

        // Format tanggal untuk tabel (singkat)
        function formatShortDate(date) {
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 
                           'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            
            const day = date.getDate();
            const month = months[date.getMonth()];
            
            return `${day} ${month}`;
        }

        // Update waktu dan tanggal real-time
        function updateTime() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            
            document.getElementById('current-time').textContent = `${hours}.${minutes}.${seconds}`;
            document.getElementById('current-date').textContent = formatIndonesianDate(now);
        }

        // Tentukan status berdasarkan waktu checkin
        function determineStatus(checkinTime) {
            const [hours, minutes] = checkinTime.split('.').map(Number);
            const checkinMinutes = hours * 60 + minutes;
            const workStartMinutes = 9 * 60; // 09:00 dalam menit
            
            return checkinMinutes > workStartMinutes ? 'Terlambat' : 'Hadir';
        }

        // Tambah record baru ke riwayat
        function addToHistory(date, status, checkinTime, checkoutTime) {
            const tbody = document.getElementById('history-tbody');
            const newRow = document.createElement('tr');
            newRow.classList.add('new-record');
            
            const statusClass = status === 'Hadir' ? 'status-hadir' : 'status-terlambat';
            
            newRow.innerHTML = `
                <td>${formatShortDate(date)}</td>
                <td><span class="status-badge ${statusClass}">${status}</span></td>
                <td>${checkinTime}</td>
                <td>${checkoutTime}</td>
            `;
            
            // Tambah di paling atas
            tbody.insertBefore(newRow, tbody.firstChild);
            
            // Hapus highlight setelah 3 detik
            setTimeout(() => {
                newRow.classList.remove('new-record');
            }, 3000);
        }

        // Update setiap detik
        setInterval(updateTime, 1000);
        updateTime();

        // Event listener untuk tombol checkin
        document.getElementById('checkin-btn').addEventListener('click', function() {
            if (!attendanceState.isCheckedIn) {
                const now = new Date();
                const timeString = `${String(now.getHours()).padStart(2, '0')}.${String(now.getMinutes()).padStart(2, '0')}`;
                
                attendanceState.isCheckedIn = true;
                attendanceState.checkinTime = timeString;
                attendanceState.date = now;
                
                // Update checkin button
                this.style.background = 'linear-gradient(135deg, #e0e0e0, #d0d0d0)';
                this.style.color = '#999';
                this.innerHTML = '<span class="check-icon">✓</span> Sudah Absen Masuk';
                
                // Update note
                document.getElementById('checkin-note').textContent = `Masuk: ${timeString}`;
                
                // Enable checkout button
                const checkoutBtn = document.getElementById('checkout-btn');
                checkoutBtn.style.background = 'linear-gradient(135deg, #ff5722, #f4511e)';
                checkoutBtn.style.color = 'white';
                checkoutBtn.style.border = 'none';
                checkoutBtn.style.boxShadow = '0 8px 25px rgba(255, 87, 34, 0.3)';
                
                // Update checkout note
                document.getElementById('checkout-note').textContent = 'Tekan untuk Absen Keluar';
                
                // Update status
                document.getElementById('status-text').textContent = `Sudah absen masuk pada ${timeString}`;
                document.getElementById('status-icon').textContent = '✓';
                document.getElementById('status-icon').style.background = 'linear-gradient(135deg, #e8f5e8, #d4edda)';
                document.getElementById('status-icon').style.color = '#4CAF50';
                
                // Show success message
                showNotification('Absen masuk berhasil!', 'success');
            }
        });

        // Event listener untuk tombol checkout
        document.getElementById('checkout-btn').addEventListener('click', function() {
            if (attendanceState.isCheckedIn && !attendanceState.checkoutTime) {
                const now = new Date();
                const timeString = `${String(now.getHours()).padStart(2, '0')}.${String(now.getMinutes()).padStart(2, '0')}`;
                
                attendanceState.checkoutTime = timeString;
                
                // Update checkout button
                this.style.background = 'linear-gradient(135deg, #e0e0e0, #d0d0d0)';
                this.style.color = '#999';
                this.innerHTML = '<span class="check-icon">✓</span> Sudah Absen Keluar';
                
                // Update note
                document.getElementById('checkout-note').textContent = `Keluar: ${timeString}`;
                
                // Update status
                document.getElementById('status-text').textContent = 'Absensi hari ini telah selesai';
                document.getElementById('status-icon').textContent = '🎉';
                
                // Tentukan status dan tambah ke riwayat
                const status = determineStatus(attendanceState.checkinTime);
                addToHistory(attendanceState.date, status, attendanceState.checkinTime, attendanceState.checkoutTime);
                
                showNotification('Absen keluar berhasil! Data tersimpan di riwayat.', 'success');
                
                // Reset state untuk hari berikutnya (opsional)
                // attendanceState = { isCheckedIn: false, checkinTime: null, checkoutTime: null, date: null };
                
            } else if (!attendanceState.isCheckedIn) {
                showNotification('Silakan absen masuk terlebih dahulu!', 'warning');
            } else if (attendanceState.checkoutTime) {
                showNotification('Anda sudah absen keluar hari ini!', 'info');
            }
        });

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
            } else if (type === 'info') {
                notification.style.background = 'linear-gradient(135deg, #2196F3, #1976D2)';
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

        // Add slide animations
        const style = document.createElement('style');
        style.textContent = `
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
        `;
        document.head.appendChild(style);

        // Reset absensi setiap hari baru (untuk demo)
        function checkNewDay() {
            const now = new Date();
            const today = now.toDateString();
            const lastDate = attendanceState.date ? attendanceState.date.toDateString() : null;
            
            if (lastDate && lastDate !== today) {
                // Reset state untuk hari baru
                attendanceState = {
                    isCheckedIn: false,
                    checkinTime: null,
                    checkoutTime: null,
                    date: null
                };
                
                // Reset UI
                resetUI();
            }
        }

        function resetUI() {
            // Reset checkin button
            const checkinBtn = document.getElementById('checkin-btn');
            checkinBtn.style.background = 'linear-gradient(135deg, #4CAF50, #45a049)';
            checkinBtn.style.color = 'white';
            checkinBtn.innerHTML = '<span class="check-icon">✓</span> Absen Masuk';
            
            // Reset checkout button
            const checkoutBtn = document.getElementById('checkout-btn');
            checkoutBtn.style.background = 'linear-gradient(135deg, #f5f5f5, #e0e0e0)';
            checkoutBtn.style.color = '#999';
            checkoutBtn.style.border = '2px solid #e0e0e0';
            checkoutBtn.innerHTML = '<span class="check-icon">↗</span> Absen Keluar';
            
            // Reset notes
            document.getElementById('checkin-note').textContent = 'Tekan untuk Absen Masuk';
            document.getElementById('checkout-note').textContent = 'Absen Masuk terlebih dahulu';
            
            // Reset status
            document.getElementById('status-text').textContent = 'Belum melakukan absensi hari ini';
            document.getElementById('status-icon').textContent = '🕐';
            document.getElementById('status-icon').style.background = 'linear-gradient(135deg, #e0f3f8, #c7e6f1)';
            document.getElementById('status-icon').style.color = '#94bbc8';
        }

        // Check for new day every minute
        setInterval(checkNewDay, 60000);
    </script>
</body>
</html>