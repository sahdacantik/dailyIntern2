<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sistem Manajemen Magang DPRD Kota Bogor</title>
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
            gap: 12px;
            padding: 8px 16px;
            border-radius: 25px;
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
            font-size: 16px;
            color: #333;
            margin-bottom: 2px;
        }
        
        .admin-info span {
            font-size: 12px;
            color: #666;
        }
        
        .admin-avatar {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(45deg, #c7e6f1, #afd0dd);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 16px;
            border: 2px solid rgba(175, 208, 221, 0.2);
        }
        
        /* Stats Cards */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.15);
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--card-color);
        }
        
        .stat-card.total-peserta { --card-color: linear-gradient(45deg, #e0f3f8, #c7e6f1); }
        .stat-card.hadir-hari-ini { --card-color: linear-gradient(45deg, #c7e6f1, #afd0dd); }
        .stat-card.logbook-pending { --card-color: linear-gradient(45deg, #afd0dd, #bacdd3); }
        .stat-card.laporan-selesai { --card-color: linear-gradient(45deg, #bacdd3, #94bbc8); }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            background: var(--card-color);
            color: white;
            font-size: 20px;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .stat-change {
            font-size: 12px;
            padding: 4px 8px;
            border-radius: 20px;
            background: rgba(175, 208, 221, 0.2);
            color: #94bbc8;
        }
        
        /* Dashboard Content */
        .dashboard-content {
            margin-top: 0;
        }
        
        .content-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .reports-table-panel {
            grid-column: 1 / -1;
        }
        
        .panel-header {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .panel-header h3 {
            font-size: 18px;
            color: #333;
            font-weight: 600;
        }
        
        /* Chart */
        .chart-container {
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(45deg, #e0f3f8, #c7e6f1);
            border-radius: 15px;
            position: relative;
        }
        
        /* Table */
        .table-container {
            overflow-x: auto;
            margin-bottom: 20px;
        }
        
        .reports-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .reports-table th {
            background: #f8f9fa;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #e9ecef;
        }
        
        .reports-table td {
            padding: 15px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .reports-table tr:hover {
            background: rgba(175, 208, 221, 0.05);
        }
        
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .status-active {
            background: rgba(175, 208, 221, 0.2);
            color: #94bbc8;
        }
        
        .status-pending {
            background: rgba(186, 205, 211, 0.2);
            color: #bacdd3;
        }
        
        .status-completed {
            background: rgba(224, 243, 248, 0.2);
            color: #afd0dd;
        }
        
        .action-btn {
            background: linear-gradient(45deg, #afd0dd, #94bbc8);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s ease;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(175, 208, 221, 0.4);
        }
        
        .view-all-btn {
            width: 100%;
            background: rgba(175, 208, 221, 0.2);
            color: #94bbc8;
            border: 2px solid rgba(175, 208, 221, 0.3);
            padding: 12px;
            border-radius: 15px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .view-all-btn:hover {
            background: rgba(175, 208, 221, 0.3);
            border-color: rgba(175, 208, 221, 0.4);
        }
        
        /* Menu Grid */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-top: 30px;
            margin-bottom: 40px;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .menu-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        .menu-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.15);
        }
        
        .menu-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--menu-gradient);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 1;
        }
        
        .menu-card:hover::before {
            opacity: 0.05;
        }
        
        .menu-card.peserta { --menu-gradient: linear-gradient(45deg, #e0f3f8, #c7e6f1); }
        .menu-card.absensi { --menu-gradient: linear-gradient(45deg, #c7e6f1, #afd0dd); }
        .menu-card.laporan { --menu-gradient: linear-gradient(45deg, #afd0dd, #bacdd3); }
        .menu-card.dokumen { --menu-gradient: linear-gradient(45deg, #bacdd3, #94bbc8); }
        .menu-card.izin { --menu-gradient: linear-gradient(45deg, #94bbc8, #afd0dd); }
        
        .menu-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 20px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--menu-gradient);
            color: white;
            font-size: 28px;
            position: relative;
            z-index: 2;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        .menu-title {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            position: relative;
            z-index: 2;
        }
        
        .menu-desc {
            color: #666;
            font-size: 14px;
            line-height: 1.5;
            position: relative;
            z-index: 2;
        }
        
        /* Notification/Settings Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            backdrop-filter: blur(5px);
        }
        
        .modal-content {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            margin: 10% auto;
            padding: 30px;
            border-radius: 20px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
            animation: slideIn 0.3s ease-out;
        }
        
        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        
        .close:hover {
            color: #94bbc8;
        }
        
        .modal-header {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .modal-header h2 {
            color: #333;
            font-size: 20px;
            margin: 0;
        }
        
        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .header {
            animation: fadeIn 0.6s ease-out;
        }
        
        .stat-card {
            animation: fadeIn 0.8s ease-out;
        }
        
        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; }
        
        .menu-card {
            animation: fadeIn 1s ease-out;
        }
        
        .menu-card:nth-child(1) { animation-delay: 0.2s; }
        .menu-card:nth-child(2) { animation-delay: 0.3s; }
        .menu-card:nth-child(3) { animation-delay: 0.4s; }
        .menu-card:nth-child(4) { animation-delay: 0.5s; }
        .menu-card:nth-child(5) { animation-delay: 0.6s; }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                text-align: center;
                gap: 20px;
            }
            
            .admin-section {
                flex-direction: column;
                gap: 15px;
            }
            
            .content-row {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .stats-row {
                grid-template-columns: 1fr;
            }
            
            .menu-grid {
                grid-template-columns: 1fr;
            }
            
            .title-section h1 {
                font-size: 20px;
            }
            
            .table-container {
                overflow-x: auto;
            }
            
            .profile-section {
                order: -1;
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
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
                <div class="profile-section" onclick="navigateTo('profile_admin')" title="Profil Admin">
                    <div class="admin-info">
                        <h3>Admin</h3>
                        <span>Administrator</span>
                    </div>
                    <div class="admin-avatar">
                        <img src="{{ asset('images/profile.svg') }}" alt="Profil Pengguna">
                    </div>
                </div>
            </div>
        </div>

        <!-- Kuota Magang Section -->
        <div class="quota-section" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(10px); border-radius: 20px; padding: 30px; margin-bottom: 30px; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1); border: 1px solid rgba(255, 255, 255, 0.2);">
            <div class="panel-header" style="text-align: center; margin-bottom: 25px;">
                <h3 style="font-size: 22px; color: #333; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 10px;">
                    <span style="font-size: 24px;">📋</span> Antrian Magang per Bulan
                </h3>
            </div>
            
            <div class="quota-table-container" style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden;">
                    <thead>
                        <tr style="background: linear-gradient(45deg, #c7e6f1, #afd0dd);">
                            <th style="padding: 18px; text-align: center; font-weight: 600; color: white; font-size: 15px;">
                                <span style="margin-right: 5px;">📅</span> Bulan
                            </th>
                            <th style="padding: 18px; text-align: center; font-weight: 600; color: white; font-size: 15px;">
                                <span style="margin-right: 5px;">👥</span> Kuota Maksimal
                            </th>
                            <th style="padding: 18px; text-align: center; font-weight: 600; color: white; font-size: 15px;">
                                <span style="margin-right: 5px;">👤</span> Jumlah Terisi
                            </th>
                            <th style="padding: 18px; text-align: center; font-weight: 600; color: white; font-size: 15px;">
                                <span style="margin-right: 5px;">✨</span> Sisa Kuota
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom: 1px solid #f0f0f0; transition: all 0.3s ease;">
                            <td style="padding: 20px; text-align: center; font-weight: 600; color: #333; font-size: 15px;">November 2025</td>
                            <td style="padding: 20px; text-align: center;">
                                <span style="background: linear-gradient(45deg, #5b9bd5, #4a8bbf); color: white; padding: 8px 20px; border-radius: 25px; font-weight: 600; font-size: 16px; display: inline-block; box-shadow: 0 4px 15px rgba(91, 155, 213, 0.3);">60</span>
                            </td>
                            <td style="padding: 20px; text-align: center;">
                                <span style="background: linear-gradient(45deg, #70ad47, #5a9239); color: white; padding: 8px 20px; border-radius: 25px; font-weight: 600; font-size: 16px; display: inline-block; box-shadow: 0 4px 15px rgba(112, 173, 71, 0.3);">2</span>
                            </td>
                            <td style="padding: 20px; text-align: center;">
                                <span style="background: linear-gradient(45deg, #ffc000, #e6a800); color: white; padding: 8px 20px; border-radius: 25px; font-weight: 600; font-size: 16px; display: inline-block; box-shadow: 0 4px 15px rgba(255, 192, 0, 0.3);">58</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Menu Grid -->
        <div class="menu-grid">
            <div class="menu-card peserta" onclick="navigateTo('menu_peserta')">
                <div class="menu-icon">👨‍🎓</div>
                <div class="menu-title">Peserta Magang</div>
                <div class="menu-desc">Kelola data peserta magang, profil, dan informasi akademik</div>
            </div>
            
            <div class="menu-card absensi" onclick="navigateTo('absensi_admin')">
                <div class="menu-icon">📅</div>
                <div class="menu-title">Kehadiran</div>
                <div class="menu-desc">Monitoring kehadiran harian dan rekap absensi peserta</div>
            </div>
            
            <div class="menu-card laporan" onclick="navigateTo('laporan_admin')">
                <div class="menu-icon">📋</div>
                <div class="menu-title">Logbook Peserta</div>
                <div class="menu-desc">Review logbook harian peserta</div>
            </div>
            
            <div class="menu-card dokumen" onclick="navigateTo('dokumen_admin')">
                <div class="menu-icon">📁</div>
                <div class="menu-title">Manajemen Dokumen</div>
                <div class="menu-desc">Upload dan kelola dokumen terkait program magang</div>
            </div>
            
            <div class="menu-card izin" onclick="navigateTo('izin_admin')">
                <div class="menu-icon">📈</div>
                <div class="menu-title">Manajemen Izin Peserta</div>
                <div class="menu-desc">Menyetujui dan Menolak Izin Peserta</div>
            </div>
            
            <div class="menu-card monitoring" onclick="navigateTo('monitoring_laporan')">
                <div class="menu-icon">📊</div>
                <div class="menu-title">Monitoring Laporan</div>
                <div class="menu-desc">Pantau dan analisis laporan kegiatan magang</div>
            </div>
        </div>
    </div>

    <script>
        const routes = {
            absensi_admin: '/admin/absensi_admin',
            menu_peserta: '/admin/menu_peserta',
            laporan_admin: '/admin/laporan_admin',
            dokumen_admin: '/admin/dokumen_admin',
            izin_admin: '/admin/izin_admin',
            profile_admin: '/admin/profile_admin',
            monitoring_laporan: '/admin/monitoring-laporan'
        };
        function navigateTo(page) {
            const card = event.currentTarget;
            card.style.transform = 'scale(0.95)';

            setTimeout(() => {
                window.location.href = routes[page]; // pindah ke route yang sesuai
            }, 150);
        }

        // Add subtle background animation
        document.addEventListener('DOMContentLoaded', function() {
            const body = document.body;
            let mouseX = 0, mouseY = 0;
            
            document.addEventListener('mousemove', function(e) {
                mouseX = e.clientX / window.innerWidth;
                mouseY = e.clientY / window.innerHeight;
                
                // Using the color palette provided
                const colors = ['#e0f3f8', '#c7e6f1', '#afd0dd', '#bacdd3', '#94bbc8'];
                const baseHue = 190; // Blue-cyan range
                
                body.style.background = `linear-gradient(135deg, 
                    #e0f3f8 0%, 
                    #c7e6f1 25%, 
                    #afd0dd 50%, 
                    #bacdd3 75%, 
                    #94bbc8 100%)`;
            });
            
            // Simple chart simulation
            createSimpleChart();
        });
        
        function createSimpleChart() {
            const canvas = document.getElementById('attendanceChart');
            if (!canvas) return;
            
            const ctx = canvas.getContext('2d');
            const data = [65, 15, 70, 100, 85]; // Sample attendance data
            const labels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum'];
            
            // Set canvas size
            canvas.width = 300;
            canvas.height = 160;
            
            // Clear canvas
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            
            // Chart settings
            const barWidth = 40;
            const barSpacing = 10;
            const startX = 40;
            const maxHeight = 120;
            const baseY = 140;
            
            // Draw bars
            data.forEach((value, index) => {
                const x = startX + (barWidth + barSpacing) * index;
                const height = (value / 100) * maxHeight;
                const y = baseY - height;
                
                // Create gradient using the color palette
                const gradient = ctx.createLinearGradient(0, y, 0, baseY);
                gradient.addColorStop(0, '#afd0dd');
                gradient.addColorStop(1, '#94bbc8');
                
                // Draw bar
                ctx.fillStyle = gradient;
                ctx.fillRect(x, y, barWidth, height);
                
                // Draw label
                ctx.fillStyle = '#666';
                ctx.font = '12px Arial';
                ctx.textAlign = 'center';
                ctx.fillText(labels[index], x + barWidth/2, baseY + 15);
                
                // Draw value
                ctx.fillStyle = '#333';
                ctx.font = '10px Arial';
                ctx.fillText(value, x + barWidth/2, y - 5);
            });
        }
    </script>
</body>
</html>