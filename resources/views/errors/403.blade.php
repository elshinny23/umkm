@extends('layouts.app')

@section('title', 'Akses Ditolak — '.config('shop.name'))

@section('content')
<section class="section">
    <div class="container narrow">
        <div class="empty-state error-state">
            <x-icon name="shield" />
            <h1>403 — Akses ditolak</h1>
            <p>{{ ($exception->getMessage() !== '' && $exception->getMessage() !== 'This action is unauthorized.') ? $exception->getMessage() : 'Anda tidak memiliki izin untuk membuka halaman ini.' }}</p>
            <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Beranda</a>
        </div>
    </div>
</section>
@endsection
