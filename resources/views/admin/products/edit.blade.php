<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | SPTRDITZ COLLECTION</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">

    <style>
        .create-workspace {
            padding: 32px;
            color: #f4f4f4;
        }

        .create-heading {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 28px;
        }

        .create-kicker {
            display: block;
            margin-bottom: 9px;
            color: #999;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .create-heading h1 {
            margin: 0 0 8px;
            font-family: 'Space Grotesk', sans-serif;
            font-size: clamp(25px, 3vw, 34px);
            letter-spacing: -1px;
            line-height: 1.2;
        }

        .create-heading p {
            margin: 0;
            color: #999;
            font-size: 13px;
            line-height: 1.7;
        }

        .create-back {
            display: inline-flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0 16px;
            border: 1px solid #343434;
            border-radius: 8px;
            color: #eee;
            font-size: 12px;
            text-decoration: none;
            white-space: nowrap;
            transition: background .2s, border-color .2s;
        }

        .create-back:hover {
            border-color: #555;
            background: #1b1b1b;
        }

        .create-panel {
            width: 100%;
            max-width: 1050px;
            padding: 28px;
            border: 1px solid #292929;
            border-radius: 14px;
            background: linear-gradient(145deg, #171717, #111);
        }

        .create-panel-heading {
            margin-bottom: 26px;
            padding-bottom: 20px;
            border-bottom: 1px solid #2b2b2b;
        }

        .create-panel-heading h2 {
            margin: 0 0 7px;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 16px;
            font-weight: 600;
        }

        .create-panel-heading p {
            margin: 0;
            color: #888;
            font-size: 12px;
            line-height: 1.6;
        }

        .create-errors {
            margin-bottom: 22px;
            padding: 15px 18px;
            border: 1px solid #693838;
            border-radius: 8px;
            background: #291818;
            color: #ffc4c4;
            font-size: 12px;
        }

        .create-errors ul {
            margin: 8px 0 0;
            padding-left: 18px;
        }

        .create-form {
            display: grid;
            gap: 24px;
        }

        .create-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .create-field {
            min-width: 0;
        }

        .create-field.full {
            grid-column: 1 / -1;
        }

        .create-field label {
            display: block;
            margin-bottom: 9px;
            color: #dedede;
            font-size: 12px;
            font-weight: 600;
        }

        .create-field label span {
            color: #858585;
            font-weight: 400;
        }

        .create-field input:not([type="file"]),
        .create-field select,
        .create-field textarea {
            display: block;
            width: 100%;
            box-sizing: border-box;
            padding: 13px 14px;
            border: 1px solid #353535;
            border-radius: 8px;
            outline: none;
            background: #101010;
            color: #f5f5f5;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            line-height: 1.5;
            transition: border-color .2s, background .2s;
        }

        .create-field input::placeholder,
        .create-field textarea::placeholder {
            color: #777;
            opacity: 1;
        }

        .create-field input:focus,
        .create-field textarea:focus {
            border-color: #999;
            background: #131313;
        }

        .create-field input[type="number"] {
            appearance: textfield;
            -moz-appearance: textfield;
        }

        .create-field input[type="number"]::-webkit-inner-spin-button,
        .create-field input[type="number"]::-webkit-outer-spin-button {
            margin: 0;
            -webkit-appearance: none;
        }

        .create-field textarea {
            min-height: 125px;
            resize: vertical;
            line-height: 1.7;
        }

        .create-field input[type="file"] {
            display: block;
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            border: 1px dashed #444;
            border-radius: 8px;
            background: #101010;
            color: #aaa;
            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
        }

        .create-hint {
            display: block;
            margin-top: 8px;
            color: #777;
            font-size: 11px;
            line-height: 1.6;
        }

        .create-error {
            display: block;
            margin-top: 7px;
            color: #ff9292;
            font-size: 11px;
        }

        .create-checkbox {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 17px;
            border: 1px solid #303030;
            border-radius: 9px;
            background: #111;
        }

        .create-checkbox input {
            flex: 0 0 auto;
            width: 16px;
            height: 16px;
            margin: 2px 0 0;
            accent-color: #eee;
            cursor: pointer;
        }

        .create-checkbox label {
            min-width: 0;
            margin: 0;
            cursor: pointer;
        }

        .create-checkbox strong {
            display: block;
            margin-bottom: 5px;
            color: #eee;
            font-size: 12px;
        }

        .create-checkbox small {
            display: block;
            color: #888;
            font-size: 11px;
            line-height: 1.6;
        }

        .create-actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 12px;
            padding-top: 22px;
            border-top: 1px solid #2b2b2b;
        }

        .create-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0 19px;
            border: 1px solid #3b3b3b;
            border-radius: 8px;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: background .2s, border-color .2s;
        }

        .create-button.cancel {
            background: transparent;
            color: #ccc;
        }

        .create-button.cancel:hover {
            border-color: #666;
            background: #1b1b1b;
        }

        .create-button.save {
            border-color: #f0f0f0;
            background: #f0f0f0;
            color: #111;
        }

        .create-button.save:hover {
            border-color: #d5d5d5;
            background: #d5d5d5;
        }

        /* Current product image */

        .current-image {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 15px;
            padding: 14px;
            border: 1px solid #303030;
            border-radius: 9px;
            background: #101010;
        }

        .current-image img {
            display: block;
            width: 100px;
            height: 100px;
            flex: 0 0 auto;
            border: 1px solid #333;
            border-radius: 7px;
            background: #181818;
            object-fit: contain;
        }

        .current-image-info {
            min-width: 0;
        }

        .current-image-info strong {
            display: block;
            margin-bottom: 6px;
            color: #eee;
            font-size: 12px;
        }

        .current-image-info p {
            margin: 0;
            color: #888;
            font-size: 11px;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .no-image {
            margin-bottom: 15px;
            padding: 16px;
            border: 1px dashed #393939;
            border-radius: 8px;
            color: #888;
            font-size: 12px;
            line-height: 1.6;
        }

        @media (max-width: 900px) {
            .create-workspace {
                padding: 26px 22px;
            }

            .create-panel {
                padding: 24px;
            }
        }

        @media (max-width: 700px) {
            .create-workspace {
                padding: 20px 15px;
            }

            .create-heading {
                flex-direction: column;
                gap: 16px;
            }

            .create-panel {
                padding: 20px 16px;
            }

            .create-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 18px;
            }

            .create-field.full {
                grid-column: auto;
            }

            .create-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .create-button {
                width: 100%;
                box-sizing: border-box;
            }

            .current-image {
                align-items: flex-start;
            }

            .current-image img {
                width: 82px;
                height: 82px;
            }
        }
    </style>
