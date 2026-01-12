<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi</title>
    <style>
        /* CSS Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #e0f3f8 0%, #c7e6f1 50%, #afd0dd 100%);
            min-height: 100vh;
            padding-top: 100px;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 20%, rgba(224, 243, 248, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(175, 208, 221, 0.2) 0%, transparent 50%),
                radial-gradient(circle at 60% 40%, rgba(199, 230, 241, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 999;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(175, 208, 221, 0.2);
            height: 80px;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(175, 208, 221, 0.15);
        }

        .header-left {
            display: flex;
            align-items: center;
        }

        .back-btn {
            background: linear-gradient(135deg, #c7e6f1, #afd0dd);
            border: none;
            font-size: 18px;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            margin-right: 15px;
            cursor: pointer;
            color: #2c3e50;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(175, 208, 221, 0.3);
        }

        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(175, 208, 221, 0.4);
            background: linear-gradient(135deg, #afd0dd, #94bbc8);
        }

        .back-btn:active {
            transform: scale(0.95);
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #2c3e50, #34495e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .admin-text {
            color: #34495e;
            font-size: 14px;
            font-weight: 600;
            padding: 8px 16px;
            background: linear-gradient(135deg, #e0f3f8, #c7e6f1);
            border-radius: 20px;
            border: 1px solid rgba(175, 208, 221, 0.3);
        }

        .profile-icon {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            overflow: hidden;
            background: linear-gradient(135deg, #c7e6f1, #afd0dd);
            border: 2px solid rgba(175, 208, 221, 0.4);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(175, 208, 221, 0.3);
        }

        .profile-icon:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(175, 208, 221, 0.4);
            border-color: #94bbc8;
        }

        .profile-icon:active {
            transform: scale(0.95);
        }

        .profile-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .profile-icon-fallback {
            background: linear-gradient(135deg, #afd0dd, #94bbc8);
            color: white;
            font-size: 16px;
            font-weight: 600;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .main-content {
            padding: 30px 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .notification-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            margin-bottom: 20px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(175, 208, 221, 0.2);
            display: flex;
            position: relative;
            width: 100%;
            max-width: 600px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            animation: slideUp 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards;
            opacity: 0;
            transform: translateY(30px);
            cursor: pointer;
            border: 1px solid rgba(199, 230, 241, 0.3);
        }

        .notification-border {
            width: 6px;
            flex-shrink: 0;
            position: relative;
        }

        .notification-border::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 3px;
            height: 60%;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 2px;
        }

        .notification-border.red {
            background: linear-gradient(135deg, #ff6b6b, #ff5252);
        }

        .notification-border.yellow {
            background: linear-gradient(135deg, #ffd93d, #ffcc02);
        }

        .notification-border.green {
            background: linear-gradient(135deg, #6bcf7f, #51b373);
        }

        .notification-border.blue {
            background: linear-gradient(135deg, #afd0dd, #94bbc8);
        }

        .notification-content {
            padding: 24px;
            flex: 1;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .notification-icon {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 28px;
            position: relative;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .notification-icon::after {
            content: '';
            position: absolute;
            inset: 4px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.1);
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .notification-card:hover .notification-icon::after {
            opacity: 1;
        }

        .notification-icon.clock {
            background: linear-gradient(135deg, #e0f3f8, #c7e6f1);
            color: #2c3e50;
        }

        .notification-icon.chart {
            background: linear-gradient(135deg, #c7e6f1, #afd0dd);
            color: #2c3e50;
        }

        .notification-icon.megaphone {
            background: linear-gradient(135deg, #afd0dd, #94bbc8);
            color: #2c3e50;
        }

        .notification-text {
            flex: 1;
        }

        .notification-title {
            font-size: 18px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 8px;
            line-height: 1.3;
            background: linear-gradient(135deg, #2c3e50, #34495e);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .notification-subtitle {
            font-size: 14px;
            color: #5a6c7d;
            line-height: 1.5;
            font-weight: 500;
        }

        /* Staggered animation delays */
        .notification-card:nth-child(1) { animation-delay: 0.1s; }
        .notification-card:nth-child(2) { animation-delay: 0.2s; }
        .notification-card:nth-child(3) { animation-delay: 0.3s; }
        .notification-card:nth-child(4) { animation-delay: 0.4s; }

        @keyframes slideUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .notification-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(175, 208, 221, 0.2);
        }

        .notification-card:hover .notification-icon {
            transform: scale(1.05);
        }

        /* Add some decorative elements */
        .main-content::before {
            content: '';
            position: absolute;
            top: -50px;
            right: 10%;
            width: 60px;
            height: 60px;
            background: radial-gradient(circle, rgba(175, 208, 221, 0.08) 0%, transparent 70%);
            border-radius: 50%;
        }

        .main-content::after {
            content: '';
            position: absolute;
            bottom: -30px;
            left: 15%;
            width: 40px;
            height: 40px;
            background: radial-gradient(circle, rgba(199, 230, 241, 0.06) 0%, transparent 70%);
            border-radius: 50%;
        }

        @media (min-width: 768px) {
            .main-content {
                padding: 40px;
            }
            
            .notification-card {
                max-width: 700px;
            }
        }

        @media (max-width: 768px) {
            .header {
                padding: 12px 20px;
                height: 70px;
            }

            body {
                padding-top: 70px;
            }

            .header-right {
                gap: 10px;
            }

            .admin-text {
                font-size: 12px;
                padding: 6px 12px;
            }

            .profile-icon {
                width: 36px;
                height: 36px;
            }

            .main-content {
                padding: 20px 15px;
            }

            .page-title {
                font-size: 24px;
            }

            .notification-content {
                padding: 20px;
                gap: 15px;
            }

            .notification-icon {
                width: 56px;
                height: 56px;
                font-size: 24px;
            }
        }

        /* Add a subtle effect for urgent notifications */
        .notification-card.urgent {
            border-left: 4px solid #ff6b6b;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-left">
                <button class="back-btn" onclick="window.history.back()">←</button>
                <h1 class="page-title">Notifikasi</h1>
            </div>
            <div class="header-right">
                <span class="admin-text">Peserta</span>
                <a href="/profile_peserta" class="profile-icon">
                    <div class="profile-icon-fallback">
                        <img src="{{ asset('images/profile_peserta.svg') }}" alt="Profil Pengguna">
                    </div>
                </a>
            </div>
        </div>

        <div class="main-content">
            <div class="notification-card urgent">
                <div class="notification-border red"></div>
                <div class="notification-content">
                    <div class="notification-icon clock">
                        ⏰
                    </div>
                    <div class="notification-text">
                        <div class="notification-title">Reminder Absen Masuk</div>
                        <div class="notification-subtitle">Jangan lupa untuk absen masuk sebelum di tutup pada pukul 10.00 WIB</div>
                    </div>
                </div>
            </div>

            <div class="notification-card">
                <div class="notification-border yellow"></div>
                <div class="notification-content">
                    <div class="notification-icon chart">
                        📊
                    </div>
                    <div class="notification-text">
                        <div class="notification-title">Permohonan Izin Disetujui</div>
                        <div class="notification-subtitle">Permohan Izin sakit dari tanggal 23 - 24 Juli 2025 disetujui</div>
                    </div>
                </div>
            </div>

            <div class="notification-card">
                <div class="notification-border green"></div>
                <div class="notification-content">
                    <div class="notification-icon clock">
                        ⏰
                    </div>
                    <div class="notification-text">
                        <div class="notification-title">Reminder Absen Keluar</div>
                        <div class="notification-subtitle">Jangan lupa untuk absen keluar sebelum di tutup pada pukul 16.00 WIB</div>
                    </div>
                </div>
            </div>

            <div class="notification-card">
                <div class="notification-border blue"></div>
                <div class="notification-content">
                    <div class="notification-icon megaphone">
                        📢
                    </div>
                    <div class="notification-text">
                        <div class="notification-title">Pengumuman Rapat Peserta Magang</div>
                        <div class="notification-subtitle">Jangan lupa untuk menghadiri rapat pada pukul 13.00 WIB</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function navigateTo(page, event = null) {
            const routes = {
                notifikasi_peserta: '/peserta.notifikasi_peserta',
                profile_peserta: '/peserta.profile_peserta'
            };
            window.location.href = routes[page] || '/';
        }
        
        // Enhanced click functionality with animation feedback
        document.querySelectorAll('.notification-card').forEach((card, index) => {
            card.addEventListener('click', function() {
                const title = this.querySelector('.notification-title').textContent;
                
                // Add click animation
                this.style.transform = 'scale(0.98)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
                
                // Simulate opening notification detail
                setTimeout(() => {
                    alert(`Membuka notifikasi: ${title}`);
                }, 200);
            });

            // Add entrance animation stagger
            setTimeout(() => {
                card.style.animationDelay = `${index * 0.1}s`;
            }, 50);
        });

        // Enhanced interaction effects
        document.addEventListener('DOMContentLoaded', function() {
            // Add smooth interactions for all interactive elements
            const interactiveElements = document.querySelectorAll('.back-btn, .profile-icon, .notification-card');
            
            interactiveElements.forEach(el => {
                el.addEventListener('mousedown', function(e) {
                    if (e.currentTarget.classList.contains('notification-card')) return;
                    this.style.transform = 'scale(0.95)';
                });
                
                el.addEventListener('mouseup', function(e) {
                    if (e.currentTarget.classList.contains('notification-card')) return;
                    this.style.transform = '';
                });
                
                el.addEventListener('mouseleave', function(e) {
                    if (e.currentTarget.classList.contains('notification-card')) return;
                    this.style.transform = '';
                });
            });

            // Add parallax effect to decorative elements
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                const parallax = scrolled * 0.5;
                
                document.querySelector('.main-content::before') && 
                (document.querySelector('.main-content').style.setProperty('--scroll', `${parallax}px`));
            });
        });

        // Add smooth scroll behavior
        document.documentElement.style.scrollBehavior = 'smooth';

        // Add loading animation
        window.addEventListener('load', () => {
            document.body.style.opacity = '0';
            document.body.style.transition = 'opacity 0.5s ease';
            setTimeout(() => {
                document.body.style.opacity = '1';
            }, 100);
        });
    </script>
</body>
</html>