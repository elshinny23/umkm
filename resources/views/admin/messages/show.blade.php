@extends('layouts.admin')

@section('title', 'Pesan')
@section('heading', 'Detail Pesan')

@section('content')
<section class="panel form-panel">
    <h2>{{ $message->subject }}</h2>
    <dl class="spec-list">
        <div><dt>Dari</dt><dd>{{ $message->name }}</dd></div>
        <div><dt>Email</dt><dd><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></dd></div>
        @if ($message->phone)<div><dt>Telepon</dt><dd>{{ $message->phone }}</dd></div>@endif
        <div><dt>Diterima</dt><dd>{{ $message->created_at->translatedFormat('d F Y, H:i') }}</dd></div>
    </dl>
    {{-- Isi pesan dari pengunjung: selalu di-escape ({{ }}), tidak pernah {!! !!} --}}
    <div class="message-body mt-sm">{{ $message->body }}</div>
    <div class="form-actions">
        <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: '.$message->subject) }}" class="btn btn-primary btn-sm"><x-icon name="mail" /> Balas via email</a>
        <a href="{{ route('admin.messages.index') }}" class="btn btn-outline btn-sm">Kembali</a>
        <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger-outline btn-sm"><x-icon name="trash" /> Hapus</button>
        </form>
    </div>
</section>
@endsection
