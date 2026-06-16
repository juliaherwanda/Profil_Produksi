<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Publikasi - Tim Statistik Produksi Provinsi Jambi</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --blue: #1a56db; --blue-dark: #1340b0; --blue-light: #e8f0fe;
            --gray-50: #f9fafb; --gray-100: #f3f4f6; --gray-200: #e5e7eb;
            --gray-400: #9ca3af; --gray-500: #6b7280;
            --gray-800: #1f2937; --gray-900: #111827;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; color: var(--gray-800); background: var(--gray-50); }

        .navbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            background: rgba(255,255,255,0.97); backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--gray-200);
            padding: 0 2rem; height: 64px;
            display: flex; align-items: center; justify-content: space-between;
            transition: all 0.3s;
        }
        .navbar.scrolled { background: var(--blue); box-shadow: 0 4px 20px rgba(26,86,219,0.3); border-bottom-color: transparent; }
        .navbar.scrolled .brand-text { color: #fff; }
        .navbar.scrolled .navbar-nav a { color: rgba(255,255,255,0.85); }
        .navbar.scrolled .navbar-nav a:hover, .navbar.scrolled .navbar-nav a.active { color: #fff; }
        .navbar-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .brand-text { font-size: 13px; font-weight: 700; color: var(--gray-900); }
        .navbar-nav { display: flex; list-style: none; gap: 4px; }
        .navbar-nav a { text-decoration: none; color: var(--gray-800); font-size: 14px; font-weight: 500; padding: 6px 16px; border-radius: 6px; transition: color 0.2s; }
        .navbar-nav a:hover { color: var(--blue); }
        .navbar-nav a.active { color: var(--blue); border-bottom: 2px solid var(--blue); border-radius: 0; }

        .page-hero {
            margin-top: 64px;
            background: linear-gradient(135deg, #0e2554 0%, #1a56db 60%, #2563eb 100%);
            padding: 3rem 5%;
        }
        .page-hero h1 { font-size: 2rem; font-weight: 800; color: #fff; margin-bottom: 6px; }
        .page-hero p { font-size: 14px; color: rgba(255,255,255,0.75); }

        .content { padding: 3rem 5%; }

        .filter-bar { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 2rem; }
        .filter-btn {
            padding: 7px 16px; border-radius: 20px; border: 1px solid var(--gray-200);
            background: #fff; color: var(--gray-500); font-size: 13px; font-weight: 600;
            cursor: pointer; transition: all 0.2s; font-family: inherit;
        }
        .filter-btn:hover, .filter-btn.active { background: var(--blue); color: #fff; border-color: var(--blue); }

        .publikasi-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }

        .publikasi-card {
            border-radius: 14px; overflow: hidden; background: #fff;
            box-shadow: 0 1px 4px rgba(0,0,0,0.07); border: 1px solid var(--gray-200);
            display: flex; transition: transform 0.2s, box-shadow 0.2s;
        }
        .publikasi-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(0,0,0,0.1); }
        .publikasi-cover {
            width: 140px; flex-shrink: 0;
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            display: flex; align-items: center; justify-content: center; font-size: 48px;
        }
        .publikasi-cover img { width: 140px; height: 100%; object-fit: cover; }
        .publikasi-body { padding: 18px 20px; display: flex; flex-direction: column; justify-content: center; }
        .publikasi-tag { display: inline-block; background: var(--blue-light); color: var(--blue); font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 20px; margin-bottom: 8px; width: fit-content; }
        .publikasi-title { font-size: 14px; font-weight: 700; color: var(--gray-900); line-height: 1.5; margin-bottom: 8px; }
        .publikasi-meta { font-size: 12px; color: var(--gray-400); display: flex; align-items: center; gap: 6px; }
        .btn-download {
            display: inline-flex; align-items: center; gap: 6px;
            background: var(--blue); color: #fff;
            padding: 7px 14px; border-radius: 7px; font-size: 12px; font-weight: 600;
            text-decoration: none; margin-top: 12px; width: fit-content; transition: background 0.2s;
        }
        .btn-download:hover { background: var(--blue-dark); }

        .empty { text-align: center; padding: 4rem; color: var(--gray-400); }
        .empty i { font-size: 48px; margin-bottom: 12px; display: block; }

        .footer { background: #111827; color: #9ca3af; padding: 2rem 5%; text-align: center; font-size: 13px; }

        @media (max-width: 768px) {
            .publikasi-grid { grid-template-columns: 1fr; }
            .navbar-nav { display: none; }
        }
    </style>
</head>
<body>

<nav class="navbar" id="navbar">
    <a href="/" class="navbar-brand">
        <img src="{{ asset('images/Logo BPS.png') }}" alt="Logo BPS" style="height:42px;width:auto;">
        <span class="brand-text">BPS PROVINSI JAMBI</span>
    </a>
    <ul class="navbar-nav">
        <li><a href="/">Home</a></li>
        <li><a href="/dashboard">Dashboard</a></li>
        <li><a href="/kegiatan">Kegiatan</a></li>
        <li><a href="/tentang">Tentang</a></li>
        <li><a href="/publikasi" class="active">Publikasi</a></li>
    </ul>
</nav>

<div class="page-hero">
    <h1>Publikasi Tim Statistik Produksi</h1>
    <p>Kumpulan laporan, buletin, dan statistik dari Tim Statistik Produksi BPS Provinsi Jambi</p>
</div>

<div class="content">
    <!-- Filter Kategori -->
    <div class="filter-bar">
        <button class="filter-btn active" onclick="filterKategori(this, '')">Semua</button>
        @foreach($publikasi->pluck('kategori')->unique() as $kat)
        <button class="filter-btn" onclick="filterKategori(this, '{{ $kat }}')">{{ $kat }}</button>
        @endforeach
    </div>

    <div class="publikasi-grid" id="publikasiGrid">
        @forelse($publikasi as $p)
        <div class="publikasi-card" data-kategori="{{ $p->kategori }}">
            <div class="publikasi-cover">
                @if($p->cover)
                    <img src="{{ asset('images/publikasi/'.$p->cover) }}" alt="{{ $p->judul }}">
                @else
                    📗
                @endif
            </div>
            <div class="publikasi-body">
                <span class="publikasi-tag">{{ $p->kategori }}</span>
                <h3 class="publikasi-title">{{ $p->judul }}</h3>
                <p class="publikasi-meta">
                    <i class="far fa-calendar-alt"></i> {{ $p->tahun }}
                    @if($p->file_pdf) &nbsp;·&nbsp; <i class="fas fa-file-pdf"></i> PDF @endif
                </p>
                @if($p->file_pdf)
                <a href="{{ asset('files/publikasi/'.$p->file_pdf) }}" target="_blank" class="btn-download">
                    <i class="fas fa-download" style="font-size:11px"></i> Unduh
                </a>
                @endif
            </div>
        </div>
        @empty
        <div class="empty" style="grid-column:span 2;">
            <i class="fas fa-book-open"></i>
            Belum ada publikasi.
        </div>
        @endforelse
    </div>
</div>

<footer class="footer">
    © {{ date('Y') }} Tim Statistik Produksi BPS Provinsi Jambi.
</footer>

<script>
function filterKategori(btn, kategori) {
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.publikasi-card').forEach(card => {
        if (!kategori || card.dataset.kategori === kategori) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}

window.addEventListener('scroll', () => {
    document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 50);
});
</script>
</body>
</html>