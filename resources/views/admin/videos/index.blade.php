@extends('layouts.admin')

@section('title', 'Video')
@section('heading', 'Kelola Video')

@section('content')
<section class="panel">
    <div class="panel-head">
        <h2>Video produk &amp; profil</h2>
        <a href="{{ route('admin.videos.create') }}" class="btn btn-primary btn-sm"><x-icon name="plus" /> Tambah Video</a>
    </div>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Video</th><th>Sumber</th><th>Urutan</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($videos as $video)
                    <tr>
                        <td>
                            <div class="cell-media">
                                <img src="{{ $video->thumbnail_url }}" alt="" class="thumb thumb-wide">
                                <div><strong>{{ $video->title }}</strong><br><small class="muted">{{ \Illuminate\Support\Str::limit($video->description, 70) }}</small></div>
                            </div>
                        </td>
                        <td>{{ $video->source_type === 'youtube' ? 'YouTube' : 'File video' }}</td>
                        <td>{{ $video->sort_order }}</td>
                        <td><span class="badge {{ $video->is_published ? 'badge-success' : 'badge-dark' }}">{{ $video->is_published ? 'Tampil' : 'Disembunyikan' }}</span></td>
                        <td class="text-right actions">
                            <a href="{{ route('admin.videos.edit', $video) }}" class="icon-btn" title="Ubah"><x-icon name="edit" /></a>
                            <form action="{{ route('admin.videos.destroy', $video) }}" method="POST" onsubmit="return confirm('Hapus video ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="icon-btn danger" title="Hapus"><x-icon name="trash" /></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted center">Belum ada video.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
