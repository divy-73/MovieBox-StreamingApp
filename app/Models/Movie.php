<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'language', 'type', 'category', 'genre', 'cast', 'description', 'poster_url', 'video_url', 'release_date', 'is_featured'
    ];

    protected $casts = [
        'release_date' => 'date',
        'is_featured' => 'boolean',
    ];

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function watchlists()
    {
        return $this->hasMany(Watchlist::class);
    }

    /**
     * Average rating (0-5). Uses the pre-loaded withAvg() value when present
     * so listing pages do not run one query per card.
     */
    public function averageRating()
    {
        if (array_key_exists('ratings_avg_rating', $this->attributes)) {
            return (float) $this->attributes['ratings_avg_rating'];
        }

        return (float) ($this->ratings()->avg('rating') ?: 0);
    }

    public function ratingsTotal(): int
    {
        return array_key_exists('ratings_count', $this->attributes)
            ? (int) $this->attributes['ratings_count']
            : $this->ratings()->count();
    }

    /* ---------- Presentation helpers ---------- */

    /**
     * Poster image URL. Order: a real image URL / uploaded file in poster_url,
     * then a file in public/posters named after the title, otherwise null
     * (the UI then draws a generated poster).
     */
    public function getPosterAttribute(): ?string
    {
        $url = trim((string) $this->poster_url);

        if ($url !== '') {
            $path = parse_url($url, PHP_URL_PATH) ?: '';
            $isImage = (bool) preg_match('/\.(jpe?g|png|webp|gif|avif)$/i', $path)
                || str_contains($url, 'upload.wikimedia.org')
                || str_contains($url, 'image.tmdb.org');

            if ($isImage) {
                return str_starts_with($url, '/') ? asset(ltrim($url, '/')) : $url;
            }
        }

        $safe = preg_replace('/[^A-Za-z0-9_\-\s:]/', '', $this->title);
        $safe = trim(str_replace(':', ' -', $safe));
        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            if ($safe !== '' && is_file(public_path("posters/{$safe}.{$ext}"))) {
                return asset('posters/' . rawurlencode($safe) . '.' . $ext);
            }
        }

        return null;
    }

    /** Two deterministic hues so every title without a poster still looks designed. */
    public function getHueAttribute(): int
    {
        return crc32($this->title) % 360;
    }

    public function getYearAttribute(): ?string
    {
        return $this->release_date?->format('Y');
    }

    public function getGenreListAttribute(): array
    {
        return collect(explode(',', (string) $this->genre))
            ->map(fn ($g) => trim($g))
            ->filter()
            ->values()
            ->all();
    }

    public function getCastListAttribute(): array
    {
        return collect(explode(',', (string) $this->cast))
            ->map(fn ($g) => trim($g))
            ->filter()
            ->values()
            ->all();
    }

    /** One-word verdict from the average user rating (1-5). */
    public function getVerdictAttribute(): ?array
    {
        $avg = $this->averageRating();

        if ($avg <= 0) {
            return null;
        }

        return match (true) {
            $avg >= 4.5 => ['label' => 'Absolute Cinema', 'tone' => 'gold'],
            $avg >= 3.5 => ['label' => 'Worth the Hype', 'tone' => 'green'],
            $avg >= 2.5 => ['label' => 'Popcorn Flick', 'tone' => 'amber'],
            default => ['label' => 'Snoozefest', 'tone' => 'slate'],
        };
    }

    /** YouTube watch/short/embed links -> embeddable URL. */
    public function getEmbedUrlAttribute(): ?string
    {
        $url = trim((string) $this->video_url);
        if ($url === '') {
            return null;
        }

        if (preg_match('~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{6,})~', $url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1];
        }

        return $url;
    }

    public function getYoutubeIdAttribute(): ?string
    {
        return preg_match('~/embed/([A-Za-z0-9_-]{6,})~', (string) $this->embed_url, $m) ? $m[1] : null;
    }

    public function getBlurbAttribute(): string
    {
        if (filled($this->description)) {
            return $this->description;
        }

        $genre = $this->genre ? Str::lower($this->genre) : 'story';
        $lead = $this->cast_list[0] ?? null;

        return trim(sprintf(
            'A %s %s%s. Full synopsis coming soon.',
            $this->language,
            $this->type === 'Web Series' ? 'web series' : 'film',
            $lead ? " led by {$lead}" : ''
        )) . ($this->genre ? " Genre: {$this->genre}." : '');
    }

    /* ---------- Query scopes ---------- */

    public function scopeFilter($query, array $f)
    {
        return $query
            ->when($f['search'] ?? null, function ($q, $s) {
                $q->where(function ($q) use ($s) {
                    $q->where('title', 'like', "%{$s}%")
                        ->orWhere('description', 'like', "%{$s}%")
                        ->orWhere('cast', 'like', "%{$s}%")
                        ->orWhere('genre', 'like', "%{$s}%");
                });
            })
            ->when($f['category'] ?? null, fn ($q, $v) => $q->where('category', $v))
            ->when($f['type'] ?? null, fn ($q, $v) => $q->where('type', $v))
            ->when($f['language'] ?? null, fn ($q, $v) => $q->where('language', $v))
            ->when($f['genre'] ?? null, fn ($q, $v) => $q->where('genre', 'like', "%{$v}%"));
    }
}
