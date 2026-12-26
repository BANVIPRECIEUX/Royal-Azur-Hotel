<?php

function e($valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function champ(array $source, string $cle): string
{
    $valeur = $source[$cle] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

function jeton(string $cle): string
{
    return $_SESSION[$cle] ??= bin2hex(random_bytes(32));
}

function bonJeton(string $cle): bool
{
    $recu = $_POST['csrf'] ?? null;
    return is_string($recu) && hash_equals(jeton($cle), $recu);
}

function dateIsoValide(string $date): bool
{
    return preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/D', $date, $m) === 1
        && checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
}

function prix($montant): string
{
    return number_format((float) $montant, 2, ',', ' ') . ' DH';
}

function photoChambre(?string $chemin): string
{
    return $chemin !== null && preg_match('~^images/[a-zA-Z0-9_-]+\.(?:jpe?g|png|webp)$~D', $chemin)
        ? $chemin : 'images/hotel.jpg';
}
