<?php

namespace App\Models;

use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Builder;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class HistoryStatus extends Model
{
    use HasFactory, HasRecursiveRelationships, SoftDeletes;
    use SoftDeletes;
    static ?string $separator = '—';
    protected $fillable = [
        'change',
        'username',
        'description',
        'computer_id',
    ];
    public function computer()
    {
        return $this->hasOne(Computer::class, 'id', 'computer_id');
    }
}
