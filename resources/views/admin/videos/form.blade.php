@extends('layouts.admin')

@php
    $editing = $video->exists;
    $type = old('source_type', $video->source_type ?: 'youtube');
@endphp

@section('title', $editing ? 'Ubah Video' : 'Tambah Video')
@section('heading', $editing ? 'Ubah Video' : 'Tambah Video')

@section('content')
<form action="{{ $editing ? route('admin.videos.update', $video) : route('admin.videos.store') }}" method="POST" enctype="multipart/form-data" class="panel form-panel" novalidate data-video-form>
    @csrf
    @if ($editing) @method('PUT') @endif

    <div class="form-group">
        <label for="title">Judul video</label>
        <input type="text" id="title" name="title" value="{{ old('title', $video->title) }}" required maxlength="150">
    </div>
    <div class="form-group">
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" rows="3" maxlength="1000">{{ old('description', $video->description) }}</textarea>
    </div>

    <div class="form-group">
        <label>Sumber video</label>
        <div class="option-list option-inline">
            <label class="option"><input type="radio" name="source_type" value="youtube" @checked($type === 'youtube') data-source><span><strong>Tautan YouTube</strong><small>Disarankan. Tidak membebani server.</small></span></label>
            <label class="option"><input type="radio" name="source_type" value="file" @checked($type === 'file') data-source><span><strong>Unggah file</strong><small>MP4 / WebM, maks. 100 MB.</small></span></label>
        </div>
    </div>

    <div class="form-group" data-source-youtube>
        <label for="youtube_url">Tautan YouTube</label>
        <input type="url" id="youtube_url" name="youtube_url" value="{{ old('youtube_url', $video->youtube_url) }}" maxlength="255" placeholder="https://www.youtube.com/watch?v=xxxxxxxxxxx">
        <small class="hint">Hanya tautan youtube.com atau youtu.be yang diterima.</small>
    </div>

    <div class="form-group" data-source-file>
        <label for="video_file">File video</label>
        @if ($editing && $video->file_path)
            <p class="small muted">File saat ini: {{ basename($video->file_path) }}. Kosongkan jika tidak ingin menggantinya.</p>
        @endif
        <input type="file" id="video_file" name="video_file" accept="video/mp4,video/webm">
        <small class="hint">Batas unggah juga ditentukan <code>upload_max_filesize</code> dan <code>post_max_size</code> di php.ini.</small>
    </div>

    <div class="form-group">
        <label for="thumbnail">Gambar sampul (thumbnail) <small>(opsional)</small></label>
        @if ($editing && $video->thumbnail)
            <img src="{{ $video->thumbnail_url }}" alt="" class="preview">
        @endif
        <input type="file" id="thumbnail" name="thumbnail" accept=".jpg,.jpeg,.png,.webp">
    </div>

    <div class="form-grid">
        <div class="form-group">
            <label for="sort_order">Urutan tampil</label>
            <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $video->sort_order) }}" required min="0" step="1">
        </div>
        <div class="form-group">
            <label>&nbsp;</label>
            <label class="checkbox"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $video->is_published))> Tampilkan di website</label>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">{{ $editing ? 'Simpan Perubahan' : 'Tambah Video' }}</button>
        <a href="{{ route('admin.videos.index') }}" class="btn btn-outline">Batal</a>
    </div>
</form>
@endsection
