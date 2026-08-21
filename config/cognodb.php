<?php

// CognoDB Cloud connection settings, read from the .env file.
return [

    'uri' => env('COGNODB_URI'),

    'username' => env('COGNODB_USERNAME', 'cognodb'),

    'password' => env('COGNODB_PASSWORD'),

];
