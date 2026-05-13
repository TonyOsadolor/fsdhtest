<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Admin Configuration
    |--------------------------------------------------------------------------
    |
    | This value is the configuration for the admin user. You can set the default
    | email and password for the admin user here. Make sure to change these values
    | in a production environment to ensure the security of your application.
    |
    */

    /**
     * Admin email value
     */
    'email' => env('ADMIN_EMAIL', 'admin@example.com'),


    /**
     * Admin password value
     */
    'password' => env('ADMIN_PASSWORD', 'dontsuggestforme'),

];
