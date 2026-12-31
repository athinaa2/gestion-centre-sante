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
    'attributes' => [
        'email' => 'adresse e-mail',
        'password' => 'mot de passe',
        'current_password' => 'mot de passe actuel',
    ],
];
