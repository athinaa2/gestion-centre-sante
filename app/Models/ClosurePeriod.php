<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClosurePeriod extends Model
{
    public $timestamps = false;

    protected $fillable = ['starts_at', 'ends_at', 'reason', 'room_id'];

    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime'];

    // room_id NULL = tout le centre
    public function room() { return $this->belongsTo(Room::class); }
}
