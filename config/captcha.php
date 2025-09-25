<?php

return [
    'disable' => env('CAPTCHA_DISABLE', false),
    // digits only
    'characters' => ['2','3','4','5','6','7','8','9'],
    'default' => [
        'length' => 5, // shorter length
        'width' => 130,
        'height' => 46,
        'quality' => 90,
        'math' => false,
        'expire' => 120, // validity seconds
        'encrypt' => false,
    ],
    'math' => [
        'length' => 5,
        'width' => 120,
        'height' => 36,
        'quality' => 90,
        'math' => true,
    ],
    'flat' => [
        'length' => 5,
        'width' => 160,
        'height' => 46,
        'quality' => 90,
        'lines' => 5,
        'bgImage' => false,
        'bgColor' => '#ecf2f4',
        'fontColors' => ['#2c3e50', '#c0392b', '#16a085', '#8e44ad', '#303f9f', '#f57c00', '#795548'],
        'contrast' => -5,
    ],
    'mini' => [
        'length' => 3,
        'width' => 70,
        'height' => 32,
    ],
    'inverse' => [
        'length' => 5,
        'width' => 120,
        'height' => 36,
        'quality' => 90,
        'sensitive' => true,
        'angle' => 12,
        'sharpen' => 10,
        'blur' => 2,
        'invert' => true,
        'contrast' => -5,
    ]
];
