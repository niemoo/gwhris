<?php

/**
 * Cek apakah user punya akses tertentu ke sebuah menu
 * Contoh: can('masterobat', 'write')
 */
function can(string $appid, string $action = 'read'): bool
{
    $permissions = session()->get('permissions');

    if (empty($permissions)) return false;

    // Super admin bisa semua
    if (isset($permissions['all']) && $permissions['all'] === true) {
        return true;
    }

    return isset($permissions[$appid]) && in_array($action, $permissions[$appid]);
}

/**
 * Cek apakah user punya akses read ke menu (untuk tampilkan di sidebar)
 */
function canAccess(string $appid): bool
{
    return can($appid, 'read');
}