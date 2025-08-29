<?php

namespace App\Models;
use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Builder;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
class Computer extends Model
{
    use HasFactory, HasRecursiveRelationships,SoftDeletes;
    use SoftDeletes;
    static ?string $separator = '—';
    protected $fillable = [
        'name',
        'slug',
        'cpu',
        'main',
        'ram',
        'ssd',
        'vga',
        'room_id',
        'author_id',
    ];

    // public function cover(): BelongsTo
    // {
    //     return $this->belongsTo(Media::class, 'cover_path');
    // }
    public function room()
    {
        return $this->belongsTo(ComputerRoom::class, 'room_id');
    }
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
