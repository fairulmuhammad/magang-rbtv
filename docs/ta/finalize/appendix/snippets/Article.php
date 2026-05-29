<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Enums\WorkflowStatus;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'content',
        'excerpt',
        'featured_image_url',
        'status',
        'workflow_status',
        'submitted_at',
        'reviewed_at',
        'approved_at',
        'reviewed_by',
        'approved_by',
        'published_at',
        'revision_notes',
        'revision_notes_updated_at',
        'is_featured',
        'is_popular',
        'is_trending',
        'display_priority',
        'views_count',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'approved_at' => 'datetime',
        'published_at' => 'datetime',
        'revision_notes_updated_at' => 'datetime',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title);
            }

            // Ensure user_id is set if not provided
            if (empty($article->user_id) && auth()->check()) {
                $article->user_id = auth()->id();
            }
        });

        static::updating(function ($article) {
            if ($article->isDirty('title') && !$article->isDirty('slug')) {
                $article->slug = Str::slug($article->title);
            }
        });
    }

    /**
     * Get the user that owns the article.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the category that owns the article.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * The tags that belong to the article.
     */
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    /**
     * Get the analytics for the article.
     */
    public function analytics()
    {
        return $this->hasMany(Analytics::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get the audit logs for this article.
     */
    public function auditLogs()
    {
        return $this->morphMany(AuditLog::class, 'target');
    }

    public function getWorkflowStatusEnum(): WorkflowStatus
    {
        return WorkflowStatus::from($this->workflow_status ?? WorkflowStatus::Draft->value);
    }

    /**
     * Get the human-readable workflow status label.
     */
    public function getWorkflowStatusLabel(): string
    {
        return $this->getWorkflowStatusEnum()->label();
    }

    /**
     * Scope for published articles.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /**
     * Get the full URL for featured image.
     */
    public function getFeaturedImageUrlAttribute($value)
    {
        if (empty($value)) {
            return;
        }

        if (str_starts_with($value, 'http')) {
            return $value;
        }

        if (str_starts_with($value, 'storage/')) {
            $value = substr($value, 8);
        }

        return asset('storage/'.$value);
    }
}
