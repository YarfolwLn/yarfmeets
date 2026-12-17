<?php

return [
    'adminEmail' => 'admin@example.com',
    'senderEmail' => 'noreply@example.com',
    'senderName' => 'Example.com mailer',
    // Ключ PUBG API задается через .env / переменную окружения PUBG_API_KEY
    'pubgApiKey' => getenv('PUBG_API_KEY') ?: null,
];
