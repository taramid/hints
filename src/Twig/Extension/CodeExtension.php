<?php

namespace App\Twig\Extension;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

class CodeExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            // If your filter generates SAFE HTML, you should add a third
            // parameter: ['is_safe' => ['html']]
            // Reference: https://twig.symfony.com/doc/3.x/advanced.html#automatic-escaping
//            new TwigFilter('filter_name', [CodeExtensionRuntime::class, 'doSomething']),

            new TwigFilter('parse_code_block', [$this, 'parseCodeBlock'], ['is_safe' => ['html']]),
        ];
    }

    public function parseCodeBlock(string $text): string
    {
        return preg_replace('/`([^`]+)`/', '<code>$1</code>', htmlspecialchars($text, ENT_QUOTES, 'UTF-8'));
    }
}
