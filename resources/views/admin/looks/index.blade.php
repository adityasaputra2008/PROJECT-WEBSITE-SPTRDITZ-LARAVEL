<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Try the Look | Admin SPTRDITZ COLLECTION</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        .looks-workspace { padding: 32px; color: #f4f4f4; }
        .looks-heading { display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; margin-bottom: 24px; flex-wrap: wrap; }
        .looks-kicker { display: block; margin-bottom: 8px; color: #999; font-size: 10px; font-weight: 700; letter-spacing: 2px; }
        .looks-heading h1 { margin: 0 0 8px; font-family: 'Space Grotesk', sans-serif; font-size: clamp(24px, 3vw, 34px); }
        .looks-heading p { margin: 0; color: #999; font-size: 13px; }
        .looks-btn-primary { display: inline-flex; align-items: center; min-height: 42px; padding: 0 18px; border-radius: 8px; background: #f0f0f0; color: #111; font-size: 12px; font-weight: 700; text-decoration: none; }
        .looks-btn-primary:hover { background: #d6d6d6; }
        .looks-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin-bottom: 24px; }
        .looks-stat-card { padding: 18px 20px; border: 1px solid #292929; border-radius: 12px; background: #141414; }
        .looks-stat-card span { display: block; font-size: 10px; letter-spacing: 1.5px; color: #888; margin-bottom: 6px; text-transform: uppercase; }
        .looks-stat-card strong { font-size: 24px; color: #fff; }
        .looks-flash { margin-bottom: 20px; padding: 14px 18px; border-radius: 8px; border: 1px solid #2f5c3e; background: #13251a; color: #b5f5ca; font-size: 12px; }
        .looks-panel { border: 1px solid #292929; border-radius: 14px; background: #131313; overflow: hidden; }
        .looks-toolbar { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 18px 20px; border-bottom: 1px solid #252525; flex-wrap: wrap; }
        .looks-search { display: flex; gap: 8px; flex: 1; max-width: 380px; }
        .looks-search input { flex: 1; padding: 10px 12px; border: 1px solid #333; border-radius: 8px; background: #0e0e0e; color: #f4f4f4; font-size: 12px; }
        .looks-search button { padding: 0 14px; border: 1px solid #3a3a3a; border-radius: 8px; background: #1c1c1c; color: #eee; font-size: 12px; cursor: pointer; }
        .looks-table-wrap { overflow-x: auto; }
        .looks-table { width: 100%; border-collapse: collapse; font-size: 12px; }
        .looks-table th, .looks-table td { padding: 14px 18px; text-align: left; border-bottom: 1px solid #222; vertical-align: middle; }
        .looks-table th { color: #888; font-size: 10px; letter-spacing: 1.5px; text-transform: uppercase; background: #101010; }
        .look-thumb { width: 52px; height: 64px; object-fit: cover; border-radius: 6px; border: 1px solid #2e2e2e; background: #1a1a1a; }
        .look-badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 10px; font-weight: 700; text-transform: uppercase; }
        .look-badge.active { background: rgba(46, 184, 114, 0.16); color: #7ef0b5; border: 1px solid rgba(46, 184, 114, 0.4); }
        .look-badge.inactive { background: rgba(255, 118, 118, 0.14); color: #ff9c9c; border: 1px solid rgba(255, 118, 118, 0.35); }
        .look-actions { display: flex; gap: 8px; }
        .look-action-btn { padding: 7px 12px; border-radius: 6px; border: 1px solid #353535; background: transparent; color: #eee; font-size: 11px; text-decoration: none; cursor: pointer; }
        .look-action-btn.delete { border-color: #633; color: #ff9e9e; }
        @media (max-width: 720px) { .looks-stats { grid-template-columns: 1fr; } .looks-workspace { padding: 20px 14px; } }
    </style>
</head>
<body class="admin-body">
@php
    $owner = auth()->user();
    $ownerName = $owner->name ?? 'Owner';
    $initial = strtoupper(substr($ownerName, 0, 1));
@endphp

<div class="admin-layout">
    <aside class="admin-sidebar">
        <a href="{{ route('admin.dashboard') }}" class="admin-brand">
            <span class="brand-symbol"><img src="{{ asset('assets/images/sptrditz-emblem.png') }}" alt="SPTRDITZ"></span>
            <span class="brand-copy"><strong>SPTRDITZ</strong><small>COLLECTION</small></span>
        </a>
        <div class="sidebar-section-label">WORKSPACE</div>
        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}" class="nav-item"><span class="nav-icon">◆</span><span>Dashboard</span><span class="nav-arrow">↗</span></a>
            <a href="{{ route('admin.products.index') }}" class="nav-item"><span class="nav-icon">▦</span><span>Products</span><span class="nav-arrow">↗</span></a>
            <a href="{{ route('admin.looks.index') }}" class="nav-item active"><span class="nav-icon">◈</span><span>Try the Look</span><span class="nav-indicator"></span></a>
        </nav>
        <div class="sidebar-bottom">
            <div class="sidebar-owner">
                <div class="owner-avatar">{{ $initial }}</div>
                <div class="owner-details"><strong>{{ $ownerName }}</strong><small>OWNER ACCESS</small></div>
                <form action="{{ route('admin.logout') }}" method="POST">@csrf<button class="logout-button" type="submit" aria-label="Sign out">↗</button></form>
            </div>
        </div>
    </aside>

    <main class="admin-main">
        <header class="topbar">
            <div class="breadcrumb"><span>SPTRDITZ</span><span class="breadcrumb-divider">/</span><strong>Try the Look</strong></div>
            <div class="topbar-right">
                <span class="topbar-status"><span class="status-dot"></span>SYSTEM ONLINE</span>
                <div class="topbar-avatar">{{ $initial }}</div>
            </div>
        </header>

        <div class="admin-content">
            <section class="looks-workspace">
                <div class="looks-heading">
                    <div>
                        <span class="looks-kicker">OUTFIT BUNDLING / TRY THE LOOK</span>
                        <h1>Try the Look Outfits</h1>
                        <p>Kelola bundling outfit full-body dan hubungkan beberapa produk SPTRDITZ dalam satu look.</p>
                    </div>
                    <a href="{{ route('admin.looks.create') }}" class="looks-btn-primary">+ Tambah Look Baru</a>
                </div>

                @if (session('success'))
                    <div class="looks-flash">{{ session('success') }}</div>
                @endif

                <div class="looks-stats">
                    <div class="looks-stat-card"><span>Total Looks</span><strong>{{ $totalLooks }}</strong></div>
                    <div class="looks-stat-card"><span>Looks Aktif</span><strong>{{ $activeLooks }}</strong></div>
                    <div class="looks-stat-card"><span>Looks Nonaktif</span><strong>{{ $inactiveLooks }}</strong></div>
                </div>

                <div class="looks-panel">
                    <div class="looks-toolbar">
                        <form class="looks-search" method="GET" action="{{ route('admin.looks.index') }}">
                            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau slug look...">
                            <button type="submit">Cari</button>
                        </form>
                    </div>

                    <div class="looks-table-wrap">
                        <table class="looks-table">
                            <thead>
                                <tr>
                                    <th>Model</th>
                                    <th>Nama Look</th>
                                    <th>Produk Bundling</th>
                                    <th>Total Bundling</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($looks as $look)
                                    <tr>
                                        <td>
                                            @if ($look->model_image_url)
                                                <img class="look-thumb" src="{{ $look->model_image_url }}" alt="{{ $look->name }}">
                                            @else
                                                <div class="look-thumb"></div>
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ $look->name }}</strong><br>
                                            <small style="color:#888;">{{ $look->slug }}</small>
                                        </td>
                                        <td>{{ $look->products->count() }} produk</td>
                                        <td>Rp{{ number_format($look->bundle_total, 0, ',', '.') }}</td>
                                        <td>
                                            <span class="look-badge {{ $look->is_active ? 'active' : 'inactive' }}">
                                                {{ $look->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="look-actions">
                                                <a href="{{ route('admin.looks.edit', $look) }}" class="look-action-btn">Edit</a>
                                                <form action="{{ route('admin.looks.destroy', $look) }}" method="POST" onsubmit="return confirm('Hapus look ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="look-action-btn delete">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" style="text-align:center;color:#888;padding:32px;">
                                            Belum ada Look bundling outfit. Klik "+ Tambah Look Baru" untuk membuat.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($looks->hasPages())
                    <div style="margin-top:20px;">{{ $looks->links() }}</div>
                @endif
            </section>
        </div>
    </main>
</div>
</body>
</html>