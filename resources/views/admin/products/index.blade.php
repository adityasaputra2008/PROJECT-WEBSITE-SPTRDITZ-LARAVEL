<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk - SPTRDITZ COLLECTION</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    <style>
        .products-workspace { padding-bottom: 35px; }
        .products-heading { display:flex; justify-content:space-between; align-items:flex-end; gap:20px; margin-bottom:28px; }
        .products-heading h1 { margin:7px 0 9px; color:#fff; font-size:clamp(27px,3vw,36px); letter-spacing:-1px; }
        .products-heading p { margin:0; color:#999; font-size:13px; }
        .products-kicker { color:#999; font-size:10px; letter-spacing:2px; font-weight:700; }
        .products-stats { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:15px; margin-bottom:25px; }
        .products-stat { background:#111; border:1px solid #292929; border-radius:12px; padding:21px; }
        .products-stat span { display:block; color:#999; font-size:12px; }
        .products-stat strong { display:block; color:#fff; font-size:30px; margin:13px 0 7px; }
        .products-stat small { color:#777; font-size:11px; }
        .products-panel { background:#101010; border:1px solid #292929; border-radius:13px; overflow:hidden; }
        .products-panel-heading { padding:23px 24px 18px; }
        .products-panel-heading h2 { color:#fff; font-size:17px; margin:0 0 7px; }
        .products-panel-heading p { color:#888; font-size:12px; margin:0; }
        .products-search { display:flex; gap:10px; padding:0 24px 22px; }
        .products-search input { flex:1; min-width:0; background:#080808; color:#fff; border:1px solid #303030; border-radius:7px; padding:12px 14px; outline:none; }
        .products-search input:focus { border-color:#888; }
        .products-search button { border:0; border-radius:7px; padding:0 19px; background:#f0f0f0; color:#111; font-weight:700; cursor:pointer; }
        .products-reset { display:flex; align-items:center; color:#bbb; font-size:12px; text-decoration:none; }
        .products-table-wrap { overflow-x:auto; }
        .products-table { width:100%; border-collapse:collapse; white-space:nowrap; }
        .products-table th { background:#171717; color:#888; text-align:left; padding:15px 22px; font-size:10px; letter-spacing:1px; text-transform:uppercase; }
        .products-table td { padding:16px 22px; border-top:1px solid #252525; color:#ccc; font-size:12px; }
        .products-identity { display:flex; align-items:center; gap:12px; min-width:210px; }
        .products-thumb { width:43px; height:49px; border:1px solid #333; border-radius:5px; object-fit:cover; }
        .products-placeholder { display:grid; place-items:center; background:#202020; color:#ddd; font-weight:800; }
        .products-identity strong,.products-identity small { display:block; }
        .products-identity strong { color:#f5f5f5; margin-bottom:5px; }
        .products-identity small { color:#777; font-size:10px; }
        .products-price { color:#fff !important; font-weight:700; }
        .products-status { display:inline-block; padding:5px 10px; border:1px solid #34523c; border-radius:20px; color:#a7d8b2; background:#152019; font-size:10px; }
        .products-status.inactive { color:#bbb; background:#242424; border-color:#414141; }
        .products-stock-low { color:#ffbf76; }
        .products-empty { text-align:center; padding:45px 20px !important; white-space:normal; }
        .products-empty strong { display:block; color:#eee; margin-bottom:8px; }
        .products-empty p { color:#888; margin:0 0 12px; }
        .products-empty a { color:#eee; }
        .products-pagination { padding:18px 24px; border-top:1px solid #252525; }
        .products-footer-note { text-align:right; color:#666; font-size:9px; letter-spacing:1.5px; margin-top:22px; }
        @media(max-width:1100px) { .products-stats { grid-template-columns:repeat(2,minmax(0,1fr)); } }
        @media(max-width:600px) {
            .products-heading { align-items:flex-start; }
            .products-stats { gap:10px; }
            .products-stat { padding:15px; }
            .products-stat strong { font-size:24px; }
            .products-search { flex-wrap:wrap; padding:0 15px 18px; }
            .products-search input { flex-basis:100%; }
            .products-search button { min-height:40px; }
            .products-panel-heading { padding:20px 15px 15px; }
            .products-table th,.products-table td { padding-left:15px; padding-right:15px; }
        }

        /* PRODUCT PAGE LAYOUT FIX */
        .admin-layout {
            min-height: 100vh;
        }

        .admin-main {
            min-width: 0;
        }

        .admin-sidebar .brand-symbol {
            width: 48px;
            height: 48px;
            flex: 0 0 48px;
        }

        .admin-sidebar .brand-symbol img {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        .admin-sidebar .admin-brand {
            min-height: 76px;
            align-items: center;
            gap: 12px;
            padding: 0 6px 22px;
        }

        .admin-sidebar .brand-copy {
            min-width: 0;
        }

        .admin-topbar {
            position: sticky;
            z-index: 10;
            top: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px 24px;
            min-height: 76px;
            padding: 16px 32px;
            border-bottom: 1px solid var(--admin-border);
            background: rgba(9, 9, 9, .96);
            backdrop-filter: blur(16px);
        }

        .topbar-label {
            display: block;
            margin-bottom: 5px;
            color: #999;
            font-size: 10px;
            letter-spacing: 1.3px;
        }

        .topbar-title {
            color: #f4f4f4;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 16px;
            font-weight: 600;
        }

        .admin-content {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            padding: 32px;
        }

        .products-heading {
            align-items: flex-start;
            margin-bottom: 26px;
        }

        .products-heading h1 {
            font-family: 'Space Grotesk', sans-serif;
            line-height: 1.2;
        }

        .products-heading p {
            line-height: 1.7;
        }

        .products-stats {
            gap: 14px;
        }

        .products-stat {
            min-width: 0;
        }

        .products-panel-heading h2 {
            font-family: 'Space Grotesk', sans-serif;
        }

        .products-search {
            align-items: stretch;
        }

        .products-search input {
            min-height: 46px;
            font-size: 13px;
        }

        .products-search button {
            min-height: 46px;
            white-space: nowrap;
        }

        .products-identity {
            min-width: 230px;
        }

        .products-identity > div:last-child {
            min-width: 0;
        }

        .products-identity strong {
            line-height: 1.5;
            white-space: normal;
        }

        .products-identity small {
            overflow-wrap: anywhere;
        }

        .products-thumb {
            flex: 0 0 43px;
            background: #202020;
        }

        .admin-sidebar .admin-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            padding: 14px 0;
            border-top: 1px solid #252525;
        }

        .admin-sidebar .profile-avatar {
            display: grid;
            place-items: center;
            flex: 0 0 34px;
            width: 34px;
            height: 34px;
            border: 1px solid #444;
            border-radius: 50%;
            background: #202020;
            color: #eee;
            font-weight: 700;
        }

        .admin-sidebar .profile-info {
            display: flex;
            flex: 1;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
        }

        .admin-sidebar .profile-info strong,
        .admin-sidebar .profile-info span {
            display: block;
            overflow: hidden;
            max-width: 100%;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .admin-sidebar .profile-info strong {
            color: #eee;
            font-size: 11px;
        }

        .admin-sidebar .profile-info span {
            color: #858585;
            font-size: 10px;
        }

        .admin-sidebar .sidebar-bottom form {
            margin: 0;
        }

        .admin-sidebar .logout-button {
            display: block;
            width: 100%;
            height: auto;
            min-height: 36px;
            padding: 8px 10px;
            text-align: center;
            font-size: 11px;
        }

        .products-footer-note {
            line-height: 1.7;
        }

        @media (max-width: 1100px) {
            .admin-content {
                padding: 26px;
            }

            .products-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 760px) {
            .admin-topbar {
                position: relative;
                padding: 16px 18px;
            }

            .admin-content {
                padding: 22px 15px;
            }

            .admin-sidebar .admin-brand {
                padding-bottom: 15px;
            }

            .products-heading h1 {
                font-size: 28px;
            }

            .products-footer-note {
                text-align: left;
            }
        }

        @media (max-width: 420px) {
            .products-stats {
                grid-template-columns: 1fr;
            }

            .products-search button {
                flex: 1;
            }
        }
    </style>
</head>
<body class="admin-body">

@php
    $owner = auth()->user();
    $ownerName = $owner->name ?? 'Owner';
    $ownerEmail = $owner->email ?? '';
    $initial = strtoupper(substr($ownerName, 0, 1));
@endphp

<div class="admin-layout">
    <aside class="admin-sidebar">
        <a href="{{ route('admin.dashboard') }}" class="admin-brand">
            <span class="brand-symbol">
                <img src="{{ asset('assets/images/sptrditz-emblem.png') }}" alt="SPTRDITZ Emblem">
            </span>
            <span class="brand-copy">
                <strong>SPTRDITZ</strong>
                <small>COLLECTION</small>
            </span>
        </a>

        <div class="sidebar-section-label">WORKSPACE</div>
        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}" class="nav-item">
                <span class="nav-icon">◆</span>
                <span>Dashboard</span>
                <span class="nav-arrow">↗</span>
            </a>
            <a href="{{ route('admin.products.index') }}" class="nav-item active">
                <span class="nav-icon">▦</span>
                <span>Products</span>
                <span class="nav-indicator"></span>
            </a>
            <a href="{{ route('admin.looks.index') }}" class="nav-item">
                <span class="nav-icon">✦</span>
                <span>Try the Look</span>
                <span class="nav-arrow">↗</span>
            </a>

            <a href="{{ route('admin.dashboard') }}#content" class="nav-item">
                <span class="nav-icon">◈</span>
                <span>Website Content</span>
                <span class="nav-arrow">↗</span>
            </a>
            <div class="sidebar-section-label sidebar-section-spaced">SYSTEM</div>
            <a href="{{ route('admin.dashboard') }}#settings" class="nav-item">
                <span class="nav-icon">⚙</span>
                <span>Settings</span>
                <span class="nav-arrow">↗</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            <div class="admin-profile">
                <div class="profile-avatar">{{ $initial }}</div>
                <div class="profile-info">
                    <strong>{{ $ownerName }}</strong>
                    <span>{{ $ownerEmail }}</span>
                </div>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="logout-button">Sign out</button>
            </form>
        </div>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <div>
                <span class="topbar-label">SPTRDITZ / WORKSPACE</span>
                <div class="topbar-title">Product Management</div>
            </div>
            <span class="activity-live"><span class="status-dot"></span> OWNER ACCESS</span>
        </header>

        <div class="admin-content products-workspace">
            <div class="products-heading">
                <div>
                    <span class="products-kicker">CATALOG / INVENTORY</span>
                    <h1>Manajemen Produk</h1>
                    <p>Kelola katalog, harga, stok, dan status produk SPTRDITZ.</p>
                </div>
            </div>

            <section class="products-stats">
                <article class="products-stat">
                    <span>Total Produk</span>
                    <strong>{{ $totalProducts }}</strong>
                    <small>Semua produk tersimpan</small>
                </article>
                <article class="products-stat">
                    <span>Produk Aktif</span>
                    <strong>{{ $activeProducts }}</strong>
                    <small>Tampil di katalog publik</small>
                </article>
                <article class="products-stat">
                    <span>Produk Nonaktif</span>
                    <strong>{{ $inactiveProducts }}</strong>
                    <small>Tidak tampil di katalog</small>
                </article>
                <article class="products-stat">
                    <span>Stok Menipis</span>
                    <strong>{{ $lowStockProducts }}</strong>
                    <small>Stok lima atau kurang</small>
                </article>
            </section>

            <section class="products-panel">
                <div class="products-panel-heading">
                    <h2>Semua Produk</h2>
                    <p>Daftar produk yang tersimpan di database.</p>
                </div>

                <form class="products-search" method="GET" action="{{ route('admin.products.index') }}">
                    <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama, kategori, atau slug produk...">
                    <button type="submit">Cari Produk</button>
                    @if ($search !== '')
                        <a class="products-reset" href="{{ route('admin.products.index') }}">Reset</a>
                    @endif
                </form>

                <div class="products-table-wrap">
                    <table class="products-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td>
                                        <div class="products-identity">

                                                @if ($product->image_url)
                                                    <img
                                                        class="products-thumb"
                                                        src="{{ $product->image_url }}"
                                                        alt="{{ $product->name }}"
                                                        loading="lazy"
                                                    >
                                                @else
                                                    <div class="products-thumb products-placeholder">SD</div>
                                                @endif
                                                <div>
                                                <strong>{{ $product->name }}</strong>
                                                <small>{{ $product->slug }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $product->category ?: '—' }}</td>
                                    <td class="products-price">Rp{{ number_format((float) $product->price, 0, ',', '.') }}</td>
                                    <td><span class="{{ $product->stock <= 5 ? 'products-stock-low' : '' }}">{{ $product->stock }}</span></td>
                                    <td>
                                        @if ($product->is_active)
                                            <span class="products-status">Aktif</span>
                                        @else
                                            <span class="products-status inactive">Nonaktif</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="products-empty">
                                        <strong>{{ $search !== '' ? 'Produk tidak ditemukan' : 'Belum ada produk' }}</strong>
                                        <p>{{ $search !== '' ? 'Coba kata kunci lain.' : 'Produk yang tersimpan akan muncul di halaman ini.' }}</p>
                                        @if ($search !== '')
                                            <a href="{{ route('admin.products.index') }}">Tampilkan semua produk</a>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($products->hasPages())
                    <div class="products-pagination">
                        {{ $products->links() }}
                    </div>
                @endif
            </section>

            <footer class="admin-footer">
                <span>&copy; {{ date('Y') }} SPTRDITZ COLLECTION</span>
                <span>DESIGNED WITH INTENTION</span>
            </footer>
        </div>
    </main>
</div>
</body>
</html>