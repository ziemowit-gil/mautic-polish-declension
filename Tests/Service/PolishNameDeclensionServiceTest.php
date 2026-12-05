<?php

declare(strict_types=1);

namespace MauticPlugin\MauticPolishDeclensionBundle\Tests\Service;

use MauticPlugin\MauticPolishDeclensionBundle\Service\PolishNameDeclensionService as S;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class PolishNameDeclensionServiceTest extends TestCase
{
    private S $service;

    protected function setUp(): void
    {
        $this->service = new S();
    }

    /**
     * Kolejność: dopełniacz, celownik, biernik, narzędnik, miejscownik, wołacz.
     *
     * @return iterable<string, array{string, list<string>}>
     */
    public static function names(): iterable
    {
        // żeńskie twardotematowe
        yield 'Anna' => ['Anna', ['Anny', 'Annie', 'Annę', 'Anną', 'Annie', 'Anno']];
        yield 'Marta (t → cie)' => ['Marta', ['Marty', 'Marcie', 'Martę', 'Martą', 'Marcie', 'Marto']];
        yield 'Barbara (r → rze)' => ['Barbara', ['Barbary', 'Barbarze', 'Barbarę', 'Barbarą', 'Barbarze', 'Barbaro']];
        yield 'Magda (d → dzie)' => ['Magda', ['Magdy', 'Magdzie', 'Magdę', 'Magdą', 'Magdzie', 'Magdo']];
        yield 'Ewa' => ['Ewa', ['Ewy', 'Ewie', 'Ewę', 'Ewą', 'Ewie', 'Ewo']];
        // tematy na k/g
        yield 'Monika (k → ce)' => ['Monika', ['Moniki', 'Monice', 'Monikę', 'Moniką', 'Monice', 'Moniko']];
        yield 'Agnieszka' => ['Agnieszka', ['Agnieszki', 'Agnieszce', 'Agnieszkę', 'Agnieszką', 'Agnieszce', 'Agnieszko']];
        yield 'Olga (g → dze)' => ['Olga', ['Olgi', 'Oldze', 'Olgę', 'Olgą', 'Oldze', 'Olgo']];
        // -ia / -ja
        yield 'Julia' => ['Julia', ['Julii', 'Julii', 'Julię', 'Julią', 'Julii', 'Julio']];
        yield 'Maria' => ['Maria', ['Marii', 'Marii', 'Marię', 'Marią', 'Marii', 'Mario']];
        yield 'Natalia' => ['Natalia', ['Natalii', 'Natalii', 'Natalię', 'Natalią', 'Natalii', 'Natalio']];
        yield 'Alicja' => ['Alicja', ['Alicji', 'Alicji', 'Alicję', 'Alicją', 'Alicji', 'Alicjo']];
        yield 'Patrycja' => ['Patrycja', ['Patrycji', 'Patrycji', 'Patrycję', 'Patrycją', 'Patrycji', 'Patrycjo']];
        yield 'Maja (samogłoska + ja)' => ['Maja', ['Mai', 'Mai', 'Maję', 'Mają', 'Mai', 'Majo']];
        // zdrobnienia miękkotematowe
        yield 'Kasia' => ['Kasia', ['Kasi', 'Kasi', 'Kasię', 'Kasią', 'Kasi', 'Kasiu']];
        yield 'Zosia' => ['Zosia', ['Zosi', 'Zosi', 'Zosię', 'Zosią', 'Zosi', 'Zosiu']];
        yield 'Ania' => ['Ania', ['Ani', 'Ani', 'Anię', 'Anią', 'Ani', 'Aniu']];
        yield 'Ola' => ['Ola', ['Oli', 'Oli', 'Olę', 'Olą', 'Oli', 'Olu']];
        yield 'Gabriela' => ['Gabriela', ['Gabrieli', 'Gabrieli', 'Gabrielę', 'Gabrielą', 'Gabrieli', 'Gabrielo']];
        yield 'Róża (stwardniała)' => ['Róża', ['Róży', 'Róży', 'Różę', 'Różą', 'Róży', 'Różo']];
        // męskie na -a
        yield 'Kuba' => ['Kuba', ['Kuby', 'Kubie', 'Kubę', 'Kubą', 'Kubie', 'Kubo']];
        yield 'Barnaba' => ['Barnaba', ['Barnaby', 'Barnabie', 'Barnabę', 'Barnabą', 'Barnabie', 'Barnabo']];
        yield 'Kosma' => ['Kosma', ['Kosmy', 'Kosmie', 'Kosmę', 'Kosmą', 'Kosmie', 'Kosmo']];
        // męskie spółgłoskowe
        yield 'Piotr' => ['Piotr', ['Piotra', 'Piotrowi', 'Piotra', 'Piotrem', 'Piotrze', 'Piotrze']];
        yield 'Jan' => ['Jan', ['Jana', 'Janowi', 'Jana', 'Janem', 'Janie', 'Janie']];
        yield 'Robert' => ['Robert', ['Roberta', 'Robertowi', 'Roberta', 'Robertem', 'Robercie', 'Robercie']];
        yield 'Dawid' => ['Dawid', ['Dawida', 'Dawidowi', 'Dawida', 'Dawidem', 'Dawidzie', 'Dawidzie']];
        yield 'Michał (ł → le)' => ['Michał', ['Michała', 'Michałowi', 'Michała', 'Michałem', 'Michale', 'Michale']];
        yield 'Mateusz' => ['Mateusz', ['Mateusza', 'Mateuszowi', 'Mateusza', 'Mateuszem', 'Mateuszu', 'Mateuszu']];
        yield 'Grzegorz (rz, nie r)' => ['Grzegorz', ['Grzegorza', 'Grzegorzowi', 'Grzegorza', 'Grzegorzem', 'Grzegorzu', 'Grzegorzu']];
        yield 'Maciej' => ['Maciej', ['Macieja', 'Maciejowi', 'Macieja', 'Maciejem', 'Macieju', 'Macieju']];
        yield 'Karol' => ['Karol', ['Karola', 'Karolowi', 'Karola', 'Karolem', 'Karolu', 'Karolu']];
        yield 'Wojciech' => ['Wojciech', ['Wojciecha', 'Wojciechowi', 'Wojciecha', 'Wojciechem', 'Wojciechu', 'Wojciechu']];
        yield 'Henryk (bez ruchomego e)' => ['Henryk', ['Henryka', 'Henrykowi', 'Henryka', 'Henrykiem', 'Henryku', 'Henryku']];
        yield 'August (st → ście)' => ['August', ['Augusta', 'Augustowi', 'Augusta', 'Augustem', 'Auguście', 'Auguście']];
        yield 'Staś (miękki)' => ['Staś', ['Stasia', 'Stasiowi', 'Stasia', 'Stasiem', 'Stasiu', 'Stasiu']];
        // ruchome e
        yield 'Marek' => ['Marek', ['Marka', 'Markowi', 'Marka', 'Markiem', 'Marku', 'Marku']];
        yield 'Tomek' => ['Tomek', ['Tomka', 'Tomkowi', 'Tomka', 'Tomkiem', 'Tomku', 'Tomku']];
        yield 'Paweł' => ['Paweł', ['Pawła', 'Pawłowi', 'Pawła', 'Pawłem', 'Pawle', 'Pawle']];
        yield 'Kacper' => ['Kacper', ['Kacpra', 'Kacprowi', 'Kacpra', 'Kacprem', 'Kacprze', 'Kacprze']];
        yield 'Aleksander' => ['Aleksander', ['Aleksandra', 'Aleksandrowi', 'Aleksandra', 'Aleksandrem', 'Aleksandrze', 'Aleksandrze']];
        yield 'Lew (wyjątek)' => ['Lew', ['Lwa', 'Lwu', 'Lwa', 'Lwem', 'Lwie', 'Lwie']];
        // x → ks
        yield 'Alex' => ['Alex', ['Aleksa', 'Aleksowi', 'Aleksa', 'Aleksem', 'Aleksie', 'Aleksie']];
        // męskie na -o
        yield 'Mieszko' => ['Mieszko', ['Mieszka', 'Mieszkowi', 'Mieszka', 'Mieszkiem', 'Mieszku', 'Mieszku']];
        yield 'Bruno (rozszerzenie tematu)' => ['Bruno', ['Brunona', 'Brunonowi', 'Brunona', 'Brunonem', 'Brunonie', 'Brunonie']];
        yield 'Hugo' => ['Hugo', ['Hugona', 'Hugonowi', 'Hugona', 'Hugonem', 'Hugonie', 'Hugonie']];
        // przymiotnikowe
        yield 'Jerzy' => ['Jerzy', ['Jerzego', 'Jerzemu', 'Jerzego', 'Jerzym', 'Jerzym', 'Jerzy']];
        yield 'Antoni' => ['Antoni', ['Antoniego', 'Antoniemu', 'Antoniego', 'Antonim', 'Antonim', 'Antoni']];
        yield 'Dante' => ['Dante', ['Dantego', 'Dantemu', 'Dantego', 'Dantem', 'Dantem', 'Dante']];
        yield 'Ignacy' => ['Ignacy', ['Ignacego', 'Ignacemu', 'Ignacego', 'Ignacym', 'Ignacym', 'Ignacy']];
        // obce
        yield 'Kevin (bez apostrofu)' => ['Kevin', ['Kevina', 'Kevinowi', 'Kevina', 'Kevinem', 'Kevinie', 'Kevinie']];
        yield 'Brajan' => ['Brajan', ['Brajana', 'Brajanowi', 'Brajana', 'Brajanem', 'Brajanie', 'Brajanie']];
        yield 'Mike (apostrof)' => ['Mike', ['Mike’a', 'Mike’owi', 'Mike’a', 'Mike’iem', 'Mike’u', 'Mike’u']];
        yield 'George (apostrof)' => ['George', ['George’a', 'George’owi', 'George’a', 'George’em', 'George’u', 'George’u']];
        yield 'Harry (apostrof)' => ['Harry', ['Harry’ego', 'Harry’emu', 'Harry’ego', 'Harrym', 'Harrym', 'Harry']];
        yield 'Charlie (bez apostrofu)' => ['Charlie', ['Charliego', 'Charliemu', 'Charliego', 'Charliem', 'Charliem', 'Charlie']];
        yield 'Jessica (c jak k)' => ['Jessica', ['Jessiki', 'Jessice', 'Jessicę', 'Jessicą', 'Jessice', 'Jessico']];
        // nieodmienne żeńskie
        yield 'Ines' => ['Ines', ['Ines', 'Ines', 'Ines', 'Ines', 'Ines', 'Ines']];
        yield 'Carmen' => ['Carmen', ['Carmen', 'Carmen', 'Carmen', 'Carmen', 'Carmen', 'Carmen']];
        yield 'Naomi' => ['Naomi', ['Naomi', 'Naomi', 'Naomi', 'Naomi', 'Naomi', 'Naomi']];
    }

    /**
     * @param list<string> $expected
     */
    #[DataProvider('names')]
    public function testDeclension(string $name, array $expected): void
    {
        $actual = [];
        foreach (S::LIST_ORDER as $case) {
            $actual[] = $this->service->decline($name, $case);
        }
        self::assertSame($expected, $actual);
    }

    public function testGender(): void
    {
        self::assertSame(S::FEMALE, $this->service->gender('Anna'));
        self::assertSame(S::MALE, $this->service->gender('Kuba'));
        self::assertSame(S::MALE, $this->service->gender('Bonawentura'));
        self::assertSame(S::FEMALE, $this->service->gender('Carmen'));
        self::assertSame(S::MALE, $this->service->gender('Piotr'));
    }

    public function testLetterCaseIsNormalised(): void
    {
        self::assertSame('Anno', $this->service->decline('anna', S::VOCATIVE));
        self::assertSame('Anno', $this->service->decline('ANNA', S::VOCATIVE));
        self::assertSame('Piotrze', $this->service->decline('  piotr ', S::VOCATIVE));
        self::assertSame('Anna', $this->service->decline('ANNA', S::NOMINATIVE));
    }

    public function testCompoundNames(): void
    {
        self::assertSame('Anno Mario', $this->service->decline('Anna Maria', S::VOCATIVE));
        self::assertSame('Anny-Marii', $this->service->decline('anna-maria', S::GENITIVE));
    }

    /**
     * @return iterable<string, array{string|null}>
     */
    public static function invalid(): iterable
    {
        yield 'null' => [null];
        yield 'pusty' => [''];
        yield 'spacje' => ['   '];
        yield 'cyfry' => ['Anna1'];
        yield 'e-mail' => ['anna@example.org'];
        yield 'znaki' => ['<b>Anna</b>'];
    }

    #[DataProvider('invalid')]
    public function testInvalidValueGivesEmptyString(?string $value): void
    {
        self::assertSame('', $this->service->decline($value, S::VOCATIVE));
    }

    public function testUnknownCaseGivesEmptyString(): void
    {
        self::assertSame('', $this->service->decline('Anna', 'ablative'));
    }

    public function testCustomExceptions(): void
    {
        $service = new S([
            'Zdzich' => ['wolacz' => 'Zdzichu', 'dopelniacz' => 'Zdzicha'],
            'Nel'    => ['Neli', 'Neli', 'Nel', 'Nel', 'Neli', 'Nelu'],
            'Kasia'  => ['vocative' => 'Kasieńko'],
        ]);
        self::assertSame('Zdzichu', $service->decline('zdzich', S::VOCATIVE));
        self::assertSame('Zdzicha', $service->decline('Zdzich', S::GENITIVE));
        self::assertSame('Neli', $service->decline('Nel', S::GENITIVE));
        self::assertSame('Kasieńko', $service->decline('Kasia', S::VOCATIVE));
        self::assertSame('Kasi', $service->decline('Kasia', S::GENITIVE), 'pozostałe przypadki z reguł');
    }

    public function testDeclineAll(): void
    {
        $all = $this->service->declineAll('Piotr');
        self::assertSame('Piotr', $all[S::NOMINATIVE]);
        self::assertSame('Piotrowi', $all[S::DATIVE]);
        self::assertCount(7, $all);
    }
}
