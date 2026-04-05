<!DOCTYPE html>
<html lang="uz">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bricks — Barista</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=DM+Sans:wght@300;400;500&display=swap"
        rel="stylesheet" />
    <style>
        :root {
            --coffee-dark: #1a0f0a;
            --coffee-mid: #6f3d2a;
            --coffee-warm: #c07850;
            --coffee-light: #e8c9a8;
            --cream: #fdf6ee;
            --cream-2: #f5ece0;
            --text-muted: #9a7b6a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream-2);
            color: var(--coffee-dark);
            min-height: 100vh;
        }

        .topbar {
            background: var(--coffee-dark);
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar-logo {
            font-family: 'Playfair Display', serif;
            color: var(--coffee-light);
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .topbar-user {
            font-size: 13px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-user span {
            color: var(--coffee-light);
        }

        .logout-btn {
            background: none;
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: var(--text-muted);
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 12px;
            cursor: pointer;
            transition: all 0.2s;
            font-family: 'DM Sans', sans-serif;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.08);
            color: white;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin: 16px 16px 0;
            font-size: 14px;
        }

        .alert-success {
            background: #eafaf1;
            color: #27ae60;
            border: 1px solid #a9dfbf;
        }

        .alert-error {
            background: #fdf0ee;
            color: #e74c3c;
            border: 1px solid #f5c6bb;
        }

        @yield('styles')
    </style>
</head>

<body>
    <div class="topbar">
        <div class="topbar-logo">☕ Bricks <span
                style="font-family:'DM Sans';font-size:11px;color:var(--text-muted);margin-left:4px;letter-spacing:2px;text-transform:uppercase;">Barista</span>
        </div>
        <div class="topbar-user">
            <span>{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" style="margin:0">
                @csrf
                <button type="submit" class="logout-btn">Chiqish</button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif
    @if($errors->has('cart'))
        <div class="alert alert-error">❌ {{ $errors->first('cart') }}</div>
    @endif

    @yield('content')

    @yield('scripts')
</body>

</html>