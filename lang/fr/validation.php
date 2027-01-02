<?php

return [
    'required' => 'Le champ :attribute est obligatoire.',
    'email' => 'Le champ :attribute doit être une adresse e-mail valide.',
    'confirmed' => 'La confirmation du :attribute ne correspond pas.',
    'current_password' => 'Le mot de passe actuel est incorrect.',
    'min' => ['string' => 'Le champ :attribute doit contenir au moins :min caractères.'],
    'max' => ['string' => 'Le champ :attribute ne doit pas dépasser :max caractères.'],
    'password' => [
        'uncompromised' => 'Ce mot de passe est trop courant ou a déjà été divulgué. Choisissez-en un autre.',
    ],
    'unique' => 'Cette valeur (:attribute) est déjà utilisée.',
    'exists' => 'Le champ :attribute sélectionné est invalide.',
    'in' => 'Le champ :attribute sélectionné est invalide.',
    'string' => 'Le champ :attribute doit être un texte.',
    'integer' => 'Le champ :attribute doit être un nombre entier.',
    'date' => 'Le champ :attribute doit être une date valide.',
    'before' => 'Le champ :attribute doit être une date antérieure à :date.',
    'after' => 'Le champ :attribute doit être une date postérieure à :date.',
    'regex' => 'Le format du champ :attribute est invalide.',
    'attributes' => [
        'last_name' => 'nom',
        'first_name' => 'prénom',
        'phone' => 'téléphone',
        'birth_date' => 'date de naissance',
        'gender' => 'sexe',
        'role' => 'rôle',
        'rejection_reason' => 'motif du refus',
        'email' => 'adresse e-mail',
        'password' => 'mot de passe',
        'current_password' => 'mot de passe actuel',
    ],
];