<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Image Driver
    |--------------------------------------------------------------------------
    |
    | This option controls the default image processing driver that will be
    | used when manipulating or converting images. This driver is always
    | utilized unless another driver is explicitly specified instead.
    |
    | Supported: "gd", "imagick"
    |
    */

    'default' => env('IMAGE_DRIVER', 'gd'),
    'sizes' => [
        '400' => [
            'w' => 400,
            'h' => 400,
            'quality' => '90',
            'path' => 'photos/400/'
        ],
        '200' => [
            'w' => 200,
            'h' => 200,
            'quality' => '85',
            'path' => 'photos/200/'
        ],
        '100' => [
            'w' => 100,
            'h' => 100,
            'quality' => '80',
            'path' => 'photos/100/'
        ]
    ]

];
