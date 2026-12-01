@if ($video->embed_url)
    <div class="video-frame">
        <iframe src="{{ $video->embed_url }}" title="{{ $video->title }}" loading="lazy"
                allow="accelerometer; encrypted-media; gyroscope; picture-in-picture"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
    </div>
@elseif ($video->file_url)
    <div class="video-frame">
        <video controls preload="metadata" playsinline @if ($video->thumbnail) poster="{{ $video->thumbnail_url }}" @endif>
            <source src="{{ $video->file_url }}{{ $video->thumbnail ? '' : '#t=0.1' }}" type="video/mp4">
            Browser Anda tidak mendukung pemutaran video.
        </video>
    </div>
@else
    <div class="video-frame video-empty">
        <x-icon name="video" /> <span>Video belum tersedia</span>
    </div>
@endif
