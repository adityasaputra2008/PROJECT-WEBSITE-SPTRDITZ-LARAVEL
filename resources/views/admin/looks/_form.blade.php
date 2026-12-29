@php
    $chosenIds = array_map('intval', old('product_ids', $selectedProductIds ?? []));
@endphp

<div class="look-grid">
    <div class="look-field full">
        <label for="name">Nama Look</label>
        <input type="text" id="name" name="name" value="{{ old('name', $look->name) }}" placeholder="Contoh: Underground Cyber Fit 01" maxlength="255" required>
        @error('name')<span class="look-error">{{ $message }}</span>@enderror
    </div>

    <div class="look-field full">
        <label for="slug">Slug <span>(opsional)</span></label>
        <input type="text" id="slug" name="slug" value="{{ old('slug', $look->slug) }}" placeholder="underground-cyber-fit-01" maxlength="255">
        @error('slug')<span class="look-error">{{ $message }}</span>@enderror
    </div>

    <div class="look-field full">
        <label for="description">Deskripsi Outfit <span>(opsional)</span></label>
        <textarea id="description" name="description" maxlength="10000" placeholder="Jelaskan gaya dan kombinasi outfit ini...">{{ old('description', $look->description) }}</textarea>
        @error('description')<span class="look-error">{{ $message }}</span>@enderror
    </div>

    <div class="look-field full">
        <label for="model_image">Foto Model Full-Body <span>(opsional)</span></label>
        @if ($look->exists && $look->model_image_url)
            <div class="look-current-img">
                <img src="{{ $look->model_image_url }}" alt="{{ $look->name }}">
                <div>
                    <strong>Foto model saat ini</strong>
                    <p>Upload foto baru di bawah jika ingin menggantinya.</p>
                </div>
            </div>
        @endif
        <input type="file" id="model_image" name="model_image" accept=".jpg,.jpeg,.png,.webp">
        <small class="look-hint">Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.</small>
        @error('model_image')<span class="look-error">{{ $message }}</span>@enderror
    </div>

    <div class="look-field full">
        <label>Pilih Produk dalam Outfit Ini <span>(minimal 1 produk)</span></label>
        <div class="look-products-grid">
            @foreach ($products as $product)
                <label class="look-product-pick">
                    <input
                        type="checkbox"
                        name="product_ids[]"
                        value="{{ $product->id }}"
                        @checked(in_array($product->id, $chosenIds, true))
                    >
                    @if ($product->image_url)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                    @endif
                    <div class="look-product-pick-meta">
                        <strong>{{ $product->name }}</strong>
                        <span>Rp{{ number_format((float) $product->price, 0, ',', '.') }} {{ $product->is_active ? '' : '• Nonaktif' }}</span>
                    </div>
                </label>
            @endforeach
        </div>
        @error('product_ids')<span class="look-error">{{ $message }}</span>@enderror
        @error('product_ids.*')<span class="look-error">{{ $message }}</span>@enderror
    </div>
</div>

<div class="look-checkbox">
    <input type="checkbox" id="is_active" name="is_active" value="1" @checked((bool) old('is_active', $look->exists ? $look->is_active : true))>
    <label for="is_active">
        <strong>Look aktif</strong>
        <small>Tampilkan look ini di endpoint API &amp; halaman Try the Look.</small>
    </label>
</div>