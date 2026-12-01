@extends('layouts.admin')

@php($editing = $item->exists)

@section('title', $editing ? 'Ubah Foto' : 'Tambah Foto')
@section('heading', $editing ? 'Ubah Foto Galeri' : 'Tambah Foto Galeri')

@section('content')
<form action="{{ $editing ? route('admin.gallery.update', $item) : route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="panel form-panel" novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif

    <div class="form-group">
        <label for="title">Judul</label>
        <input type="text" id="title" name="title" value="{{ old('title', $item->title) }}" required maxlength="150">
    </div>
    <div class="form-group">
        <label for="caption">Keterangan singkat</label>
        <input type="text" id="caption" name="caption" value="{{ old('caption', $item->caption) }}" maxlength="255">
    </div>
    <div class="form-grid">
        <div class="form-group">
            <label for="tag">Tag / kategori</label>
            <input type="text" id="tag" name="tag" value="{{ old('tag', $item->tag) }}" maxlength="60" placeholder="Banner, Stiker, Merchandise...">
        </div>
        <div class="form-group">
            <label for="sort_order">Urutan tampil</label>
            <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $item->sort_order) }}" required min="0" step="1">
        </div>
    </div>
    <div class="form-group">
        <label for="image">Foto</label>
        @if ($editing)<img src="{{ $item->image_url }}" alt="" class="preview">@endif
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" {{ $editing ? '' : 'required' }}>
        <small class="hint">JPG, PNG, atau WebP, maks. 6 MB.</small>
    </div>
    <label class="checkbox"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $item->is_published))> Tampilkan di website</label>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">{{ $editing ? 'Simpan Perubahan' : 'Tambah Foto' }}</button>
        <a href="{{ route('admin.gallery.index') }}" class="btn btn-outline">Batal</a>
    </div>
</form>
@endsection
