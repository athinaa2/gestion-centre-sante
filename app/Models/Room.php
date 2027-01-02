<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    public const DEVICE_TYPES = [
        'mri' => 'IRM', 'ct' => 'Scanner', 'ultrasound' => 'Échographie',
        'dxa' => 'Ostéodensitométrie', 'interventional' => 'Interventionnel',
        'mammography' => 'Mammographie', 'xray' => 'Radiographie', 'dental' => 'Imagerie dentaire',
    ];

    public const STATUSES = ['active' => 'Active', 'maintenance' => 'En maintenance', 'inactive' => 'Hors service'];

    public $timestamps = false;

    protected $fillable = ['name', 'device_type', 'service_id', 'status'];

    public function service() { return $this->belongsTo(Service::class); }
    public function appointments() { return $this->hasMany(Appointment::class); }
}
