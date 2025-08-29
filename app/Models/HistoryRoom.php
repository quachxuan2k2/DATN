<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class HistoryRoom extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'history_rooms';

    protected $fillable = [
        'change',
        'username',
        'status_id',
        'timeat',
        'startat',
        'endsat',
        'descrition',
        'room_id',
    ];

    public function computerRoom()
    {
        return $this->belongsTo(ComputerRoom::class, 'room_id');
    }
    public function statusRooms()
    {
        return $this->belongsTo(StatusRooms::class, 'status_id');
    }
}
