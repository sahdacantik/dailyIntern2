<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi & Log Aktivitas</title>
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

        .main-content {
            padding: 140px 30px 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .tab-container {
            display: flex;
            gap: 8px;
            margin-bottom: 40px;
            background: rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(20px);
            padding: 8px;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .tab-button {
            background: transparent;
            border: none;
            padding: 16px 32px;
            font-size: 16px;
            font-weight: 600;
            color: #2c3e50;
            cursor: pointer;
            border-radius: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            flex: 1;
            text-align: center;
        }

        .tab-button.active {
            background: linear-gradient(135deg, #bacdd3 0%, #afd0dd 100%);
            color: #2c3e50;
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        }

        .tab-button:hover:not(.active) {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-1px);
        }

        .content-area {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 16px 64px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            position: relative;
            overflow: hidden;
        }

        .content-area::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, #e0f3f8, #c7e6f1, #afd0dd, #bacdd3, #94bbc8);
        }

        .day-section {
            margin-bottom: 32px;
        }

        .day-header {
            background: linear-gradient(135deg, #c7e6f1 0%, #afd0dd 100%);
            color: #2c3e50;
            padding: 12px 24px;
            border-radius: 16px;
            font-weight: 600;
            margin-bottom: 20px;
            display: inline-block;
            font-size: 15px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .notification-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .notification-item {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 16px 0;
            border-radius: 12px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .notification-item::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 74px;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(175, 208, 221, 0.3), transparent);
        }

        .notification-item:last-child::after {
            display: none;
        }

        .time-stamp {
            font-size: 14px;
            color: #94bbc8;
            min-width: 56px;
            font-weight: 600;
            font-family: 'SF Mono', 'Monaco', 'Inconsolata', monospace;
        }

        .notification-icon {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            position: relative;
        }

        .notification-icon::before {
            content: '';
            position: absolute;
            top: -1px;
            left: -1px;
            right: -1px;
            bottom: -1px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.3), rgba(255, 255, 255, 0.1));
            border-radius: 11px;
            z-index: -1;
        }

        .icon-document {
            background: linear-gradient(135deg, #afd0dd 0%, #94bbc8 100%);
        }

        .icon-check {
            background: linear-gradient(135deg, #c7e6f1 0%, #bacdd3 100%);
        }

        .notification-text {
            color: #2c3e50;
            font-size: 16px;
            line-height: 1.5;
            font-weight: 500;
        }

        .log-tab-content {
            display: none;
        }

        .log-tab-content.active {
            display: block;
        }

        .search-container {
            margin-bottom: 32px;
            position: relative;
        }

        .search-box {
            width: 100%;
            max-width: 500px;
            padding: 18px 24px 18px 56px;
            border: 2px solid rgba(199, 230, 241, 0.5);
            border-radius: 20px;
            font-size: 15px;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            color: #2c3e50;
        }

        .search-box:focus {
            outline: none;
            border-color: #afd0dd;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 8px 32px rgba(175, 208, 221, 0.2);
            transform: translateY(-1px);
        }

        .search-box::placeholder {
            color: #94bbc8;
        }

        .search-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            z-index: 2;
            background: linear-gradient(135deg, #c7e6f1, #afd0dd);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .log-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .log-table th {
            background: linear-gradient(135deg, #bacdd3 0%, #afd0dd 100%);
            padding: 20px 24px;
            text-align: left;
            font-weight: 700;
            color: #2c3e50;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: relative;
        }

        .log-table th:not(:last-child)::after {
            content: '';
            position: absolute;
            right: 0;
            top: 20%;
            bottom: 20%;
            width: 1px;
            background: rgba(255, 255, 255, 0.3);
        }

        .log-table td {
            padding: 20px 24px;
            color: #2c3e50;
            font-size: 14px;
            font-weight: 500;
            border-bottom: 1px solid rgba(175, 208, 221, 0.2);
            transition: all 0.3s ease;
        }

        .log-table tr:last-child td {
            border-bottom: none;
        }

        .log-table tr:hover td {
            background: linear-gradient(135deg, rgba(224, 243, 248, 0.5), rgba(199, 230, 241, 0.3));
            transform: scale(1.01);
        }

        .log-table tr:hover {
            box-shadow: 0 4px 16px rgba(175, 208, 221, 0.3);
            z-index: 10;
            position: relative;
        }

        .no-data {
            text-align: center;
            color: #94bbc8;
            padding: 60px 20px;
            font-style: italic;
            font-size: 16px;
        }

        /* Hover effects for notification items */
        .notification-item:hover {
            background: linear-gradient(135deg, rgba(224, 243, 248, 0.5), rgba(199, 230, 241, 0.3));
            padding: 16px 20px;
            margin: 0 -20px;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(175, 208, 221, 0.3);
            transform: translateY(-1px);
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

        .content-area {
            animation: fadeInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .notification-item {
            animation: fadeInUp 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            animation-fill-mode: both;
        }

        .notification-item:nth-child(1) { animation-delay: 0.1s; }
        .notification-item:nth-child(2) { animation-delay: 0.2s; }
        .notification-item:nth-child(3) { animation-delay: 0.3s; }
        .notification-item:nth-child(4) { animation-delay: 0.4s; }
        .notification-item:nth-child(5) { animation-delay: 0.5s; }
        .notification-item:nth-child(6) { animation-delay: 0.6s; }
        .notification-item:nth-child(7) { animation-delay: 0.7s; }
        .notification-item:nth-child(8) { animation-delay: 0.8s; }

        @media (max-width: 768px) {
            .main-content {
                padding: 120px 20px 40px;
            }

            .header {
                padding: 15px 20px;
            }

            .page-title {
                font-size: 24px;
            }

            .tab-button {
                padding: 14px 24px;
                font-size: 14px;
            }

            .content-area {
                padding: 24px;
                border-radius: 20px;
            }

            .notification-item {
                gap: 12px;
            }

            .time-stamp {
                min-width: 48px;
                font-size: 13px;
            }

            .notification-text {
                font-size: 15px;
            }

            .log-table th,
            .log-table td {
                padding: 16px 12px;
                font-size: 13px;
            }

            .search-box {
                padding: 16px 20px 16px 48px;
                font-size: 14px;
            }

            .search-icon {
                left: 16px;
                font-size: 16px;
            }
        }

        @media (max-width: 480px) {
            .header-right {
                gap: 12px;
            }

            .admin-text {
                display: none;
            }

            .tab-container {
                gap: 4px;
                padding: 6px;
            }

            .tab-button {
                padding: 12px 16px;
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <span class="back-btn" onclick="window.history.back()">←</span>
            <h1 class="page-title">Manajemen Peserta Magang</h1>
        </div>
    </div>

    <div class="main-content">
        <div class="tab-container">
            <button class="tab-button" onclick="showTab('notifikasi')">Notifikasi</button>
            <button class="tab-button active" onclick="showTab('log')">Log Aktivitas</button>
        </div>

        <div class="content-area">
            <div id="notifikasi-content" class="tab-content" style="display: none;">
                <div class="day-section">
                    <div class="day-header">Hari ini</div>
                    <div class="notification-list">
                        <div class="notification-item">
                            <div class="time-stamp">08.26</div>
                            <div class="notification-icon icon-document">📄</div>
                            <div class="notification-text">Mahendra mengajukan izin sakit</div>
                        </div>
                        <div class="notification-item">
                            <div class="time-stamp">08.32</div>
                            <div class="notification-icon icon-check">✓</div>
                            <div class="notification-text">Admin berhasil login</div>
                        </div>
                        <div class="notification-item">
                            <div class="time-stamp">09.01</div>
                            <div class="notification-icon icon-check">✓</div>
                            <div class="notification-text">Dinda sudah mengisi absen</div>
                        </div>
                        <div class="notification-item">
                            <div class="time-stamp">09.05</div>
                            <div class="notification-icon icon-check">✓</div>
                            <div class="notification-text">Syifa sudah mengisi absen</div>
                        </div>
                        <div class="notification-item">
                            <div class="time-stamp">09.05</div>
                            <div class="notification-icon icon-check">✓</div>
                            <div class="notification-text">Felix sudah mengisi absen</div>
                        </div>
                        <div class="notification-item">
                            <div class="time-stamp">09.20</div>
                            <div class="notification-icon icon-document">📄</div>
                            <div class="notification-text">Tania mengajukan izin sakit</div>
                        </div>
                        <div class="notification-item">
                            <div class="time-stamp">14.30</div>
                            <div class="notification-icon icon-document">📄</div>
                            <div class="notification-text">Dinda mengirim laporan kegiatan harian</div>
                        </div>
                        <div class="notification-item">
                            <div class="time-stamp">14.58</div>
                            <div class="notification-icon icon-document">📄</div>
                            <div class="notification-text">Rika mengirim laporan kegiatan harian</div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="log-content" class="log-tab-content active" style="display: block;">
                <div class="search-container" style="position: relative;">
                    <span class="search-icon">🔍</span>
                    <input type="text" class="search-box" placeholder="Keyword: [Aksi] [Tanggal & Waktu]" id="searchInput">
                </div>

                <table class="log-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal & Waktu</th>
                            <th>Nama</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="logTableBody">
                        <tr>
                            <td>1</td>
                            <td>22/07/2025 08.28</td>
                            <td>Anin (Admin)</td>
                            <td>Login ke sistem</td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>22/07/2025 09.00</td>
                            <td>Karina</td>
                            <td>Ajukan Izin</td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>22/07/2025 09.05</td>
                            <td>Ricky</td>
                            <td>Absen</td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>22/07/2025 09.10</td>
                            <td>Dinda</td>
                            <td>Absen</td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td>22/07/2025 13.52</td>
                            <td>Alfi</td>
                            <td>Kirim laporan kegiatan</td>
                        </tr>
                        <tr>
                            <td>6</td>
                            <td>22/07/2025 15.35</td>
                            <td>Adit</td>
                            <td>Logout</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function navigateTo(page) {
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
                profile_admin: '/admin.profile_admin',        
                notifikasi_admin: '/admin.notifikasi_admin', 
                settings: '/settings',      
            };
            const target = routes[page] || '/';
            window.location.href = target;
        }
        
        document.querySelector('.back-btn').addEventListener('click', function() {
            this.style.transform = 'scale(0.9)';
            setTimeout(() => {
                this.style.transform = '';
                window.history.back();
            }, 100);
        });

        function showTab(tabName) {
            const tabButtons = document.querySelectorAll('.tab-button');
            tabButtons.forEach(button => button.classList.remove('active'));

            if (event && event.target) {
                event.target.classList.add('active');
            }

            const notifikasiContent = document.getElementById('notifikasi-content');
            const logContent = document.getElementById('log-content');

            if (tabName === 'notifikasi') {
                notifikasiContent.style.display = 'block';
                logContent.style.display = 'none';
            } else {
                notifikasiContent.style.display = 'none';
                logContent.style.display = 'block';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const initialActiveTab = document.querySelector('.tab-button.active');
            if (initialActiveTab) {
                const initialTabName = initialActiveTab.textContent.trim().toLowerCase().replace(' ', '');
                const notifikasiContent = document.getElementById('notifikasi-content');
                const logContent = document.getElementById('log-content');

                if (initialTabName.includes('notifikasi')) {
                    notifikasiContent.style.display = 'block';
                    logContent.style.display = 'none';
                } else if (initialTabName.includes('log')) {
                    notifikasiContent.style.display = 'none';
                    logContent.style.display = 'block';
                }
            }

            // Search functionality
            const searchInput = document.getElementById('searchInput');
            const tableBody = document.getElementById('logTableBody');

            if (searchInput && tableBody) {
                searchInput.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase();
                    const rows = tableBody.getElementsByTagName('tr');

                    Array.from(rows).forEach(row => {
                        const cells = row.getElementsByTagName('td');
                        let matchFound = false;

                        Array.from(cells).forEach(cell => {
                            if (cell.textContent.toLowerCase().includes(searchTerm)) {
                                matchFound = true;
                            }
                        });
                        
                        if (matchFound) {
                            row.style.display = '';
                            row.style.animation = 'fadeInUp 0.3s ease';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }

            // Add loading effect to buttons
            const buttons = document.querySelectorAll('button, .profile-icon');
            buttons.forEach(button => {
                button.addEventListener('click', function() {
                    if (!this.classList.contains('tab-button')) {
                        this.style.transform = 'scale(0.95)';
                        setTimeout(() => {
                            this.style.transform = '';
                        }, 200);
                    }
                });
            });

            // Enhanced hover effects for table rows
            const tableRows = document.querySelectorAll('.log-table tbody tr');
            tableRows.forEach((row, index) => {
                row.style.animationDelay = `${index * 0.1}s`;
                row.style.animation = 'fadeInUp 0.5s ease forwards';
                
                row.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(4px)';
                });
                
                row.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0)';
                });
            });

            // Add ripple effect to interactive elements
            function createRipple(event) {
                const button = event.currentTarget;
                const circle = document.createElement('span');
                const diameter = Math.max(button.clientWidth, button.clientHeight);
                const radius = diameter / 2;

                circle.style.width = circle.style.height = `${diameter}px`;
                circle.style.left = `${event.clientX - button.offsetLeft - radius}px`;
                circle.style.top = `${event.clientY - button.offsetTop - radius}px`;
                circle.classList.add('ripple');

                const rippleStyle = document.createElement('style');
                rippleStyle.textContent = `
                    .ripple {
                        position: absolute;
                        border-radius: 50%;
                        background-color: rgba(255, 255, 255, 0.3);
                        transform: scale(0);
                        animation: ripple-animation 0.6s linear;
                        pointer-events: none;
                    }
                    @keyframes ripple-animation {
                        to {
                            transform: scale(4);
                            opacity: 0;
                        }
                    }
                `;
                
                if (!document.head.querySelector('style[data-ripple]')) {
                    rippleStyle.setAttribute('data-ripple', 'true');
                    document.head.appendChild(rippleStyle);
                }

                const existingRipple = button.getElementsByClassName('ripple')[0];
                if (existingRipple) {
                    existingRipple.remove();
                }

                button.appendChild(circle);
                
                setTimeout(() => {
                    circle.remove();
                }, 600);
            }

            // Apply ripple effect to buttons
            const rippleButtons = document.querySelectorAll('.tab-button, .back-btn, .profile-icon');
            rippleButtons.forEach(button => {
                button.style.position = 'relative';
                button.style.overflow = 'hidden';
                button.addEventListener('click', createRipple);
            });

            // Smooth scrolling for long content
            const contentArea = document.querySelector('.content-area');
            let isScrolling = false;
            
            contentArea.addEventListener('scroll', () => {
                if (!isScrolling) {
                    window.requestAnimationFrame(() => {
                        // Add scroll shadow effect
                        const scrollTop = contentArea.scrollTop;
                        if (scrollTop > 10) {
                            contentArea.style.boxShadow = '0 16px 64px rgba(0, 0, 0, 0.15), inset 0 1px 0 rgba(255, 255, 255, 0.3)';
                        } else {
                            contentArea.style.boxShadow = '0 16px 64px rgba(0, 0, 0, 0.1)';
                        }
                        isScrolling = false;
                    });
                }
                isScrolling = true;
            });

            // Add dynamic background particles
            function createParticle() {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.cssText = `
                    position: fixed;
                    width: 4px;
                    height: 4px;
                    background: linear-gradient(45deg, #e0f3f8, #c7e6f1);
                    border-radius: 50%;
                    pointer-events: none;
                    z-index: 1;
                    opacity: 0.6;
                    animation: float 15s infinite linear;
                `;
                
                particle.style.left = Math.random() * 100 + 'vw';
                particle.style.animationDelay = Math.random() * 15 + 's';
                
                const floatKeyframes = `
                    @keyframes float {
                        0% {
                            transform: translateY(100vh) translateX(0px);
                            opacity: 0;
                        }
                        10% {
                            opacity: 0.6;
                        }
                        90% {
                            opacity: 0.6;
                        }
                        100% {
                            transform: translateY(-100px) translateX(${Math.random() * 200 - 100}px);
                            opacity: 0;
                        }
                    }
                `;
                
                if (!document.head.querySelector('style[data-particles]')) {
                    const particleStyle = document.createElement('style');
                    particleStyle.textContent = floatKeyframes;
                    particleStyle.setAttribute('data-particles', 'true');
                    document.head.appendChild(particleStyle);
                }
                
                document.body.appendChild(particle);
                
                setTimeout(() => {
                    particle.remove();
                }, 15000);
            }

            // Create particles periodically
            setInterval(createParticle, 3000);

            // Add focus states for accessibility
            const focusableElements = document.querySelectorAll('button, input, [tabindex]');
            focusableElements.forEach(element => {
                element.addEventListener('focus', function() {
                    this.style.outline = '2px solid #afd0dd';
                    this.style.outlineOffset = '2px';
                });
                
                element.addEventListener('blur', function() {
                    this.style.outline = 'none';
                });
            });

            // Performance optimization: Throttle scroll events
            let ticking = false;
            function updateOnScroll() {
                // Update any scroll-dependent animations here
                ticking = false;
            }

            window.addEventListener('scroll', () => {
                if (!ticking) {
                    requestAnimationFrame(updateOnScroll);
                    ticking = true;
                }
            });

            // Add intersection observer for animations
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.style.animationPlayState = 'running';
                        }
                    });
                }, {
                    threshold: 0.1
                });

                document.querySelectorAll('.notification-item, .log-table tr').forEach(item => {
                    observer.observe(item);
                });
            }
        });
    </script>
</body>
</html>