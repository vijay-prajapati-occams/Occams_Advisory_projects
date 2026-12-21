<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Podcast extends Model
{
    use HasFactory;

    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        $url = trim((string) ($this->youtube_url ?? ''));

        if ($url === '') {
            return null;
        }

        if (preg_match('~(?:youtube\.com/watch\?v=|youtube\.com/embed/|youtu\.be/)([^&?/]+)~', $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        if (Str::startsWith($url, 'https://www.youtube.com/embed/')) {
            return $url;
        }

        return null;
    }

    public function hasYoutubeVideo(): bool
    {
        return $this->youtube_embed_url !== null;
    }

    public function category(): HasOne
    {
        return $this->hasOne(PodcastCategory::class,'id','podcast_category_id');
    }
}
