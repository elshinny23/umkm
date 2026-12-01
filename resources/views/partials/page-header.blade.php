<section class="page-header">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            @foreach (($crumbs ?? []) as $crumb)
                <span aria-hidden="true">/</span>
                @if (! empty($crumb[1]))
                    <a href="{{ $crumb[1] }}">{{ $crumb[0] }}</a>
                @else
                    <span aria-current="page">{{ $crumb[0] }}</span>
                @endif
            @endforeach
        </nav>
        <h1>{{ $title }}</h1>
        @isset($subtitle)
            <p class="lead">{{ $subtitle }}</p>
        @endisset
    </div>
</section>
