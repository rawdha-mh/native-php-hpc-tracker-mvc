<?php
declare(strict_types=1);

$finder = PhpCsFixer\Finder::create()
    ->in([__DIR__ . '/src', __DIR__ . '/views', __DIR__ . '/config', __DIR__ . '/public'])
    ->name('*.php')
    ->ignoreDotFiles(true)
    ->ignoreVCS(true);

return (new PhpCsFixer\Config())
    ->setRiskyAllowed(true)
    ->setRules([
        '@PSR12' => true,
        'array_syntax' => ['syntax' => 'short'],
        'ordered_imports' => true,
        'no_unused_imports' => true,
        'single_quote' => true,
        // Optional, nice-to-haves:
        'no_trailing_whitespace' => true,
        'no_extra_blank_lines' => true,
        'trim_array_spaces' => true,
        'no_whitespace_in_blank_line' => true,
    ])
    ->setFinder($finder);
