<?php

declare(strict_types=1);

namespace KX\KnowledgeExchange\Service;

final class HiddenLinkExtractor
{
    /**
     * Extract all [kx] blocks from message.
     *
     * Returns:
     * [
     *   [
     *      'attributes' => [],
     *      'content' => '',
     *      'original' => ''
     *   ]
     * ]
     */
    public function extract(string $message): array
    {
        $result = [];

        preg_match_all(
            '#\[kx([^\]]*)\](.*?)\[/kx\]#si',
            $message,
            $matches,
            PREG_SET_ORDER
        );

        foreach ($matches as $match)
        {
            $result[] =
            [
                'attributes' => $this->parseAttributes($match[1]),
                'content' => trim($match[2]),
                'original' => $match[0]
            ];
        }

        return $result;
    }

    private function parseAttributes(string $string): array
    {
        $result = [];

        preg_match_all(
            '/(\w+)="([^"]*)"/',
            $string,
            $matches,
            PREG_SET_ORDER
        );

        foreach ($matches as $match)
        {
            $result[$match[1]] = $match[2];
        }

        return $result;
    }
}