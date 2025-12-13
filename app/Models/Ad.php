<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ad extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'image_url',
        'link_url',
        'position',
        'status',
        'clicks',
        'views',
        'last_clicked_at',
    ];

    protected $casts = [
        'last_clicked_at' => 'datetime',
    ];

    protected $appends = [
        'full_image_url',
    ];

    /**
     * Scope for active ads.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for ads by position.
     */
    public function scopePosition($query, $position)
    {
        return $query->where('position', $position);
    }

    /**
     * Get active ads by position with random ordering.
     */
    public static function getByPosition($position)
    {
        return self::active()
            ->position($position)
            ->inRandomOrder()
            ->get();
    }

    /**
     * Get the full URL for the ad image.
     */
    public function getFullImageUrlAttribute()
    {
        if (!$this->image_url) {
            return null;
        }

        // If it's already a full URL, return as-is
        if (str_starts_with($this->image_url, 'http') || str_starts_with($this->image_url, '//')) {
            return $this->image_url;
        }

        // Generate storage URL with asset() helper for full URL
        return asset(\Illuminate\Support\Facades\Storage::url($this->image_url));
    }

    /**
     * Get the image URL for use in templates.
     */
    public function getImageUrlAttribute($value)
    {
        return $value;
    }

    /**
     * Get ads for a specific position with caching.
     */
    public static function getCachedByPosition($position)
    {
        return cache()->remember("ads.{$position}", 300, function () use ($position) {
            return self::getByPosition($position);
        });
    }

    /**
     * Available ad positions.
     */
    public static function getPositions()
    {
        return [
            'header' => 'Header - Leaderboard (728×90)',
            'sidebar' => 'Sidebar Primary - Medium Rectangle (300×250)',
            'sidebar-secondary' => 'Sidebar Secondary - Medium Rectangle (300×250)',
            'footer' => 'Footer - Super Leaderboard (970×90)',
            'inline_content' => 'Homepage Inline - Leaderboard (728×90)',
            'article_top' => 'Article After Image - Large Rectangle (336×280)',
            'article_mid' => 'Article Mid Content - Medium Rectangle (300×250)',
            'article_bottom' => 'Article Before Related - Leaderboard (728×90)',
        ];
    }

    /**
     * Available ad statuses.
     */
    public static function getStatuses()
    {
        return [
            'active' => 'Active (Show ad)',
            'inactive' => 'Inactive (Hide ad)',
        ];
    }

    /**
     * Increment the view count for this ad.
     */
    public function incrementViews()
    {
        // Use non-blocking increment without reloading model
        static::where('id', $this->id)->increment('views');
    }

    /**
     * Increment the click count for this ad.
     */
    public function incrementClicks()
    {
        // Use non-blocking update without reloading model
        static::where('id', $this->id)->update([
            'clicks' => \DB::raw('clicks + 1'),
            'last_clicked_at' => now(),
        ]);
    }

    /**
     * Get the click-through rate (CTR) as a percentage.
     */
    public function getClickThroughRate()
    {
        if ($this->views === 0) {
            return 0;
        }

        return round(($this->clicks / $this->views) * 100, 2);
    }

    /**
     * Get a formatted CTR string.
     */
    public function getFormattedCtr()
    {
        return $this->getClickThroughRate().'%';
    }
}
