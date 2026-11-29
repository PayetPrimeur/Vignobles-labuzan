<?php
declare(strict_types=1);

const FORM_MIN_SECONDS = 4;

function form_token(): string
{
    $t = (string)time();
    return $t . '.' . hash_hmac('sha256', $t, (string)config('install_key', ''));
}

function form_token_age(string $tok): ?int
{
    if (!preg_match('/^(\d{9,12})\.([a-f0-9]{64})$/', $tok, $m)) return null;
    if (!hash_equals(hash_hmac('sha256', $m[1], (string)config('install_key', '')), $m[2])) return null;
    return time() - (int)$m[1];
}

function form_ip_hash(): string
{
    return hash_hmac('sha256', client_ip(), (string)config('install_key', ''));
}
