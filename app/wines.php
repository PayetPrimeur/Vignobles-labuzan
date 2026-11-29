<?php
declare(strict_types=1);

function wines(): array
{
    return [
        'gravieres-grand-vin-rouge' => [
            'name'        => 'Château des Gravières Grand Vin Rouge',
            'short'       => t('Grand Vin Rouge', 'Grand Vin Red'),
            'chateau'     => 'gravieres',
            'color'       => 'rouge',
            'appellation' => 'Graves',
            'signature'   => t("L'élégance en héritage", 'Elegance as a heritage'),
            'approved'    => true,
            'vintage'     => 2022,
        ],
        'gravieres-grand-vin-blanc' => [
            'name'        => 'Château des Gravières Grand Vin Blanc',
            'short'       => t('Grand Vin Blanc', 'Grand Vin White'),
            'chateau'     => 'gravieres',
            'color'       => 'blanc',
            'appellation' => 'Graves',
            'signature'   => t('La lumière en héritage', 'Light as a heritage'),
            'approved'    => false,
            'vintage'     => 2025,
        ],
        'la-grave-singalier' => [
            'name'        => 'La Grave Singalier',
            'short'       => 'La Grave Singalier',
            'chateau'     => 'gravieres',
            'color'       => 'rouge',
            'appellation' => 'Bordeaux Supérieur',
            'signature'   => t('Au fil de la Garonne', 'Along the Garonne'),
            'approved'    => false,
            'vintage'     => 2023,
        ],
        'gravea' => [
            'name'        => 'Gravéa',
            'short'       => 'Gravéa',
            'chateau'     => 'gravieres',
            'color'       => 'rouge',
            'appellation' => '',
            'signature'   => t("L'émotion à l'état pur", 'Pure emotion'),
            'approved'    => true,
            'vintage'     => 2022,
        ],
        'martignac-rouge' => [
            'name'        => 'Château Martignac Rouge',
            'short'       => t('Martignac Rouge', 'Martignac Red'),
            'chateau'     => 'martignac',
            'color'       => 'rouge',
            'appellation' => 'Graves',
            'signature'   => t('La profondeur prend racine', 'Depth takes root'),
            'approved'    => false,
            'vintage'     => 2022,
        ],
        'martignac-blanc' => [
            'name'        => 'Château Martignac Blanc',
            'short'       => t('Martignac Blanc', 'Martignac White'),
            'chateau'     => 'martignac',
            'color'       => 'blanc',
            'appellation' => 'Graves',
            'signature'   => t('La lumière dans la profondeur', 'Light within depth'),
            'approved'    => false,
            'vintage'     => 2025,
        ],
    ];
}

function wine(string $slug): ?array
{
    $w = wines()[$slug] ?? null;
    return $w ? $w + ['slug' => $slug] : null;
}

function wines_of(string $chateau): array
{
    $out = [];
    foreach (wines() as $slug => $w) if ($w['chateau'] === $chateau) $out[$slug] = $w + ['slug' => $slug];
    return $out;
}

function wine_color_label(string $color): string
{
    return $color === 'blanc' ? t('Blanc', 'White') : t('Rouge', 'Red');
}
