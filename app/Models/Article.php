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
     * Get the workflow status badge color.
     */
    public function getWorkflowStatusColor(): string
    {
        return $this->getWorkflowStatusEnum()->color();
    }

    /**
     * Get the workflow status icon.
     */
    public function getWorkflowStatusIcon(): string
    {
        return $this->getWorkflowStatusEnum()->icon();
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
     * Scope for featured articles.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope for popular articles.
     */
    public function scopePopular($query)
    {
        return $query->where('is_popular', true);
    }

    /**
     * Scope for trending articles.
     */
    public function scopeTrending($query)
    {
        return $query->where('is_trending', true);
    }

    /**
     * Scope for ordered by priority.
     */
    public function scopeByPriority($query)
    {
        return $query->orderBy('display_priority', 'desc')
            ->orderBy('published_at', 'desc');
    }

    /**
     * Scope for searching articles.
     * Uses fulltext index on MySQL, falls back to LIKE on other databases.
     */
    public function scopeSearch($query, $term)
    {
        if (empty($term)) {
            return $query;
        }

        // Use fulltext search on MySQL for better performance
        if (config('database.default') === 'mysql') {
            return $query->whereRaw('MATCH(title, content) AGAINST(? IN BOOLEAN MODE)', [$term]);
        }

        // Fallback to LIKE search for other databases (e.g., SQLite in tests)
        return $query->where(function ($q) use ($term) {
            $q->where('title', 'LIKE', "%{$term}%")
                ->orWhere('content', 'LIKE', "%{$term}%");
        });
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Get view count for this article.
     */
    public function getViewCountAttribute()
    {
        if (array_key_exists('views_count', $this->attributes)) {
            return (int) $this->attributes['views_count'];
        }

        return $this->analytics()->count();
    }

    /**
     * Get the full URL for featured image.
     */
    public function getFeaturedImageUrlAttribute($value)
    {
        if (empty($value)) {
            return;
        }

        // If it's already a full URL, return as is (for backward compatibility)
        if (str_starts_with($value, 'http')) {
            return $value;
        }

        // If it starts with storage/, remove it to avoid double prefixing
        if (str_starts_with($value, 'storage/')) {
            $value = substr($value, 8);
        }

        return asset('storage/'.$value);
    }

    /**
     * Check if the featured image file exists in storage.
     */
    public function hasValidImageAttribute()
    {
        if (empty($this->getAttributes()['featured_image_url'])) {
            return false;
        }

        $rawValue = $this->getAttributes()['featured_image_url'];

        // Skip validation for external URLs
        if (str_starts_with($rawValue, 'http')) {
            return true;
        }

        // Check if file exists in storage
        return Storage::disk('public')->exists($rawValue);
    }

    /**
     * Get a static placeholder image URL.
     */
    public function getImagePlaceholderAttribute()
    {
        // Use a static placeholder that doesn't change on refresh
        return 'https://via.placeholder.com/800x400/3B82F6/FFFFFF?text='.urlencode('No Image');
    }

    /**
     * Get a small static placeholder image URL for thumbnails.
     */
    public function getSmallImagePlaceholderAttribute()
    {
        return 'https://via.placeholder.com/200x150/3B82F6/FFFFFF?text='.urlencode('No Image');
    }

        /**
         * Scope: Filter articles visible to a specific user based on role and workflow status.
         *
         * Visibility Rules:
         * DRAFT              → Writer (owner) + Admin (view only)
         * SUBMITTED          → Writer + Editor + Admin (no buttons)
         * UNDER_REVIEW       → Editor + Admin (no buttons)
         * REVISION_REQUESTED → Writer + Admin (no buttons)
         * REVISED            → Editor + Admin (no buttons)
         * APPROVED_BY_EDITOR → Editor (readonly) + Admin (no buttons)
         * FINAL_REVIEW       → Admin (full control) + Editor (readonly)
         * PUBLISHED          → All roles
         * ARCHIVED           → Editor + Admin (readonly)
         */
        public function scopeVisibleToUser($query, User $user)
        {
            if ($user->isAdmin()) {
                // Admin sees all articles
                return $query;
            }

            if ($user->isEditor()) {
                // Editor sees: Submitted, Under Review, Revised, Approved by Editor, Final Review (readonly), Published, Archived
                return $query->where(function ($q) {
                    $q->whereIn('workflow_status', [
                        WorkflowStatus::Submitted->value,
                        WorkflowStatus::UnderReview->value,
                        WorkflowStatus::Revised->value,
                        WorkflowStatus::ApprovedByEditor->value,
                        WorkflowStatus::FinalReview->value,
                        WorkflowStatus::Published->value,
                        WorkflowStatus::Archived->value,
                    ]);
                });
            }

            if ($user->isWriter()) {
                // Writer sees: Own Draft, Submitted (own), Revision Requested (own), Published
                return $query->where(function ($q) use ($user) {
                    $q->where(function ($subQ) use ($user) {
                        // Own draft articles
                        $subQ->where('user_id', $user->id)
                            ->where('workflow_status', WorkflowStatus::Draft->value);
                    })
                    ->orWhere(function ($subQ) use ($user) {
                        // Own submitted articles
                        $subQ->where('user_id', $user->id)
                            ->where('workflow_status', WorkflowStatus::Submitted->value);
                    })
                    ->orWhere(function ($subQ) use ($user) {
                        // Own revision requested articles
                        $subQ->where('user_id', $user->id)
                            ->where('workflow_status', WorkflowStatus::RevisionRequested->value);
                    })
                    ->orWhere(function ($subQ) use ($user) {
                        // Own revised articles (after submission)
                        $subQ->where('user_id', $user->id)
                            ->where('workflow_status', WorkflowStatus::Revised->value);
                    })
                    ->orWhere(function ($subQ) {
                        // Published articles (all writers can see)
                        $subQ->where('workflow_status', WorkflowStatus::Published->value);
                    });
                });
            }

            // Fallback: No visibility for unknown roles
            return $query->where('id', null);
        }

        /**
         * Helper: Check if a user can view this article.
         */
        public function isVisibleTo(User $user): bool
        {
            if ($user->isAdmin()) {
                return true;
            }

            $status = WorkflowStatus::from($this->workflow_status ?? WorkflowStatus::Draft->value);

            if ($user->isEditor()) {
                return in_array($status, [
                    WorkflowStatus::Submitted,
                    WorkflowStatus::UnderReview,
                    WorkflowStatus::Revised,
                    WorkflowStatus::ApprovedByEditor,
                    WorkflowStatus::FinalReview,
                    WorkflowStatus::Published,
                    WorkflowStatus::Archived,
                ], true);
            }

            if ($user->isWriter()) {
                // Writer can only see own articles (except published which is for all)
                if ($this->user_id !== $user->id && $status !== WorkflowStatus::Published) {
                    return false;
                }

                return in_array($status, [
                    WorkflowStatus::Draft,
                    WorkflowStatus::Submitted,
                    WorkflowStatus::RevisionRequested,
                    WorkflowStatus::Revised,
                    WorkflowStatus::Published,
                ], true);
            }

            return false;
        }
}
