<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Look | Admin SPTRDITZ COLLECTION</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        .look-workspace { padding: 32px; color: #f4f4f4; }
        .look-heading { display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; margin-bottom: 24px; flex-wrap: wrap; }
        .look-heading h1 { margin: 0 0 8px; font-family: 'Space Grotesk', sans-serif; font-size: clamp(24px, 3vw, 32px); }
        .look-heading p { margin: 0; color: #999; font-size: 13px; }
        .look-back { display: inline-flex; align-items: center; min-height: 40px; padding: 0 14px; border: 1px solid #343434; border-radius: 8px; color: #eee; font-size: 12px; text-decoration: none; }
        .look-panel { max-width: 1020px; padding: 26px; border: 1px solid #292929; border-radius: 14px; background: #131313; }
        .look-errors { margin-bottom: 18px; padding: 14px 16px; border: 1px solid #693838; border-radius: 8px; background: #291818; color: #ffc4c4; font-size: 12px; }
        .look-form { display: grid; gap: 22px; }
        .look-grid { display: grid; gap: 18px; }
        .look-field label { display: block; margin-bottom: 8px; font-size: 12px; font-weight: 600; color: #dedede; }
        .look-field label span { color: #858585; font-weight: 400; }
        .look-field input:not([type="file"]):not([type="checkbox"]), .look-field textarea { width: 100%; box-sizing: border-box; padding: 12px 14px; border: 1px solid #353535; border-radius: 8px; background: #0f0f0f; color: #f5f5f5; font-size: 12px; }
        .look-field textarea { min-height: 110px; resize: vertical; }
        .look-field input[type="file"] { width: 100%; box-sizing: border-box; padding: 12px; border: 1px dashed #444; border-radius: 8px; background: #0f0f0f; color: #aaa; font-size: 11px; }
        .look-hint { display: block; margin-top: 6px; color: #777; font-size: 11px; }
        .look-error { display: block; margin-top: 6px; color: #ff9292; font-size: 11px; }
        .look-current-img { display: flex; align-items: center; gap: 14px; margin-bottom: 12px; padding: 12px; border: 1px solid #2e2e2e; border-radius: 8px; background: #0f0f0f; }
        .look-current-img img { width: 72px; height: 90px; object-fit: cover; border-radius: 6px; }
        .look-current-img p { margin: 4px 0 0; font-size: 11px; color: #888; }
        .look-products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 10px; max-height: 360px; overflow-y: auto; padding: 12px; border: 1px solid #2a2a2a; border-radius: 10px; background: #0c0c0c; }
        .look-product-pick { display: flex !important; align-items: center; gap: 10px; margin: 0 !important; padding: 10px; border: 1px solid #262626; border-radius: 8px; background: #141414; cursor: pointer; }
        .look-product-pick img { width: 42px; height: 50px; object-fit: contain; border-radius: 4px; background: #0d0d0d; flex-shrink: 0; }
        .look-product-pick-meta strong { display: block; font-size: 11px; color: #f2f2f2; line-height: 1.35; }
        .look-product-pick-meta span { font-size: 10px; color: #9ab3d5; }
        .look-checkbox { display: flex; align-items: flex-start; gap: 12px; padding: 14px; border: 1px solid #2f2f2f; border-radius: 8px; background: #101010; }
        .look-checkbox strong { display: block; font-size: 12px; color: #eee; }
        .look-checkbox small { display: block; font-size: 11px; color: #888; }
        .look-actions { display: flex; justify-content: flex-end; gap: 10px; padding-top: 18px; border-top: 1px solid #262626; }
        .look-btn { display: inline-flex; align-items: center; justify-content: center; min-height: 42px; padding: 0 18px; border-radius: 8px; font-size: 12px; font-weight: 600; text-decoration: none; cursor: pointer; }
        .look-btn.cancel { border: 1px solid #3a3a3a; background: transparent; color: #ccc; }
        .look-btn.save { border: 1px solid #f0f0f0; background: #f0f0f0; color: #111; }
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
    </aside>

    <main class="admin-main">
        <header class="topbar">
            <div class="breadcrumb"><span>SPTRDITZ</span><span class="breadcrumb-divider">/</span><strong>Edit Look</strong></div>
            <div class="topbar-right">
                <span class="topbar-status"><span class="status-dot"></span>SYSTEM ONLINE</span>
                <div class="topbar-avatar">{{ $initial }}</div>
            </div>
        </header>

        <div class="admin-content">
            <section class="look-workspace">
                <div class="look-heading">
                    <div>
                        <h1>Edit Look</h1>
                        <p>Perbarui foto model, deskripsi, atau daftar produk dalam bundling outfit ini.</p>
                    </div>
                    <a href="{{ route('admin.looks.index') }}" class="look-back">← Kembali ke Try the Look</a>
                </div>

                @if ($errors->any())
                    <div class="look-errors">
                        <strong>Periksa kembali data Look:</strong>
                        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif

                <section class="look-panel">
                    <form class="look-form" method="POST" action="{{ route('admin.looks.update', $look) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        @include('admin.looks._form')
                        <div class="look-actions">
                            <a href="{{ route('admin.looks.index') }}" class="look-btn cancel">Batal</a>
                            <button type="submit" class="look-btn save">Simpan Perubahan</button>
                        </div>
                    </form>
                </section>
            </section>
        </div>
    </main>
</div>
</body>
</html>