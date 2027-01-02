<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    public $timestamps = false;

    protected $fillable = ['name'];

    public function rooms() { return $this->hasMany(Room::class); }
    public function nurses() { return $this->hasMany(Nurse::class); }
}
