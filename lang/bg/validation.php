<?php

return [
    'required' => 'Полето :attribute е задължително.',
    'string' => 'Полето :attribute трябва да е текст.',
    'integer' => 'Полето :attribute трябва да е цяло число.',
    'email' => 'Полето :attribute трябва да е валиден имейл.',
    'unique' => 'Вече съществува запис с това :attribute.',
    'exists' => 'Избраната стойност за :attribute е невалидна.',
    'confirmed' => 'Двете пароли не съвпадат.',
    'image' => 'Файлът трябва да е изображение.',
    'mimes' => 'Файлът трябва да е от тип: :values.',
    'dimensions' => 'Снимката трябва да е между 300x200 и 5000x5000 пиксела.',
    'uploaded' => 'Файлът не беше качен. Възможно е да е твърде голям.',
    'min' => [
        'numeric' => 'Полето :attribute трябва да е поне :min.',
        'string' => 'Полето :attribute трябва да е поне :min символа.',
    ],
    'max' => [
        'numeric' => 'Полето :attribute не може да е повече от :max.',
        'string' => 'Полето :attribute не може да е повече от :max символа.',
        'file' => 'Файлът не може да е по-голям от :max KB.',
    ],

    'attributes' => [
        'name' => 'име',
        'email' => 'имейл',
        'password' => 'парола',
        'founded_year' => 'година на основаване',
        'manufacturer_id' => 'производител',
        'car_model_id' => 'модел',
        'year' => 'година',
        'mileage' => 'километри',
        'image' => 'снимка',
    ],
];
