<?php

declare(strict_types=1);

namespace MauticPlugin\MauticPolishDeclensionBundle\Tests\Service;

use MauticPlugin\MauticPolishDeclensionBundle\Service\DeclensionTokens;
use MauticPlugin\MauticPolishDeclensionBundle\Service\PolishNameDeclensionService;
use PHPUnit\Framework\TestCase;

final class DeclensionTokensTest extends TestCase
{
    public function testBuilderListsSixTokens(): void
    {
        $tokens = DeclensionTokens::builderTokens();
        self::assertCount(6, $tokens);
        self::assertArrayHasKey('{polish_firstname_vocative}', $tokens);
        self::assertArrayHasKey('{polish_firstname_genitive}', $tokens);
    }

    public function testReplace(): void
    {
        $t = new DeclensionTokens(new PolishNameDeclensionService());
        self::assertSame('Droga Kasiu! Prezent dla Kasi.', $t->replace('Droga {polish_firstname_vocative}! Prezent dla {polish_firstname_genitive}.', 'kasia'));
        self::assertSame('Dzień dobry !', $t->replace('Dzień dobry {polish_firstname_vocative}!', ''), 'puste imię → pusty ciąg');
        self::assertSame('Bez tokenów', $t->replace('Bez tokenów', 'Anna'));
    }
}
