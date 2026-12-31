<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nurse extends Model
{
    protected $fillable = ['user_id', 'service_id'];

    public function user() { return $this->belongsTo(User::class); }
    public function service() { return $this->belongsTo(Service::class); }
    public function patients() { return $this->belongsToMany(Patient::class, 'nurse_patient'); }
}
