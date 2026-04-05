<!DOCTYPE html>
<html lang="uz">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Bricks — @yield('title', 'Admin Panel')</title>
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
      --cream-2: #f5ece0;
      --text-dark: #1a0f0a;
      --text-muted: #9a7b6a;
      --sidebar-w: 240px;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--cream-2);
      color: var(--text-dark);
      min-height: 100vh;
      display: flex;
    }

    .overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.5);
      z-index: 99;
      backdrop-filter: blur(2px);
    }

    .overlay.show {
      display: block;
    }

    .sidebar {
      width: var(--sidebar-w);
      background: var(--coffee-dark);
      height: 100vh;
      display: flex;
      flex-direction: column;
      position: fixed;
      top: 0;
      left: 0;
      z-index: 100;
      overflow: hidden;
      transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .sidebar::before {
      content: '';
      position: absolute;
      inset: 0;
      background: radial-gradient(ellipse at 50% 20%, rgba(192, 120, 80, 0.15) 0%, transparent 60%);
      pointer-events: none;
    }

    .sidebar-logo {
      padding: 24px 20px;
      border-bottom: 1px solid rgba(255, 255, 255, 0.06);
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .logo-icon {
      width: 40px;
      height: 40px;
      background: linear-gradient(135deg, var(--coffee-mid), var(--coffee-warm));
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      flex-shrink: 0;
    }

    .logo-text {
      font-family: 'Playfair Display', serif;
      font-size: 20px;
      color: var(--coffee-light);
      letter-spacing: -0.5px;
    }

    .logo-text span {
      display: block;
      font-family: 'DM Sans', sans-serif;
      font-size: 10px;
      color: var(--text-muted);
      letter-spacing: 2px;
      text-transform: uppercase;
      font-weight: 300;
    }

    .sidebar-close {
      display: none;
      margin-left: auto;
      background: none;
      border: none;
      color: var(--text-muted);
      font-size: 22px;
      cursor: pointer;
      padding: 2px 4px;
    }

    .nav-section {
      padding: 16px 0;
      flex: 1;
      overflow-y: auto;
      min-height: 0;
    }

    .nav-label {
      font-size: 10px;
      letter-spacing: 2px;
      text-transform: uppercase;
      color: rgba(154, 123, 106, 0.6);
      padding: 0 20px;
      margin-bottom: 4px;
      margin-top: 14px;
    }

    .nav-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 11px 20px;
      color: rgba(232, 201, 168, 0.6);
      font-size: 14px;
      cursor: pointer;
      transition: all 0.2s;
      position: relative;
      text-decoration: none;
    }

    .nav-item:hover {
      color: var(--coffee-light);
      background: rgba(255, 255, 255, 0.04);
    }

    .nav-item.active {
      color: var(--coffee-light);
      background: rgba(192, 120, 80, 0.15);
    }

    .nav-item.active::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      bottom: 0;
      width: 3px;
      background: var(--coffee-warm);
      border-radius: 0 3px 3px 0;
    }

    .nav-icon {
      font-size: 17px;
      width: 20px;
      text-align: center;
      flex-shrink: 0;
    }

    .sidebar-footer {
      padding: 18px 20px;
      border-top: 1px solid rgba(255, 255, 255, 0.06);
    }

    .user-card {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .user-avatar {
      width: 36px;
      height: 36px;
      background: linear-gradient(135deg, var(--coffee-mid), var(--coffee-warm));
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      flex-shrink: 0;
    }

    .user-info {
      flex: 1;
      min-width: 0;
    }

    .user-name {
      font-size: 13px;
      font-weight: 500;
      color: var(--coffee-light);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .user-role {
      font-size: 11px;
      color: var(--text-muted);
    }

    .logout-btn {
      background: none;
      border: none;
      cursor: pointer;
      color: var(--text-muted);
      font-size: 16px;
      padding: 4px;
      transition: color 0.2s;
    }

    .logout-btn:hover {
      color: #e74c3c;
    }

    .main {
      margin-left: var(--sidebar-w);
      flex: 1;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    .topbar {
      height: 64px;
      background: white;
      border-bottom: 1px solid #ede3d8;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 28px;
      position: sticky;
      top: 0;
      z-index: 50;
    }

    .topbar-left {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .hamburger {
      display: none;
      background: none;
      border: none;
      cursor: pointer;
      padding: 6px;
      border-radius: 8px;
      transition: background 0.2s;
      flex-direction: column;
      gap: 5px;
    }

    .hamburger:hover {
      background: var(--cream-2);
    }

    .hamburger span {
      display: block;
      width: 22px;
      height: 2px;
      background: var(--coffee-mid);
      border-radius: 2px;
    }

    .topbar-titles h2 {
      font-family: 'Playfair Display', serif;
      font-size: 20px;
      color: var(--coffee-dark);
    }

    .topbar-titles p {
      font-size: 12px;
      color: var(--text-muted);
      margin-top: 1px;
    }

    .topbar-right {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .topbar-date {
      font-size: 13px;
      color: var(--text-muted);
      background: var(--cream-2);
      padding: 6px 14px;
      border-radius: 20px;
      border: 1px solid #e8ddd5;
    }

    .content {
      padding: 28px;
      flex: 1;
    }

    .alert {
      padding: 14px 18px;
      border-radius: 12px;
      margin-bottom: 20px;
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

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 18px;
      margin-bottom: 28px;
    }

    .stat-card {
      background: white;
      border-radius: 16px;
      padding: 22px;
      border: 1px solid #ede3d8;
      position: relative;
      overflow: hidden;
      transition: transform 0.2s, box-shadow 0.2s;
    }

    .stat-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 30px rgba(111, 61, 42, 0.1);
    }

    .stat-card::after {
      content: '';
      position: absolute;
      top: 0;
      right: 0;
      width: 80px;
      height: 80px;
      border-radius: 50%;
      transform: translate(20px, -20px);
    }

    .stat-card:nth-child(1)::after {
      background: rgba(192, 120, 80, 0.1);
    }

    .stat-card:nth-child(2)::after {
      background: rgba(52, 152, 219, 0.1);
    }

    .stat-card:nth-child(3)::after {
      background: rgba(46, 204, 113, 0.1);
    }

    .stat-card:nth-child(4)::after {
      background: rgba(231, 76, 60, 0.1);
    }

    .stat-label {
      font-size: 11px;
      letter-spacing: 1px;
      text-transform: uppercase;
      color: var(--text-muted);
      margin-bottom: 10px;
    }

    .stat-value {
      font-family: 'Playfair Display', serif;
      font-size: 30px;
      color: var(--coffee-dark);
      line-height: 1;
      margin-bottom: 6px;
    }

    .stat-sub {
      font-size: 12px;
      color: var(--text-muted);
    }

    .stat-icon {
      position: absolute;
      top: 18px;
      right: 18px;
      font-size: 22px;
      opacity: 0.7;
    }

    .section-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 14px;
    }

    .section-title {
      font-family: 'Playfair Display', serif;
      font-size: 20px;
      color: var(--coffee-dark);
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--coffee-mid), var(--coffee-warm));
      color: white;
      border: none;
      padding: 9px 18px;
      border-radius: 10px;
      font-family: 'DM Sans', sans-serif;
      font-size: 13px;
      font-weight: 500;
      cursor: pointer;
      transition: opacity 0.2s;
      white-space: nowrap;
      text-decoration: none;
      display: inline-block;
    }

    .btn-primary:hover {
      opacity: 0.9;
    }

    .btn-secondary {
      background: var(--cream-2);
      color: var(--coffee-mid);
      border: 1px solid #e8ddd5;
      padding: 9px 18px;
      border-radius: 10px;
      font-family: 'DM Sans', sans-serif;
      font-size: 13px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.2s;
      text-decoration: none;
      display: inline-block;
    }

    .btn-secondary:hover {
      background: #ede3d8;
    }

    .table-card {
      background: white;
      border-radius: 16px;
      border: 1px solid #ede3d8;
      overflow: hidden;
    }

    .table-wrap {
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      min-width: 560px;
    }

    thead tr {
      background: var(--cream-2);
    }

    th {
      padding: 13px 18px;
      font-size: 11px;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      color: var(--text-muted);
      text-align: left;
      font-weight: 500;
      border-bottom: 1px solid #ede3d8;
    }

    td {
      padding: 13px 18px;
      font-size: 14px;
      color: var(--coffee-dark);
      border-bottom: 1px solid #f5ece0;
    }

    tr:last-child td {
      border-bottom: none;
    }

    tr:hover td {
      background: #fdf9f5;
    }

    .badge {
      display: inline-block;
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 11px;
      font-weight: 500;
    }

    .badge-green {
      background: #eafaf1;
      color: #27ae60;
    }

    .badge-orange {
      background: #fef5ec;
      color: #e67e22;
    }

    .badge-red {
      background: #fdf0ee;
      color: #e74c3c;
    }

    .badge-blue {
      background: #eaf3fb;
      color: #2980b9;
    }

    .action-btns {
      display: flex;
      gap: 6px;
    }

    .btn-sm {
      padding: 5px 11px;
      border-radius: 7px;
      font-size: 12px;
      cursor: pointer;
      border: none;
      font-family: 'DM Sans', sans-serif;
      transition: opacity 0.2s;
      text-decoration: none;
      display: inline-block;
    }

    .btn-sm:hover {
      opacity: 0.8;
    }

    .btn-edit {
      background: #eaf3fb;
      color: #2980b9;
    }

    .btn-delete {
      background: #fdf0ee;
      color: #e74c3c;
    }

    .btn-view {
      background: #eafaf1;
      color: #27ae60;
    }

    .form-card {
      background: white;
      border-radius: 16px;
      border: 1px solid #ede3d8;
      padding: 28px;
    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    .form-group {
      margin-bottom: 0;
    }

    .form-group.full {
      grid-column: 1/-1;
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

    .form-group input,
    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 12px 16px;
      background: var(--cream);
      border: 1.5px solid #e8ddd5;
      border-radius: 10px;
      font-family: 'DM Sans', sans-serif;
      font-size: 14px;
      color: var(--coffee-dark);
      outline: none;
      transition: all 0.2s;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
      border-color: var(--coffee-warm);
      box-shadow: 0 0 0 4px rgba(192, 120, 80, 0.1);
    }

    .form-group textarea {
      resize: vertical;
      min-height: 100px;
    }

    .form-error {
      font-size: 12px;
      color: #e74c3c;
      margin-top: 5px;
    }

    .form-actions {
      display: flex;
      gap: 12px;
      margin-top: 24px;
      flex-wrap: wrap;
    }

    .pagination {
      display: flex;
      gap: 6px;
      justify-content: center;
      margin-top: 20px;
      flex-wrap: wrap;
    }

    .page-btn {
      padding: 7px 13px;
      border-radius: 8px;
      font-size: 13px;
      border: 1px solid #e8ddd5;
      background: white;
      color: var(--coffee-mid);
      cursor: pointer;
      text-decoration: none;
      transition: all 0.2s;
    }

    .page-btn:hover,
    .page-btn.active {
      background: var(--coffee-warm);
      color: white;
      border-color: var(--coffee-warm);
    }

    @media (max-width: 1024px) {
      .stats-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .form-grid {
        grid-template-columns: 1fr;
      }

      .form-group.full {
        grid-column: 1;
      }
    }

    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
        box-shadow: 4px 0 24px rgba(0, 0, 0, 0.3);
      }

      .sidebar.open {
        transform: translateX(0);
      }

      .sidebar-close {
        display: block;
      }

      .main {
        margin-left: 0;
      }

      .hamburger {
        display: flex;
      }

      .topbar {
        padding: 0 18px;
        height: 58px;
      }

      .topbar-titles h2 {
        font-size: 17px;
      }

      .topbar-date {
        display: none;
      }

      .content {
        padding: 18px;
      }

      .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-bottom: 20px;
      }

      .stat-card {
        padding: 16px;
      }

      .stat-value {
        font-size: 26px;
      }

      .form-card {
        padding: 20px;
      }
    }

    @media (max-width: 480px) {
      .stats-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .section-header {
        flex-wrap: wrap;
        gap: 10px;
      }

      .content {
        padding: 14px;
      }

      .form-actions {
        flex-direction: column;
      }

      .form-actions .btn-primary,
      .form-actions .btn-secondary {
        width: 100%;
        text-align: center;
      }
    }

    @media (max-width: 360px) {
      .stats-grid {
        gap: 10px;
      }

      .stat-card {
        padding: 14px;
      }

      .stat-value {
        font-size: 22px;
      }
    }

    @yield('styles')
  </style>
