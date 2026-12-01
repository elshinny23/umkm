@extends('layouts.admin')

@section('title', 'Pengguna')
@section('heading', 'Daftar Pengguna')

@section('content')
<section class="panel">
    <div class="panel-head">
        <form method="GET" class="filter-inline">
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama / email" aria-label="Cari pengguna">
            <button class="btn btn-outline btn-sm" type="submit">Cari</button>
        </form>
        <span class="muted small">Hanya-baca. Role admin tidak dapat diubah dari web demi keamanan.</span>
    </div>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Role</th><th>Pesanan</th><th>Bergabung</th></tr></thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td><strong>{{ $user->name }}</strong></td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?: '—' }}</td>
                        <td><span class="badge {{ $user->isAdmin() ? 'badge-primary' : 'badge-dark' }}">{{ $user->isAdmin() ? 'Admin' : 'Pelanggan' }}</span></td>
                        <td>{{ $user->orders_count }}</td>
                        <td>{{ $user->created_at->translatedFormat('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="muted center">Tidak ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
</section>
@endsection
