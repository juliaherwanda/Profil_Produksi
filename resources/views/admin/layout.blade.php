<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') – Tim Statistik Produksi</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --blue: #1a56db; --blue-dark: #1340b0; --blue-light: #e8f0fe;
            --gray-50: #f9fafb; --gray-100: #f3f4f6; --gray-200: #e5e7eb;
            --gray-500: #6b7280; --gray-900: #111827; --white: #ffffff;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--gray-50); display: flex; min-height: 100vh; }

        /* SIDEBAR */
        .sidebar { width: 240px; flex-shrink: 0; background: #0e2554; display: flex; flex-direction: column; position: fixed; inset: 0 auto 0 0; overflow-y: auto; }
        .sidebar-brand { padding: 20px; border-bottom: 1px solid rgba(255,255,255,0.08); display: flex; align-items: center; gap: 10px; }
        .sidebar-brand img { height: 36px; filter: brightness(0) invert(1); }
        .sidebar-brand span { font-size: 12px; font-weight: 700; color: rgba(255,255,255,0.9); line-height: 1.3; }
        .sidebar-nav { flex: 1; padding: 16px 12px; }
        .sidebar-label { font-size: 10px; font-weight: 700; color: rgba(255,255,255,0.35); letter-spacing: 0.08em; text-transform: uppercase; padding: 0 8px; margin: 16px 0 6px; }
        .sidebar-nav a { display: flex; align-items: center; gap: 10px; color: rgba(255,255,255,0.7); text-decoration: none; font-size: 13.5px; font-weight: 500; padding: 9px 12px; border-radius: 8px; transition: background 0.2s, color 0.2s; margin-bottom: 2px; }
        .sidebar-nav a:hover { background: rgba(255,255,255,0.08); color: #fff; }
        .sidebar-nav a.active { background: var(--blue); color: #fff; font-weight: 700; }
        .sidebar-nav a i { width: 18px; text-align: center; }
        .sidebar-footer { padding: 16px 12px; border-top: 1px solid rgba(255,255,255,0.08); }
        .sidebar-footer form button { width: 100%; display: flex; align-items: center; gap: 10px; background: rgba(255,255,255,0.08); border: none; cursor: pointer; color: rgba(255,255,255,0.7); font-size: 13.5px; font-weight: 500; padding: 9px 12px; border-radius: 8px; transition: background 0.2s, color 0.2s; font-family: inherit; }
        .sidebar-footer form button:hover { background: rgba(239,68,68,0.2); color: #fca5a5; }

        /* MAIN */
        .main { margin-left: 240px; flex: 1; min-width: 0; }
        .topbar { background: #fff; border-bottom: 1px solid var(--gray-200); padding: 0 28px; height: 60px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 10; }
        .topbar-title { font-size: 16px; font-weight: 700; color: var(--gray-900); }
        .topbar-user { display: flex; align-items: center; gap: 10px; font-size: 13px; color: #374151; }
        .avatar { width: 34px; height: 34px; border-radius: 50%; background: var(--blue); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 700; }
        .content { padding: 28px; }

        /* ALERT */
        .alert { padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 13.5px; font-weight: 500; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .alert-danger  { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }

        /* CARD */
        .card { background: #fff; border-radius: 14px; border: 1px solid var(--gray-200); overflow: hidden; }
        .card-header { padding: 18px 24px; border-bottom: 1px solid var(--gray-200); display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .card-header h3 { font-size: 15px; font-weight: 700; color: var(--gray-900); }
        .card-body { padding: 24px; }

        /* TABLE */
        table { width: 100%; border-collapse: collapse; }
        thead th { background: var(--gray-50); padding: 10px 14px; text-align: left; font-size: 12px; font-weight: 700; color: var(--gray-500); text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid var(--gray-200); white-space: nowrap; }
        tbody td { padding: 12px 14px; border-bottom: 1px solid var(--gray-100); font-size: 13.5px; color: var(--gray-900); vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: var(--gray-50); }

        /* BUTTONS */
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; border: none; cursor: pointer; font-family: inherit; transition: opacity 0.2s, transform 0.1s; white-space: nowrap; }
        .btn:hover { opacity: 0.88; transform: translateY(-1px); }
        .btn-sm { padding: 6px 11px; font-size: 12px; }
        .btn-primary { background: var(--blue); color: #fff; }
        .btn-secondary { background: var(--gray-100); color: #374151; }
        .btn-warning { background: #fef3c7; color: #92400e; }
        .btn-danger { background: #fee2e2; color: #b91c1c; }

        /* BADGE */
        .badge { display: inline-block; padding: 3px 9px; border-radius: 20px; font-size: 11.5px; font-weight: 600; }
        .badge-success { background: #dcfce7; color: #15803d; }
        .badge-info    { background: #dbeafe; color: #1340b0; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger  { background: #fee2e2; color: #b91c1c; }
        .badge-gray    { background: var(--gray-100); color: var(--gray-500); }

        /* PROGRESS BAR */
        .prog-bar { height: 6px; background: var(--gray-200); border-radius: 99px; overflow: hidden; }
        .prog-fill { height: 100%; border-radius: 99px; transition: width 0.4s; }

        /* FORM */
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #374151; margin-bottom: 6px; }
        .form-group input[type=text],
        .form-group input[type=number],
        .form-group input[type=date],
        .form-group input[type=email],
        .form-group select,
        .form-group textarea { width: 100%; padding: 9px 12px; border: 1px solid var(--gray-200); border-radius: 8px; font-size: 13.5px; font-family: inherit; color: var(--gray-900); outline: none; transition: border-color 0.2s; background: #fff; }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus { border-color: var(--blue); box-shadow: 0 0 0 3px rgba(26,86,219,0.12); }
        .form-group textarea { min-height: 90px; resize: vertical; }
        .form-group input[type=file] { padding: 6px; background: var(--gray-50); cursor: pointer; }
        .form-hint { font-size: 12px; color: var(--gray-500); margin-top: 4px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        @media (max-width: 600px) { .form-row { grid-template-columns: 1fr; } }

        /* VALIDATION ERRORS */
        .error-list { background: #fee2e2; border: 1px solid #fecaca; border-radius: 10px; padding: 12px 16px; margin-bottom: 20px; }
        .error-list p { font-size: 13px; font-weight: 600; color: #b91c1c; margin-bottom: 6px; }
        .error-list ul { padding-left: 18px; }
        .error-list li { font-size: 12.5px; color: #b91c1c; }
    </style>
    @stack('styles')
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">
        <img src="{{ asset('images/Logo BPS.png') }}" alt="Logo">
        <span>Tim Statistik<br>Produksi Jambi</span>
    </div>
    <nav class="sidebar-nav">
        <div class="sidebar-label">Menu</div>
        <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>
            <i class="fas fa-home"></i> Dashboard
        </a>
        <a href="{{ route('admin.anggota') }}" @class(['active' => request()->routeIs('admin.anggota*')])>
            <i class="fas fa-users"></i> Anggota Tim
        </a>
        <a href="{{ route('admin.survei') }}" @class(['active' => request()->routeIs('admin.survei*')])>
            <i class="fas fa-clipboard-list"></i> Survei
        </a>
        <a href="{{ route('admin.kegiatan') }}" @class(['active' => request()->routeIs('admin.kegiatan*')])>
            <i class="fas fa-calendar-alt"></i> Kegiatan
        </a>
        <a href="{{ route('admin.publikasi') }}" @class(['active' => request()->routeIs('admin.publikasi*')])>
            <i class="fas fa-book"></i> Publikasi
        </a>
        <div class="sidebar-label">Website</div>
        <a href="/" target="_blank"><i class="fas fa-globe"></i> Lihat Website</a>
    </nav>
    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"><i class="fas fa-right-from-bracket"></i> Keluar</button>
        </form>
    </div>
</aside>

<div class="main">
    <div class="topbar">
        <div class="topbar-title">@yield('title', 'Admin')</div>
        <div class="topbar-user">
            <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            {{ Auth::user()->name }}
        </div>
    </div>
    <div class="content">
        @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger"><i class="fas fa-circle-exclamation"></i> {{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="error-list">
                <p><i class="fas fa-circle-exclamation"></i> Terdapat kesalahan:</p>
                <ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        @yield('content')
    </div>
</div>

@stack('scripts')
</body>
</html>