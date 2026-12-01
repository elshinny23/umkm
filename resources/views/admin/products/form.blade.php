@extends('layouts.admin')

@php
    $editing = $product->exists;
    $specText = old('specifications_text');
    if ($specText === null) {
        $specText = collect($product->specifications ?? [])->map(fn ($s) => $s['label'].': '.$s['value'])->implode("\n");
    }
@endphp

@section('title', $editing ? 'Ubah Produk' : 'Tambah Produk')
@section('heading', $editing ? 'Ubah Produk' : 'Tambah Produk')

@section('content')
<form action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="panel form-panel" novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif

    <div class="form-grid">
        <div class="form-group">
            <label for="name">Nama produk</label>
            <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required maxlength="150">
        </div>
        <div class="form-group">
            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id" required>
                <option value="">— Pilih kategori —</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected((int) old('category_id', $product->category_id) === $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="form-group">
        <label for="short_description">Deskripsi singkat</label>
        <input type="text" id="short_description" name="short_description" value="{{ old('short_description', $product->short_description) }}" required maxlength="255">
    </div>

    <div class="form-group">
        <label for="description">Deskripsi lengkap</label>
        <textarea id="description" name="description" rows="6" maxlength="5000">{{ old('description', $product->description) }}</textarea>
        <small class="hint">Pisahkan paragraf dengan satu baris kosong.</small>
    </div>

    <div class="form-group">
        <label for="specifications_text">Spesifikasi</label>
        <textarea id="specifications_text" name="specifications_text" rows="6" maxlength="3000" placeholder="Ukuran: 9 x 5,5 cm&#10;Bahan: Art carton 260 gsm&#10;Finishing: Laminasi doff">{{ $specText }}</textarea>
        <small class="hint">Satu baris satu spesifikasi, format <code>Nama: nilai</code>.</small>
    </div>

    {{-- Tombol on/off ukuran custom --}}
    @php($customOn = (bool) old('allow_custom_size', $product->allow_custom_size))
    <div class="custom-size-panel" data-custom-size-panel>
        <div class="switch-row">
            <label class="switch" for="allow_custom_size">
                <input type="checkbox" id="allow_custom_size" name="allow_custom_size" value="1" role="switch" @checked($customOn) data-custom-toggle>
                <span class="switch-track" aria-hidden="true"></span>
                <span class="switch-label">
                    <strong>Ukuran custom <em data-custom-state>{{ $customOn ? 'ON' : 'OFF' }}</em></strong>
                    <small>Pelanggan mengisi lebar &amp; tinggi sendiri (mis. spanduk). Harga dihitung dari luas: harga per m² × lebar × tinggi.</small>
                </span>
            </label>
        </div>

        <div class="custom-size-fields {{ $customOn ? '' : 'hidden' }}" data-custom-fields>
            <div class="form-grid">
                <div class="form-group">
                    <label for="min_size">Ukuran minimum per sisi (meter)</label>
                    <input type="text" inputmode="decimal" id="min_size" name="min_size" value="{{ old('min_size', \App\Support\Format::number($product->min_size ?? 0.1)) }}" @required($customOn)>
                </div>
                <div class="form-group">
                    <label for="max_size">Ukuran maksimum per sisi (meter)</label>
                    <input type="text" inputmode="decimal" id="max_size" name="max_size" value="{{ old('max_size', \App\Support\Format::number($product->max_size ?? 10)) }}" @required($customOn)>
                </div>
            </div>
            <div class="callout callout-sm">
                <x-icon name="ruler" />
                <div>
                    <strong>Contoh perhitungan</strong>
                    <p class="small" data-custom-example>Harga per m² Rp 25.000 → 1 × 1 m = Rp 25.000, 2 × 1 m = Rp 50.000, 1,5 × 2 m = Rp 75.000.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="form-grid form-grid-4">
        <div class="form-group">
            <label for="price" data-price-label>{{ $customOn ? 'Harga per m² (Rp)' : 'Harga (Rp)' }}</label>
            <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" required min="0" step="1">
        </div>
        <div class="form-group">
            <label for="unit">Satuan jumlah</label>
            <input type="text" id="unit" name="unit" value="{{ old('unit', $product->unit) }}" required maxlength="30" placeholder="pcs, lembar, box, m²">
        </div>
        <div class="form-group">
            <label for="min_order">Minimal order</label>
            <input type="number" id="min_order" name="min_order" value="{{ old('min_order', $product->min_order) }}" required min="1" step="1">
        </div>
        <div class="form-group">
            <label for="estimated_days">Estimasi (hari kerja)</label>
            <input type="number" id="estimated_days" name="estimated_days" value="{{ old('estimated_days', $product->estimated_days) }}" required min="0" step="1">
        </div>
    </div>

    <div class="form-group">
        <label for="image">Gambar produk</label>
        @if ($editing && $product->image)
            <img src="{{ $product->image_url }}" alt="" class="preview">
        @endif
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp">
        <small class="hint">JPG, PNG, atau WebP, maks. 4 MB. Disarankan rasio 4:3. {{ $editing ? 'Kosongkan jika tidak ingin mengganti gambar.' : '' }}</small>
    </div>

    <div class="checks">
        <label class="checkbox"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))> Tampilkan di website (aktif)</label>
        <label class="checkbox"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))> Produk unggulan (tampil di beranda)</label>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">{{ $editing ? 'Simpan Perubahan' : 'Tambah Produk' }}</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline">Batal</a>
    </div>
</form>
@endsection
