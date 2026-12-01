<?php

namespace App\Models;

use App\Models\Concerns\ResolvesMedia;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use ResolvesMedia;

    protected $fillable = ['title', 'caption', 'tag', 'image', 'sort_order', 'is_published'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->mediaUrl($this->image);
    }
}
