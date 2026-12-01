<?php

namespace App\Models;

use App\Models\Concerns\ResolvesMedia;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use ResolvesMedia;

    public const YOUTUBE_REGEX = '~^https?://(?:www\.|m\.)?(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})(?:[?&#].*)?$~';

    protected $fillable = [
        'title', 'description', 'source_type', 'youtube_url', 'file_path',
        'thumbnail', 'sort_order', 'is_published',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /** ID video YouTube (11 karakter) atau null. Hanya domain YouTube yang diterima. */
    public function getYoutubeIdAttribute(): ?string
    {
        if ($this->source_type !== 'youtube' || ! $this->youtube_url) {
            return null;
        }

        return preg_match(self::YOUTUBE_REGEX, $this->youtube_url, $m) ? $m[1] : null;
    }

    public function getEmbedUrlAttribute(): ?string
    {
        return $this->youtube_id
            ? 'https://www.youtube-nocookie.com/embed/'.$this->youtube_id
            : null;
    }

    public function getFileUrlAttribute(): ?string
    {
        return $this->source_type === 'file' ? $this->mediaUrl($this->file_path, null) : null;
    }

    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail) {
            return $this->mediaUrl($this->thumbnail);
        }

        if ($this->youtube_id) {
            return 'https://img.youtube.com/vi/'.$this->youtube_id.'/hqdefault.jpg';
        }

        return asset('images/placeholder.svg');
    }
}
