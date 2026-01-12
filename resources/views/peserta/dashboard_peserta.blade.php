<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DailyIntern</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e0f3f8 0%, #c7e6f1 25%, #afd0dd 50%, #bacdd3 75%, #94bbc8 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        /* Header */
        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 20px 30px;
            margin-bottom: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .logo-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 18px;
        }

        .logo img {
            max-width: 150%;
            max-height: 150%;
            object-fit: contain;
        }
        
        .title-section h1 {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(45deg, #bacdd3, #94bbc8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 5px;
        }
        
        .title-section p {
            color: #666;
            font-size: 14px;
        }
        
        .admin-section {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .header-buttons {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .header-btn {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: rgba(175, 208, 221, 0.1);
            border: 2px solid rgba(175, 208, 221, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #94bbc8;
            font-size: 18px;
            position: relative;
            font-weight: 600;
        }
        
        .header-btn:hover {
            background: rgba(175, 208, 221, 0.2);
            border-color: rgba(175, 208, 221, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(175, 208, 221, 0.3);
        }
        
        .header-btn:active {
            transform: translateY(0);
            box-shadow: 0 4px 15px rgba(175, 208, 221, 0.2);
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        .profile-section {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 20px;
            background: rgba(175, 208, 221, 0.1);
            border: 2px solid rgba(175, 208, 221, 0.2);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .profile-section:hover {
            background: rgba(175, 208, 221, 0.2);
            border-color: rgba(175, 208, 221, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(175, 208, 221, 0.3);
        }
        
        .profile-section:active {
            transform: translateY(0);
            box-shadow: 0 4px 15px rgba(175, 208, 221, 0.2);
        }
        
        .admin-info {
            text-align: left;
        }
        
        .admin-info h3 {
            font-size: 14px;
            color: #333;
            margin-bottom: 2px;
            font-weight: 600;
        }
        
        .admin-info span {
            font-size: 11px;
            color: #666;
        }
        
        .admin-avatar {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: linear-gradient(45deg, #c7e6f1, #afd0dd);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 14px;
            border: 2px solid rgba(175, 208, 221, 0.2);
            overflow: hidden;
        }

        .admin-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 6px;
        }

        .header-profile {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .header-profile img {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
        }

        .header-profile .name {
            font-weight: 600;
            font-size: 14px;
            white-space: nowrap;
        }

        .header-profile i {
            font-size: 14px;
            cursor: pointer;
        }

        /* Welcome Section */
        .welcome-section {
            margin-bottom: 30px;
        }

        .welcome-title {
            font-size: 28px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .welcome-subtitle {
            color: #666;
            font-size: 16px;
            margin-bottom: 20px;
        }

        /* Countdown Section */
        .countdown-section {
            background: linear-gradient(135deg, #e0f3f8 0%, #c7e6f1 50%, #afd0dd 100%);
            border-radius: 25px;
            padding: 40px;
            text-align: center;
            color: #2c3e50;
            margin-bottom: 40px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        .countdown-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.15), transparent);
            animation: shine 4s infinite;
        }

        @keyframes shine {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .countdown-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 15px;
            position: relative;
            z-index: 2;
        }

        .countdown-number {
            font-size: 56px;
            font-weight: bold;
            margin-bottom: 15px;
            position: relative;
            z-index: 2;
            background: linear-gradient(135deg, #bacdd3, #94bbc8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .countdown-text {
            font-size: 16px;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }

        /* Menu Grid */
        .menu-section {
            margin-bottom: 40px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }

        .menu-item {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 30px;
            padding: 25px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            min-width: 200px;
            max-width: 100%;
            height: 180px;
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
        }

        .menu-item img {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        .menu-text {
            font-size: 18px;
            font-weight: 600;
            color: #2c3e50;
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .menu-item:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            background: rgba(255, 255, 255, 1);
        }

        .menu-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(224, 243, 248, 0.6), transparent);
            transition: left 0.6s ease;
            z-index: 1;
        }

        .menu-item:hover::before {
            left: 100%;
        }

        .menu-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            flex-shrink: 0;
            position: relative;
            z-index: 2;
        }

        .badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ff4757;
            color: white;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
        }

        /* Statistics Section */
        .stats-section {
            margin-bottom: 40px;
        }

        .section-title {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 25px;
            padding: 35px;
            text-align: center;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.12);
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.4s ease;
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .stat-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.18);
        }

        .stat-card.green {
            background: linear-gradient(135deg, #e0f3f8, #c7e6f1);
            color: #2c3e50;
            border-left: 5px solid #4CAF50;
        }

        .stat-card.blue {
            background: linear-gradient(135deg, #c7e6f1, #afd0dd);
            color: #2c3e50;
            border-left: 5px solid #2196F3;
        }

        .stat-card.orange {
            background: linear-gradient(135deg, #afd0dd, #bacdd3);
            color: #2c3e50;
            border-left: 5px solid #FF9800;
        }

        .stat-card.red {
            background: linear-gradient(135deg, #bacdd3, #94bbc8);
            color: #2c3e50;
            border-left: 5px solid #F44336;
        }

        .stat-number {
            font-size: 48px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 5px;
        }

        .stat-description {
            font-size: 16px;
            font-weight: 500;
        }

        /* Activity Log Section */
        .activity-section {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 25px;
            padding: 35px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.12);
            margin-bottom: 30px;
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .activity-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 20px;
            border-radius: 18px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
            cursor: pointer;
            border-left: 4px solid transparent;
        }

        .activity-item:hover {
            background: linear-gradient(135deg, #e0f3f8, rgba(199, 230, 241, 0.5));
            transform: translateX(5px);
            border-left: 4px solid #afd0dd;
        }

        .activity-icon {
            width: 55px;
            height: 55px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 22px;
            flex-shrink: 0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .activity-icon.success {
            background: linear-gradient(135deg, #4CAF50, #45a049);
        }

        .activity-icon.warning {
            background: linear-gradient(135deg, #FF9800, #F57C00);
        }

        .activity-icon.info {
            background: linear-gradient(135deg, #2196F3, #1976D2);
        }

        .activity-content {
            flex: 1;
        }

        .activity-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .activity-description {
            font-size: 14px;
            color: #666;
        }

        .activity-time {
            font-size: 12px;
            color: #999;
            text-align: right;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .menu-grid {
                grid-template-columns: 1fr;
                padding: 0;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .header-right {
                width: 100%;
                justify-content: flex-end;
            }

            .welcome-title {
                font-size: 24px;
            }

            .stat-number {
                font-size: 36px;
            }

            .countdown-number {
                font-size: 36px;
            }

            .menu-item, .stat-card {
                min-width: 100%;
            }

            .profile-section {
                padding: 4px 8px;
                gap: 6px;
            }

            .admin-avatar {
                width: 28px;
                height: 28px;
            }

            .admin-info h3 {
                font-size: 12px;
            }

            .admin-info span {
                font-size: 10px;
            }
        }

        /* Animations */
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

        .countdown-section {
            animation: fadeInUp 0.6s ease forwards;
        }

        .menu-item {
            animation: fadeInUp 0.6s ease forwards;
        }

        .stat-card {
            animation: fadeInUp 0.6s ease forwards;
        }

        .activity-item {
            animation: fadeInUp 0.6s ease forwards;
        }

        .countdown-section { animation-delay: 0.1s; }

        .menu-item:nth-child(1) { animation-delay: 0.2s; }
        .menu-item:nth-child(2) { animation-delay: 0.3s; }
        .menu-item:nth-child(3) { animation-delay: 0.4s; }
        .menu-item:nth-child(4) { animation-delay: 0.5s; }

        .stat-card:nth-child(1) { animation-delay: 0.7s; }
        .stat-card:nth-child(2) { animation-delay: 0.8s; }
        .stat-card:nth-child(3) { animation-delay: 0.9s; }
        .stat-card:nth-child(4) { animation-delay: 1.0s; }

        .activity-item:nth-child(1) { animation-delay: 1.1s; }
        .activity-item:nth-child(2) { animation-delay: 1.2s; }
        .activity-item:nth-child(3) { animation-delay: 1.3s; }
        .activity-item:nth-child(4) { animation-delay: 1.4s; }
        .activity-item:nth-child(5) { animation-delay: 1.5s; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo-section">
                <div class="logo">
                    <img src="{{ asset('images/logo_bogor.svg') }}" alt="Logo Bogor">
                </div>
                <div class="title-section">
                    <h1>Sistem Manajemen Magang DPRD</h1>
                    <p>Dewan Perwakilan Rakyat Daerah Kota Bogor</p>
                </div>
            </div>
            <div class="admin-section">
                <div class="profile-section" onclick="navigateTo('profile_peserta')" title="Profil Admin">
                    <div class="admin-info">
                        <h3>{{ Auth::user()->peserta->nama ?? Auth::user()->name }}</h3>
                    </div>
                    <div class="admin-avatar">
                        <img src="{{ asset('images/profile_peserta.svg') }}" alt="Profil Pengguna">
                    </div>
                </div>
            </div>
        </div>

        <div class="welcome-section">
            <h1>Selamat Datang, {{ Auth::user()->peserta->nama }}! 👋</h1>
            <p>{{ Auth::user()->peserta->universitas }} - {{ Auth::user()->peserta->prodi }}</p>
        </div>

        <div class="countdown-section">
            <div class="countdown-title">Sisa Waktu Magang</div>
            <div class="countdown-number">{{ $sisaHari }}</div>
            <div class="countdown-text">hari lagi menuju selesai magang</div>
        </div>

        <div class="menu-section">
            <div class="menu-grid">
                <div class="menu-item" onclick="navigateTo('absensi_peserta')">
                    <svg width="50" height="50" viewBox="0 0 50 50" fill="#4CAF50">
                        <circle cx="25" cy="25" r="18" fill="none" stroke="currentColor" stroke-width="3"/>
                        <path d="M18 25l5 5 9-10" stroke="currentColor" stroke-width="3"/>
                    </svg>
                    <div class="menu-text">Kehadiran</div>
                </div>

                <div class="menu-item" onclick="navigateTo('laporan_peserta')">
                    <svg width="50" height="50" viewBox="0 0 50 50" fill="#9C27B0">
                        <rect x="8" y="5" width="34" height="40" rx="2" fill="none" stroke="currentColor" stroke-width="2"/>
                        <path d="M15 15h20M15 22h20M15 29h15" stroke="currentColor" stroke-width="2"/>
                    </svg>
                    <div class="menu-text">Logbook</div>
                </div>

                <div class="menu-item" onclick="navigateTo('pengajuan_izin')">
                    <svg width="50" height="50" viewBox="0 0 50 50" fill="#FF9800">
                        <rect x="10" y="8" width="30" height="36" rx="2" fill="none" stroke="currentColor" stroke-width="2"/>
                        <path d="M18 16h14M18 22h14M18 28h10" stroke="currentColor" stroke-width="2"/>
                    </svg>
                    <div class="menu-text">Pengajuan Izin</div>
                </div>

                <div class="menu-item" onclick="navigateTo('statistik_peserta')">
                    <svg width="50" height="50" viewBox="0 0 50 50" fill="#F44336">
                        <rect x="8" y="20" width="6" height="20" fill="currentColor"/>
                        <rect x="18" y="15" width="6" height="25" fill="currentColor"/>
                        <rect x="28" y="10" width="6" height="30" fill="currentColor"/>
                        <rect x="38" y="25" width="6" height="15" fill="currentColor"/>
                    </svg>
                    <div class="menu-text">Grafik & Laporan</div>
                </div>

                <div class="menu-item" onclick="navigateTo('progress_magang')">
                    <svg width="50" height="50" viewBox="0 0 50 50" fill="#03A9F4">
                        <rect x="10" y="8" width="30" height="36" rx="2" fill="none" stroke="currentColor" stroke-width="2"/>
                        <path d="M18 20h14M18 28h14M18 36h10" stroke="currentColor" stroke-width="2"/>
                    </svg>
                    <div class="menu-text">Laporan</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function navigateTo(page, event = null) {
            if (event && event.currentTarget) {
                const targetElement = event.currentTarget;
                targetElement.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    targetElement.style.transform = '';
                    performNavigation(page);
                }, 150);
            } else {
                performNavigation(page);
            }
        }

        function performNavigation(page) {
            const routes = {
                pengajuan_izin: "{{ route('peserta.pengajuan_izin') }}",
                absensi_peserta: "{{ route('peserta.absensi_peserta') }}",
                laporan_peserta: "{{ route('peserta.laporan_peserta') }}",
                statistik_peserta: "{{ route('peserta.statistik_peserta') }}",
                profile_peserta: "{{ route('peserta.profile_peserta') }}",
                progress_magang: "{{ route('peserta.progress_magang') }}",
            };
            window.location.href = routes[page] || '/';
        }

        document.querySelectorAll('.menu-item').forEach(item => {
            item.addEventListener('click', function() {
                // navigateTo akan menangani efek klik
            });
        });

        // Efek parallax ringan
        document.addEventListener('mousemove', (e) => {
            const items = document.querySelectorAll('.menu-item, .stat-card');
            const x = e.clientX / window.innerWidth;
            const y = e.clientY / window.innerHeight;

            items.forEach((item, index) => {
                const speed = (index + 1) * 0.3;
                const rotateX = (y - 0.5) * speed;
                const rotateY = (x - 0.5) * speed;

                item.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
            });
        });

        document.addEventListener('mouseleave', () => {
            const items = document.querySelectorAll('.menu-item, .stat-card');
            items.forEach(item => {
                item.style.transform = '';
            });
        });

        document.addEventListener('DOMContentLoaded', () => {
            const profileIcon = document.querySelector('.profile-icon');

            if (profileIcon) {
                profileIcon.addEventListener('click', function(e) {
                    navigateTo('profile_peserta', e);
                });
            }
        });

        // Counter animation for statistics
        function animateCounter(element, target) {
            let current = 0;
            const increment = target / 50;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    element.textContent = target;
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(current);
                }
            }, 30);
        }

        // Countdown animation
        function animateCountdown() {
            const countdownElement = document.getElementById('countdown-days');
            let current = 0;
            const target = 45;
            const increment = target / 60;
            
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    countdownElement.textContent = target;
                    clearInterval(timer);
                } else {
                    countdownElement.textContent = Math.floor(current);
                }
            }, 25);
        }

        // Start animations when page loads
        window.addEventListener('load', () => {
            const counters = document.querySelectorAll('.stat-number');
            const targets = [20, 2, 0, 0];
            
            setTimeout(() => {
                // Start countdown animation
                animateCountdown();
                
                // Start counter animations
                counters.forEach((counter, index) => {
                    animateCounter(counter, targets[index]);
                });
            }, 800);
        });

        // Ambil tanggal mulai & selesai dari Laravel
        const startDate = new Date("{{ Auth::user()->peserta->tanggal_mulai }}");
        const endDate   = new Date("{{ Auth::user()->peserta->tanggal_selesai }}");
        const today     = new Date();

        // Hitung selisih dalam hari
        const timeDiff  = endDate - today;
        const remainingDays = Math.ceil(timeDiff / (1000 * 60 * 60 * 24));

        // Tampilkan ke HTML
        document.getElementById('countdown-days').innerText = remainingDays > 0 ? remainingDays : 0;
    </script>
</body>
</html>