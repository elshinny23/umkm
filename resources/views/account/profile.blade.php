@extends('layouts.app')

@section('title', 'Profil Saya — '.config('shop.name'))

@section('content')
@include('partials.page-header', ['title' => 'Profil Saya', 'crumbs' => [['Profil']]])

<section class="section-tight">
    <div class="container">
        <div class="card profile-hero">
            <div class="profile-cover" aria-hidden="true"></div>
            <div class="profile-head">
                <div class="profile-avatar-wrap">
                    <x-avatar :user="$user" size="xl" data-avatar-preview />
                    <label for="avatar" class="profile-avatar-btn" title="Pilih foto dari perangkat" aria-label="Pilih foto profil dari perangkat">
                        <x-icon name="camera" />
                    </label>
                </div>

                <div class="profile-identity">
                    <div class="profile-name-row">
                        <h2>{{ $user->name }}</h2>
                        <span class="badge {{ $user->isAdmin() ? 'badge-primary' : 'badge-dark' }}">{{ $user->isAdmin() ? 'Administrator' : 'Pelanggan' }}</span>
                    </div>
                    <div class="profile-meta">
                        <span>{{ $user->email }}</span>
                        @if ($user->phone)<span>· {{ $user->phone }}</span>@endif
                        @if ($user->created_at)<span>· Bergabung {{ $user->created_at->translatedFormat('F Y') }}</span>@endif
                    </div>
                    <div class="profile-actions">
                        <label for="avatar" class="btn btn-outline btn-sm"><x-icon name="camera" /> Ganti Foto</label>
                        @if ($user->avatar)
                            <form action="{{ route('account.avatar.destroy') }}" method="POST" class="inline-form" onsubmit="return confirm('Hapus foto profil ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger-outline btn-sm"><x-icon name="trash" /> Hapus Foto</button>
                            </form>
                        @endif
                    </div>
                    <p class="hint mt-sm hidden" data-avatar-hint></p>
                    @error('avatar')<span class="field-error">{{ $message }}</span>@enderror
                </div>

                <div class="profile-stats">
                    <a href="{{ route('orders.index') }}" class="profile-stat">
                        <strong>{{ $ordersCount }}</strong>
                        <span>Pesanan</span>
                    </a>
                    <div class="profile-stat">
                        <strong>{{ $reviewsCount }}</strong>
                        <span>Ulasan</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-2 mt">
            <div class="card">
                <h2>Edit profil</h2>
                <form action="{{ route('account.update') }}" method="POST" enctype="multipart/form-data" novalidate>
                    @csrf @method('PUT')
                    <div class="form-group">
                        <label for="avatar">Foto profil <small>(opsional — JPG, PNG, WEBP, maks. 2 MB)</small></label>
                        <div class="avatar-upload-box">
                            <input type="file" id="avatar" name="avatar" accept="image/jpeg,image/png,image/webp,image/*" class="sr-only" data-avatar-input>
                            <label for="avatar" class="btn btn-outline btn-sm"><x-icon name="upload" /> Pilih dari Perangkat</label>
                            <span class="hint" data-avatar-filename>Belum ada file baru dipilih.</span>
                        </div>
                        @error('avatar')<span class="field-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="name">Nama lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="120">
                        @error('name')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="190">
                        @error('email')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="phone">No. WhatsApp</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="30" placeholder="08xxxxxxxxxx">
                        @error('phone')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="address">Alamat</label>
                        <textarea id="address" name="address" rows="3" maxlength="500" placeholder="Alamat lengkap Anda untuk pengiriman pesanan">{{ old('address', $user->address) }}</textarea>
                        @error('address')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </form>
            </div>

            <div class="card">
                <h2>Ganti password</h2>
                <form action="{{ route('account.password') }}" method="POST" novalidate>
                    @csrf @method('PUT')
                    <div class="form-group">
                        <label for="current_password">Password saat ini</label>
                        <input type="password" id="current_password" name="current_password" required autocomplete="current-password">
                        @error('current_password')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="password">Password baru</label>
                        <input type="password" id="password" name="password" required autocomplete="new-password" minlength="8">
                        @error('password')<span class="field-error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation">Ulangi password baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" minlength="8">
                    </div>
                    <button type="submit" class="btn btn-primary">Ganti Password</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
