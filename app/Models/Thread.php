<?php

namespace App\Models;

use Database\Factories\ThreadFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

#[Fillable(['category_id', 'title', 'content', 'is_spoiler'])]
class Thread extends Model
{
    /** @use HasFactory<ThreadFactory> */
    use HasFactory, SoftDeletes;

    protected function excerpt(): Attribute
    {
        return Attribute::make(
            get: fn (): string => Str::limit(strip_tags($this->content), 340),
        );
    }

    /**
     * Get the model's attribute casts.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_spoiler' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function replies(): HasMany
    {
        return $this->hasMany(Reply::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'thread_tag')
            ->withPivot('is_primary');
    }

    public function votes(): HasMany
    {
        return $this->hasMany(ThreadVote::class);
    }

    public function bookmarkers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'thread_bookmarks')
            ->withPivot('bookmarked_at');
    }

    public function scopeWithBookmarkStatus(Builder $query, ?int $userId): Builder
    {
        return $query->withExists([
            'bookmarkers as is_bookmarked' => function (Builder $bookmarkers) use ($userId): void {
                $bookmarkers->where('users.id', $userId ?? 0);
            },
        ]);
    }

    public function reports(): MorphMany
    {
        return $this->morphMany(Report::class, 'reportable');
    }
}
