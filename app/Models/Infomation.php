<?php

namespace App\Models;

use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Infomation extends Model
{
    use HasFactory, SoftDeletes;


    public function scopePinned(Builder $query): void
    {
        $query->orderByDesc(column: 'is_pinned');
    }


    /**
     * The model's default values for attributes.
     *
     * @var array
     */
    protected $attributes = [
        'description' => '',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title',
        'slug',
        'description',
        'content',
        'view',
        'type',
        'cover_path',
        'author_id',
        'is_pinned',
    ];

    public function cover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_path');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
