<?php
declare(strict_types=1);

function site(string $key): string
{
    $d = [
        'name'      => 'Vignobles Labuzan',
        'tagline'   => t('Famille vigneronne depuis 1847', 'Winegrowing family since 1847'),
        'street'    => '6C, rue du Mirail',
        'zip'       => '33640',
        'city'      => 'Portets',
        'country'   => 'France',
        'phone'     => '05 56 67 15 70',
        'email'     => 'contact@vignobles-labuzan.fr',
        'calendly'  => 'https://calendly.com/contact-vignobles-labuzan/visite-privative-degustation-chateau-des-gravieres',
        'health'    => t("L'abus d'alcool est dangereux pour la santé, à consommer avec modération.", 'Alcohol abuse is dangerous for your health. Please drink responsibly.'),
    ];
    $v = config('site.' . $key);
    return is_string($v) && $v !== '' ? $v : ($d[$key] ?? '');
}

function site_address(): string
{
    return site('street') . ', ' . site('zip') . ' ' . site('city');
}

function cellar_hours(): array
{
    return [
        'days'  => t('Du lundi au vendredi', 'Monday to Friday'),
        'slots' => t('8 h – 13 h et 14 h – 16 h 30', '8 am – 1 pm and 2 pm – 4.30 pm'),
        'note'  => t('Autres créneaux sur rendez-vous.', 'Other times by appointment.'),
        'schema' => ['Mo-Fr 08:00-13:00', 'Mo-Fr 14:00-16:30'],
    ];
}

function chateaux(): array
{
    return [
        'gravieres' => [
            'name'      => 'Château des Gravières',
            'route'     => 'gravieres',
            'kicker'    => t('Notre propriété historique', 'Our historic estate'),
            'signature' => t('Le berceau de notre histoire familiale.', 'Where our family story began.'),
            'hue'       => 'var(--vert)',
        ],
        'martignac' => [
            'name'      => 'Château Martignac',
            'route'     => 'martignac',
            'kicker'    => t('Un terroir de caractère', 'A terroir of character'),
            'signature' => t('Une autre expression des Graves.', 'Another expression of the Graves.'),
            'hue'       => 'var(--ardoise)',
        ],
    ];
}

function maps_url(): string
{
    return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(site('name') . ', ' . site_address());
}

function maps_embed_url(): string
{
    $q = rawurlencode(site('name') . ', ' . site_address());
    $key = trim((string)config('google_maps_key', ''));
    if ($key !== '') return 'https://www.google.com/maps/embed/v1/place?key=' . rawurlencode($key) . '&q=' . $q . '&zoom=14&language=' . lang();
    return 'https://maps.google.com/maps?q=' . $q . '&z=14&hl=' . lang() . '&output=embed';
}
