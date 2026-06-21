<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Icon Sets
    |--------------------------------------------------------------------------
    |
    | Register our own SVG icons (resources/icons) as a Blade Icons set named
    | "lucide" so they can be referenced by name (e.g. "lucide-message-circle-more")
    | in places that resolve icons through Blade Icons, such as Filament's
    | navigation icons. Heroicons are registered separately by their own
    | package, so this does not affect them.
    |
    */

    'sets' => [

        'lucide' => [
            'path' => 'resources/icons',
            'prefix' => 'lucide',
        ],

    ],

];
