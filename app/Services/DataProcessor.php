<?php

declare(strict_types=1);

function sortDescending(array $numbers): array
{
    rsort($numbers, SORT_NUMERIC);

    return $numbers;
}

function swapFirstLastWords(string $text): string
{
    $words = preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY);

    if (count($words) < 2) {
        return $text;
    }

    $lastIndex = count($words) - 1;

    [$words[0], $words[$lastIndex]] = [
        $words[$lastIndex],
        $words[0],
    ];

    return implode(' ', $words);
}

function countEvenLengthWords(string $text): int
{
    $words = preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY);

    $filtered = array_filter($words, function (string $word): bool {
        return mb_strlen($word, 'UTF-8') % 2 === 0;
    });

    return count($filtered);
}
