<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bricks — Kirish</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=DM+Sans:wght@300;400;500&display=swap"
        rel="stylesheet" />
    <style>
        :root {
            --coffee-dark: #1a0f0a;
            --coffee-deep: #2c1810;
            --coffee-mid: #6f3d2a;
            --coffee-warm: #c07850;
            --coffee-light: #e8c9a8;
            --cream: #fdf6ee;
            --text-muted: #9a7b6a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: var(--coffee-dark);
            font-family: 'DM Sans', sans-serif;
            display: flex;
            overflow: hidden;
        }

        .left-panel {
            flex: 1;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--coffee-deep);
            overflow: hidden;
        }

        .left-panel .bg-photo {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            transition: opacity 0.8s ease;
        }

        /* Dark overlay ustiga */
        .left-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            z-index: 1;
            background: linear-gradient(135deg,
                    rgba(26, 15, 10, 0.72) 0%,
                    rgba(44, 24, 16, 0.55) 50%,
                    rgba(26, 15, 10, 0.75) 100%);
        }

        .deco-circles {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 2;
        }

        .deco-circles span {
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(232, 201, 168, 0.15);
        }

        .deco-circles span:nth-child(1) {
            width: 500px;
            height: 500px;
            top: -150px;
            left: -150px;
        }

        .deco-circles span:nth-child(2) {
            width: 350px;
            height: 350px;
            bottom: -100px;
            right: -80px;
        }

        .deco-circles span:nth-child(3) {
            width: 200px;
            height: 200px;
            bottom: 80px;
            left: 60px;
            border-color: rgba(232, 201, 168, 0.08);
        }

        .brand {
            position: relative;
            z-index: 3;
            text-align: center;
            animation: fadeUp 1s ease both;
        }

        .photo-caption {
            position: absolute;
            bottom: 20px;
            left: 0;
            right: 0;
            z-index: 3;
            text-align: center;
            font-size: 11px;
            color: rgba(232, 201, 168, 0.5);
            letter-spacing: 1px;
        }

        .brand-icon {
            width: 90px;
            height: 90px;
            margin: 0 auto 24px;
            background: linear-gradient(135deg, var(--coffee-mid), var(--coffee-warm));
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
            box-shadow: 0 20px 60px rgba(192, 120, 80, 0.3);
        }

        .brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 52px;
            color: var(--coffee-light);
            letter-spacing: -1px;
            line-height: 1;
            margin-bottom: 12px;
        }

        .brand p {
            font-size: 14px;
            color: var(--text-muted);
            letter-spacing: 3px;
            text-transform: uppercase;
            font-weight: 300;
        }

        .right-panel {
            width: 460px;
            background: var(--cream);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 50px;
            position: relative;
        }

        .right-panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 3px;
            height: 100%;
            background: linear-gradient(to bottom, transparent, var(--coffee-warm), transparent);
        }

        .login-box {
            width: 100%;
            animation: fadeUp 0.8s 0.2s ease both;
        }

        .login-box h2 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: var(--coffee-dark);
            margin-bottom: 6px;
        }

        .login-box .subtitle {
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 36px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--coffee-mid);
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 14px 18px;
            background: white;
            border: 1.5px solid #e8ddd5;
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            color: var(--coffee-dark);
            outline: none;
            transition: all 0.2s;
        }

        .form-group input:focus {
            border-color: var(--coffee-warm);
            box-shadow: 0 0 0 4px rgba(192, 120, 80, 0.12);
        }

        .form-group input::placeholder {
            color: #c5b5aa;
        }

        .field-error {
            font-size: 12px;
            color: #e74c3c;
            margin-top: 5px;
            display: block;
        }

        .alert-error {
            background: #fff0ee;
            border: 1px solid #f5c6bb;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 13px;
            color: #c0392b;
            margin-bottom: 20px;
        }

        .btn-login {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--coffee-mid), var(--coffee-warm));
            border: none;
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            font-weight: 500;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
            margin-top: 8px;
        }

        .btn-login::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, var(--coffee-warm), var(--coffee-mid));
            opacity: 0;
            transition: opacity 0.3s;
        }

        .btn-login:hover::after {
            opacity: 1;
        }

        .btn-login span {
            position: relative;
            z-index: 1;
        }

        .btn-login:active {
            transform: scale(0.98);
        }

        .footer-note {
            text-align: center;
            margin-top: 32px;
            font-size: 12px;
            color: var(--text-muted);
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .right-panel {
                width: 400px;
                padding: 50px 36px;
            }
        }

        @media (max-width: 680px) {
            body {
                flex-direction: column;
                overflow: auto;
                background: var(--cream);
            }

            .left-panel {
                flex: none;
                height: 220px;
                width: 100%;
            }

            .brand h1 {
                font-size: 38px;
            }

            .brand-icon {
                width: 68px;
                height: 68px;
                font-size: 32px;
                margin-bottom: 14px;
            }

            .brand p {
                font-size: 12px;
            }

            .right-panel {
                width: 100%;
                padding: 36px 24px 52px;
            }

            .right-panel::before {
                display: none;
            }

            .login-box h2 {
                font-size: 26px;
            }

            .login-box .subtitle {
                margin-bottom: 24px;
            }
        }

        @media (max-width: 380px) {
            .left-panel {
                height: 180px;
            }

            .right-panel {
                padding: 28px 16px 44px;
            }

            .form-group input {
                padding: 12px 14px;
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

    <!-- LEFT -->
    <div class="left-panel" id="leftPanel">
        <div class="bg-photo" id="bgPhoto"></div>
        <div class="deco-circles"><span></span><span></span><span></span></div>
        <div class="brand">
            <div class="brand-icon">☕</div>
            <h1>Bricks</h1>
        </div>
        <div class="photo-caption" id="photoCaption"></div>
    </div>

    <!-- RIGHT -->
    <div class="right-panel">
        <div class="login-box">
            <h2>Xush kelibsiz</h2>
            <p class="subtitle">Davom etish uchun tizimga kiring</p>

            {{-- Laravel validation errors --}}
            @if($errors->any())
                <div class="alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="username kiriting"
                        value="{{ old('username') }}" autocomplete="username" />
                    @error('username')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Parol</label>
                    <input type="password" id="password" name="password" placeholder="••••••••"
                        autocomplete="current-password" />
                    @error('password')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn-login">
                    <span>Kirish →</span>
                </button>
            </form>

            <div class="footer-note">Bricks Coffee Management System © 2024</div>
        </div>
    </div>

    <script>
        // 20 ta turli coffee rasmlari (Unsplash - bepul)
        const coffeePhotos = [
            { url: 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1200&q=80', label: 'Latte art' },
            { url: 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=1200&q=80', label: 'Espresso' },
            { url: 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=1200&q=80', label: 'Cappuccino' },
            { url: 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=1200&q=80', label: 'Cold brew' },
            { url: 'https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=1200&q=80', label: 'Coffee beans' },
            { url: 'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?w=1200&q=80', label: 'Morning coffee' },
            { url: 'https://images.unsplash.com/photo-1511920170033-f8396924c348?w=1200&q=80', label: 'Flat white' },
            { url: 'https://images.unsplash.com/photo-1447933601403-0c6688de566e?w=1200&q=80', label: 'Coffee roasting' },
            { url: 'https://images.unsplash.com/photo-1507133750040-4a8f57021571?w=1200&q=80', label: 'Coffee cup' },
            { url: 'https://images.unsplash.com/photo-1504630083234-14187a9df0f5?w=1200&q=80', label: 'Coffee shop' },
            { url: 'https://images.unsplash.com/photo-1497935586351-b67a49e012bf?w=1200&q=80', label: 'Latte' },
            { url: 'https://images.unsplash.com/photo-1518057111178-44a106bad636?w=1200&q=80', label: 'Coffee art' },
        ];

        // Random rasm tanlash
        const random = coffeePhotos[Math.floor(Math.random() * coffeePhotos.length)];

        // Rasm yuklash
        const img = new Image();
        img.onload = () => {
            const bg = document.getElementById('bgPhoto');
            bg.style.backgroundImage = `url('${random.url}')`;
            bg.style.opacity = '1';
            document.getElementById('photoCaption').textContent = random.label;
        };
        img.src = random.url;

        // Boshlang'ich holat
        document.getElementById('bgPhoto').style.opacity = '0';
    </script>

</body>

</html>