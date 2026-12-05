<?php

declare(strict_types=1);

namespace MauticPlugin\MauticPolishDeclensionBundle\Service;

use MauticPlugin\MauticPolishDeclensionBundle\Service\PolishNameDeclensionService as S;

/**
 * Tokeny {polish_firstname_<przypadek>}: opis dla edytora i podmiana w treści.
 */
final class DeclensionTokens
{
    public const PREFIX = '{polish_firstname_';

    public const LABELS = [
        S::GENITIVE     => 'Imię: dopełniacz (kogo? czego?) — dla Anny, dla Piotra',
        S::DATIVE       => 'Imię: celownik (komu? czemu?) — Annie, Piotrowi',
        S::ACCUSATIVE   => 'Imię: biernik (kogo? co?) — widzę Annę, Piotra',
        S::INSTRUMENTAL => 'Imię: narzędnik (z kim? z czym?) — z Anną, z Piotrem',
        S::LOCATIVE     => 'Imię: miejscownik (o kim? o czym?) — o Annie, o Piotrze',
        S::VOCATIVE     => 'Imię: wołacz — Anno!, Piotrze!, Kasiu!',
    ];

    public function __construct(private S $declension)
    {
    }

    public static function token(string $case): string
    {
        return self::PREFIX.$case.'}';
    }

    /**
     * @return array<string, string> token => opis
     */
    public static function builderTokens(): array
    {
        $out = [];
        foreach (self::LABELS as $case => $label) {
            $out[self::token($case)] = $label;
        }

        return $out;
    }

    public static function present(string ...$texts): bool
    {
        foreach ($texts as $text) {
            if (str_contains($text, self::PREFIX)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array<string, string> token => imię w danym przypadku (pusty ciąg, gdy imienia brak)
     */
    public function values(?string $firstname): array
    {
        $out = [];
        foreach (array_keys(self::LABELS) as $case) {
            $out[self::token($case)] = $this->declension->decline($firstname, $case);
        }

        return $out;
    }

    public function replace(string $content, ?string $firstname): string
    {
        return self::present($content) ? strtr($content, $this->values($firstname)) : $content;
    }
}
