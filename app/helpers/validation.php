<?php
declare(strict_types=1);

/**
 * Input validation + safe HTML output helpers.
 */

function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function trim_or_null($v): ?string
{
    if ($v === null) return null;
    $t = trim((string) $v);
    return $t === '' ? null : $t;
}

function is_valid_email(string $e): bool
{
    return (bool) filter_var($e, FILTER_VALIDATE_EMAIL);
}

/**
 * Split a comma-separated tag string into clean array.
 * Used for tag-input hidden fields.
 *
 * @return array<int,string>
 */
function split_tags(?string $raw, int $max = 30): array
{
    if (!$raw) return [];
    $items = array_map('trim', explode(',', $raw));
    $items = array_values(array_unique(array_filter($items, fn ($s) => $s !== '')));
    return array_slice($items, 0, $max);
}

/**
 * Initials for avatar (first letter of first and last word).
 */
function initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    if (!$parts) return '?';
    if (count($parts) === 1) return mb_strtoupper(mb_substr($parts[0], 0, 2));
    return mb_strtoupper(mb_substr($parts[0], 0, 1) . mb_substr(end($parts), 0, 1));
}

/**
 * Avatar color slot (1..6) deterministic from id.
 */
function avatar_color(int $id): int
{
    return (($id - 1) % 6) + 1;
}

/**
 * Friendly relative time for sent_at, requested_at, etc.
 */
function time_ago(string $sqlDateTime): string
{
    $t = strtotime($sqlDateTime);
    if (!$t) return '';
    $d = time() - $t;
    if ($d < 60)        return $d . 's ago';
    if ($d < 3600)      return floor($d / 60) . 'm ago';
    if ($d < 86400)     return floor($d / 3600) . 'h ago';
    if ($d < 86400 * 7) return floor($d / 86400) . 'd ago';
    return date('M j', $t);
}
