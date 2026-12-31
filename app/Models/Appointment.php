<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    // patient_id, room_id, ends_at, status et status_justification
    // sont fixés par le serveur, jamais par le formulaire.
    protected $fillable = ['doctor_id', 'exam_type_id', 'starts_at', 'reason'];

    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime'];

    public function patient() { return $this->belongsTo(Patient::class); }
    public function doctor() { return $this->belongsTo(Doctor::class); }
    public function examType() { return $this->belongsTo(ExamType::class); }
    public function room() { return $this->belongsTo(Room::class); }
}
