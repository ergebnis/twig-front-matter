<?php

declare(strict_types=1);

/**
 * Copyright (c) 2023-2027 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/twig-front-matter
 */

use Ergebnis\Rector;

$ruleSet = Rector\Config\RuleSet\Php81::create()->withRules(Rector\Config\Rules::fromArray([
    Rector\Rules\Files\ReferenceNamespacedSymbolsRelativeToNamespacePrefixRector::class => [
        'discoverNamespacePrefixes' => true,
        'parentNamespacePrefixes' => [
            'Ergebnis\Twig\FrontMatter',
            'Symfony\Component',
        ],
    ],
]));

return Rector\Config\Factory::fromRuleSet($ruleSet)
    ->withCache(__DIR__ . '/.build/rector/')
    ->withPaths([
        __DIR__ . '/src/',
        __DIR__ . '/test/',
        __DIR__ . '/.php-cs-fixer.php',
        __DIR__ . '/composer-dependency-analyser.php',
        __DIR__ . '/rector.php',
    ])
    ->withSkip([
        Rector\Rules\Expressions\Arrays\SortAssociativeArrayByKeyRector::class => [
            __DIR__ . '/test/Unit/Expression/AssignmentTest.php',
        ],
    ]);
