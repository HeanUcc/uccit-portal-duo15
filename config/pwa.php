<?php

// This file contains the configuration settings for the erag/laravel-pwa package.

// It defines the portal's application name, display name, colours, description,

// and the icons used when the website is installed as a Progressive Web App (PWA).

// The colours are based on the our original Assignment 2 portal design, which uses crimson (#5a1515)

// for the header and a light background for the rest of the application.

// These are the configuration settings for the erag/laravel-pwa package.


return [  // Returns the PWA configuration settings as a array.
    
    'install-button' => false, // Disables the package's floating install button because it overlaps the email button. Users can still install the portal using the browser's install option.
    
    'manifest' => [  // Contains the application details that are used to generate public/manifest.json.
    
        'name' => 'UCC IT Portal',   // Sets the full name of the application.
        
        'short_name' => 'UCC IT',  // Sets the shorter name displayed below the application icon.
        
        'background_color' => '#f3f6fa', // Sets the background colour displayed while the application is loading.
        
        'display' => 'standalone',   // Makes the application open in its own window without the normal browser address bar.
        
        'description' => 'UCC Department of Information Technology portal.', // Provides a short description of the application.
        
        'theme_color' => '#5a1515',   // Sets the theme colour used for the browser toolbar and application interface.
        
        'icons' => [ // Lists the application icons and their required sizes.
            ['src' => 'logo-192.png', 'sizes' => '192x192', 'type' => 'image/png'], // This defines the 192-by-192 pixel PNG icon we use for application.
            ['src' => 'logo-512.png', 'sizes' => '512x512', 'type' => 'image/png'],  // This also defines the 512-by-512 pixel PNG icon we use for the application.
        ],
    ],
    'debug' => false, // Disables debug mode for the application configuration.
    
    'livewire-app' => false, // Indicates that the portal does not use Livewire.
]; 