</head>

<body class="admin-body">

@php
    $owner = auth()->user();
    $ownerName = $owner->name ?? 'Owner';
    $initial = strtoupper(substr($ownerName, 0, 1));
@endphp

<div class="admin-layout">

    {{-- SIDEBAR --}}
    <aside class="admin-sidebar">

        <a href="{{ route('admin.dashboard') }}" class="admin-brand">
            <span class="brand-symbol">
                <img
                    src="{{ asset('assets/images/sptrditz-emblem.png') }}"
                    alt="SPTRDITZ Emblem"
                >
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

            <a href="{{ route('admin.dashboard') }}#content" class="nav-item">
                <span class="nav-icon">◈</span>
                <span>Website Content</span>
                <span class="nav-arrow">↗</span>
            </a>

            <div class="sidebar-section-label sidebar-section-spaced">
                SYSTEM
            </div>

            <a href="{{ route('admin.dashboard') }}#settings" class="nav-item">
                <span class="nav-icon">⚙</span>
                <span>Settings</span>
                <span class="nav-arrow">↗</span>
            </a>

        </nav>

        {{-- OWNER PROFILE --}}
        <div class="sidebar-bottom">

            <div class="system-status">
                <span class="status-dot"></span>
                <div>
                    <strong>LOCAL ENVIRONMENT</strong>
                    <small>Admin system online</small>
                </div>
            </div>

            <div class="sidebar-owner">
                <div class="owner-avatar">{{ $initial }}</div>

                <div class="owner-details">
                    <strong>{{ $ownerName }}</strong>
                    <small>OWNER ACCESS</small>
                </div>

                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button
                        class="logout-button"
                        type="submit"
                        title="Sign out"
                        aria-label="Sign out"
                    >↗</button>
                </form>
            </div>

        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <main class="admin-main">

        <header class="topbar">
            <div class="breadcrumb">
                <span>SPTRDITZ</span>
                <span class="breadcrumb-divider">/</span>
                <strong>Edit Product</strong>
            </div>

            <div class="topbar-right">
                <span class="topbar-status">
                    <span class="status-dot"></span>
                    SYSTEM ONLINE
                </span>
                <div class="topbar-avatar">{{ $initial }}</div>
            </div>
        </header>

        <div class="admin-content">

            <section class="create-workspace">

                <div class="create-heading">
                    <div>
                        <span class="create-kicker">
                            PRODUCT MANAGEMENT / EDIT
                        </span>

                        <h1>Edit Product</h1>

                        <p>
                            Perbarui informasi produk SPTRDITZ COLLECTION.
                        </p>
                    </div>

                    <a
                        href="{{ route('admin.products.index') }}"
                        class="create-back"
                    >
                        ← Kembali ke Produk
                    </a>
                </div>

                {{-- VALIDATION ERRORS --}}
                @if ($errors->any())
                    <div class="create-errors">
                        <strong>Periksa kembali data yang kamu masukkan.</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <section class="create-panel">

                    <div class="create-panel-heading">
                        <h2>Informasi Produk</h2>
                        <p>
                            Ubah informasi yang diperlukan.
                            Data saat ini sudah diisi secara otomatis.
                        </p>
                    </div>

                    <form
                        class="create-form"
                        method="POST"
                        action="{{ route('admin.products.update', $product) }}"
                        enctype="multipart/form-data"
                    >
                        @csrf
                        @method('PUT')

                        <div class="create-grid">

                            {{-- NAME --}}
                            <div class="create-field full">
                                <label for="name">Nama Produk</label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name', $product->name) }}"
                                    placeholder="Contoh: SPTRDITZ Graphic Tee"
                                    maxlength="255"
                                    required
                                >
                                @error('name')
                                    <span class="create-error">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- SLUG --}}
                            <div class="create-field full">
                                <label for="slug">
                                    Slug <span>(opsional)</span>
                                </label>
                                <input
                                    type="text"
                                    id="slug"
                                    name="slug"
                                    value="{{ old('slug', $product->slug) }}"
                                    placeholder="sptrditz-graphic-tee"
                                    maxlength="255"
                                >
                                <small class="create-hint">
                                    Identitas URL produk. Jika dikosongkan,
                                    slug dibuat otomatis dari nama produk.
                                </small>
                                @error('slug')
                                    <span class="create-error">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- PRICE --}}
                            <div class="create-field">
                                <label for="price">Harga (Rp)</label>
                                <input
                                    type="number"
                                    id="price"
                                    name="price"
                                    value="{{ old('price', $product->price) }}"
                                    placeholder="150000"
                                    min="0"
                                    max="9999999999.99"
                                    step="0.01"
                                    required
                                >
                                @error('price')
                                    <span class="create-error">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- COMPARE AT PRICE (HARGA CORET) --}}
                            <div class="create-field">
                                <label for="compare_at_price">
                                    Harga Coret / Sebelum Diskon (Rp) <span>(opsional)</span>
                                </label>
                                <input
                                    type="number"
                                    id="compare_at_price"
                                    name="compare_at_price"
                                    value="{{ old('compare_at_price', $product->compare_at_price) }}"
                                    placeholder="450000"
                                    min="0"
                                    max="9999999999.99"
                                    step="0.01"
                                >
                                <small class="create-hint">
                                    Isi lebih tinggi dari Harga Jual untuk menampilkan harga coret &amp; badge persen diskon otomatis.
                                </small>
                                @error('compare_at_price')
                                    <span class="create-error">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- STOCK --}}
                            <div class="create-field">
                                <label for="stock">Stok</label>
                                <input
                                    type="number"
                                    id="stock"
                                    name="stock"
                                    value="{{ old('stock', $product->stock) }}"
                                    placeholder="10"
                                    min="0"
                                    max="4294967295"
                                    step="1"
                                    required
                                >
                                @error('stock')
                                    <span class="create-error">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- TIER LABEL --}}
                            <div class="create-field">
                                <label for="tier_label">
                                    Label Kelas / Edisi Produk <span>(opsional)</span>
                                </label>
                                <select id="tier_label" name="tier_label">
                                    <option value="">Standard (Tanpa Label)</option>
                                    <option value="premium" @selected(old('tier_label', $product->tier_label) === 'premium')>PREMIUM</option>
                                    <option value="limited" @selected(old('tier_label', $product->tier_label) === 'limited')>LIMITED EDITION</option>
                                    <option value="exclusive" @selected(old('tier_label', $product->tier_label) === 'exclusive')>EXCLUSIVE</option>
                                </select>
                                <small class="create-hint">Biarkan Standard jika tidak perlu label khusus.</small>
                                @error('tier_label')<span class="create-error">{{ $message }}</span>@enderror
                            </div>

                            {{-- CATEGORY --}}
                            <div class="create-field">
                                <label for="category">
                                    Kategori <span>(opsional)</span>
                                </label>
                                <input
                                    type="text"
                                    id="category"
                                    name="category"
                                    value="{{ old('category', $product->category) }}"
                                    placeholder="Contoh: T-Shirt"
                                    maxlength="255"
                                >
                                @error('category')
                                    <span class="create-error">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- COLOR --}}
                            <div class="create-field">
                                <label for="color">
                                    Warna <span>(opsional)</span>
                                </label>
                                <input
                                    type="text"
                                    id="color"
                                    name="color"
                                    value="{{ old('color', $product->color) }}"
                                    placeholder="Contoh: Black"
                                    maxlength="255"
                                >
                                @error('color')
                                    <span class="create-error">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- DESCRIPTION --}}
                            <div class="create-field full">
                                <label for="description">
                                    Deskripsi <span>(opsional)</span>
                                </label>
                                <textarea
                                    id="description"
                                    name="description"
                                    placeholder="Tulis deskripsi produk..."
                                    maxlength="10000"
                                >{{ old('description', $product->description) }}</textarea>
                                @error('description')
                                    <span class="create-error">{{ $message }}</span>
                                @enderror
                            </div>


                            {{-- MATERIAL TAGS --}}
                            <div class="create-field full">
                                <label for="material_tags">
                                    Tag Bahan / Material <span>(opsional)</span>
                                </label>
                                <input
                                    type="text"
                                    id="material_tags"
                                    name="material_tags"
                                    value="{{ old('material_tags', is_array($product->material_tags) ? implode(', ', $product->material_tags) : '') }}"
                                    placeholder="Contoh: cotton-280gsm, boxy-fit, chrome-plastisol"
                                    maxlength="1000"
                                >
                                <small class="create-hint">
                                    Pisahkan setiap tag bahan dengan tanda koma (,). Maksimal 20 tag.
                                </small>
                                @error('material_tags')
                                    <span class="create-error">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- CURRENT IMAGE (FRONT) --}}
                            <div class="create-field">
                                <label>Gambar Tampak Depan Saat Ini</label>

                                @if ($product->image_url)
                                    <div class="current-image">
                                        <img
                                            src="{{ $product->image_url }}"
                                            alt="Tampak depan {{ $product->name }}"
                                        >

                                        <div class="current-image-info">
                                            <strong>Tampak depan tersimpan</strong>
                                            <p>
                                                Upload gambar baru di bawah untuk mengganti.
                                                File lama akan otomatis dihapus dari storage.
                                            </p>
                                        </div>
                                    </div>
                                @else
                                    <div class="no-image">
                                        Belum ada gambar tampak depan.
                                    </div>
                                @endif

                                <label for="image">
                                    Ganti Tampak Depan <span>(opsional)</span>
                                </label>

                                <input
                                    type="file"
                                    id="image"
                                    name="image"
                                    accept=".jpg,.jpeg,.png,.webp"
                                >

                                <small class="create-hint">
                                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                                </small>

                                @error('image')
                                    <span class="create-error">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- CURRENT IMAGE (BACK) --}}
                            <div class="create-field">
                                <label>Gambar Tampak Belakang Saat Ini</label>

                                @if ($product->image_back_url)
                                    <div class="current-image">
                                        <img
                                            src="{{ $product->image_back_url }}"
                                            alt="Tampak belakang {{ $product->name }}"
                                        >

                                        <div class="current-image-info">
                                            <strong>Tampak belakang tersimpan</strong>
                                            <p>
                                                Upload gambar baru di bawah untuk mengganti.
                                                File lama akan otomatis dihapus dari storage.
                                            </p>
                                        </div>
                                    </div>
                                @else
                                    <div class="no-image">
                                        Belum ada gambar tampak belakang.
                                    </div>
                                @endif

                                <label for="image_back">
                                    Ganti / Tambah Tampak Belakang <span>(opsional)</span>
                                </label>

                                <input
                                    type="file"
                                    id="image_back"
                                    name="image_back"
                                    accept=".jpg,.jpeg,.png,.webp"
                                >

                                <small class="create-hint">
                                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                                </small>

                                @error('image_back')
                                    <span class="create-error">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- CURRENT 3D MODEL --}}
                            <div class="create-field full">
                                <label>Model 3D Produk Saat Ini</label>

                                @if ($product->model_3d_url)
                                    <div class="current-image">
                                        <div class="current-image-info">
                                            <strong>Model 3D tersimpan ({{ basename((string) $product->model_3d) }})</strong>
                                            <p>
                                                File 3D aktif dan siap dimuat oleh Scene 3D &amp; Viewer 3D.
                                                Upload file baru di bawah jika ingin menggantinya (file lama akan dihapus).
                                            </p>
                                        </div>
                                    </div>
                                @else
                                    <div class="no-image">
                                        Produk ini belum memiliki model 3D (.glb / .gltf).
                                    </div>
                                @endif

                                <label for="model_3d">
                                    Upload / Ganti Model 3D <span>(opsional)</span>
                                </label>

                                <input
                                    type="file"
                                    id="model_3d"
                                    name="model_3d"
                                    accept=".glb,.gltf"
                                >

                                <small class="create-hint">
                                    Format glTF 2.0 (.glb atau .gltf). Maksimal 20 MB (disarankan &lt; 5 MB dengan kompresi Draco).
                                </small>

                                @error('model_3d')
                                    <span class="create-error">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>

                        {{-- NEW PRODUCT LABEL --}}
                        <div class="create-checkbox">
                            <input type="checkbox" id="is_new" name="is_new" value="1" @checked((bool) old('is_new', $product->is_new))>
                            <label for="is_new">
                                <strong>Label Produk Baru (NEW)</strong>
                                <small>Tampilkan badge NEW pada kartu produk &amp; halaman detail.</small>
                            </label>
                        </div>

                        {{-- ACTIVE STATUS --}}
                        <div class="create-checkbox">
                            <input
                                type="checkbox"
                                id="is_active"
                                name="is_active"
                                value="1"
                                @checked((bool) old('is_active', $product->is_active))
                            >

                            <label for="is_active">
                                <strong>Produk aktif</strong>
                                <small>
                                    Aktifkan jika produk boleh ditampilkan
                                    di katalog website.
                                </small>
                            </label>
                        </div>

                        {{-- ACTIONS --}}
                        <div class="create-actions">
                            <a
                                href="{{ route('admin.products.index') }}"
                                class="create-button cancel"
                            >
                                Batal
                            </a>

                            <button type="submit" class="create-button save">
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>
                </section>

            </section>

        </div>
    </main>
</div>

</body>
</html>
