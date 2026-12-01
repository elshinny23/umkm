@if (session('success'))
    <div class="alert alert-success" role="status" data-autohide>
        <x-icon name="check" /> <span>{{ session('success') }}</span>
        <button type="button" class="alert-close" aria-label="Tutup" data-dismiss>&times;</button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-error" role="alert">
        <x-icon name="alert" /> <span>{{ session('error') }}</span>
        <button type="button" class="alert-close" aria-label="Tutup" data-dismiss>&times;</button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-error" role="alert">
        <x-icon name="alert" />
        <div>
            <strong>Mohon periksa kembali isian Anda:</strong>
            <ul class="alert-list">
                @foreach ($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
