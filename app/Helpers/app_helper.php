<?php

if (! function_exists('rupiah')) {
    function rupiah($amount, bool $prefix = true): string
    {
        $formatted = number_format((float) $amount, 0, ',', '.');
        return $prefix ? 'Rp ' . $formatted : $formatted;
    }
}

if (! function_exists('tanggal_indo')) {
    function tanggal_indo(?string $value, bool $withTime = false): string
    {
        if (! $value) {
            return '-';
        }

        $timestamp = strtotime($value);
        if ($timestamp === false) {
            return esc($value);
        }

        $months = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $result = date('d', $timestamp) . ' ' . $months[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp);
        return $withTime ? $result . ' · ' . date('H:i', $timestamp) : $result;
    }
}

if (! function_exists('inisial_nama')) {
    function inisial_nama(?string $name): string
    {
        $name = trim((string) $name);
        return $name === '' ? 'U' : strtoupper(substr($name, 0, 1));
    }
}
