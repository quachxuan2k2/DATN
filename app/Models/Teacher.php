<?php

namespace App\Models;

use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use HasFactory, SoftDeletes;


    public function scopePinned(Builder $query): void
    {
        $query->orderByDesc('is_pinned');
    }
    protected $fillable = [
        'name',
        'slug',
        'address',
        'position_id',
        'date',
        'degree',
        'phone',
        'email',
        'link_facebook',
        'link_insta',
        'progress_teach',
        'cover_path',
        'reseach_area',
        'is_pinned',
        'is_cover_visible',
    ];

    public function cover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_path');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class, 'position_id');
    }
}
