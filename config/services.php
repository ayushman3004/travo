<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key'    => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel'              => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | OpenWeather API Configuration
    |--------------------------------------------------------------------------
    |
    | Used by the WeatherService to fetch real-time weather data for
    | destination locations. Get a free API key at openweathermap.org.
    |
    */

    'openweather' => [
        'key'      => env('OPENWEATHER_API_KEY'),
        'base_url' => 'https://api.openweathermap.org/data/2.5',
    ],

    /*
    |--------------------------------------------------------------------------
    | Google Gemini API Configuration
    |--------------------------------------------------------------------------
    |
    | Used by the OpenAITravelService to generate AI-powered travel itineraries
    | via Google Gemini. Get a free API key at aistudio.google.com.
    |
    */

    'gemini' => [
        'key' => env('GEMINI_API_KEY'),
    ],

];
