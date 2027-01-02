<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamType extends Model
{
    public $timestamps = false;

    protected $fillable = ['name', 'duration_minutes', 'preparation', 'specialty_id', 'device_type', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'duration_minutes' => 'integer'];

    public function specialty() { return $this->belongsTo(Specialty::class); }

    // Salles compatibles : même type d'appareil
    public function rooms() { return $this->hasMany(Room::class, 'device_type', 'device_type'); }
}
