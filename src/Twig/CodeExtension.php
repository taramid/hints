<?php

namespace App\Twig;

use Twig\Attribute\AsTwigFilter;

class CodeExtension
{
    #[AsTwigFilter('parse_code_block', isSafe: ['html'])]
    public function parseCodeBlock(string $text): string
    {
        return preg_replace(
            '/`([^`]+)`/',
            '<code>$1</code>',
            $text
        );
    }

    #[AsTwigFilter('parse_urls', isSafe: ['html'])]
    public function parseUrls(string $text): string
    {
        return preg_replace_callback(
            '/(https?:\/\/[^\s<]+(?<![.,;:!?)]))([.,;:!?)]*)/i',
            static function (array $matches): string {
                $url = $matches[1];
                $punctuation = $matches[2];

                return '<a href="' . $url . '" target="_blank" rel="noopener noreferrer">' . $url . '</a>' . $punctuation;
            },
            $text
        );
    }
}
