<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Version minimale, à compléter ou remplacer par la personne chargée du dossier patient.
class Patient extends Model
{
    protected $fillable = [];

    protected $casts = ['birth_date' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
    public function appointments() { return $this->hasMany(Appointment::class); }
}
