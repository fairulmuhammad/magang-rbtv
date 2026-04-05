<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Analytics extends Model
{
    use HasFactory;

    protected $fillable = [
        'article_id',
        'ip_address',
        'user_agent',
        'viewed_at',
    ];

    protected $casts = [
        'viewed_at' => 'datetime',
    ];

    /**
     * Get the article that owns the analytics.
     */
    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    /**
     * Create a view record for an article.
     */
    public static function recordView($articleId, $ipAddress = null, $userAgent = null)
    {
        return self::create([
            'article_id' => $articleId,
            'ip_address' => $ipAddress ?? request()->ip(),
            'user_agent' => $userAgent ?? request()->userAgent(),
            'viewed_at' => now(),
        ]);
    }
}
