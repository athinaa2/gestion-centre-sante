<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    // patient_id, room_id, ends_at, status et status_justification
    // sont fixés par le serveur, jamais par le formulaire.
    public const STATUSES = [
        'pending' => 'En attente', 'confirmed' => 'Confirmé', 'postponed' => 'Reporté',
        'refused' => 'Refusé', 'cancelled' => 'Annulé', 'completed' => 'Terminé',
    ];

    // F2.8 : filtres de l'historique (médecin, examen, période).
    public function scopeFiltered($query, array $filters)
    {
        return $query
            ->when($filters['doctor_id'] ?? null, fn ($q, $id) => $q->where('doctor_id', $id))
            ->when($filters['exam_type_id'] ?? null, fn ($q, $id) => $q->where('exam_type_id', $id))
            ->when($filters['from'] ?? null, fn ($q, $date) => $q->whereDate('starts_at', '>=', $date))
            ->when($filters['to'] ?? null, fn ($q, $date) => $q->whereDate('starts_at', '<=', $date));
    }

    // RG5 : annulation jusqu'à $hours heures avant l'examen.
    public function isCancellable(int $hours): bool
    {
        return in_array($this->status, ['pending', 'confirmed', 'postponed'], true)
            && $this->starts_at > now()->addHours($hours);
    }

    protected $fillable = ['doctor_id', 'exam_type_id', 'starts_at', 'reason'];

    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime'];

    public function patient() { return $this->belongsTo(Patient::class); }
    public function doctor() { return $this->belongsTo(Doctor::class); }
    public function examType() { return $this->belongsTo(ExamType::class); }
    public function room() { return $this->belongsTo(Room::class); }
}
