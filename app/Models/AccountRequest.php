<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccountRequest extends Model
{
    // Statut et décision ne sont jamais remplissables depuis un formulaire.
    protected $fillable = ['last_name', 'first_name', 'email', 'phone', 'birth_date', 'gender'];

    protected function casts(): array
    {
        return ['birth_date' => 'date', 'reviewed_at' => 'datetime'];
    }
}
