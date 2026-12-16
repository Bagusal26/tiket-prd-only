<?php

declare(strict_types=1);

/**
 * @return array{valid:bool,full_name:string,phone:string,errors:array{full_name?:string,phone?:string}}
 */
function validate_passenger_input(string $rawName, string $rawPhone): array
{
    $fullName = trim($rawName);
    $phone = preg_replace('/[\s-]+/', '', trim($rawPhone)) ?? '';
    $errors = [];

    $lettersOnly = preg_replace('/[^a-zA-Z]/u', '', $fullName) ?? '';
    if (mb_strlen($lettersOnly, 'UTF-8') < 3) {
        $errors['full_name'] = 'Nama lengkap harus berisi minimal 3 huruf.';
    }

    if (!preg_match('/^\d{9,13}$/', $phone)) {
        $errors['phone'] = 'Nomor ponsel harus terdiri dari 9 sampai 13 angka.';
    }

    return [
        'valid' => count($errors) === 0,
        'full_name' => $fullName,
        'phone' => $phone,
        'errors' => $errors,
    ];
}

/**
 * @param array<int, array<string, mixed>> $addons
 * @param array<string, mixed> $postChoices
 * @return array{valid:bool,choices:array<int, string>,missing:array<int, string>}
 */
function validate_addons_submission(array $addons, array $postChoices): array
{
    $choices = [];
    $missing = [];

    foreach ($addons as $addon) {
        $addonId = (int) $addon['id'];
        $raw = $postChoices[(string) $addonId] ?? null;
        if ($raw === 'yes' || $raw === 'no') {
            $choices[$addonId] = $raw;
        } else {
            $missing[] = (string) $addon['name'];
        }
    }

    return [
        'valid' => count($missing) === 0,
        'choices' => $choices,
        'missing' => $missing,
    ];
}

function validate_payment_method(?string $method): ?string
{
    $allowed = ['Virtual Account', 'Dompet Digital', 'Kartu Kredit/Debit'];
    if ($method !== null && in_array($method, $allowed, true)) {
        return $method;
    }
    return null;
}
