<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    public $timestamps = false;

    protected $fillable = ['name', 'device_type', 'service_id', 'status'];

    public function service() { return $this->belongsTo(Service::class); }
    public function appointments() { return $this->hasMany(Appointment::class); }
}
