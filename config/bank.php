<?php

return [
    // Show OTP codes on screen instead of only in the mail log. Turn OFF in production.
    'demo_otp' => (bool) env('BANK_DEMO_OTP', env('APP_ENV') === 'local' && env('MAIL_MAILER', 'log') === 'log'),

    'locales' => [
        'en' => 'English',
        'es' => 'Español',
        'bn' => 'বাংলা',
        'hi' => 'हिन्दी',
    ],

    'countries' => [
        'Afghanistan','Albania','Algeria','Argentina','Australia','Austria','Bangladesh','Belgium','Brazil','Cameroon','Canada','Chile','China','Colombia','Denmark','Egypt','Ethiopia','Finland','France','Germany','Ghana','Greece','India','Indonesia','Ireland','Italy','Japan','Kenya','Malaysia','Mexico','Morocco','Netherlands','New Zealand','Nigeria','Norway','Pakistan','Peru','Philippines','Poland','Portugal','Qatar','Russia','Saudi Arabia','Senegal','Singapore','South Africa','South Korea','Spain','Sri Lanka','Sweden','Switzerland','Tanzania','Thailand','Turkey','Uganda','Ukraine','United Arab Emirates','United Kingdom','United States','Vietnam','Zambia','Zimbabwe',
    ],
];
