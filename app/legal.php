<?php
declare(strict_types=1);

function legal(string $k): string
{
    $v = trim((string)(config('legal', [])[$k] ?? ''));
    if ($v === '' && $k === 'company') return site('name');
    if ($v === '' && $k === 'address') return site_address();
    if ($v === '' && $k === 'dpo_email') return (string)config('contact_email', site('email'));
    return $v;
}

function legal_or_todo(string $k): string
{
    $v = legal($k);
    return $v !== '' ? e($v) : '<span class="todo">' . e(t('à compléter', 'to be completed')) . '</span>';
}
