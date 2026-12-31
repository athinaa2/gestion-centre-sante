<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Specialty extends Model
{
    public $timestamps = false;

    protected $fillable = ['name'];

    public function doctors() { return $this->hasMany(Doctor::class); }
    public function examTypes() { return $this->hasMany(ExamType::class); }
}
