@extends('layouts.admin')

@section('title', 'Galeri')
@section('heading', 'Kelola Galeri')

@section('content')
<section class="panel">
    <div class="panel-head">
        <h2>Foto hasil cetak</h2>
        <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary btn-sm"><x-icon name="plus" /> Tambah Foto</a>
    </div>

    @if ($items->isEmpty())
        <p class="muted">Belum ada foto di galeri.</p>
    @else
        <div class="admin-gallery">
            @foreach ($items as $item)
                <figure class="admin-gallery-item">
                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy">
                    <figcaption>
                        <strong>{{ $item->title }}</strong>
                        <small>{{ $item->tag ?: 'Tanpa tag' }} · urutan {{ $item->sort_order }}</small>
                        <span class="badge {{ $item->is_published ? 'badge-success' : 'badge-dark' }}">{{ $item->is_published ? 'Tampil' : 'Disembunyikan' }}</span>
                    </figcaption>
                    <div class="actions">
                        <a href="{{ route('admin.gallery.edit', $item) }}" class="icon-btn" title="Ubah"><x-icon name="edit" /></a>
                        <form action="{{ route('admin.gallery.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="icon-btn danger" title="Hapus"><x-icon name="trash" /></button>
                        </form>
                    </div>
                </figure>
            @endforeach
        </div>
        {{ $items->links() }}
    @endif
</section>
@endsection
