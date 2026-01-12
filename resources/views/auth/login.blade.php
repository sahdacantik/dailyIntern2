<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Absensi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #E8F0FF;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Container utama */
        .login-container {
            display: flex;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
            min-height: 600px;
            margin: 0 auto;
        }

        .left-section {
            flex: 1;
            padding: 40px;
            background: #E8F0FF;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
        }

        /* Ilustrasi workspace yang lebih mirip gambar */
        .workspace {
            width: 300px;
            height: 200px;
            position: relative;
            margin-bottom: 30px;
        }

        /* Meja/desk dengan perspektif */
        .desk {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: 200px;
            height: 15px;
            background: #4CAF50;
            border-radius: 8px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.2);
        }

        .desk::before {
            content: '';
            position: absolute;
            top: -8px;
            left: 0;
            width: 200px;
            height: 8px;
            background: #66BB6A;
            border-radius: 4px;
        }

        /* Monitor komputer */
        .monitor {
            position: absolute;
            top: 20px;
            left: 60px;
            width: 100px;
            height: 70px;
            background: #2C2C2C;
            border-radius: 6px;
            border: 2px solid #1A1A1A;
        }

        .monitor::before {
            content: '';
            position: absolute;
            top: 4px;
            left: 4px;
            width: 92px;
            height: 62px;
            background: linear-gradient(135deg, #4285f4, #34A853);
            border-radius: 3px;
        }

        .monitor::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 6px;
            background: #2C2C2C;
            border-radius: 3px;
        }

        /* Dokumen/papers */
        .papers {
            position: absolute;
            top: 40px;
            right: 40px;
            width: 60px;
            height: 80px;
        }

        .paper {
            position: absolute;
            width: 50px;
            height: 65px;
            background: white;
            border-radius: 4px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .paper:nth-child(1) {
            transform: rotate(-5deg);
            z-index: 1;
        }

        .paper:nth-child(2) {
            transform: rotate(2deg);
            z-index: 2;
            top: 5px;
            left: 8px;
        }

        .paper::before {
            content: '';
            position: absolute;
            top: 8px;
            left: 6px;
            width: 30px;
            height: 2px;
            background: #E0E0E0;
            box-shadow: 0 6px 0 #E0E0E0, 0 12px 0 #E0E0E0, 0 18px 0 #E0E0E0;
        }

        /* Orang/karakter */
        .person {
            position: absolute;
            top: 30px;
            left: 180px;
            width: 50px;
            height: 100px;
        }

        .person-head {
            width: 30px;
            height: 30px;
            background: #FFE0B2;
            border-radius: 50%;
            margin: 0 auto 8px;
            position: relative;
        }

        .person-head::before {
            content: '';
            position: absolute;
            top: 6px;
            left: 7px;
            width: 3px;
            height: 3px;
            background: #333;
            border-radius: 50%;
            box-shadow: 10px 0 0 #333;
        }

        .person-head::after {
            content: '';
            position: absolute;
            bottom: 6px;
            left: 11px;
            width: 8px;
            height: 2px;
            background: #333;
            border-radius: 1px;
        }

        .person-body {
            width: 35px;
            height: 50px;
            background: #5C6BC0;
            border-radius: 15px 15px 0 0;
            margin: 0 auto;
            position: relative;
        }

        .person-arm {
            position: absolute;
            top: 12px;
            right: -12px;
            width: 20px;
            height: 6px;
            background: #FFE0B2;
            border-radius: 3px;
            transform: rotate(-30deg);
        }

        .person-arm::after {
            content: '';
            position: absolute;
            right: -6px;
            top: -3px;
            width: 12px;
            height: 12px;
            background: #FF7043;
            border-radius: 50%;
        }

        /* Kucing tidur */
        .cat {
            position: absolute;
            bottom: 40px;
            left: 20px;
            width: 35px;
            height: 20px;
            background: #8D6E63;
            border-radius: 15px;
        }

        .cat::before {
            content: '';
            position: absolute;
            top: -6px;
            left: 6px;
            width: 6px;
            height: 6px;
            background: #8D6E63;
            border-radius: 50% 50% 50% 0;
            transform: rotate(-45deg);
            box-shadow: 12px 0 0 #8D6E63;
        }

        .cat::after {
            content: '';
            position: absolute;
            right: -12px;
            top: 6px;
            width: 15px;
            height: 2px;
            background: #8D6E63;
            border-radius: 1px;
        }

        /* Additional elements */
        .keyboard {
            position: absolute;
            bottom: 35px;
            left: 80px;
            width: 60px;
            height: 8px;
            background: #616161;
            border-radius: 4px;
        }

        .keyboard::before {
            content: '';
            position: absolute;
            top: 1px;
            left: 2px;
            width: 56px;
            height: 6px;
            background: #757575;
            border-radius: 3px;
        }

        .mouse {
            position: absolute;
            bottom: 35px;
            right: 60px;
            width: 15px;
            height: 20px;
            background: #616161;
            border-radius: 8px 8px 6px 6px;
        }

        .mouse::before {
            content: '';
            position: absolute;
            top: 2px;
            left: 50%;
            transform: translateX(-50%);
            width: 1px;
            height: 8px;
            background: #424242;
        }

        /* Book stack */
        .books {
            position: absolute;
            bottom: 40px;
            right: 20px;
            width: 25px;
            height: 30px;
        }

        .book {
            position: absolute;
            width: 25px;
            height: 8px;
            border-radius: 1px;
        }

        .book:nth-child(1) {
            background: #F44336;
            bottom: 0;
        }

        .book:nth-child(2) {
            background: #4CAF50;
            bottom: 8px;
        }

        .book:nth-child(3) {
            background: #2196F3;
            bottom: 16px;
        }

        .left-text {
            font-size: 16px;
            color: #5F6368;
            line-height: 1.5;
            max-width: 280px;
            margin-top: 20px;
        }

        .right-section {
            flex: 1;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: white;
        }

        /* Form styling */
        form {
            max-width: 350px;
            width: 100%;
            background: transparent;
            box-shadow: none;
            border-radius: 0;
            padding: 0;
            margin: 0 auto;
        }

        .login-title {
            font-size: 2.2rem;
            font-weight: 600;
            color: #1A73E8;
            margin-bottom: 30px;
            text-align: center;
            letter-spacing: -0.5px;
        }

        /* Label styling */
        label {
            display: block;
            font-size: 16px;
            font-weight: 400;
            color: #374151;
            margin-bottom: 0px;
        }

        /* Input styling */
        input[type="email"], 
        input[type="password"], 
        input[type="text"] {
            width: 100%;
            padding: 15px 12px;
            border: 1px solid #D1D5DB;
            border-radius: 6px;
            font-size: 16px;
            transition: all 0.2s ease;
            background: white;
            margin-top: 8px;
            box-sizing: border-box;
            color: #374151;
        }

        input[type="email"]:focus, 
        input[type="password"]:focus, 
        input[type="text"]:focus {
            outline: none;
            border-color: #3B82F6;
            background: white;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        /* Checkbox styling */
        input[type="checkbox"] {
            transform: scale(1.1);
            margin-right: 8px;
            accent-color: #1A73E8;
        }

        /* Link styling */
        a {
            color: #1A73E8;
            text-decoration: none;
            font-weight: 400;
            font-size: 14px;
        }

        a:hover {
            text-decoration: underline;
            color: #1557B0;
        }

        /* Error message styling */
        .text-red-600 {
            color: #D93025;
            font-size: 13px;
            margin-top: 4px;
        }

        /* Success message styling */
        .mb-4 {
            margin-bottom: 20px;
            padding: 12px 16px;
            border-radius: 8px;
            background: #E8F5E8;
            color: #137333;
            border: 1px solid #CEEAD6;
            font-size: 14px;
        }

        /* Input group spacing */
        .input-group {
            margin-bottom: 20px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 10px;
                align-items: flex-start;
            }
            
            .login-container {
                flex-direction: column;
                max-width: 400px;
                margin: 10px auto;
                min-height: auto;
            }

            .left-section {
                padding: 30px 20px;
                order: 2;
            }

            .right-section {
                padding: 40px 30px;
                order: 1;
            }

            .login-title {
                font-size: 1.8rem;
            }

            .left-text {
                font-size: 14px;
            }

            .workspace {
                width: 250px;
                height: 150px;
            }

            .monitor {
                width: 80px;
                height: 55px;
                left: 50px;
            }

            .monitor::before {
                width: 76px;
                height: 51px;
            }

            .papers {
                right: 30px;
                width: 50px;
            }
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .left-section {
            animation: fadeInLeft 0.6s ease-out;
        }

        .right-section {
            animation: fadeInUp 0.6s ease-out;
        }

        .person-arm {
            animation: wave 3s ease-in-out infinite;
        }

        @keyframes wave {
            0%, 100% { transform: rotate(-30deg); }
            50% { transform: rotate(-10deg); }
        }

        .cat {
            animation: breathe 4s ease-in-out infinite;
        }

        @keyframes breathe {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="left-section">
            <!-- Ilustrasi workspace yang lebih detail -->
            <div class="workspace">
                <div class="desk">
                    <div class="keyboard"></div>
                    <div class="mouse"></div>
                </div>
                <div class="monitor"></div>
                <div class="papers">
                    <div class="paper"></div>
                    <div class="paper"></div>
                </div>
                <div class="person">
                    <div class="person-head"></div>
                    <div class="person-body">
                        <div class="person-arm"></div>
                    </div>
                </div>
                <div class="cat"></div>
                <div class="books">
                    <div class="book"></div>
                    <div class="book"></div>
                    <div class="book"></div>
                </div>
            </div>
            
            <p class="left-text">
                Dengan sistem absensi online, kamu bisa catat kehadiran kapan aja dan dari mana aja. Praktis, cepat, dan aman.
            </p>
        </div>

        <div class="right-section">
            <h1 class="login-title">Login</h1>
            
            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-4">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div class="input-group">
                    <label for="email">Email or Telp:</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                    @error('email')
                        <div class="text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="input-group">
                    <label for="password">Password:</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password">
                    @error('password')
                        <div class="text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Login Button - full width sesuai gambar -->
                <button type="submit" style="width: 100%; padding: 15px; background: #3B82F6; color: white; border: none; border-radius: 6px; font-size: 16px; font-weight: 500; cursor: pointer; margin-top: 20px; margin-bottom: 20px;">
                    Login
                </button>
            </form>
        </div>
    </div>
</body>
</html>