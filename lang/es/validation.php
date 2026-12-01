<?php

return [
    'required'  => 'El campo :attribute es obligatorio.',
    'string'    => 'El campo :attribute debe ser texto.',
    'email'     => 'El campo :attribute debe ser un correo válido.',
    'unique'    => 'El :attribute ya está registrado.',
    'confirmed' => 'La confirmación de :attribute no coincide.',
    'in'        => 'El valor seleccionado en :attribute no es válido.',
    'min'       => ['string' => 'El campo :attribute debe tener al menos :min caracteres.'],
    'max'       => ['string' => 'El campo :attribute no debe superar los :max caracteres.'],
    'password'  => [
        'letters' => 'La :attribute debe contener al menos una letra.',
        'mixed' => 'La :attribute debe contener mayúsculas y minúsculas.',
        'numbers' => 'La :attribute debe contener al menos un número.',
        'symbols' => 'La :attribute debe contener al menos un símbolo.',
        'uncompromised' => 'La :attribute aparece en una filtración de datos. Elige otra.',
    ],
    'attributes' => [],
];
