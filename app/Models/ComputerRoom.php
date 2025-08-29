<?php

namespace App\Models;

use Awcodes\Curator\Models\Media;
use Illuminate\Database\Eloquent\Builder;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Staudenmeir\LaravelAdjacencyList\Eloquent\HasRecursiveRelationships;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ComputerRoom extends Model
{
    use HasFactory, HasRecursiveRelationships, SoftDeletes;
    use SoftDeletes;
    static ?string $separator = '—';
    protected $fillable = [
        'name',
        'quantity',
        'address',
        'quanlity',
        'descrption',
        'author_id',
    ];
    public function computers()
    {
        return $this->hasMany(Computer::class, 'room_id');
    }
    public function latestStatus()
    {
        return $this->hasOne(HistoryRoom::class, 'room_id')
            ->latestOfMany('created_at'); // Lấy giá trị theo created_at gần nhất
    }

    public function room()
    {
        return $this->belongsTo(ComputerRoom::class, 'room_id');
    }
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
