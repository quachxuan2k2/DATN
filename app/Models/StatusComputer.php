<?php

namespace App\Models;

use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Builder;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class StatusComputer extends Model
{
    use HasFactory, HasRecursiveRelationships, SoftDeletes;
    use SoftDeletes;
    static ?string $separator = '—';
    protected $fillable = [
        'status',
        'computer_id',
        'description',
    ];
    public function computer()
    {
        return $this->belongsTo(Computer::class);
    }
}
