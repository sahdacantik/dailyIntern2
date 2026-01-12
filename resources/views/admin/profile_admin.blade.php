<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Irene Zeveline</title>
    <style>
        /* CSS Reset and Base Styles */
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

        /* Main content area, now more flexible */
        .main-content {
            padding: 20px;
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }

        /* Profile card and menu card adjustments */
        .profile-card, .menu-card {
            width: 100%;
        }

        .profile-card {
            background: linear-gradient(135deg, #94bbc8 0%, #afd0dd 50%, #bacdd3 100%);
            border-radius: 24px;
            padding: 40px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 16px 40px rgba(148, 187, 200, 0.3);
            border: 1px solid rgba(255,255,255,0.3);
        }

        .profile-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
            z-index: 0;
        }

        .profile-content {
            position: relative;
            z-index: 1;
        }

        .profile-image {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            margin: 0 auto 25px;
            overflow: hidden;
            border: 4px solid rgba(255, 255, 255, 0.6);
            background: linear-gradient(135deg, #e0f3f8, #c7e6f1);
            position: relative;
            cursor: pointer;
            transition: all 0.4s ease;
            box-shadow: 0 12px 30px rgba(0,0,0,0.1);
        }

        .profile-image:hover {
            transform: scale(1.08);
            box-shadow: 0 16px 40px rgba(0,0,0,0.15);
        }

        .profile-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-image::after {
            content: '📷';
            position: absolute;
            bottom: 0;
            right: 0;
            background: linear-gradient(135deg, #94bbc8, #afd0dd);
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            border: 3px solid white;
            opacity: 0;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .profile-image:hover::after {
            opacity: 1;
            transform: scale(1.1);
        }

        .profile-name {
            color: #2c3e50;
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 8px;
            text-shadow: 0 2px 4px rgba(255,255,255,0.3);
        }

        .profile-department {
            color: #34495e;
            font-size: 16px;
            margin-bottom: 30px;
            opacity: 0.9;
            font-weight: 500;
        }

        .edit-profile-btn {
            background: linear-gradient(135deg, #94bbc8 0%, #afd0dd 100%);
            border: 2px solid rgba(255,255,255,0.4);
            color: white;
            padding: 14px 32px;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 auto;
            transition: all 0.4s ease;
            box-shadow: 0 8px 20px rgba(148, 187, 200, 0.3);
            text-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }

        .edit-profile-btn:hover {
            background: linear-gradient(135deg, #afd0dd 0%, #bacdd3 100%);
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(148, 187, 200, 0.4);
            border-color: rgba(255,255,255,0.6);
        }

        .menu-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.9) 0%, rgba(248,252,255,0.9) 100%);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255,255,255,0.3);
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 25px 30px;
            color: #333;
            text-decoration: none;
            border-bottom: 1px solid rgba(199, 230, 241, 0.3);
            transition: all 0.3s ease;
            position: relative;
        }

        .menu-item:last-child {
            border-bottom: none;
        }

        .menu-item:hover {
            background: linear-gradient(135deg, rgba(224, 243, 248, 0.5) 0%, rgba(199, 230, 241, 0.3) 100%);
            transform: translateX(5px);
        }

        .menu-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(135deg, #94bbc8, #afd0dd);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .menu-item:hover::before {
            opacity: 1;
        }

        .menu-icon {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: linear-gradient(135deg, #94bbc8 0%, #afd0dd 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            font-size: 24px;
            color: white;
            box-shadow: 0 8px 20px rgba(148, 187, 200, 0.3);
            transition: all 0.3s ease;
        }

        .menu-item:hover .menu-icon {
            transform: scale(1.1);
            box-shadow: 0 12px 30px rgba(148, 187, 200, 0.4);
        }

        .menu-content {
            flex: 1;
        }

        .menu-title {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 4px;
            color: #2c3e50;
        }

        .menu-subtitle {
            font-size: 14px;
            color: #7f8c8d;
            line-height: 1.4;
        }

        .menu-arrow {
            font-size: 20px;
            color: #94bbc8;
            transition: all 0.3s ease;
        }

        .menu-item:hover .menu-arrow {
            color: #afd0dd;
            transform: translateX(5px);
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
            padding: 20px;
        }

        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease;
        }

        .modal-content, .profile-modal-content {
            background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(248,252,255,0.95) 100%);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 40px;
            width: 100%;
            max-width: 480px;
            position: relative;
            animation: slideIn 0.4s ease;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255,255,255,0.3);
        }

        .modal-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .modal-title {
            font-size: 20px;
            font-weight: 600;
            color: #2c3e50;
            margin: 0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
            color: #2c3e50;
        }

        .form-input {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid rgba(199, 230, 241, 0.6);
            border-radius: 16px;
            font-size: 14px;
            background: linear-gradient(135deg, rgba(248,252,255,0.8) 0%, rgba(240,248,255,0.8) 100%);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            outline: none;
        }

        .form-input:focus {
            border-color: #94bbc8;
            background: rgba(255,255,255,0.9);
            box-shadow: 0 0 0 4px rgba(148, 187, 200, 0.15);
            transform: translateY(-1px);
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 12px 20px;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #94bbc8 0%, #afd0dd 100%);
            color: white;
            border: 2px solid rgba(255,255,255,0.2);
            box-shadow: 0 6px 20px rgba(148, 187, 200, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #afd0dd 0%, #bacdd3 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(148, 187, 200, 0.4);
            border-color: rgba(255,255,255,0.4);
        }

        .btn-secondary {
            background: linear-gradient(135deg, rgba(248,252,255,0.8) 0%, rgba(240,248,255,0.8) 100%);
            color: #6c757d;
            border: 2px solid rgba(199, 230, 241, 0.5);
            backdrop-filter: blur(10px);
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, rgba(224,243,248,0.8) 0%, rgba(199,230,241,0.8) 100%);
            transform: translateY(-1px);
            border-color: rgba(148, 187, 200, 0.6);
            color: #495057;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from { 
                opacity: 0;
                transform: translateY(-30px) scale(0.9);
            }
            to { 
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .profile-photo-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .current-photo {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            margin: 0 auto 20px;
            overflow: hidden;
            border: 4px solid rgba(148, 187, 200, 0.3);
            position: relative;
            box-shadow: 0 8px 25px rgba(148, 187, 200, 0.2);
        }

        .current-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .upload-section h3 {
            font-size: 18px;
            color: #2c3e50;
            margin-bottom: 25px;
            font-weight: 700;
        }

        .modal-title {
            font-size: 24px;
            font-weight: 700;
            color: #2c3e50;
            margin: 0;
            text-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .form-label {
            display: block;
            margin-bottom: 10px;
            font-size: 14px;
            font-weight: 600;
            color: #2c3e50;
        }

        .logout-title {
            font-size: 26px;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 12px;
        }

        .logout-message {
            color: #666;
            margin-bottom: 35px;
            line-height: 1.6;
            font-size: 16px;
        }

        .notification-icon:hover, .settings-icon:hover {
            color: #94bbc8;
        }

        .back-btn {
            background: none;
            border: none;
            font-size: 22px;
            margin-right: 15px;
            cursor: pointer;
            color: #333;
            transition: all 0.3s ease;
            padding: 5px;
            border-radius: 8px;
        }

        .back-btn:hover {
            color: #94bbc8;
            background: rgba(148, 187, 200, 0.1);
        }

        .profile-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
            cursor: pointer;
            background: linear-gradient(135deg, #94bbc8, #afd0dd);
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(148, 187, 200, 0.3);
        }

        .profile-icon:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(148, 187, 200, 0.4);
        }

        .file-input-wrapper {
            position: relative;
            margin-bottom: 20px;
        }

        .file-input {
            width: 100%;
            padding: 16px 20px;
            border: 2px dashed rgba(148, 187, 200, 0.6);
            border-radius: 16px;
            background: linear-gradient(135deg, rgba(248,252,255,0.8) 0%, rgba(240,248,255,0.8) 100%);
            backdrop-filter: blur(10px);
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .file-input:hover {
            border-color: #94bbc8;
            background: linear-gradient(135deg, rgba(224,243,248,0.8) 0%, rgba(199,230,241,0.8) 100%);
            transform: translateY(-2px);
        }

        .file-input input[type="file"] {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .file-input-text {
            display: flex;
            align-items: center;
            justify-content: space-between;
            pointer-events: none;
        }

        .file-status {
            color: #666;
            font-size: 14px;
        }

        .upload-btn {
            width: 100%;
            padding: 14px 24px;
            background: linear-gradient(135deg, #94bbc8 0%, #afd0dd 100%);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 20px;
            box-shadow: 0 6px 20px rgba(148, 187, 200, 0.3);
        }

        .upload-btn:hover {
            background: linear-gradient(135deg, #afd0dd 0%, #bacdd3 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(148, 187, 200, 0.4);
        }

        .upload-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* Success Message */
        .success-message {
            background: linear-gradient(135deg, rgba(212, 237, 218, 0.9) 0%, rgba(195, 230, 203, 0.9) 100%);
            color: #155724;
            padding: 16px 20px;
            border-radius: 12px;
            border: 1px solid rgba(195, 230, 203, 0.8);
            margin-bottom: 20px;
            display: none;
            animation: slideDown 0.3s ease;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 15px rgba(21, 87, 36, 0.1);
        }

        .success-message.show {
            display: block;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* New Media Query for larger screens */
            @media (min-width: 768px) {
                .main-content {
                    display: flex;
                    flex-direction: row;
                    align-items: flex-start;
                    justify-content: center;
                    gap: 35px;
                    padding: 50px 30px;
                }

                .profile-card {
                    width: 42%;
                    max-width: 380px;
                    padding: 50px 40px;
                }
                
                .menu-card {
                    width: 58%;
                    max-width: 650px;
                }

                body {
                    background: 
                        radial-gradient(circle at 20% 50%, rgba(224, 243, 248, 0.6) 0%, transparent 50%),
                        radial-gradient(circle at 80% 20%, rgba(175, 208, 221, 0.4) 0%, transparent 50%),
                        radial-gradient(circle at 40% 40%, rgba(199, 230, 241, 0.3) 0%, transparent 50%),
                        linear-gradient(135deg, #e0f3f8 0%, #c7e6f1 50%, #afd0dd 100%);
                }
            }

            /* Additional glassmorphism effects */
            .header, .profile-card, .menu-card, .modal-content, .profile-modal-content, .logout-modal-content {
                position: relative;
            }

            .header::before, .profile-card::after, .menu-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
                border-radius: inherit;
                pointer-events: none;
            }

            /* Subtle animations */
            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-10px); }
            }

            .profile-card {
                animation: float 6s ease-in-out infinite;
            }

            .menu-card {
                animation: float 6s ease-in-out infinite;
                animation-delay: -3s;
            }

            /* Enhanced shadows and depth */
            .profile-image, .menu-icon, .btn, .form-input:focus, .file-input:hover {
                position: relative;
            }

            /* Custom scrollbar for modal content */
            .modal-content::-webkit-scrollbar,
            .profile-modal-content::-webkit-scrollbar,
            .logout-modal-content::-webkit-scrollbar {
                width: 6px;
            }

            .modal-content::-webkit-scrollbar-track,
            .profile-modal-content::-webkit-scrollbar-track,
            .logout-modal-content::-webkit-scrollbar-track {
                background: rgba(148, 187, 200, 0.1);
                border-radius: 3px;
            }

            .modal-content::-webkit-scrollbar-thumb,
            .profile-modal-content::-webkit-scrollbar-thumb,
            .logout-modal-content::-webkit-scrollbar-thumb {
                background: rgba(148, 187, 200, 0.4);
                border-radius: 3px;
            }

            .modal-content::-webkit-scrollbar-thumb:hover,
            .profile-modal-content::-webkit-scrollbar-thumb:hover,
            .logout-modal-content::-webkit-scrollbar-thumb:hover {
                background: rgba(148, 187, 200, 0.6);
            }

        /* Floating Alert */
        .floating-alert {
            position: fixed;
            top: 100px;
            right: 20px;
            z-index: 2000;
            background: linear-gradient(135deg, rgba(212, 237, 218, 0.95) 0%, rgba(195, 230, 203, 0.95) 100%);
            backdrop-filter: blur(20px);
            color: #155724;
            padding: 18px 24px;
            border-radius: 12px;
            border: 1px solid rgba(195, 230, 203, 0.8);
            box-shadow: 0 8px 30px rgba(21, 87, 36, 0.15);
            animation: slideInRight 0.4s ease;
            font-weight: 500;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100%);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Logout Confirmation Modal */
        .logout-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
        }

        .logout-modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease;
        }

        .logout-modal-content {
            background: linear-gradient(135deg, rgba(255,255,255,0.95) 0%, rgba(248,252,255,0.95) 100%);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 50px;
            width: 90%;
            max-width: 420px;
            text-align: center;
            animation: slideIn 0.4s ease;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255,255,255,0.3);
        }

        .logout-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }

        .logout-title {
            font-size: 24px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .logout-message {
            color: #666;
            margin-bottom: 30px;
            line-height: 1.5;
        }

        .logout-actions {
            display: flex;
            gap: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
        <div class="header-left">
            <span class="back-btn" onclick="window.history.back()">←</span>
            <h1 class="page-title">Profile Admin</h1>
        </div>
    </div>
        </div>

        <div class="main-content">
            <div class="profile-card">
                <div class="profile-content">
                    <div class="profile-image" onclick="editProfile()" id="mainProfileImage">
                        <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23666'%3E%3Cpath d='M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z'/%3E%3C/svg%3E" alt="Profile">
                    </div>
                    <h1 class="profile-name" id="displayName">{{ Auth::user()->name }}</h1>
                    <p class="profile-department">Admin</p>
                    <button class="edit-profile-btn" onclick="editProfile()">
                        ✏️ Edit Profile
                    </button>
                </div>
            </div>

            <div class="menu-card">
                <a href="#" class="menu-item" onclick="editPersonalData()">
                    <div class="menu-icon">👤</div>
                    <div class="menu-content">
                        <div class="menu-title">Edit Data Personal</div>
                        <div class="menu-subtitle">Ubah nama, email, dan informasi pribadi lainnya</div>
                    </div>
                    <div class="menu-arrow">›</div>
                </a>
                
                <a href="#" class="menu-item" onclick="showLogoutConfirmation()">
                    <div class="menu-icon">🚪</div>
                    <div class="menu-content">
                        <div class="menu-title">Logout</div>
                        <div class="menu-subtitle">Keluar dari akun</div>
                    </div>
                    <div class="menu-arrow">›</div>
                </a>
            </div>
        </div>
    </div>

    <!-- Edit Personal Data Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Edit Data Personal</h2>
            </div>
            
            <div id="personalSuccessMessage" class="success-message">
                ✅ Data personal berhasil diperbarui!
            </div>
            
            <form id="editForm" 
                action="{{ route('admin.update') }}" 
                method="POST" 
                enctype="multipart/form-data">
                
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label" for="nama">Nama</label>
                    <input type="text" id="nama" name="nama" class="form-input" 
                        value="{{ Auth::user()->name }}">
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-input" 
                        value="{{ Auth::user()->email }}">
                </div>

                <div class="form-group">
                    <label class="form-label" for="photo">Foto</label>
                    <input type="file" name="photo" id="photo" class="form-input">
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
                
            </form>
        </div>
    </div>

    <!-- Profile Photo Modal -->
    <div id="profileModal" class="modal">
        <div class="profile-modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Ubah Foto Profile</h2>
            </div>
            
            <div id="photoSuccessMessage" class="success-message">
                ✅ Foto profile berhasil diperbarui!
            </div>
            
            <div class="profile-photo-section">
                <div id="currentPhotoDisplay" class="current-photo">
                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23666'%3E%3Cpath d='M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z'/%3E%3C/svg%3E" id="profilePreview" alt="Preview">
                </div>
                
                <div class="upload-section">
                    <h3>Upload Foto Profile Baru</h3>
                    
                    <div class="file-input-wrapper">
                        <div class="file-input">
                            <input type="file" id="photoUpload" accept="image/*" onchange="handleFileSelect(event)">
                            <div class="file-input-text">
                                <span>📁 Pilih File Foto</span>
                                <span class="file-status" id="fileStatus">Tidak ada file dipilih</span>
                            </div>
                        </div>
                    </div>
                    
                    <button type="button" class="upload-btn" id="uploadButton" onclick="previewPhoto()" disabled>
                        👁️ Preview Foto
                    </button>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" onclick="closeProfileModal()">Batal</button>
                        <form id="photoForm" action="{{ route('admin.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <input type="hidden" name="nama" value="{{ Auth::user()->name }}">
                            <input type="hidden" name="email" value="{{ Auth::user()->email }}">

                            <input type="file" id="photoUpload" name="photo" accept="image/*" onchange="handleFileSelect(event)">

                            <button type="submit" class="btn btn-primary" id="savePhotoBtn" disabled>Simpan Foto</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Logout Confirmation Modal -->
    <div id="logoutModal" class="logout-modal">
        <div class="logout-modal-content">
            <div class="logout-icon">🚪</div>
            <h2 class="logout-title">Konfirmasi Logout</h2>
            <p class="logout-message">Apakah Anda yakin ingin keluar dari akun ini?</p>
            <div class="logout-actions">
                <button type="button" class="btn btn-secondary" onclick="closeLogoutModal()">Batal</button>
                <button type="button" class="btn btn-primary" onclick="confirmLogout()">Ya, Logout</button>
            </div>
        </div>
    </div>

    <script>
        // Store current profile data
        let currentProfileData = {
            name: "{{ Auth::user()->name }}",
            email: "{{ Auth::user()->email }}",
            photoSrc: "data:image/svg+xml,%3Csvg ..." // boleh tetap
        };

        let selectedFile = null;
        let previewSrc = null;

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

        // Profile photo functions
        function editProfile() {
            // Reset modal state
            document.getElementById('photoSuccessMessage').classList.remove('show');
            document.getElementById('profilePreview').src = currentProfileData.photoSrc;
            document.getElementById('photoUpload').value = '';
            document.getElementById('fileStatus').textContent = 'Tidak ada file dipilih';
            document.getElementById('uploadButton').disabled = true;
            document.getElementById('savePhotoBtn').disabled = true;
            selectedFile = null;
            previewSrc = null;
            
            document.getElementById('profileModal').classList.add('show');
        }

        function closeProfileModal() {
            document.getElementById('profileModal').classList.remove('show');
        }

        function handleFileSelect(event) {
            const file = event.target.files[0];
            const fileStatus = document.getElementById('fileStatus');
            const uploadButton = document.getElementById('uploadButton');
            
            if (file) {
                // Check file type
                if (!file.type.startsWith('image/')) {
                    alert('❌ File yang dipilih harus berupa gambar!');
                    event.target.value = '';
                    return;
                }
                
                // Check file size (max 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('❌ Ukuran file terlalu besar! Maksimal 2MB.');
                    event.target.value = '';
                    return;
                }
                
                selectedFile = file;
                fileStatus.textContent = file.name;
                uploadButton.disabled = false;
            } else {
                selectedFile = null;
                fileStatus.textContent = 'Tidak ada file dipilih';
                uploadButton.disabled = true;
                document.getElementById('savePhotoBtn').disabled = true;
            }
        }

        function previewPhoto() {
            if (selectedFile) {
                const uploadButton = document.getElementById('uploadButton');
                uploadButton.textContent = '⏳ Memuat preview...';
                uploadButton.disabled = true;
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewSrc = e.target.result;
                    document.getElementById('profilePreview').src = previewSrc;
                    document.getElementById('savePhotoBtn').disabled = false;
                    
                    uploadButton.textContent = '✅ Preview Selesai';
                    
                    setTimeout(() => {
                        uploadButton.textContent = '👁️ Preview Foto';
                        uploadButton.disabled = false;
                    }, 1500);
                };
                reader.readAsDataURL(selectedFile);
            }
        }

        // Personal data functions
        function editPersonalData() {
            // Reset success message
            document.getElementById('personalSuccessMessage').classList.remove('show');
            
            // Set current values
            document.getElementById('nama').value = currentProfileData.name;
            document.getElementById('email').value = currentProfileData.email;
            
            document.getElementById('editModal').classList.add('show');
        }

        function closeModal() {
            document.getElementById('editModal').classList.remove('show');
        }

        // Email validation function
        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        // Logout functions
        function showLogoutConfirmation() {
            document.getElementById('logoutModal').classList.add('show');
        }

        function closeLogoutModal() {
            document.getElementById('logoutModal').classList.remove('show');
        }

        function confirmLogout() {
            let form = document.createElement('form');
            form.method = 'POST';
            form.action = "{{ route('logout') }}";

            let csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '_token';
            csrf.value = '{{ csrf_token() }}';

            form.appendChild(csrf);
            document.body.appendChild(form);

            form.submit();
        }

        // Floating alert function
        function showFloatingAlert(message) {
            // Remove existing alert if any
            const existingAlert = document.querySelector('.floating-alert');
            if (existingAlert) {
                existingAlert.remove();
            }
            
            // Create new alert
            const alert = document.createElement('div');
            alert.className = 'floating-alert';
            alert.textContent = message;
            
            document.body.appendChild(alert);
            
            // Auto remove after 3 seconds
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.style.animation = 'slideInRight 0.3s ease reverse';
                    setTimeout(() => {
                        alert.remove();
                    }, 300);
                }
            }, 3000);
        }

        // Close modals when clicking outside
        window.addEventListener('click', function(event) {
            const editModal = document.getElementById('editModal');
            const profileModal = document.getElementById('profileModal');
            const logoutModal = document.getElementById('logoutModal');
            
            if (event.target === editModal) {
                closeModal();
            }
            
            if (event.target === profileModal) {
                closeProfileModal();
            }
            
            if (event.target === logoutModal) {
                closeLogoutModal();
            }
        });

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Set initial profile data
            document.getElementById('displayName').textContent = currentProfileData.name;
            
            // Add click effects to interactive elements
            const clickableElements = document.querySelectorAll(
                '.back-btn, .edit-profile-btn, .menu-item, .btn, .profile-image'
            );
            
            clickableElements.forEach(element => {
                element.addEventListener('click', function(e) {
                    // Don't add effect to menu items as they have their own hover
                    if (!this.classList.contains('menu-item')) {
                        this.style.transform = 'scale(0.98)';
                        setTimeout(() => {
                            this.style.transform = '';
                        }, 150);
                    }
                });
            });
        });

        // Handle keyboard shortcuts
        document.addEventListener('keydown', function(event) {
            // Close modals with Escape key
            if (event.key === 'Escape') {
                const editModal = document.getElementById('editModal');
                const profileModal = document.getElementById('profileModal');
                const logoutModal = document.getElementById('logoutModal');
                
                if (editModal.classList.contains('show')) {
                    closeModal();
                }
                
                if (profileModal.classList.contains('show')) {
                    closeProfileModal();
                }
                
                if (logoutModal.classList.contains('show')) {
                    closeLogoutModal();
                }
            }
        });

        // Prevent form submission on Enter key in file input
        document.getElementById('photoUpload').addEventListener('keydown', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
            }
        });
    </script>
</body>
</html>