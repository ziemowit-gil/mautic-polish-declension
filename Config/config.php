<?php

declare(strict_types=1);

return [
    'name'        => 'Odmiana imion (polska deklinacja)',
    'description' => 'Tokeny {polish_firstname_<przypadek>} z imieniem kontaktu odmienionym przez przypadki, w mailach i na stronach docelowych. Odmiana lokalna, bez zewnętrznych API.',
    'version'     => '1.0.0',
    'author'      => 'Fundacja FEER',

    'parameters' => [
        // Własne wyjątki, np. w config/local.php:
        // 'polish_declension_exceptions' => [
        //     'Zdzich' => ['wolacz' => 'Zdzichu'],
        //     'Nel'    => ['Neli', 'Neli', 'Nel', 'Nel', 'Neli', 'Nelu'], // D, C, B, N, Msc, W
        // ],
        'polish_declension_exceptions' => [],
    ],
];