</head>

<body>

  <div class="overlay" id="overlay" onclick="closeSidebar()"></div>

  <aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
      <div class="logo-icon">☕</div>
      <div class="logo-text">Bricks <span>Admin Panel</span></div>
      <button class="sidebar-close" onclick="closeSidebar()">✕</button>
    </div>

    <nav class="nav-section">
      <div class="nav-label">Asosiy</div>
      <a class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
        <span class="nav-icon">🏠</span> Bosh sahifa
      </a>
      <a class="nav-item {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">
        <span class="nav-icon">🧾</span> Buyurtmalar
      </a>

      <div class="nav-label">Menyu</div>
      <a class="nav-item {{ request()->routeIs('drinks.*') ? 'active' : '' }}" href="{{ route('drinks.index') }}">
        <span class="nav-icon">☕</span> Ichimliklar
      </a>
      <a class="nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
        <span class="nav-icon">📦</span> Mahsulotlar
      </a>
      <a class="nav-item {{ request()->routeIs('additions.*') ? 'active' : '' }}" href="{{ route('additions.index') }}">
        <span class="nav-icon">✨</span> Qo'shimchalar
      </a>
      <a class="nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}"
        href="{{ route('categories.index') }}">
        <span class="nav-icon">🗂️</span> Kategoriyalar
      </a>

      <div class="nav-label">Moliya</div>
      <a class="nav-item {{ request()->routeIs('expenses.*') ? 'active' : '' }}" href="{{ route('expenses.index') }}">
        <span class="nav-icon">💰</span> Xarajatlar
      </a>

      <div class="nav-label">Ombor</div>
      <a class="nav-item {{ request()->routeIs('main-warehouse.*') ? 'active' : '' }}"
        href="{{ route('main-warehouse.index') }}">
        <span class="nav-icon">🏭</span> Katta ombor
      </a>
      <a class="nav-item {{ request()->routeIs('warehouse.index') ? 'active' : '' }}"
        href="{{ route('warehouse.index') }}">
        <span class="nav-icon">🗄️</span> Kafe ombori
      </a>

      @hasrole('admin')
      <div class="nav-label">Tizim</div>
      <a class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
        href="{{ route('admin.users.index') }}">
        <span class="nav-icon">👥</span> Foydalanuvchilar
      </a>
      @endhasrole
    </nav>

    <div class="sidebar-footer">
      <div class="user-card">
        <div class="user-avatar">👤</div>
        <div class="user-info">
          <div class="user-name">{{ auth()->user()->name }}</div>
          <div class="user-role">{{ auth()->user()->getRoleNames()->first() }}</div>
        </div>
        <form action="{{ route('logout') }}" method="POST" style="margin:0">
          @csrf
          <button type="submit" class="logout-btn" title="Chiqish">⏻</button>
        </form>
      </div>
    </div>
  </aside>

  <div class="main">
    <header class="topbar">
      <div class="topbar-left">
        <button class="hamburger" onclick="openSidebar()" aria-label="Menyu">
          <span></span><span></span><span></span>
        </button>
        <div class="topbar-titles">
          <h2>@yield('page-title', 'Bosh sahifa')</h2>
          <p>@yield('page-subtitle', '')</p>
        </div>
      </div>
      <div class="topbar-right">
        <span class="topbar-date">📅 {{ now()->format('d M, Y') }}</span>
      </div>
    </header>

    <div class="content">
      @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
      @endif
      @if(session('error'))
        <div class="alert alert-error">❌ {{ session('error') }}</div>
      @endif

      @yield('content')
    </div>
  </div>

  <script>
    function openSidebar() {
      document.getElementById('sidebar').classList.add('open');
      document.getElementById('overlay').classList.add('show');
      document.body.style.overflow = 'hidden';
    }
    function closeSidebar() {
      document.getElementById('sidebar').classList.remove('open');
      document.getElementById('overlay').classList.remove('show');
      document.body.style.overflow = '';
    }
    document.querySelectorAll('.nav-item').forEach(item => {
      item.addEventListener('click', () => {
        if (window.innerWidth <= 768) closeSidebar();
      });
    });
    setTimeout(() => {
      document.querySelectorAll('.alert').forEach(a => {
        a.style.transition = 'opacity 0.5s';
        a.style.opacity = '0';
        setTimeout(() => a.remove(), 500);
      });
    }, 4000);
  </script>

  @yield('scripts')
</body>

</html>