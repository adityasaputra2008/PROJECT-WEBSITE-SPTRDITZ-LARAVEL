<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Theme Settings | Admin SPTRDITZ COLLECTION</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        .settings-workspace { padding: 32px; color: #f4f4f4; }
        .settings-heading { display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; margin-bottom: 24px; flex-wrap: wrap; }
        .settings-kicker { display: block; margin-bottom: 8px; color: #999; font-size: 10px; font-weight: 700; letter-spacing: 2px; }
        .settings-heading h1 { margin: 0 0 8px; font-family: 'Space Grotesk', sans-serif; font-size: clamp(24px, 3vw, 34px); }
        .settings-heading p { margin: 0; color: #999; font-size: 13px; max-width: 620px; line-height: 1.6; }
        .settings-flash { margin-bottom: 20px; padding: 14px 18px; border-radius: 8px; border: 1px solid #2f5c3e; background: #13251a; color: #b5f5ca; font-size: 12px; }
        .settings-errors { margin-bottom: 20px; padding: 14px 18px; border-radius: 8px; border: 1px solid #693838; background: #291818; color: #ffc4c4; font-size: 12px; }
        .settings-panel { max-width: 1060px; padding: 26px; border: 1px solid #292929; border-radius: 14px; background: #131313; }
        .preset-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(270px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .preset-card { position: relative; display: flex; flex-direction: column; gap: 12px; padding: 16px; border-radius: 12px; border: 1px solid #2c2c2c; background: #0f0f11; cursor: pointer; transition: border-color .2s, transform .2s, background .2s; }
        .preset-card:hover { border-color: #555; transform: translateY(-2px); }
        .preset-card.is-selected { border-color: #82c3ff; background: #141923; box-shadow: 0 0 0 1px rgba(130, 195, 255, 0.35); }
        .preset-card input[type="radio"] { position: absolute; top: 14px; right: 14px; width: 16px; height: 16px; accent-color: #82c3ff; }
        .preset-swatch { width: 100%; height: 96px; border-radius: 8px; border: 1px solid rgba(255, 255, 255, 0.14); }
        .preset-title { margin: 0; font-size: 14px; font-weight: 700; color: #ffffff; }
        .preset-desc { margin: 0; font-size: 11px; line-height: 1.6; color: #9a9fa8; }
        .preset-badge { display: inline-block; align-self: flex-start; padding: 3px 9px; border-radius: 999px; font-size: 9px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; background: rgba(130, 195, 255, 0.16); color: #9ed0ff; border: 1px solid rgba(130, 195, 255, 0.4); }
        .settings-actions { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding-top: 20px; border-top: 1px solid #262626; flex-wrap: wrap; }
        .settings-preview-links { display: flex; gap: 10px; }
        .settings-link { display: inline-flex; align-items: center; min-height: 40px; padding: 0 14px; border-radius: 8px; border: 1px solid #353535; color: #ddd; font-size: 12px; text-decoration: none; }
        .settings-save { display: inline-flex; align-items: center; min-height: 42px; padding: 0 22px; border-radius: 8px; border: 1px solid #f0f0f0; background: #f0f0f0; color: #111; font-size: 12px; font-weight: 700; cursor: pointer; }
        .settings-save:hover { background: #d6d6d6; }
        @media (max-width: 700px) { .settings-workspace { padding: 20px 14px; } }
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
            <a href="{{ route('admin.looks.index') }}" class="nav-item"><span class="nav-icon">✦</span><span>Try the Look</span><span class="nav-arrow">↗</span></a>
            <div class="sidebar-section-label sidebar-section-spaced">SYSTEM</div>
            <a href="{{ route('admin.settings.edit') }}" class="nav-item active"><span class="nav-icon">⚙</span><span>Theme Settings</span><span class="nav-indicator"></span></a>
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
            <div class="breadcrumb"><span>SPTRDITZ</span><span class="breadcrumb-divider">/</span><strong>Theme Settings</strong></div>
            <div class="topbar-right">
                <span class="topbar-status"><span class="status-dot"></span>SYSTEM ONLINE</span>
                <div class="topbar-avatar">{{ $initial }}</div>
            </div>
        </header>

        <div class="admin-content">
            <section class="settings-workspace">
                <div class="settings-heading">
                    <div>
                        <span class="settings-kicker">SITE APPEARANCE / BACKGROUND PRESETS</span>
                        <h1>Pengaturan Preset Tema Background</h1>
                        <p>Pilih 1 dari 5 preset background untuk diterapkan secara dinamis ke halaman <strong>Home</strong> (termasuk Shader 3D Hero) dan <strong>Shop</strong>.</p>
                    </div>
                </div>

                @if (session('success'))
                    <div class="settings-flash">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="settings-errors">{{ $errors->first() }}</div>
                @endif

                <section class="settings-panel">
                    <form method="POST" action="{{ route('admin.settings.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="preset-grid">
                            @foreach ($presets as $key => $preset)
                                @php $isSelected = old('background_theme', $currentTheme) === $key; @endphp
                                <label class="preset-card {{ $isSelected ? 'is-selected' : '' }}">
                                    <input
                                        type="radio"
                                        name="background_theme"
                                        value="{{ $key }}"
                                        @checked($isSelected)
                                    >
                                    <div class="preset-swatch" style="background: {{ $preset['preview'] }};"></div>
                                    <h2 class="preset-title">{{ $preset['label'] }}</h2>
                                    <p class="preset-desc">{{ $preset['description'] }}</p>
                                    @if ($currentTheme === $key)
                                        <span class="preset-badge">Aktif Saat Ini</span>
                                    @endif
                                </label>
                            @endforeach
                        </div>

                        <div class="settings-actions">
                            <div class="settings-preview-links">
                                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="settings-link">Lihat Home ↗</a>
                                <a href="{{ route('shop') }}" target="_blank" rel="noopener noreferrer" class="settings-link">Lihat Shop ↗</a>
                            </div>
                            <button type="submit" class="settings-save">Simpan Preset Tema</button>
                        </div>
                    </form>
                </section>
            </section>
        </div>
    </main>
</div>

<script>
document.querySelectorAll('.preset-card input[type="radio"]').forEach((radio) => {
    radio.addEventListener('change', () => {
        document.querySelectorAll('.preset-card').forEach((card) => card.classList.remove('is-selected'));
        radio.closest('.preset-card')?.classList.add('is-selected');
    });
});
</script>
</body>
</html>