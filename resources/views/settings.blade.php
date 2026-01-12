<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Sistem</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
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
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, #e0f3f8 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, #c7e6f1 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, #afd0dd 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }

        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 999;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(199, 230, 241, 0.3);
            height: 80px;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 8px 32px rgba(224, 243, 248, 0.3);
        }

        .header-left {
            display: flex;
            align-items: center;
        }

        .back-btn {
            background: linear-gradient(135deg, #c7e6f1, #afd0dd);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            font-size: 18px;
            margin-right: 15px;
            cursor: pointer;
            color: #bacdd3;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(175, 208, 221, 0.3);
        }

        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(175, 208, 221, 0.4);
            background: linear-gradient(135deg, #afd0dd, #94bbc8);
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #bacdd3, #94bbc8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .admin-text {
            color: #bacdd3;
            font-size: 16px;
            font-weight: 500;
        }

        .profile-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: linear-gradient(135deg, #c7e6f1, #afd0dd);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(175, 208, 221, 0.3);
        }

        .profile-icon:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(175, 208, 221, 0.4);
        }

        .notification-icon {
            width: 28px;
            height: 28px;
            color: #bacdd3;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .notification-icon:hover {
            color: #94bbc8;
            transform: scale(1.1);
        }

        .main-content {
            display: flex;
            gap: 20px;
            padding: 100px 30px 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .tab-navigation {
            display: flex;
            padding: 20px 30px 0;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .tab {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            color: #bacdd3;
            border: 2px solid rgba(175, 208, 221, 0.3);
            padding: 15px 25px;
            border-radius: 20px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .tab::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #c7e6f1, #afd0dd);
            transition: left 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: -1;
        }

        .tab.active::before {
            left: 0;
        }

        .tab.active {
            color: white;
            border-color: #afd0dd;
            box-shadow: 0 8px 25px rgba(175, 208, 221, 0.4);
            transform: translateY(-2px);
        }

        .tab:hover:not(.active) {
            background: rgba(199, 230, 241, 0.2);
            border-color: #c7e6f1;
            transform: translateY(-1px);
        }

        .content {
            padding: 40px 30px;
            display: flex;
            justify-content: center;
        }

        .form-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 50px;
            box-shadow: 0 20px 40px rgba(175, 208, 221, 0.2);
            border: 1px solid rgba(199, 230, 241, 0.3);
            max-width: 600px;
            width: 100%;
            position: relative;
            overflow: hidden;
        }

        .form-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #e0f3f8, #c7e6f1, #afd0dd, #bacdd3, #94bbc8);
        }

        .form-title {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #bacdd3, #94bbc8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 35px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 30px;
        }

        .form-label {
            display: block;
            font-size: 16px;
            font-weight: 600;
            color: #bacdd3;
            margin-bottom: 10px;
        }

        .form-input {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid rgba(175, 208, 221, 0.3);
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: rgba(224, 243, 248, 0.1);
            color: #bacdd3;
        }

        .form-input:focus {
            outline: none;
            border-color: #afd0dd;
            box-shadow: 0 0 0 4px rgba(175, 208, 221, 0.2);
            background: rgba(255, 255, 255, 0.8);
        }

        .submit-btn {
            width: 100%;
            background: linear-gradient(135deg, #afd0dd, #94bbc8);
            color: white;
            border: none;
            padding: 18px 32px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 15px;
            box-shadow: 0 8px 25px rgba(175, 208, 221, 0.3);
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(175, 208, 221, 0.4);
            background: linear-gradient(135deg, #94bbc8, #bacdd3);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .user-role-container {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .user-role-header {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            padding: 15px 0;
            border-bottom: 2px solid rgba(175, 208, 221, 0.3);
            margin-bottom: 15px;
        }

        .user-role-header span {
            font-weight: 700;
            color: #bacdd3;
            font-size: 18px;
        }

        .user-item {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            align-items: center;
            padding: 20px;
            border-radius: 16px;
            background: rgba(224, 243, 248, 0.1);
            border: 1px solid rgba(199, 230, 241, 0.3);
            transition: all 0.3s ease;
        }

        .user-item:hover {
            background: rgba(224, 243, 248, 0.2);
            border-color: #c7e6f1;
            transform: translateY(-1px);
        }

        .user-email {
            font-size: 16px;
            color: #bacdd3;
            font-weight: 500;
        }

        .role-select-container {
            position: relative;
        }

        .role-select {
            width: 100%;
            padding: 12px 45px 12px 16px;
            border: 2px solid rgba(175, 208, 221, 0.3);
            border-radius: 10px;
            font-size: 16px;
            background: rgba(255, 255, 255, 0.8);
            cursor: pointer;
            color: #bacdd3;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .role-select:focus {
            outline: none;
            border-color: #afd0dd;
            box-shadow: 0 0 0 4px rgba(175, 208, 221, 0.2);
        }

        .role-select-container::after {
            content: '▼';
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            pointer-events: none;
            color: #bacdd3;
            font-size: 12px;
        }

        .dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(175, 208, 221, 0.3);
            border-top: none;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 8px 25px rgba(175, 208, 221, 0.3);
            z-index: 1000;
            display: none;
        }

        .dropdown.active {
            display: block;
        }

        .dropdown-option {
            padding: 15px 20px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 12px;
            color: #bacdd3;
        }

        .dropdown-option:hover {
            background: rgba(224, 243, 248, 0.3);
        }

        .dropdown-option.selected {
            background: linear-gradient(135deg, #afd0dd, #94bbc8);
            color: white;
        }

        .checkbox {
            width: 20px;
            height: 20px;
            border: 2px solid rgba(175, 208, 221, 0.3);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .checkbox.checked {
            background: linear-gradient(135deg, #afd0dd, #94bbc8);
            border-color: #afd0dd;
            color: white;
        }

        .checkbox.checked::after {
            content: '✓';
            font-size: 12px;
            font-weight: bold;
        }

        /* Notification Settings Styles */
        .notification-container {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .notification-section-title {
            font-size: 20px;
            font-weight: 700;
            color: #bacdd3;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid rgba(175, 208, 221, 0.3);
            position: relative;
        }

        .notification-section-title::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 60px;
            height: 2px;
            background: linear-gradient(135deg, #afd0dd, #94bbc8);
        }

        .notification-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 25px;
            border-radius: 16px;
            background: rgba(224, 243, 248, 0.1);
            border: 1px solid rgba(199, 230, 241, 0.3);
            transition: all 0.3s ease;
        }

        .notification-item:hover {
            background: rgba(224, 243, 248, 0.2);
            border-color: #c7e6f1;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(175, 208, 221, 0.2);
        }

        .notification-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .notification-icon-large {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            background: linear-gradient(135deg, #c7e6f1, #afd0dd);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            box-shadow: 0 4px 12px rgba(175, 208, 221, 0.3);
        }

        .notification-text {
            font-size: 16px;
            font-weight: 500;
            color: #bacdd3;
        }

        .toggle-switch {
            position: relative;
            width: 70px;
            height: 36px;
            background: rgba(186, 205, 211, 0.3);
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid rgba(175, 208, 221, 0.3);
        }

        .toggle-switch.active {
            background: linear-gradient(135deg, #afd0dd, #94bbc8);
            border-color: #afd0dd;
        }

        .toggle-slider {
            position: absolute;
            top: 2px;
            left: 2px;
            width: 28px;
            height: 28px;
            background: white;
            border-radius: 50%;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 8px rgba(175, 208, 221, 0.3);
        }

        .toggle-switch.active .toggle-slider {
            transform: translateX(34px);
            box-shadow: 0 2px 8px rgba(148, 187, 200, 0.4);
        }

        @media (max-width: 768px) {
            .header {
                padding: 15px 20px;
            }

            .page-title {
                font-size: 22px;
            }

            .tab-navigation {
                padding: 15px 20px 0;
                gap: 10px;
            }

            .tab {
                padding: 12px 20px;
                font-size: 14px;
            }

            .content {
                padding: 25px 20px;
            }

            .form-card {
                padding: 30px 25px;
                border-radius: 20px;
            }

            .form-title {
                font-size: 24px;
            }

            .notification-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
                padding: 20px;
            }

            .notification-info {
                width: 100%;
            }

            .toggle-switch {
                align-self: flex-end;
            }

            .user-item {
                grid-template-columns: 1fr;
                gap: 15px;
                text-align: center;
            }

            .user-role-header {
                grid-template-columns: 1fr;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-left">
                <button class="back-btn">←</button>
                <h1 class="page-title">Pengaturan</h1>
            </div>
            <div class="header-right">
                <span class="admin-text">Admin</span>
                <div class="profile-icon">👤</div>
                <svg class="notification-icon" viewBox="0 0 24 24" fill="currentColor" onclick="navigateTo('notifikasi_admin')">
                    <path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.9 2 2 2zm6-6v-5c0-3.07-1.64-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.63 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2z"/>
                </svg>
            </div>
        </div>

        <!-- Tab Navigation -->
        <div class="tab-navigation">
            <button class="tab active">Atur Jam Masuk & Pulang</button>
            <button class="tab">Atur Batas Waktu Absen</button>
            <button class="tab">Atur User Role</button>
            <button class="tab">Pengaturan Notifikasi</button>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="form-card">
                <h2 class="form-title">Atur Jam Masuk & Pulang</h2>
                
                <form id="timeSettingsForm">
                    <div class="form-group">
                        <label class="form-label" for="jamMasuk">Jam Masuk</label>
                        <input type="time" class="form-input" id="jamMasuk" name="jamMasuk" value="08:00">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="jamPulang">Jam Pulang</label>
                        <input type="time" class="form-input" id="jamPulang" name="jamPulang" value="17:00">
                    </div>

                    <button type="submit" class="submit-btn">Simpan waktu operasional</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Tab switching functionality
        const tabs = document.querySelectorAll('.tab');
        const formCard = document.querySelector('.form-card');

        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                updateFormContent(index);
            });
        });

        function updateFormContent(tabIndex) {
            const titles = [
                'Atur Jam Masuk & Pulang',
                'Atur Batas Waktu Absen',
                'Atur User Role',
                'Pengaturan Notifikasi'
            ];
            
            const formTitle = document.querySelector('.form-title');
            formTitle.textContent = titles[tabIndex];

            const form = document.getElementById('timeSettingsForm');

            if (tabIndex === 0) {
                form.innerHTML = `
                    <div class="form-group">
                        <label class="form-label" for="jamMasuk">Jam Masuk</label>
                        <input type="time" class="form-input" id="jamMasuk" name="jamMasuk" value="08:00">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="jamPulang">Jam Pulang</label>
                        <input type="time" class="form-input" id="jamPulang" name="jamPulang" value="17:00">
                    </div>

                    <button type="submit" class="submit-btn">Simpan waktu operasional</button>
                `;
            } else if (tabIndex === 1) {
                form.innerHTML = `
                    <div class="form-group">
                        <label class="form-label" for="batasAbsenMasuk">Batas Absen Masuk</label>
                        <input type="time" class="form-input" id="batasAbsenMasuk" name="batasAbsenMasuk" value="08:30" placeholder="Contoh: 08:30">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="batasAbsenPulang">Batas Absen Pulang</label>
                        <input type="time" class="form-input" id="batasAbsenPulang" name="batasAbsenPulang" value="16:30" placeholder="Contoh: 16:30">
                    </div>

                    <button type="submit" class="submit-btn">Simpan batas absen</button>
                `;
            } else if (tabIndex === 2) {
                form.innerHTML = `
                    <div class="user-role-container">
                        <div class="user-role-header">
                            <span>Email</span>
                            <span>Role</span>
                        </div>
                        
                        <div class="user-item">
                            <div class="user-email">anindyaazelsi@gmail.com</div>
                            <div class="role-select-container">
                                <div class="role-select" data-user="anindyaazelsi@gmail.com">Admin</div>
                                <div class="dropdown" id="dropdown-anindya">
                                    <div class="dropdown-option" data-role="Admin">
                                        <div class="checkbox checked"></div>
                                        Admin
                                    </div>
                                    <div class="dropdown-option" data-role="User">
                                        <div class="checkbox"></div>
                                        User
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="user-item">
                            <div class="user-email">mahendra@gmail.com</div>
                            <div class="role-select-container">
                                <div class="role-select" data-user="mahendra@gmail.com">User</div>
                                <div class="dropdown" id="dropdown-mahendra">
                                    <div class="dropdown-option" data-role="Admin">
                                        <div class="checkbox"></div>
                                        Admin
                                    </div>
                                    <div class="dropdown-option" data-role="User">
                                        <div class="checkbox checked"></div>
                                        User
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="submit-btn">Update Peran</button>
                `;
                
                initializeRoleDropdowns();
            } else if (tabIndex === 3) {
                form.innerHTML = `
                    <div class="notification-container">
                        <div class="notification-section-title">Notifikasi Admin</div>
                        
                        <div class="notification-item">
                            <div class="notification-info">
                                <div class="notification-icon-large">👤</div>
                                <div class="notification-text">Admin mendapatkan notifikasi izin peserta</div>
                            </div>
                            <div class="toggle-switch active" data-notification="admin-izin">
                                <div class="toggle-slider"></div>
                            </div>
                        </div>

                        <div class="notification-item">
                            <div class="notification-info">
                                <div class="notification-icon-large">📊</div>
                                <div class="notification-text">Admin mendapatkan laporan harian</div>
                            </div>
                            <div class="toggle-switch" data-notification="admin-laporan">
                                <div class="toggle-slider"></div>
                            </div>
                        </div>

                        <div class="notification-section-title">Notifikasi Pembimbing</div>
                        
                        <div class="notification-item">
                            <div class="notification-info">
                                <div class="notification-icon-large">⏰</div>
                                <div class="notification-text">Pembimbing mendapatkan notifikasi keterlambatan</div>
                            </div>
                            <div class="toggle-switch active" data-notification="pembimbing-terlambat">
                                <div class="toggle-slider"></div>
                            </div>
                        </div>

                        <div class="notification-item">
                            <div class="notification-info">
                                <div class="notification-icon-large">📝</div>
                                <div class="notification-text">Pembimbing mendapatkan ringkasan mingguan</div>
                            </div>
                            <div class="toggle-switch" data-notification="pembimbing-ringkasan">
                                <div class="toggle-slider"></div>
                            </div>
                        </div>

                        <div class="notification-section-title">Notifikasi Peserta</div>
                        
                        <div class="notification-item">
                            <div class="notification-info">
                                <div class="notification-icon-large">📋</div>
                                <div class="notification-text">Peserta mendapatkan notifikasi log aktivitas</div>
                            </div>
                            <div class="toggle-switch active" data-notification="peserta-log">
                                <div class="toggle-slider"></div>
                            </div>
                        </div>

                        <div class="notification-item">
                            <div class="notification-info">
                                <div class="notification-icon-large">🔔</div>
                                <div class="notification-text">Peserta mendapatkan pengingat absen</div>
                            </div>
                            <div class="toggle-switch active" data-notification="peserta-pengingat">
                                <div class="toggle-slider"></div>
                            </div>
                        </div>

                        <div class="notification-item">
                            <div class="notification-info">
                                <div class="notification-icon-large">✅</div>
                                <div class="notification-text">Peserta mendapatkan konfirmasi absen</div>
                            </div>
                            <div class="toggle-switch" data-notification="peserta-konfirmasi">
                                <div class="toggle-slider"></div>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="submit-btn">Simpan Pengaturan Notifikasi</button>
                `;

                initializeToggleSwitches();
            }
        }

        function initializeToggleSwitches() {
            const toggleSwitches = document.querySelectorAll('.toggle-switch');
            
            toggleSwitches.forEach(toggle => {
                toggle.addEventListener('click', () => {
                    toggle.classList.toggle('active');
                    
                    const notificationType = toggle.getAttribute('data-notification');
                    const isActive = toggle.classList.contains('active');
                    
                    console.log(`Notification ${notificationType} is now ${isActive ? 'enabled' : 'disabled'}`);
                });
            });
        }

        function initializeRoleDropdowns() {
            const roleSelects = document.querySelectorAll('.role-select');
            
            roleSelects.forEach(select => {
                select.addEventListener('click', (e) => {
                    e.stopPropagation();
                    
                    document.querySelectorAll('.dropdown').forEach(dropdown => {
                        dropdown.classList.remove('active');
                    });
                    
                    const dropdown = select.nextElementSibling;
                    dropdown.classList.add('active');
                });
            });

            document.querySelectorAll('.dropdown-option').forEach(option => {
                option.addEventListener('click', (e) => {
                    e.stopPropagation();
                    
                    const role = option.getAttribute('data-role');
                    const dropdown = option.closest('.dropdown');
                    const roleSelect = dropdown.previousElementSibling;
                    
                    roleSelect.textContent = role;
                    
                    dropdown.querySelectorAll('.checkbox').forEach(checkbox => {
                        checkbox.classList.remove('checked');
                    });
                    option.querySelector('.checkbox').classList.add('checked');
                    
                    dropdown.classList.remove('active');
                });
            });

            document.addEventListener('click', () => {
                document.querySelectorAll('.dropdown').forEach(dropdown => {
                    dropdown.classList.remove('active');
                });
            });
        }

        document.getElementById('timeSettingsForm').addEventListener('submit', (e) => {
            e.preventDefault();
            
            const jamMasuk = document.getElementById('jamMasuk')?.value;
            const jamPulang = document.getElementById('jamPulang')?.value;
            const batasAbsenMasuk = document.getElementById('batasAbsenMasuk')?.value;
            const batasAbsenPulang = document.getElementById('batasAbsenPulang')?.value;
            
            const isUserRoleTab = document.querySelector('.user-role-container');
            const isNotificationTab = document.querySelector('.notification-container');
            
            if (jamMasuk && jamPulang) {
                saveFormData('Berhasil disimpan!', jamMasuk, jamPulang);
                console.log('Jam Masuk:', jamMasuk, 'Jam Pulang:', jamPulang);
            } else if (batasAbsenMasuk && batasAbsenPulang) {
                saveFormData('Batas absen berhasil disimpan!', batasAbsenMasuk, batasAbsenPulang);
                console.log('Batas Absen Masuk:', batasAbsenMasuk, 'Batas Absen Pulang:', batasAbsenPulang);
            } else if (isUserRoleTab) {
                const roleSelects = document.querySelectorAll('.role-select');
                const userRoles = {};
                
                roleSelects.forEach(select => {
                    const user = select.dataset.user;
                    const role = select.textContent;
                    userRoles[user] = role;
                });
                
                saveFormData('Peran berhasil diperbarui!');
                console.log('Updated User Roles:', userRoles);
            } else if (isNotificationTab) {
                const toggleSwitches = document.querySelectorAll('.toggle-switch');
                const notificationSettings = {};
                
                toggleSwitches.forEach(toggle => {
                    const notificationType = toggle.getAttribute('data-notification');
                    const isActive = toggle.classList.contains('active');
                    notificationSettings[notificationType] = isActive;
                });
                
                saveFormData('Pengaturan notifikasi berhasil disimpan!');
                console.log('Notification Settings:', notificationSettings);
            }
        });

        function saveFormData(successMessage, value1, value2) {
            const button = document.querySelector('.submit-btn');
            if (!button) return;
            
            const originalText = button.textContent;
            
            button.textContent = 'Menyimpan...';
            button.disabled = true;
            button.style.background = 'linear-gradient(135deg, #c7e6f1, #afd0dd)';
            
            setTimeout(() => {
                button.textContent = successMessage;
                button.style.background = 'linear-gradient(135deg, #94bbc8, #bacdd3)';
                
                setTimeout(() => {
                    button.textContent = originalText;
                    button.disabled = false;
                    button.style.background = 'linear-gradient(135deg, #afd0dd, #94bbc8)';
                }, 2000);
            }, 1000);
        }

        document.querySelector('.back-btn').addEventListener('click', () => {
            window.history.back();
            console.log('Back button clicked');
        });
            
        function navigateTo(page) {
            const routes = {
                profile_admin: '/admin.profile_admin',        
                notifikasi_admin: '/admin.notifikasi_admin', 
                settings: '/settings',      
            };
            const target = routes[page] || '/';
            window.location.href = target;
        }
    </script>
</body>
</html>