<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorAvailability extends Model
{
    public $timestamps = false;

    protected $fillable = ['doctor_id', 'weekday', 'start_time', 'end_time'];

    public function doctor() { return $this->belongsTo(Doctor::class); }
}
