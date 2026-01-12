<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Jennie Medelyn</title>
    <style>
        /* CSS Reset and Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #e0f3f8 0%, #c7e6f1 50%, #afd0dd 100%);
            min-height: 100vh;
            position: relative;
        }

        /* Animated background elements */
        body::before {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(224, 243, 248, 0.3) 0%, transparent 70%);
            animation: float 20s ease-in-out infinite;
            z-index: -1;
        }

        @keyframes float {
            0%, 100% { transform: rotate(0deg) translate(-50%, -50%); }
            50% { transform: rotate(180deg) translate(-50%, -50%); }
        }

        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 999;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.9));
            backdrop-filter: blur(20px);
            height: 85px;
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border-bottom-left-radius: 25px;
            border-bottom-right-radius: 25px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .header-left {
            display: flex;
            align-items: center;
        }

        .back-btn {
            background: linear-gradient(135deg, #bacdd3, #94bbc8);
            border: none;
            font-size: 20px;
            margin-right: 18px;
            cursor: pointer;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 12px rgba(186, 205, 211, 0.4);
        }

        .back-btn:hover {
            background: linear-gradient(135deg, #afd0dd, #94bbc8);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(186, 205, 211, 0.6);
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #333, #555);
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
            color: #555;
            font-size: 16px;
            font-weight: 600;
            padding: 8px 16px;
            background: linear-gradient(135deg, rgba(224, 243, 248, 0.8), rgba(199, 230, 241, 0.8));
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* Main content area */
        .main-content {
            padding: 140px 25px 40px;
            display: grid;
            grid-template-columns: 1fr;
            gap: 30px;
            max-width: 1000px;
            margin: 0 auto;
        }

        .profile-card, .menu-card {
            width: 100%;
            animation: slideInUp 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .profile-card {
            background: linear-gradient(135deg, #e0f3f8, #c7e6f1);
            border-radius: 25px;
            padding: 40px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .profile-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #e0f3f8, #c7e6f1, #afd0dd, #bacdd3, #94bbc8);
            border-radius: 25px 25px 0 0;
        }

        .profile-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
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
            border: 4px solid rgba(255, 255, 255, 0.8);
            background: white;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
        }

        .profile-image::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #afd0dd, #bacdd3, #94bbc8);
            border-radius: 50%;
            z-index: -1;
        }

        .profile-image:hover {
            transform: scale(1.05);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.15);
        }

        .profile-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-name {
            color: #2c3e50;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .profile-university {
            color: #34495e;
            font-size: 18px;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .profile-department {
            color: #34495e;
            font-size: 16px;
            margin-bottom: 35px;
            opacity: 0.8;
        }

        .edit-profile-btn {
            background: linear-gradient(135deg, #bacdd3, #94bbc8);
            border: none;
            color: white;
            padding: 15px 35px;
            border-radius: 30px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 auto;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 6px 20px rgba(186, 205, 211, 0.4);
        }

        .edit-profile-btn:hover {
            background: linear-gradient(135deg, #afd0dd, #94bbc8);
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(186, 205, 211, 0.6);
        }

        .menu-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.85));
            backdrop-filter: blur(20px);
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.12);
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 25px 30px;
            color: #333;
            text-decoration: none;
            border-bottom: 1px solid rgba(224, 243, 248, 0.3);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .menu-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(135deg, #e0f3f8, #c7e6f1);
            transform: scaleY(0);
            transition: all 0.3s ease;
        }

        .menu-item:last-child {
            border-bottom: none;
        }

        .menu-item:hover {
            background: linear-gradient(135deg, rgba(224, 243, 248, 0.1), rgba(199, 230, 241, 0.1));
            transform: translateX(5px);
        }

        .menu-item:hover::before {
            transform: scaleY(1);
        }

        .menu-icon {
            width: 55px;
            height: 55px;
            border-radius: 15px;
            background: linear-gradient(135deg, #c7e6f1, #afd0dd);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            font-size: 26px;
            color: white;
            box-shadow: 0 4px 12px rgba(199, 230, 241, 0.4);
            transition: all 0.3s ease;
        }

        .menu-item:hover .menu-icon {
            background: linear-gradient(135deg, #afd0dd, #bacdd3);
            transform: scale(1.1);
            box-shadow: 0 8px 20px rgba(199, 230, 241, 0.6);
        }

        .menu-content {
            flex: 1;
        }

        .menu-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
            color: #2c3e50;
        }

        .menu-subtitle {
            font-size: 14px;
            color: #7f8c8d;
            line-height: 1.4;
        }

        .menu-arrow {
            font-size: 20px;
            color: #bacdd3;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .menu-item:hover .menu-arrow {
            color: #94bbc8;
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
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(255, 255, 255, 0.95));
            backdrop-filter: blur(20px);
            border-radius: 25px;
            padding: 35px;
            width: 100%;
            max-width: 480px;
            position: relative;
            animation: slideIn 0.3s ease;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .modal-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .modal-title {
            font-size: 24px;
            font-weight: 700;
            background: linear-gradient(135deg, #333, #555);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin: 0;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            margin-bottom: 10px;
            font-size: 15px;
            font-weight: 600;
            color: #2c3e50;
        }

        .form-input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e1e8ed;
            border-radius: 15px;
            font-size: 15px;
            background: rgba(248, 249, 250, 0.8);
            transition: all 0.3s ease;
            outline: none;
            backdrop-filter: blur(10px);
        }

        .form-input:focus {
            border-color: #c7e6f1;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 0 0 4px rgba(199, 230, 241, 0.2);
            transform: translateY(-2px);
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 35px;
        }

        .btn {
            flex: 1;
            padding: 15px 25px;
            border: none;
            border-radius: 15px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-primary {
            background: linear-gradient(135deg, #c7e6f1, #afd0dd);
            color: white;
            box-shadow: 0 4px 15px rgba(199, 230, 241, 0.4);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #afd0dd, #bacdd3);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(199, 230, 241, 0.6);
        }

        .btn-secondary {
            background: rgba(248, 249, 250, 0.9);
            color: #6c757d;
            border: 2px solid rgba(225, 232, 237, 0.8);
            backdrop-filter: blur(10px);
        }

        .btn-secondary:hover {
            background: rgba(233, 236, 239, 0.9);
            transform: translateY(-1px);
            border-color: #c7e6f1;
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

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .profile-photo-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .current-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin: 0 auto 20px;
            overflow: hidden;
            border: 4px solid rgba(199, 230, 241, 0.5);
            position: relative;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        }

        .current-photo::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, #c7e6f1, #afd0dd, #bacdd3);
            border-radius: 50%;
            z-index: -1;
        }

        .current-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .upload-section h3 {
            font-size: 20px;
            color: #2c3e50;
            margin-bottom: 25px;
            font-weight: 600;
        }

        .file-input-wrapper {
            position: relative;
            margin-bottom: 20px;
        }

        .file-input {
            width: 100%;
            padding: 15px 20px;
            border: 2px dashed rgba(199, 230, 241, 0.6);
            border-radius: 15px;
            background: rgba(248, 249, 250, 0.8);
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }

        .file-input:hover {
            border-color: #c7e6f1;
            background: rgba(199, 230, 241, 0.1);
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
            font-weight: 500;
        }

        .file-status {
            color: #666;
            font-size: 14px;
        }

        .upload-btn {
            width: 100%;
            padding: 15px 25px;
            background: linear-gradient(135deg, #c7e6f1, #afd0dd);
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(199, 230, 241, 0.4);
        }

        .upload-btn:hover {
            background: linear-gradient(135deg, #afd0dd, #bacdd3);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(199, 230, 241, 0.6);
        }

        .upload-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
            opacity: 0.6;
        }

        /* Media Queries */
        @media (min-width: 768px) {
            .main-content {
                display: flex;
                flex-direction: row;
                align-items: flex-start;
                justify-content: center;
                gap: 40px;
                padding: 140px 30px 50px;
            }

            .profile-card {
                width: 40%;
                max-width: 380px;
                padding: 45px 35px;
            }
            
            .menu-card {
                width: 60%;
                max-width: 650px;
            }
        }

        @media (max-width: 768px) {
            .header {
                padding: 15px 20px;
            }

            .header-right {
                gap: 15px;
            }

            .admin-text {
                font-size: 14px;
                padding: 6px 12px;
            }

            .main-content {
                padding: 120px 20px 30px;
                gap: 25px;
            }

            .profile-card {
                padding: 30px 25px;
            }

            .menu-item {
                padding: 20px 25px;
            }

            .modal-content, .profile-modal-content {
                padding: 25px;
                margin: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-left">
                <span class="back-btn" onclick="window.history.back()">←</span>
                <h1 class="page-title">Profile</h1>
            </div>
            <div class="header-right">
                <span class="admin-text">Peserta</span>
            </div>
        </div>

        <div class="main-content">
            <div class="profile-card">
                <div class="profile-content">
                    <div class="profile-image">
                        <img src="{{ Auth::user()->foto ? asset('storage/profile/' . Auth::user()->foto) : asset('default.svg') }}">
                    </div>
                    <h1 class="profile-name">{{ $peserta->nama }}</h1>
                    <p class="profile-university">{{ $peserta->universitas }}</p>
                    <p class="profile-department">{{ $peserta->prodi }}</p>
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
                
                <a href="#" class="menu-item" onclick="logout()">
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

    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">✨ Edit Data Personal</h2>
            </div>
            
            <form id="editForm">
                @csrf
                <div class="form-group">
                    <label for="nama">📝 Nama</label>
                    <input type="text" id="nama" name="nama" class="form-input" value="{{ $peserta->nama }}">
                </div>
                
                <div class="form-group">
                    <label for="email">📧 Email</label>
                    <input type="email" id="email" name="email" class="form-input" value="{{ $peserta->email }}">
                </div>
                
                <div class="form-group">
                    <label for="universitas">🏫 Universitas/Sekolah</label>
                    <input type="text" id="universitas" name="universitas" class="form-input" value="{{ $peserta->universitas }}">
                </div>

                <div class="form-group">
                    <label for="prodi">🧑‍🎓 Prodi</label>
                    <input type="text" id="prodi" name="prodi" class="form-input" value="{{ $peserta->prodi }}">
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="profileModal" class="modal">
        <div class="profile-modal-content">
            <div class="modal-header">
                <h2 class="modal-title">📷 Ubah Foto Profile</h2>
            </div>
            
            <div class="profile-photo-section">
                <div id="currentPhotoDisplay" class="current-photo">
                    <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='35' r='20' fill='%23afd0dd'/%3E%3Cpath d='M20 80 Q20 60 50 60 Q80 60 80 80' fill='%23afd0dd'/%3E%3C/svg%3E" id="profilePreview" alt="Current Profile">
                </div>
                
                <div class="upload-section">
                    <h3>Upload Foto Profile Baru</h3>
                    
                    <div class="file-input-wrapper">
                        <div class="file-input">
                            <input type="file" id="photoUpload" accept="image/*" onchange="handleFileSelect(event)">
                            <div class="file-input-text">
                                <span>📁 Choose File</span>
                                <span class="file-status" id="fileStatus">No file chosen</span>
                            </div>
                        </div>
                    </div>
                    
                    <form id="photoForm" enctype="multipart/form-data">
                    <input type="file" name="foto" id="photoUpload" accept="image/*" onchange="handleFileSelect(event)">
                    
                    <button type="submit" id="uploadButton" class="upload-btn" disabled>
                        🚀 Upload Foto
                    </button>
                </form>
                </div>
            </div>
        </div>
        <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>

    <script>
        function navigateTo(page, event = null) {
            const routes = {
                profile_peserta: '/peserta.profile_peserta'
            };
            window.location.href = routes[page] || '/';
        }
        
        function goBack() {
            window.history.back();
        }

        function editProfile() {
            document.getElementById('profileModal').classList.add('show');
        }

        function closeProfileModal() {
            document.getElementById('profileModal').classList.remove('show');
            // Reset file input
            document.getElementById('photoUpload').value = '';
            document.getElementById('fileStatus').textContent = 'No file chosen';
            document.getElementById('uploadButton').disabled = true;
        }

        function handleFileSelect(event) {
            const file = event.target.files[0];
            const fileStatus = document.getElementById('fileStatus');
            const uploadButton = document.getElementById('uploadButton');
            
            if (file) {
                fileStatus.textContent = file.name;
                uploadButton.disabled = false;
                
                // Preview the selected image
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profilePreview').src = e.target.result;
                };
                reader.readAsDataURL(file);
            } else {
                fileStatus.textContent = 'No file chosen';
                uploadButton.disabled = true;
            }
        }

        document.getElementById("photoForm").addEventListener("submit", function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            fetch("/peserta/update-foto", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert("Foto berhasil diperbarui!");

                    // update foto yang ada di tampilan
                    document.querySelector('.profile-image img').src = data.foto_url;

                    closeProfileModal();
                } else {
                    alert("Gagal upload foto");
                }
            })
            .catch(err => console.error(err));
        });

        document.addEventListener('click', function(e) {
            const profileModal = document.getElementById('profileModal');
            if (e.target === profileModal) {
                closeProfileModal();
            }
        });

        function editPersonalData() {
            document.getElementById('editModal').classList.add('show');
        }

        function closeModal() {
            document.getElementById('editModal').classList.remove('show');
        }

        document.addEventListener('click', function(e) {
            const modal = document.getElementById('editModal');
            if (e.target === modal) {
                closeModal();
            }
        });

        document.getElementById('editForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const nama = document.getElementById('nama').value;
            const email = document.getElementById('email').value;
            const universitas = document.getElementById('universitas').value;

            fetch("{{ route('peserta.updateProfile') }}", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Accept": "application/json",
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({ nama, email, universitas })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // update tampilan frontend
                    document.querySelector('.profile-name').textContent = data.nama;
                    document.querySelector('.profile-university').textContent = data.universitas;
                    document.querySelector('.profile-department').textContent = data.prodi;

                    closeModal();
                    alert('✅ Data berhasil diperbarui!');
                } else {
                    alert('❌ Gagal update data!');
                }
            })
            .catch(err => console.error(err));
        });

        function logout() {
            if (!confirm('Yakin ingin logout?')) return;

            fetch('{{ route("logout") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            }).then(() => {
                window.location.href = '/';
            }).catch(err => console.error(err));
        }

        // Add smooth interaction effects
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.profile-card, .menu-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.8s cubic-bezier(0.4, 0, 0.2, 1)';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 300);
            });

            // Add ripple effect for menu items
            document.querySelectorAll('.menu-item').forEach(item => {
                item.addEventListener('click', function(e) {
                    const ripple = document.createElement('div');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;
                    
                    ripple.style.cssText = `
                        position: absolute;
                        border-radius: 50%;
                        background: rgba(199, 230, 241, 0.6);
                        transform: scale(0);
                        animation: ripple 0.6s ease-out;
                        left: ${x}px;
                        top: ${y}px;
                        width: ${size}px;
                        height: ${size}px;
                        pointer-events: none;
                    `;
                    
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });

            // Add CSS for ripple animation
            const style = document.createElement('style');
            style.textContent = `
                @keyframes ripple {
                    to {
                        transform: scale(4);
                        opacity: 0;
                    }
                }
                .menu-item {
                    position: relative;
                    overflow: hidden;
                }
            `;
            document.head.appendChild(style);

            // Add floating animation for profile image
            const profileImg = document.querySelector('.profile-image');
            if (profileImg) {
                setInterval(() => {
                    profileImg.style.transform = 'translateY(-5px)';
                    setTimeout(() => {
                        profileImg.style.transform = 'translateY(0px)';
                    }, 2000);
                }, 4000);
            }

            // Add typing effect for titles (optional enhancement)
            function typeWriter(element, text, speed = 100) {
                let i = 0;
                element.textContent = '';
                
                function type() {
                    if (i < text.length) {
                        element.textContent += text.charAt(i);
                        i++;
                        setTimeout(type, speed);
                    }
                }
                type();
            }

            // Add gradient text animation
            const gradientTexts = document.querySelectorAll('.page-title, .profile-name, .modal-title');
            gradientTexts.forEach(text => {
                text.style.backgroundSize = '200% 100%';
                text.style.animation = 'gradient-shift 3s ease-in-out infinite';
            });

            // Add gradient animation CSS
            const gradientStyle = document.createElement('style');
            gradientStyle.textContent = `
                @keyframes gradient-shift {
                    0%, 100% { background-position: 0% 50%; }
                    50% { background-position: 100% 50%; }
                }
            `;
            document.head.appendChild(gradientStyle);
        });

        // Add smooth scrolling for better UX
        document.documentElement.style.scrollBehavior = 'smooth';

        // Add keyboard navigation support
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
                closeProfileModal();
            }
        });

        // Add focus management for accessibility
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            modal.addEventListener('shown', function() {
                const firstInput = this.querySelector('input, button');
                if (firstInput) firstInput.focus();
            });
        });
    </script>
</body>
</html>