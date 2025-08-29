<?php

namespace App\Models;
use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Builder;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
class Active extends Model
{
    use HasFactory, HasRecursiveRelationships,SoftDeletes;
    use SoftDeletes;
    static ?string $separator = '—';
    protected $fillable = [
        'title',
        'description',
        'slug',
        'content',
        'cover_path',
        'from_date',
        'to_date',
        'author_id',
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
