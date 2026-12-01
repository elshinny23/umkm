@extends('layouts.admin')

@section('title', 'Kategori')
@section('heading', 'Kelola Kategori')

@section('content')
<section class="panel">
    <div class="panel-head">
        <h2>Daftar kategori</h2>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm"><x-icon name="plus" /> Tambah Kategori</a>
    </div>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Urutan</th><th>Nama</th><th>Deskripsi</th><th>Produk</th><th></th></tr></thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->sort_order }}</td>
                        <td><strong>{{ $category->name }}</strong><br><small class="muted">{{ $category->slug }}</small></td>
                        <td>{{ \Illuminate\Support\Str::limit($category->description, 90) }}</td>
                        <td>{{ $category->products_count }}</td>
                        <td class="text-right actions">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="icon-btn" title="Ubah"><x-icon name="edit" /></a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="icon-btn danger" title="Hapus"><x-icon name="trash" /></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted center">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
