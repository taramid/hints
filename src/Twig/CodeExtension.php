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
            htmlspecialchars($text, ENT_QUOTES, 'UTF-8')
        );
    }
}
