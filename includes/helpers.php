<?php 
declare(strict_types=1);

/** HTML escape */
if (!function_exists('h')) {
    function h(string $s): string
    {
        return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }
}

/** UK date/time formatter (safe) */
if (!function_exists('uk_datetime')) {
    function uk_datetime(?string $ts = null): string
    {
        if ($ts === null || trim($ts) === '') return '';

        try {
            $dt = new DateTime($ts);
            $dt->setTimezone(new DateTimeZone('Europe/London'));
            return $dt->format('d/m/Y H:i');
        } catch (Throwable $e) {
            return '';
        }
    }
}

/** Asset version (cache busting) */
if (!function_exists('asset_ver')) {
    function asset_ver(string $pathOnDisk): string
    {
        $t = @filemtime($pathOnDisk);
        return $t ? (string)$t : '1';
    }
}

/** Generate reference ID */
if (!function_exists('make_ref')) {
    function make_ref(string $prefix): string
    {
        return $prefix . '-' . date('Ymd-His') . '-' . random_int(100, 999);
    }
}

/** Ensure data directory exists */
if (!function_exists('ensure_data_dir')) {
    function ensure_data_dir(?string $dir = null): string
    {
        if ($dir === null) {
            $dir = __DIR__ . '/../data';
        }

        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        return $dir;
    }
}
