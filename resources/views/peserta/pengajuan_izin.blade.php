<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Izin</title>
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

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(224, 243, 248, 0.8) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(175, 208, 221, 0.6) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(199, 230, 241, 0.4) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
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
            padding: 180px 30px 30px;
            max-width: 100%;
            margin: 0 auto;
        }

        body {
            padding-top: 120px;
        }

        .tab-navigation {
            display: flex;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            padding: 8px;
            margin-bottom: 40px;
            box-shadow: 0 8px 32px rgba(175, 208, 221, 0.2);
            border: 1px solid rgba(224, 243, 248, 0.3);
        }

        .tab {
            flex: 1;
            padding: 16px 28px;
            text-align: center;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.4s ease;
            color: #4a5568;
            font-size: 16px;
        }

        .tab.active {
            background: linear-gradient(135deg, #afd0dd, #94bbcc);
            color: white;
            box-shadow: 0 4px 20px rgba(175, 208, 221, 0.4);
            transform: translateY(-1px);
        }

        .tab:not(.active):hover {
            background: linear-gradient(135deg, rgba(224, 243, 248, 0.8), rgba(199, 230, 241, 0.8));
            color: #2c5282;
            transform: translateY(-1px);
        }

        .form-container, .status-container, .history-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            padding: 45px;
            box-shadow: 0 15px 40px rgba(175, 208, 221, 0.2);
            border: 1px solid rgba(224, 243, 248, 0.3);
            position: relative;
            overflow: hidden;
        }

        .form-container::before, .status-container::before, .history-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #e0f3f8, #c7e6f1, #afd0dd, #94bbcc, #bacdd3);
            border-radius: 25px 25px 0 0;
        }

        .status-container, .history-container {
            display: none;
        }

        .status-container.active, .history-container.active {
            display: block;
        }

        .status-card-header {
            background: linear-gradient(135deg, #afd0dd 0%, #94bbcc 50%, #bacdd3 100%);
            border-radius: 25px;
            padding: 45px;
            color: white;
            margin: -45px -45px 40px -45px;
            box-shadow: 0 10px 30px rgba(175, 208, 221, 0.3);
            position: relative;
            overflow: hidden;
        }

        .status-card-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 40%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.08) 0%, transparent 40%);
            pointer-events: none;
        }

        .status-title-main {
            font-size: 2.4rem;
            font-weight: 700;
            margin-bottom: 12px;
            position: relative;
            z-index: 1;
        }

        .status-subtitle {
            font-size: 1.5rem;
            margin-bottom: 20px;
            opacity: 0.95;
            font-weight: 500;
            position: relative;
            z-index: 1;
        }

        .status-info {
            font-size: 1.2rem;
            opacity: 0.9;
            line-height: 1.8;
            position: relative;
            z-index: 1;
        }

        .summary-section {
            margin-top: 35px;
        }

        .summary-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2c5282;
            margin-bottom: 30px;
            text-align: center;
        }

        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .summary-card {
            border-radius: 25px;
            padding: 40px;
            text-align: center;
            color: white;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .summary-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 70% 70%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        .summary-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .summary-card.total {
            background: linear-gradient(135deg, #e0f3f8 0%, #c7e6f1 100%);
            color: #2c5282;
        }

        .summary-card.approved {
            background: linear-gradient(135deg, #afd0dd 0%, #94bbcc 100%);
        }

        .summary-card.pending {
            background: linear-gradient(135deg, #bacdd3 0%, #afd0dd 100%);
        }

        .summary-number {
            font-size: 3.8rem;
            font-weight: 300;
            margin-bottom: 15px;
            line-height: 1;
            position: relative;
            z-index: 1;
        }

        .summary-label {
            font-size: 1.3rem;
            font-weight: 600;
            opacity: 0.95;
            position: relative;
            z-index: 1;
        }

        .history-item {
            background: linear-gradient(135deg, rgba(224, 243, 248, 0.8) 0%, rgba(199, 230, 241, 0.8) 100%);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 35px;
            margin-bottom: 25px;
            box-shadow: 0 8px 25px rgba(175, 208, 221, 0.2);
            transition: all 0.4s ease;
            cursor: pointer;
            border: 1px solid rgba(224, 243, 248, 0.3);
            position: relative;
            overflow: hidden;
        }

        .history-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(180deg, #afd0dd, #94bbcc);
            border-radius: 0 4px 4px 0;
        }

        .history-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(175, 208, 221, 0.25);
            background: linear-gradient(135deg, rgba(224, 243, 248, 0.95) 0%, rgba(199, 230, 241, 0.95) 100%);
        }

        .history-item:last-child {
            margin-bottom: 0;
        }

        .history-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2c5282;
            margin-bottom: 12px;
        }

        .history-date {
            font-size: 1.2rem;
            color: #4a5568;
            font-weight: 500;
        }

        .form-group {
            margin-bottom: 35px;
        }

        .form-label {
            display: block;
            font-size: 18px;
            font-weight: 700;
            color: #2c5282;
            margin-bottom: 12px;
        }

        .form-subtitle {
            font-size: 16px;
            color: #4a5568;
            margin-bottom: 18px;
            font-weight: 500;
        }

        .select-wrapper {
            position: relative;
        }

        .form-select {
            width: 100%;
            padding: 20px 28px;
            border: 2px solid rgba(175, 208, 221, 0.3);
            border-radius: 20px;
            font-size: 18px;
            background: rgba(255, 255, 255, 0.9);
            color: #4a5568;
            cursor: pointer;
            appearance: none;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .form-select:focus {
            outline: none;
            border-color: #94bbcc;
            box-shadow: 0 0 0 3px rgba(148, 187, 204, 0.2);
            background: rgba(255, 255, 255, 1);
        }

        .select-arrow {
            position: absolute;
            top: 50%;
            right: 25px;
            transform: translateY(-50%);
            pointer-events: none;
            color: #94bbcc;
            font-size: 16px;
            font-weight: bold;
        }

        .form-textarea {
            width: 100%;
            padding: 20px 28px;
            border: 2px solid rgba(175, 208, 221, 0.3);
            border-radius: 20px;
            font-size: 18px;
            font-family: inherit;
            resize: vertical;
            min-height: 160px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
            color: #4a5568;
            font-weight: 500;
        }

        .form-textarea::placeholder {
            color: #a0aec0;
            font-weight: 400;
        }

        .form-textarea:focus {
            outline: none;
            border-color: #94bbcc;
            box-shadow: 0 0 0 3px rgba(148, 187, 204, 0.2);
            background: rgba(255, 255, 255, 1);
        }

        .upload-section {
            margin-bottom: 45px;
        }

        .upload-label {
            display: block;
            font-size: 18px;
            font-weight: 700;
            color: #2c5282;
            margin-bottom: 22px;
        }

        .upload-area {
            border: 2px dashed #94bbcc;
            border-radius: 25px;
            padding: 55px;
            text-align: center;
            background: linear-gradient(135deg, rgba(224, 243, 248, 0.6) 0%, rgba(199, 230, 241, 0.6) 100%);
            cursor: pointer;
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .upload-area::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.3) 0%, transparent 60%),
                radial-gradient(circle at 70% 70%, rgba(148, 187, 204, 0.1) 0%, transparent 60%);
            pointer-events: none;
        }

        .upload-area:hover {
            border-color: #afd0dd;
            background: linear-gradient(135deg, rgba(224, 243, 248, 0.8) 0%, rgba(199, 230, 241, 0.8) 100%);
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(175, 208, 221, 0.2);
        }

        .camera-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 25px;
            position: relative;
            z-index: 1;
        }

        .camera-body {
            width: 65px;
            height: 48px;
            background: linear-gradient(135deg, #94bbcc, #afd0dd);
            border-radius: 12px;
            position: relative;
            margin: 0 auto;
            box-shadow: 0 4px 15px rgba(148, 187, 204, 0.3);
        }

        .camera-lens {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #2c5282, #1a365d);
            border-radius: 50%;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            box-shadow: inset 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        .camera-lens::after {
            content: '';
            width: 16px;
            height: 16px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(224, 243, 248, 0.8));
            border-radius: 50%;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .camera-flash {
            width: 12px;
            height: 12px;
            background: linear-gradient(135deg, #e53e3e, #c53030);
            border-radius: 4px;
            position: absolute;
            top: -8px;
            right: 8px;
            box-shadow: 0 2px 5px rgba(197, 48, 48, 0.3);
        }

        .camera-grip {
            width: 28px;
            height: 20px;
            background: linear-gradient(135deg, #bacdd3, #94bbcc);
            border-radius: 8px 8px 0 0;
            position: absolute;
            top: -14px;
            left: 50%;
            transform: translateX(-50%);
            box-shadow: 0 2px 5px rgba(148, 187, 204, 0.2);
        }

        .upload-text {
            font-size: 18px;
            color: #2c5282;
            font-weight: 600;
            position: relative;
            z-index: 1;
        }

        .file-input {
            display: none;
        }

        .submit-btn {
            width: 100%;
            padding: 22px;
            background: linear-gradient(135deg, #afd0dd 0%, #94bbcc 50%, #bacdd3 100%);
            color: white;
            border: none;
            border-radius: 20px;
            font-size: 20px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s ease;
            box-shadow: 0 8px 25px rgba(175, 208, 221, 0.3);
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, transparent 100%);
            pointer-events: none;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(175, 208, 221, 0.4);
            background: linear-gradient(135deg, #94bbcc 0%, #afd0dd 50%, #c7e6f1 100%);
        }

        .submit-btn:active {
            transform: translateY(-1px);
        }

        .preview-image {
            max-width: 100%;
            max-height: 280px;
            border-radius: 20px;
            margin-top: 25px;
            box-shadow: 0 8px 25px rgba(175, 208, 221, 0.2);
            border: 3px solid rgba(255, 255, 255, 0.8);
        }

        .remove-image {
            background: linear-gradient(135deg, #e53e3e, #c53030);
            color: white;
            border: none;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            cursor: pointer;
            position: absolute;
            top: 18px;
            right: 18px;
            font-size: 18px;
            display: none;
            box-shadow: 0 4px 15px rgba(197, 48, 48, 0.3);
            transition: all 0.3s ease;
            z-index: 2;
        }

        .remove-image:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(197, 48, 48, 0.4);
        }

        @media (max-width: 768px) {
            body {
                padding: 0;
            }

            .container {
                padding: 90px 15px 30px;
            }
            
            .header {
                padding: 15px 20px;
            }

            .page-title {
                font-size: 20px;
            }
            
            .header-right {
                gap: 12px;
            }
            
            .profile-icon {
                width: 36px;
                height: 36px;
            }
            
            .notification-icon {
                width: 26px;
                height: 26px;
            }
            
            .form-container, .history-container, .status-container {
                padding: 30px 25px;
                border-radius: 20px;
            }
            
            .tab-navigation {
                margin-bottom: 30px;
                padding: 6px;
                border-radius: 20px;
            }
            
            .tab {
                padding: 14px 20px;
                font-size: 15px;
                border-radius: 16px;
            }

            .summary-cards {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .summary-card {
                padding: 30px;
            }

            .summary-number {
                font-size: 3rem;
            }

            .status-card-header {
                margin: -30px -25px 30px -25px;
                padding: 35px 25px;
                border-radius: 20px;
            }

            .status-title-main {
                font-size: 2rem;
            }

            .status-subtitle {
                font-size: 1.3rem;
            }

            .history-item {
                padding: 25px;
            }

            .upload-area {
                padding: 40px 25px;
            }

            .camera-icon {
                width: 70px;
                height: 70px;
            }
        }

        /* Loading animation for form submission */
        .loading {
            opacity: 0.7;
            pointer-events: none;
        }

        .loading .submit-btn::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            margin: -10px 0 0 -10px;
            border: 2px solid transparent;
            border-top-color: white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <span class="back-btn" onclick="window.history.back()">←</span>
            <h1 class="page-title">Pengajuan Izin</h1>
        </div>
    </div>

    <div class="tab-navigation">
    <a href="{{ url('/peserta/pengajuan_izin?tab=ajukan') }}" 
       class="tab {{ request('tab') == 'ajukan' || request('tab') == null ? 'active' : '' }}">
        Ajukan Izin
    </a>

    <a href="{{ url('/peserta/pengajuan_izin?tab=status') }}" 
       class="tab {{ request('tab') == 'status' ? 'active' : '' }}">
        Status Izin
    </a>

    <a href="{{ url('/peserta/pengajuan_izin?tab=riwayat') }}" 
       class="tab {{ request('tab') == 'riwayat' ? 'active' : '' }}">
        Riwayat
    </a>
</div>

        {{-- TAMPILAN DINAMIS BERDASARKAN TAB --}}
        @if ($tab == 'ajukan')
        <div id="formContainer">

            <form id="leaveForm" 
                action="{{ route('peserta.pengajuan_izin.store') }}" 
                method="POST" 
                enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label class="form-label">Jenis Izin</label>
                    <select class="form-select" id="leaveType" name="jenis_izin" required>
                        <option value="">---Pilih Jenis Izin---</option>
                        <option value="sakit">Izin Sakit</option>
                        <option value="urusan_keluarga">Urusan Keluarga</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Keterangan</label>
                    <textarea class="form-textarea" id="reason" name="alasan" required></textarea>
                </div>

                <input type="file" id="fileInput" name="foto_bukti" accept="image/*">

                <button type="submit" class="submit-btn">Ajukan Izin</button>
            </form>

        </div>
        @endif

        @if ($tab == 'status')
        <div id="statusContainer">

            <div class="status-card-header">
                <div class="status-title-main">Status Terkini</div>

                @if ($latestIzin)
                    <div class="status-subtitle">
                        {{ ucfirst($latestIzin->jenis_izin ?? '-') }} -
                        {{ optional($latestIzin->tanggal_mulai)->translatedFormat('d F Y') ?? '-' }}
                    </div>

                    <div class="status-info">
                        Status: {{ ucfirst($latestIzin->status) }}<br>
                        Diajukan {{ $latestIzin->created_at->diffForHumans() }}
                    </div>
                @else
                    <div class="status-subtitle">Belum ada pengajuan</div>
                @endif
            </div>

            <div class="summary-section">
                <div class="summary-title">Ringkasan Izin</div>
                <div class="summary-cards">
                    <div class="summary-card total">
                        <div class="summary-number">{{ $totalIzin }}</div>
                        <div class="summary-label">Total Izin</div>
                    </div>
                    <div class="summary-card approved">
                        <div class="summary-number">{{ $disetujui }}</div>
                        <div class="summary-label">Disetujui</div>
                    </div>
                    <div class="summary-card pending">
                        <div class="summary-number">{{ $pending }}</div>
                        <div class="summary-label">Pending</div>
                    </div>
                </div>
            </div>

        </div>
        @endif

        @if ($tab == 'riwayat')
        <div id="historyContainer">

            @if ($izins->isEmpty())
                <div class="history-item">
                    <div class="history-title">Belum ada riwayat izin</div>
                </div>
            @else
                @foreach ($izins as $izin)
                    <div class="history-item">
                        <div class="history-title">
                            {{ ucfirst($izin->jenis_izin ?? '-') }}
                        </div>

                        <div class="history-date">
                            {{-- Tanggal Mulai – Tanggal Selesai --}}
                            {{ optional($izin->tanggal_mulai)->translatedFormat('d F Y') ?? '-' }}
                            @if ($izin->tanggal_selesai)
                                - {{ optional($izin->tanggal_selesai)->translatedFormat('d F Y') }}
                            @endif

                            {{-- Durasi --}}
                            @php
                                if ($izin->tanggal_mulai && $izin->tanggal_selesai) {
                                    $hari = $izin->tanggal_mulai->diffInDays($izin->tanggal_selesai) + 1;
                                } else {
                                    $hari = 1;
                                }
                            @endphp

                            ({{ $hari }} Hari)
                        </div>
                    </div>
                @endforeach
            @endif
</div>
@endif

    <script>
        function navigateTo(page, event = null) {
            const routes = {
                notifikasi_peserta: '/peserta.notifikasi_peserta',
                profile_peserta: '/peserta.profile_peserta'
            };
            window.location.href = routes[page] || '/';
        }

        // Tab switching functionality with smooth animations
        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', function() {
                switchToTab(this.textContent);
            });
        });

        // History item click functionality with enhanced feedback
        document.querySelectorAll('.history-item').forEach(item => {
            item.addEventListener('click', function() {
                // Add click animation
                this.style.transform = 'translateY(-2px) scale(0.98)';
                
                setTimeout(() => {
                    this.style.transform = 'translateY(-5px) scale(1)';
                    
                    const title = this.querySelector('.history-title').textContent;
                    const date = this.querySelector('.history-date').textContent;
                    
                    // Create custom modal instead of alert
                    showCustomModal(`Detail Riwayat Izin`, `Jenis: ${title}\nPeriode: ${date}\n\nStatus: Disetujui`);
                }, 100);
            });
        });

        // Custom modal function
        function showCustomModal(title, content) {
            // Create modal backdrop
            const backdrop = document.createElement('div');
            backdrop.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                backdrop-filter: blur(5px);
                z-index: 10000;
                display: flex;
                align-items: center;
                justify-content: center;
                opacity: 0;
                transition: opacity 0.3s ease;
            `;
            
            // Create modal content
            const modal = document.createElement('div');
            modal.style.cssText = `
                background: white;
                border-radius: 25px;
                padding: 40px;
                max-width: 500px;
                width: 90%;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
                transform: scale(0.8);
                transition: transform 0.3s ease;
                position: relative;
            `;
            
            modal.innerHTML = `
                <h3 style="color: #2c5282; font-size: 1.5rem; font-weight: 700; margin-bottom: 20px;">${title}</h3>
                <p style="color: #4a5568; line-height: 1.6; white-space: pre-line; margin-bottom: 30px;">${content}</p>
                <button onclick="this.closest('[style*=fixed]').remove()" style="
                    background: linear-gradient(135deg, #afd0dd, #94bbcc);
                    color: white;
                    border: none;
                    border-radius: 15px;
                    padding: 12px 30px;
                    font-weight: 600;
                    cursor: pointer;
                    transition: all 0.3s ease;
                    box-shadow: 0 4px 15px rgba(175, 208, 221, 0.3);
                ">Tutup</button>
            `;
            
            backdrop.appendChild(modal);
            document.body.appendChild(backdrop);
            
            // Animate in
            setTimeout(() => {
                backdrop.style.opacity = '1';
                modal.style.transform = 'scale(1)';
            }, 10);
            
            // Close on backdrop click
            backdrop.addEventListener('click', (e) => {
                if (e.target === backdrop) {
                    backdrop.remove();
                }
            });
        }

        // File upload handling with enhanced preview
        function handleFileSelect(event) {
            const file = event.target.files[0];
            if (file) {
                if (file.size > 5 * 1024 * 1024) { // 5MB limit
                    showCustomModal('File Terlalu Besar', 'Ukuran file maksimal 5MB. Silakan pilih file yang lebih kecil.');
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    const uploadArea = document.querySelector('.upload-area');
                    const existingImage = uploadArea.querySelector('.preview-image');
                    
                    if (existingImage) {
                        existingImage.remove();
                    }
                    
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'preview-image';
                    img.style.opacity = '0';
                    img.style.transform = 'scale(0.8)';
                    
                    uploadArea.appendChild(img);
                    
                    // Animate image in
                    setTimeout(() => {
                        img.style.transition = 'all 0.4s ease';
                        img.style.opacity = '1';
                        img.style.transform = 'scale(1)';
                    }, 50);
                    
                    document.querySelector('.remove-image').style.display = 'block';
                    
                    // Hide the upload elements
                    uploadArea.querySelector('.camera-icon').style.display = 'none';
                    uploadArea.querySelector('.upload-text').style.display = 'none';
                };
                reader.readAsDataURL(file);
            }
        }

        // Remove image functionality
        function removeImage(event) {
            event.stopPropagation();
            const uploadArea = document.querySelector('.upload-area');
            const previewImage = uploadArea.querySelector('.preview-image');
            
            if (previewImage) {
                // Animate out
                previewImage.style.transition = 'all 0.3s ease';
                previewImage.style.opacity = '0';
                previewImage.style.transform = 'scale(0.8)';
                
                setTimeout(() => {
                    previewImage.remove();
                }, 300);
            }
            
            // Show the upload elements again
            uploadArea.querySelector('.camera-icon').style.display = 'block';
            uploadArea.querySelector('.upload-text').style.display = 'block';
            document.querySelector('.remove-image').style.display = 'none';
            
            // Reset file input
            document.getElementById('fileInput').value = '';
        }

        // Enhanced drag and drop functionality
        const uploadArea = document.querySelector('.upload-area');

        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.style.borderColor = '#afd0dd';
            this.style.background = 'linear-gradient(135deg, rgba(224, 243, 248, 0.8) 0%, rgba(199, 230, 241, 0.8) 100%)';
            this.style.transform = 'translateY(-2px)';
        });

        uploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.style.borderColor = '#94bbcc';
            this.style.background = 'linear-gradient(135deg, rgba(224, 243, 248, 0.6) 0%, rgba(199, 230, 241, 0.6) 100%)';
            this.style.transform = 'translateY(0)';
        });

        uploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            this.style.borderColor = '#94bbcc';
            this.style.background = 'linear-gradient(135deg, rgba(224, 243, 248, 0.6) 0%, rgba(199, 230, 241, 0.6) 100%)';
            this.style.transform = 'translateY(0)';
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                const file = files[0];
                if (file.type.startsWith('image/')) {
                    document.getElementById('fileInput').files = files;
                    handleFileSelect({ target: { files: files } });
                } else {
                    showCustomModal('Format File Tidak Valid', 'Hanya file gambar yang diperbolehkan! (JPG, PNG, GIF)');
                }
            }
        });

        // Enhanced form submission
        document.getElementById('leaveForm').addEventListener('submit', function(e) {
            
            const leaveType = document.getElementById('leaveType').value;
            const leaveTypeText = document.querySelector('#leaveType option:checked').textContent;
            const reason = document.getElementById('reason').value;
            const fileInput = document.getElementById('fileInput');
            
            if (!leaveType || !reason) {
                showCustomModal('Data Tidak Lengkap', 'Mohon lengkapi semua field yang diperlukan!');
                return;
            }
            
            // Add loading state
            const submitBtn = document.querySelector('.submit-btn');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Mengirim...';
            submitBtn.style.opacity = '0.7';
            submitBtn.style.pointerEvents = 'none';
            
            // Simulate form submission delay
            setTimeout(() => {
                // Update status data
                updateStatusData(leaveTypeText, reason, fileInput.files.length > 0);
                
                // Add to history
                addToHistory(leaveTypeText);
                
                // Update summary counters
                updateSummaryCounters();
                
                // Show success modal
                showCustomModal('Pengajuan Berhasil!', `Pengajuan izin berhasil dikirim!\n\nJenis Izin: ${leaveTypeText}\nAlasan: ${reason}\nFoto: ${fileInput.files.length > 0 ? 'Sudah diupload' : 'Tidak ada'}\n\nAnda akan menerima notifikasi jika pengajuan telah diproses.`);
                
                // Reset form and button
                this.reset();
                removeImage(new Event('click'));
                submitBtn.textContent = originalText;
                submitBtn.style.opacity = '1';
                submitBtn.style.pointerEvents = 'auto';
                
                // Reset select color
                document.getElementById('leaveType').style.color = '#a0aec0';
                
                // Auto switch to Status Izin tab after 2 seconds
                setTimeout(() => {
                    switchToTab('Status Izin');
                }, 2000);
            }, 2000);
        });

        // Function to update status data
        function updateStatusData(leaveType, reason, hasPhoto) {
            const currentDate = new Date();
            const dateStr = currentDate.toLocaleDateString('id-ID', { 
                day: 'numeric', 
                month: 'long', 
                year: 'numeric' 
            });
            
            // Update status card header
            const statusTitle = document.querySelector('.status-subtitle');
            statusTitle.textContent = `${leaveType} - ${dateStr}`;
            
            const statusInfo = document.querySelector('.status-info');
            statusInfo.innerHTML = `Status: Pending<br>Diajukan baru saja<br>Foto: ${hasPhoto ? 'Sudah diupload' : 'Tidak ada'}`;
        }

        // Function to add to history
        function addToHistory(leaveType) {
            const historyContainer = document.getElementById('historyContainer');
            const currentDate = new Date();
            const dateStr = currentDate.toLocaleDateString('id-ID', { 
                day: 'numeric', 
                month: 'long', 
                year: 'numeric' 
            });
            
            // Create new history item
            const newHistoryItem = document.createElement('div');
            newHistoryItem.className = 'history-item';
            newHistoryItem.innerHTML = `
                <div class="history-title">${leaveType}</div>
                <div class="history-date">${dateStr} (Pending)</div>
            `;
            
            // Add click event to new history item
            newHistoryItem.addEventListener('click', function() {
                this.style.transform = 'translateY(-2px) scale(0.98)';
                
                setTimeout(() => {
                    this.style.transform = 'translateY(-5px) scale(1)';
                    
                    const title = this.querySelector('.history-title').textContent;
                    const date = this.querySelector('.history-date').textContent;
                    
                    showCustomModal(`Detail Riwayat Izin`, `Jenis: ${title}\nTanggal: ${date}\n\nStatus: Pending`);
                }, 100);
            });
            
            // Insert at the beginning (most recent first)
            historyContainer.insertBefore(newHistoryItem, historyContainer.firstChild);
            
            // Animate in
            newHistoryItem.style.opacity = '0';
            newHistoryItem.style.transform = 'translateY(-20px)';
            setTimeout(() => {
                newHistoryItem.style.transition = 'all 0.4s ease';
                newHistoryItem.style.opacity = '1';
                newHistoryItem.style.transform = 'translateY(0)';
            }, 100);
        }

        // Function to update summary counters
        function updateSummaryCounters() {
            const totalCounter = document.querySelector('.summary-card.total .summary-number');
            const pendingCounter = document.querySelector('.summary-card.pending .summary-number');
            
            // Increment total
            const currentTotal = parseInt(totalCounter.textContent);
            totalCounter.textContent = currentTotal + 1;
            
            // Increment pending
            const currentPending = parseInt(pendingCounter.textContent);
            pendingCounter.textContent = currentPending + 1;
            
            // Add animation
            [totalCounter, pendingCounter].forEach(counter => {
                counter.style.transform = 'scale(1.2)';
                counter.style.color = '#2c5282';
                setTimeout(() => {
                    counter.style.transform = 'scale(1)';
                    counter.style.color = '';
                }, 300);
            });
        }

        // Function to switch tabs programmatically
        function switchToTab(tabName) {
            const tabs = document.querySelectorAll('.tab');
            const targetTab = Array.from(tabs).find(tab => tab.textContent === tabName);
            
            if (targetTab) {
                // Remove active class from all tabs
                tabs.forEach(t => t.classList.remove('active'));
                targetTab.classList.add('active');
                
                // Get containers
                const formContainer = document.getElementById('formContainer');
                const statusContainer = document.getElementById('statusContainer');
                const historyContainer = document.getElementById('historyContainer');
                
                // Hide all containers first
                [formContainer, statusContainer, historyContainer].forEach(container => {
                    container.style.opacity = '0';
                    container.style.transform = 'translateY(20px)';
                });
                
                // Show selected container after animation
                setTimeout(() => {
                    if (tabName === 'Status Izin') {
                        formContainer.style.display = 'none';
                        statusContainer.style.display = 'block';
                        historyContainer.style.display = 'none';
                        
                        setTimeout(() => {
                            statusContainer.style.opacity = '1';
                            statusContainer.style.transform = 'translateY(0)';
                        }, 50);
                    } else if (tabName === 'Riwayat') {
                        formContainer.style.display = 'none';
                        statusContainer.style.display = 'none';
                        historyContainer.style.display = 'block';
                        
                        setTimeout(() => {
                            historyContainer.style.opacity = '1';
                            historyContainer.style.transform = 'translateY(0)';
                        }, 50);
                    } else {
                        formContainer.style.display = 'block';
                        statusContainer.style.display = 'none';
                        historyContainer.style.display = 'none';
                        
                        setTimeout(() => {
                            formContainer.style.opacity = '1';
                            formContainer.style.transform = 'translateY(0)';
                        }, 50);
                    }
                }, 200);
            }
        }

        // Select dropdown enhancement
        document.getElementById('leaveType').addEventListener('change', function() {
            if (this.value) {
                this.style.color = '#2c5282';
            } else {
                this.style.color = '#a0aec0';
            }
        });

        // Add smooth scroll behavior
        document.documentElement.style.scrollBehavior = 'smooth';

        // Initialize containers with proper styling
        document.addEventListener('DOMContentLoaded', function() {
            const containers = [
                document.getElementById('formContainer'),
                document.getElementById('statusContainer'),
                document.getElementById('historyContainer')
            ];
            
            containers.forEach(container => {
                container.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                container.style.opacity = '1';
                container.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>