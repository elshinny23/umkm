@extends('layouts.admin')

@section('title', 'Ulasan')
@section('heading', 'Ulasan Pelanggan')

@section('content')
<section class="panel">
    <div class="panel-head">
        <form method="GET" class="filter-inline">
            <select name="status" aria-label="Status" onchange="this.form.submit()">
                <option value="">Semua status</option>
                <option value="tayang" @selected($status === 'tayang')>Tayang</option>
                <option value="disembunyikan" @selected($status === 'disembunyikan')>Disembunyikan</option>
            </select>
            <select name="bintang" aria-label="Bintang" onchange="this.form.submit()">
                <option value="">Semua bintang</option>
                @foreach ([5, 4, 3, 2, 1] as $star)
                    <option value="{{ $star }}" @selected($rating === $star)>{{ $star }} bintang</option>
                @endforeach
            </select>
        </form>
        <span class="muted small">Pelanggan mengulas dengan nama akunnya. Sembunyikan ulasan yang tidak pantas.</span>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Pengulas</th><th>Produk</th><th>Rating</th><th>Komentar</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($reviews as $review)
                    <tr>
                        <td><strong>{{ $review->user?->name ?? '—' }}</strong><br><small class="muted">{{ $review->user?->email }}</small></td>
                        <td>@if ($review->product)<a href="{{ route('products.show', $review->product) }}#ulasan" target="_blank" rel="noopener">{{ $review->product->name }}</a>@endif</td>
                        <td><x-stars :value="$review->rating" /></td>
                        <td class="review-cell">{{ \Illuminate\Support\Str::limit($review->body, 140) }}</td>
                        <td>{{ $review->created_at->translatedFormat('d M Y') }}</td>
                        <td><span class="badge {{ $review->is_published ? 'badge-success' : 'badge-dark' }}">{{ $review->is_published ? 'Tayang' : 'Disembunyikan' }}</span></td>
                        <td class="text-right actions">
                            <form action="{{ route('admin.reviews.update', $review) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="icon-btn" title="{{ $review->is_published ? 'Sembunyikan' : 'Tayangkan' }}"><x-icon name="eye" /></button>
                            </form>
                            <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Hapus ulasan ini permanen?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="icon-btn danger" title="Hapus"><x-icon name="trash" /></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="muted center">Belum ada ulasan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $reviews->links() }}
</section>
@endsection
