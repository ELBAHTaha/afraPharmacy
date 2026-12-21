<?php

namespace App\Support;

/**
 * Turns plain text typed in the admin panel into display blocks, without accepting any HTML.
 *
 * Blocks are separated by an empty line. A block whose lines all start with "- " becomes a bullet
 * list; any other block is a paragraph (its line breaks are kept). Views escape every value.
 */
class PlainTextBlocks
{
    /**
     * @return list<array{type: 'paragraph', text: string}|array{type: 'list', items: list<string>}>
     */
    public static function parse(?string $text): array
    {
        $normalized = trim(str_replace(["\r\n", "\r"], "\n", (string) $text));

        if ($normalized === '') {
            return [];
        }

        $blocks = [];

        foreach (preg_split('/\n\s*\n/', $normalized) as $chunk) {
            $lines = array_values(array_filter(array_map('trim', explode("\n", $chunk)), fn (string $line) => $line !== ''));

            if ($lines === []) {
                continue;
            }

            $isList = array_reduce($lines, fn (bool $carry, string $line) => $carry && preg_match('/^[-•]\s+/u', $line) === 1, true);

            $blocks[] = $isList
                ? ['type' => 'list', 'items' => array_map(fn (string $line) => (string) preg_replace('/^[-•]\s+/u', '', $line), $lines)]
                : ['type' => 'paragraph', 'text' => implode("\n", $lines)];
        }

        return $blocks;
    }
}
