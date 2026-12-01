@extends('layouts.admin')

@section('title', 'Pesan Masuk')
@section('heading', 'Pesan Masuk')

@section('content')
<section class="panel">
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Pengirim</th><th>Subjek</th><th>Diterima</th><th></th></tr></thead>
            <tbody>
                @forelse ($messages as $message)
                    <tr>
                        <td>
                            <strong>{{ $message->name }}</strong>
                            @unless ($message->is_read)<span class="badge badge-warning">Baru</span>@endunless
                            <br><small class="muted">{{ $message->email }}</small>
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($message->subject, 60) }}</td>
                        <td>{{ $message->created_at->translatedFormat('d M Y, H:i') }}</td>
                        <td class="text-right actions">
                            <a href="{{ route('admin.messages.show', $message) }}" class="icon-btn" title="Buka"><x-icon name="eye" /></a>
                            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="icon-btn danger" title="Hapus"><x-icon name="trash" /></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="muted center">Belum ada pesan masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $messages->links() }}
</section>
@endsection
