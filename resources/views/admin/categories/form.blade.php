@extends('layouts.admin')

@php($editing = $category->exists)

@section('title', $editing ? 'Ubah Kategori' : 'Tambah Kategori')
@section('heading', $editing ? 'Ubah Kategori' : 'Tambah Kategori')

@section('content')
<form action="{{ $editing ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" class="panel form-panel" novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif

    <div class="form-group">
        <label for="name">Nama kategori</label>
        <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required maxlength="100">
    </div>
    <div class="form-group">
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="3" maxlength="500">{{ old('description', $category->description) }}</textarea>
    </div>
    <div class="form-grid">
        <div class="form-group">
            <label for="icon">Ikon</label>
            <select id="icon" name="icon">
                <option value="">— Default —</option>
                @foreach ($icons as $icon)
                    <option value="{{ $icon }}" @selected(old('icon', $category->icon) === $icon)>{{ $icon }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="sort_order">Urutan tampil</label>
            <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}" required min="0" step="1">
        </div>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">{{ $editing ? 'Simpan Perubahan' : 'Tambah Kategori' }}</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline">Batal</a>
    </div>
</form>
@endsection
